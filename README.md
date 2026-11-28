# GreenCredit AI &mdash; Intelligent Finance. Sustainable Future.

[![Hackathon](https://img.shields.io/badge/10Alytics%20Global%20Hackathon-2026%20Finance%20Track-103D2B?style=for-the-badge)](https://10alytics.org)
[![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![FastAPI](https://img.shields.io/badge/FastAPI-0.115+-009688?style=for-the-badge&logo=fastapi&logoColor=white)](https://fastapi.tiangolo.com)
[![Scikit--Learn](https://img.shields.io/badge/scikit--learn-1.6+-F7931E?style=for-the-badge&logo=scikitlearn&logoColor=white)](https://scikit-learn.org)
[![ROC--AUC](https://img.shields.io/badge/ROC--AUC-0.8786-10B981?style=for-the-badge)](docs/model_evaluation.md)
[![Brier Score](https://img.shields.io/badge/Brier%20Score-0.0818-10B981?style=for-the-badge)](docs/model_evaluation.md)
[![SQLite](https://img.shields.io/badge/SQLite-3-003B57?style=for-the-badge&logo=sqlite&logoColor=white)](https://sqlite.org)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com)

**GreenCredit AI** is a premium sustainable finance SaaS platform engineered for the **10Alytics Global Hackathon 2026 Finance Track**. It combines a genuinely trained, calibrated, and explainable Machine Learning financial-inclusion model with a multi-pillar ESG assessment engine for preferential green commercial lending.

---

## Brand Identity & Design System

- **Product Name:** GreenCredit AI
- **Tagline:** *Intelligent Finance. Sustainable Future.*
- **Design Direction:** International fintech SaaS experience featuring clean typography (Inter / Manrope), glassmorphism cards, accessible contrast, responsive desktop/mobile layouts, and interactive Chart.js analytics.

### Brand Color Tokens
| Color Name | Hex Code | Visual Preview | Purpose |
| :--- | :--- | :---: | :--- |
| **Deep Forest** | `#103D2B` | ![#103D2B](https://via.placeholder.com/15/103D2B/000000?text=+) | Primary brand anchor, headers, deep cards |
| **Emerald** | `#10B981` | ![#10B981](https://via.placeholder.com/15/10B981/000000?text=+) | Accent, growth metrics, positive badges |
| **Soft Mint** | `#D1FAE5` | ![#D1FAE5](https://via.placeholder.com/15/D1FAE5/000000?text=+) | Background chips, active nav items, highlights |
| **Background** | `#F8FAFC` | ![#F8FAFC](https://via.placeholder.com/15/F8FAFC/000000?text=+) | Clean neutral SaaS canvas |
| **Slate** | `#1E293B` | ![#1E293B](https://via.placeholder.com/15/1E293B/000000?text=+) | High-readability body typography |
| **Amber** | `#F59E0B` | ![#F59E0B](https://via.placeholder.com/15/F59E0B/000000?text=+) | Transition alert, moderate risk tiers |

---

## Machine Learning Pipeline & Empirical Benchmarks

The financial inclusion engine has transitioned from a baseline heuristic into a **genuinely trained machine learning pipeline** trained on the official FinMark Trust / Zindi *Financial Inclusion in Africa* dataset ($N = 23,524$ individual survey records across Kenya, Rwanda, Tanzania, and Uganda).

### Empirical Model Performance (Holdout Test $N = 4,705$)
| Metric | Selected Model (Gradient Boosting) | Random Forest | Logistic Regression (L2) |
| :--- | :---: | :---: | :---: |
| **ROC-AUC Score** | **0.8786** | 0.8736 | 0.8646 |
| **PR-AUC (Avg Precision)** | **0.5981** | 0.5996 | 0.5733 |
| **Holdout Accuracy** | **89.01%** | 79.53% | 79.11% |
| **Precision (Banked Class)** | **70.31%** | 38.30% | 37.82% |
| **Brier Calibration Score** | **0.0818** *(Well-calibrated)* | 0.1445 | 0.1530 |
| **5-Fold CV Mean ROC-AUC** | **0.8612 ± 0.0092** | 0.8587 ± 0.0124 | 0.8472 ± 0.0097 |

> **Calibration Rationale:** In fintech risk assessment, calibrated probabilities are critical. Gradient Boosting achieves a Brier score of **0.0818** (43.4% lower error than Random Forest), ensuring predicted probabilities directly correspond to empirical account ownership frequencies.

### Top Predictors & Explainability (Permutation & SHAP)
1. **Highest Education Attained (`education_level`):** $+0.084$ ROC-AUC impact.
2. **Mobile Handset Access (`cellphone_access`):** $+0.050$ ROC-AUC impact.
3. **Employment & Livelihood (`job_type`):** $+0.045$ ROC-AUC impact.
4. **Country Environment (`country`):** $+0.040$ ROC-AUC impact.
5. **Respondent Age (`age_of_respondent`):** $+0.028$ ROC-AUC impact.

---

## Project Architecture

```
green/
├── api/                               # Python FastAPI ML Microservice
│   ├── app/
│   │   ├── __init__.py
│   │   ├── main.py                    # FastAPI app, CORS, router mounts
│   │   ├── config.py                  # Pydantic v2 settings & env loader
│   │   ├── routes/                    # REST API endpoints
│   │   │   ├── health.py              # Health check & model diagnostics
│   │   │   ├── inclusion.py           # Inclusion prediction & model metadata
│   │   │   └── esg.py                 # Multi-pillar ESG assessment routes
│   │   ├── models/                    # Pydantic request & response schemas
│   │   │   ├── inclusion_schema.py    # Inclusion validation & metadata schema
│   │   │   └── esg_schema.py          # ESG validation & discount tier schema
│   │   ├── services/                  # Business logic & baseline fallback
│   │   │   ├── inclusion_service.py   # Model inference dispatch & fallback
│   │   │   └── esg_service.py         # Multi-pillar ESG rating & discount tiers
│   │   └── ml/                        # ML Model Runtime
│   │       ├── model_loader.py        # ModelManager singleton & inference engine
│   │       └── financial_inclusion_model.joblib # Embedded model binary
│   ├── tests/                         # Automated Pytest Suite
│   │   └── test_api.py                # 6 unit & integration tests (100% pass)
│   └── run.py                         # Microservice runner
├── config/                            # Core PHP Configuration
│   ├── app.php                        # Brand tokens, constants, API health check
│   ├── database.php                   # PDO SQLite connection & migrations
│   └── repository.php                 # AssessmentRepository data access layer
├── database/                          # SQLite Persistence & Schema
│   ├── schema.sql                     # Relational DDL (5 tables, indexes)
│   ├── init_db.php                    # CLI database migration script
│   └── greencredit.sqlite             # Relational SQLite database
├── data/                              # Data Pipeline (Excluded from Git)
│   ├── raw/                           # Train.csv, Test.csv, VariableDefinitions.csv
│   └── processed/                     # financial_inclusion_cleaned.csv
├── docs/                              # Project Documentation
│   ├── model_card.md                  # Comprehensive ML Model Card
│   ├── data_dictionary.md             # Complete feature schema & variable dictionary
│   ├── model_evaluation.md            # Empirical validation & cross-validation report
│   ├── datasets.md                    # In-depth IMF & Kaggle integration guide
│   └── figures/                       # Exploratory & model diagnostic plots
├── models/                            # Model Checkpoints & Metadata
│   ├── financial_inclusion_model.joblib # Serialized Pipeline binary
│   └── model_metadata.json            # Model parameters, metrics & feature list
├── public/                            # Client-Side Assets
│   ├── css/style.css                  # Custom fintech SaaS CSS Design System
│   └── js/app.js                      # Client orchestrator, Chart.js & API sync
├── scripts/ml/                        # Reproducible ML Pipeline Scripts
│   ├── download_data.py               # Dataset acquisition script
│   ├── explore_data.py                # Exploratory data analysis & figure generator
│   ├── prepare_data.py                # Cleaning & preprocessing script
│   └── train_models.py                # Model training, tuning, evaluation & export
├── templates/                         # Modular PHP Layouts
│   ├── header.php                     # Navigation, typography, brand assets
│   └── footer.php                     # Footer, hackathon metadata, scripts
├── index.php                          # Single-page fintech SaaS dashboard (7 modules)
├── api_handler.php                    # Secure PHP API gateway for SQLite audits
├── requirements.txt                   # Python dependencies (FastAPI, Scikit-learn, etc.)
├── .gitignore                         # Git exclusion rules
└── README.md                          # Project documentation (this file)
```

---

## 7 Integrated Dashboard Modules

1. **Overview Dashboard:** Executive KPI meters, credit-tier and ESG doughnut charts, and recent activity audit log.
2. **Financial Inclusion Assessor:** Live inference form evaluating respondents using the trained Gradient Boosting model with SHAP/permutation explainability drivers and benchmark presets.
3. **Sustainable Business ESG Assessor:** Multi-pillar ESG rating form calculating Environmental, Social, Governance composite scores, green credit eligibility, and recommended rate discount (bps).
4. **Credit & Sustainability Analytics:** Multi-axis Chart.js visualizations covering score-to-probability correlations, sectoral ESG benchmarks, demographic distributions, and discount incentive schedules.
5. **Assessment History & Audit Registry:** Searchable, filterable audit registry with interactive modal viewer displaying raw JSON payloads and execution metrics.
6. **Dataset & Model Governance:** Detailed documentation of the empirical Zindi dataset ($N=23,524$), model parameters, validation metrics, and IMF FAS alignment.
7. **Platform Settings & Diagnostics:** Live FastAPI microservice status ping, database connectivity check, and audit data reset utility.

---

## Getting Started

### Prerequisites
- **PHP 8.1+** (e.g., bundled in XAMPP at `C:\xampp\php\php.exe`) with `pdo_sqlite` enabled.
- **Python 3.10+** (tested on Python 3.14).
- **Web Server:** XAMPP Apache or PHP built-in web server.

### 1. Database Setup
Initialize the SQLite relational schema:
```bash
# Using XAMPP PHP:
C:\xampp\php\php.exe database/init_db.php

# Or standard PHP if in PATH:
php database/init_db.php
```

### 2. Python Environment & Microservice Setup
Install dependencies:
```bash
python -m pip install -r requirements.txt
```

Launch the FastAPI microservice:
```bash
python api/run.py
```
- **Service Root:** `http://127.0.0.1:8000`
- **Interactive Swagger Docs:** `http://127.0.0.1:8000/docs`
- **Health & ML Status:** `http://127.0.0.1:8000/health`
- **Model Info:** `http://127.0.0.1:8000/api/v1/inclusion/model-info`

### 3. Launch the PHP Web Application
- **Via XAMPP Apache:** Place in `C:\xampp\htdocs\green` and navigate to `http://localhost/green/`.
- **Via PHP Built-in Server:**
  ```bash
  C:\xampp\php\php.exe -S localhost:8080
  ```
  Then visit `http://localhost:8080`.

### 4. Running Microservice Tests
Execute the automated test suite:
```bash
python -m pytest api/tests/test_api.py -v
```
All 6 tests verify root, health, model-info, trained prediction, heuristic fallback, and ESG scoring.

---

## Ethical AI, Fairness & Responsible Finance

- **Empirical Ground Truth:** All financial inclusion model metrics are derived from real survey records ($N=23,524$). No metrics or approvals are manufactured.
- **Account Ownership vs Credit Risk:** Predictions model formal commercial bank account ownership in East Africa. The system explicitly disclaims that account ownership is NOT credit default risk or an automated lending rejection.
- **Fairness & Demographic Parity:** Models are audited across gender, age groups, urban/rural locations, and countries. The low permutation weight for gender ($+0.005$) prevents bias amplification.
- **Zero Black-Box Opacity:** Every assessment returns explicit, signed feature contributions and is logged immutably in SQLite for regulatory auditability.

---

## License & Attribution

Developed for the **10Alytics Global Hackathon 2026 &mdash; Finance Track**.  
&copy; 2026 GreenCredit AI. All rights reserved.
