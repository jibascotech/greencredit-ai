"""
GreenCredit AI - Sustainable Business & ESG Assessment Schemas
"""

from pydantic import BaseModel, Field
from typing import List


class ESGAssessmentRequest(BaseModel):
    business_name: str = Field(..., json_schema_extra={"example": "EcoHarvest Agro-Processing Ltd"}, description="Registered or trading business name")
    industry_sector: str = Field(..., json_schema_extra={"example": "Agriculture & Food Processing"}, description="Sector of operation")
    country: str = Field(default="Rwanda", json_schema_extra={"example": "Rwanda"}, description="Primary country of operations")
    annual_turnover_usd: float = Field(..., ge=0, json_schema_extra={"example": 120000.0}, description="Annual revenue in USD")
    employee_count: int = Field(..., ge=1, json_schema_extra={"example": 24}, description="Number of full-time and part-time workers")
    
    # Environmental (E) Indicators
    carbon_intensity_kg_per_revenue: float = Field(
        default=0.45, ge=0.0, json_schema_extra={"example": 0.45}, description="Estimated kg CO2e emitted per USD 1,000 revenue"
    )
    renewable_energy_ratio: float = Field(
        default=65.0, ge=0.0, le=100.0, json_schema_extra={"example": 65.0}, description="Percentage of energy consumed from renewable sources (0-100%)"
    )
    waste_diversion_rate: float = Field(
        default=80.0, ge=0.0, le=100.0, json_schema_extra={"example": 80.0}, description="Percentage of waste recycled or diverted from landfills (0-100%)"
    )
    water_conservation_practices: bool = Field(
        default=True, json_schema_extra={"example": True}, description="Active rainwater harvesting, water recycling, or drip systems"
    )

    # Social (S) Indicators
    fair_wage_certified: bool = Field(
        default=True, json_schema_extra={"example": True}, description="Wages meet or exceed regional living wage standards"
    )
    female_leadership_ratio: float = Field(
        default=50.0, ge=0.0, le=100.0, json_schema_extra={"example": 50.0}, description="Percentage of management / board roles held by women (0-100%)"
    )
    community_reinvestment_rate: float = Field(
        default=3.5, ge=0.0, le=100.0, json_schema_extra={"example": 3.5}, description="Percentage of net profit reinvested in local community initiatives"
    )

    # Governance (G) Indicators
    compliance_audit_passed: bool = Field(
        default=True, json_schema_extra={"example": True}, description="Clean regulatory, tax, and environmental compliance record"
    )
    anti_bribery_policy: bool = Field(
        default=True, json_schema_extra={"example": True}, description="Formally adopted anti-corruption and code of ethics policy"
    )
    reporting_transparency_score: float = Field(
        default=85.0, ge=0.0, le=100.0, json_schema_extra={"example": 85.0}, description="Transparency index based on financial recordkeeping (0-100)"
    )


class ESGAssessmentResponse(BaseModel):
    business_name: str
    industry_sector: str
    environmental_score: float = Field(..., description="Environmental pillar score (0-100)")
    social_score: float = Field(..., description="Social pillar score (0-100)")
    governance_score: float = Field(..., description="Governance pillar score (0-100)")
    composite_esg_score: float = Field(..., description="Harmonized weighted ESG rating (0-100)")
    
    green_credit_eligible: bool = Field(..., description="Eligibility for preferential green finance")
    green_tier: str = Field(..., description="Classification: Dark Green (AAA), Light Green (AA), Transition (A), Standard (Neutral), or Ineligible")
    recommended_interest_discount_bps: int = Field(..., description="Recommended lending rate discount in basis points (e.g. 75 bps = 0.75%)")
    
    sustainability_highlights: List[str] = Field(..., description="Key sustainability strengths identified")
    improvement_recommendations: List[str] = Field(..., description="Actionable recommendations to enhance sustainability rating")
    
    model_version: str = Field(default="v0.1.0-esg-standard")
    is_demonstration_baseline: bool = Field(default=True, description="Architectural baseline algorithm; pending empirical calibration")
    disclaimer: str = Field(
        default="Scoring model reflects taxonomy-aligned baseline criteria. Rate discount is an illustrative demonstration benchmark, not an actual financing offer or guaranteed credit facility."
    )
