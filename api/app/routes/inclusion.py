"""
Financial Inclusion Prediction Endpoints
10Alytics Global Hackathon 2026 - Finance Track
"""

from fastapi import APIRouter, HTTPException, status
from ..models.inclusion_schema import (
    InclusionPredictionRequest,
    InclusionPredictionResponse,
)
from ..services.inclusion_service import FinancialInclusionService
from ..ml.model_loader import ModelManager

router = APIRouter(prefix="/inclusion", tags=["Financial Inclusion"])


@router.post(
    "/predict",
    response_model=InclusionPredictionResponse,
    status_code=status.HTTP_200_OK,
    summary="Predict Financial Inclusion & Bank Account Ownership",
)
async def predict_inclusion(payload: InclusionPredictionRequest):
    """
    Evaluates individual demographic, occupational, and alternative markers
    using the trained Gradient Boosting Classifier (v1.0.0) to estimate formal bank
    account ownership probability with explainable feature attribution.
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
        "benchmark_dataset_reference": "Kaggle / Zindi Financial Inclusion in Africa (N=23,524)",
        "target": "bank_account (1 = Has Bank Account, 0 = Unbanked)",
        "features_consumed_by_ml": [
            {"name": "country", "type": "categorical (Kenya, Rwanda, Tanzania, Uganda)", "importance": 0.040},
            {"name": "location_type", "type": "categorical (Urban, Rural)", "importance": 0.015},
            {"name": "cellphone_access", "type": "binary (Yes, No)", "importance": 0.050},
            {"name": "gender_of_respondent", "type": "categorical (Male, Female)", "importance": 0.005},
            {"name": "relationship_with_head", "type": "categorical", "importance": 0.002},
            {"name": "marital_status", "type": "categorical", "importance": 0.001},
            {"name": "education_level", "type": "categorical (Primary, Secondary, Tertiary, etc.)", "importance": 0.084},
            {"name": "job_type", "type": "categorical (Formal, Self-employed, Informal)", "importance": 0.045},
            {"name": "age_of_respondent", "type": "numeric (years >= 16)", "importance": 0.028},
            {"name": "household_size", "type": "numeric (count)", "importance": 0.001}
        ],
        "supplementary_fintech_markers": [
            {"name": "monthly_income_usd", "type": "numeric", "role": "debt service capacity"},
            {"name": "informal_income_ratio", "type": "float [0.0 - 1.0]", "role": "cashflow volatility"},
            {"name": "savings_frequency", "type": "categorical", "role": "liquidity buffer"},
            {"name": "utility_bill_payment_rate", "type": "float [0.0 - 1.0]", "role": "repayment discipline"}
        ]
    }


@router.get(
    "/model-info",
    summary="Inspect Active ML Model Metadata & Audit Parameters",
)
async def get_model_info():
    """
    Returns live model registry information, active model version,
    and empirical validation benchmarks.
    """
    mm = ModelManager.get_instance()
    return {
        "is_trained_ml_active": mm.is_loaded,
        "metadata": mm.metadata
    }
