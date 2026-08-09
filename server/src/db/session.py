from sqlalchemy.ext.asyncio import async_sessionmaker, AsyncSession
from collections.abc import AsyncGenerator

from .engine import db_engine

AsyncSessionLocal = async_sessionmaker(bind=db_engine, expire_on_commit=False)


async def get_db() -> AsyncGenerator[AsyncSession,None]:
    async with AsyncSessionLocal() as session:
        yield session