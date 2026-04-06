<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth_check.php';
$user = currentUser();
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Tacky Store - เว็บเติมเกมออนไลน์ สะดวก รวดเร็ว ปลอดภัย เติม Free Fire, RoV, PUBG ราคาถูก">
    <title><?= isset($pageTitle) ? $pageTitle . ' | ' : '' ?>Tacky Store - เว็บเติมเกมออนไลน์</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar" id="navbar">
        <div class="container navbar-inner">
            <a href="index.php" class="navbar-brand">
                <i class="fas fa-gamepad"></i>
                <span>Tacky <span class="text-accent">Store</span></span>
            </a>
            <ul class="navbar-menu" id="navMenu">
                <li><a href="index.php" class="<?= $currentPage === 'index' ? 'active' : '' ?>"><i class="fas fa-home"></i> หน้าแรก</a></li>
                <li><a href="products.php" class="<?= $currentPage === 'products' ? 'active' : '' ?>"><i class="fas fa-shopping-bag"></i> เติมเกม</a></li>
                <?php if (isLoggedIn()): ?>
                <li><a href="dashboard.php" class="<?= $currentPage === 'dashboard' ? 'active' : '' ?>"><i class="fas fa-tachometer-alt"></i> แดชบอร์ด</a></li>
                <li><a href="topup.php" class="<?= $currentPage === 'topup' ? 'active' : '' ?>"><i class="fas fa-coins"></i> เติมพ้อย</a></li>
                <li><a href="order_status.php" class="<?= $currentPage === 'order_status' ? 'active' : '' ?>"><i class="fas fa-clipboard-list"></i> ตรวจสอบสถานะ</a></li>
                <?php endif; ?>
            </ul>
            <div class="navbar-actions">
                <?php if (isLoggedIn()): ?>
                <div class="user-dropdown" id="userDropdown">
                    <a href="topup.php" class="btn btn-glass" style="border-color: var(--warning); color: var(--warning);" title="พ้อยของคุณ">
                        <i class="fas fa-coins"></i> <?= number_format($user['balance'], 0) ?> P
                    </a>
                    <button class="btn btn-glass" onclick="App.UI.toggleDropdown()">
                        <i class="fas fa-user-circle"></i> <?= htmlspecialchars($user['username']) ?>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="dropdown-menu" id="dropdownMenu">
                        <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> แดชบอร์ด</a>
                        <a href="topup.php"><i class="fas fa-coins"></i> เติมพ้อย <span class="badge badge-processing" style="margin-left:6px;"><?= number_format($user['balance'], 0) ?> P</span></a>
                        <a href="order_status.php"><i class="fas fa-clipboard-list"></i> รายการของฉัน</a>
                        <div class="dropdown-divider"></div>
                        <a href="api/auth.php?action=logout" class="text-danger"><i class="fas fa-sign-out-alt"></i> ออกจากระบบ</a>
                    </div>
                </div>
                <?php else: ?>
                <a href="login.php" class="btn btn-glass"><i class="fas fa-sign-in-alt"></i> เข้าสู่ระบบ</a>
                <a href="register.php" class="btn btn-primary"><i class="fas fa-user-plus"></i> สมัครสมาชิก</a>
                <?php endif; ?>
                <button class="navbar-toggle" id="navToggle" onclick="App.UI.toggleNav()">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </nav>
    <!-- Toast Container -->
    <div class="toast-container" id="toastContainer"></div>
    <main>
