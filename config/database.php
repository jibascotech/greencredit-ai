<?php
/**
 * GreenCredit AI - Database Configuration & PDO SQLite Handler
 * 10Alytics Global Hackathon 2026 - Finance Track
 */

require_once __DIR__ . '/app.php';

class Database {
    private static ?PDO $instance = null;
    private static string $dbFile = APP_ROOT . '/database/greencredit.sqlite';
    private static string $schemaFile = APP_ROOT . '/database/schema.sql';

    /**
     * Get or create PDO instance
     */
    public static function getConnection(): PDO {
        if (self::$instance === null) {
            $dbDir = dirname(self::$dbFile);
            if (!is_dir($dbDir)) {
                mkdir($dbDir, 0755, true);
            }

            $needsSchemaInit = !file_exists(self::$dbFile) || filesize(self::$dbFile) === 0;

            try {
                $dsn = 'sqlite:' . self::$dbFile;
                self::$instance = new PDO($dsn, null, null, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);

                // Enforce foreign keys and WAL mode for reliability in SQLite
                self::$instance->exec('PRAGMA foreign_keys = ON;');
                self::$instance->exec('PRAGMA journal_mode = WAL;');

                if ($needsSchemaInit) {
                    self::runMigrations();
                }
            } catch (PDOException $e) {
                die('Database Connection Error: ' . htmlspecialchars($e->getMessage()));
            }
        }

        return self::$instance;
    }

    /**
     * Execute DDL schema migrations
     */
    public static function runMigrations(): bool {
        if (!file_exists(self::$schemaFile)) {
            throw new RuntimeException('Schema file not found at: ' . self::$schemaFile);
        }

        $pdo = self::$instance ?: new PDO('sqlite:' . self::$dbFile);
        $sql = file_get_contents(self::$schemaFile);

        try {
            $pdo->beginTransaction();
            $pdo->exec($sql);
            $pdo->commit();
            return true;
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw new RuntimeException('Migration failed: ' . $e->getMessage());
        }
    }

    /**
     * Inspect database health and return summary
     */
    public static function checkHealth(): array {
        try {
            $pdo = self::getConnection();
            $stmt = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%';");
            $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

            $counts = [];
            foreach ($tables as $table) {
                $countStmt = $pdo->query("SELECT COUNT(*) as cnt FROM \"$table\"");
                $counts[$table] = (int)$countStmt->fetchColumn();
            }

            return [
                'status' => 'connected',
                'driver' => 'sqlite',
                'database_file' => self::$dbFile,
                'file_size_bytes' => file_exists(self::$dbFile) ? filesize(self::$dbFile) : 0,
                'tables' => $tables,
                'row_counts' => $counts,
            ];
        } catch (Exception $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Get the database file path
     */
    public static function getDatabasePath(): string {
        return self::$dbFile;
    }
}
