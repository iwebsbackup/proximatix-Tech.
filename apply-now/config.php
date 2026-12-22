<?php
// apply-now/config.php - Standalone MySQL Database Connection (PDO)

$dbHost = 'localhost';
$dbName = 'gmtfindi1_iwebs_applynow';
$dbUser = 'gmtfindi1_iwebs_applynow';
$dbPass = 'M4wof!*TCLiR';
$charset = 'utf8mb4';

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO("mysql:host=$dbHost;dbname=$dbName;charset=$charset", $dbUser, $dbPass, $options);
} catch (PDOException $e) {
    try {
        $pdoInit = new PDO("mysql:host=$dbHost;charset=$charset", $dbUser, $dbPass, $options);
        $pdoInit->exec("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo = new PDO("mysql:host=$dbHost;dbname=$dbName;charset=$charset", $dbUser, $dbPass, $options);
    } catch (PDOException $ex) {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'error',
            'message' => 'Database connection failed: ' . $ex->getMessage()
        ]);
        exit;
    }
}

// Auto-create applications table if not present
$schemaFile = __DIR__ . '/schema.sql';
if (file_exists($schemaFile)) {
    $pdo->exec(file_get_contents($schemaFile));
}

// Ensure uniq_passport index & other_certifications column exist on already-created tables
try {
    $hasPassportIdx = $pdo->query("SHOW INDEX FROM `applications` WHERE Key_name = 'uniq_passport'")->fetch();
    if (!$hasPassportIdx) {
        $pdo->exec("UPDATE `applications` SET `passport_no` = NULL WHERE `passport_no` = ''");
        $pdo->exec("ALTER TABLE `applications` ADD UNIQUE KEY `uniq_passport` (`passport_no`)");
    }
    $hasCertCol = $pdo->query("SHOW COLUMNS FROM `applications` LIKE 'other_certifications'")->fetch();
    if (!$hasCertCol) {
        $pdo->exec("ALTER TABLE `applications` ADD COLUMN `other_certifications` TEXT NULL AFTER `edu_pg_year`");
    }
} catch (PDOException $idxEx) {
    // Ignore if already exists or cannot be altered
}
