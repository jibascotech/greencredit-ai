"""
Health & System Status Routes
10Alytics Global Hackathon 2026 - Finance Track
"""

from fastapi import APIRouter
from datetime import datetime, timezone
import sys
from ..config import settings
from ..ml.model_loader import ModelManager

router = APIRouter(tags=["Health & Status"])


@router.get("/health")
async def health_check():
    """
    Service health check endpoint.
    Used by PHP frontend to monitor microservice connectivity and active ML model status.
    """
    mm = ModelManager.get_instance()
    ml_status = "operational (trained model v1.0.0 active)" if mm.is_loaded else f"operational (heuristic fallback active: {mm.load_error})"

    return {
        "status": "online",
        "service": settings.PROJECT_NAME,
        "version": settings.VERSION,
        "environment": "active",
        "python_version": sys.version.split()[0],
        "timestamp": datetime.now(timezone.utc).isoformat(),
        "modules": {
            "financial_inclusion": ml_status,
            "sustainable_business_esg": "operational",
            "explainable_ai": "operational",
        },
        "ml_model": mm.metadata
    }
