"""
GreenCredit AI - Financial Inclusion Prediction Schemas
"""

from pydantic import BaseModel, Field
from typing import List


class FeatureContribution(BaseModel):
    feature: str = Field(..., description="Name of the predictive indicator")
    impact: str = Field(..., description="'positive', 'negative', or 'neutral'")
    weight: float = Field(..., description="Normalized contribution score between -1.0 and 1.0")
    explanation: str = Field(..., description="Human-readable explanation of impact")


class InclusionPredictionRequest(BaseModel):
    applicant_name: str = Field(..., json_schema_extra={"example": "Amara Diallo"}, description="Applicant or business owner full name")
    country: str = Field(default="Kenya", json_schema_extra={"example": "Kenya"}, description="Country of residence / operation")
    region_type: str = Field(default="semi-urban", json_schema_extra={"example": "semi-urban"}, description="'urban', 'semi-urban', or 'rural'")
    gender: str = Field(..., json_schema_extra={"example": "female"}, description="'female', 'male', 'other', or 'undisclosed'")
    age: int = Field(..., ge=18, le=100, json_schema_extra={"example": 32}, description="Age in years")
    education_level: str = Field(default="secondary", json_schema_extra={"example": "secondary"}, description="'none', 'primary', 'secondary', 'tertiary', 'vocational'")
    mobile_money_access: bool = Field(default=True, json_schema_extra={"example": True}, description="Whether applicant uses mobile money wallets")
    formal_bank_account: bool = Field(default=False, json_schema_extra={"example": False}, description="Whether applicant possesses a formal bank account")
    monthly_income_usd: float = Field(..., ge=0, json_schema_extra={"example": 450.0}, description="Estimated monthly income in USD")
    informal_income_ratio: float = Field(default=0.4, ge=0.0, le=1.0, json_schema_extra={"example": 0.4}, description="Proportion of income derived from informal economy")
    savings_frequency: str = Field(default="monthly", json_schema_extra={"example": "monthly"}, description="'never', 'irregular', 'monthly', 'weekly'")
    utility_bill_payment_rate: float = Field(default=0.85, ge=0.0, le=1.0, json_schema_extra={"example": 0.85}, description="Proportion of on-time utility / airtime payments")


class InclusionPredictionResponse(BaseModel):
    applicant_name: str
    country: str
    inclusion_probability: float = Field(..., description="Calculated probability (0.0 to 1.0) of successful credit inclusion")
    predicted_credit_tier: str = Field(..., description="Risk tier classification: Tier 1, Tier 2, or Tier 3")
    estimated_credit_score: int = Field(..., description="Estimated synthetic credit score on 300-850 range")
    ai_confidence_score: float = Field(..., description="Model epistemic confidence score")
    key_drivers: List[FeatureContribution] = Field(..., description="Explainable feature breakdown")
    model_version: str = Field(default="v0.1.0-baseline-heuristic")
    is_demonstration_baseline: bool = Field(default=True, description="Flag indicating foundation baseline heuristic; not final verified ML production artifact")
    disclaimer: str = Field(
        default="This is an architectural baseline score developed for foundation testing. Final production model will be trained on authenticated IMF / Kaggle financial inclusion benchmarks."
    )
