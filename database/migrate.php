<?php

/**
 * Migration Runner
 * Run all SQL migration files in order
 */

require_once __DIR__ . '/../config/database.php';

echo "=== eCommerce Database Migration ===\n\n";

// Create database if not exists
try {
    $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";charset=utf8mb4";
    $pdo = new PDO($dsn, DB_USERNAME, DB_PASSWORD, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_DATABASE . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "✓ Database '" . DB_DATABASE . "' ready\n\n";

    // Connect to the database
    $pdo->exec("USE `" . DB_DATABASE . "`");
} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage() . "\n");
}

// Get all migration files
$migrationPath = __DIR__ . '/migrations';
$files = glob($migrationPath . '/*.sql');
sort($files);

if (empty($files)) {
    echo "No migration files found.\n";
    exit;
}

echo "Found " . count($files) . " migration files.\n\n";

// Run each migration
foreach ($files as $file) {
    $filename = basename($file);
    echo "Running: $filename... ";

    try {
        $sql = file_get_contents($file);
        $pdo->exec($sql);
        echo "✓ Done\n";
    } catch (PDOException $e) {
        echo "✗ Error: " . $e->getMessage() . "\n";
    }
}

echo "\n=== Migration Complete ===\n";
