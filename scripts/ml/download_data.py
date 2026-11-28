"""
GreenCredit AI - Dataset Acquisition Script
10Alytics Global Hackathon 2026 - Finance Track

Downloads the official Financial Inclusion in Africa benchmark dataset:
- Train.csv
- Test.csv
- VariableDefinitions.csv

Source: Zindi / FinMark Trust Financial Inclusion in Africa Competition
Target: bank_account (1 = Yes, 0 = No)
"""

import os
import urllib.request
import pandas as pd

RAW_DATA_DIR = os.path.join(os.path.dirname(__file__), "..", "..", "data", "raw")
os.makedirs(RAW_DATA_DIR, exist_ok=True)

DATASET_FILES = {
    "Train.csv": "https://raw.githubusercontent.com/mezdourcheima/Financial-Inclusion-in-Africa/main/Train.csv",
    "Test.csv": "https://raw.githubusercontent.com/mezdourcheima/Financial-Inclusion-in-Africa/main/Test.csv",
    "VariableDefinitions.csv": "https://raw.githubusercontent.com/mezdourcheima/Financial-Inclusion-in-Africa/main/VariableDefinitions.csv"
}

def download_datasets():
    print("=" * 60)
    print("GreenCredit AI — Dataset Acquisition Pipeline")
    print("Target: Financial Inclusion in Africa (Zindi / FinMark Trust)")
    print("=" * 60)

    for filename, url in DATASET_FILES.items():
        dest_path = os.path.join(RAW_DATA_DIR, filename)
        print(f"\nFetching {filename}...")
        print(f"URL: {url}")

        try:
            req = urllib.request.Request(url, headers={"User-Agent": "Mozilla/5.0"})
            with urllib.request.urlopen(req, timeout=30) as response, open(dest_path, "wb") as out_file:
                content = response.read()
                out_file.write(content)

            size_kb = os.path.getsize(dest_path) / 1024
            print(f"✓ Successfully saved to: {dest_path} ({size_kb:.1f} KB)")

            # Quick validation
            if filename.endswith(".csv") and not filename.startswith("Variable"):
                df = pd.read_csv(dest_path)
                print(f"  Shape: {df.shape[0]:,} rows × {df.shape[1]} columns")
                if "bank_account" in df.columns:
                    dist = df["bank_account"].value_counts(normalize=True).to_dict()
                    print(f"  Target ('bank_account') distribution: {dist}")
        except Exception as e:
            print(f"✗ Error downloading {filename}: {e}")
            raise

    print("\n✓ Dataset acquisition completed successfully.")

if __name__ == "__main__":
    download_datasets()
