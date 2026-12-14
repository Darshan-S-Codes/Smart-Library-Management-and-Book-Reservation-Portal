<?php
require_once __DIR__.'/includes/bootstrap.php';
require_role('librarian');
$pageTitle='Students - SmartLib';
require __DIR__.'/includes/header.php';
$q=trim($_GET['q']??'');
$sql='SELECT s.*,u.is_active FROM Students s JOIN Users u ON u.id=s.user_id';
if($q){
    $stmt=$mysqli->prepare($sql.' WHERE s.student_name LIKE ? OR s.register_number LIKE ? OR s.library_membership_id LIKE ? ORDER BY s.student_name');
    $like='%'.$q.'%';
    $stmt->bind_param('sss',$like,$like,$like);
    $stmt->execute();
    $students=$stmt->get_result();
}else{
    $students=$mysqli->query($sql.' ORDER BY s.student_name');
}
?>
<section class="page-heading"><div><p class="eyebrow">Members</p><h1>Registered students</h1></div><button class="btn primary" type="button" id="toggleStudentForm"><i class="fa-solid fa-plus"></i> Add student</button></section>
<section class="panel form-card inventory-form" id="studentForm" hidden>
<form method="post" action="actions/admin_add_student.php">
<input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
<div class="form-grid">
<label>Full name<input name="student_name" required></label>
<label>Register number<input name="register_number" required></label>
<label>Date of birth<input type="date" name="date_of_birth"></label>
<label>Gender<select name="gender"><option value="">Select</option><option>Female</option><option>Male</option><option>Non-binary</option></select></label>
<label>Email address<input type="email" name="email" required></label>
<label>Mobile number<input name="mobile" required></label>
<label>Department<input name="department" required></label>
<label>Semester<input name="semester" required></label>
<label class="span-2">Address<textarea name="address" rows="2"></textarea></label>
<label class="span-2">Temporary password<input type="password" name="password" value="Student@123" minlength="8" required></label>
</div><button class="btn primary" type="submit">Create student</button>
</form></section>
<div class="catalogue-toolbar"><form class="catalogue-search"><i class="fa-solid fa-magnifying-glass"></i><input name="q" value="<?=e($q)?>" placeholder="Search name, register or membership"><button class="btn secondary" type="submit">Search</button></form></div>
<section class="table-section panel"><div class="table-wrap"><table><thead><tr><th>Student</th><th>Membership</th><th>Department</th><th>Semester</th><th>Contact</th></tr></thead><tbody><?php while($s=$students->fetch_assoc()):?><tr><td><strong><?=e($s['student_name'])?></strong><span><?=e($s['register_number'])?></span></td><td><?=e($s['library_membership_id'])?></td><td><?=e($s['department'])?></td><td><?=e($s['semester'])?></td><td><strong><?=e($s['email'])?></strong><span><?=e($s['mobile'])?></span></td></tr><?php endwhile;?></tbody></table></div></section>
<?php require __DIR__.'/includes/footer.php'; ?>
