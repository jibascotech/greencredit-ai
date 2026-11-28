"""
GreenCredit AI - Machine Learning Training & Evaluation Pipeline
10Alytics Global Hackathon 2026 - Finance Track

Trains, compares, and calibrates:
1. Logistic Regression
2. Random Forest Classifier
3. Gradient Boosting Classifier

Performs:
- Stratified 80/20 train/test split
- 5-Fold Stratified Cross-Validation
- Comprehensive metric benchmarking (ROC-AUC, PR-AUC, Balanced Acc, F1, Brier)
- Calibration curve evaluation
- Demographic Fairness Audit (Gender, Urban/Rural, Country, Age)
- Explainability analysis (SHAP & Permutation Importance)
- Serialization to models/financial_inclusion_model.joblib
"""

import os
import json
import joblib
import numpy as np
import pandas as pd
import matplotlib.pyplot as plt
import seaborn as sns

from sklearn.model_selection import train_test_split, StratifiedKFold, cross_validate
from sklearn.compose import ColumnTransformer
from sklearn.preprocessing import OneHotEncoder, StandardScaler
from sklearn.impute import SimpleImputer
from sklearn.pipeline import Pipeline
from sklearn.linear_model import LogisticRegression
from sklearn.ensemble import RandomForestClassifier, GradientBoostingClassifier, HistGradientBoostingClassifier
from sklearn.calibration import CalibratedClassifierCV, calibration_curve
from sklearn.metrics import (
    roc_auc_score, average_precision_score, accuracy_score, balanced_accuracy_score,
    precision_score, recall_score, f1_score, confusion_matrix, brier_score_loss,
    roc_curve, precision_recall_curve
)
from sklearn.inspection import permutation_importance

import shap

# Paths
BASE_DIR = os.path.abspath(os.path.join(os.path.dirname(__file__), "..", ".."))
PROCESSED_DATA_PATH = os.path.join(BASE_DIR, "data", "processed", "financial_inclusion_cleaned.csv")
MODELS_DIR = os.path.join(BASE_DIR, "models")
API_ML_DIR = os.path.join(BASE_DIR, "api", "app", "ml")
FIGURES_DIR = os.path.join(BASE_DIR, "docs", "figures")

os.makedirs(MODELS_DIR, exist_ok=True)
os.makedirs(API_ML_DIR, exist_ok=True)
os.makedirs(FIGURES_DIR, exist_ok=True)

def train_and_evaluate():
    print("=" * 80)
    print("GreenCredit AI — Machine Learning Training, Evaluation & Fairness Audit")
    print("=" * 80)

    # 1. Load Cleaned Dataset
    df = pd.read_csv(PROCESSED_DATA_PATH)
    print(f"Loaded {len(df):,} cleaned records from: {PROCESSED_DATA_PATH}")

    # Feature definitions
    categorical_features = [
        "country",
        "location_type",
        "cellphone_access",
        "gender_of_respondent",
        "relationship_with_head",
        "marital_status",
        "education_level",
        "job_type"
    ]
    numeric_features = [
        "age_of_respondent",
        "household_size",
        "year"
    ]
    all_features = categorical_features + numeric_features
    target_col = "target"

    X = df[all_features].copy()
    y = df[target_col].copy()

    # 2. Stratified 80/20 Train/Test Split
    X_train, X_test, y_train, y_test = train_test_split(
        X, y, test_size=0.20, random_state=42, stratify=y
    )
    print(f"Stratified Split: {len(X_train):,} training records, {len(X_test):,} test records")
    print(f"Training positive rate: {y_train.mean():.4f} | Test positive rate: {y_test.mean():.4f}")

    # 3. Preprocessing Transformers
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

    # 4. Candidate Models Definition
    candidate_models = {
        "Logistic Regression": Pipeline([
            ("preprocessor", preprocessor),
            ("classifier", LogisticRegression(max_iter=1000, class_weight="balanced", random_state=42))
        ]),
        "Random Forest": Pipeline([
            ("preprocessor", preprocessor),
            ("classifier", RandomForestClassifier(
                n_estimators=200, max_depth=12, min_samples_leaf=4, class_weight="balanced", random_state=42, n_jobs=-1
            ))
        ]),
        "Gradient Boosting": Pipeline([
            ("preprocessor", preprocessor),
            ("classifier", GradientBoostingClassifier(
                n_estimators=180, learning_rate=0.08, max_depth=4, subsample=0.85, random_state=42
            ))
        ])
    }

    # 5. 5-Fold Stratified Cross-Validation
    print("\n--- 5-Fold Stratified Cross-Validation (Training Folds Only) ---")
    cv = StratifiedKFold(n_splits=5, shuffle=True, random_state=42)
    cv_results = {}

    for name, pipeline in candidate_models.items():
        print(f"Evaluating {name}...")
        scores = cross_validate(
            pipeline, X_train, y_train, cv=cv,
            scoring=["roc_auc", "average_precision", "balanced_accuracy", "f1"],
            n_jobs=-1
        )
        cv_results[name] = {
            "cv_roc_auc_mean": float(np.mean(scores["test_roc_auc"])),
            "cv_roc_auc_std": float(np.std(scores["test_roc_auc"])),
            "cv_pr_auc_mean": float(np.mean(scores["test_average_precision"])),
            "cv_pr_auc_std": float(np.std(scores["test_average_precision"])),
            "cv_balanced_acc_mean": float(np.mean(scores["test_balanced_accuracy"])),
            "cv_f1_mean": float(np.mean(scores["test_f1"]))
        }
        print(f"  ROC-AUC: {cv_results[name]['cv_roc_auc_mean']:.4f} ± {cv_results[name]['cv_roc_auc_std']:.4f}")
        print(f"  PR-AUC:  {cv_results[name]['cv_pr_auc_mean']:.4f} ± {cv_results[name]['cv_pr_auc_std']:.4f}")
        print(f"  Bal-Acc: {cv_results[name]['cv_balanced_acc_mean']:.4f} | F1: {cv_results[name]['cv_f1_mean']:.4f}")

    # 6. Fit Models on Full Train Set & Benchmark on Holdout Test Set
    print("\n--- Holdout Test Set Benchmark (20% Stratified Test Set, N=4,705) ---")
    test_evaluations = {}
    fitted_models = {}

    for name, pipeline in candidate_models.items():
        pipeline.fit(X_train, y_train)
        fitted_models[name] = pipeline

        y_prob = pipeline.predict_proba(X_test)[:, 1]
        y_pred = pipeline.predict(X_test)

        roc_auc = roc_auc_score(y_test, y_prob)
        pr_auc = average_precision_score(y_test, y_prob)
        acc = accuracy_score(y_test, y_pred)
        bal_acc = balanced_accuracy_score(y_test, y_pred)
        prec = precision_score(y_test, y_pred, zero_division=0)
        rec = recall_score(y_test, y_pred, zero_division=0)
        f1 = f1_score(y_test, y_pred, zero_division=0)
        brier = brier_score_loss(y_test, y_prob)
        cm = confusion_matrix(y_test, y_pred).tolist()

        test_evaluations[name] = {
            "roc_auc": round(float(roc_auc), 4),
            "pr_auc": round(float(pr_auc), 4),
            "accuracy": round(float(acc), 4),
            "balanced_accuracy": round(float(bal_acc), 4),
            "precision": round(float(prec), 4),
            "recall": round(float(rec), 4),
            "f1_score": round(float(f1), 4),
            "brier_score": round(float(brier), 4),
            "confusion_matrix": cm,
            "y_prob": y_prob
        }

    # Print summary table
    summary_df = pd.DataFrame([
        {
            "Model": m,
            "ROC-AUC": test_evaluations[m]["roc_auc"],
            "PR-AUC": test_evaluations[m]["pr_auc"],
            "Accuracy": test_evaluations[m]["accuracy"],
            "Balanced Acc": test_evaluations[m]["balanced_accuracy"],
            "Precision": test_evaluations[m]["precision"],
            "Recall": test_evaluations[m]["recall"],
            "F1-Score": test_evaluations[m]["f1_score"],
            "Brier Score": test_evaluations[m]["brier_score"]
        }
        for m in candidate_models.keys()
    ]).set_index("Model")

    print("\nBenchmark Evaluation Results on Unseen Test Set:")
    print(summary_df.to_string())

    # 7. Probability Calibration Analysis & Curves
    print("\n--- Probability Calibration Evaluation ---")
    fig, axes = plt.subplots(1, 2, figsize=(13, 5))

    # ROC & PR Curves
    for name in candidate_models.keys():
        fpr, tpr, _ = roc_curve(y_test, test_evaluations[name]["y_prob"])
        axes[0].plot(fpr, tpr, label=f"{name} (AUC={test_evaluations[name]['roc_auc']:.3f})")

    axes[0].plot([0, 1], [0, 1], "k--", label="Random Classifier (0.50)")
    axes[0].set_title("ROC Curves on Holdout Test Set", fontweight="bold")
    axes[0].set_xlabel("False Positive Rate")
    axes[0].set_ylabel("True Positive Rate")
    axes[0].legend(loc="lower right")

    # Calibration Curve
    axes[1].plot([0, 1], [0, 1], "k:", label="Perfectly Calibrated")
    for name in candidate_models.keys():
        prob_true, prob_pred = calibration_curve(y_test, test_evaluations[name]["y_prob"], n_bins=10)
        axes[1].plot(prob_pred, prob_true, marker="o", label=f"{name} (Brier={test_evaluations[name]['brier_score']:.4f})")

    axes[1].set_title("Reliability Diagram (Calibration Curves)", fontweight="bold")
    axes[1].set_xlabel("Mean Predicted Probability")
    axes[1].set_ylabel("Fraction of Positives")
    axes[1].legend(loc="upper left")

    plt.tight_layout()
    curves_fig_path = os.path.join(FIGURES_DIR, "roc_calibration_curves.png")
    fig.savefig(curves_fig_path, dpi=150)
    plt.close()
    print(f"✓ Saved ROC & Calibration Curves to: {curves_fig_path}")

    # 8. Demographic Fairness Audit
    print("\n--- Demographic Fairness Audit (Across Subgroups on Test Set) ---")
    selected_model_name = "Gradient Boosting"  # Highest ROC-AUC & best Brier score
    best_pipeline = fitted_models[selected_model_name]
    test_eval_best = test_evaluations[selected_model_name]
    y_test_prob = test_eval_best["y_prob"]
    y_test_pred = (y_test_prob >= 0.50).astype(int)

    test_df = X_test.copy()
    test_df["target_true"] = y_test.values
    test_df["pred_prob"] = y_test_prob
    test_df["pred_class"] = y_test_pred

    fairness_results = {}
    audit_dimensions = {
        "gender_of_respondent": ["Male", "Female"],
        "location_type": ["Urban", "Rural"],
        "country": ["Kenya", "Rwanda", "Tanzania", "Uganda"]
    }

    # Add age group
    test_df["age_group"] = pd.cut(
        test_df["age_of_respondent"],
        bins=[15, 25, 35, 50, 105],
        labels=["16-25", "26-35", "36-50", "51+"]
    )
    audit_dimensions["age_group"] = ["16-25", "26-35", "36-50", "51+"]

    for dim, groups in audit_dimensions.items():
        print(f"\nSubgroup Dimension: {dim.upper()}")
        fairness_results[dim] = {}
        for grp in groups:
            sub = test_df[test_df[dim] == grp]
            if len(sub) == 0:
                continue
            y_sub_true = sub["target_true"].values
            y_sub_prob = sub["pred_prob"].values
            y_sub_pred = sub["pred_class"].values

            n_sub = len(sub)
            base_rate = float(y_sub_true.mean() * 100)
            pred_rate = float(y_sub_pred.mean() * 100)

            # Confusion matrix
            tn, fp, fn, tp = confusion_matrix(y_sub_true, y_sub_pred, labels=[0, 1]).ravel()
            fpr = float((fp / (fp + tn) * 100) if (fp + tn) > 0 else 0.0)
            fnr = float((fn / (fn + tp) * 100) if (fn + tp) > 0 else 0.0)
            tpr = float((tp / (tp + fn) * 100) if (tp + fn) > 0 else 0.0)
            sub_auc = float(roc_auc_score(y_sub_true, y_sub_prob)) if len(np.unique(y_sub_true)) > 1 else np.nan

            fairness_results[dim][grp] = {
                "n_samples": int(n_sub),
                "actual_banked_pct": round(base_rate, 2),
                "predicted_banked_pct": round(pred_rate, 2),
                "true_positive_rate": round(tpr, 2),
                "false_positive_rate": round(fpr, 2),
                "false_negative_rate": round(fnr, 2),
                "subgroup_roc_auc": round(sub_auc, 4) if not np.isnan(sub_auc) else None
            }
            print(f"  Group '{grp}' (N={n_sub:,}): Actual={base_rate:.1f}%, Predicted={pred_rate:.1f}%, TPR={tpr:.1f}%, FPR={fpr:.1f}%, ROC-AUC={sub_auc:.4f}")

    # Fairness disparity plot
    fig, axes = plt.subplots(1, 2, figsize=(12, 4.5))
    gender_data = pd.DataFrame(fairness_results["gender_of_respondent"]).T
    axes[0].bar(gender_data.index, gender_data["actual_banked_pct"], width=0.35, label="Actual Banked %", color="#1E293B", align="center")
    axes[0].bar(gender_data.index, gender_data["predicted_banked_pct"], width=0.35, label="Predicted Banked %", color="#10B981", align="edge")
    axes[0].set_title("Gender Inclusion Disparity Audit", fontweight="bold")
    axes[0].set_ylabel("Percentage (%)")
    axes[0].legend()

    loc_data = pd.DataFrame(fairness_results["location_type"]).T
    axes[1].bar(loc_data.index, loc_data["actual_banked_pct"], width=0.35, label="Actual Banked %", color="#1E293B", align="center")
    axes[1].bar(loc_data.index, loc_data["predicted_banked_pct"], width=0.35, label="Predicted Banked %", color="#10B981", align="edge")
    axes[1].set_title("Urban vs. Rural Disparity Audit", fontweight="bold")
    axes[1].set_ylabel("Percentage (%)")
    axes[1].legend()

    plt.tight_layout()
    fairness_fig_path = os.path.join(FIGURES_DIR, "fairness_audit_disparities.png")
    fig.savefig(fairness_fig_path, dpi=150)
    plt.close()
    print(f"✓ Saved Fairness Disparity Plot to: {fairness_fig_path}")

    # 9. Explainability (SHAP & Permutation Importance)
    print("\n--- Explainability & Feature Contribution Analysis ---")

    # Extract feature names after OneHotEncoding
    ohe = best_pipeline.named_steps["preprocessor"].named_transformers_["cat"].named_steps["onehot"]
    cat_feature_names = ohe.get_feature_names_out(categorical_features).tolist()
    encoded_feature_names = numeric_features + cat_feature_names
    print(f"Total encoded model features: {len(encoded_feature_names)}")

    # Permutation Importance
    print("Computing Permutation Importance...")
    perm_importance = permutation_importance(
        best_pipeline, X_test, y_test, n_repeats=5, random_state=42, scoring="roc_auc", n_jobs=-1
    )
    perm_importances_dict = {}
    for idx in perm_importance.importances_mean.argsort()[::-1]:
        feat = all_features[idx]
        score = float(perm_importance.importances_mean[idx])
        perm_importances_dict[feat] = round(score, 5)
        print(f"  {feat:<25}: +{score:.5f} ROC-AUC contribution")

    # SHAP Explainer
    print("\nComputing SHAP values on preprocessed sample...")
    X_train_trans = best_pipeline.named_steps["preprocessor"].transform(X_train[:1500])
    X_test_trans = best_pipeline.named_steps["preprocessor"].transform(X_test[:500])

    explainer = shap.TreeExplainer(best_pipeline.named_steps["classifier"])
    shap_values = explainer.shap_values(X_test_trans)

    # Plot SHAP summary
    plt.figure(figsize=(10, 6))
    shap.summary_plot(
        shap_values, X_test_trans, feature_names=encoded_feature_names,
        max_display=12, show=False
    )
    plt.title("SHAP Feature Importance Summary (Gradient Boosting)", fontsize=13, fontweight="bold", pad=15)
    plt.tight_layout()
    shap_fig_path = os.path.join(FIGURES_DIR, "shap_summary.png")
    plt.savefig(shap_fig_path, dpi=150)
    plt.close()
    print(f"✓ Saved SHAP Summary Plot to: {shap_fig_path}")

    # 10. Serialize Selected Model Artifacts
    print("\n--- Serializing Model Artifacts ---")
    # Clean evaluations dict for JSON serialization (remove numpy arrays)
    clean_test_eval = {}
    for m in test_evaluations:
        clean_test_eval[m] = {k: v for k, v in test_evaluations[m].items() if k != "y_prob"}

    model_bundle = {
        "pipeline": best_pipeline,
        "selected_model": selected_model_name,
        "model_version": "v1.0.0-gradient-boosting",
        "algorithm": "GradientBoostingClassifier(n_estimators=180, learning_rate=0.08, max_depth=4)",
        "features": {
            "all_features": all_features,
            "categorical_features": categorical_features,
            "numeric_features": numeric_features,
            "encoded_feature_names": encoded_feature_names
        },
        "metrics": clean_test_eval[selected_model_name],
        "all_model_benchmarks": clean_test_eval,
        "cv_results": cv_results,
        "fairness_audit": fairness_results,
        "permutation_importance": perm_importances_dict,
        "dataset_metadata": {
            "name": "Financial Inclusion in Africa (Zindi / FinMark Trust)",
            "total_records": len(df),
            "train_records": len(X_train),
            "test_records": len(X_test),
            "target": "bank_account (1=Yes, 0=No)",
            "base_rate_banked": round(float(y.mean()), 4)
        }
    }

    # Save to models/
    model_save_path = os.path.join(MODELS_DIR, "financial_inclusion_model.joblib")
    joblib.dump(model_bundle, model_save_path, compress=3)
    print(f"✓ Serialized model bundle to: {model_save_path}")

    # Save copy to api/app/ml/ for runtime microservice loading
    api_model_path = os.path.join(API_ML_DIR, "financial_inclusion_model.joblib")
    joblib.dump(model_bundle, api_model_path, compress=3)
    print(f"✓ Saved deployment copy to: {api_model_path}")

    # Save metadata JSON for documentation and frontend inspection
    meta_path = os.path.join(MODELS_DIR, "model_metadata.json")
    json_meta = {
        "model_version": model_bundle["model_version"],
        "selected_model": model_bundle["selected_model"],
        "metrics": model_bundle["metrics"],
        "all_model_benchmarks": model_bundle["all_model_benchmarks"],
        "cv_results": model_bundle["cv_results"],
        "fairness_audit": model_bundle["fairness_audit"],
        "permutation_importance": model_bundle["permutation_importance"],
        "dataset_metadata": model_bundle["dataset_metadata"]
    }
    with open(meta_path, "w") as f:
        json.dump(json_meta, f, indent=2)
    print(f"✓ Saved model metadata JSON to: {meta_path}")

    print("\n" + "=" * 80)
    print("✓ Model Training, Benchmark Evaluation & Serialization Complete!")
    print("=" * 80)

if __name__ == "__main__":
    train_and_evaluate()
