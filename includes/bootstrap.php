<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/database.php';

function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_verify(): bool {
    return isset($_POST['csrf_token'], $_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}

function redirect(string $path): never {
    header('Location: ' . $path);
    exit;
}

function require_login(): void {
    if (empty($_SESSION['user_id'])) {
        redirect('login.php');
    }
}

function require_role(string $role): void {
    require_login();
    if (($_SESSION['role'] ?? '') !== $role) {
        http_response_code(403);
        exit('Access denied.');
    }
}

function flash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function render_flash(): void {
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="alert ' . e($flash['type']) . '" role="alert">' . e($flash['message']) . '</div>';
    }
}

function reference_number(string $prefix): string {
    return $prefix . '-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(4)));
}

function fine_for(string $dueDate, ?string $returnDate = null): float {
    $due = new DateTime($dueDate);
    $end = new DateTime($returnDate ?: date('Y-m-d'));
    $overdue = max(0, (int)$due->diff($end)->format('%r%a'));
    return (float)($overdue * 5.00);
}

function update_overdue_status(mysqli $db): void {
    $db->query("UPDATE BorrowTransactions SET status='overdue'
        WHERE status='borrowed' AND due_date < CURDATE()");
}
