from sqlalchemy.ext.asyncio import create_async_engine
from core.config import Config
from models.user import Base


db_engine = create_async_engine(
        url=Config.DATABASE_URL,
        echo=True
        )


async def init_db():
    async with db_engine.begin() as con:
        await con.run_sync(Base.metadata.create_all)
