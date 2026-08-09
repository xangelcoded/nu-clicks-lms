from pydantic import BaseModel, EmailStr, ConfigDict, Field, field_validator
from uuid import UUID


class RegisterUser(BaseModel):
    email: EmailStr
    password: str = Field(min_length=8)

    @field_validator("password")
    @classmethod
    def validate_password(cls, password: str) -> str:
        if not any(char.isupper() for char in password):
            raise ValueError("Password must contain at least one uppercase letter.")

        if not any(char.isdigit() for char in password):
            raise ValueError("Password must contain at least one number.")

        if not any(not char.isalnum() for char in password):
            raise ValueError("Password must contain at least one special character.")

        return password


class UserResponse(BaseModel):
    id: UUID
    email: EmailStr

    model_config = ConfigDict(from_attributes=True)


class RegisterResponse(BaseModel):
    message: str


class LoginUser(BaseModel):
    email: EmailStr
    password: str = Field(min_length=8)

    @field_validator("password")
    @classmethod
    def validate_password(cls, password: str) -> str:
        if not any(char.isupper() for char in password):
            raise ValueError("Password must contain at least one uppercase letter.")

        if not any(char.isdigit() for char in password):
            raise ValueError("Password must contain at least one number.")

        if not any(not char.isalnum() for char in password):
            raise ValueError("Password must contain at least one special character.")

        return password
