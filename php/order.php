<?php
require_once 'helpers.php';
require_once 'db.php';
require_auth();
require_post();
$data = input_json();

// data expected: cart (array), total, address
$cart = $data['cart'] ?? [];
$total = $data['total'] ?? 0;
$address = $data['address'] ?? '';

if (empty($cart) || !$address) {
  respond(['success' => false, 'message' => 'Cart or address missing']);
}

$pdo->beginTransaction();
try {
  $stmt = $pdo->prepare('INSERT INTO orders (user_id, total, address, created_at) VALUES (:uid,:total,:addr,NOW())');
  $stmt->execute(['uid'=>$_SESSION['user_id'],'total'=>$total,'addr'=>$address]);
  $orderId = $pdo->lastInsertId();

  $stmtItem = $pdo->prepare('INSERT INTO order_items (order_id, item_name, qty, price) VALUES (:oid,:name,:qty,:price)');
  foreach ($cart as $it) {
    $stmtItem->execute(['oid'=>$orderId,'name'=>$it['name'],'qty'=>$it['qty'],'price'=>$it['price']]);
  }
  $pdo->commit();
  respond(['success' => true, 'message' => 'Order placed', 'order_id' => $orderId]);
} catch (Exception $e) {
  $pdo->rollBack();
  respond(['success' => false, 'message' => 'Could not place order']);
}
