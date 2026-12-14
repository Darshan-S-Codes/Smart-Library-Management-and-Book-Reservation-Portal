<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (!empty($_SESSION['user_id'])) {
    redirect($_SESSION['role'] === 'librarian' ? 'admin_dashboard.php' : 'dashboard.php');
}
redirect('login.php');
