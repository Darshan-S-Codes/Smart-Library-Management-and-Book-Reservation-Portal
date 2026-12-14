<?php
require_once __DIR__ . '/../includes/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify()) redirect('../register.php');

$fields = ['student_name','register_number','date_of_birth','gender','email','mobile','department','semester','address','password','confirm_password'];
$data = [];
foreach ($fields as $field) $data[$field] = trim((string)($_POST[$field] ?? ''));

if (in_array('', $data, true)) { flash('error', 'Please complete every required field.'); redirect('../register.php'); }
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) { flash('error', 'Enter a valid email address.'); redirect('../register.php'); }
if (!preg_match('/^[0-9+() -]{7,20}$/', $data['mobile'])) { flash('error', 'Enter a valid mobile number.'); redirect('../register.php'); }
if (strlen($data['password']) < 8 || $data['password'] !== $data['confirm_password']) { flash('error', 'Passwords must match and contain at least 8 characters.'); redirect('../register.php'); }

$mysqli->begin_transaction();
try {
    $existing = $mysqli->prepare('SELECT id FROM Users WHERE email=?');
    $existing->bind_param('s', $data['email']);
    $existing->execute();
    if ($existing->get_result()->num_rows) throw new RuntimeException('This email is already registered.');

    $existingReg = $mysqli->prepare('SELECT id FROM Students WHERE register_number=?');
    $existingReg->bind_param('s', $data['register_number']);
    $existingReg->execute();
    if ($existingReg->get_result()->num_rows) throw new RuntimeException('This register number is already registered.');

    $hash = password_hash($data['password'], PASSWORD_DEFAULT);
    $userStmt = $mysqli->prepare("INSERT INTO Users (email, password_hash, role) VALUES (?, ?, 'student')");
    $userStmt->bind_param('ss', $data['email'], $hash);
    $userStmt->execute();
    $userId = $mysqli->insert_id;

    $membership = 'SL-' . date('Y') . '-' . str_pad((string)random_int(1, 999999), 6, '0', STR_PAD_LEFT);
    $stmt = $mysqli->prepare('INSERT INTO Students (user_id, library_membership_id, student_name, register_number, date_of_birth, gender, email, mobile, department, semester, address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('issssssssss', $userId, $membership, $data['student_name'], $data['register_number'], $data['date_of_birth'], $data['gender'], $data['email'], $data['mobile'], $data['department'], $data['semester'], $data['address']);
    $stmt->execute();
    $mysqli->commit();
    flash('success', 'Registration complete. Your membership ID is ' . $membership);
    redirect('../login.php');
} catch (Throwable $exception) {
    $mysqli->rollback();
    flash('error', $exception->getMessage());
    redirect('../register.php');
}
