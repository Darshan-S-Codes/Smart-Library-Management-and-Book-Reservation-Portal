<?php
require_once __DIR__.'/../includes/bootstrap.php'; require_role('student');
if($_SERVER['REQUEST_METHOD']!== 'POST'||!csrf_verify())redirect('../reserve_book.php');
$bookId=(int)($_POST['book_id']??0);$date=$_POST['reservation_date']??'';$studentId=(int)$_SESSION['student_id'];
if(!$bookId||!preg_match('/^\d{4}-\d{2}-\d{2}$/',$date)){flash('error','Select a valid reservation date.');redirect('../reserve_book.php');}
$dupe=$mysqli->prepare("SELECT id FROM Reservations WHERE student_id=? AND book_id=? AND status IN ('pending','approved')");$dupe->bind_param('ii',$studentId,$bookId);$dupe->execute();if($dupe->get_result()->num_rows){flash('error','This book is already reserved or pending for you.');redirect('../reserve_book.php');}
$number=reference_number('RSV');$stmt=$mysqli->prepare("INSERT INTO Reservations (reservation_number,student_id,book_id,reservation_date,status) VALUES (?,?,?,?, 'pending')");$stmt->bind_param('siis',$number,$studentId,$bookId,$date);try{$stmt->execute();flash('success','Reservation submitted. Reference: '.$number);redirect('../borrowing_history.php');}catch(mysqli_sql_exception $e){flash('error','Could not submit the reservation.');redirect('../reserve_book.php');}
