# GreenCredit AI &mdash; Intelligent Finance. Sustainable Future.

[![Hackathon](https://img.shields.io/badge/10Alytics%20Global%20Hackathon-2026%20Finance%20Track-103D2B?style=for-the-badge)](https://10alytics.org)
[![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![FastAPI](https://img.shields.io/badge/FastAPI-0.115+-009688?style=for-the-badge&logo=fastapi&logoColor=white)](https://fastapi.tiangolo.com)
[![Scikit--Learn](https://img.shields.io/badge/scikit--learn-1.6+-F7931E?style=for-the-badge&logo=scikitlearn&logoColor=white)](https://scikit-learn.org)
[![SQLite](https://img.shields.io/badge/SQLite-3-003B57?style=for-the-badge&logo=sqlite&logoColor=white)](https://sqlite.org)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com)

**GreenCredit AI** is an AI-powered sustainable finance platform engineered for the **10Alytics Global Hackathon 2026 Finance Track**. It unites machine learning financial inclusion scoring for unbanked populations with taxonomy-aligned ESG sustainability ratings for climate-positive enterprises.

---

## Brand Identity & Design System

- **Product Name:** GreenCredit AI
- **Tagline:** *Intelligent Finance. Sustainable Future.*
- **Design Experience:** Modern international fintech SaaS with responsive cards, subtle glassmorphism, accessible contrast, and clean data visualizations.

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

## Core Pillars & Objectives

1. **Machine Learning Financial Inclusion Prediction:** Assesses creditworthiness for unbanked and informal-economy individuals using mobile money transactions, utility payment consistency, and demographic indicators.
2. **Sustainable Business & ESG Assessment:** Evaluates enterprise environmental footprint, circular waste management, social equity, and corporate governance to determine green loan eligibility and interest discount basis points.
3. **Professional Fintech Web Application:** High-performance, modular PHP 8.2 backend with Bootstrap 5 presentation layer and interactive Chart.js analytics.
4. **Interactive Analytics with Explainable AI (XAI):** Transparent feature attributions (SHAP format) and immutable audit trails to eliminate black-box opacity.

---

## Project Architecture

```
green/
├── api/                               # Python FastAPI ML Microservice
│   ├── app/
│   │   ├── __init__.py
│   │   ├── main.py                    # FastAPI entry point, CORS, routers
│   │   ├── config.py                  # API settings & environment loader
│   │   ├── routes/                    # REST API endpoints
│   │   │   ├── __init__.py
│   │   │   ├── health.py              # Health check & system diagnostics
│   │   │   ├── inclusion.py           # Financial inclusion prediction routes
│   │   │   └── esg.py                 # Sustainable business & ESG routes
│   │   ├── models/                    # Pydantic schemas (Request/Response)
│   │   │   ├── __init__.py
│   │   │   ├── inclusion_schema.py    # Inclusion input & output validation
│   │   │   └── esg_schema.py          # ESG input & output validation
│   │   └── services/                  # Business logic & baseline predictors
│   │       ├── __init__.py
│   │       ├── inclusion_service.py   # Inclusion scoring & explainable drivers
│   │       └── esg_service.py         # Multi-pillar ESG rating & discount tiers
│   ├── tests/                         # Microservice test suite
│   │   ├── __init__.py
│   │   └── test_api.py                # Unit & integration endpoint tests
│   └── run.py                         # FastAPI runner script
├── config/                            # Core PHP Configuration
│   ├── app.php                        # Brand tokens, constants, API health checker
│   └── database.php                   # PDO SQLite connection & migration manager
├── database/                          # Relational Storage & Schema
│   ├── schema.sql                     # DDL definition with foreign keys & indexes
│   ├── init_db.php                    # CLI database migration script
│   └── greencredit.sqlite             # SQLite database file (auto-generated)
├── docs/                              # Project Documentation
│   └── datasets.md                    # In-depth specification of IMF & Kaggle datasets
├── public/                            # Client-Side Assets
│   ├── css/
│   │   └── style.css                  # GreenCredit AI CSS Design System
│   └── js/
│       └── app.js                     # Front-end orchestrator & API ping tool
├── templates/                         # PHP Modular Layouts
│   ├── header.php                     # Navigation, typography, brand assets
│   └── footer.php                     # Footer, hackathon metadata, scripts
├── index.php                          # Foundation web application landing page
├── requirements.txt                   # Python dependencies (FastAPI, Scikit-learn, etc.)
├── .gitignore                         # Git exclusion rules
└── README.md                          # Project documentation (this file)
```

---

## Database Schema (SQLite)

The database schema is defined in `database/schema.sql` and includes:

1. `users`: Stores credit officers, risk analysts, ESG auditors, and administrators.
2. `financial_inclusion_assessments`: Tracks applicant demographics, mobile money usage, informal income ratio, ML inclusion probability, synthetic credit score, and risk tier.
3. `sustainable_business_assessments`: Tracks business profile, carbon intensity, renewable energy share, waste diversion, fair wages, governance checks, composite ESG score, and recommended interest discount (bps).
4. `ai_audit_logs`: Immutable audit log capturing every inference payload, output, explanation summary, execution latency, and client IP for compliance.
5. `system_settings`: Key-value registry for system parameters and hackathon metadata.

---

## Getting Started

### Prerequisites
- **PHP 8.1+** (e.g. bundled in XAMPP at `C:\xampp\php\php.exe`) with `pdo_sqlite` enabled.
- **Python 3.10+** (tested on Python 3.14).
- **Web Server:** XAMPP Apache or PHP built-in server.

### 1. Database Setup
Initialize the SQLite database and run all migrations:
```bash
# Using XAMPP PHP:
C:\xampp\php\php.exe database/init_db.php

# Or standard PHP if in PATH:
php database/init_db.php
```

### 2. Python Microservice Setup
Install the required Python dependencies:
```bash
python -m pip install -r requirements.txt
```

Launch the FastAPI microservice:
```bash
python api/run.py
```
The microservice will run on `http://127.0.0.1:8000`:
- **Interactive Swagger Docs:** [http://127.0.0.1:8000/docs](http://127.0.0.1:8000/docs)
- **ReDoc Documentation:** [http://127.0.0.1:8000/redoc](http://127.0.0.1:8000/redoc)
- **Health Check:** [http://127.0.0.1:8000/health](http://127.0.0.1:8000/health)

### 3. Running the PHP Web Application
- **Via XAMPP:** Start Apache in XAMPP Control Panel and navigate to [http://localhost/green/](http://localhost/green/).
- **Via PHP Built-in Server:**
  ```bash
  C:\xampp\php\php.exe -S localhost:8080
  ```
  Then visit [http://localhost:8080](http://localhost:8080).

### 4. Running Microservice Tests
Execute the unit and integration tests:
```bash
python -c "import sys; sys.path.insert(0, 'api'); import tests.test_api as t; t.test_root_endpoint(); t.test_health_endpoint(); t.test_inclusion_prediction(); t.test_esg_assessment(); print('All tests passed!')"
```

---

## Recommended Data Sources

Detailed empirical data sources and integration specifications are documented in [`docs/datasets.md`](docs/datasets.md):
- **IMF Financial Access Survey (FAS):** [https://www.imf.org/en/Data](https://www.imf.org/en/Data)
- **IMF Climate Change Indicators Dashboard (CID):** [https://climatedata.imf.org/](https://climatedata.imf.org/)
- **Kaggle Financial Inclusion in Africa:** [https://www.kaggle.com/datasets](https://www.kaggle.com/datasets)
- **Kaggle ESG & Credit Risk Benchmarks:** [https://www.kaggle.com/datasets](https://www.kaggle.com/datasets)

---

## Ethical AI & Responsible Lending Statement

GreenCredit AI follows responsible AI principles:
- **No Demonstration Data Fabricated as Ground Truth:** Initial foundation endpoints deliver structured, deterministic baseline heuristics clearly flagged as `is_demonstration_baseline = true`. No unverified model accuracy metrics are claimed prior to empirical model training.
- **Fairness & Non-Discrimination:** Models are designed with demographic parity audits to prevent bias across gender, age, and regional categories.
- **Explainability by Design:** Every credit assessment produces explainable feature attribution (SHAP-compatible) to inform borrowers how to improve their eligibility.

---

## License & Attribution

Developed for the **10Alytics Global Hackathon 2026 &mdash; Finance Track**.  
&copy; 2026 GreenCredit AI. All rights reserved.
