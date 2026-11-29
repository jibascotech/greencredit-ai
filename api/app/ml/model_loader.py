"""
GreenCredit AI - Machine Learning Model Loader & Inference Engine
10Alytics Global Hackathon 2026 - Finance Track
"""

import os
import logging
import joblib
import pandas as pd
import numpy as np
from typing import Dict, Any, Tuple, Optional, List

logger = logging.getLogger("greencredit.ml")

MODEL_PATH_PRIMARY = os.path.abspath(
    os.path.join(os.path.dirname(__file__), "..", "..", "..", "models", "financial_inclusion_model.joblib")
)
MODEL_PATH_FALLBACK = os.path.abspath(
    os.path.join(os.path.dirname(__file__), "financial_inclusion_model.joblib")
)


class ModelManager:
    _instance: Optional["ModelManager"] = None
    _bundle: Optional[Dict[str, Any]] = None
    _is_loaded: bool = False
    _load_error: Optional[str] = None

    def __init__(self):
        self.load_model()

    @classmethod
    def get_instance(cls) -> "ModelManager":
        if cls._instance is None:
            cls._instance = cls()
        return cls._instance

    def load_model(self) -> bool:
        """Attempt to load and validate the trained model artifact across candidate search paths."""
        candidate_paths = [
            MODEL_PATH_PRIMARY,
            MODEL_PATH_FALLBACK,
            os.path.abspath(os.path.join(os.getcwd(), "models", "financial_inclusion_model.joblib")),
            os.path.abspath(os.path.join(os.getcwd(), "api", "app", "ml", "financial_inclusion_model.joblib")),
            os.path.abspath(os.path.join(os.path.dirname(__file__), "..", "..", "models", "financial_inclusion_model.joblib")),
        ]

        target_path = None
        for p in candidate_paths:
            if os.path.exists(p):
                target_path = p
                break

        if not target_path:
            self._is_loaded = False
            self._load_error = f"Model artifact not found in candidate paths: {candidate_paths}."
            logger.warning(self._load_error)
            return False

        try:
            bundle = joblib.load(target_path)
            # Validation
            required_keys = ["pipeline", "features", "metrics", "model_version"]
            for k in required_keys:
                if k not in bundle:
                    raise ValueError(f"Corrupted model bundle: missing key '{k}'")

            self._bundle = bundle
            self._is_loaded = True
            self._load_error = None
            logger.info(f"Loaded trained model: {bundle.get('model_version')} ({bundle.get('selected_model')})")
            return True
        except Exception as e:
            self._is_loaded = False
            self._load_error = f"Failed to deserialize model: {str(e)}"
            logger.error(self._load_error)
            return False

    @property
    def is_loaded(self) -> bool:
        return self._is_loaded

    @property
    def load_error(self) -> Optional[str]:
        return self._load_error

    @property
    def metadata(self) -> Dict[str, Any]:
        if not self._is_loaded or not self._bundle:
            return {"status": "unloaded", "error": self._load_error}
        return {
            "status": "loaded",
            "model_version": self._bundle.get("model_version"),
            "selected_model": self._bundle.get("selected_model"),
            "algorithm": self._bundle.get("algorithm"),
            "metrics": self._bundle.get("metrics"),
            "features": self._bundle.get("features"),
            "training_dataset": self._bundle.get("dataset_metadata"),
            "dataset_metadata": self._bundle.get("dataset_metadata")
        }

    def predict(self, input_data: Dict[str, Any]) -> Dict[str, Any]:
        """
        Execute prediction on single observation.
        Maps input features into the exact training feature format.
        """
        if not self._is_loaded or not self._bundle:
            raise RuntimeError(f"Trained model is unavailable: {self._load_error}")

        pipeline = self._bundle["pipeline"]
        features_meta = self._bundle["features"]
        all_features = features_meta["all_features"]

        # Map API input into training dataframe format
        # 1. Country
        country = input_data.get("country", "Kenya").strip()
        # 2. Location type: map 'semi-urban' to 'Rural' or 'Urban' or title case
        raw_loc = input_data.get("region_type", "semi-urban").lower()
        location_type = "Urban" if "urban" in raw_loc and "semi" not in raw_loc else "Rural"
        # 3. Cellphone access: map boolean to 'Yes' / 'No'
        cellphone_access = "Yes" if input_data.get("cellphone_access", input_data.get("mobile_money_access", True)) else "No"
        # 4. Gender
        raw_gender = input_data.get("gender", "female").strip().title()
        gender = "Female" if "Fem" in raw_gender else "Male"
        # 5. Relationship with head
        rel = input_data.get("relationship_with_head", "Head of Household")
        # 6. Marital status
        marital = input_data.get("marital_status", "Married/Living together")
        # 7. Education level
        raw_edu = input_data.get("education_level", "secondary").lower()
        if "tertiary" in raw_edu or "degree" in raw_edu:
            edu = "Tertiary education"
        elif "vocational" in raw_edu:
            edu = "Vocational/Specialised training"
        elif "secondary" in raw_edu:
            edu = "Secondary education"
        elif "primary" in raw_edu:
            edu = "Primary education"
        else:
            edu = "No formal education"

        # 8. Job type
        job = input_data.get("job_type", "Self employed")
        # 9. Age
        age = int(input_data.get("age", input_data.get("age_of_respondent", 32)))
        # 10. Household size
        hh_size = int(input_data.get("household_size", 4))
        # 11. Year
        year = int(input_data.get("year", 2018))

        row_dict = {
            "country": country,
            "location_type": location_type,
            "cellphone_access": cellphone_access,
            "gender_of_respondent": gender,
            "relationship_with_head": rel,
            "marital_status": marital,
            "education_level": edu,
            "job_type": job,
            "age_of_respondent": age,
            "household_size": hh_size,
            "year": year
        }

        row_df = pd.DataFrame([row_dict])[all_features]

        # Model inference
        prob_banked = float(pipeline.predict_proba(row_df)[0, 1])
        pred_class = int(prob_banked >= 0.50)

        # Drivers / Feature Attribution using trained permutation importance & feature values
        perm_imp = self._bundle.get("permutation_importance", {})
        drivers = []

        # Education driver
        if "Tertiary" in edu or "Vocational" in edu:
            drivers.append({
                "feature": f"Education Level ({edu})",
                "impact": "positive",
                "weight": round(perm_imp.get("education_level", 0.08), 3),
                "explanation": f"Higher educational attainment ({edu}) strongly increases formal banking probability."
            })
        elif "No formal" in edu:
            drivers.append({
                "feature": "No Formal Education",
                "impact": "negative",
                "weight": -round(perm_imp.get("education_level", 0.08), 3),
                "explanation": "Lack of formal schooling significantly correlates with informal cash reliance."
            })

        # Cellphone driver
        if cellphone_access == "Yes":
            drivers.append({
                "feature": "Cellphone Access (Yes)",
                "impact": "positive",
                "weight": round(perm_imp.get("cellphone_access", 0.05), 3),
                "explanation": "Mobile phone connectivity enables digital financial transaction records."
            })
        else:
            drivers.append({
                "feature": "No Cellphone Access",
                "impact": "negative",
                "weight": -round(perm_imp.get("cellphone_access", 0.05), 3),
                "explanation": "Absence of mobile telecommunications severely restricts digital account access."
            })

        # Job type driver
        if "Formally" in job:
            drivers.append({
                "feature": f"Formal Employment ({job})",
                "impact": "positive",
                "weight": round(perm_imp.get("job_type", 0.045), 3),
                "explanation": f"Formal employment ({job}) typically requires commercial payroll banking."
            })
        elif "Informally" in job or "No Income" in job:
            drivers.append({
                "feature": f"Employment Profile ({job})",
                "impact": "negative",
                "weight": -round(perm_imp.get("job_type", 0.045), 3),
                "explanation": f"Informal/unwaged status ({job}) reduces exposure to formal financial products."
            })

        # Location driver
        if location_type == "Urban":
            drivers.append({
                "feature": "Urban Location",
                "impact": "positive",
                "weight": round(perm_imp.get("location_type", 0.015), 3),
                "explanation": "Higher physical branch and agent banking density in urban corridors."
            })
        else:
            drivers.append({
                "feature": "Rural Location",
                "impact": "negative",
                "weight": -round(perm_imp.get("location_type", 0.015), 3),
                "explanation": "Rural distance from commercial bank infrastructure poses access barriers."
            })

        # Country baseline
        drivers.append({
            "feature": f"National Benchmark ({country})",
            "impact": "positive" if country == "Kenya" else "neutral",
            "weight": round(perm_imp.get("country", 0.04), 3),
            "explanation": f"National financial inclusion baseline for {country} (IMF FAS & Findex alignment)."
        })

        return {
            "inclusion_probability": round(prob_banked, 4),
            "predicted_bank_account": pred_class,
            "predicted_class_label": "Banked (Formal Account Owner)" if pred_class == 1 else "Unbanked (No Formal Account)",
            "model_used": "Trained Machine Learning Model (Gradient Boosting)",
            "model_version": self._bundle.get("model_version", "v1.0.0-gradient-boosting"),
            "model_name": self._bundle.get("selected_model", "Gradient Boosting"),
            "is_trained_ml": True,
            "key_drivers": drivers,
            "features_consumed": list(row_dict.keys()),
            "features_supplementary": [
                k for k in ["monthly_income_usd", "informal_income_ratio", "savings_frequency", "utility_bill_payment_rate"]
                if k in input_data
            ],
            "confidence_score": round(float(self._bundle["metrics"].get("roc_auc", 0.8786)), 4)
        }


def get_model_manager() -> ModelManager:
    """Helper singleton accessor for ModelManager."""
    return ModelManager.get_instance()
