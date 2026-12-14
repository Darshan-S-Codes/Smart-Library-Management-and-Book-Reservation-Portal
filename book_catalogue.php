<?php
require_once __DIR__ . '/includes/bootstrap.php'; require_login();
$pageTitle = 'Catalogue - SmartLib';
require __DIR__ . '/includes/header.php';
$q = trim((string)($_GET['q'] ?? '')); $category = (int)($_GET['category'] ?? 0);
$sql = 'SELECT b.*, c.category_name FROM Books b LEFT JOIN Categories c ON c.id=b.category_id WHERE 1=1';
$params=[]; $types='';
if ($q !== '') { $sql .= ' AND (b.title LIKE ? OR b.author LIKE ? OR b.isbn LIKE ? OR c.category_name LIKE ?)'; $like='%'.$q.'%'; $params=[$like,$like,$like,$like]; $types='ssss'; }
if ($category) { $sql .= ' AND b.category_id=?'; $params[]=$category; $types.='i'; }
$sql .= ' ORDER BY b.created_at DESC';
$stmt=$mysqli->prepare($sql); if ($params) $stmt->bind_param($types,...$params); $stmt->execute(); $books=$stmt->get_result();
$categories=$mysqli->query('SELECT * FROM Categories ORDER BY category_name');
?>
<section class="page-heading"><div><p class="eyebrow">Library collection</p><h1>Book catalogue</h1></div></section>
<div class="catalogue-toolbar"><form class="catalogue-search" action="book_catalogue.php"><i class="fa-solid fa-magnifying-glass"></i><input id="catalogueSearch" name="q" value="<?= e($q) ?>" placeholder="Search title, author, ISBN or category"><button class="btn secondary" type="submit">Search</button></form><form><select name="category" onchange="this.form.submit()"><option value="0">All categories</option><?php while($c=$categories->fetch_assoc()): ?><option value="<?= (int)$c['id'] ?>" <?= $category==(int)$c['id']?'selected':'' ?>><?= e($c['category_name']) ?></option><?php endwhile; ?></select></form></div>
<section class="book-grid" id="bookGrid">
<?php if(!$books->num_rows): ?><div class="empty-state wide"><i class="fa-solid fa-magnifying-glass"></i><p>No books match this search.</p></div><?php endif; while($book=$books->fetch_assoc()): ?><article class="book-card"><div class="book-cover"><i class="fa-solid fa-book-open"></i><span><?= e($book['category_name'] ?? 'General') ?></span></div><div class="book-card-body"><h3><?= e($book['title']) ?></h3><p><?= e($book['author']) ?></p><div class="book-meta"><span><i class="fa-solid fa-barcode"></i> <?= e($book['isbn']) ?></span><span class="status <?= $book['available_copies']?'available':'unavailable' ?>"><?= $book['available_copies']?'Available':'Unavailable' ?></span></div><div class="book-actions"><a class="btn secondary small" href="book_details.php?id=<?= (int)$book['id'] ?>">Details</a><?php if($book['available_copies']>0): ?><a class="btn primary small" href="borrow_book.php?book_id=<?= (int)$book['id'] ?>">Borrow</a><?php else:?><a class="btn amber small" href="reserve_book.php?book_id=<?= (int)$book['id'] ?>">Reserve</a><?php endif;?></div></div></article><?php endwhile; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
