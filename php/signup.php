<?php
require_once 'helpers.php';
require_once 'db.php';
require_post();
$data = input_json();

$username = $data['username'] ?? '';
$email = $data['email'] ?? '';
$password = $data['password'] ?? '';

if (!$username || !$email || !$password) {
  respond(['success' => false, 'message' => 'Missing fields']);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  respond(['success' => false, 'message' => 'Invalid email']);
}

if (strlen($password) < 6) {
  respond(['success' => false, 'message' => 'Password too short']);
}

$stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email OR username = :username LIMIT 1');
$stmt->execute(['email'=>$email, 'username'=>$username]);
if ($stmt->fetch()) {
  respond(['success' => false, 'message' => 'User already exists']);
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare('INSERT INTO users (username, email, password, created_at) VALUES (:u,:e,:p,NOW())');
$stmt->execute(['u'=>$username,'e'=>$email,'p'=>$hash]);
respond(['success' => true, 'message' => 'User created', 'redirect' => 'login.html']);
