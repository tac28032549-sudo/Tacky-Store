<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_check.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Create order
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'กรุณาเข้าสู่ระบบก่อน']);
        exit;
    }
    $product_id = intval($_POST['product_id'] ?? 0);
    $game_uid = trim($_POST['game_uid'] ?? '');

    if (!$product_id || !$game_uid) {
        echo json_encode(['success' => false, 'message' => 'กรุณากรอกข้อมูลให้ครบ']);
        exit;
    }
    $product = fetchOne("SELECT * FROM products WHERE id = ?", [$product_id]);
    if (!$product) {
        echo json_encode(['success' => false, 'message' => 'ไม่พบสินค้านี้']);
        exit;
    }

    // ตรวจสอบพ้อยเพียงพอ
    $user = fetchOne("SELECT balance FROM users WHERE id = ?", [$_SESSION['user_id']]);
    if ($user['balance'] < $product['price']) {
        echo json_encode(['success' => false, 'message' => 'พ้อยไม่เพียงพอ กรุณาเติมพ้อยก่อน (ต้องการ ' . number_format($product['price'], 0) . ' มี ' . number_format($user['balance'], 0) . ')']);
        exit;
    }

    // หักพ้อย
    query("UPDATE users SET balance = balance - ? WHERE id = ? AND balance >= ?", [$product['price'], $_SESSION['user_id'], $product['price']]);

    $orderId = insertId(
        "INSERT INTO orders (user_id, product_id, game_uid, status) VALUES (?, ?, ?, 'pending')",
        [$_SESSION['user_id'], $product_id, $game_uid]
    );
    echo json_encode(['success' => true, 'order_id' => $orderId, 'message' => 'สั่งซื้อสำเร็จ หัก ' . number_format($product['price'], 0) . ' Points']);

} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Get order status
    $id = intval($_GET['id'] ?? 0);
    if (!$id) {
        echo json_encode(['success' => false, 'message' => 'ไม่พบรายการ']);
        exit;
    }
    $order = fetchOne(
        "SELECT o.*, p.game_name, p.package_name, p.price, p.game_slug
         FROM orders o JOIN products p ON o.product_id = p.id WHERE o.id = ?",
        [$id]
    );
    if (!$order) {
        echo json_encode(['success' => false, 'message' => 'ไม่พบรายการ']);
        exit;
    }
    echo json_encode(['success' => true, 'order' => $order]);
}
