"""
GreenCredit AI - Financial Inclusion Prediction Service
10Alytics Global Hackathon 2026 - Finance Track

Integrates the genuinely trained Gradient Boosting ML model with graceful
heuristic baseline fallback.
"""

import logging
from typing import List, Dict, Any
from ..models.inclusion_schema import (
    InclusionPredictionRequest,
    InclusionPredictionResponse,
    FeatureContribution,
)
from ..ml.model_loader import ModelManager

logger = logging.getLogger("greencredit.inclusion")


class FinancialInclusionService:
    """
    Financial inclusion scoring service.
    Directs inference to the trained Gradient Boosting Classifier (v1.0.0),
    with explicit heuristic fallback if the artifact is unavailable.
    """

    HEURISTIC_VERSION = "v0.1.0-baseline-heuristic"

    @classmethod
    def predict(cls, data: InclusionPredictionRequest) -> InclusionPredictionResponse:
        mm = ModelManager.get_instance()

        if mm.is_loaded:
            try:
                # Convert Pydantic request to dictionary
                req_dict = data.model_dump()
                ml_res = mm.predict(req_dict)

                prob = ml_res["inclusion_probability"]
                pred_class = ml_res["predicted_bank_account"]
                pred_label = ml_res["predicted_class_label"]
                model_name = ml_res["model_name"]
                model_version = ml_res["model_version"]
                conf = ml_res["confidence_score"]

                # Backward compatibility tier and synthetic score
                if prob >= 0.70:
                    tier = "Tier 1 - Low Barrier"
                elif prob >= 0.45:
                    tier = "Tier 2 - Moderate Barrier"
                else:
                    tier = "Tier 3 - High Barrier"
                credit_score = int(300 + (prob * 550))

                drivers = [
                    FeatureContribution(
                        feature=d["feature"],
                        impact=d["impact"],
                        weight=d["weight"],
                        explanation=d["explanation"]
                    )
                    for d in ml_res["key_drivers"]
                ]

                return InclusionPredictionResponse(
                    applicant_name=data.applicant_name,
                    country=data.country,
                    inclusion_probability=prob,
                    predicted_bank_account=pred_class,
                    predicted_class_label=pred_label,
                    model_used=ml_res["model_used"],
                    model_name=model_name,
                    model_version=model_version,
                    is_trained_ml=True,
                    is_demonstration_baseline=False,
                    confidence_score=conf,
                    ai_confidence_score=conf,
                    predicted_credit_tier=tier,
                    estimated_credit_score=credit_score,
                    key_drivers=drivers,
                    features_consumed=ml_res["features_consumed"],
                    features_supplementary=ml_res["features_supplementary"],
                    disclaimer=(
                        "Trained Machine Learning Model (Gradient Boosting). Target predicts formal bank account "
                        "ownership using survey benchmarks from East Africa (N=23,524). It serves as an empirical "
                        "inclusion indicator and does NOT constitute a credit underwriting decision."
                    )
                )
            except Exception as e:
                logger.error(f"Inference error with trained model; triggering baseline fallback: {e}")
                return cls.predict_heuristic(data, fallback_reason=f"Runtime error in trained model: {str(e)}")
        else:
            logger.warning(f"Trained model not loaded ({mm.load_error}); using baseline heuristic fallback.")
            return cls.predict_heuristic(data, fallback_reason=mm.load_error or "Model bundle not loaded")

    @classmethod
    def predict_heuristic(cls, data: InclusionPredictionRequest, fallback_reason: str = "Fallback mode active") -> InclusionPredictionResponse:
        """
        Preserved baseline heuristic algorithm.
        Invoked explicitly when trained ML artifacts are missing or corrupted.
        """
        score_points = 50.0
        drivers: List[FeatureContribution] = []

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

        if data.utility_bill_payment_rate >= 0.8:
            score_points += 14.0 * data.utility_bill_payment_rate
            drivers.append(
                FeatureContribution(
                    feature="Utility Payment Consistency",
                    impact="positive",
                    weight=0.22,
                    explanation=f"High rate ({int(data.utility_bill_payment_rate * 100)}%) of reliable utility settlements.",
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

        final_score = max(5.0, min(95.0, score_points))
        prob = round(final_score / 100.0, 4)
        credit_score = int(300 + (prob * 550))
        tier = "Tier 1 - Low Risk" if prob >= 0.70 else ("Tier 2 - Moderate Risk" if prob >= 0.45 else "Tier 3 - High Risk")
        conf = round(0.78 + (0.15 * (1.0 - abs(prob - 0.5))), 3)

        return InclusionPredictionResponse(
            applicant_name=data.applicant_name,
            country=data.country,
            inclusion_probability=prob,
            predicted_bank_account=1 if prob >= 0.50 else 0,
            predicted_class_label="Banked (Baseline Estimate)" if prob >= 0.50 else "Unbanked (Baseline Estimate)",
            model_used=f"Baseline Heuristic Fallback ({fallback_reason})",
            model_name="Rule-based Heuristic",
            model_version=cls.HEURISTIC_VERSION,
            is_trained_ml=False,
            is_demonstration_baseline=True,
            confidence_score=conf,
            ai_confidence_score=conf,
            predicted_credit_tier=tier,
            estimated_credit_score=credit_score,
            key_drivers=drivers,
            features_consumed=["mobile_money_access", "utility_bill_payment_rate", "monthly_income_usd", "savings_frequency"],
            features_supplementary=[],
            disclaimer="Architectural baseline heuristic score. Fallback active."
        )
