"""
GreenCredit AI - Sustainable Business & ESG Assessment Service
10Alytics Global Hackathon 2026 - Finance Track
"""

from typing import List, Tuple
from ..models.esg_schema import ESGAssessmentRequest, ESGAssessmentResponse


class SustainableBusinessService:
    """
    Multi-pillar ESG scoring and green credit evaluation service.
    
    Adheres to international sustainable finance frameworks (e.g. Green Loan Principles,
    IFC Performance Standards, EU Taxonomy for sustainable activities).
    """

    MODEL_VERSION = "v0.1.0-esg-standard"

    @classmethod
    def assess(cls, data: ESGAssessmentRequest) -> ESGAssessmentResponse:
        highlights: List[str] = []
        improvements: List[str] = []

        # -------------------------------------------------------------
        # 1. Environmental Pillar Calculation (Weight: 40%)
        # -------------------------------------------------------------
        e_subscores: List[float] = []

        # Renewable Energy Ratio (0 - 100%)
        e_subscores.append(data.renewable_energy_ratio)
        if data.renewable_energy_ratio >= 50.0:
            highlights.append(f"High renewable energy dependency ({data.renewable_energy_ratio:.1f}% clean energy mix).")
        else:
            improvements.append("Increase on-site or purchased renewable energy share above 50%.")

        # Waste Diversion Rate (0 - 100%)
        e_subscores.append(data.waste_diversion_rate)
        if data.waste_diversion_rate >= 70.0:
            highlights.append(f"Exemplary circular economy practices ({data.waste_diversion_rate:.1f}% waste diversion).")
        else:
            improvements.append("Implement circular waste segregation and recycling programs.")

        # Water Conservation
        if data.water_conservation_practices:
            e_subscores.append(85.0)
            highlights.append("Active water conservation, catchment, or efficient usage systems.")
        else:
            e_subscores.append(30.0)
            improvements.append("Adopt water management audits and recycling infrastructure.")

        # Carbon Intensity check (lower is better, benchmark ~ 0.5 kg/k$)
        if data.carbon_intensity_kg_per_revenue <= 0.3:
            e_subscores.append(90.0)
            highlights.append("Low carbon intensity relative to industry sector norms.")
        elif data.carbon_intensity_kg_per_revenue <= 0.6:
            e_subscores.append(70.0)
        else:
            e_subscores.append(40.0)
            improvements.append("Conduct carbon footprint audit to mitigate Scope 1 and Scope 2 emissions.")

        environmental_score = round(sum(e_subscores) / len(e_subscores), 2)

        # -------------------------------------------------------------
        # 2. Social Pillar Calculation (Weight: 30%)
        # -------------------------------------------------------------
        s_subscores: List[float] = []

        # Fair Wage
        if data.fair_wage_certified:
            s_subscores.append(90.0)
            highlights.append("Fair living wage certification provides workforce stability.")
        else:
            s_subscores.append(45.0)
            improvements.append("Pursue fair wage accreditation and transparent compensation audits.")

        # Female Leadership Ratio
        s_subscores.append(data.female_leadership_ratio)
        if data.female_leadership_ratio >= 40.0:
            highlights.append(f"Progressive gender equity ({data.female_leadership_ratio:.1f}% female leadership).")
        else:
            improvements.append("Enhance gender diversity in executive and board appointments.")

        # Community Reinvestment (Benchmark ~ 2% to 5%)
        comm_score = min(100.0, data.community_reinvestment_rate * 20.0)
        s_subscores.append(comm_score)
        if data.community_reinvestment_rate >= 3.0:
            highlights.append(f"Substantial community reinvestment commitment ({data.community_reinvestment_rate:.1f}% of profits).")

        social_score = round(sum(s_subscores) / len(s_subscores), 2)

        # -------------------------------------------------------------
        # 3. Governance Pillar Calculation (Weight: 30%)
        # -------------------------------------------------------------
        g_subscores: List[float] = []

        # Compliance Audit
        if data.compliance_audit_passed:
            g_subscores.append(95.0)
        else:
            g_subscores.append(25.0)
            improvements.append("Resolve pending statutory and environmental compliance audit observations.")

        # Anti-Bribery Policy
        if data.anti_bribery_policy:
            g_subscores.append(90.0)
        else:
            g_subscores.append(30.0)
            improvements.append("Draft and enact comprehensive anti-bribery and whistleblower policies.")

        # Reporting Transparency
        g_subscores.append(data.reporting_transparency_score)
        if data.reporting_transparency_score >= 80.0:
            highlights.append("Robust audited financial and sustainability reporting transparency.")
        else:
            improvements.append("Adopt standardized IFRS or GRI reporting protocols.")

        governance_score = round(sum(g_subscores) / len(g_subscores), 2)

        # -------------------------------------------------------------
        # 4. Composite ESG Score & Green Lending Tier Determination
        # -------------------------------------------------------------
        # Weights: E = 0.40, S = 0.30, G = 0.30
        composite_esg_score = round(
            (environmental_score * 0.40) + (social_score * 0.30) + (governance_score * 0.30), 2
        )

        if composite_esg_score >= 80.0 and data.compliance_audit_passed:
            green_eligible = True
            green_tier = "Dark Green (AAA)"
            discount_bps = 75  # 0.75% interest discount
        elif composite_esg_score >= 68.0 and data.compliance_audit_passed:
            green_eligible = True
            green_tier = "Light Green (AA)"
            discount_bps = 50  # 0.50% interest discount
        elif composite_esg_score >= 55.0:
            green_eligible = True
            green_tier = "Transition (A)"
            discount_bps = 25  # 0.25% interest discount
        elif composite_esg_score >= 40.0:
            green_eligible = False
            green_tier = "Standard (Neutral)"
            discount_bps = 0
        else:
            green_eligible = False
            green_tier = "Ineligible"
            discount_bps = 0

        return ESGAssessmentResponse(
            business_name=data.business_name,
            industry_sector=data.industry_sector,
            environmental_score=environmental_score,
            social_score=social_score,
            governance_score=governance_score,
            composite_esg_score=composite_esg_score,
            green_credit_eligible=green_eligible,
            green_tier=green_tier,
            recommended_interest_discount_bps=discount_bps,
            sustainability_highlights=highlights,
            improvement_recommendations=improvements,
            model_version=cls.MODEL_VERSION,
            is_demonstration_baseline=True,
            disclaimer="Initial scoring is taxonomy-aligned. Verified impact ratings will incorporate third-party audits.",
        )
