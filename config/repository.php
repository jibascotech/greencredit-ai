<?php
/**
 * GreenCredit AI - Assessment Repository & SQLite Data Service
 * 10Alytics Global Hackathon 2026 - Finance Track
 */

require_once __DIR__ . '/database.php';

class AssessmentRepository {

    /**
     * Seed demonstration records if tables are empty
     */
    public static function seedDemonstrationData(): void {
        $pdo = Database::getConnection();

        // Check if inclusion records exist
        $stmt = $pdo->query("SELECT COUNT(*) FROM financial_inclusion_assessments");
        $incCount = (int)$stmt->fetchColumn();

        if ($incCount === 0) {
            $inclusionSamples = [
                [
                    'applicant_name' => 'Amara Diallo',
                    'country' => 'Kenya',
                    'region_type' => 'semi-urban',
                    'gender' => 'female',
                    'age' => 32,
                    'education_level' => 'secondary',
                    'mobile_money_access' => 1,
                    'formal_bank_account' => 0,
                    'monthly_income_usd' => 450.0,
                    'informal_income_ratio' => 0.40,
                    'savings_frequency' => 'monthly',
                    'utility_bill_payment_rate' => 0.88,
                    'inclusion_probability' => 0.74,
                    'predicted_credit_tier' => 'Tier 1 - Low Risk',
                    'estimated_credit_score' => 707,
                    'ai_confidence_score' => 0.82,
                    'key_drivers' => json_encode([
                        ['feature' => 'Mobile Money History', 'impact' => 'positive', 'weight' => 0.25, 'explanation' => 'Active mobile money transactional engagement.'],
                        ['feature' => 'Utility Payment Consistency', 'impact' => 'positive', 'weight' => 0.22, 'explanation' => '88% on-time utility settlements.']
                    ]),
                    'model_version' => 'v0.1.0-baseline-heuristic',
                    'status' => 'approved',
                    'created_at' => date('Y-m-d H:i:s', strtotime('-1 hours'))
                ],
                [
                    'applicant_name' => 'Kofi Mensah',
                    'country' => 'Ghana',
                    'region_type' => 'urban',
                    'gender' => 'male',
                    'age' => 41,
                    'education_level' => 'tertiary',
                    'mobile_money_access' => 1,
                    'formal_bank_account' => 1,
                    'monthly_income_usd' => 1100.0,
                    'informal_income_ratio' => 0.15,
                    'savings_frequency' => 'weekly',
                    'utility_bill_payment_rate' => 0.95,
                    'inclusion_probability' => 0.88,
                    'predicted_credit_tier' => 'Tier 1 - Low Risk',
                    'estimated_credit_score' => 784,
                    'ai_confidence_score' => 0.86,
                    'key_drivers' => json_encode([
                        ['feature' => 'Existing Banking Relationship', 'impact' => 'positive', 'weight' => 0.20, 'explanation' => 'Established commercial banking history.'],
                        ['feature' => 'Weekly Savings Regularity', 'impact' => 'positive', 'weight' => 0.18, 'explanation' => 'Consistent liquidity buffer.']
                    ]),
                    'model_version' => 'v0.1.0-baseline-heuristic',
                    'status' => 'approved',
                    'created_at' => date('Y-m-d H:i:s', strtotime('-4 hours'))
                ],
                [
                    'applicant_name' => 'Zainab Nsubuga',
                    'country' => 'Uganda',
                    'region_type' => 'rural',
                    'gender' => 'female',
                    'age' => 28,
                    'education_level' => 'primary',
                    'mobile_money_access' => 1,
                    'formal_bank_account' => 0,
                    'monthly_income_usd' => 280.0,
                    'informal_income_ratio' => 0.75,
                    'savings_frequency' => 'irregular',
                    'utility_bill_payment_rate' => 0.65,
                    'inclusion_probability' => 0.52,
                    'predicted_credit_tier' => 'Tier 2 - Moderate Risk',
                    'estimated_credit_score' => 586,
                    'ai_confidence_score' => 0.78,
                    'key_drivers' => json_encode([
                        ['feature' => 'Mobile Money History', 'impact' => 'positive', 'weight' => 0.25, 'explanation' => 'Demonstrated peer-to-peer wallet transfers.'],
                        ['feature' => 'Informal Income Share', 'impact' => 'negative', 'weight' => -0.15, 'explanation' => 'Volatile informal cashflow structure.']
                    ]),
                    'model_version' => 'v0.1.0-baseline-heuristic',
                    'status' => 'referred',
                    'created_at' => date('Y-m-d H:i:s', strtotime('-12 hours'))
                ],
                [
                    'applicant_name' => 'Tariq Al-Mansoor',
                    'country' => 'Egypt',
                    'region_type' => 'urban',
                    'gender' => 'male',
                    'age' => 35,
                    'education_level' => 'vocational',
                    'mobile_money_access' => 1,
                    'formal_bank_account' => 0,
                    'monthly_income_usd' => 620.0,
                    'informal_income_ratio' => 0.50,
                    'savings_frequency' => 'monthly',
                    'utility_bill_payment_rate' => 0.78,
                    'inclusion_probability' => 0.65,
                    'predicted_credit_tier' => 'Tier 2 - Moderate Risk',
                    'estimated_credit_score' => 657,
                    'ai_confidence_score' => 0.80,
                    'key_drivers' => json_encode([
                        ['feature' => 'Utility Payment Track Record', 'impact' => 'positive', 'weight' => 0.18, 'explanation' => 'Stable electricity and telecommunication payments.'],
                        ['feature' => 'Vocational Enterprise Income', 'impact' => 'positive', 'weight' => 0.12, 'explanation' => 'Sufficient income for small trade debt servicing.']
                    ]),
                    'model_version' => 'v0.1.0-baseline-heuristic',
                    'status' => 'approved',
                    'created_at' => date('Y-m-d H:i:s', strtotime('-1 days'))
                ],
                [
                    'applicant_name' => 'Fatoumata Camara',
                    'country' => 'Senegal',
                    'region_type' => 'rural',
                    'gender' => 'female',
                    'age' => 22,
                    'education_level' => 'none',
                    'mobile_money_access' => 0,
                    'formal_bank_account' => 0,
                    'monthly_income_usd' => 160.0,
                    'informal_income_ratio' => 0.90,
                    'savings_frequency' => 'never',
                    'utility_bill_payment_rate' => 0.35,
                    'inclusion_probability' => 0.28,
                    'predicted_credit_tier' => 'Tier 3 - High Risk',
                    'estimated_credit_score' => 454,
                    'ai_confidence_score' => 0.81,
                    'key_drivers' => json_encode([
                        ['feature' => 'Lack of Mobile Wallet', 'impact' => 'negative', 'weight' => -0.22, 'explanation' => 'No digital footprint available.'],
                        ['feature' => 'Low Utility Settlement', 'impact' => 'negative', 'weight' => -0.20, 'explanation' => 'Irregular bills payment indicates liquidity stress.']
                    ]),
                    'model_version' => 'v0.1.0-baseline-heuristic',
                    'status' => 'declined',
                    'created_at' => date('Y-m-d H:i:s', strtotime('-2 days'))
                ]
            ];

            $sql = "INSERT INTO financial_inclusion_assessments (
                applicant_name, country, region_type, gender, age, education_level,
                mobile_money_access, formal_bank_account, monthly_income_usd, informal_income_ratio,
                savings_frequency, utility_bill_payment_rate, inclusion_probability, predicted_credit_tier,
                estimated_credit_score, ai_confidence_score, key_drivers, model_version, status, created_at
            ) VALUES (
                :applicant_name, :country, :region_type, :gender, :age, :education_level,
                :mobile_money_access, :formal_bank_account, :monthly_income_usd, :informal_income_ratio,
                :savings_frequency, :utility_bill_payment_rate, :inclusion_probability, :predicted_credit_tier,
                :estimated_credit_score, :ai_confidence_score, :key_drivers, :model_version, :status, :created_at
            )";

            $stmt = $pdo->prepare($sql);
            foreach ($inclusionSamples as $sample) {
                $stmt->execute($sample);
            }
        }

        // Check if ESG records exist
        $stmt = $pdo->query("SELECT COUNT(*) FROM sustainable_business_assessments");
        $esgCount = (int)$stmt->fetchColumn();

        if ($esgCount === 0) {
            $esgSamples = [
                [
                    'business_name' => 'EcoHarvest Agri-Processing Ltd',
                    'registration_number' => 'KE-BN-2023-9821',
                    'industry_sector' => 'Agriculture & Food Processing',
                    'country' => 'Rwanda',
                    'annual_turnover_usd' => 140000.0,
                    'employee_count' => 28,
                    'carbon_intensity_kg_per_revenue' => 0.28,
                    'renewable_energy_ratio' => 75.0,
                    'waste_diversion_rate' => 82.0,
                    'water_conservation_practices' => 1,
                    'fair_wage_certified' => 1,
                    'female_leadership_ratio' => 50.0,
                    'community_reinvestment_rate' => 3.8,
                    'compliance_audit_passed' => 1,
                    'anti_bribery_policy' => 1,
                    'reporting_transparency_score' => 88.0,
                    'environmental_score' => 82.5,
                    'social_score' => 83.2,
                    'governance_score' => 91.0,
                    'composite_esg_score' => 85.26,
                    'green_credit_eligible' => 1,
                    'green_tier' => 'Dark Green (AAA)',
                    'recommended_interest_discount_bps' => 75,
                    'model_version' => 'v0.1.0-esg-standard',
                    'created_at' => date('Y-m-d H:i:s', strtotime('-2 hours'))
                ],
                [
                    'business_name' => 'SolarGrid Micro-Utilities Ltd',
                    'registration_number' => 'GH-ER-2022-4410',
                    'industry_sector' => 'Renewable Energy',
                    'country' => 'Ghana',
                    'annual_turnover_usd' => 310000.0,
                    'employee_count' => 22,
                    'carbon_intensity_kg_per_revenue' => 0.15,
                    'renewable_energy_ratio' => 90.0,
                    'waste_diversion_rate' => 70.0,
                    'water_conservation_practices' => 1,
                    'fair_wage_certified' => 1,
                    'female_leadership_ratio' => 45.0,
                    'community_reinvestment_rate' => 4.2,
                    'compliance_audit_passed' => 1,
                    'anti_bribery_policy' => 1,
                    'reporting_transparency_score' => 92.0,
                    'environmental_score' => 86.0,
                    'social_score' => 81.5,
                    'governance_score' => 94.0,
                    'composite_esg_score' => 87.05,
                    'green_credit_eligible' => 1,
                    'green_tier' => 'Dark Green (AAA)',
                    'recommended_interest_discount_bps' => 75,
                    'model_version' => 'v0.1.0-esg-standard',
                    'created_at' => date('Y-m-d H:i:s', strtotime('-6 hours'))
                ],
                [
                    'business_name' => 'Kilimo Fresh Cold Logistics',
                    'registration_number' => 'TZ-LG-2024-1189',
                    'industry_sector' => 'Logistics & Supply Chain',
                    'country' => 'Tanzania',
                    'annual_turnover_usd' => 95000.0,
                    'employee_count' => 14,
                    'carbon_intensity_kg_per_revenue' => 0.48,
                    'renewable_energy_ratio' => 55.0,
                    'waste_diversion_rate' => 60.0,
                    'water_conservation_practices' => 0,
                    'fair_wage_certified' => 1,
                    'female_leadership_ratio' => 35.0,
                    'community_reinvestment_rate' => 2.5,
                    'compliance_audit_passed' => 1,
                    'anti_bribery_policy' => 1,
                    'reporting_transparency_score' => 78.0,
                    'environmental_score' => 67.5,
                    'social_score' => 72.0,
                    'governance_score' => 86.0,
                    'composite_esg_score' => 74.40,
                    'green_credit_eligible' => 1,
                    'green_tier' => 'Light Green (AA)',
                    'recommended_interest_discount_bps' => 50,
                    'model_version' => 'v0.1.0-esg-standard',
                    'created_at' => date('Y-m-d H:i:s', strtotime('-18 hours'))
                ],
                [
                    'business_name' => 'Nile Polymer Recyclers',
                    'registration_number' => 'UG-PL-2021-0301',
                    'industry_sector' => 'Manufacturing & Recycling',
                    'country' => 'Uganda',
                    'annual_turnover_usd' => 180000.0,
                    'employee_count' => 34,
                    'carbon_intensity_kg_per_revenue' => 0.52,
                    'renewable_energy_ratio' => 40.0,
                    'waste_diversion_rate' => 85.0,
                    'water_conservation_practices' => 1,
                    'fair_wage_certified' => 0,
                    'female_leadership_ratio' => 25.0,
                    'community_reinvestment_rate' => 1.8,
                    'compliance_audit_passed' => 1,
                    'anti_bribery_policy' => 0,
                    'reporting_transparency_score' => 70.0,
                    'environmental_score' => 71.0,
                    'social_score' => 52.0,
                    'governance_score' => 65.0,
                    'composite_esg_score' => 63.50,
                    'green_credit_eligible' => 1,
                    'green_tier' => 'Transition (A)',
                    'recommended_interest_discount_bps' => 25,
                    'model_version' => 'v0.1.0-esg-standard',
                    'created_at' => date('Y-m-d H:i:s', strtotime('-1 days'))
                ],
                [
                    'business_name' => 'Urban Brickworks Enterprise',
                    'registration_number' => 'NG-MN-2020-7732',
                    'industry_sector' => 'Construction & Materials',
                    'country' => 'Nigeria',
                    'annual_turnover_usd' => 85000.0,
                    'employee_count' => 19,
                    'carbon_intensity_kg_per_revenue' => 0.95,
                    'renewable_energy_ratio' => 12.0,
                    'waste_diversion_rate' => 25.0,
                    'water_conservation_practices' => 0,
                    'fair_wage_certified' => 0,
                    'female_leadership_ratio' => 10.0,
                    'community_reinvestment_rate' => 0.5,
                    'compliance_audit_passed' => 0,
                    'anti_bribery_policy' => 0,
                    'reporting_transparency_score' => 45.0,
                    'environmental_score' => 38.0,
                    'social_score' => 35.0,
                    'governance_score' => 40.0,
                    'composite_esg_score' => 37.70,
                    'green_credit_eligible' => 0,
                    'green_tier' => 'Ineligible',
                    'recommended_interest_discount_bps' => 0,
                    'model_version' => 'v0.1.0-esg-standard',
                    'created_at' => date('Y-m-d H:i:s', strtotime('-3 days'))
                ]
            ];

            $sql = "INSERT INTO sustainable_business_assessments (
                business_name, registration_number, industry_sector, country, annual_turnover_usd, employee_count,
                carbon_intensity_kg_per_revenue, renewable_energy_ratio, waste_diversion_rate, water_conservation_practices,
                fair_wage_certified, female_leadership_ratio, community_reinvestment_rate, compliance_audit_passed,
                anti_bribery_policy, reporting_transparency_score, environmental_score, social_score, governance_score,
                composite_esg_score, green_credit_eligible, green_tier, recommended_interest_discount_bps, model_version, created_at
            ) VALUES (
                :business_name, :registration_number, :industry_sector, :country, :annual_turnover_usd, :employee_count,
                :carbon_intensity_kg_per_revenue, :renewable_energy_ratio, :waste_diversion_rate, :water_conservation_practices,
                :fair_wage_certified, :female_leadership_ratio, :community_reinvestment_rate, :compliance_audit_passed,
                :anti_bribery_policy, :reporting_transparency_score, :environmental_score, :social_score, :governance_score,
                :composite_esg_score, :green_credit_eligible, :green_tier, :recommended_interest_discount_bps, :model_version, :created_at
            )";

            $stmt = $pdo->prepare($sql);
            foreach ($esgSamples as $sample) {
                $stmt->execute($sample);
            }
        }
    }

    /**
     * Get aggregate KPI indicators for Dashboard
     */
    public static function getDashboardKPIs(): array {
        self::seedDemonstrationData();
        $pdo = Database::getConnection();

        // Financial inclusion counts & averages
        $incStmt = $pdo->query("SELECT COUNT(*) as count, AVG(inclusion_probability) as avg_prob, AVG(estimated_credit_score) as avg_score FROM financial_inclusion_assessments");
        $incData = $incStmt->fetch();
        $incCount = (int)($incData['count'] ?? 0);
        $avgInclusionProb = round((float)($incData['avg_prob'] ?? 0.0) * 100, 1);
        $avgCreditScore = round((float)($incData['avg_score'] ?? 0));

        // ESG counts & green eligibility
        $esgStmt = $pdo->query("SELECT COUNT(*) as count, SUM(green_credit_eligible) as eligible_count, AVG(composite_esg_score) as avg_esg FROM sustainable_business_assessments");
        $esgData = $esgStmt->fetch();
        $esgCount = (int)($esgData['count'] ?? 0);
        $greenEligibleCount = (int)($esgData['eligible_count'] ?? 0);
        $avgEsgScore = round((float)($esgData['avg_esg'] ?? 0.0), 1);

        $totalAssessments = $incCount + $esgCount;

        // Credit Tier Breakdown
        $tierStmt = $pdo->query("SELECT predicted_credit_tier, COUNT(*) as cnt FROM financial_inclusion_assessments GROUP BY predicted_credit_tier");
        $tierBreakdown = [];
        while ($row = $tierStmt->fetch()) {
            $tierBreakdown[$row['predicted_credit_tier']] = (int)$row['cnt'];
        }

        // Green Tier Breakdown
        $greenTierStmt = $pdo->query("SELECT green_tier, COUNT(*) as cnt FROM sustainable_business_assessments GROUP BY green_tier");
        $greenTierBreakdown = [];
        while ($row = $greenTierStmt->fetch()) {
            $greenTierBreakdown[$row['green_tier']] = (int)$row['cnt'];
        }

        return [
            'total_assessments' => $totalAssessments,
            'inclusion_count' => $incCount,
            'esg_count' => $esgCount,
            'avg_inclusion_score' => $avgInclusionProb,
            'avg_credit_score' => $avgCreditScore,
            'green_eligible_count' => $greenEligibleCount,
            'avg_esg_score' => $avgEsgScore,
            'tier_breakdown' => $tierBreakdown,
            'green_tier_breakdown' => $greenTierBreakdown,
            'is_demonstration' => true
        ];
    }

    /**
     * Get unified recent assessment activity
     */
    public static function getRecentActivity(int $limit = 8): array {
        self::seedDemonstrationData();
        $pdo = Database::getConnection();

        $sql = "
            SELECT
                'inclusion' as type,
                id,
                applicant_name as subject_name,
                country,
                region_type as subtitle,
                inclusion_probability as score,
                predicted_credit_tier as tier_label,
                status as decision_status,
                created_at
            FROM financial_inclusion_assessments
            UNION ALL
            SELECT
                'esg' as type,
                id,
                business_name as subject_name,
                country,
                industry_sector as subtitle,
                composite_esg_score as score,
                green_tier as tier_label,
                CASE WHEN green_credit_eligible = 1 THEN 'eligible' ELSE 'ineligible' END as decision_status,
                created_at
            FROM sustainable_business_assessments
            ORDER BY created_at DESC
            LIMIT :limit
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Get all financial inclusion assessments
     */
    public static function getAllInclusion(int $limit = 100): array {
        self::seedDemonstrationData();
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM financial_inclusion_assessments ORDER BY created_at DESC LIMIT :limit");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Get all ESG assessments
     */
    public static function getAllESG(int $limit = 100): array {
        self::seedDemonstrationData();
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM sustainable_business_assessments ORDER BY created_at DESC LIMIT :limit");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Persist financial inclusion prediction
     */
    public static function saveInclusionRecord(array $req, array $res): int {
        $pdo = Database::getConnection();

        // Normalize education_level to SQLite CHECK constraint: ('none', 'primary', 'secondary', 'tertiary', 'vocational')
        $rawEdu = strtolower((string)($req['education_level'] ?? 'secondary'));
        if (strpos($rawEdu, 'tert') !== false || strpos($rawEdu, 'deg') !== false) {
            $normEdu = 'tertiary';
        } elseif (strpos($rawEdu, 'voc') !== false) {
            $normEdu = 'vocational';
        } elseif (strpos($rawEdu, 'sec') !== false) {
            $normEdu = 'secondary';
        } elseif (strpos($rawEdu, 'prim') !== false) {
            $normEdu = 'primary';
        } else {
            $normEdu = 'none';
        }

        // Normalize region_type to: ('urban', 'semi-urban', 'rural')
        $rawReg = strtolower((string)($req['region_type'] ?? 'semi-urban'));
        if (strpos($rawReg, 'semi') !== false) {
            $normReg = 'semi-urban';
        } elseif (strpos($rawReg, 'urb') !== false) {
            $normReg = 'urban';
        } else {
            $normReg = 'rural';
        }

        // Normalize gender to: ('female', 'male', 'other', 'undisclosed')
        $rawGen = strtolower((string)($req['gender'] ?? 'undisclosed'));
        $normGen = (in_array($rawGen, ['female', 'male', 'other', 'undisclosed'])) ? $rawGen : (strpos($rawGen, 'fem') !== false ? 'female' : (strpos($rawGen, 'mal') !== false ? 'male' : 'undisclosed'));

        // Normalize predicted_credit_tier to: ('Tier 1 - Low Risk', 'Tier 2 - Moderate Risk', 'Tier 3 - High Risk', 'Unscored')
        $rawTier = (string)($res['predicted_credit_tier'] ?? 'Unscored');
        if (in_array($rawTier, ['Tier 1 - Low Risk', 'Tier 2 - Moderate Risk', 'Tier 3 - High Risk', 'Unscored'])) {
            $normTier = $rawTier;
        } else {
            $prob = (float)($res['inclusion_probability'] ?? 0.0);
            $normTier = ($prob >= 0.70) ? 'Tier 1 - Low Risk' : (($prob >= 0.45) ? 'Tier 2 - Moderate Risk' : 'Tier 3 - High Risk');
        }

        $sql = "INSERT INTO financial_inclusion_assessments (
            applicant_name, country, region_type, gender, age, education_level,
            mobile_money_access, formal_bank_account, monthly_income_usd, informal_income_ratio,
            savings_frequency, utility_bill_payment_rate, inclusion_probability, predicted_credit_tier,
            estimated_credit_score, ai_confidence_score, key_drivers, model_version, status, created_at
        ) VALUES (
            :applicant_name, :country, :region_type, :gender, :age, :education_level,
            :mobile_money_access, :formal_bank_account, :monthly_income_usd, :informal_income_ratio,
            :savings_frequency, :utility_bill_payment_rate, :inclusion_probability, :predicted_credit_tier,
            :estimated_credit_score, :ai_confidence_score, :key_drivers, :model_version, :status, datetime('now')
        )";

        $stmt = $pdo->prepare($sql);
        $status = ($res['inclusion_probability'] >= 0.70) ? 'approved' : (($res['inclusion_probability'] >= 0.45) ? 'referred' : 'declined');

        $stmt->execute([
            ':applicant_name' => $req['applicant_name'] ?? 'Anonymous Applicant',
            ':country' => $req['country'] ?? 'Global',
            ':region_type' => $normReg,
            ':gender' => $normGen,
            ':age' => (int)($req['age'] ?? 30),
            ':education_level' => $normEdu,
            ':mobile_money_access' => !empty($req['mobile_money_access']) ? 1 : 0,
            ':formal_bank_account' => !empty($req['formal_bank_account']) ? 1 : 0,
            ':monthly_income_usd' => (float)($req['monthly_income_usd'] ?? 0.0),
            ':informal_income_ratio' => (float)($req['informal_income_ratio'] ?? 0.0),
            ':savings_frequency' => $req['savings_frequency'] ?? 'irregular',
            ':utility_bill_payment_rate' => (float)($req['utility_bill_payment_rate'] ?? 0.0),
            ':inclusion_probability' => (float)($res['inclusion_probability'] ?? 0.0),
            ':predicted_credit_tier' => $normTier,
            ':estimated_credit_score' => (int)($res['estimated_credit_score'] ?? 0),
            ':ai_confidence_score' => (float)($res['ai_confidence_score'] ?? 0.8),
            ':key_drivers' => json_encode($res['key_drivers'] ?? []),
            ':model_version' => $res['model_version'] ?? 'v0.1.0-baseline-heuristic',
            ':status' => $status
        ]);

        $insertedId = (int)$pdo->lastInsertId();

        // Write AI Audit Log
        try {
            $auditStmt = $pdo->prepare("INSERT INTO ai_audit_logs (
                module_name, reference_id, endpoint_called, model_version, input_payload_json, output_result_json, execution_time_ms
            ) VALUES (
                'financial_inclusion', :ref_id, '/api/v1/inclusion/predict', :model_version, :input_json, :output_json, 45.0
            )");
            $auditStmt->execute([
                ':ref_id' => $insertedId,
                ':model_version' => $res['model_version'] ?? 'v0.1.0-baseline-heuristic',
                ':input_json' => json_encode($req),
                ':output_json' => json_encode($res)
            ]);
        } catch (Exception $e) {
            // Silently log or ignore audit error
        }

        return $insertedId;
    }

    /**
     * Persist ESG assessment
     */
    public static function saveESGRecord(array $req, array $res): int {
        $pdo = Database::getConnection();

        $sql = "INSERT INTO sustainable_business_assessments (
            business_name, registration_number, industry_sector, country, annual_turnover_usd, employee_count,
            carbon_intensity_kg_per_revenue, renewable_energy_ratio, waste_diversion_rate, water_conservation_practices,
            fair_wage_certified, female_leadership_ratio, community_reinvestment_rate, compliance_audit_passed,
            anti_bribery_policy, reporting_transparency_score, environmental_score, social_score, governance_score,
            composite_esg_score, green_credit_eligible, green_tier, recommended_interest_discount_bps, model_version, created_at
        ) VALUES (
            :business_name, :registration_number, :industry_sector, :country, :annual_turnover_usd, :employee_count,
            :carbon_intensity_kg_per_revenue, :renewable_energy_ratio, :waste_diversion_rate, :water_conservation_practices,
            :fair_wage_certified, :female_leadership_ratio, :community_reinvestment_rate, :compliance_audit_passed,
            :anti_bribery_policy, :reporting_transparency_score, :environmental_score, :social_score, :governance_score,
            :composite_esg_score, :green_credit_eligible, :green_tier, :recommended_interest_discount_bps, :model_version, datetime('now')
        )";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':business_name' => $req['business_name'] ?? 'Anonymous Enterprise',
            ':registration_number' => $req['registration_number'] ?? ('REG-' . strtoupper(substr(md5(uniqid()), 0, 8))),
            ':industry_sector' => $req['industry_sector'] ?? 'General Business',
            ':country' => $req['country'] ?? 'Global',
            ':annual_turnover_usd' => (float)($req['annual_turnover_usd'] ?? 0.0),
            ':employee_count' => (int)($req['employee_count'] ?? 1),
            ':carbon_intensity_kg_per_revenue' => (float)($req['carbon_intensity_kg_per_revenue'] ?? 0.0),
            ':renewable_energy_ratio' => (float)($req['renewable_energy_ratio'] ?? 0.0),
            ':waste_diversion_rate' => (float)($req['waste_diversion_rate'] ?? 0.0),
            ':water_conservation_practices' => !empty($req['water_conservation_practices']) ? 1 : 0,
            ':fair_wage_certified' => !empty($req['fair_wage_certified']) ? 1 : 0,
            ':female_leadership_ratio' => (float)($req['female_leadership_ratio'] ?? 0.0),
            ':community_reinvestment_rate' => (float)($req['community_reinvestment_rate'] ?? 0.0),
            ':compliance_audit_passed' => !empty($req['compliance_audit_passed']) ? 1 : 0,
            ':anti_bribery_policy' => !empty($req['anti_bribery_policy']) ? 1 : 0,
            ':reporting_transparency_score' => (float)($req['reporting_transparency_score'] ?? 50.0),
            ':environmental_score' => (float)($res['environmental_score'] ?? 0.0),
            ':social_score' => (float)($res['social_score'] ?? 0.0),
            ':governance_score' => (float)($res['governance_score'] ?? 0.0),
            ':composite_esg_score' => (float)($res['composite_esg_score'] ?? 0.0),
            ':green_credit_eligible' => !empty($res['green_credit_eligible']) ? 1 : 0,
            ':green_tier' => $res['green_tier'] ?? 'Standard (Neutral)',
            ':recommended_interest_discount_bps' => (int)($res['recommended_interest_discount_bps'] ?? 0),
            ':model_version' => $res['model_version'] ?? 'v0.1.0-esg-standard'
        ]);

        $insertedId = (int)$pdo->lastInsertId();

        // Write AI Audit Log
        try {
            $auditStmt = $pdo->prepare("INSERT INTO ai_audit_logs (
                module_name, reference_id, endpoint_called, model_version, input_payload_json, output_result_json, execution_time_ms
            ) VALUES (
                'sustainable_business', :ref_id, '/api/v1/esg/assess', :model_version, :input_json, :output_json, 52.0
            )");
            $auditStmt->execute([
                ':ref_id' => $insertedId,
                ':model_version' => $res['model_version'] ?? 'v0.1.0-esg-standard',
                ':input_json' => json_encode($req),
                ':output_json' => json_encode($res)
            ]);
        } catch (Exception $e) {
            // Silently log or ignore audit error
        }

        return $insertedId;
    }

    /**
     * Reset demonstration data
     */
    public static function resetData(): void {
        $pdo = Database::getConnection();
        $pdo->exec("DELETE FROM financial_inclusion_assessments");
        $pdo->exec("DELETE FROM sustainable_business_assessments");
        $pdo->exec("DELETE FROM ai_audit_logs");
        self::seedDemonstrationData();
    }
}
