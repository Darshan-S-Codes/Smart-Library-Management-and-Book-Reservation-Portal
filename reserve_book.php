<?php
require_once __DIR__.'/includes/bootstrap.php'; require_role('student');
$pageTitle='Reserve a book - SmartLib'; require __DIR__.'/includes/header.php';
$bookId=(int)($_GET['book_id']??0); $books=$mysqli->query('SELECT id,title,author,available_copies FROM Books ORDER BY title');
?>
<section class="page-heading"><div><p class="eyebrow">Library services</p><h1>Reserve a book</h1></div></section><div class="form-layout"><form class="panel form-card" method="post" action="actions/reserve.php"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><div class="form-grid"><label class="span-2">Book<select name="book_id" required><option value="">Select a book</option><?php while($b=$books->fetch_assoc()):?><option value="<?= (int)$b['id'] ?>" <?=$bookId==(int)$b['id']?'selected':''?>><?=e($b['title'])?> - <?=e($b['author'])?><?=($b['available_copies']>0?' (currently available)':' (currently unavailable)')?></option><?php endwhile;?></select></label><label>Reservation date<input type="date" name="reservation_date" value="<?=date('Y-m-d')?>" required></label></div><div class="form-note"><i class="fa-solid fa-circle-info"></i> Librarians will review and approve your reservation.</div><button class="btn amber" type="submit">Submit reservation</button></form></div>
<?php require __DIR__.'/includes/footer.php'; ?>
