<?php
require_once __DIR__.'/../includes/bootstrap.php'; require_role('student');
if($_SERVER['REQUEST_METHOD']!== 'POST'||!csrf_verify())redirect('../profile.php');
$name=trim($_POST['student_name']??'');$mobile=trim($_POST['mobile']??'');$department=trim($_POST['department']??'');$semester=trim($_POST['semester']??'');$address=trim($_POST['address']??'');$studentId=(int)$_SESSION['student_id'];
if(in_array('',[$name,$mobile,$department,$semester,$address],true)||!preg_match('/^[0-9+() -]{7,20}$/',$mobile)){flash('error','Please provide valid profile information.');redirect('../profile.php');}
$stmt=$mysqli->prepare('UPDATE Students SET student_name=?,mobile=?,department=?,semester=?,address=? WHERE id=?');$stmt->bind_param('sssssi',$name,$mobile,$department,$semester,$address,$studentId);$stmt->execute();$_SESSION['name']=$name;flash('success','Profile updated successfully.');redirect('../profile.php');
