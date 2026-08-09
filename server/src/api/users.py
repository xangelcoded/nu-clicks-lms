from fastapi import APIRouter, status, Depends
from sqlalchemy.ext.asyncio import AsyncSession

from ..schemas.users import RegisterResponse, RegisterUser,UserResponse,LoginUser
from ..services.users import register_user, login_user
from ..db.session import get_db

userRoute = APIRouter()


@userRoute.post("/register", response_model=RegisterResponse, status_code=status.HTTP_201_CREATED)
async def regUser(user: RegisterUser, db: AsyncSession = Depends(get_db)):
    return await register_user(user,db)
    

@userRoute.post("/login",response_model=UserResponse, status_code=status.HTTP_200_OK)
async def loginUser(user: LoginUser, db: AsyncSession = Depends(get_db)):
    return await login_user(user,db)