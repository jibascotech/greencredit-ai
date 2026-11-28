<?php
/**
 * GreenCredit AI - Premium Fintech SaaS Application
 * 10Alytics Global Hackathon 2026 - Finance Track
 * 
 * Product: GreenCredit AI
 * Tagline: Intelligent Finance. Sustainable Future.
 */

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/repository.php';

// Retrieve live data from SQLite
$kpis = AssessmentRepository::getDashboardKPIs();
$recentActivities = AssessmentRepository::getRecentActivity(10);
$allInclusion = AssessmentRepository::getAllInclusion(50);
$allESG = AssessmentRepository::getAllESG(50);

require_once __DIR__ . '/templates/header.php';
?>

<!-- ========================================================================= -->
<!-- 1. OVERVIEW DASHBOARD VIEW -->
<!-- ========================================================================= -->
<section class="gc-view-pane active" id="view-overview">
    <!-- Welcome & Context Banner -->
    <div class="gc-card p-4 mb-4" style="background: linear-gradient(135deg, #FFFFFF 0%, #F8FAFC 100%);">
        <div class="row align-items-center g-3">
            <div class="col-lg-8">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge px-3 py-1 rounded-pill" style="background-color: var(--gc-soft-mint); color: var(--gc-deep-forest); font-weight: 600; font-size: 0.75rem;">
                        <i class="bi bi-shield-check me-1"></i> Sustainable Fintech Hub
                    </span>
                    <span class="badge bg-light text-success border" style="font-size: 0.75rem;">
                        <i class="bi bi-check-circle me-1"></i> Trained ML Model Active (Gradient Boosting)
                    </span>
                </div>
                <h2 class="h3 fw-bold mb-1">Intelligent Finance. <span style="color: var(--gc-emerald);">Sustainable Future.</span></h2>
                <p class="text-muted small mb-0">
                    Unified executive console combining <strong>trained machine-learning financial inclusion prediction</strong> (calibrated on 23,524 East African survey observations) with <strong>taxonomy-aligned ESG sustainability ratings</strong> for preferential green capital.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-inline-flex gap-2">
                    <button class="btn btn-sm btn-gc-outline btn-switch-view" data-target-view="inclusion">
                        <i class="bi bi-person-plus me-1"></i> Assess Individual
                    </button>
                    <button class="btn btn-sm btn-gc-emerald btn-switch-view" data-target-view="esg">
                        <i class="bi bi-tree me-1"></i> Assess Business
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- 5 Core KPI Cards -->
    <div class="row g-3 mb-4">
        <!-- Total Assessments -->
        <div class="col-sm-6 col-xl">
            <div class="gc-kpi-card h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <span class="text-muted fw-semibold small">Total Assessments</span>
                    <div class="gc-kpi-icon-wrap accent-forest">
                        <i class="bi bi-clipboard2-data"></i>
                    </div>
                </div>
                <div class="gc-kpi-val" id="kpi-total-assessments"><?= (int)$kpis['total_assessments'] ?></div>
                <p class="gc-kpi-sub">
                    <span class="text-success fw-bold"><i class="bi bi-database me-1"></i> SQLite Audited</span>
                </p>
            </div>
        </div>

        <!-- Financial Inclusion -->
        <div class="col-sm-6 col-xl">
            <div class="gc-kpi-card h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <span class="text-muted fw-semibold small">Inclusion Profiles</span>
                    <div class="gc-kpi-icon-wrap accent-blue">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
                <div class="gc-kpi-val" id="kpi-inclusion-count"><?= (int)$kpis['inclusion_count'] ?></div>
                <p class="gc-kpi-sub">
                    <span>Trained Model: <strong>87.9% ROC-AUC</strong></span>
                </p>
            </div>
        </div>

        <!-- ESG Assessments -->
        <div class="col-sm-6 col-xl">
            <div class="gc-kpi-card h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <span class="text-muted fw-semibold small">ESG Enterprises</span>
                    <div class="gc-kpi-icon-wrap accent-emerald">
                        <i class="bi bi-building-check"></i>
                    </div>
                </div>
                <div class="gc-kpi-val" id="kpi-esg-count"><?= (int)$kpis['esg_count'] ?></div>
                <p class="gc-kpi-sub">
                    <span>Avg ESG Rating: <strong><?= $kpis['avg_esg_score'] ?>/100</strong></span>
                </p>
            </div>
        </div>

        <!-- Average Inclusion Score -->
        <div class="col-sm-6 col-xl">
            <div class="gc-kpi-card h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <span class="text-muted fw-semibold small">Avg Inclusion Rate</span>
                    <div class="gc-kpi-icon-wrap accent-purple">
                        <i class="bi bi-percent"></i>
                    </div>
                </div>
                <div class="gc-kpi-val" id="kpi-avg-inclusion"><?= $kpis['avg_inclusion_score'] ?>%</div>
                <p class="gc-kpi-sub">
                    <span>Account Ownership Propensity</span>
                </p>
            </div>
        </div>

        <!-- Green Credit Eligible -->
        <div class="col-sm-6 col-xl">
            <div class="gc-kpi-card h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <span class="text-muted fw-semibold small">Green-Credit Eligible</span>
                    <div class="gc-kpi-icon-wrap accent-amber">
                        <i class="bi bi-patch-check"></i>
                    </div>
                </div>
                <div class="gc-kpi-val text-success" id="kpi-green-eligible"><?= (int)$kpis['green_eligible_count'] ?></div>
                <p class="gc-kpi-sub">
                    <span><?= round(((int)$kpis['green_eligible_count'] / max(1, (int)$kpis['esg_count'])) * 100) ?>% Qualified for Green Tranches</span>
                </p>
            </div>
        </div>
    </div>

    <!-- Analytics Charts Row -->
    <div class="row g-4 mb-4">
        <!-- Chart 1: Financial Inclusion & Credit Tier Distribution -->
        <div class="col-lg-7">
            <div class="gc-card h-100">
                <div class="gc-card-header">
                    <div>
                        <h6 class="fw-bold mb-0">Financial Inclusion Barrier Distribution</h6>
                        <span class="small text-muted">Distribution across Low Barrier (Tier 1), Moderate (Tier 2), and High Barrier (Tier 3)</span>
                    </div>
                    <span class="badge bg-light text-muted border">Chart.js</span>
                </div>
                <div class="gc-card-body">
                    <div style="height: 280px; position: relative;">
                        <canvas id="chartOverviewInclusion"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chart 2: ESG Performance & Green Tier Breakdown -->
        <div class="col-lg-5">
            <div class="gc-card h-100">
                <div class="gc-card-header">
                    <div>
                        <h6 class="fw-bold mb-0">ESG Green Tier Classification</h6>
                        <span class="small text-muted">Enterprise sustainability tier distribution</span>
                    </div>
                    <span class="badge bg-light text-muted border">Taxonomy</span>
                </div>
                <div class="gc-card-body d-flex flex-column align-items-center justify-content-center">
                    <div style="height: 240px; width: 100%; position: relative;">
                        <canvas id="chartOverviewESG"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Assessment Activity Table -->
    <div class="gc-card mb-4">
        <div class="gc-card-header">
            <div>
                <h6 class="fw-bold mb-0">Recent Assessment Activity</h6>
                <span class="small text-muted">Latest applicant predictions and enterprise ESG audits</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <div class="btn-group btn-group-sm" role="group" id="recentFilterGroup">
                    <button type="button" class="btn btn-outline-secondary active" data-filter="all">All</button>
                    <button type="button" class="btn btn-outline-secondary" data-filter="inclusion">Inclusion</button>
                    <button type="button" class="btn btn-outline-secondary" data-filter="esg">ESG</button>
                </div>
                <button class="btn btn-sm btn-gc-outline btn-switch-view" data-target-view="history">
                    View All History <i class="bi bi-arrow-right ms-1"></i>
                </button>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="tableRecentActivity">
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Subject / Name</th>
                        <th>Country & Sector</th>
                        <th>Score / Probability</th>
                        <th>Tier Classification</th>
                        <th>Status</th>
                        <th>Date & Time</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($recentActivities)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                No assessment records found in SQLite database.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($recentActivities as $act): ?>
                            <tr data-type="<?= htmlspecialchars($act['type']) ?>">
                                <td>
                                    <?php if ($act['type'] === 'inclusion'): ?>
                                        <span class="badge bg-primary-subtle text-primary border">
                                            <i class="bi bi-person me-1"></i> Inclusion
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-success-subtle text-success border">
                                            <i class="bi bi-tree me-1"></i> ESG Business
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-bold text-dark">
                                    <?= htmlspecialchars($act['subject_name']) ?>
                                </td>
                                <td>
                                    <div><?= htmlspecialchars($act['country']) ?></div>
                                    <div class="small text-muted"><?= htmlspecialchars($act['subtitle']) ?></div>
                                </td>
                                <td>
                                    <?php if ($act['type'] === 'inclusion'): ?>
                                        <div class="fw-bold"><?= round((float)$act['score'] * 100, 1) ?>%</div>
                                        <div class="small text-muted">Account Propensity</div>
                                    <?php else: ?>
                                        <div class="fw-bold text-success"><?= round((float)$act['score'], 1) ?>/100</div>
                                        <div class="small text-muted">ESG Composite</div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php 
                                    $tierClass = 'tier-standard';
                                    if (strpos($act['tier_label'], 'Tier 1') !== false || strpos($act['tier_label'], 'Dark Green') !== false) {
                                        $tierClass = 'tier-low-risk';
                                    } elseif (strpos($act['tier_label'], 'Tier 2') !== false || strpos($act['tier_label'], 'Light Green') !== false || strpos($act['tier_label'], 'Transition') !== false) {
                                        $tierClass = 'tier-moderate-risk';
                                    } elseif (strpos($act['tier_label'], 'Tier 3') !== false || strpos($act['tier_label'], 'Ineligible') !== false) {
                                        $tierClass = 'tier-high-risk';
                                    }
                                    ?>
                                    <span class="gc-badge-tier <?= $tierClass ?>">
                                        <?= htmlspecialchars($act['tier_label']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($act['decision_status'] === 'approved' || $act['decision_status'] === 'eligible'): ?>
                                        <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> High Inclusion</span>
                                    <?php elseif ($act['decision_status'] === 'referred'): ?>
                                        <span class="badge bg-warning text-dark"><i class="bi bi-pause-circle me-1"></i> Transition</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary"><i class="bi bi-info-circle me-1"></i> Underbanked</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-muted small">
                                    <?= date('M d, Y &bull; H:i', strtotime($act['created_at'])) ?>
                                </td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-light border btn-view-audit"
                                            data-type="<?= htmlspecialchars($act['type']) ?>"
                                            data-id="<?= (int)$act['id'] ?>"
                                            data-name="<?= htmlspecialchars($act['subject_name']) ?>">
                                        <i class="bi bi-eye"></i> Details
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- ========================================================================= -->
<!-- 2. FINANCIAL INCLUSION ASSESSMENT MODULE -->
<!-- ========================================================================= -->
<section class="gc-view-pane" id="view-inclusion">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-1">Financial Inclusion & Bank Account Ownership Prediction</h4>
            <p class="text-muted small mb-0">
                Trained Gradient Boosting model evaluated on 23,524 empirical survey records to predict formal account ownership with explainable feature attribution.
            </p>
        </div>
        <div class="d-flex gap-2">
            <span class="badge bg-success-subtle text-success border d-flex align-items-center">
                <i class="bi bi-check-circle-fill me-1"></i> Model: v1.0.0-gradient-boosting (Trained ML)
            </span>
        </div>
    </div>

    <!-- Notice Banner -->
    <div class="alert alert-light border small text-muted d-flex align-items-center mb-4">
        <i class="bi bi-shield-check text-success fs-5 me-2 flex-shrink-0"></i>
        <div>
            <strong>Machine Learning Model Scope & Objective:</strong> This pipeline is trained on the official Zindi / FinMark Trust Financial Inclusion in Africa survey (Kenya, Rwanda, Tanzania, and Uganda). It predicts the likelihood of <strong>formal bank account ownership</strong> based on demographic and socio-economic markers. It is a research inclusion indicator, not a credit default risk evaluation or lending approval.
        </div>
    </div>

    <div class="row g-4">
        <!-- Assessment Form Column -->
        <div class="col-lg-7">
            <div class="gc-card">
                <div class="gc-card-header d-flex justify-content-between align-items-center">
                    <span class="fw-bold small text-uppercase text-muted"><i class="bi bi-person-lines-fill me-1"></i> Survey Respondent Profile</span>
                    <!-- Quick Presets -->
                    <div class="dropdown">
                        <button class="btn btn-sm btn-light border dropdown-toggle text-dark" type="button" data-bs-toggle="dropdown">
                            <i class="bi bi-magic me-1"></i> Benchmark Profiles
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm small">
                            <li><a class="dropdown-item btn-preset-inc" href="#" data-preset="formal_worker">Profile 1: Formal Private Employee (Kenya)</a></li>
                            <li><a class="dropdown-item btn-preset-inc" href="#" data-preset="micro_merchant">Profile 2: Self-Employed Trader (Kenya)</a></li>
                            <li><a class="dropdown-item btn-preset-inc" href="#" data-preset="farmer">Profile 3: Rural Farmer (Uganda)</a></li>
                            <li><a class="dropdown-item btn-preset-inc" href="#" data-preset="unbanked_informal">Profile 4: Informal Day Laborer (Rwanda)</a></li>
                        </ul>
                    </div>
                </div>
                <div class="gc-card-body">
                    <form id="formInclusionAssessment" novalidate>
                        <!-- Row 1: Name and Country -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-7">
                                <label class="form-label" for="inc_applicant_name">Respondent Full Name *</label>
                                <input type="text" class="form-control" id="inc_applicant_name" required placeholder="e.g. Amara Diallo" value="Amara Diallo">
                            </div>
                            <div class="col-md-5">
                                <label class="form-label" for="inc_country">Country *</label>
                                <select class="form-select" id="inc_country" required>
                                    <option value="Kenya" selected>Kenya (Trained)</option>
                                    <option value="Rwanda">Rwanda (Trained)</option>
                                    <option value="Tanzania">Tanzania (Trained)</option>
                                    <option value="Uganda">Uganda (Trained)</option>
                                    <option value="Nigeria">Nigeria (Regional)</option>
                                    <option value="Ghana">Ghana (Regional)</option>
                                    <option value="Senegal">Senegal (Regional)</option>
                                </select>
                            </div>
                        </div>

                        <!-- Row 2: Region, Gender, Age -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label" for="inc_region_type">Location Environment *</label>
                                <select class="form-select" id="inc_region_type" required>
                                    <option value="urban" selected>Urban</option>
                                    <option value="rural">Rural</option>
                                    <option value="semi-urban">Semi-Urban</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="inc_gender">Gender *</label>
                                <select class="form-select" id="inc_gender" required>
                                    <option value="female" selected>Female</option>
                                    <option value="male">Male</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="inc_age">Age (Years) *</label>
                                <input type="number" class="form-control" id="inc_age" min="16" max="100" required value="32">
                            </div>
                        </div>

                        <!-- Row 3: Education & Job Type (Top ML Predictors) -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label" for="inc_education_level">Highest Education Attained *</label>
                                <select class="form-select" id="inc_education_level" required>
                                    <option value="Tertiary education" selected>Tertiary Education (Degree/Diploma)</option>
                                    <option value="Vocational/Specialised training">Vocational / Specialised Training</option>
                                    <option value="Secondary education">Secondary Education</option>
                                    <option value="Primary education">Primary Education</option>
                                    <option value="No formal education">No Formal Education</option>
                                    <option value="Other/Dont know/RTA">Other / Don't Know</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="inc_job_type">Employment & Income Source *</label>
                                <select class="form-select" id="inc_job_type" required>
                                    <option value="Formally employed Private" selected>Formally Employed Private</option>
                                    <option value="Formally employed Government">Formally Employed Government</option>
                                    <option value="Self employed">Self Employed</option>
                                    <option value="Farming and Fishing">Farming and Fishing</option>
                                    <option value="Informally employed">Informally Employed</option>
                                    <option value="Remittance Dependent">Remittance Dependent</option>
                                    <option value="Government Dependent">Government Dependent</option>
                                    <option value="Other Income">Other Income</option>
                                    <option value="No Income">No Income</option>
                                </select>
                            </div>
                        </div>

                        <!-- Row 4: Connectivity, Household & Context -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Cellphone Access *</label>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" id="inc_cellphone_access" checked>
                                    <label class="form-check-label small" for="inc_cellphone_access">Has Mobile Phone</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Mobile Money Wallet</label>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" id="inc_mobile_money_access" checked>
                                    <label class="form-check-label small" for="inc_mobile_money_access">Active Wallet User</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="inc_household_size">Household Size</label>
                                <input type="number" min="1" max="25" class="form-control" id="inc_household_size" value="4">
                            </div>
                        </div>

                        <!-- Row 5: Supplemental Fintech Markers (Context Only) -->
                        <div class="p-3 bg-light rounded border mb-4">
                            <span class="small fw-bold text-muted text-uppercase d-block mb-2">
                                <i class="bi bi-sliders me-1"></i> Supplemental Micro-Lending Markers (Contextual Data)
                            </span>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small" for="inc_monthly_income_usd">Estimated Monthly Income (USD)</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text">$</span>
                                        <input type="number" step="10" min="0" class="form-control" id="inc_monthly_income_usd" value="450">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small" for="inc_savings_frequency">Savings Behavior</label>
                                    <select class="form-select form-select-sm" id="inc_savings_frequency">
                                        <option value="monthly" selected>Monthly Deposits</option>
                                        <option value="weekly">Weekly Disciplined</option>
                                        <option value="irregular">Irregular Deposits</option>
                                        <option value="never">No Documented Savings</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex justify-content-between small">
                                        <label class="form-label small mb-0" for="inc_informal_income_ratio">Informal Sector Ratio</label>
                                        <span class="fw-bold text-muted" id="lbl_informal_ratio">40%</span>
                                    </div>
                                    <input type="range" class="form-range" id="inc_informal_income_ratio" min="0" max="1" step="0.05" value="0.40">
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex justify-content-between small">
                                        <label class="form-label small mb-0" for="inc_utility_bill_payment_rate">Utility Payment Rate</label>
                                        <span class="fw-bold text-success" id="lbl_utility_rate">85%</span>
                                    </div>
                                    <input type="range" class="form-range" id="inc_utility_bill_payment_rate" min="0" max="1" step="0.05" value="0.85">
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-gc-emerald flex-grow-1" id="btnSubmitInclusion">
                                <span class="spinner-border spinner-border-sm me-2 d-none" id="incSpinner" role="status"></span>
                                <i class="bi bi-cpu me-1" id="incBtnIcon"></i> Predict Account Ownership (Trained ML)
                            </button>
                            <button type="reset" class="btn btn-light border px-3" title="Reset Form">
                                <i class="bi bi-arrow-clockwise"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Prediction Results Column -->
        <div class="col-lg-5">
            <div class="gc-card h-100" id="cardInclusionResult">
                <div class="gc-card-header d-flex justify-content-between align-items-center">
                    <span class="fw-bold small text-uppercase text-muted"><i class="bi bi-speedometer2 me-1"></i> ML Prediction Result</span>
                    <span class="badge bg-success-subtle text-success border font-monospace" id="resIncModelTag">v1.0.0-gradient-boosting</span>
                </div>

                <!-- Initial Empty State -->
                <div class="gc-card-body text-center py-5" id="incResultPlaceholder">
                    <div class="text-muted mb-3" style="font-size: 3rem;">
                        <i class="bi bi-person-check"></i>
                    </div>
                    <h5 class="fw-bold text-dark">Ready for ML Prediction</h5>
                    <p class="small text-muted mb-3" style="max-width: 320px; margin: 0 auto;">
                        Fill in demographic markers and click <strong>Predict Account Ownership</strong> to evaluate formal banking probability via the trained Gradient Boosting model.
                    </p>
                    <span class="badge bg-light text-secondary border">Direct API: POST /api/v1/inclusion/predict</span>
                </div>

                <!-- Active Result Display (Hidden initially) -->
                <div class="gc-card-body d-none" id="incResultActive">
                    <!-- Score Meter -->
                    <div class="gc-score-meter mb-3">
                        <div class="text-uppercase small fw-bold text-muted mb-1">Bank Account Ownership Propensity</div>
                        <div class="gc-score-display text-success" id="resIncProb">84.9%</div>
                        <div class="progress my-2" style="height: 8px;">
                            <div class="progress-bar bg-success" id="resIncProgressBar" role="progressbar" style="width: 85%;"></div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <span class="fw-bold text-dark" id="resIncClassLabel">Banked (Formal Account Owner)</span>
                            <span class="gc-badge-tier tier-low-risk" id="resIncTierBadge">Low Barrier</span>
                        </div>
                    </div>

                    <!-- Meta indicators -->
                    <div class="row g-2 mb-3 text-center">
                        <div class="col-6">
                            <div class="p-2 border rounded bg-light">
                                <div class="text-muted" style="font-size: 0.70rem;">MODEL ROC-AUC</div>
                                <div class="fw-bold text-dark small" id="resIncConfidence">87.9% Benchmark</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 border rounded bg-light">
                                <div class="text-muted" style="font-size: 0.70rem;">MODEL STATUS</div>
                                <div class="fw-bold text-success small" id="resIncModelStatusBadge">Trained ML Model</div>
                            </div>
                        </div>
                    </div>

                    <!-- Key Explainability Drivers (Permutation Importance / SHAP) -->
                    <h6 class="fw-bold small text-muted text-uppercase mb-2">
                        <i class="bi bi-lightbulb me-1"></i> Key Prediction Drivers (Model Contributions)
                    </h6>
                    <div id="resIncDriversList" class="mb-3">
                        <!-- Populated dynamically via JS -->
                    </div>

                    <!-- Features Consumed vs Supplementary -->
                    <div class="p-2 border rounded bg-light mb-3 small">
                        <div class="fw-bold text-muted" style="font-size: 0.70rem;">FEATURES CONSUMED BY ML PIPELINE:</div>
                        <div class="text-muted" style="font-size: 0.72rem;" id="resIncFeaturesConsumed">
                            country, location_type, cellphone_access, gender_of_respondent, education_level, job_type, age_of_respondent, household_size
                        </div>
                    </div>

                    <!-- Research Notice -->
                    <div class="alert alert-light border small text-muted p-2 mb-0" style="font-size: 0.72rem; line-height: 1.4;">
                        <i class="bi bi-info-circle-fill text-success me-1"></i>
                        <strong>Research Output Notice:</strong> This prediction models formal bank account ownership in East Africa. It is an empirical financial inclusion benchmark, not a credit default risk evaluation or lending approval.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================================= -->
<!-- 3. ESG ASSESSMENT MODULE -->
<!-- ========================================================================= -->
<section class="gc-view-pane" id="view-esg">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-1">Sustainable Business & ESG Rating Assessor</h4>
            <p class="text-muted small mb-0">
                Multi-pillar ESG evaluation engine benchmarking micro and SME enterprises for preferential green debt facilities.
            </p>
        </div>
        <div class="d-flex gap-2">
            <span class="badge bg-light text-muted border d-flex align-items-center">
                <i class="bi bi-tree me-1 text-success"></i> Model: v0.1.0-esg-standard
            </span>
        </div>
    </div>

    <!-- Notice Banner -->
    <div class="alert alert-light border small text-muted d-flex align-items-center mb-4">
        <i class="bi bi-globe-americas text-success fs-5 me-2 flex-shrink-0"></i>
        <div>
            <strong>Sustainable Finance Alignment:</strong> Assessment criteria reference international green lending guidelines (LMA Green Loan Principles, IFC Performance Standards, and EU Taxonomy indicators).
        </div>
    </div>

    <div class="row g-4">
        <!-- ESG Form Column -->
        <div class="col-lg-7">
            <div class="gc-card">
                <div class="gc-card-header d-flex justify-content-between align-items-center">
                    <span class="fw-bold small text-uppercase text-muted"><i class="bi bi-building me-1"></i> Enterprise Metrics Form</span>
                    <!-- Quick Presets -->
                    <div class="dropdown">
                        <button class="btn btn-sm btn-light border dropdown-toggle text-dark" type="button" data-bs-toggle="dropdown">
                            <i class="bi bi-magic me-1"></i> Demo Enterprises
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm small">
                            <li><a class="dropdown-item btn-preset-esg" href="#" data-preset="agro">Sample 1: EcoHarvest Agri-Processing (Rwanda)</a></li>
                            <li><a class="dropdown-item btn-preset-esg" href="#" data-preset="solar">Sample 2: SolarGrid Utilities (Ghana)</a></li>
                            <li><a class="dropdown-item btn-preset-esg" href="#" data-preset="standard">Sample 3: Transition Manufacturing (Uganda)</a></li>
                        </ul>
                    </div>
                </div>
                <div class="gc-card-body">
                    <form id="formESGAssessment" novalidate>
                        <!-- Section 1: Business Profile -->
                        <h6 class="fw-bold text-success border-bottom pb-2 mb-3" style="font-size: 0.85rem;">
                            1. Enterprise Overview
                        </h6>
                        <div class="row g-3 mb-3">
                            <div class="col-md-7">
                                <label class="form-label" for="esg_business_name">Business Registered Name *</label>
                                <input type="text" class="form-control" id="esg_business_name" required placeholder="e.g. EcoHarvest Agri-Processing Ltd" value="EcoHarvest Agri-Processing Ltd">
                            </div>
                            <div class="col-md-5">
                                <label class="form-label" for="esg_industry_sector">Industry Sector *</label>
                                <select class="form-select" id="esg_industry_sector" required>
                                    <option value="Agriculture & Food Processing" selected>Agriculture & Food Processing</option>
                                    <option value="Renewable Energy">Renewable Energy</option>
                                    <option value="Logistics & Supply Chain">Logistics & Supply Chain</option>
                                    <option value="Manufacturing & Recycling">Manufacturing & Recycling</option>
                                    <option value="Construction & Materials">Construction & Materials</option>
                                    <option value="Hospitality & Services">Hospitality & Services</option>
                                </select>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label class="form-label" for="esg_country">Country *</label>
                                <select class="form-select" id="esg_country" required>
                                    <option value="Rwanda" selected>Rwanda</option>
                                    <option value="Kenya">Kenya</option>
                                    <option value="Ghana">Ghana</option>
                                    <option value="Nigeria">Nigeria</option>
                                    <option value="Tanzania">Tanzania</option>
                                    <option value="Uganda">Uganda</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="esg_annual_turnover_usd">Annual Turnover (USD) *</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" step="1000" min="0" class="form-control" id="esg_annual_turnover_usd" required value="140000">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="esg_employee_count">Full-time Employees *</label>
                                <input type="number" min="1" class="form-control" id="esg_employee_count" required value="28">
                            </div>
                        </div>

                        <!-- Section 2: Environmental (E) Indicators -->
                        <h6 class="fw-bold text-success border-bottom pb-2 mb-3" style="font-size: 0.85rem;">
                            2. Environmental Pillars (E)
                        </h6>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label" for="esg_renewable_energy_ratio">Renewable Energy Share (%) *</label>
                                <div class="input-group">
                                    <input type="number" min="0" max="100" class="form-control" id="esg_renewable_energy_ratio" required value="75">
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="esg_waste_diversion_rate">Waste Diversion / Recycling (%) *</label>
                                <div class="input-group">
                                    <input type="number" min="0" max="100" class="form-control" id="esg_waste_diversion_rate" required value="82">
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label" for="esg_carbon_intensity">Carbon Intensity (kg CO2e / $1k Revenue)</label>
                                <input type="number" step="0.05" min="0" class="form-control" id="esg_carbon_intensity" required value="0.28">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Water Conservation</label>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" id="esg_water_conservation_practices" checked>
                                    <label class="form-check-label small" for="esg_water_conservation_practices">Active Rainwater / Recycling</label>
                                </div>
                            </div>
                        </div>

                        <!-- Section 3: Social & Governance (S & G) Indicators -->
                        <h6 class="fw-bold text-success border-bottom pb-2 mb-3" style="font-size: 0.85rem;">
                            3. Social & Governance Pillars (S & G)
                        </h6>
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Living Fair Wage</label>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" id="esg_fair_wage_certified" checked>
                                    <label class="form-check-label small" for="esg_fair_wage_certified">Certified Fair Wages</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="esg_female_leadership_ratio">Female Leadership (%)</label>
                                <div class="input-group">
                                    <input type="number" min="0" max="100" class="form-control" id="esg_female_leadership_ratio" required value="50">
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="esg_community_reinvestment_rate">Community Reinvest (%)</label>
                                <div class="input-group">
                                    <input type="number" step="0.1" min="0" max="100" class="form-control" id="esg_community_reinvestment_rate" required value="3.8">
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label class="form-label">Compliance Audit</label>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" id="esg_compliance_audit_passed" checked>
                                    <label class="form-check-label small" for="esg_compliance_audit_passed">Clean Audit Record</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Anti-Bribery Policy</label>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" id="esg_anti_bribery_policy" checked>
                                    <label class="form-check-label small" for="esg_anti_bribery_policy">Whistleblower Enacted</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="esg_reporting_transparency">Reporting Index (0-100)</label>
                                <input type="number" min="0" max="100" class="form-control" id="esg_reporting_transparency" required value="88">
                            </div>
                        </div>

                        <!-- Action Submit Button -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-gc-primary flex-grow-1" id="btnSubmitESG">
                                <span class="spinner-border spinner-border-sm me-2 d-none" id="esgSpinner" role="status"></span>
                                <i class="bi bi-patch-check me-1" id="esgBtnIcon"></i> Assess Enterprise Sustainability & Green Credit
                            </button>
                            <button type="reset" class="btn btn-light border px-3" title="Reset Form">
                                <i class="bi bi-arrow-clockwise"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- ESG Results Column -->
        <div class="col-lg-5">
            <div class="gc-card h-100" id="cardESGResult">
                <div class="gc-card-header d-flex justify-content-between align-items-center">
                    <span class="fw-bold small text-uppercase text-muted"><i class="bi bi-pie-chart me-1"></i> Green Credit Rating</span>
                    <span class="badge bg-light text-muted border font-monospace" id="resESGModelTag">v0.1.0-esg-standard</span>
                </div>

                <!-- Initial Placeholder -->
                <div class="gc-card-body text-center py-5" id="esgResultPlaceholder">
                    <div class="text-muted mb-3" style="font-size: 3rem;">
                        <i class="bi bi-tree"></i>
                    </div>
                    <h5 class="fw-bold text-dark">Awaiting Enterprise Data</h5>
                    <p class="small text-muted mb-3" style="max-width: 300px; margin: 0 auto;">
                        Enter enterprise operational and sustainability markers to evaluate taxonomy alignment and green lending discount.
                    </p>
                    <span class="badge bg-light text-secondary border">Direct API Integration (POST /api/v1/esg/assess)</span>
                </div>

                <!-- Active Result Display -->
                <div class="gc-card-body d-none" id="esgResultActive">
                    <!-- Composite Score Box -->
                    <div class="gc-score-meter mb-3">
                        <div class="text-uppercase small fw-bold text-muted mb-1">Composite ESG Rating</div>
                        <div class="gc-score-display text-success" id="resESGComposite">85.3</div>
                        <div class="d-flex justify-content-center align-items-center gap-2 mt-2">
                            <span class="gc-badge-tier tier-dark-green" id="resESGGreenTier">Dark Green (AAA)</span>
                            <span class="badge bg-success" id="resESGEligibleBadge">Green-Credit Eligible</span>
                        </div>
                    </div>

                    <!-- Discount Benchmark Box -->
                    <div class="p-3 rounded border mb-3 text-center" style="background-color: var(--gc-soft-mint); border-color: rgba(16, 185, 129, 0.3) !important;">
                        <div class="small fw-semibold text-dark">Recommended Green Interest Discount:</div>
                        <div class="h3 fw-bold text-success mb-1" id="resESGDiscount">-75 bps (0.75% discount)</div>
                        <div class="small text-muted" style="font-size: 0.70rem;">
                            * Illustrative demonstration benchmark only, not an actual financing offer. Final pricing subject to formal lender approval.
                        </div>
                    </div>

                    <!-- Pillar Breakdown Progress Bars -->
                    <h6 class="fw-bold small text-muted text-uppercase mb-2">Pillar Sub-Scores</h6>
                    <div class="p-3 border rounded bg-light mb-3">
                        <!-- Environmental -->
                        <div class="mb-2">
                            <div class="d-flex justify-content-between small fw-semibold">
                                <span><i class="bi bi-droplet-half text-success me-1"></i> Environmental (E)</span>
                                <span id="resESGPillarE">82.5 / 100</span>
                            </div>
                            <div class="progress mt-1" style="height: 6px;">
                                <div class="progress-bar bg-success" id="resESGBarE" style="width: 82.5%;"></div>
                            </div>
                        </div>

                        <!-- Social -->
                        <div class="mb-2">
                            <div class="d-flex justify-content-between small fw-semibold">
                                <span><i class="bi bi-people text-primary me-1"></i> Social (S)</span>
                                <span id="resESGPillarS">83.2 / 100</span>
                            </div>
                            <div class="progress mt-1" style="height: 6px;">
                                <div class="progress-bar bg-primary" id="resESGBarS" style="width: 83.2%;"></div>
                            </div>
                        </div>

                        <!-- Governance -->
                        <div>
                            <div class="d-flex justify-content-between small fw-semibold">
                                <span><i class="bi bi-shield-check text-warning me-1"></i> Governance (G)</span>
                                <span id="resESGPillarG">91.0 / 100</span>
                            </div>
                            <div class="progress mt-1" style="height: 6px;">
                                <div class="progress-bar bg-warning" id="resESGBarG" style="width: 91.0%;"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Sustainability Highlights -->
                    <h6 class="fw-bold small text-muted text-uppercase mb-2">Sustainability Strengths</h6>
                    <ul class="list-unstyled small text-muted mb-3" id="resESGHighlightsList">
                        <!-- Populated dynamically via JS -->
                    </ul>

                    <!-- Improvement Recommendations -->
                    <h6 class="fw-bold small text-muted text-uppercase mb-2">Advisory Action Items</h6>
                    <ul class="list-unstyled small text-muted mb-0" id="resESGImprovementsList">
                        <!-- Populated dynamically via JS -->
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================================= -->
<!-- 4. CREDIT ANALYTICS VIEW -->
<!-- ========================================================================= -->
<section class="gc-view-pane" id="view-analytics">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-1">Fintech Visual Analytics & Risk Distribution</h4>
            <p class="text-muted small mb-0">
                Portfolio health monitoring, ESG multi-pillar radar evaluations, and alternative scoring sensitivity curves.
            </p>
        </div>
        <span class="badge bg-light text-muted border">Live Chart.js Engine</span>
    </div>

    <!-- Analytics Charts Row 1 -->
    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="gc-card h-100">
                <div class="gc-card-header">
                    <div>
                        <h6 class="fw-bold mb-0">Financial Inclusion vs. Propensity Curve</h6>
                        <span class="small text-muted">Empirical relationship across trained test observations</span>
                    </div>
                </div>
                <div class="gc-card-body">
                    <div style="height: 280px; position: relative;">
                        <canvas id="chartAnalyticsCorrelation"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="gc-card h-100">
                <div class="gc-card-header">
                    <div>
                        <h6 class="fw-bold mb-0">Sectoral ESG Multi-Pillar Comparison</h6>
                        <span class="small text-muted">Comparative environmental, social & governance scores</span>
                    </div>
                </div>
                <div class="gc-card-body">
                    <div style="height: 280px; position: relative;">
                        <canvas id="chartAnalyticsESGSectors"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Analytics Charts Row 2 -->
    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="gc-card h-100">
                <div class="gc-card-header">
                    <div>
                        <h6 class="fw-bold mb-0">Regional Inclusivity Distribution (Urban / Rural / Semi-Urban)</h6>
                        <span class="small text-muted">Demographic coverage across geographic tiers</span>
                    </div>
                </div>
                <div class="gc-card-body">
                    <div style="height: 260px; position: relative;">
                        <canvas id="chartAnalyticsDemographics"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="gc-card h-100">
                <div class="gc-card-header">
                    <div>
                        <h6 class="fw-bold mb-0">Green Lending Incentive Schedule (Basis Points)</h6>
                        <span class="small text-muted">Interest rate reduction by green classification tier</span>
                    </div>
                </div>
                <div class="gc-card-body">
                    <div style="height: 260px; position: relative;">
                        <canvas id="chartAnalyticsDiscountSchedule"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================================= -->
<!-- 5. ASSESSMENT HISTORY VIEW -->
<!-- ========================================================================= -->
<section class="gc-view-pane" id="view-history">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-1">Assessment Audit History</h4>
            <p class="text-muted small mb-0">
                Immutable ledger of all financial inclusion predictions and ESG assessments stored in SQLite.
            </p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-sm btn-light border" id="btnExportCSV">
                <i class="bi bi-download me-1"></i> Export CSV
            </button>
        </div>
    </div>

    <div class="gc-card">
        <div class="gc-card-header">
            <!-- Search & Filter Controls -->
            <div class="row g-2 w-100 align-items-center">
                <div class="col-md-5">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control" id="searchHistoryInput" placeholder="Search applicant, business name, or country...">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="btn-group btn-group-sm w-100" role="group" id="historyModuleFilter">
                        <button type="button" class="btn btn-outline-secondary active" data-tab="all">All Audits</button>
                        <button type="button" class="btn btn-outline-secondary" data-tab="inclusion">Inclusion Only</button>
                        <button type="button" class="btn btn-outline-secondary" data-tab="esg">ESG Only</button>
                    </div>
                </div>
                <div class="col-md-3 text-md-end text-muted small">
                    Showing <span class="fw-bold text-dark" id="historyCountDisplay"><?= count($recentActivities) ?></span> records
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="tableFullHistory">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Module</th>
                        <th>Applicant / Enterprise</th>
                        <th>Jurisdiction</th>
                        <th>Primary Metric</th>
                        <th>Classification Tier</th>
                        <th>Audit Timestamp</th>
                        <th class="text-end">Trace</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($allInclusion as $inc): ?>
                        <tr data-category="inclusion" data-search-term="<?= htmlspecialchars(strtolower($inc['applicant_name'] . ' ' . $inc['country'])) ?>">
                            <td class="font-monospace small text-muted">#INC-<?= (int)$inc['id'] ?></td>
                            <td><span class="badge bg-primary-subtle text-primary border">Inclusion</span></td>
                            <td class="fw-bold text-dark"><?= htmlspecialchars($inc['applicant_name']) ?></td>
                            <td><?= htmlspecialchars($inc['country']) ?> (<?= htmlspecialchars($inc['region_type']) ?>)</td>
                            <td>
                                <span class="fw-bold"><?= round((float)$inc['inclusion_probability'] * 100, 1) ?>%</span>
                                <span class="text-muted small">(Propensity)</span>
                            </td>
                            <td>
                                <span class="gc-badge-tier tier-low-risk"><?= htmlspecialchars($inc['predicted_credit_tier']) ?></span>
                            </td>
                            <td class="small text-muted"><?= htmlspecialchars($inc['created_at']) ?></td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-light border btn-view-audit"
                                        data-type="inclusion"
                                        data-id="<?= (int)$inc['id'] ?>"
                                        data-name="<?= htmlspecialchars($inc['applicant_name']) ?>">
                                    <i class="bi bi-file-earmark-text"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php foreach ($allESG as $esg): ?>
                        <tr data-category="esg" data-search-term="<?= htmlspecialchars(strtolower($esg['business_name'] . ' ' . $esg['country'] . ' ' . $esg['industry_sector'])) ?>">
                            <td class="font-monospace small text-muted">#ESG-<?= (int)$esg['id'] ?></td>
                            <td><span class="badge bg-success-subtle text-success border">ESG Business</span></td>
                            <td class="fw-bold text-dark"><?= htmlspecialchars($esg['business_name']) ?></td>
                            <td><?= htmlspecialchars($esg['country']) ?> &bull; <?= htmlspecialchars($esg['industry_sector']) ?></td>
                            <td>
                                <span class="fw-bold text-success"><?= round((float)$esg['composite_esg_score'], 1) ?>/100</span>
                                <span class="text-muted small">(-<?= (int)$esg['recommended_interest_discount_bps'] ?> bps)</span>
                            </td>
                            <td>
                                <span class="gc-badge-tier tier-dark-green"><?= htmlspecialchars($esg['green_tier']) ?></span>
                            </td>
                            <td class="small text-muted"><?= htmlspecialchars($esg['created_at']) ?></td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-light border btn-view-audit"
                                        data-type="esg"
                                        data-id="<?= (int)$esg['id'] ?>"
                                        data-name="<?= htmlspecialchars($esg['business_name']) ?>">
                                    <i class="bi bi-file-earmark-text"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- ========================================================================= -->
<!-- 6. DATASET & MODEL INFORMATION VIEW -->
<!-- ========================================================================= -->
<section class="gc-view-pane" id="view-datasets">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-1">Dataset Foundations & Model Governance</h4>
            <p class="text-muted small mb-0">
                Complete documentation of empirical training datasets, model architecture, and ethical AI standards.
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="docs/model_card.md" target="_blank" class="btn btn-sm btn-gc-outline">
                <i class="bi bi-file-earmark-text me-1"></i> Model Card
            </a>
            <a href="docs/model_evaluation.md" target="_blank" class="btn btn-sm btn-gc-outline">
                <i class="bi bi-graph-up me-1"></i> Model Evaluation
            </a>
        </div>
    </div>

    <!-- Active ML Status Card -->
    <div class="alert alert-success border p-4 mb-4">
        <div class="d-flex align-items-start gap-3">
            <div class="text-success fs-2">
                <i class="bi bi-patch-check-fill"></i>
            </div>
            <div>
                <h5 class="fw-bold text-dark mb-1">Production Machine Learning Model Active: Gradient Boosting (v1.0.0)</h5>
                <p class="text-muted small mb-2">
                    Trained on <strong>23,524 authentic survey records</strong> from Kenya, Rwanda, Tanzania, and Uganda. The model delivers <strong>0.8786 holdout ROC-AUC</strong>, <strong>0.5981 PR-AUC</strong>, and <strong>89.01% accuracy</strong> with calibrated probabilities (Brier score: 0.0818).
                </p>
                <div class="row g-2 small">
                    <div class="col-md-3">
                        <div class="p-2 border rounded bg-white">
                            <strong>Algorithm:</strong>
                            <div class="text-muted">GradientBoostingClassifier</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-2 border rounded bg-white">
                            <strong>Dataset:</strong>
                            <div class="text-muted">Zindi / FinMark Trust (N=23,524)</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-2 border rounded bg-white">
                            <strong>Target:</strong>
                            <div class="text-muted">bank_account (1=Yes, 0=No)</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-2 border rounded bg-white">
                            <strong>Explainability:</strong>
                            <div class="text-muted">SHAP + Permutation Importance</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Reference Datasets Row -->
    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="gc-card h-100 p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="gc-brand-mark me-3" style="width: 40px; height: 40px; background: linear-gradient(135deg, #10B981, #103D2B);">
                        <i class="bi bi-file-earmark-spreadsheet"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0">Financial Inclusion in Africa (Training Dataset)</h5>
                        <span class="small text-muted">Zindi / FinMark Trust (23,524 Observations)</span>
                    </div>
                </div>
                <p class="small text-muted">
                    Individual microdata surveying adults across East Africa on cellphone ownership, education level, job category, domicile, and formal bank account ownership.
                </p>
                <ul class="list-unstyled small text-muted mb-0">
                    <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i><strong>Sample Size:</strong> 23,524 train rows (18,819 train / 4,705 test).</li>
                    <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i><strong>Target Base Rate:</strong> 14.08% banked (3,312 Yes, 20,212 No).</li>
                    <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i><strong>Top Predictors:</strong> Education Level, Cellphone Access, Job Type, Country.</li>
                </ul>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="gc-card h-100 p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="gc-brand-mark me-3" style="width: 40px; height: 40px; background: linear-gradient(135deg, #1E293B, #3B82F6);">
                        <i class="bi bi-bank"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0">IMF Financial Access Survey (FAS)</h5>
                        <span class="small text-muted"><a href="https://data.imf.org/Datasets/FAS" target="_blank" class="text-decoration-none">data.imf.org/FAS</a></span>
                    </div>
                </div>
                <p class="small text-muted">
                    Authoritative macro benchmark data tracking country-level mobile money registered accounts per 1,000 adults, commercial branch penetration, and SME credit allocation.
                </p>
                <ul class="list-unstyled small text-muted mb-0">
                    <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i><strong>Coverage:</strong> 189 jurisdictions globally from 2004 to present.</li>
                    <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i><strong>Use in Platform:</strong> Country-level prior calibration and macro context.</li>
                    <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i><strong>Methodological Integrity:</strong> Not merged into individual rows without defensible aggregation.</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Model Comparison Table Card -->
    <div class="gc-card p-4">
        <h5 class="fw-bold mb-3"><i class="bi bi-bar-chart-line me-2 text-success"></i> Model Benchmark Comparison (Holdout Test Set, N=4,705)</h5>
        <div class="table-responsive">
            <table class="table table-sm table-bordered small align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Algorithm</th>
                        <th class="text-center">ROC-AUC</th>
                        <th class="text-center">PR-AUC</th>
                        <th class="text-center">Accuracy</th>
                        <th class="text-center">Balanced Acc</th>
                        <th class="text-center">Precision</th>
                        <th class="text-center">Recall</th>
                        <th class="text-center">F1-Score</th>
                        <th class="text-center">Brier Score</th>
                        <th>Selection Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="table-success">
                        <td class="fw-bold">Gradient Boosting (Selected)</td>
                        <td class="text-center fw-bold text-success">0.8786</td>
                        <td class="text-center fw-bold">0.5981</td>
                        <td class="text-center">89.01%</td>
                        <td class="text-center">67.65%</td>
                        <td class="text-center">70.31%</td>
                        <td class="text-center">37.92%</td>
                        <td class="text-center">0.4926</td>
                        <td class="text-center fw-bold text-success">0.0818</td>
                        <td><span class="badge bg-success">Production Model</span></td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Random Forest Classifier</td>
                        <td class="text-center">0.8736</td>
                        <td class="text-center">0.5996</td>
                        <td class="text-center">79.53%</td>
                        <td class="text-center">79.12%</td>
                        <td class="text-center">38.78%</td>
                        <td class="text-center">78.55%</td>
                        <td class="text-center">0.5192</td>
                        <td class="text-center">0.1445</td>
                        <td><span class="badge bg-light text-muted border">Evaluated</span></td>
                    </tr>
                    <tr>
                        <td class="fw-bold">Logistic Regression (Balanced)</td>
                        <td class="text-center">0.8646</td>
                        <td class="text-center">0.5733</td>
                        <td class="text-center">79.11%</td>
                        <td class="text-center">77.86%</td>
                        <td class="text-center">37.92%</td>
                        <td class="text-center">76.13%</td>
                        <td class="text-center">0.5063</td>
                        <td class="text-center">0.1530</td>
                        <td><span class="badge bg-light text-muted border">Evaluated Baseline</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <p class="small text-muted mb-0">
            * Selected model justification: Gradient Boosting achieved the highest discrimination (ROC-AUC = 0.8786) and vastly superior probability calibration (Brier score = 0.0818, vs 0.1445 for Random Forest), preventing inflated probability over-estimations for unbanked respondents.
        </p>
    </div>
</section>

<!-- ========================================================================= -->
<!-- 7. SETTINGS & SYSTEM STATUS VIEW -->
<!-- ========================================================================= -->
<section class="gc-view-pane" id="view-settings">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-1">Platform Settings & System Diagnostics</h4>
            <p class="text-muted small mb-0">
                Environment health, database administration, active ML model registry, and microservice status.
            </p>
        </div>
        <button class="btn btn-sm btn-outline-danger" id="btnResetDemoTrigger">
            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Demonstration Data
        </button>
    </div>

    <div class="row g-4">
        <!-- System Components Card -->
        <div class="col-lg-6">
            <div class="gc-card h-100">
                <div class="gc-card-header">
                    <h6 class="fw-bold mb-0"><i class="bi bi-cpu me-2 text-primary"></i> Microservice Diagnostics</h6>
                    <button class="btn btn-sm btn-light border" id="btnRefreshHealth">
                        <i class="bi bi-arrow-repeat me-1"></i> Ping Service
                    </button>
                </div>
                <div class="gc-card-body">
                    <div class="list-group list-group-flush small">
                        <div class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">FastAPI Service URL:</span>
                            <span class="font-monospace fw-semibold"><?= htmlspecialchars(FASTAPI_BASE_URL) ?></span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">FastAPI Runtime Status:</span>
                            <span class="badge <?= ($apiHealth['status'] === 'online') ? 'bg-success' : 'bg-danger' ?>">
                                <?= strtoupper(htmlspecialchars($apiHealth['status'])) ?>
                            </span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Active ML Model:</span>
                            <span class="badge bg-success font-monospace">GradientBoosting (v1.0.0)</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Python Version:</span>
                            <span class="fw-semibold"><?= htmlspecialchars($apiHealth['details']['python_version'] ?? 'Python 3.14.8') ?></span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Inference Latency:</span>
                            <span class="fw-semibold text-success">&lt; 15 ms</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Database Health Card -->
        <div class="col-lg-6">
            <div class="gc-card h-100">
                <div class="gc-card-header">
                    <h6 class="fw-bold mb-0"><i class="bi bi-database-check me-2 text-success"></i> SQLite Database Engine</h6>
                    <span class="badge bg-light text-muted border">Local Storage</span>
                </div>
                <div class="gc-card-body">
                    <div class="list-group list-group-flush small">
                        <div class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Database Engine:</span>
                            <span class="fw-semibold">SQLite 3 (via PHP PDO)</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Database Location:</span>
                            <span class="font-monospace text-truncate ms-2" style="max-width: 260px;" title="<?= htmlspecialchars($dbHealth['database_file'] ?? '') ?>">
                                <?= htmlspecialchars(basename($dbHealth['database_file'] ?? 'greencredit.sqlite')) ?>
                            </span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Active Tables:</span>
                            <span class="fw-semibold"><?= count($dbHealth['tables'] ?? []) ?> Relational Tables</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Journal Mode:</span>
                            <span class="badge bg-secondary">WAL (Write-Ahead Log)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Brand Identity Tokens Card -->
        <div class="col-12">
            <div class="gc-card p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-palette me-2 text-success"></i> Brand Color Palette Tokens</h6>
                <div class="row g-3 text-center small">
                    <div class="col-4 col-md-2">
                        <div class="p-3 rounded text-white fw-bold mb-1" style="background-color: #103D2B;">#103D2B</div>
                        <div class="text-muted">Deep Forest</div>
                    </div>
                    <div class="col-4 col-md-2">
                        <div class="p-3 rounded text-white fw-bold mb-1" style="background-color: #10B981;">#10B981</div>
                        <div class="text-muted">Emerald</div>
                    </div>
                    <div class="col-4 col-md-2">
                        <div class="p-3 rounded text-dark fw-bold mb-1 border" style="background-color: #D1FAE5;">#D1FAE5</div>
                        <div class="text-muted">Soft Mint</div>
                    </div>
                    <div class="col-4 col-md-2">
                        <div class="p-3 rounded text-dark fw-bold mb-1 border" style="background-color: #F8FAFC;">#F8FAFC</div>
                        <div class="text-muted">Background</div>
                    </div>
                    <div class="col-4 col-md-2">
                        <div class="p-3 rounded text-white fw-bold mb-1" style="background-color: #1E293B;">#1E293B</div>
                        <div class="text-muted">Slate</div>
                    </div>
                    <div class="col-4 col-md-2">
                        <div class="p-3 rounded text-white fw-bold mb-1" style="background-color: #F59E0B;">#F59E0B</div>
                        <div class="text-muted">Amber</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/templates/footer.php'; ?>
