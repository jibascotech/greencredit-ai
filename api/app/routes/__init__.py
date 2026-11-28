"""
API Routes Package
"""
from .health import router as health_router
from .inclusion import router as inclusion_router
from .esg import router as esg_router

__all__ = ["health_router", "inclusion_router", "esg_router"]
