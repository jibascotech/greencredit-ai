<?php
/**
 * GreenCredit AI - API Handler & Secure Database Gateway
 * 10Alytics Global Hackathon 2026 - Finance Track
 */

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/repository.php';

$action = $_GET['action'] ?? $_POST['action'] ?? '';

// Helper to send json
function send_response(array $data, int $code = 200): void {
    http_response_code($code);
    echo json_encode($data);
    exit;
}

try {
    switch ($action) {
        case 'save_inclusion':
            $rawInput = file_get_contents('php://input');
            $data = json_decode($rawInput, true);

            if (!$data || !isset($data['request']) || !isset($data['response'])) {
                send_response(['error' => 'Invalid payload. "request" and "response" required.'], 400);
            }

            $id = AssessmentRepository::saveInclusionRecord($data['request'], $data['response']);
            send_response(['status' => 'success', 'id' => $id, 'message' => 'Assessment saved to SQLite audit registry.']);
            break;

        case 'save_esg':
            $rawInput = file_get_contents('php://input');
            $data = json_decode($rawInput, true);

            if (!$data || !isset($data['request']) || !isset($data['response'])) {
                send_response(['error' => 'Invalid payload. "request" and "response" required.'], 400);
            }

            $id = AssessmentRepository::saveESGRecord($data['request'], $data['response']);
            send_response(['status' => 'success', 'id' => $id, 'message' => 'ESG Assessment saved to SQLite audit registry.']);
            break;

        case 'get_stats':
            $stats = AssessmentRepository::getDashboardKPIs();
            send_response(['status' => 'success', 'data' => $stats]);
            break;

        case 'reset_demo':
            AssessmentRepository::resetData();
            send_response(['status' => 'success', 'message' => 'Demonstration baseline data reset successfully.']);
            break;

        case 'health':
            $fastApiHealth = check_python_api_health();
            $dbHealth = Database::checkHealth();
            send_response([
                'status' => 'online',
                'fastapi' => $fastApiHealth,
                'database' => $dbHealth
            ]);
            break;

        default:
            send_response(['error' => 'Unknown action or endpoint.'], 404);
            break;
    }
} catch (Exception $e) {
    send_response(['error' => 'Internal server error: ' . $e->getMessage()], 500);
}
