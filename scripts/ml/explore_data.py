"""
GreenCredit AI - Exploratory Data Analysis (EDA) Pipeline
10Alytics Global Hackathon 2026 - Finance Track

Analyzes the official Financial Inclusion in Africa dataset (23,524 records).
Produces statistical summaries and diagnostic figures in docs/figures/.
"""

import os
import pandas as pd
import numpy as np
import matplotlib.pyplot as plt
import seaborn as sns

# Set aesthetics
plt.style.use('seaborn-v0_8-whitegrid' if 'seaborn-v0_8-whitegrid' in plt.style.available else 'default')
sns.set_palette(['#103D2B', '#10B981', '#F59E0B', '#EF4444', '#3B82F6'])

BASE_DIR = os.path.abspath(os.path.join(os.path.dirname(__file__), "..", ".."))
RAW_DATA_PATH = os.path.join(BASE_DIR, "data", "raw", "Train.csv")
FIGURES_DIR = os.path.join(BASE_DIR, "docs", "figures")
os.makedirs(FIGURES_DIR, exist_ok=True)

def run_eda():
    print("=" * 70)
    print("GreenCredit AI — Data Exploration & Statistical Audit")
    print("=" * 70)

    if not os.path.exists(RAW_DATA_PATH):
        raise FileNotFoundError(f"Raw dataset not found at {RAW_DATA_PATH}. Run download_data.py first.")

    df = pd.read_csv(RAW_DATA_PATH)
    print(f"Loaded raw dataset from: {RAW_DATA_PATH}")
    print(f"Dataset Dimensions: {df.shape[0]:,} rows × {df.shape[1]} columns\n")

    # 1. Column Structure & Data Types
    print("1. Column Information & Non-Null Counts:")
    info_df = pd.DataFrame({
        "Data Type": df.dtypes,
        "Non-Null Count": df.notnull().sum(),
        "Null Count": df.isnull().sum(),
        "Unique Values": df.nunique()
    })
    print(info_df.to_string())
    print("\nMissing values across dataset:", df.isnull().sum().sum())

    # 2. Duplicate Check
    dups_full = df.duplicated().sum()
    dups_features = df.drop(columns=["uniqueid"]).duplicated().sum()
    print(f"\n2. Duplicate Records Check:")
    print(f"  Exact duplicates (all columns): {dups_full}")
    print(f"  Feature-level duplicates (excluding uniqueid): {dups_features}")

    # 3. Target Distribution
    print(f"\n3. Target Distribution ('bank_account'):")
    target_counts = df["bank_account"].value_counts()
    target_pcts = df["bank_account"].value_counts(normalize=True) * 100
    for val in target_counts.index:
        print(f"  {val}: {target_counts[val]:,} ({target_pcts[val]:.2f}%)")
    imbalance_ratio = target_counts["No"] / target_counts["Yes"]
    print(f"  Class Imbalance Ratio: {imbalance_ratio:.2f}:1 (Negative : Positive)")

    # 4. Numeric Features Summary & Outliers
    numeric_cols = ["age_of_respondent", "household_size", "year"]
    print(f"\n4. Numeric Features Summary:")
    print(df[numeric_cols].describe().to_string())

    # 5. Categorical Feature Distributions & Bank Account Ownership Rates
    categorical_cols = [
        "country", "location_type", "cellphone_access", "gender_of_respondent",
        "relationship_with_head", "marital_status", "education_level", "job_type"
    ]

    print(f"\n5. Bank Account Ownership Rates Across Demographic Strata:")
    for col in categorical_cols:
        ct = pd.crosstab(df[col], df["bank_account"], normalize="index") * 100
        total_counts = df[col].value_counts()
        summary = pd.DataFrame({
            "Sample Count": total_counts,
            "% Has Bank Account": ct["Yes"].round(2),
            "% No Account": ct["No"].round(2)
        }).sort_values(by="% Has Bank Account", ascending=False)
        print(f"\n--- {col.upper()} ---")
        print(summary.to_string())

    # 6. Generate Figures for Documentation
    print("\n6. Generating Visualizations...")

    # Figure 1: Target Distribution
    fig, ax = plt.subplots(figsize=(7, 4.5))
    bars = ax.bar(["Unbanked (No)", "Banked (Yes)"], target_counts.values, color=["#1E293B", "#10B981"], width=0.5)
    for bar in bars:
        h = bar.get_height()
        ax.text(bar.get_x() + bar.get_width() / 2, h + 300, f"{h:,}\n({h/len(df)*100:.1f}%)", ha="center", va="bottom", fontsize=10, fontweight="bold")
    ax.set_title("Target Distribution: Bank Account Ownership in East Africa (N=23,524)", fontsize=12, fontweight="bold", pad=15)
    ax.set_ylabel("Number of Survey Respondents")
    ax.set_ylim(0, 23000)
    plt.tight_layout()
    fig1_path = os.path.join(FIGURES_DIR, "target_distribution.png")
    fig.savefig(fig1_path, dpi=150)
    plt.close()
    print(f"  ✓ Saved: {fig1_path}")

    # Figure 2: Country and Location Disparities
    fig, axes = plt.subplots(1, 2, figsize=(12, 5))

    country_rates = (df.groupby("country")["bank_account"].apply(lambda s: (s == "Yes").mean() * 100)).sort_values(ascending=False)
    axes[0].bar(country_rates.index, country_rates.values, color=["#103D2B", "#10B981", "#F59E0B", "#3B82F6"])
    axes[0].set_title("Bank Account Ownership Rate by Country", fontweight="bold")
    axes[0].set_ylabel("% With Bank Account")
    for i, v in enumerate(country_rates.values):
        axes[0].text(i, v + 0.5, f"{v:.1f}%", ha="center", fontweight="bold")
    axes[0].set_ylim(0, 25)

    loc_rates = (df.groupby("location_type")["bank_account"].apply(lambda s: (s == "Yes").mean() * 100)).sort_values(ascending=False)
    axes[1].bar(loc_rates.index, loc_rates.values, color=["#10B981", "#1E293B"], width=0.45)
    axes[1].set_title("Urban vs. Rural Disparity", fontweight="bold")
    axes[1].set_ylabel("% With Bank Account")
    for i, v in enumerate(loc_rates.values):
        axes[1].text(i, v + 0.5, f"{v:.1f}%", ha="center", fontweight="bold")
    axes[1].set_ylim(0, 30)

    plt.tight_layout()
    fig2_path = os.path.join(FIGURES_DIR, "bank_account_by_country_location.png")
    fig.savefig(fig2_path, dpi=150)
    plt.close()
    print(f"  ✓ Saved: {fig2_path}")

    # Figure 3: Gender & Education Disparities
    fig, axes = plt.subplots(1, 2, figsize=(13, 5))

    gender_rates = (df.groupby("gender_of_respondent")["bank_account"].apply(lambda s: (s == "Yes").mean() * 100))
    axes[0].bar(gender_rates.index, gender_rates.values, color=["#3B82F6", "#10B981"], width=0.4)
    axes[0].set_title("Gender Inclusion Gap", fontweight="bold")
    axes[0].set_ylabel("% With Bank Account")
    for i, v in enumerate(gender_rates.values):
        axes[0].text(i, v + 0.5, f"{v:.1f}%", ha="center", fontweight="bold")
    axes[0].set_ylim(0, 25)

    edu_rates = (df.groupby("education_level")["bank_account"].apply(lambda s: (s == "Yes").mean() * 100)).sort_values(ascending=True)
    axes[1].barh(edu_rates.index, edu_rates.values, color="#103D2B")
    axes[1].set_title("Bank Account Ownership by Education Level", fontweight="bold")
    axes[1].set_xlabel("% With Bank Account")
    for i, v in enumerate(edu_rates.values):
        axes[1].text(v + 1, i, f"{v:.1f}%", va="center", fontweight="bold")
    axes[1].set_xlim(0, 60)

    plt.tight_layout()
    fig3_path = os.path.join(FIGURES_DIR, "bank_account_by_gender_education.png")
    fig.savefig(fig3_path, dpi=150)
    plt.close()
    print(f"  ✓ Saved: {fig3_path}")

    # Figure 4: Age Distribution by Target
    fig, ax = plt.subplots(figsize=(8, 4.5))
    df[df["bank_account"] == "No"]["age_of_respondent"].hist(ax=ax, bins=30, alpha=0.6, color="#1E293B", label="Unbanked (No)", density=True)
    df[df["bank_account"] == "Yes"]["age_of_respondent"].hist(ax=ax, bins=30, alpha=0.6, color="#10B981", label="Banked (Yes)", density=True)
    ax.set_title("Age Distribution: Banked vs. Unbanked Population", fontweight="bold")
    ax.set_xlabel("Age of Respondent (Years)")
    ax.set_ylabel("Density")
    ax.legend()
    plt.tight_layout()
    fig4_path = os.path.join(FIGURES_DIR, "age_distribution_by_target.png")
    fig.savefig(fig4_path, dpi=150)
    plt.close()
    print(f"  ✓ Saved: {fig4_path}")

    print("\n✓ Exploratory Data Analysis completed successfully.")

if __name__ == "__main__":
    run_eda()
