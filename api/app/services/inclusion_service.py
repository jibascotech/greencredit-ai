"""
GreenCredit AI - Financial Inclusion Prediction Service
10Alytics Global Hackathon 2026 - Finance Track
"""

import math
from typing import List, Dict, Any
from ..models.inclusion_schema import (
    InclusionPredictionRequest,
    InclusionPredictionResponse,
    FeatureContribution,
)


class FinancialInclusionService:
    """
    Baseline scoring service for financial inclusion assessment.
    
    NOTE ON MODEL STATUS:
    This service implements a baseline heuristic scoring architecture for foundation
    readiness. In subsequent phases, it will integrate Scikit-learn models trained
    on datasets such as Kaggle's Financial Inclusion in Africa and IMF Financial Access Survey (FAS).
    """

    MODEL_VERSION = "v0.1.0-baseline-heuristic"

    @classmethod
    def predict(cls, data: InclusionPredictionRequest) -> InclusionPredictionResponse:
        score_points = 50.0  # Base prior score
        drivers: List[FeatureContribution] = []

        # 1. Mobile Money Access Indicator (Strong positive inclusion proxy in emerging markets)
        if data.mobile_money_access:
            score_points += 15.0
            drivers.append(
                FeatureContribution(
                    feature="Mobile Money History",
                    impact="positive",
                    weight=0.25,
                    explanation="Demonstrates active digital payment transaction trail and financial engagement.",
                )
            )
        else:
            score_points -= 10.0
            drivers.append(
                FeatureContribution(
                    feature="Mobile Money Access",
                    impact="negative",
                    weight=-0.18,
                    explanation="Absence of mobile wallet limits digital transactional verification.",
                )
            )

        # 2. Utility Bill Payment Rate (Alternative credit proxy)
        if data.utility_bill_payment_rate >= 0.8:
            score_points += 14.0 * data.utility_bill_payment_rate
            drivers.append(
                FeatureContribution(
                    feature="Utility Payment Consistency",
                    impact="positive",
                    weight=0.22,
                    explanation=f"High rate ({int(data.utility_bill_payment_rate * 100)}%) of reliable utility bill settlements.",
                )
            )
        elif data.utility_bill_payment_rate < 0.5:
            score_points -= 12.0
            drivers.append(
                FeatureContribution(
                    feature="Utility Payment Consistency",
                    impact="negative",
                    weight=-0.20,
                    explanation="Sub-50% on-time utility settlements suggests cashflow volatility.",
                )
            )

        # 3. Monthly Income & Informal Ratio
        if data.monthly_income_usd >= 1000:
            score_points += 12.0
            drivers.append(
                FeatureContribution(
                    feature="Monthly Income Level",
                    impact="positive",
                    weight=0.18,
                    explanation="Solid income baseline provides debt-service capacity.",
                )
            )
        elif data.monthly_income_usd >= 300:
            score_points += 6.0
        else:
            score_points -= 5.0
            drivers.append(
                FeatureContribution(
                    feature="Monthly Income Level",
                    impact="negative",
                    weight=-0.12,
                    explanation="Lower income bracket requires micro-tranche lending structures.",
                )
            )

        # Informal income buffer
        if data.informal_income_ratio > 0.7:
            score_points -= 4.0
            drivers.append(
                FeatureContribution(
                    feature="High Informal Income Share",
                    impact="negative",
                    weight=-0.08,
                    explanation="Heavy reliance on undocumented informal earnings increases verification friction.",
                )
            )

        # 4. Savings Frequency
        savings_map = {
            "weekly": (8.0, "positive", 0.12, "Disciplined weekly savings habits establish cash resilience."),
            "monthly": (5.0, "positive", 0.08, "Regular monthly savings behavior."),
            "irregular": (-2.0, "neutral", -0.04, "Occasional or variable savings reserves."),
            "never": (-8.0, "negative", -0.15, "No documented savings buffer."),
        }
        pts, impact, weight, expl = savings_map.get(data.savings_frequency, (0.0, "neutral", 0.0, "Unspecified."))
        score_points += pts
        drivers.append(
            FeatureContribution(
                feature="Savings Regularity",
                impact=impact,
                weight=weight,
                explanation=expl,
            )
        )

        # 5. Formal Bank Account
        if data.formal_bank_account:
            score_points += 8.0
            drivers.append(
                FeatureContribution(
                    feature="Existing Banking Relationship",
                    impact="positive",
                    weight=0.10,
                    explanation="Tier-1 bank account provides cross-verifiable banking records.",
                )
            )

        # Bound score between 5.0 and 95.0
        final_normalized_score = max(5.0, min(95.0, score_points))
        inclusion_prob = round(final_normalized_score / 100.0, 4)

        # Synthetic Credit Score mapping (range 300 to 850)
        credit_score = int(300 + (inclusion_prob * 550))

        # Risk Tier assignment
        if inclusion_prob >= 0.70:
            tier = "Tier 1 - Low Risk"
        elif inclusion_prob >= 0.45:
            tier = "Tier 2 - Moderate Risk"
        else:
            tier = "Tier 3 - High Risk"

        confidence = round(0.78 + (0.15 * (1.0 - abs(inclusion_prob - 0.5))), 3)

        return InclusionPredictionResponse(
            applicant_name=data.applicant_name,
            country=data.country,
            inclusion_probability=inclusion_prob,
            predicted_credit_tier=tier,
            estimated_credit_score=credit_score,
            ai_confidence_score=confidence,
            key_drivers=drivers,
            model_version=cls.MODEL_VERSION,
            is_demonstration_baseline=True,
            disclaimer="Architectural foundation model. To be calibrated against empirical datasets during model training.",
        )
