<?php
require_once __DIR__ . '/../includes/db.php';
header('Content-Type: application/json; charset=utf-8');

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'register':
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!$username || !$email || !$password) {
            echo json_encode(['success' => false, 'message' => 'กรุณากรอกข้อมูลให้ครบ']);
            exit;
        }
        if (strlen($password) < 6) {
            echo json_encode(['success' => false, 'message' => 'รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร']);
            exit;
        }
        $exists = fetchOne("SELECT id FROM users WHERE username = ? OR email = ?", [$username, $email]);
        if ($exists) {
            echo json_encode(['success' => false, 'message' => 'ชื่อผู้ใช้หรืออีเมลนี้มีอยู่แล้ว']);
            exit;
        }
        $hash = password_hash($password, PASSWORD_DEFAULT);
        insertId("INSERT INTO users (username, email, password) VALUES (?, ?, ?)", [$username, $email, $hash]);
        echo json_encode(['success' => true, 'message' => 'สมัครสมาชิกสำเร็จ']);
        break;

    case 'login':
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!$username || !$password) {
            echo json_encode(['success' => false, 'message' => 'กรุณากรอกข้อมูลให้ครบ']);
            exit;
        }
        $user = fetchOne("SELECT * FROM users WHERE username = ? OR email = ?", [$username, $username]);
        if (!$user || !password_verify($password, $user['password'])) {
            echo json_encode(['success' => false, 'message' => 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง']);
            exit;
        }
        $_SESSION['user_id'] = $user['id'];
        echo json_encode(['success' => true, 'message' => 'เข้าสู่ระบบสำเร็จ']);
        break;

    case 'logout':
        session_destroy();
        header('Location: ../index.php');
        exit;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
