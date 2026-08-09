from fastapi import HTTPException, status

from sqlalchemy import select
from sqlalchemy.exc import IntegrityError
from sqlalchemy.ext.asyncio import AsyncSession

from ..schemas.users import *
from ..models.users import User
from ..core.security import hash_password,verify_password

async def register_user(
    body: RegisterUser,
    db: AsyncSession,
):

    stmt = select(User.email).where(
        User.email == body.email
    )

    result = await db.execute(stmt)
    existing_email = result.scalar_one_or_none()

    if existing_email is not None:
        raise HTTPException(
            status_code=status.HTTP_409_CONFLICT,
            detail="Email already exists.",
        )

    hashed_password = hash_password(body.password)

    user = User(
        email=body.email,
        password_hash=hashed_password,
    )

    db.add(user)

    try:
        await db.commit()
        await db.refresh(user)

    except IntegrityError:
        await db.rollback()

        raise HTTPException(
            status_code=status.HTTP_409_CONFLICT,
            detail="Email already exists.",
        )

    return RegisterResponse(
        message="Successful Registering the User."
    )

async def login_user(body: LoginUser, db: AsyncSession) -> UserResponse:
    stmt = select(User).where(User.email==body.email)
    
    results = await db.execute(stmt)
    
    res = results.scalar_one_or_none()
    
    if res is None:
        raise HTTPException(status_code=status.HTTP_401_UNAUTHORIZED, detail="Email Not Found.")
    
    if not verify_password(body.password, res.password_hash):
        raise HTTPException(status_code=status.HTTP_401_UNAUTHORIZED, detail="Wrong Password.")

        
    return UserResponse(id=res.user_id,email=res.email)
            
    