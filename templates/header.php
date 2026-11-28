<?php
/**
 * GreenCredit AI - Main Layout Header & Left Sidebar
 * 10Alytics Global Hackathon 2026 - Finance Track
 */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/repository.php';

$apiHealth = check_python_api_health();
$dbHealth = Database::checkHealth();
$kpis = AssessmentRepository::getDashboardKPIs();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(APP_NAME) ?> &mdash; <?= htmlspecialchars(APP_TAGLINE) ?></title>
    
    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5.3 CSS & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Chart.js 4 for High-Performance Visual Analytics -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

    <!-- GreenCredit Custom Design System -->
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>

<div class="gc-app-wrapper">
    <!-- Mobile Sidebar Backdrop Overlay -->
    <div class="gc-sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- Left Sidebar Navigation -->
    <aside class="gc-sidebar" id="appSidebar">
        <!-- Brand Header -->
        <div class="gc-sidebar-header">
            <div class="gc-brand-mark">
                <i class="bi bi-shield-check"></i>
            </div>
            <div class="gc-brand-text">
                <span class="gc-brand-title">GreenCredit <span style="color: var(--gc-emerald);">AI</span></span>
                <span class="gc-brand-tagline">Intelligent Finance</span>
            </div>
        </div>

        <!-- Navigation Menu -->
        <div class="gc-sidebar-nav">
            <div class="gc-nav-section-title">Core Platform</div>
            <a class="gc-nav-item active" data-view="overview">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Overview</span>
            </a>
            <a class="gc-nav-item" data-view="inclusion">
                <i class="bi bi-person-bounding-box"></i>
                <span>Financial Inclusion</span>
            </a>
            <a class="gc-nav-item" data-view="esg">
                <i class="bi bi-tree-fill"></i>
                <span>ESG Assessment</span>
            </a>

            <div class="gc-nav-section-title mt-3">Intelligence & Audits</div>
            <a class="gc-nav-item" data-view="analytics">
                <i class="bi bi-graph-up-arrow"></i>
                <span>Credit Analytics</span>
            </a>
            <a class="gc-nav-item" data-view="history">
                <i class="bi bi-clock-history"></i>
                <span>Assessment History</span>
            </a>
            <a class="gc-nav-item" data-view="datasets">
                <i class="bi bi-journal-bookmark-fill"></i>
                <span>Dataset & Models</span>
            </a>

            <div class="gc-nav-section-title mt-3">System</div>
            <a class="gc-nav-item" data-view="settings">
                <i class="bi bi-sliders"></i>
                <span>Settings</span>
            </a>
        </div>

        <!-- Sidebar Footer -->
        <div class="gc-sidebar-footer">
            <!-- Microservice Health Indicator -->
            <div class="gc-api-status-pill" id="sidebarApiStatus" title="FastAPI Microservice Status">
                <div class="d-flex align-items-center">
                    <span class="gc-pulse-dot <?= ($apiHealth['status'] === 'online') ? 'online' : 'offline' ?> me-2" id="apiPulseDot"></span>
                    <span class="fw-semibold text-dark" id="apiStatusLabel">FastAPI: <?= ($apiHealth['status'] === 'online') ? 'Online' : 'Offline' ?></span>
                </div>
                <span class="badge bg-light text-muted border font-monospace" style="font-size: 0.65rem;">:8000</span>
            </div>

            <!-- Officer Profile Badge -->
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; font-weight: 700; font-size: 0.8rem; background-color: var(--gc-deep-forest) !important;">
                    SV
                </div>
                <div class="overflow-hidden">
                    <div class="small fw-bold text-dark text-truncate">Officer Sarah Vance</div>
                    <div class="text-muted text-truncate" style="font-size: 0.70rem;">10Alytics Green Hub</div>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content Body -->
    <main class="gc-main-content">
        <!-- Top Navigation Bar -->
        <header class="gc-topbar">
            <div class="gc-topbar-left">
                <button class="gc-sidebar-toggle" id="btnToggleSidebar" aria-label="Toggle Sidebar">
                    <i class="bi bi-list"></i>
                </button>
                <h1 class="gc-view-title" id="currentViewTitle">Overview Dashboard</h1>
            </div>

            <div class="gc-topbar-right">
                <span class="badge px-3 py-2 rounded-pill d-none d-md-inline-block" style="background-color: var(--gc-soft-mint); color: var(--gc-deep-forest); font-weight: 600; font-size: 0.75rem;">
                    <i class="bi bi-award-fill me-1 text-warning"></i> <?= htmlspecialchars(APP_HACKATHON) ?>
                </span>

                <button class="btn btn-sm btn-gc-outline d-none d-sm-inline-flex align-items-center" id="btnTopNewInclusion">
                    <i class="bi bi-plus-circle me-1"></i> Inclusion
                </button>

                <button class="btn btn-sm btn-gc-emerald d-inline-flex align-items-center" id="btnTopNewESG">
                    <i class="bi bi-tree me-1"></i> ESG Assess
                </button>
            </div>
        </header>

        <!-- Main Workspace Pane Container -->
        <div class="gc-content-body">
