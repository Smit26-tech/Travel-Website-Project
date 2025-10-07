<?php
require_once 'helpers.php';
require_once 'db.php';
require_post();
$data = input_json();

$username = $data['username'] ?? '';
$password = $data['password'] ?? '';

if (!$username || !$password) {
  respond(['success' => false, 'message' => 'Missing fields']);
}

// allow login by email or username
$stmt = $pdo->prepare('SELECT id, username, email, password, is_admin FROM users WHERE username = :u OR email = :u LIMIT 1');
$stmt->execute(['u'=>$username]);
$user = $stmt->fetch();
if (!$user || !password_verify($password, $user['password'])) {
  respond(['success' => false, 'message' => 'Invalid credentials']);
}

$_SESSION['user_id'] = $user['id'];
$_SESSION['username'] = $user['username'];
$_SESSION['is_admin'] = $user['is_admin'] ?? 0;
respond(['success' => true, 'message' => 'Logged in', 'redirect' => ($user['is_admin'] ? 'admin.html' : 'dashboard.html')]);
