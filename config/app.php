<?php
/**
 * GreenCredit AI - Core Application Configuration
 * 10Alytics Global Hackathon 2026 - Finance Track
 * 
 * Product: GreenCredit AI
 * Tagline: Intelligent Finance. Sustainable Future.
 */

// Define application root constants
if (!defined('APP_ROOT')) {
    define('APP_ROOT', dirname(__DIR__));
}

// Brand Identity & Color Palette Tokens
define('APP_NAME', 'GreenCredit AI');
define('APP_TAGLINE', 'Intelligent Finance. Sustainable Future.');
define('APP_HACKATHON', '10Alytics Global Hackathon 2026');
define('APP_TRACK', 'Finance Track');
define('APP_VERSION', '1.0.0-foundation');

define('COLOR_DEEP_FOREST', '#103D2B');
define('COLOR_EMERALD', '#10B981');
define('COLOR_SOFT_MINT', '#D1FAE5');
define('COLOR_BACKGROUND', '#F8FAFC');
define('COLOR_SLATE', '#1E293B');
define('COLOR_AMBER', '#F59E0B');

// Python FastAPI Microservice Endpoint
define('FASTAPI_BASE_URL', getenv('FASTAPI_URL') ?: 'http://127.0.0.1:8000');

// Environment & Debugging
define('APP_ENV', getenv('APP_ENV') ?: 'development'); // 'development' or 'production'
define('APP_DEBUG', true);

// Session initialization helper
function ensure_session_started(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

// Base URL helper
function base_url(string $path = ''): string {
    // Detect protocol
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || ($_SERVER['SERVER_PORT'] ?? 80) == 443) ? "https://" : "http://";
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $script = $_SERVER['SCRIPT_NAME'] ?? '/green/index.php';
    $dir = rtrim(dirname($script), '/\\');
    
    // Normalize path
    $trimmed_path = ltrim($path, '/');
    if (empty($trimmed_path)) {
        return $protocol . $host . $dir;
    }
    return $protocol . $host . $dir . '/' . $trimmed_path;
}

// Helper to check FastAPI health status with timeout
function check_python_api_health(): array {
    $url = rtrim(FASTAPI_BASE_URL, '/') . '/health';
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT_MS, 1500);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT_MS, 1000);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err = curl_error($ch);
    curl_close($ch);
    
    if ($response && $http_code === 200) {
        $decoded = json_decode($response, true);
        return [
            'status' => 'online',
            'http_code' => 200,
            'details' => $decoded ?? ['message' => 'Operational'],
            'url' => $url
        ];
    }
    
    return [
        'status' => 'offline',
        'http_code' => $http_code,
        'details' => $err ?: 'Microservice unreachable. Start FastAPI server at ' . FASTAPI_BASE_URL,
        'url' => $url
    ];
}
