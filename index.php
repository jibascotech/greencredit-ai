<?php
/**
 * GreenCredit AI - Foundation Application Entry Point
 * 10Alytics Global Hackathon 2026 - Finance Track
 * 
 * Product: GreenCredit AI
 * Tagline: Intelligent Finance. Sustainable Future.
 */

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';

// Inspect local environment and database status
$dbHealth = Database::checkHealth();
$apiHealth = check_python_api_health();

// Render view
require_once __DIR__ . '/templates/header.php';
?>

<!-- Hero Section -->
<section class="gc-hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="gc-hero-badge">
                    <i class="bi bi-award-fill me-1 text-warning"></i>
                    <?= htmlspecialchars(APP_HACKATHON) ?> &bull; <?= htmlspecialchars(APP_TRACK) ?>
                </div>
                <h1 class="gc-hero-title mb-3">
                    Intelligent Finance.<br>
                    <span class="gc-hero-highlight">Sustainable Future.</span>
                </h1>
                <p class="gc-hero-lead mb-4">
                    GreenCredit AI is a next-generation fintech architecture uniting <strong>predictive financial inclusion</strong> for unbanked individuals with <strong>rigorous ESG sustainability ratings</strong> for green enterprises.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="#environment" class="btn btn-gc-primary">
                        <i class="bi bi-cpu me-2"></i> Inspect Foundation Status
                    </a>
                    <a href="#modules" class="btn btn-gc-outline">
                        <i class="bi bi-grid-3x3-gap me-2"></i> Explore Core Modules
                    </a>
                    <a href="docs/datasets.md" target="_blank" class="btn btn-light border text-muted">
                        <i class="bi bi-file-earmark-text me-1"></i> Data Dictionary
                    </a>
                </div>
            </div>
            <div class="col-lg-5">
                <!-- System Health Snapshot Card -->
                <div class="gc-card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="mb-0 text-uppercase fw-bold text-muted small">System Health Check</h6>
                        <span class="badge bg-light text-dark border">Phase 1: Foundation</span>
                    </div>

                    <!-- PHP Runtime & SQLite -->
                    <div class="p-3 rounded mb-3" style="background-color: var(--gc-bg); border: 1px solid var(--gc-border);">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-semibold small"><i class="bi bi-filetype-php text-primary me-2"></i> PHP & SQLite Engine</span>
                            <span class="gc-status-pill online">
                                <span class="gc-pulse-dot"></span> <?= htmlspecialchars($dbHealth['status'] ?? 'unknown') ?>
                            </span>
                        </div>
                        <div class="small text-muted">
                            <div><strong>PHP Version:</strong> <?= phpversion() ?></div>
                            <div><strong>Database:</strong> SQLite 3 via PDO</div>
                            <div><strong>Active Tables:</strong> <?= count($dbHealth['tables'] ?? []) ?> tables configured</div>
                        </div>
                    </div>

                    <!-- Python FastAPI Service -->
                    <div class="p-3 rounded mb-3" style="background-color: var(--gc-bg); border: 1px solid var(--gc-border);">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-semibold small"><i class="bi bi-lightning-charge text-warning me-2"></i> FastAPI ML Microservice</span>
                            <?php if (($apiHealth['status'] ?? '') === 'online'): ?>
                                <span class="gc-status-pill online">
                                    <span class="gc-pulse-dot"></span> Online (Port 8000)
                                </span>
                            <?php else: ?>
                                <span class="gc-status-pill warning">
                                    <i class="bi bi-pause-circle me-1"></i> Ready to Launch
                                </span>
                            <?php endif; ?>
                        </div>
                        <div class="small text-muted">
                            <div><strong>Target Host:</strong> <?= htmlspecialchars(FASTAPI_BASE_URL) ?></div>
                            <div><strong>Status Note:</strong> <?= htmlspecialchars(is_array($apiHealth['details']) ? ($apiHealth['details']['status'] ?? 'Operational') : $apiHealth['details']) ?></div>
                        </div>
                    </div>

                    <!-- Live Microservice Interactive Test -->
                    <div class="text-center pt-1">
                        <button id="btn-test-api" class="btn btn-sm btn-gc-outline w-100 mb-2">
                            <i class="bi bi-arrow-repeat me-1"></i> Test FastAPI Microservice Connection
                        </button>
                        <div id="api-test-output" class="text-start d-none mt-2"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Core Modules Section -->
<section id="modules" class="py-5">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-5">
            <span class="badge px-3 py-2 rounded-pill mb-2" style="background-color: var(--gc-soft-mint); color: var(--gc-deep-forest); font-weight: 600;">
                Solution Architecture
            </span>
            <h2 class="h1 fw-bold">Four Strategic Pillars of GreenCredit AI</h2>
            <p class="text-muted">Designed for financial institutions, micro-lenders, and impact investors seeking to expand capital access while accelerating the transition to a net-zero economy.</p>
        </div>

        <div class="row g-4">
            <!-- Module 1 -->
            <div class="col-md-6 col-lg-3">
                <div class="gc-card h-100 p-4">
                    <div class="gc-feature-icon icon-forest">
                        <i class="bi bi-people"></i>
                    </div>
                    <h5 class="fw-bold mb-2">1. ML Financial Inclusion</h5>
                    <p class="small text-muted mb-3">
                        Machine learning scoring models trained to predict creditworthiness for unbanked individuals using mobile money trails, bill settlements, and demographic proxies.
                    </p>
                    <ul class="list-unstyled small text-muted mb-0">
                        <li><i class="bi bi-check2 text-success me-1"></i> Alternative credit scoring</li>
                        <li><i class="bi bi-check2 text-success me-1"></i> Mobile wallet history</li>
                        <li><i class="bi bi-check2 text-success me-1"></i> Demographic fairness</li>
                    </ul>
                </div>
            </div>

            <!-- Module 2 -->
            <div class="col-md-6 col-lg-3">
                <div class="gc-card h-100 p-4">
                    <div class="gc-feature-icon icon-emerald">
                        <i class="bi bi-tree"></i>
                    </div>
                    <h5 class="fw-bold mb-2">2. Sustainable Business (ESG)</h5>
                    <p class="small text-muted mb-3">
                        Taxonomy-aligned sustainability assessment evaluating environmental impact, circular economy adoption, social equity, and corporate governance for MSMEs.
                    </p>
                    <ul class="list-unstyled small text-muted mb-0">
                        <li><i class="bi bi-check2 text-success me-1"></i> Carbon & energy audit</li>
                        <li><i class="bi bi-check2 text-success me-1"></i> Green Tier ratings (AAA - A)</li>
                        <li><i class="bi bi-check2 text-success me-1"></i> Interest rate discounts (bps)</li>
                    </ul>
                </div>
            </div>

            <!-- Module 3 -->
            <div class="col-md-6 col-lg-3">
                <div class="gc-card h-100 p-4">
                    <div class="gc-feature-icon icon-amber">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <h5 class="fw-bold mb-2">3. Fintech Analytics Suite</h5>
                    <p class="small text-muted mb-3">
                        Executive loan officer dashboard with portfolio health indicators, risk distribution curves, and interactive scenario simulation powered by Chart.js.
                    </p>
                    <ul class="list-unstyled small text-muted mb-0">
                        <li><i class="bi bi-check2 text-success me-1"></i> Real-time portfolio monitoring</li>
                        <li><i class="bi bi-check2 text-success me-1"></i> Underwriting decision flow</li>
                        <li><i class="bi bi-check2 text-success me-1"></i> Responsive Chart.js visuals</li>
                    </ul>
                </div>
            </div>

            <!-- Module 4 -->
            <div class="col-md-6 col-lg-3">
                <div class="gc-card h-100 p-4">
                    <div class="gc-feature-icon icon-forest">
                        <i class="bi bi-lightbulb"></i>
                    </div>
                    <h5 class="fw-bold mb-2">4. Explainable AI (XAI)</h5>
                    <p class="small text-muted mb-3">
                        Transparent feature attribution explaining exactly why a borrower or green project qualified, removing black-box skepticism and ensuring regulatory compliance.
                    </p>
                    <ul class="list-unstyled small text-muted mb-0">
                        <li><i class="bi bi-check2 text-success me-1"></i> Feature contribution weights</li>
                        <li><i class="bi bi-check2 text-success me-1"></i> Immutable AI audit trails</li>
                        <li><i class="bi bi-check2 text-success me-1"></i> Bias & disparity safeguards</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- System Status & Environment Section -->
<section id="environment" class="py-5" style="background-color: #FFFFFF; border-top: 1px solid var(--gc-border); border-bottom: 1px solid var(--gc-border);">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="gc-card h-100">
                    <div class="gc-card-header-clean d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-database-check me-2 text-success"></i> SQLite Database Schema Registry</h5>
                        <span class="badge bg-success-subtle text-success border">Verified</span>
                    </div>
                    <div class="p-4">
                        <p class="small text-muted mb-3">
                            The relational storage layer is managed by SQLite (<code>database/greencredit.sqlite</code>), providing fast zero-configuration prototyping for the hackathon MVP.
                        </p>
                        
                        <div class="table-responsive">
                            <table class="table table-sm table-hover align-middle">
                                <thead class="table-light small">
                                    <tr>
                                        <th>Table Name</th>
                                        <th>Purpose</th>
                                        <th class="text-end">Record Count</th>
                                    </tr>
                                </thead>
                                <tbody class="small">
                                    <?php 
                                    $tableDescriptions = [
                                        'users' => 'Credit officers, analysts, and administrators',
                                        'financial_inclusion_assessments' => 'Demographics, financial access, and ML predictions',
                                        'sustainable_business_assessments' => 'ESG criteria, green tiers, and rate discount basis',
                                        'ai_audit_logs' => 'Traceable XAI input/output logs and latency metrics',
                                        'system_settings' => 'Hackathon metadata and environment parameters'
                                    ];
                                    foreach (($dbHealth['tables'] ?? []) as $tbl): 
                                    ?>
                                        <tr>
                                            <td><code><?= htmlspecialchars($tbl) ?></code></td>
                                            <td class="text-muted"><?= htmlspecialchars($tableDescriptions[$tbl] ?? 'System table') ?></td>
                                            <td class="text-end fw-semibold"><?= (int)($dbHealth['row_counts'][$tbl] ?? 0) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="gc-card h-100">
                    <div class="gc-card-header-clean d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-link-45deg me-2 text-primary"></i> Data Foundations & Reference Sources</h5>
                        <span class="badge bg-primary-subtle text-primary border">Benchmark Doc</span>
                    </div>
                    <div class="p-4">
                        <p class="small text-muted mb-3">
                            Machine learning and ESG scoring models are systematically aligned with verified international public finance datasets documented in <a href="docs/datasets.md" target="_blank" class="fw-semibold text-decoration-none">docs/datasets.md</a>:
                        </p>

                        <div class="list-group list-group-flush mb-3">
                            <div class="list-group-item px-0 py-2 border-bottom">
                                <div class="d-flex w-100 justify-content-between align-items-center">
                                    <h6 class="mb-1 small fw-bold"><i class="bi bi-bank text-success me-2"></i> IMF Financial Access Survey (FAS)</h6>
                                    <a href="https://www.imf.org/en/Data" target="_blank" class="badge bg-light text-muted border text-decoration-none">imf.org/Data</a>
                                </div>
                                <p class="mb-1 small text-muted">Comprehensive supply-side data on financial inclusion spanning 189 jurisdictions, tracking mobile money accounts and geographic access.</p>
                            </div>
                            <div class="list-group-item px-0 py-2 border-bottom">
                                <div class="d-flex w-100 justify-content-between align-items-center">
                                    <h6 class="mb-1 small fw-bold"><i class="bi bi-globe-americas text-success me-2"></i> IMF Climate Change Indicators (CID)</h6>
                                    <a href="https://climatedata.imf.org/" target="_blank" class="badge bg-light text-muted border text-decoration-none">climatedata.imf.org</a>
                                </div>
                                <p class="mb-1 small text-muted">Country-level GHG emissions, renewable transition indices, and physical/transition climate risk exposures.</p>
                            </div>
                            <div class="list-group-item px-0 py-2">
                                <div class="d-flex w-100 justify-content-between align-items-center">
                                    <h6 class="mb-1 small fw-bold"><i class="bi bi-diagram-2 text-warning me-2"></i> Kaggle Financial Inclusion in Africa</h6>
                                    <a href="https://www.kaggle.com/datasets" target="_blank" class="badge bg-light text-muted border text-decoration-none">kaggle.com</a>
                                </div>
                                <p class="mb-1 small text-muted">33,000+ individual surveys across East & West Africa capturing bank/mobile money account status, demographics, and income.</p>
                            </div>
                        </div>

                        <div class="d-grid">
                            <a href="docs/datasets.md" target="_blank" class="btn btn-sm btn-light border text-dark fw-semibold">
                                <i class="bi bi-book me-1"></i> Read Complete Data Specification (docs/datasets.md)
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quick Start Guide -->
<section id="architecture" class="py-5">
    <div class="container">
        <div class="gc-card p-4 p-lg-5">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <span class="badge px-3 py-1 rounded-pill mb-2" style="background-color: var(--gc-soft-mint); color: var(--gc-deep-forest); font-weight: 600;">
                        Developer Quick Start
                    </span>
                    <h3 class="fw-bold mb-3">Running GreenCredit AI Locally</h3>
                    <p class="text-muted small mb-4">
                        The architecture is intentionally structured into two complementary layers: the <strong>PHP Web Frontend</strong> (which can run in XAMPP Apache or PHP's built-in server) and the <strong>FastAPI Python Microservice</strong> (responsible for ML inference, alternative scoring, and ESG calculations).
                    </p>
                    
                    <div class="d-flex align-items-start mb-3">
                        <div class="badge rounded-circle bg-success me-3 mt-1" style="width: 24px; height: 24px; display: inline-flex; align-items: center; justify-content: center;">1</div>
                        <div>
                            <div class="fw-bold small text-dark">PHP Web Application (XAMPP / Apache)</div>
                            <div class="text-muted small">Place in <code>c:\xampp\htdocs\green</code> and access via <code>http://localhost/green/</code> or run <code>php -S localhost:8080</code>.</div>
                        </div>
                    </div>

                    <div class="d-flex align-items-start mb-3">
                        <div class="badge rounded-circle bg-primary me-3 mt-1" style="width: 24px; height: 24px; display: inline-flex; align-items: center; justify-content: center;">2</div>
                        <div>
                            <div class="fw-bold small text-dark">Python FastAPI Microservice</div>
                            <div class="text-muted small">Run <code>python api/run.py</code>. Serves interactive OpenAPI documentation at <code>http://127.0.0.1:8000/docs</code>.</div>
                        </div>
                    </div>

                    <div class="d-flex align-items-start">
                        <div class="badge rounded-circle bg-secondary me-3 mt-1" style="width: 24px; height: 24px; display: inline-flex; align-items: center; justify-content: center;">3</div>
                        <div>
                            <div class="fw-bold small text-dark">SQLite Database Initialization</div>
                            <div class="text-muted small">Database tables and initial settings automatically provision upon first connection, or via <code>php database/init_db.php</code>.</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="p-3 bg-dark rounded-3 text-light shadow-sm">
                        <div class="d-flex justify-content-between align-items-center pb-2 border-bottom border-secondary mb-3">
                            <span class="small font-monospace text-secondary"><i class="bi bi-terminal me-1"></i> Commands</span>
                            <span class="badge bg-secondary font-monospace">PowerShell / Bash</span>
                        </div>
                        <p class="small text-secondary mb-1"># 1. Initialize SQLite Database:</p>
                        <pre class="bg-black text-light p-2 rounded small mb-3"><code>php database/init_db.php</code></pre>
                        
                        <p class="small text-secondary mb-1"># 2. Launch FastAPI Microservice:</p>
                        <pre class="bg-black text-light p-2 rounded small mb-3"><code>python api/run.py</code></pre>
                        
                        <p class="small text-secondary mb-1"># 3. Run FastAPI Integration Unit Tests:</p>
                        <pre class="bg-black text-light p-2 rounded small mb-0"><code>python -m pytest api/tests/</code></pre>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/templates/footer.php'; ?>
