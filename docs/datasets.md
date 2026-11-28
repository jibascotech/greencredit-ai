# GreenCredit AI &mdash; Datasets & Empirical Methodology Specification
**10Alytics Global Hackathon 2026 &mdash; Finance Track**  
*Product:* GreenCredit AI | *Tagline:* Intelligent Finance. Sustainable Future.

---

## 1. Executive Summary & Objective

GreenCredit AI bridges two critical gaps in global finance:
1. **Predictive Financial Inclusion:** Bridging the credit access gap for unbanked and informal-economy participants (micro-entrepreneurs, smallholder farmers, and rural individuals) using non-traditional financial indicators and machine learning.
2. **Sustainable Business & ESG Evaluation:** Providing taxonomy-aligned, empirical sustainability ratings and green loan discount calibration for micro, small, and medium enterprises (MSMEs).

To ensure real-world validity, robustness, and regulatory alignment, the architecture integrates two gold-standard external data ecosystems:
- **International Monetary Fund (IMF) Official Data Portals**
- **Kaggle & Open Benchmark Finance Datasets**

> **Ethical AI & Data Transparency Notice:**  
> Machine learning model training has been successfully executed on the empirical 23,524 records from the Zindi / FinMark Trust Financial Inclusion in Africa benchmark survey. A Gradient Boosting Classifier (`v1.0.0-gradient-boosting`) was trained and validated, achieving an empirical holdout ROC-AUC of **0.8786** and Brier calibration score of **0.0818**. Full technical specifications, fairness audits, and feature attributions are documented in [docs/model_card.md](file:///c:/xampp/htdocs/green/docs/model_card.md), [docs/model_evaluation.md](file:///c:/xampp/htdocs/green/docs/model_evaluation.md), and [docs/data_dictionary.md](file:///c:/xampp/htdocs/green/docs/data_dictionary.md). Baseline heuristic scoring is retained strictly as an automatic fallback when serialized model artifacts are unavailable.

---

## 2. Recommended Data Sources

### A. International Monetary Fund (IMF) Data
*Primary URL:* [https://www.imf.org/en/Data](https://www.imf.org/en/Data)  
*Climate Data Portal:* [https://climatedata.imf.org/](https://climatedata.imf.org/)

#### 1. Financial Access Survey (FAS)
- **Coverage:** 189 jurisdictions, 2004 &ndash; Present (annual updates).
- **Core Utility:** The IMF FAS is the definitive global supply-side dataset on access to and use of financial services. It covers traditional commercial banking, microfinance institutions (MFIs), and digital money ecosystems (mobile money).
- **Key Indicators for GreenCredit AI:**
  - `FAS_MMA`: Mobile money registered accounts per 1,000 adults.
  - `FAS_MMT`: Number and value of mobile money transactions as a percentage of GDP.
  - `FAS_ATMA`: Automated Teller Machines (ATMs) per 100,000 adults / geographic density.
  - `FAS_LOAN_SME`: Outstanding loan tranches directed to SMEs as a fraction of domestic credit.
  - `FAS_DEP_FEMALE`: Proportion of bank and mobile money accounts held by women.
- **Application in Platform:** Supplies macro-level calibration priors to normalize regional baseline credit accessibility and detect regional disparities.

#### 2. IMF Climate Change Indicators Dashboard (CID)
- **Coverage:** Global economies categorized by income tiers and regional blocs.
- **Core Utility:** Supplies country and sector benchmarks on greenhouse gas (GHG) emissions intensity, renewable transition trajectories, and physical/transition climate vulnerabilities.
- **Key Indicators for GreenCredit AI:**
  - `CID_GHG_INTENSITY`: Total GHG emissions per unit of gross value added (kg CO₂e / USD).
  - `CID_RENEW_SHARE`: Renewable energy consumption as % of total final energy consumption.
  - `CID_TRANSITION_RISK`: National carbon tax exposure and fossil fuel subsidy phase-out index.
- **Application in Platform:** Benchmarks enterprise carbon footprints against national and sector medians for ESG scoring.

---

### B. Kaggle Finance Datasets
*Primary URL:* [https://www.kaggle.com/datasets](https://www.kaggle.com/datasets)

#### 1. Financial Inclusion in Africa Dataset
- **Origins:** FinMark Trust, Financial Sector Deepening (FSD) Africa & Data Science Nigeria.
- **Sample Size:** Approximately 33,600 surveyed individuals across Kenya, Rwanda, Tanzania, and Uganda.
- **Feature Schema:**
  | Variable Name | Type | Description | Predictive Role |
  | :--- | :--- | :--- | :--- |
  | `country` | Categorical | Country of respondent | Regional macro-factor |
  | `year` | Integer | Survey collection year (2016-2018) | Temporal baseline |
  | `location_type` | Categorical | `Rural` vs `Urban` | Infrastructure access indicator |
  | `cellphone_access` | Binary | `Yes` / `No` | Mobile infrastructure proxy |
  | `household_size` | Integer | Total individuals in domicile | Dependency burden |
  | `age_of_respondent`| Integer | Age in years (16 to 100) | Life-stage risk parameter |
  | `gender_of_respondent` | Categorical | `Female` / `Male` | Demographic fairness evaluation |
  | `relationship_with_head` | Categorical | Head, Spouse, Child, Other | Economic agency indicator |
  | `marital_status` | Categorical | Married, Single, Widowed, Divorced | Stability proxy |
  | `education_level` | Categorical | No formal, Primary, Secondary, Tertiary, Vocational | Human capital proxy |
  | `job_type` | Categorical | Farming, Self-employed, Formal Govt, Remittances, Informal | Cashflow regularity |
  | `bank_account` (Target) | Binary | `Yes` (1) / `No` (0) | Financial inclusion benchmark |

#### 2. ESG & Corporate Sustainability Datasets
- **Focus:** Micro and SME sustainability indicators, green bond issuers, and corporate governance metrics.
- **Feature Set:**
  - `energy_efficiency_kwh_per_sqm`
  - `renewable_energy_share_pct`
  - `waste_recycled_pct`
  - `workplace_safety_incident_rate`
  - `female_board_representation_pct`
  - `audited_financials_flag`
  - `compliance_violation_count`

---

## 3. Machine Learning Pipeline Architecture

```
[ IMF Macro Data & Kaggle Surveys ]
                │
                ▼
      [ Feature Engineering ]
  ├── Mobile Money Velocity
  ├── Cashflow Stability Index
  ├── Informal Sector Discount
  └── Sectoral Carbon Intensity
                │
                ▼
  [ Scikit-Learn Model Training ]
  ├── Balanced Random Forest
  ├── Gradient Boosting (LightGBM / XGBoost)
  └── Logistic Regression (Interpretable Baseline)
                │
                ▼
      [ Explainability (XAI) ]
  ├── SHAP Feature Attribution
  ├── Demographic Parity Auditing
  └── Counterfactual Recommendations
                │
                ▼
 [ GreenCredit FastAPI Service ] ──> [ PHP Executive Dashboard ]
```

### Explainable AI (XAI) Strategy
1. **SHAP (SHapley Additive exPlanations):** Computes exact marginal contributions for each applicant feature, delivering human-interpretable rationale for credit decisions.
2. **Adverse Action Transparency:** For applicants falling into higher risk tiers, the system automatically produces counterfactual steps (e.g. *"Maintaining on-time utility settlements for 3 consecutive months increases credit tier eligibility by 28%"*).
3. **Fairness Metrics:** Constant auditing across gender and urban/rural divides to prevent bias amplification.

---

## 4. Green Financing Incentive Mechanism

GreenCredit AI links ESG performance directly to lending terms through a basis point discount schedule:

| Composite ESG Score | Green Classification Tier | Interest Rate Benefit | Capital Allocation Priority |
| :---: | :---: | :---: | :---: |
| **80.0 &ndash; 100.0** | Dark Green (AAA) | -75 bps (0.75% discount) | Tier 1 Fast-track Green Tranche |
| **68.0 &ndash; 79.9** | Light Green (AA) | -50 bps (0.50% discount) | Preferred Sustainability Tranche |
| **55.0 &ndash; 67.9** | Transition (A) | -25 bps (0.25% discount) | Transition Loan Facilities |
| **40.0 &ndash; 54.9** | Standard (Neutral) | Standard Market Rate | General Commercial Facility |
| **< 40.0** | Ineligible | Not eligible for green rates | Remediation Advisory Required |

---

## 5. Summary of Compliance & Reproducibility

- Datasets are stored in partitioned, non-committable local folders (`data/raw/`, `data/processed/`) governed by `.gitignore`.
- Model checkpoints, pipelines, and scalers will be serialized using `joblib` into `api/app/artifacts/`.
- Every prediction generates an immutable trace in the SQLite `ai_audit_logs` table for compliance audits.
