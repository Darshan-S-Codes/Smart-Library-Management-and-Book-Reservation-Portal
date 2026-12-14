<?php
require_once __DIR__ . '/includes/bootstrap.php'; require_role('student'); update_overdue_status($mysqli);
$pageTitle = 'Dashboard - SmartLib';
require __DIR__ . '/includes/header.php';
$studentId = (int)$_SESSION['student_id'];
$available = (int)$mysqli->query('SELECT COALESCE(SUM(available_copies),0) n FROM Books')->fetch_assoc()['n'];
$borrowed = (int)$mysqli->query("SELECT COUNT(*) n FROM BorrowTransactions WHERE student_id=$studentId AND status='borrowed'")->fetch_assoc()['n'];
$reserved = (int)$mysqli->query("SELECT COUNT(*) n FROM Reservations WHERE student_id=$studentId AND status='pending'")->fetch_assoc()['n'];
$overdue = (int)$mysqli->query("SELECT COUNT(*) n FROM BorrowTransactions WHERE student_id=$studentId AND status='overdue'")->fetch_assoc()['n'];
$fines = (float)$mysqli->query("SELECT COALESCE(SUM(fine_amount),0) n FROM Fines WHERE student_id=$studentId AND status='pending'")->fetch_assoc()['n'];
$recent = $mysqli->query('SELECT b.title, b.author, bt.borrow_date, bt.due_date, bt.status, b.cover_image FROM BorrowTransactions bt JOIN Books b ON b.id=bt.book_id WHERE bt.student_id='.$studentId.' ORDER BY bt.created_at DESC LIMIT 4');
?>
<section class="page-heading"><div><p class="eyebrow">Student dashboard</p><h1>Good <?= date('G') < 12 ? 'morning' : (date('G') < 18 ? 'afternoon' : 'evening') ?>, <?= e($_SESSION['name']) ?></h1></div><a class="btn primary" href="book_catalogue.php"><i class="fa-solid fa-magnifying-glass"></i> Browse catalogue</a></section>
<section class="stats-grid">
 <article class="stat-card"><span class="stat-icon green"><i class="fa-solid fa-book-open"></i></span><div><p>Available books</p><strong><?= $available ?></strong></div></article>
 <article class="stat-card"><span class="stat-icon blue"><i class="fa-solid fa-bookmark"></i></span><div><p>Borrowed</p><strong><?= $borrowed ?></strong></div></article>
 <article class="stat-card"><span class="stat-icon amber"><i class="fa-solid fa-clock"></i></span><div><p>Reserved</p><strong><?= $reserved ?></strong></div></article>
 <article class="stat-card"><span class="stat-icon red"><i class="fa-solid fa-triangle-exclamation"></i></span><div><p>Overdue</p><strong><?= $overdue ?></strong></div></article>
</section>
<section class="dashboard-grid">
 <article class="panel activity-panel"><div class="panel-heading"><div><p class="eyebrow">Recent activity</p><h2>Borrowing activity</h2></div><a href="borrowing_history.php">View all</a></div><div class="activity-list">
 <?php if ($recent->num_rows === 0): ?><div class="empty-state"><i class="fa-solid fa-book-open"></i><p>No borrowing activity yet.</p><a href="book_catalogue.php">Explore books</a></div><?php endif;
 while ($row=$recent->fetch_assoc()): ?><div class="activity-row"><span class="book-mini"><i class="fa-solid fa-book"></i></span><div class="activity-info"><strong><?= e($row['title']) ?></strong><span><?= e($row['author']) ?></span></div><div class="activity-date"><strong>Due <?= e(date('d M Y', strtotime($row['due_date']))) ?></strong><span class="status <?= e($row['status']) ?>"><?= e(ucfirst($row['status'])) ?></span></div></div><?php endwhile; ?></div></article>
 <aside class="side-panels"><article class="panel fine-panel"><div><p>Pending fines</p><strong>$<?= number_format($fines,2) ?></strong></div><a class="icon-link" href="fine_management.php"><i class="fa-solid fa-arrow-right"></i></a></article><article class="panel quick-panel"><div class="panel-heading"><div><p class="eyebrow">Shortcuts</p><h2>Quick actions</h2></div></div><div class="quick-actions"><a href="book_catalogue.php"><i class="fa-solid fa-magnifying-glass"></i><span>Search books</span></a><a href="borrow_book.php"><i class="fa-solid fa-hand"></i><span>Borrow</span></a><a href="profile.php"><i class="fa-solid fa-user"></i><span>Profile</span></a></div></article></aside>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
