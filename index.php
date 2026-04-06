<?php
$pageTitle = 'Admin Dashboard';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../includes/db.php';
requireAdmin();

$totalOrders = fetchOne("SELECT COUNT(*) as c FROM orders")['c'];
$pendingOrders = fetchOne("SELECT COUNT(*) as c FROM orders WHERE status = 'pending'")['c'];
$processingOrders = fetchOne("SELECT COUNT(*) as c FROM orders WHERE status = 'processing'")['c'];
$completedOrders = fetchOne("SELECT COUNT(*) as c FROM orders WHERE status = 'completed'")['c'];
$totalUsers = fetchOne("SELECT COUNT(*) as c FROM users")['c'];
$totalRevenue = fetchOne("SELECT COALESCE(SUM(p.price), 0) as t FROM orders o JOIN products p ON o.product_id = p.id WHERE o.status = 'completed'")['t'];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Tacky Store</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Admin Navbar -->
    <nav class="navbar" style="background: rgba(11,7,19,0.95);">
        <div class="container navbar-inner">
            <a href="index.php" class="navbar-brand">
                <i class="fas fa-shield-alt"></i>
                <span>Tacky <span class="text-accent">Store</span> <small style="font-size:0.7rem; color:var(--warning);">ADMIN</small></span>
            </a>
            <div class="navbar-actions">
                <a href="index.php" class="btn btn-glass btn-sm" style="background:var(--glass);"><i class="fas fa-tachometer-alt"></i> แดชบอร์ด</a>
                <a href="orders.php" class="btn btn-glass btn-sm"><i class="fas fa-list"></i> รายการ</a>
                <a href="users.php" class="btn btn-glass btn-sm"><i class="fas fa-users"></i> สมาชิก</a>
                <a href="topup_manage.php" class="btn btn-glass btn-sm"><i class="fas fa-coins"></i> เติมพ้อย</a>
                <a href="../api/admin.php?action=logout" class="btn btn-danger btn-sm"><i class="fas fa-sign-out-alt"></i> ออก</a>
            </div>
        </div>
    </nav>

    <main>
        <div class="container section">
            <div class="page-header fade-in">
                <h1>🛡️ Admin Dashboard</h1>
                <p>ภาพรวมระบบ Tacky Store</p>
            </div>

            <!-- Stats -->
            <div class="stats-grid stagger" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
                <div class="stat-card">
                    <div class="stat-icon purple"><i class="fas fa-shopping-cart"></i></div>
                    <div class="stat-info"><h3><?= $totalOrders ?></h3><p>รายการทั้งหมด</p></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon yellow"><i class="fas fa-clock"></i></div>
                    <div class="stat-info"><h3><?= $pendingOrders ?></h3><p>รอดำเนินการ</p></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon blue"><i class="fas fa-cog"></i></div>
                    <div class="stat-info"><h3><?= $processingOrders ?></h3><p>กำลังดำเนินการ</p></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
                    <div class="stat-info"><h3><?= $completedOrders ?></h3><p>สำเร็จ</p></div>
                </div>
            </div>

            <div class="stats-grid stagger" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));">
                <div class="stat-card">
                    <div class="stat-icon purple"><i class="fas fa-users"></i></div>
                    <div class="stat-info"><h3><?= $totalUsers ?></h3><p>สมาชิกทั้งหมด</p></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green"><i class="fas fa-coins"></i></div>
                    <div class="stat-info"><h3><?= number_format($totalRevenue, 0) ?> ฿</h3><p>รายได้ (สำเร็จ)</p></div>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="glass-card mt-3 fade-in">
                <h3 class="mb-2">⚡ ลิงก์ด่วน</h3>
                <div class="gap-row">
                    <a href="orders.php" class="btn btn-primary"><i class="fas fa-list"></i> จัดการรายการ</a>
                    <a href="orders.php?status=pending" class="btn btn-secondary"><i class="fas fa-clock"></i> รอดำเนินการ (<?= $pendingOrders ?>)</a>
                    <a href="users.php" class="btn btn-secondary"><i class="fas fa-users"></i> ข้อมูลสมาชิก</a>
                    <a href="topup_manage.php" class="btn btn-secondary"><i class="fas fa-coins"></i> จัดการเติมพ้อย</a>
                    <a href="../index.php" target="_blank" class="btn btn-glass"><i class="fas fa-external-link-alt"></i> ดูเว็บไซต์</a>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
