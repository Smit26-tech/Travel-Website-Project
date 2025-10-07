<?php
// helpers.php - small helpers for JSON endpoints
session_start();
header('Content-Type: application/json; charset=utf-8');

function input_json() {
  $data = json_decode(file_get_contents('php://input'), true);
  if (!is_array($data)) return [];
  return array_map(function($v){ return is_string($v) ? trim($v) : $v; }, $data);
}

function respond($data) {
  echo json_encode($data, JSON_UNESCAPED_UNICODE);
  exit;
}

function require_post() {
  if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(['success' => false, 'message' => 'Invalid method']);
  }
}

function require_auth() {
  if (empty($_SESSION['user_id'])) {
    respond(['success' => false, 'message' => 'Not authenticated']);
  }
}
