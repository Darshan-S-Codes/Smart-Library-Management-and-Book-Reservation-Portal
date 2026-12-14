<?php
require_once __DIR__.'/../includes/bootstrap.php'; require_role('student');
if($_SERVER['REQUEST_METHOD']!== 'POST'||!csrf_verify())redirect('../borrow_book.php');
$bookId=(int)($_POST['book_id']??0);$borrowDate=$_POST['borrow_date']??'';$dueDate=$_POST['due_date']??'';$studentId=(int)$_SESSION['student_id'];
if(!$bookId||!preg_match('/^\d{4}-\d{2}-\d{2}$/',$borrowDate)||!preg_match('/^\d{4}-\d{2}-\d{2}$/',$dueDate)||strtotime($dueDate)<=strtotime($borrowDate)){flash('error','Enter valid borrowing dates.');redirect('../borrow_book.php');}
$mysqli->begin_transaction(); try{
$count=$mysqli->prepare("SELECT COUNT(*) n FROM BorrowTransactions WHERE student_id=? AND status IN ('borrowed','overdue')");$count->bind_param('i',$studentId);$count->execute();if((int)$count->get_result()->fetch_assoc()['n']>=5)throw new RuntimeException('You have reached the borrowing limit of 5 books.');
$book=$mysqli->prepare('SELECT available_copies FROM Books WHERE id=? FOR UPDATE');$book->bind_param('i',$bookId);$book->execute();$row=$book->get_result()->fetch_assoc();if(!$row||$row['available_copies']<1)throw new RuntimeException('This book is no longer available.');
$number=reference_number('BRW');$stmt=$mysqli->prepare('INSERT INTO BorrowTransactions (transaction_number,student_id,book_id,borrow_date,due_date,status) VALUES (?,?,?,?,?,\'borrowed\')');$stmt->bind_param('siiss',$number,$studentId,$bookId,$borrowDate,$dueDate);$stmt->execute();
$update=$mysqli->prepare('UPDATE Books SET available_copies=available_copies-1 WHERE id=?');$update->bind_param('i',$bookId);$update->execute();$mysqli->commit();flash('success','Book borrowed successfully. Reference: '.$number);redirect('../borrowing_history.php');
}catch(Throwable $e){$mysqli->rollback();flash('error',$e->getMessage());redirect('../borrow_book.php');}
