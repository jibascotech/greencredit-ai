"""
GreenCredit AI - FastAPI Configuration
"""

from pydantic_settings import BaseSettings, SettingsConfigDict
from typing import List


class Settings(BaseSettings):
    PROJECT_NAME: str = "GreenCredit AI Microservice"
    VERSION: str = "1.0.0-foundation"
    DESCRIPTION: str = (
        "AI-Powered Sustainable Finance Platform: Financial Inclusion & ESG Assessment Microservice "
        "built for the 10Alytics Global Hackathon 2026 Finance Track."
    )
    API_V1_STR: str = "/api/v1"
    
    # CORS Origins (Allow Localhost, Local Ports, and Production Vercel Deployments)
    ALLOWED_ORIGINS: List[str] = [
        "http://localhost",
        "http://127.0.0.1",
        "http://localhost:80",
        "http://localhost:8080",
        "http://127.0.0.1:8080",
        "http://localhost/green",
        "https://greencredit-ai.vercel.app",
        "https://greencredit.vercel.app",
    ]

    # Host & Port
    HOST: str = "127.0.0.1"
    PORT: int = 8000

    model_config = SettingsConfigDict(case_sensitive=True, env_file=".env")


settings = Settings()
