<?php
$host = 'localhost';
$db   = 'student_registration';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    try {
        $stmt = $pdo->query("SHOW COLUMNS FROM students LIKE 'attendance_status'");
        if ($stmt && !$stmt->fetch()) {
            $pdo->exec("ALTER TABLE students ADD COLUMN attendance_status VARCHAR(20) NOT NULL DEFAULT 'Absent'");
        }
    } catch (PDOException $inner) {
        // Ignore column migration failures if the students table doesn't exist yet.
    }
} catch (PDOException $e) {
    echo 'Database connection failed: ' . htmlspecialchars($e->getMessage());
    exit;
}
