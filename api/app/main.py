"""
GreenCredit AI - FastAPI Application Entry Point
10Alytics Global Hackathon 2026 - Finance Track
"""

from fastapi import FastAPI
from fastapi.middleware.cors import CORSMiddleware
from .config import settings
from .routes.health import router as health_router
from .routes.inclusion import router as inclusion_router
from .routes.esg import router as esg_router

app = FastAPI(
    title=settings.PROJECT_NAME,
    version=settings.VERSION,
    description=settings.DESCRIPTION,
    docs_url="/docs",
    redoc_url="/redoc",
)

# Enable CORS for PHP Web Application Integration
app.add_middleware(
    CORSMiddleware,
    allow_origins=settings.ALLOWED_ORIGINS,
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

# Register Sub-routers
app.include_router(health_router)
app.include_router(inclusion_router, prefix=settings.API_V1_STR)
app.include_router(esg_router, prefix=settings.API_V1_STR)


@app.get("/", tags=["Root"])
async def root():
    return {
        "platform": "GreenCredit AI",
        "tagline": "Intelligent Finance. Sustainable Future.",
        "hackathon": "10Alytics Global Hackathon 2026 - Finance Track",
        "status": "operational",
        "docs_url": "/docs",
        "health_check": "/health",
        "api_v1": settings.API_V1_STR,
    }
