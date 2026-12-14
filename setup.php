<?php
require_once __DIR__ . '/includes/bootstrap.php';

try {
    $check = $mysqli->query("SHOW TABLES LIKE 'Users'");
    if ($check->num_rows === 0) {
        throw new RuntimeException('Database tables are missing. Import database/smart_library.sql in phpMyAdmin first.');
    }

    $result = $mysqli->query("SELECT id FROM Users WHERE email='librarian@smartlib.local'");
    if ($result->num_rows === 0) {
        $hash = password_hash('Admin@123', PASSWORD_DEFAULT);
        $stmt = $mysqli->prepare("INSERT INTO Users (email, password_hash, role) VALUES (?, ?, 'librarian')");
        $email = 'librarian@smartlib.local';
        $stmt->bind_param('ss', $email, $hash);
        $stmt->execute();
        echo 'Librarian account created: librarian@smartlib.local / Admin@123';
    } else {
        echo 'Librarian account already exists: librarian@smartlib.local';
    }
} catch (Throwable $exception) {
    http_response_code(500);
    echo e($exception->getMessage());
}
