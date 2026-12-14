<?php
require_once __DIR__.'/../includes/bootstrap.php';
require_role('librarian');
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify()) redirect('../manage_transactions.php');

$studentId = (int)($_POST['student_id'] ?? 0);
$bookId = (int)($_POST['book_id'] ?? 0);
$borrowDate = $_POST['borrow_date'] ?? '';
$dueDate = $_POST['due_date'] ?? '';

if (!$studentId || !$bookId || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $borrowDate) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dueDate) || strtotime($dueDate) <= strtotime($borrowDate)) {
    flash('error', 'Select a student and book, and enter valid issue dates.');
    redirect('../manage_transactions.php');
}

$mysqli->begin_transaction();
try {
    $count = $mysqli->prepare("SELECT COUNT(*) n FROM BorrowTransactions WHERE student_id=? AND status IN ('borrowed','overdue')");
    $count->bind_param('i', $studentId);
    $count->execute();
    if ((int)$count->get_result()->fetch_assoc()['n'] >= 5) throw new RuntimeException('This student already has 5 active loans.');

    $book = $mysqli->prepare('SELECT available_copies FROM Books WHERE id=? FOR UPDATE');
    $book->bind_param('i', $bookId);
    $book->execute();
    $row = $book->get_result()->fetch_assoc();
    if (!$row || (int)$row['available_copies'] < 1) throw new RuntimeException('This book has no available copies.');

    $number = reference_number('BRW');
    $transaction = $mysqli->prepare('INSERT INTO BorrowTransactions(transaction_number,student_id,book_id,borrow_date,due_date,status) VALUES(?,?,?,?,?,\'borrowed\')');
    $transaction->bind_param('siiss', $number, $studentId, $bookId, $borrowDate, $dueDate);
    $transaction->execute();

    $update = $mysqli->prepare('UPDATE Books SET available_copies=available_copies-1 WHERE id=?');
    $update->bind_param('i', $bookId);
    $update->execute();

    $mysqli->commit();
    flash('success', 'Book issued. Transaction reference: ' . $number);
} catch (Throwable $exception) {
    $mysqli->rollback();
    flash('error', $exception->getMessage());
}
redirect('../manage_transactions.php');
