<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_check.php';
header('Content-Type: application/json; charset=utf-8');

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'login':
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!$username || !$password) {
            echo json_encode(['success' => false, 'message' => 'กรุณากรอกข้อมูลให้ครบ']);
            exit;
        }
        $admin = fetchOne("SELECT * FROM admins WHERE username = ?", [$username]);
        if (!$admin || !password_verify($password, $admin['password'])) {
            echo json_encode(['success' => false, 'message' => 'ข้อมูลเข้าสู่ระบบไม่ถูกต้อง']);
            exit;
        }
        $_SESSION['admin_id'] = $admin['id'];
        echo json_encode(['success' => true, 'message' => 'เข้าสู่ระบบสำเร็จ']);
        break;

    case 'logout':
        unset($_SESSION['admin_id']);
        header('Location: ../admin/login.php');
        exit;

    case 'update_status':
        if (!isAdmin()) {
            echo json_encode(['success' => false, 'message' => 'ไม่มีสิทธิ์']);
            exit;
        }
        $order_id = intval($_POST['order_id'] ?? 0);
        $status = $_POST['status'] ?? '';
        $valid = ['pending', 'processing', 'completed', 'cancelled'];

        if (!$order_id || !in_array($status, $valid)) {
            echo json_encode(['success' => false, 'message' => 'ข้อมูลไม่ถูกต้อง']);
            exit;
        }
        $completed = ($status === 'completed') ? ', completed_at = NOW()' : '';
        query("UPDATE orders SET status = ?{$completed} WHERE id = ?", [$status, $order_id]);
        echo json_encode(['success' => true, 'message' => 'อัพเดตสถานะสำเร็จ']);
        break;

    case 'get_orders':
        if (!isAdmin()) {
            echo json_encode(['success' => false, 'message' => 'ไม่มีสิทธิ์']);
            exit;
        }
        $orders = fetchAll(
            "SELECT o.*, u.username, p.game_name, p.package_name, p.price
             FROM orders o
             JOIN users u ON o.user_id = u.id
             JOIN products p ON o.product_id = p.id
             ORDER BY o.created_at DESC"
        );
        echo json_encode(['success' => true, 'orders' => $orders]);
        break;

    case 'add_points':
        if (!isAdmin()) {
            echo json_encode(['success' => false, 'message' => 'ไม่มีสิทธิ์']);
            exit;
        }
        $user_id = intval($_POST['user_id'] ?? 0);
        $points = floatval($_POST['points'] ?? 0);
        if (!$user_id || $points <= 0) {
            echo json_encode(['success' => false, 'message' => 'ข้อมูลไม่ถูกต้อง']);
            exit;
        }
        query("UPDATE users SET balance = balance + ? WHERE id = ?", [$points, $user_id]);
        $newBalance = fetchOne("SELECT balance FROM users WHERE id = ?", [$user_id])['balance'];
        echo json_encode(['success' => true, 'message' => 'เติมพ้อยสำเร็จ', 'new_balance' => $newBalance]);
        break;

    case 'manage_topup':
        if (!isAdmin()) {
            echo json_encode(['success' => false, 'message' => 'ไม่มีสิทธิ์']);
            exit;
        }
        $request_id = intval($_POST['request_id'] ?? 0);
        $action_type = $_POST['action_type'] ?? '';

        if (!$request_id || !in_array($action_type, ['approve', 'reject'])) {
            echo json_encode(['success' => false, 'message' => 'ข้อมูลไม่ถูกต้อง']);
            exit;
        }

        $req = fetchOne("SELECT * FROM topup_requests WHERE id = ? AND status = 'pending'", [$request_id]);
        if (!$req) {
            echo json_encode(['success' => false, 'message' => 'ไม่พบรายการหรือดำเนินการแล้ว']);
            exit;
        }

        if ($action_type === 'approve') {
            // คำนวณโบนัส
            $bonuses = [50 => 0, 100 => 5, 200 => 15, 500 => 50, 1000 => 120, 2000 => 300];
            $bonus = $bonuses[intval($req['amount'])] ?? 0;
            $totalPoints = $req['amount'] + $bonus;

            query("UPDATE users SET balance = balance + ? WHERE id = ?", [$totalPoints, $req['user_id']]);
            query("UPDATE topup_requests SET status = 'approved', approved_at = NOW() WHERE id = ?", [$request_id]);
            echo json_encode(['success' => true, 'message' => 'อนุมัติแล้ว เติม ' . number_format($totalPoints, 0) . ' Points']);
        } else {
            query("UPDATE topup_requests SET status = 'rejected' WHERE id = ?", [$request_id]);
            echo json_encode(['success' => true, 'message' => 'ปฏิเสธรายการแล้ว']);
        }
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
