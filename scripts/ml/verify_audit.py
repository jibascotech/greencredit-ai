"""
GreenCredit AI - Rigorous Independent Machine Learning Verification Audit
10Alytics Global Hackathon 2026 - Finance Track
"""

import os
import sys
import json
import joblib
import numpy as np
import pandas as pd

from sklearn.model_selection import train_test_split
from sklearn.pipeline import Pipeline
from sklearn.compose import ColumnTransformer
from sklearn.preprocessing import OneHotEncoder, StandardScaler
from sklearn.impute import SimpleImputer
from sklearn.linear_model import LogisticRegression
from sklearn.ensemble import RandomForestClassifier, GradientBoostingClassifier
from sklearn.calibration import calibration_curve
from sklearn.metrics import (
    roc_auc_score, average_precision_score, accuracy_score, balanced_accuracy_score,
    precision_score, recall_score, f1_score, brier_score_loss, log_loss, confusion_matrix
)

BASE_DIR = os.path.abspath(os.path.join(os.path.dirname(__file__), "..", ".."))
RAW_DATA_PATH = os.path.join(BASE_DIR, "data", "raw", "Train.csv")
PROCESSED_DATA_PATH = os.path.join(BASE_DIR, "data", "processed", "financial_inclusion_cleaned.csv")
MODEL_PATH = os.path.join(BASE_DIR, "models", "financial_inclusion_model.joblib")
META_PATH = os.path.join(BASE_DIR, "models", "model_metadata.json")

def audit_dataset_provenance():
    print("=" * 80)
    print("1. DATASET PROVENANCE AUDIT")
    print("=" * 80)

    # Raw Data
    df_raw = pd.read_csv(RAW_DATA_PATH)
    print(f"Raw Dataset Path: {RAW_DATA_PATH}")
    print(f"  Dimensions: {df_raw.shape[0]:,} rows x {df_raw.shape[1]} columns")
    print(f"  Columns: {list(df_raw.columns)}")
    print(f"  Total Missing Values: {df_raw.isnull().sum().sum()}")
    print(f"  Duplicate Rows: {df_raw.duplicated().sum()}")
    print("\n  Raw Target Distribution (bank_account):")
    target_raw = df_raw["bank_account"].value_counts()
    for k, v in target_raw.items():
        print(f"    {k}: {v:,} ({v / len(df_raw) * 100:.2f}%)")

    print("\n  Country Distribution:")
    country_raw = df_raw["country"].value_counts()
    for k, v in country_raw.items():
        banked = (df_raw[df_raw["country"] == k]["bank_account"] == "Yes").sum()
        pct = banked / v * 100
        print(f"    {k}: {v:,} respondents | {banked:,} banked ({pct:.2f}%)")

    # Cleaned Data
    df_clean = pd.read_csv(PROCESSED_DATA_PATH)
    print(f"\nProcessed Dataset Path: {PROCESSED_DATA_PATH}")
    print(f"  Dimensions: {df_clean.shape[0]:,} rows x {df_clean.shape[1]} columns")
    print(f"  Columns: {list(df_clean.columns)}")
    print(f"  Target column 'target' sum: {df_clean['target'].sum():,} ({df_clean['target'].mean() * 100:.2f}%)")
    print(f"  Zero missing values verified: {df_clean.isnull().sum().sum() == 0}")
    print(f"  Exact observation match with raw data: {len(df_clean) == len(df_raw) == 23524}")

    return df_clean

def audit_model_artifact():
    print("\n" + "=" * 80)
    print("2. MODEL ARTIFACT & METADATA VERIFICATION")
    print("=" * 80)

    print(f"Loading serialized model bundle: {MODEL_PATH}")
    bundle = joblib.load(MODEL_PATH)

    print(f"Bundle Type: {type(bundle)}")
    print(f"Bundle Keys: {list(bundle.keys())}")

    pipeline = bundle.get("pipeline")
    print(f"Pipeline Object: {type(pipeline)}")
    print(f"Pipeline Steps: {[step[0] for step in pipeline.steps]}")

    clf = pipeline.named_steps.get("classifier")
    print(f"Estimator Type: {type(clf)}")
    print(f"Estimator Parameters:")
    for k, v in clf.get_params().items():
        if k in ["n_estimators", "learning_rate", "max_depth", "min_samples_split", "min_samples_leaf", "subsample", "random_state"]:
            print(f"  {k}: {v}")

    with open(META_PATH, "r") as f:
        meta = json.load(f)
    print(f"\nMetadata File ({META_PATH}):")
    print(f"  Model Version: {meta.get('model_version')}")
    print(f"  Selected Model: {meta.get('selected_model')}")
    print(f"  Algorithm: {meta.get('algorithm')}")
    print(f"  Metrics Reported in JSON: {meta.get('metrics')}")

    return bundle, meta

def audit_model_comparison_and_calibration(df, saved_bundle):
    print("\n" + "=" * 80)
    print("3. INDEPENDENT HOLDOUT MODEL BENCHMARK & REPRODUCTION")
    print("=" * 80)

    categorical_features = [
        "country", "location_type", "cellphone_access", "gender_of_respondent",
        "relationship_with_head", "marital_status", "education_level", "job_type"
    ]
    numeric_features = ["age_of_respondent", "household_size", "year"]
    all_features = categorical_features + numeric_features
    target_col = "target"

    X = df[all_features].copy()
    y = df[target_col].copy()

    # 80/20 Stratified Split
    X_train, X_test, y_train, y_test = train_test_split(
        X, y, test_size=0.20, random_state=42, stratify=y
    )
    print(f"Holdout Test Set Size: {len(X_test):,} rows ({y_test.sum():,} banked, {(1-y_test.mean())*100:.2f}% unbanked)")

    # Transformers
    numeric_transformer = Pipeline([
        ("imputer", SimpleImputer(strategy="median")),
        ("scaler", StandardScaler())
    ])
    categorical_transformer = Pipeline([
        ("imputer", SimpleImputer(strategy="most_frequent")),
        ("onehot", OneHotEncoder(handle_unknown="ignore", sparse_output=False))
    ])
    preprocessor = ColumnTransformer(
        transformers=[
            ("num", numeric_transformer, numeric_features),
            ("cat", categorical_transformer, categorical_features)
        ],
        remainder="drop"
    )

    # Train Logistic Regression
    print("\nTraining & Evaluating Logistic Regression baseline...")
    lr_pipe = Pipeline([
        ("preprocessor", preprocessor),
        ("classifier", LogisticRegression(max_iter=1000, class_weight="balanced", random_state=42))
    ])
    lr_pipe.fit(X_train, y_train)
    lr_prob = lr_pipe.predict_proba(X_test)[:, 1]
    lr_pred = lr_pipe.predict(X_test)

    # Train Random Forest
    print("Training & Evaluating Random Forest...")
    rf_pipe = Pipeline([
        ("preprocessor", preprocessor),
        ("classifier", RandomForestClassifier(
            n_estimators=200, max_depth=12, min_samples_leaf=4, class_weight="balanced", random_state=42, n_jobs=-1
        ))
    ])
    rf_pipe.fit(X_train, y_train)
    rf_prob = rf_pipe.predict_proba(X_test)[:, 1]
    rf_pred = rf_pipe.predict(X_test)

    # Evaluate Saved Gradient Boosting Pipeline
    print("Evaluating Saved Gradient Boosting Pipeline Artifact on Test Set...")
    gb_pipe = saved_bundle["pipeline"]
    gb_prob = gb_pipe.predict_proba(X_test)[:, 1]
    gb_pred = gb_pipe.predict(X_test)

    models = {
        "Logistic Regression": (lr_prob, lr_pred),
        "Random Forest": (rf_prob, rf_pred),
        "Gradient Boosting (Saved)": (gb_prob, gb_pred)
    }

    results = {}
    for name, (prob, pred) in models.items():
        roc_auc = roc_auc_score(y_test, prob)
        pr_auc = average_precision_score(y_test, prob)
        acc = accuracy_score(y_test, pred)
        bal_acc = balanced_accuracy_score(y_test, pred)
        prec = precision_score(y_test, pred, zero_division=0)
        rec = recall_score(y_test, pred, zero_division=0)
        f1 = f1_score(y_test, pred, zero_division=0)
        brier = brier_score_loss(y_test, prob)
        ll = log_loss(y_test, prob)
        cm = confusion_matrix(y_test, pred)

        # Expected Calibration Error (ECE) with 10 bins
        prob_true, prob_pred = calibration_curve(y_test, prob, n_bins=10, strategy='uniform')
        # Weighted ECE
        bin_counts, _ = np.histogram(prob, bins=10, range=(0, 1))
        non_empty = bin_counts > 0
        ece = np.sum(np.abs(prob_true - prob_pred) * (bin_counts[non_empty] / len(y_test)))
        mce = np.max(np.abs(prob_true - prob_pred))

        results[name] = {
            "ROC-AUC": round(float(roc_auc), 4),
            "PR-AUC": round(float(pr_auc), 4),
            "Accuracy": round(float(acc), 4),
            "Balanced Acc": round(float(bal_acc), 4),
            "Precision": round(float(prec), 4),
            "Recall": round(float(rec), 4),
            "F1-Score": round(float(f1), 4),
            "Brier Score": round(float(brier), 4),
            "Log Loss": round(float(ll), 4),
            "ECE": round(float(ece), 4),
            "MCE": round(float(mce), 4),
            "CM": cm
        }

    res_df = pd.DataFrame(results).T
    print("\nVerified Holdout Metrics Summary Table:")
    print(res_df[["ROC-AUC", "PR-AUC", "Accuracy", "Balanced Acc", "Precision", "Recall", "F1-Score", "Brier Score", "Log Loss", "ECE", "MCE"]].to_string())

    print("\nConfusion Matrices:")
    for name, m in results.items():
        cm = m["CM"]
        tn, fp, fn, tp = cm.ravel()
        print(f"  {name}: TN={tn}, FP={fp}, FN={fn}, TP={tp}")

    return X_test, y_test, gb_prob, gb_pred, results

def audit_fairness_by_subgroups(X_test, y_test, gb_prob, gb_pred):
    print("\n" + "=" * 80)
    print("4. COMPREHENSIVE DEMOGRAPHIC FAIRNESS AUDIT (GRADIENT BOOSTING)")
    print("=" * 80)

    test_df = X_test.copy()
    test_df["target_true"] = y_test.values
    test_df["pred_prob"] = gb_prob
    test_df["pred_class"] = gb_pred

    # Create Age Groups
    test_df["age_group"] = pd.cut(
        test_df["age_of_respondent"],
        bins=[15, 24, 54, 105],
        labels=["Youth (16-24)", "Prime Age (25-54)", "Mature (55+)"]
    )

    dimensions = {
        "Gender": ("gender_of_respondent", ["Female", "Male"]),
        "Location Environment": ("location_type", ["Urban", "Rural"]),
        "Country": ("country", ["Kenya", "Rwanda", "Tanzania", "Uganda"]),
        "Age Cohort": ("age_group", ["Youth (16-24)", "Prime Age (25-54)", "Mature (55+)"])
    }

    subgroup_metrics = []

    for dim_name, (col, categories) in dimensions.items():
        print(f"\n--- Dimension: {dim_name} ---")
        for cat in categories:
            sub = test_df[test_df[col] == cat]
            n = len(sub)
            if n == 0:
                continue
            y_true = sub["target_true"].values
            y_prob = sub["pred_prob"].values
            y_pred = sub["pred_class"].values

            n_pos = int(y_true.sum())
            n_neg = n - n_pos
            base_rate = float(y_true.mean())
            mean_prob = float(y_prob.mean())

            # ROC-AUC if both classes present
            auc = roc_auc_score(y_true, y_prob) if len(np.unique(y_true)) > 1 else np.nan

            cm = confusion_matrix(y_true, y_pred, labels=[0, 1])
            tn, fp, fn, tp = cm.ravel()

            tpr = tp / n_pos if n_pos > 0 else 0.0  # Recall
            fpr = fp / n_neg if n_neg > 0 else 0.0  # False Positive Rate
            fnr = fn / n_pos if n_pos > 0 else 0.0  # False Negative Rate
            prec = tp / (tp + fp) if (tp + fp) > 0 else 0.0
            acc = (tp + tn) / n
            brier = brier_score_loss(y_true, y_prob)

            row = {
                "Dimension": dim_name,
                "Subgroup": cat,
                "N": n,
                "Banked N": n_pos,
                "Base Rate": f"{base_rate*100:.1f}%",
                "Mean Prob": f"{mean_prob*100:.1f}%",
                "ROC-AUC": f"{auc:.4f}" if not np.isnan(auc) else "N/A",
                "Accuracy": f"{acc*100:.1f}%",
                "Recall (TPR)": f"{tpr*100:.1f}%",
                "FPR": f"{fpr*100:.1f}%",
                "FNR": f"{fnr*100:.1f}%",
                "Precision": f"{prec*100:.1f}%",
                "Brier": f"{brier:.4f}"
            }
            subgroup_metrics.append(row)

    df_fairness = pd.DataFrame(subgroup_metrics)
    print(df_fairness.to_string(index=False))
    return df_fairness

if __name__ == "__main__":
    df_clean = audit_dataset_provenance()
    bundle, meta = audit_model_artifact()
    X_test, y_test, gb_prob, gb_pred, results = audit_model_comparison_and_calibration(df_clean, bundle)
    fairness_df = audit_fairness_by_subgroups(X_test, y_test, gb_prob, gb_pred)
    print("\n✓ Independent ML Verification Audit Complete.")
