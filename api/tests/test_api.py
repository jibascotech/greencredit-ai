"""
GreenCredit AI - Microservice Unit & Integration Tests
"""

import sys
import os

# Ensure api directory is in python path
sys.path.insert(0, os.path.abspath(os.path.join(os.path.dirname(__file__), "..")))

from fastapi.testclient import TestClient
from app.main import app

client = TestClient(app)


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


def test_inclusion_prediction():
    payload = {
        "applicant_name": "Amina Bello",
        "country": "Nigeria",
        "region_type": "semi-urban",
        "gender": "female",
        "age": 29,
        "education_level": "secondary",
        "mobile_money_access": True,
        "formal_bank_account": False,
        "monthly_income_usd": 380.0,
        "informal_income_ratio": 0.45,
        "savings_frequency": "weekly",
        "utility_bill_payment_rate": 0.90,
    }
    response = client.post("/api/v1/inclusion/predict", json=payload)
    assert response.status_code == 200
    data = response.json()
    assert data["applicant_name"] == "Amina Bello"
    assert 0.0 <= data["inclusion_probability"] <= 1.0
    assert 300 <= data["estimated_credit_score"] <= 850
    assert len(data["key_drivers"]) > 0
    assert data["is_demonstration_baseline"] is True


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
