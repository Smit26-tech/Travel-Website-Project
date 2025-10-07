<?php
require_once 'helpers.php';
require_once 'db.php';
require_post();
$data = input_json();

$name = $data['name'] ?? '';
$email = $data['email'] ?? '';
$message = $data['message'] ?? '';

if (!$name || !$email || !$message) {
  respond(['success' => false, 'message' => 'Missing fields']);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  respond(['success' => false, 'message' => 'Invalid email']);
}

$stmt = $pdo->prepare('INSERT INTO contacts (name, email, message, created_at) VALUES (:n,:e,:m,NOW())');
$stmt->execute(['n'=>$name,'e'=>$email,'m'=>$message]);
respond(['success' => true, 'message' => 'Message received']);
