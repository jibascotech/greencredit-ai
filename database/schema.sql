-- ============================================================================
-- GreenCredit AI - Database Schema (SQLite)
-- 10Alytics Global Hackathon 2026 - Finance Track
-- Product: GreenCredit AI | Tagline: Intelligent Finance. Sustainable Future.
-- ============================================================================

PRAGMA foreign_keys = ON;

-- 1. Users & Loan Officers
CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    full_name TEXT NOT NULL,
    email TEXT UNIQUE NOT NULL,
    password_hash TEXT NOT NULL,
    organization TEXT DEFAULT '10Alytics GreenCredit Hub',
    role TEXT CHECK(role IN ('admin', 'loan_officer', 'risk_analyst', 'esg_auditor')) NOT NULL DEFAULT 'loan_officer',
    is_active INTEGER NOT NULL DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- 2. Financial Inclusion Profiles & Predictions
CREATE TABLE IF NOT EXISTS financial_inclusion_assessments (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER,
    applicant_name TEXT NOT NULL,
    national_id_hash TEXT,
    country TEXT NOT NULL DEFAULT 'Global/Emerging',
    region_type TEXT CHECK(region_type IN ('urban', 'semi-urban', 'rural')) NOT NULL DEFAULT 'semi-urban',
    gender TEXT CHECK(gender IN ('female', 'male', 'other', 'undisclosed')) NOT NULL,
    age INTEGER NOT NULL,
    education_level TEXT CHECK(education_level IN ('none', 'primary', 'secondary', 'tertiary', 'vocational')) NOT NULL,
    mobile_money_access INTEGER CHECK(mobile_money_access IN (0, 1)) NOT NULL DEFAULT 1,
    formal_bank_account INTEGER CHECK(formal_bank_account IN (0, 1)) NOT NULL DEFAULT 0,
    monthly_income_usd REAL NOT NULL DEFAULT 0.0,
    informal_income_ratio REAL NOT NULL DEFAULT 0.0,
    savings_frequency TEXT CHECK(savings_frequency IN ('never', 'irregular', 'monthly', 'weekly')) DEFAULT 'irregular',
    utility_bill_payment_rate REAL NOT NULL DEFAULT 0.0,
    
    -- AI / Model Prediction outputs
    inclusion_probability REAL DEFAULT NULL,
    predicted_credit_tier TEXT CHECK(predicted_credit_tier IN ('Tier 1 - Low Risk', 'Tier 2 - Moderate Risk', 'Tier 3 - High Risk', 'Unscored')) DEFAULT 'Unscored',
    estimated_credit_score INTEGER DEFAULT NULL,
    ai_confidence_score REAL DEFAULT NULL,
    key_drivers TEXT, -- JSON summary of top contributing factors (e.g. mobile money, income stability)
    model_version TEXT DEFAULT 'v0.1.0-baseline',
    
    status TEXT CHECK(status IN ('pending', 'approved', 'declined', 'referred')) NOT NULL DEFAULT 'pending',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- 3. Sustainable Business & ESG Assessments
CREATE TABLE IF NOT EXISTS sustainable_business_assessments (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER,
    business_name TEXT NOT NULL,
    registration_number TEXT,
    industry_sector TEXT NOT NULL,
    country TEXT NOT NULL DEFAULT 'Global/Emerging',
    annual_turnover_usd REAL NOT NULL DEFAULT 0.0,
    employee_count INTEGER NOT NULL DEFAULT 1,
    
    -- Environmental Metrics (E)
    carbon_intensity_kg_per_revenue REAL DEFAULT 0.0,
    renewable_energy_ratio REAL NOT NULL DEFAULT 0.0, -- percentage 0 - 100
    waste_diversion_rate REAL NOT NULL DEFAULT 0.0,   -- percentage 0 - 100
    water_conservation_practices INTEGER CHECK(water_conservation_practices IN (0, 1)) NOT NULL DEFAULT 0,
    
    -- Social Metrics (S)
    fair_wage_certified INTEGER CHECK(fair_wage_certified IN (0, 1)) NOT NULL DEFAULT 0,
    female_leadership_ratio REAL NOT NULL DEFAULT 0.0, -- percentage 0 - 100
    community_reinvestment_rate REAL NOT NULL DEFAULT 0.0,
    
    -- Governance Metrics (G)
    compliance_audit_passed INTEGER CHECK(compliance_audit_passed IN (0, 1)) NOT NULL DEFAULT 1,
    anti_bribery_policy INTEGER CHECK(anti_bribery_policy IN (0, 1)) NOT NULL DEFAULT 1,
    reporting_transparency_score REAL NOT NULL DEFAULT 50.0, -- 0 - 100
    
    -- ESG Composite Scores
    environmental_score REAL DEFAULT NULL,
    social_score REAL DEFAULT NULL,
    governance_score REAL DEFAULT NULL,
    composite_esg_score REAL DEFAULT NULL,
    
    -- Green Lending Decision
    green_credit_eligible INTEGER CHECK(green_credit_eligible IN (0, 1)) DEFAULT 0,
    green_tier TEXT CHECK(green_tier IN ('Dark Green (AAA)', 'Light Green (AA)', 'Transition (A)', 'Standard (Neutral)', 'Ineligible')) DEFAULT 'Standard (Neutral)',
    recommended_interest_discount_bps INTEGER DEFAULT 0, -- basis points (e.g., 75 bps = 0.75%)
    model_version TEXT DEFAULT 'v0.1.0-baseline',
    
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- 4. Explainable AI Audit Logs
CREATE TABLE IF NOT EXISTS ai_audit_logs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    module_name TEXT NOT NULL, -- 'financial_inclusion' or 'sustainable_business'
    reference_id INTEGER NOT NULL,
    endpoint_called TEXT NOT NULL,
    model_version TEXT NOT NULL,
    input_payload_json TEXT NOT NULL,
    output_result_json TEXT NOT NULL,
    explanation_json TEXT,
    execution_time_ms REAL,
    status_code INTEGER DEFAULT 200,
    ip_address TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- 5. System Settings & Hackathon Metadata
CREATE TABLE IF NOT EXISTS system_settings (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    setting_key TEXT UNIQUE NOT NULL,
    setting_value TEXT NOT NULL,
    description TEXT,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Indices for performance and search
CREATE INDEX IF NOT EXISTS idx_users_email ON users(email);
CREATE INDEX IF NOT EXISTS idx_fin_inclusion_applicant ON financial_inclusion_assessments(applicant_name);
CREATE INDEX IF NOT EXISTS idx_fin_inclusion_tier ON financial_inclusion_assessments(predicted_credit_tier);
CREATE INDEX IF NOT EXISTS idx_sustainable_biz_name ON sustainable_business_assessments(business_name);
CREATE INDEX IF NOT EXISTS idx_sustainable_green_tier ON sustainable_business_assessments(green_tier);
CREATE INDEX IF NOT EXISTS idx_ai_audit_ref ON ai_audit_logs(module_name, reference_id);

-- Initial seed metadata
INSERT OR IGNORE INTO system_settings (setting_key, setting_value, description) VALUES
('platform_name', 'GreenCredit AI', 'Product Brand Name'),
('tagline', 'Intelligent Finance. Sustainable Future.', 'Product Tagline'),
('hackathon_event', '10Alytics Global Hackathon 2026', 'Hackathon context'),
('hackathon_track', 'Finance Track', 'Competition Track'),
('schema_version', '1.0.0', 'Database schema migration version'),
('python_api_url', 'http://127.0.0.1:8000', 'FastAPI microservice endpoint');
