<?php
if (!isset($mysqli) && !isset($db)) { require_once __DIR__ . '/bootstrap.php'; }
$db = $mysqli;
$userName = $_SESSION['name'] ?? 'Member';
$role = $_SESSION['role'] ?? 'student';
$bodyClass = $bodyClass ?? '';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle ?? 'SmartLib Portal') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="<?= e($bodyClass) ?>">
<div class="app-shell">
  <aside class="sidebar" id="sidebar">
    <a class="brand" href="<?= $role === 'librarian' ? 'admin_dashboard.php' : 'dashboard.php' ?>">
      <span class="brand-mark"><i class="fa-solid fa-book-open"></i></span>
      <span>SmartLib</span>
    </a>
    <nav class="side-nav">
      <?php if ($role === 'librarian'): ?>
        <a href="admin_dashboard.php" data-nav="admin"><i class="fa-solid fa-grid-2"></i><span>Overview</span></a>
        <a href="manage_books.php" data-nav="books"><i class="fa-solid fa-book"></i><span>Manage books</span></a>
        <a href="manage_students.php" data-nav="students"><i class="fa-solid fa-users"></i><span>Students</span></a>
        <a href="manage_transactions.php" data-nav="transactions"><i class="fa-solid fa-right-left"></i><span>Transactions</span></a>
        <a href="fine_management.php" data-nav="fines"><i class="fa-solid fa-money-check-dollar"></i><span>Fines</span></a>
      <?php else: ?>
        <a href="dashboard.php" data-nav="dashboard"><i class="fa-solid fa-grid-2"></i><span>Overview</span></a>
        <a href="book_catalogue.php" data-nav="catalogue"><i class="fa-solid fa-book-open"></i><span>Catalogue</span></a>
        <a href="borrow_book.php" data-nav="borrow"><i class="fa-solid fa-hand"></i><span>Borrow book</span></a>
        <a href="borrowing_history.php" data-nav="history"><i class="fa-solid fa-clock-rotate-left"></i><span>My activity</span></a>
        <a href="profile.php" data-nav="profile"><i class="fa-solid fa-user"></i><span>Profile</span></a>
      <?php endif; ?>
    </nav>
    <div class="sidebar-footer"><a href="actions/logout.php"><i class="fa-solid fa-arrow-right-from-bracket"></i><span>Sign out</span></a></div>
  </aside>
  <main class="main-area">
    <header class="topbar">
      <button class="icon-btn menu-toggle" type="button" aria-label="Toggle menu"><i class="fa-solid fa-bars"></i></button>
      <div class="topbar-search"><i class="fa-solid fa-magnifying-glass"></i><input id="globalSearch" type="search" placeholder="Search catalogue"></div>
      <div class="topbar-actions">
        <button class="icon-btn" type="button" aria-label="Notifications"><i class="fa-solid fa-bell"></i></button>
        <div class="profile-chip"><span class="avatar"><?= e(strtoupper(substr($userName, 0, 1))) ?></span><span><?= e($userName) ?></span></div>
      </div>
    </header>
    <div class="content">
      <?php render_flash(); ?>
