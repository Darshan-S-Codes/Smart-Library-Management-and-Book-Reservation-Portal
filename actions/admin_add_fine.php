<?php
require_once __DIR__.'/../includes/bootstrap.php';
require_role('librarian');
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify()) redirect('../fine_management.php');

$studentId = (int)($_POST['student_id'] ?? 0);
$transactionId = (int)($_POST['transaction_id'] ?? 0);
$amount = (float)($_POST['fine_amount'] ?? 0);

if (!$studentId || !$transactionId || $amount <= 0) {
    flash('error', 'Select a student, transaction and a valid fine amount.');
    redirect('../fine_management.php');
}

$stmt = $mysqli->prepare('SELECT student_id FROM BorrowTransactions WHERE id=?');
$stmt->bind_param('i', $transactionId);
$stmt->execute();
$transaction = $stmt->get_result()->fetch_assoc();
if (!$transaction || (int)$transaction['student_id'] !== $studentId) {
    flash('error', 'The selected transaction does not belong to this student.');
    redirect('../fine_management.php');
}

$check = $mysqli->prepare('SELECT id FROM Fines WHERE transaction_id=? AND status=\'pending\'');
$check->bind_param('i', $transactionId);
$check->execute();
if ($check->get_result()->num_rows) {
    flash('error', 'A pending fine already exists for this transaction.');
    redirect('../fine_management.php');
}

$insert = $mysqli->prepare("INSERT INTO Fines(transaction_id,student_id,fine_amount,status) VALUES(?,?,?,'pending')");
$insert->bind_param('iid', $transactionId, $studentId, $amount);
try {
    $insert->execute();
    flash('success', 'Fine of $' . number_format($amount, 2) . ' added successfully.');
} catch (Throwable $exception) {
    flash('error', 'Could not add the fine.');
}
redirect('../fine_management.php');
