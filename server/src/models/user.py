import uuid
from datetime import datetime
from typing import Any

from sqlalchemy import VARCHAR, TEXT, UUID, DateTime, func, ForeignKey, UniqueConstraint
from sqlalchemy.orm import DeclarativeBase, Mapped, mapped_column, relationship
from sqlalchemy.ext.asyncio import AsyncAttrs
from sqlalchemy.dialects.postgresql import JSONB, INET


class Base(AsyncAttrs, DeclarativeBase):
    pass


class User(Base):
    __tablename__ = "users"

    user_id: Mapped[uuid.UUID] = mapped_column(
        UUID, primary_key=True, nullable=False, default=uuid.uuid7
    )
    email: Mapped[str] = mapped_column(VARCHAR(255), unique=True, nullable=False)
    password_hash: Mapped[str] = mapped_column(TEXT, nullable=False)
    is_active: Mapped[bool] = mapped_column(default=True, nullable=False)
    is_verified: Mapped[bool] = mapped_column(default=False, nullable=False)
    last_login_at: Mapped[datetime] = mapped_column(
        DateTime(timezone=True), nullable=True
    )
    created_at: Mapped[datetime] = mapped_column(
        DateTime(timezone=True), server_default=func.now(), nullable=False
    )
    updated_at: Mapped[datetime] = mapped_column(
        DateTime(timezone=True),
        server_default=func.now(),
        onupdate=func.now(),
        nullable=False,
    )

    # One User -> One Profile
    profile: Mapped["Profile"] = relationship(back_populates="user", uselist=False)

    # Roles this user owns
    user_roles: Mapped[list["UserRole"]] = relationship(
        back_populates="user", foreign_keys="UserRole.user_id"
    )

    # Roles this user assigned to others
    assigned_roles: Mapped[list["UserRole"]] = relationship(
        back_populates="assigned_by_user", foreign_keys="UserRole.assigned_by"
    )

    refreshToken: Mapped[list["RefreshToken"]] = relationship(back_populates="user")
    email_verification_token: Mapped["EmailVerificationToken"] = relationship(
        back_populates="user", uselist=False
    )
    pass_reset_token: Mapped[list["PasswordResetToken"]] = relationship(
        back_populates="user"
    )
    users_activityLogs: Mapped[list["ActivityLog"]] = relationship(back_populates="actor")


class Profile(Base):
    __tablename__ = "profile"

    profile_id: Mapped[uuid.UUID] = mapped_column(
        UUID, primary_key=True, nullable=False, default=uuid.uuid7
    )
    user_id: Mapped[uuid.UUID] = mapped_column(
        ForeignKey("users.user_id"), nullable=False, unique=True
    )
    first_name: Mapped[str] = mapped_column(VARCHAR(100), nullable=False)
    middle_name: Mapped[str] = mapped_column(VARCHAR(100), nullable=True)
    last_name: Mapped[str] = mapped_column(VARCHAR(100), nullable=False)
    suffix: Mapped[str] = mapped_column(VARCHAR(20), nullable=True)
    phone_number: Mapped[str] = mapped_column(VARCHAR(30), nullable=False)
    avatar_url: Mapped[str] = mapped_column(TEXT, nullable=True)
    created_at: Mapped[datetime] = mapped_column(
        DateTime(timezone=True), server_default=func.now(), nullable=False
    )
    updated_at: Mapped[datetime] = mapped_column(
        DateTime(timezone=True),
        server_default=func.now(),
        onupdate=func.now(),
        nullable=False,
    )

    user: Mapped["User"] = relationship(back_populates="profile")


class Role(Base):
    __tablename__ = "roles"

    role_id: Mapped[uuid.UUID] = mapped_column(
        UUID, primary_key=True, nullable=False, default=uuid.uuid7
    )
    role_name: Mapped[str] = mapped_column(VARCHAR(100), nullable=False)
    role_desc: Mapped[str] = mapped_column(TEXT, nullable=False)
    created_at: Mapped[datetime] = mapped_column(
        DateTime(timezone=True), server_default=func.now(), nullable=False
    )

    user_roles: Mapped[list["UserRole"]] = relationship(back_populates="role")
    rolePermission: Mapped[list["RolePermission"]] = relationship(back_populates="role")


class Permission(Base):
    __tablename__ = "permission"

    perm_id: Mapped[uuid.UUID] = mapped_column(
        UUID, primary_key=True, nullable=False, default=uuid.uuid7
    )
    perm_name: Mapped[str] = mapped_column(VARCHAR(150), unique=True, nullable=False)
    perm_desc: Mapped[str] = mapped_column(TEXT, nullable=False)

    rolePermission: Mapped[list["RolePermission"]] = relationship(back_populates="permission")


class UserRole(Base):
    __tablename__ = "user_role"

    userRole_id: Mapped[uuid.UUID] = mapped_column(
        UUID, primary_key=True, nullable=False, default=uuid.uuid7
    )
    user_id: Mapped[uuid.UUID] = mapped_column(
        ForeignKey("users.user_id"), nullable=False
    )
    role_id: Mapped[uuid.UUID] = mapped_column(
        ForeignKey("roles.role_id"), nullable=False
    )
    assigned_by: Mapped[uuid.UUID] = mapped_column(
        ForeignKey("users.user_id"), nullable=False
    )
    assigned_at: Mapped[datetime] = mapped_column(
        DateTime(timezone=True), server_default=func.now(), nullable=False
    )

    # The user receiving the role
    user: Mapped["User"] = relationship(
        back_populates="user_roles", foreign_keys=[user_id]
    )
    
    __table_args__ = (
    UniqueConstraint(
        "user_id",
        "role_id",
        name="uq_user_role"
    ),
    )

    # The role assigned
    role: Mapped["Role"] = relationship(back_populates="user_roles")

    # The admin/person who assigned it
    assigned_by_user: Mapped["User"] = relationship(
        back_populates="assigned_roles", foreign_keys=[assigned_by]
    )


class RolePermission(Base):
    __tablename__ = "role_permission"
    
    rolePerm_id: Mapped[uuid.UUID] = mapped_column(
        UUID, primary_key=True, nullable=False, default=uuid.uuid7
    ) 

    role_id: Mapped[uuid.UUID] = mapped_column(
        ForeignKey("roles.role_id"), nullable=False
    )

    perm_id: Mapped[uuid.UUID] = mapped_column(
        ForeignKey("permission.perm_id"), nullable=False
    )
    
    __table_args__ = (
        UniqueConstraint(
            "role_id",
            "perm_id",
            name="uq_role_permission"
        ),
    )

    role: Mapped["Role"] = relationship(back_populates="rolePermission")
    permission: Mapped["Permission"] = relationship(back_populates="rolePermission")


class RefreshToken(Base):
    __tablename__ = "refresh_token"

    refreshToken_id: Mapped[uuid.UUID] = mapped_column(
        UUID, primary_key=True, nullable=False, default=uuid.uuid7
    )

    user_id: Mapped[uuid.UUID] = mapped_column(
        ForeignKey("users.user_id"), nullable=False
    )

    token_hash: Mapped[str] = mapped_column(TEXT, nullable=False)
    expires_at: Mapped[datetime] = mapped_column(
        DateTime(timezone=True), nullable=False
    )
    revoked_at: Mapped[datetime] = mapped_column(DateTime(timezone=True), nullable=True)
    created_at: Mapped[datetime] = mapped_column(
        DateTime(timezone=True), server_default=func.now(), nullable=False
    )

    user: Mapped["User"] = relationship(back_populates="refreshToken")


class EmailVerificationToken(Base):
    __tablename__ = "email_verification_token"

    evt_id: Mapped[uuid.UUID] = mapped_column(
        UUID, primary_key=True, nullable=False, default=uuid.uuid7
    )

    user_id: Mapped[uuid.UUID] = mapped_column(
        ForeignKey("users.user_id"), nullable=False, unique=True
    )
    token_hash: Mapped[str] = mapped_column(TEXT, nullable=False)
    expires_at: Mapped[datetime] = mapped_column(
        DateTime(timezone=True), nullable=False
    )
    used_at: Mapped[datetime] = mapped_column(DateTime(timezone=True), nullable=True)

    user: Mapped["User"] = relationship(back_populates="email_verification_token")


class PasswordResetToken(Base):
    __tablename__ = "password_reset_token"

    prt_id: Mapped[uuid.UUID] = mapped_column(
        UUID, primary_key=True, nullable=False, default=uuid.uuid7
    )

    user_id: Mapped[uuid.UUID] = mapped_column(
        ForeignKey("users.user_id"), nullable=False
    )
    token_hash: Mapped[str] = mapped_column(TEXT, nullable=False)
    expires_at: Mapped[datetime] = mapped_column(
        DateTime(timezone=True), nullable=False
    )
    used_at: Mapped[datetime] = mapped_column(DateTime(timezone=True), nullable=True)

    user: Mapped["User"] = relationship(back_populates="pass_reset_token")


class ActivityLog(Base):
    __tablename__ = "activity_log"

    activityLog_id: Mapped[uuid.UUID] = mapped_column(
        UUID, primary_key=True, nullable=False, default=uuid.uuid7
    )

    actor_id: Mapped[uuid.UUID] = mapped_column(
        ForeignKey("users.user_id"), nullable=False
    )

    action: Mapped[str] = mapped_column(VARCHAR(100), nullable=False)
    entity_type: Mapped[str] = mapped_column(VARCHAR(100), nullable=False)
    entity_id: Mapped[uuid.UUID | None] = mapped_column(
        UUID, nullable=True
    )
    meta_data: Mapped[dict[str, Any]] = mapped_column(JSONB, nullable=False)
    ip_address: Mapped[str] = mapped_column(INET, nullable=False)
    user_agent: Mapped[str] = mapped_column(TEXT, nullable=False)
    created_at: Mapped[datetime] = mapped_column(
        DateTime(timezone=True), server_default=func.now(), nullable=False
    )

    actor: Mapped["User"] = relationship(back_populates="users_activityLogs")