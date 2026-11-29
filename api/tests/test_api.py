"""
GreenCredit AI - Microservice Unit & Integration Tests
10Alytics Global Hackathon 2026 - Finance Track
"""

import sys
import os

# Ensure api directory is in python path
sys.path.insert(0, os.path.abspath(os.path.join(os.path.dirname(__file__), "..")))

from fastapi.testclient import TestClient
from app.main import app as fastapi_app
from app.ml.model_loader import get_model_manager

client = TestClient(fastapi_app)


def test_root_endpoint():
    response = client.get("/")
    assert response.status_code == 200
    data = response.json()
    assert data["platform"] == "GreenCredit AI"
    assert "status" in data


def test_health_endpoint():
    response = client.get("/health")
    assert response.status_code == 200
    data = response.json()
    assert data["status"] == "online"
    assert "modules" in data
    assert "financial_inclusion" in data["modules"]
    assert "ml_model" in data
    assert data["ml_model"]["status"] == "loaded"


def test_inclusion_model_info_endpoint():
    response = client.get("/api/v1/inclusion/model-info")
    assert response.status_code == 200
    data = response.json()
    assert "is_trained_ml_active" in data
    assert data["is_trained_ml_active"] is True
    meta = data["metadata"]
    assert meta["status"] == "loaded"
    assert meta["selected_model"] == "Gradient Boosting"
    assert "metrics" in meta
    assert meta["metrics"]["roc_auc"] >= 0.85
    assert "features" in meta
    assert "training_dataset" in meta
    assert meta["training_dataset"]["total_records"] == 23524


def test_inclusion_prediction():
    payload = {
        "applicant_name": "Amina Bello",
        "country": "Kenya",
        "region_type": "urban",
        "gender": "female",
        "age": 29,
        "education_level": "Tertiary education",
        "job_type": "Formally employed Private",
        "cellphone_access": True,
        "household_size": 3,
        "mobile_money_access": True,
        "formal_bank_account": False,
        "monthly_income_usd": 750.0,
        "informal_income_ratio": 0.15,
        "savings_frequency": "monthly",
        "utility_bill_payment_rate": 0.90,
    }
    response = client.post("/api/v1/inclusion/predict", json=payload)
    assert response.status_code == 200
    data = response.json()
    assert data["applicant_name"] == "Amina Bello"
    assert 0.0 <= data["inclusion_probability"] <= 1.0
    assert 300 <= data["estimated_credit_score"] <= 850
    assert len(data["key_drivers"]) > 0

    # Verify trained ML behavior
    assert data["is_trained_ml"] is True
    assert data["is_demonstration_baseline"] is False
    assert data["predicted_bank_account"] in [0, 1]
    assert any(term in data["predicted_class_label"] for term in ["Banked", "Unbanked"])
    assert "features_consumed" in data
    assert len(data["features_consumed"]) >= 6


def test_inclusion_prediction_heuristic_fallback():
    """Verify that when the ML model is bypassed, the system gracefully falls back to baseline heuristic."""
    payload = {
        "applicant_name": "Kofi Mensah",
        "country": "Ghana",
        "region_type": "rural",
        "gender": "male",
        "age": 44,
        "education_level": "Primary education",
        "job_type": "Farming and Fishing",
        "cellphone_access": True,
        "household_size": 5,
        "mobile_money_access": True,
        "formal_bank_account": False,
        "monthly_income_usd": 260.0,
        "informal_income_ratio": 0.80,
        "savings_frequency": "weekly",
        "utility_bill_payment_rate": 0.90,
    }

    # Simulate model unreadiness
    manager = get_model_manager()
    original_state = manager._is_loaded
    try:
        manager._is_loaded = False
        response = client.post("/api/v1/inclusion/predict", json=payload)
        assert response.status_code == 200
        data = response.json()
        assert data["applicant_name"] == "Kofi Mensah"
        assert 0.0 <= data["inclusion_probability"] <= 1.0
        assert data["is_demonstration_baseline"] is True
        assert data["is_trained_ml"] is False
        assert "v0.1.0-baseline-heuristic" in data["model_version"]
    finally:
        manager._is_loaded = original_state


def test_esg_assessment():
    payload = {
        "business_name": "SolarKiosk Clean Energy Ltd",
        "industry_sector": "Renewable Energy",
        "country": "Kenya",
        "annual_turnover_usd": 250000.0,
        "employee_count": 18,
        "carbon_intensity_kg_per_revenue": 0.20,
        "renewable_energy_ratio": 85.0,
        "waste_diversion_rate": 75.0,
        "water_conservation_practices": True,
        "fair_wage_certified": True,
        "female_leadership_ratio": 50.0,
        "community_reinvestment_rate": 4.0,
        "compliance_audit_passed": True,
        "anti_bribery_policy": True,
        "reporting_transparency_score": 90.0,
    }
    response = client.post("/api/v1/esg/assess", json=payload)
    assert response.status_code == 200
    data = response.json()
    assert data["business_name"] == "SolarKiosk Clean Energy Ltd"
    assert data["green_credit_eligible"] is True
    assert data["green_tier"] == "Dark Green (AAA)"
    assert data["recommended_interest_discount_bps"] == 75
    assert len(data["sustainability_highlights"]) > 0
    assert data["is_demonstration_baseline"] is True
