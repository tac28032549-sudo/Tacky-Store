<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_check.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid method']);
    exit;
}

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'กรุณาเข้าสู่ระบบก่อน']);
    exit;
}

$amount = floatval($_POST['amount'] ?? 0);
$payment_method = trim($_POST['payment_method'] ?? '');
$bank_name = trim($_POST['bank_name'] ?? '');
$slip_note = trim($_POST['slip_note'] ?? '');

$validMethods = ['promptpay', 'bank', 'truewallet'];
if ($amount < 50 || !in_array($payment_method, $validMethods)) {
    echo json_encode(['success' => false, 'message' => 'ข้อมูลไม่ถูกต้อง จำนวนเงินขั้นต่ำ 50 บาท']);
    exit;
}

// ตรวจสอบว่าเลือกธนาคารเมื่อเป็น bank
if ($payment_method === 'bank' && !in_array($bank_name, ['ktb', 'scb'])) {
    echo json_encode(['success' => false, 'message' => 'กรุณาเลือกธนาคารที่โอนเงินเข้า']);
    exit;
}

// Upload slip
$slipFileName = null;
if (isset($_FILES['slip_image']) && $_FILES['slip_image']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['slip_image'];
    
    // Validate file type
    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/jpg'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mimeType, $allowedTypes)) {
        echo json_encode(['success' => false, 'message' => 'รองรับเฉพาะไฟล์ภาพ JPG, PNG, WEBP']);
        exit;
    }
    
    // Validate file size (5MB)
    if ($file['size'] > 5 * 1024 * 1024) {
        echo json_encode(['success' => false, 'message' => 'ไฟล์ใหญ่เกินไป (สูงสุด 5MB)']);
        exit;
    }
    
    // Generate unique filename
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $slipFileName = 'slip_' . time() . '_' . $_SESSION['user_id'] . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $uploadDir = __DIR__ . '/../uploads/slips/';
    
    if (!move_uploaded_file($file['tmp_name'], $uploadDir . $slipFileName)) {
        echo json_encode(['success' => false, 'message' => 'อัพโหลดสลิปไม่สำเร็จ กรุณาลองอีกครั้ง']);
        exit;
    }
} else {
    echo json_encode(['success' => false, 'message' => 'กรุณาแนบสลิปการโอนเงิน']);
    exit;
}

$id = insertId(
    "INSERT INTO topup_requests (user_id, amount, payment_method, bank_name, slip_note, slip_image) VALUES (?, ?, ?, ?, ?, ?)",
    [$_SESSION['user_id'], $amount, $payment_method, $bank_name ?: null, $slip_note ?: null, $slipFileName]
);

echo json_encode(['success' => true, 'message' => 'ส่งสลิปสำเร็จ', 'request_id' => $id]);
