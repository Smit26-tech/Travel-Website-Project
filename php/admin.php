<?php
require_once 'helpers.php';
require_once 'db.php';
require_auth();
if (empty($_SESSION['is_admin'])) respond(['success' => false, 'message' => 'Admin only']);

$action = $_GET['action'] ?? 'stats';

if ($action === 'stats') {
  $r1 = $pdo->query('SELECT COUNT(*) as users FROM users')->fetch();
  $r2 = $pdo->query('SELECT COUNT(*) as orders, SUM(total) as revenue FROM orders')->fetch();
  respond(['success' => true, 'users' => $r1['users'], 'orders' => $r2['orders'], 'revenue' => $r2['revenue']]);
}

respond(['success' => false, 'message' => 'Unknown action']);
