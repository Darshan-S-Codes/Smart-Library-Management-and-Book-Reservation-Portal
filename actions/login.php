<?php
require_once __DIR__ . '/../includes/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify()) redirect('../login.php');
$email = trim((string)($_POST['email'] ?? ''));
$password = (string)($_POST['password'] ?? '');
$stmt = $mysqli->prepare('SELECT id, email, password_hash, role FROM Users WHERE email=? AND is_active=1');
$stmt->bind_param('s', $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
if (!$user || !password_verify($password, $user['password_hash'])) {
    flash('error', 'The email or password is incorrect.');
    redirect('../login.php');
}
$name = 'Library Member';
if ($user['role'] === 'student') {
    $student = $mysqli->prepare('SELECT id, student_name, library_membership_id FROM Students WHERE user_id=?');
    $student->bind_param('i', $user['id']);
    $student->execute();
    $profile = $student->get_result()->fetch_assoc();
    if ($profile) {
        $_SESSION['student_id'] = (int)$profile['id'];
        $_SESSION['membership_id'] = $profile['library_membership_id'];
        $name = $profile['student_name'];
    }
} else {
    $name = 'Librarian';
}
$_SESSION['user_id'] = (int)$user['id'];
$_SESSION['role'] = $user['role'];
$_SESSION['name'] = $name;
session_regenerate_id(true);
redirect('../' . ($user['role'] === 'librarian' ? 'admin_dashboard.php' : 'dashboard.php'));
