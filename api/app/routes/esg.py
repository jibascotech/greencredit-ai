"""
Sustainable Business & ESG Assessment Endpoints
"""

from fastapi import APIRouter, HTTPException, status
from ..models.esg_schema import (
    ESGAssessmentRequest,
    ESGAssessmentResponse,
)
from ..services.esg_service import SustainableBusinessService

router = APIRouter(prefix="/esg", tags=["Sustainable Business & ESG"])


@router.post(
    "/assess",
    response_model=ESGAssessmentResponse,
    status_code=status.HTTP_200_OK,
    summary="Assess Enterprise Sustainability & Green Credit Eligibility",
)
async def assess_esg(payload: ESGAssessmentRequest):
    """
    Evaluates enterprise environmental, social, and governance indicators,
    calculates composite ESG score, and generates green financing eligibility.
    """
    try:
        return SustainableBusinessService.assess(payload)
    except Exception as e:
        raise HTTPException(
            status_code=status.HTTP_500_INTERNAL_SERVER_ERROR,
            detail=f"ESG assessment error: {str(e)}",
        )


@router.get(
    "/benchmarks",
    summary="List Green Lending Standards & Benchmarks",
)
async def list_benchmarks():
    """
    Returns green lending qualification tiers and discount thresholds.
    """
    return {
        "frameworks": ["LMA Green Loan Principles", "IFC Performance Standards", "EU Taxonomy Guidance"],
        "tiers": [
            {"tier": "Dark Green (AAA)", "min_esg_score": 80.0, "interest_discount_bps": 75},
            {"tier": "Light Green (AA)", "min_esg_score": 68.0, "interest_discount_bps": 50},
            {"tier": "Transition (A)", "min_esg_score": 55.0, "interest_discount_bps": 25},
            {"tier": "Standard (Neutral)", "min_esg_score": 40.0, "interest_discount_bps": 0},
            {"tier": "Ineligible", "min_esg_score": 0.0, "interest_discount_bps": 0},
        ],
    }
