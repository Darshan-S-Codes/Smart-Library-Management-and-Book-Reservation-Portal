<?php
require_once __DIR__.'/../includes/bootstrap.php';
require_role('librarian');
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify()) redirect('../manage_students.php');

$name = trim((string)($_POST['student_name'] ?? ''));
$register = trim((string)($_POST['register_number'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$mobile = trim((string)($_POST['mobile'] ?? ''));
$department = trim((string)($_POST['department'] ?? ''));
$semester = trim((string)($_POST['semester'] ?? ''));
$password = (string)($_POST['password'] ?? 'Student@123');

if (!$name || !$register || !filter_var($email, FILTER_VALIDATE_EMAIL) || !$department || !$semester || strlen($password) < 8) {
    flash('error', 'Enter valid student details and a password of at least 8 characters.');
    redirect('../manage_students.php');
}

$mysqli->begin_transaction();
try {
    $check = $mysqli->prepare('SELECT id FROM Users WHERE email=?');
    $check->bind_param('s', $email);
    $check->execute();
    if ($check->get_result()->num_rows) throw new RuntimeException('A user with this email already exists.');

    $check = $mysqli->prepare('SELECT id FROM Students WHERE register_number=?');
    $check->bind_param('s', $register);
    $check->execute();
    if ($check->get_result()->num_rows) throw new RuntimeException('This register number is already in use.');

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $user = $mysqli->prepare("INSERT INTO Users(email,password_hash,role) VALUES(?,?,'student')");
    $user->bind_param('ss', $email, $hash);
    $user->execute();
    $userId = $mysqli->insert_id;

    $membership = 'SL-' . date('Y') . '-' . str_pad((string)random_int(1, 999999), 6, '0', STR_PAD_LEFT);
    $address = trim((string)($_POST['address'] ?? ''));
    $dobValue = trim((string)($_POST['date_of_birth'] ?? ''));
    $genderValue = trim((string)($_POST['gender'] ?? ''));
    $dob = $dobValue !== '' ? $dobValue : null;
    $gender = $genderValue !== '' ? $genderValue : null;
    $student = $mysqli->prepare('INSERT INTO Students(user_id,library_membership_id,student_name,register_number,date_of_birth,gender,email,mobile,department,semester,address) VALUES(?,?,?,?,?,?,?,?,?,?,?)');
    $student->bind_param('issssssssss', $userId, $membership, $name, $register, $dob, $gender, $email, $mobile, $department, $semester, $address);
    $student->execute();

    $mysqli->commit();
    flash('success', 'Student added. Membership ID: ' . $membership);
} catch (Throwable $exception) {
    $mysqli->rollback();
    flash('error', $exception->getMessage());
}
redirect('../manage_students.php');
