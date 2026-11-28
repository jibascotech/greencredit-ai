"""
GreenCredit AI - Data Preparation Pipeline
10Alytics Global Hackathon 2026 - Finance Track

Cleans, validates, and serializes the processed dataset for ML training.
Saves to data/processed/financial_inclusion_cleaned.csv.
"""

import os
import pandas as pd
import numpy as np

BASE_DIR = os.path.abspath(os.path.join(os.path.dirname(__file__), "..", ".."))
RAW_PATH = os.path.join(BASE_DIR, "data", "raw", "Train.csv")
PROCESSED_PATH = os.path.join(BASE_DIR, "data", "processed", "financial_inclusion_cleaned.csv")
DATA_DIR = os.path.join(BASE_DIR, "data", "processed")
os.makedirs(DATA_DIR, exist_ok=True)

def prepare_data():
    print("=" * 70)
    print("GreenCredit AI — Data Preparation Pipeline")
    print("=" * 70)

    df = pd.read_csv(RAW_PATH)
    print(f"Loaded {len(df):,} raw records from {RAW_PATH}")

    # 1. Drop arbitrary identifier
    if "uniqueid" in df.columns:
        df = df.drop(columns=["uniqueid"])
        print("✓ Dropped non-predictive identifier column 'uniqueid'")

    # 2. Trim string whitespace and standardize categorical values
    string_cols = df.select_dtypes(include=["object"]).columns
    for c in string_cols:
        df[c] = df[c].astype(str).str.strip()

    # 3. Map binary target 'bank_account': 'Yes' -> 1, 'No' -> 0
    if "bank_account" in df.columns:
        df["target"] = df["bank_account"].map({"Yes": 1, "No": 0})
        # Check mapping validity
        if df["target"].isnull().any():
            raise ValueError("Target mapping produced null values; invalid target labels detected.")
        print(f"✓ Mapped target 'bank_account' -> 'target' (1: {df['target'].sum():,} banked, 0: {(df['target'] == 0).sum():,} unbanked)")

    # 4. Data validation checks
    assert (df["age_of_respondent"] >= 16).all(), "Invalid respondent age detected (< 16)"
    assert (df["household_size"] >= 1).all(), "Invalid household size detected (< 1)"
    print("✓ Passed domain validation assertions (age >= 16, household_size >= 1)")

    # 5. Save cleaned dataset
    df.to_csv(PROCESSED_PATH, index=False)
    print(f"✓ Saved cleaned dataset to: {PROCESSED_PATH}")
    print(f"  Final dimensions: {df.shape[0]:,} rows × {df.shape[1]} columns")

    return df

if __name__ == "__main__":
    prepare_data()
