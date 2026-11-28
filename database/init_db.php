<?php
/**
 * GreenCredit AI - Database CLI Initializer & Inspector
 * Run from terminal: php database/init_db.php
 */

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';

echo "========================================================\n";
echo " GreenCredit AI - Database Initializer & Migration Tool\n";
echo " 10Alytics Global Hackathon 2026 - Finance Track\n";
echo "========================================================\n\n";

try {
    echo "Connecting to SQLite database...\n";
    $pdo = Database::getConnection();
    echo "✓ Database connected: " . Database::getDatabasePath() . "\n";

    echo "Running schema migrations...\n";
    Database::runMigrations();
    echo "✓ Migrations executed successfully.\n\n";

    echo "Inspecting database health:\n";
    $health = Database::checkHealth();
    echo "Status: " . $health['status'] . "\n";
    echo "Driver: " . $health['driver'] . "\n";
    echo "File Size: " . $health['file_size_bytes'] . " bytes\n";
    echo "Active Tables:\n";
    foreach ($health['tables'] as $tbl) {
        $cnt = $health['row_counts'][$tbl] ?? 0;
        echo "  - {$tbl} ({$cnt} records)\n";
    }
    echo "\n✓ Database ready for GreenCredit AI operations.\n";
} catch (Exception $e) {
    echo "✗ Error initializing database: " . $e->getMessage() . "\n";
    exit(1);
}
