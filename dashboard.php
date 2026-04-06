<?php
$pageTitle = 'แดชบอร์ด';
require_once 'includes/header.php';
requireLogin();
require_once 'includes/db.php';

$user = currentUser();
$totalOrders = fetchOne("SELECT COUNT(*) as c FROM orders WHERE user_id = ?", [$user['id']])['c'];
$pendingOrders = fetchOne("SELECT COUNT(*) as c FROM orders WHERE user_id = ? AND status = 'pending'", [$user['id']])['c'];
$completedOrders = fetchOne("SELECT COUNT(*) as c FROM orders WHERE user_id = ? AND status = 'completed'", [$user['id']])['c'];
$recentOrders = fetchAll(
    "SELECT o.*, p.game_name, p.package_name, p.price
     FROM orders o JOIN products p ON o.product_id = p.id
     WHERE o.user_id = ?
     ORDER BY o.created_at DESC LIMIT 10",
    [$user['id']]
);
?>

<div class="container section">
    <!-- Welcome -->
    <div class="page-header fade-in">
        <h1>👋 สวัสดี, <?= htmlspecialchars($user['username']) ?></h1>
        <p>ยินดีต้อนรับกลับ! นี่คือภาพรวมของคุณ</p>
    </div>

    <!-- Stats -->
    <div class="stats-grid stagger" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
        <div class="stat-card" style="border-color: var(--warning);">
            <div class="stat-icon yellow"><i class="fas fa-coins"></i></div>
            <div class="stat-info">
                <h3><?= number_format($user['balance'], 0) ?></h3>
                <p>พ้อยคงเหลือ</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon purple"><i class="fas fa-shopping-cart"></i></div>
            <div class="stat-info">
                <h3><?= $totalOrders ?></h3>
                <p>รายการทั้งหมด</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon blue"><i class="fas fa-clock"></i></div>
            <div class="stat-info">
                <h3><?= $pendingOrders ?></h3>
                <p>รอดำเนินการ</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
            <div class="stat-info">
                <h3><?= $completedOrders ?></h3>
                <p>สำเร็จ</p>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="glass-card mb-3 fade-in">
        <h3 class="mb-2">⚡ เมนูด่วน</h3>
        <div class="gap-row">
            <a href="topup.php" class="btn btn-primary"><i class="fas fa-coins"></i> เติมพ้อย</a>
            <a href="products.php?game=freefire" class="btn btn-secondary"><i class="fas fa-fire"></i> Free Fire</a>
            <a href="products.php?game=rov" class="btn btn-secondary"><i class="fas fa-gamepad"></i> RoV</a>
            <a href="products.php?game=pubg" class="btn btn-secondary"><i class="fas fa-crosshairs"></i> PUBG</a>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="fade-in">
        <h3 class="mb-2">📋 รายการสั่งซื้อล่าสุด</h3>
        <?php if (empty($recentOrders)): ?>
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <h3>ยังไม่มีรายการ</h3>
            <p>คุณยังไม่มีรายการสั่งซื้อ เริ่มเติมเกมตอนนี้เลย!</p>
            <a href="products.php" class="btn btn-primary"><i class="fas fa-shopping-bag"></i> เติมเกมเลย</a>
        </div>
        <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>เกม</th>
                        <th>แพ็คเกจ</th>
                        <th>ราคา</th>
                        <th>สถานะ</th>
                        <th>วันที่</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentOrders as $o): ?>
                    <tr>
                        <td>#<?= $o['id'] ?></td>
                        <td><?= htmlspecialchars($o['game_name']) ?></td>
                        <td><?= htmlspecialchars($o['package_name']) ?></td>
                        <td><?= number_format($o['price'], 0) ?> P</td>
                        <td>
                            <?php
                            $statusLabels = ['pending' => 'รอตรวจสอบ', 'processing' => 'กำลังดำเนินการ', 'completed' => 'สำเร็จ', 'cancelled' => 'ยกเลิก'];
                            ?>
                            <span class="badge badge-<?= $o['status'] ?>"><?= $statusLabels[$o['status']] ?></span>
                        </td>
                        <td><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></td>
                        <td><a href="order_status.php?id=<?= $o['id'] ?>" class="btn btn-glass btn-sm">ดูสถานะ</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
