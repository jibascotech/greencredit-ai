# GreenCredit AI — Model Card: Financial Inclusion Predictor

**Model Name:** GreenCredit AI Financial Inclusion & Bank Account Ownership Estimator
**Version:** `v1.0.0-gradient-boosting`
**Date:** November 2026
**Pipeline Framework:** Scikit-Learn 1.6.1 (`GradientBoostingClassifier` within `sklearn.pipeline.Pipeline`)
**Track:** 10Alytics Global Hackathon 2026 — Finance Track

---

## 1. Model Overview & Purpose

### 1.1 Intended Use
The GreenCredit AI Financial Inclusion model estimates the empirical probability that an individual in East Africa has access to a **formal commercial bank account** (`bank_account` = 1) or is currently unbanked (`bank_account` = 0). It is engineered for:
1. **Financial Inclusion Benchmarking:** Identifying structural and socio-demographic barriers to formal banking penetration.
2. **Alternative Credit Onboarding:** Providing an objective, empirical baseline propensity score for unbanked micro-entrepreneurs lacking conventional credit bureau files.
3. **Targeted Financial Outreach:** Assisting development finance institutions (DFIs) and green fintechs in identifying unbanked segments suitable for mobile-first micro-credit.

### 1.2 Out of Scope & Misuse Warning
> [!IMPORTANT]
> **What this model IS NOT:**
> - **NOT a credit default risk model:** Formal bank account ownership does not measure loan repayment capability, willingness to pay, or probability of default (PD).
> - **NOT an automated loan approval or denial engine:** Decisions on debt extension must integrate cashflow metrics and debt-service capacity.
> - **NOT a universal credit score:** The estimated propensity score reflects demographic inclusion probabilities in Kenya, Rwanda, Tanzania, and Uganda, and must never be represented as an international credit bureau score (e.g., FICO).

---

## 2. Dataset & Training Overview

### 2.1 Primary Benchmark Dataset
- **Source:** FinMark Trust / FSD Africa via Zindi Competition (*Financial Inclusion in Africa*).
- **Observations:** 23,524 individual survey respondents.
- **Geographies:** Kenya (6,068), Rwanda (8,735), Tanzania (6,620), Uganda (2,101).
- **Target Distribution:**
  - `bank_account = 'No'` (0): 20,212 records (**85.92%**)
  - `bank_account = 'Yes'` (1): 3,312 records (**14.08%**)
  - Class Imbalance Ratio: **6.10 : 1**

### 2.2 Features Consumed
| Feature Name | Type | Encoded Format | Role |
| :--- | :--- | :--- | :--- |
| `country` | Categorical | One-Hot (4 categories) | National banking infrastructure benchmark |
| `location_type` | Categorical | One-Hot (Urban, Rural) | Physical distance and branch density proxy |
| `cellphone_access` | Binary | One-Hot (Yes, No) | Digital connectivity and mobile wallet prerequisite |
| `gender_of_respondent` | Categorical | One-Hot (Female, Male) | Monitored demographic attribute |
| `relationship_with_head` | Categorical | One-Hot (6 categories) | Household financial authority proxy |
| `marital_status` | Categorical | One-Hot (5 categories) | Household stability and co-dependency indicator |
| `education_level` | Categorical | One-Hot (6 categories) | Financial literacy and formal earning capacity |
| `job_type` | Categorical | One-Hot (10 categories) | Cashflow predictability and formal employment status |
| `age_of_respondent` | Numeric | Standard Scaler (16 – 100) | Lifecycle accumulation and economic maturity |
| `household_size` | Numeric | Standard Scaler (1 – 21) | Dependency burden and resource allocation |

---

## 3. Architecture & Hyperparameters

The model is encapsulated in an end-to-end reproducible Scikit-Learn `Pipeline`:
- **Pre-processor:** `ColumnTransformer` executing:
  - `StandardScaler` + `SimpleImputer(strategy='median')` for continuous numerical features.
  - `OneHotEncoder(handle_unknown='ignore', sparse_output=False)` for multi-category features.
- **Classifier:** `GradientBoostingClassifier`
  - `n_estimators`: 180
  - `learning_rate`: 0.08
  - `max_depth`: 4
  - `min_samples_split`: 10
  - `min_samples_leaf`: 4
  - `subsample`: 0.85
  - `random_state`: 42

---

## 4. Evaluation Benchmark Metrics

All metrics evaluated on a strictly isolated 20% holdout test set (**$N = 4,705$**), stratified on the target class.

| Metric | Selected Model (Gradient Boosting) | Random Forest | Logistic Regression (L2) |
| :--- | :---: | :---: | :---: |
| **ROC-AUC** | **0.8786** | 0.8736 | 0.8646 |
| **PR-AUC (Avg Precision)** | **0.5981** | 0.5996 | 0.5733 |
| **Accuracy** | **89.01%** | 79.53% | 79.11% |
| **Balanced Accuracy** | **67.65%** | 77.29% | 77.26% |
| **Precision (Banked Class)** | **70.31%** | 38.30% | 37.82% |
| **Recall (Banked Class)** | **37.92%** | 74.32% | 74.77% |
| **F1-Score (Banked Class)** | **0.4926** | 0.5057 | 0.5023 |
| **Brier Calibration Score** | **0.0818** | 0.1445 | 0.1530 |
| **5-Fold CV Mean ROC-AUC** | **0.8612 ± 0.0092** | 0.8587 ± 0.0124 | 0.8472 ± 0.0097 |

> [!NOTE]
> **Why Gradient Boosting was selected:**
> In fintech risk applications, **probability calibration** is paramount. Gradient Boosting achieved a Brier score of **0.0818** (close to 0 is perfectly calibrated), outperforming Random Forest (0.1445) and Logistic Regression (0.1530), while delivering an exceptional ROC-AUC of **0.8786** and high precision (**70.31%**), minimising false inclusions.

---

## 5. Explainability & Feature Attributions

### 5.1 Permutation Importance (Test Set)
1. **`education_level` (+0.084 drop in ROC-AUC):** Single strongest determinant. Holding tertiary or specialized vocational education dramatically increases formal account penetration.
2. **`cellphone_access` (+0.050 drop in ROC-AUC):** Mobile phone access functions as the gateway infrastructure for digital onboarding.
3. **`job_type` (+0.045 drop in ROC-AUC):** Formal employment (private or government) mandates bank account disbursement; informal or subsistence farming correlates with cash reliance.
4. **`country` (+0.040 drop in ROC-AUC):** Reflects national regulatory development (e.g., Kenya's M-Pesa ecosystem vs Uganda's cash economy).
5. **`age_of_respondent` (+0.028 drop in ROC-AUC):** Adults aged 28–55 exhibit higher banked rates than youth under 24.

### 5.2 SHAP Summary
A SHAP TreeExplainer analysis confirms that positive SHAP values are heavily concentrated in `education_level_Tertiary education`, `job_type_Formally employed Private`, `cellphone_access_Yes`, and `country_Kenya`.

---

## 6. Fairness & Demographic Disparity Audit

An empirical demographic disparity audit was conducted across 4 protected dimensions:

### 6.1 Gender Disparity
- **Dataset Prevalence:** Female respondents: 13,877 (59.0%), Male respondents: 9,647 (41.0%).
- **Empirical Banked Rate:** Female: **11.83%**, Male: **17.31%** (Disparity Ratio: 0.68).
- **Model Behavior:** The model's permutation importance for gender is minimal (+0.005), as predictive power is driven by education and formal employment rather than gender alone.

### 6.2 Urban vs Rural Disparity
- **Empirical Banked Rate:** Urban: **25.48%**, Rural: **9.09%** (Disparity Ratio: 0.36).
- **Infrastructure Barrier:** Rural respondents face significant physical distance from bank branches, heavily relying on mobile agents.

### 6.3 Geographic Disparity
- **Kenya:** **33.11%** banked rate.
- **Uganda:** **8.42%** banked rate.
- **Tanzania:** **9.11%** banked rate.
- **Rwanda:** **13.04%** banked rate.

---

## 7. Operational Deployment & Fallback Protocol

- **Artifact Location:** `models/financial_inclusion_model.joblib` and `api/app/ml/financial_inclusion_model.joblib`.
- **Runtime Inference:** Loaded dynamically on FastAPI startup via `app.ml.model_loader.ModelManager`.
- **Graceful Heuristic Fallback:** If the serialized model artifact is missing or corrupted, the inference service automatically reverts to `v0.1.0-baseline-heuristic`, flags `is_demonstration_baseline = true`, and informs the client without service interruption.
- **Audit Persistence:** Every prediction is logged to `database/greencredit.sqlite` under `financial_inclusion_assessments` and `ai_audit_logs`.
