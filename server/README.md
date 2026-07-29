# NUClicks LMS V2 - Backend

Backend API for the NUClicks Learning Management System built with **FastAPI**, **SQLAlchemy**, and **PostgreSQL**.

## Tech Stack

| Library | Purpose |
|----------|---------|
| **FastAPI** | Modern Python web framework used to build REST APIs with automatic request validation and interactive API documentation. |
| **Uvicorn** | ASGI server that runs the FastAPI application and serves incoming HTTP requests. |
| **SQLAlchemy 2.0** | Object Relational Mapper (ORM) used to interact with the PostgreSQL database using Python models instead of raw SQL. |
| **Alembic** | Database migration tool used to version and manage schema changes over time. |
| **psycopg** | PostgreSQL database driver used by SQLAlchemy to communicate with the database. |
| **Pydantic** | Data validation and serialization library used by FastAPI for request and response models. *(Installed automatically with FastAPI.)* |
| **python-dotenv** | Loads environment variables from a `.env` file during development. |
| **python-jose** | Handles JSON Web Token (JWT) creation and verification for authentication. |
| **passlib** | Securely hashes and verifies user passwords using algorithms such as bcrypt. |
| **python-multipart** | Enables handling of file uploads and HTML form data. |

---

## Development Dependencies

| Library | Purpose |
|----------|---------|
| **Ruff** | Fast Python linter that detects code quality issues, unused imports, and common mistakes. |
| **Black** | Automatically formats Python code to maintain a consistent style across the project. |
| **isort** | Automatically sorts and groups Python imports. |
| **Pytest** | Framework for writing and running automated tests. |

---

## Package Management

This project uses **uv** for dependency management and virtual environments.

### Install dependencies

```bash
uv sync
```

### Add a new dependency

```bash
uv add package-name
```

### Add a development dependency

```bash
uv add --dev package-name
```

### Run the application

```bash
uv run uvicorn server.main:app --app-dir src --reload
```

---

## Project Structure

```
src/
└── server/
    ├── api/            # API routes/endpoints
    ├── core/           # Configuration and security
    ├── db/             # Database connection and migrations
    ├── models/         # SQLAlchemy models
    ├── schemas/        # Pydantic schemas
    ├── services/       # Business logic
    ├── repositories/   # Database access layer
    ├── utils/          # Helper functions
    ├── __init__.py
    └── main.py
```

---

## Why These Libraries?

- **FastAPI** handles HTTP requests and responses.
- **Uvicorn** runs the FastAPI application.
- **SQLAlchemy** maps Python objects to database tables.
- **Alembic** keeps the database schema synchronized with the codebase.
- **psycopg** allows Python to connect to PostgreSQL.
- **Pydantic** validates incoming and outgoing data.
- **python-dotenv** keeps secrets and configuration outside the source code.
- **python-jose** generates and validates JWT access tokens.
- **passlib** ensures passwords are never stored in plain text.
- **python-multipart** supports file uploads and form submissions.
- **Ruff**, **Black**, and **isort** maintain clean and consistent code.
- **Pytest** helps ensure features continue to work through automated testing.