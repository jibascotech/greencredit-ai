# GreenCredit AI — Data Dictionary & Feature Specification

**Document Version:** 1.0.0
**Project:** GreenCredit AI — 10Alytics Global Hackathon 2026 (Finance Track)
**Scope:** Machine Learning Dataset Schema, Transformation Pipeline, and Database Audit Storage

---

## 1. Primary Empirical Dataset Schema (Zindi / FinMark Trust)

The primary training dataset is derived from the *Financial Inclusion in Africa* survey conducted across 4 East African nations. Total records: **23,524** observations with zero missing values.

| Variable Name | Physical Type | Valid Domain / Categorical Values | Description & Socio-Economic Meaning | Role in ML Pipeline |
| :--- | :--- | :--- | :--- | :--- |
| `country` | `string` | `Kenya`, `Rwanda`, `Tanzania`, `Uganda` | Country of respondent residence. Benchmarks national regulatory and mobile-money adoption baselines. | Feature (One-Hot Encoded) |
| `year` | `integer` | `2016`, `2017`, `2018` | Year survey was administered. | Excluded from training to prevent temporal overfitting. |
| `uniqueid` | `string` | Unique alphanumeric string (e.g., `uniqueid_1`) | Respondent survey identifier. | Excluded from training (Dropped). |
| `location_type` | `string` | `Urban`, `Rural` | Geographic location environment. Proxy for physical distance to commercial bank branches. | Feature (One-Hot Encoded) |
| `cellphone_access` | `string` | `Yes`, `No` | Access to a mobile handset. Infrastructure prerequisite for digital onboarding. | Feature (One-Hot Encoded) |
| `household_size` | `integer` | `1` to `21` (Continuous) | Number of persons residing in the respondent's household. Indicator of family dependency ratio. | Feature (Standard Scaled) |
| `age_of_respondent` | `integer` | `16` to `100` (Continuous) | Chronological age in years. Captures earning lifecycle stage and financial asset accumulation. | Feature (Standard Scaled) |
| `gender_of_respondent` | `string` | `Female`, `Male` | Self-reported gender identity. Monitored for fairness and demographic parity. | Feature (One-Hot Encoded) |
| `relationship_with_head` | `string` | `Head of Household`, `Spouse`, `Child`, `Parent`, `Other relative`, `Other non-relatives` | Social position within the household unit. Proxy for financial decision-making agency. | Feature (One-Hot Encoded) |
| `marital_status` | `string` | `Married/Living together`, `Single/Never Married`, `Widowed`, `Divorced/Separated`, `Dont know` | Legal marital status. Proxy for domestic household economic resilience. | Feature (One-Hot Encoded) |
| `education_level` | `string` | `No formal education`, `Primary education`, `Secondary education`, `Vocational/Specialised training`, `Tertiary education`, `Other/Dont know/RTA` | Highest academic or vocational level completed. Strongest empirical predictor of formal banking. | Feature (One-Hot Encoded) |
| `job_type` | `string` | `Formally employed Government`, `Formally employed Private`, `Self employed`, `Informally employed`, `Farming and Fishing`, `Remittance Dependent`, `Government Dependent`, `Other Income`, `Dont Know/Refuse to answer`, `No Income` | Primary source of livelihood and income generation. Major determinant of banking necessity. | Feature (One-Hot Encoded) |
| **`bank_account`** | `string` / `int` | `Yes` (1), `No` (0) | Target Variable. Indicates whether the respondent holds a formal commercial bank account. | **Target Label** |

---

## 2. Target Variable Specification

- **Target Label:** `bank_account`
- **Binary Encoding:**
  - `1`: Formal commercial bank account owner (Banked) — **3,312 records (14.08%)**
  - `0`: No formal bank account (Unbanked) — **20,212 records (85.92%)**
- **Imbalance Ratio:** **6.10 : 1**
- **Target Interpretation:** Measures access to formal institutional banking infrastructure. It **does not** measure borrower default risk or willingness to repay.

---

## 3. Operational Feature Preprocessing & Transformation Pipeline

The feature pipeline is implemented in `ColumnTransformer`:

### 3.1 Numerical Transformations
```python
numeric_features = ['age_of_respondent', 'household_size']
numeric_transformer = Pipeline(steps=[
    ('imputer', SimpleImputer(strategy='median')),
    ('scaler', StandardScaler())
])
```

### 3.2 Categorical Transformations
```python
categorical_features = [
    'country', 'location_type', 'cellphone_access', 'gender_of_respondent',
    'relationship_with_head', 'marital_status', 'education_level', 'job_type'
]
categorical_transformer = Pipeline(steps=[
    ('imputer', SimpleImputer(strategy='most_frequent')),
    ('onehot', OneHotEncoder(handle_unknown='ignore', sparse_output=False))
])
```
Total output dimensionality after one-hot encoding: **37 binary and continuous feature columns**.

---

## 4. Supplementary Fintech Context Markers (Application Layer)

To support alternative underwriting and cashflow analysis on the frontend dashboard, four supplemental markers are ingested and stored alongside ML predictions:

| Marker Name | Type | Range / Options | Contextual Role in GreenCredit Dashboard |
| :--- | :--- | :--- | :--- |
| `monthly_income_usd` | Numeric | `$0.00` – `$50,000.00` | Debt-service capacity and baseline liquidity indicator. |
| `informal_income_ratio` | Float | `0.00` – `1.00` (`0%` – `100%`) | Degree of reliance on unregulated cash economies. |
| `savings_frequency` | String | `weekly`, `monthly`, `irregular`, `never` | Consistency of liquidity accumulation and financial discipline. |
| `utility_bill_payment_rate` | Float | `0.00` – `1.00` (`0%` – `100%`) | Micro-alternative proxy for credit payment reliability. |

---

## 5. SQLite Audit & Persistence Schema

Assessments are stored locally in `database/greencredit.sqlite`.

### Table: `financial_inclusion_assessments`
```sql
CREATE TABLE financial_inclusion_assessments (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    applicant_name TEXT NOT NULL,
    country TEXT NOT NULL,
    region_type TEXT NOT NULL,
    gender TEXT NOT NULL,
    age INTEGER NOT NULL,
    education_level TEXT NOT NULL,
    mobile_money_access INTEGER DEFAULT 0,
    formal_bank_account INTEGER DEFAULT 0,
    monthly_income_usd REAL DEFAULT 0.0,
    informal_income_ratio REAL DEFAULT 0.0,
    savings_frequency TEXT DEFAULT 'irregular',
    utility_bill_payment_rate REAL DEFAULT 0.0,
    inclusion_probability REAL NOT NULL,
    predicted_credit_tier TEXT NOT NULL,
    estimated_credit_score INTEGER NOT NULL,
    ai_confidence_score REAL NOT NULL,
    key_drivers TEXT,
    model_version TEXT NOT NULL,
    status TEXT DEFAULT 'pending',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
```

### Table: `sustainable_business_assessments`
```sql
CREATE TABLE sustainable_business_assessments (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    business_name TEXT NOT NULL,
    registration_number TEXT,
    industry_sector TEXT NOT NULL,
    country TEXT NOT NULL,
    annual_turnover_usd REAL NOT NULL,
    employee_count INTEGER NOT NULL,
    carbon_intensity_kg_per_revenue REAL NOT NULL,
    renewable_energy_ratio REAL NOT NULL,
    waste_diversion_rate REAL NOT NULL,
    water_conservation_practices INTEGER NOT NULL,
    fair_wage_certified INTEGER NOT NULL,
    female_leadership_ratio REAL NOT NULL,
    community_reinvestment_rate REAL NOT NULL,
    compliance_audit_passed INTEGER NOT NULL,
    anti_bribery_policy INTEGER NOT NULL,
    reporting_transparency_score REAL NOT NULL,
    environmental_score REAL NOT NULL,
    social_score REAL NOT NULL,
    governance_score REAL NOT NULL,
    composite_esg_score REAL NOT NULL,
    green_credit_eligible INTEGER NOT NULL,
    green_tier TEXT NOT NULL,
    recommended_interest_discount_bps INTEGER NOT NULL,
    model_version TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
```

### Table: `ai_audit_logs`
```sql
CREATE TABLE ai_audit_logs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    module_name TEXT NOT NULL,
    reference_id INTEGER NOT NULL,
    endpoint_called TEXT NOT NULL,
    model_version TEXT NOT NULL,
    input_payload_json TEXT NOT NULL,
    output_result_json TEXT NOT NULL,
    execution_time_ms REAL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
```
