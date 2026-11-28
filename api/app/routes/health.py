"""
Health & System Status Routes
"""

from fastapi import APIRouter
from datetime import datetime, timezone
import sys
from ..config import settings

router = APIRouter(tags=["Health & Status"])


@router.get("/health")
async def health_check():
    """
    Service health check endpoint.
    Used by PHP frontend to monitor microservice connectivity.
    """
    return {
        "status": "online",
        "service": settings.PROJECT_NAME,
        "version": settings.VERSION,
        "environment": "active",
        "python_version": sys.version.split()[0],
        "timestamp": datetime.now(timezone.utc).isoformat(),
        "modules": {
            "financial_inclusion": "operational",
            "sustainable_business_esg": "operational",
            "explainable_ai": "operational",
        },
    }
