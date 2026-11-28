<?php
/**
 * GreenCredit AI - Header Component
 * 10Alytics Global Hackathon 2026 - Finance Track
 */
require_once __DIR__ . '/../config/app.php';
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
    
    <!-- GreenCredit Custom Design System -->
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg gc-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <div class="gc-brand-mark">
                <i class="bi bi-shield-check"></i>
            </div>
            <div class="gc-brand-text">
                <span>GreenCredit <span style="color: var(--gc-emerald);">AI</span></span>
                <span class="gc-brand-tagline">Intelligent Finance. Sustainable Future.</span>
            </div>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php"><i class="bi bi-grid-1x2 me-1"></i> Foundation Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#modules"><i class="bi bi-diagram-3 me-1"></i> Core Modules</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#architecture"><i class="bi bi-layers me-1"></i> Architecture</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#environment"><i class="bi bi-cpu me-1"></i> System Status</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="docs/datasets.md" target="_blank"><i class="bi bi-journal-text me-1"></i> Datasets Doc</a>
                </li>
                <li class="nav-item ms-lg-2">
                    <a class="btn btn-sm btn-gc-emerald" href="<?= htmlspecialchars(FASTAPI_BASE_URL) ?>/docs" target="_blank">
                        <i class="bi bi-lightning-charge me-1"></i> FastAPI Docs
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
