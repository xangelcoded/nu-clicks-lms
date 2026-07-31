from fastapi import FastAPI
from contextlib import asynccontextmanager

from api.users.users import userRoute
from core.config import Config
from db.main import init_db



@asynccontextmanager
async def lifespan(app: FastAPI):
    await init_db()
    yield
    

version = Config.VERSION

app = FastAPI(
    title="NUClicks",
    description="Community Service Learning Managements System",
    version=version,
    lifespan=lifespan
    )




app.include_router(userRoute, prefix=f"/api/{version}/users", tags=["Users"])

