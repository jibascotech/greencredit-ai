"""
Financial Inclusion Prediction Endpoints
"""

from fastapi import APIRouter, HTTPException, status
from ..models.inclusion_schema import (
    InclusionPredictionRequest,
    InclusionPredictionResponse,
)
from ..services.inclusion_service import FinancialInclusionService

router = APIRouter(prefix="/inclusion", tags=["Financial Inclusion"])


@router.post(
    "/predict",
    response_model=InclusionPredictionResponse,
    status_code=status.HTTP_200_OK,
    summary="Predict Financial Inclusion & Alternative Credit Tier",
)
async def predict_inclusion(payload: InclusionPredictionRequest):
    """
    Evaluates applicant indicators (demographics, mobile money, utility payment consistency)
    to estimate financial inclusion probability and alternative creditworthiness.
    """
    try:
        return FinancialInclusionService.predict(payload)
    except Exception as e:
        raise HTTPException(
            status_code=status.HTTP_500_INTERNAL_SERVER_ERROR,
            detail=f"Inclusion prediction error: {str(e)}",
        )


@router.get(
    "/indicators",
    summary="List Recognized Financial Inclusion Indicators",
)
async def list_indicators():
    """
    Returns list of variables monitored in the financial inclusion scoring pipeline.
    """
    return {
        "benchmark_dataset_reference": "Kaggle Financial Inclusion in Africa & IMF Financial Access Survey (FAS)",
        "indicators": [
            {"name": "mobile_money_access", "type": "boolean", "importance": "high"},
            {"name": "utility_bill_payment_rate", "type": "float [0.0 - 1.0]", "importance": "high"},
            {"name": "monthly_income_usd", "type": "float", "importance": "medium"},
            {"name": "informal_income_ratio", "type": "float [0.0 - 1.0]", "importance": "medium"},
            {"name": "savings_frequency", "type": "categorical", "importance": "medium"},
            {"name": "formal_bank_account", "type": "boolean", "importance": "low_to_medium"},
        ],
    }
