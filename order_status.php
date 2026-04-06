<?php
$pageTitle = 'สถานะรายการ';
require_once 'includes/header.php';
requireLogin();
require_once 'includes/db.php';

$orderId = intval($_GET['id'] ?? 0);
$order = null;
$userOrders = [];

if ($orderId) {
    $order = fetchOne(
        "SELECT o.*, p.game_name, p.package_name, p.price, p.game_slug
         FROM orders o JOIN products p ON o.product_id = p.id
         WHERE o.id = ? AND o.user_id = ?",
        [$orderId, $_SESSION['user_id']]
    );
}

// Also get all user orders
$userOrders = fetchAll(
    "SELECT o.*, p.game_name, p.package_name, p.price
     FROM orders o JOIN products p ON o.product_id = p.id
     WHERE o.user_id = ?
     ORDER BY o.created_at DESC",
    [$_SESSION['user_id']]
);

$statusLabels = ['pending' => 'รอตรวจสอบ', 'processing' => 'กำลังดำเนินการ', 'completed' => 'สำเร็จ', 'cancelled' => 'ยกเลิก'];
?>

<div class="container section">
    <?php if ($order): ?>
    <!-- Single Order Detail -->
    <div class="order-card fade-in" style="margin-bottom: 40px;">
        <h1><i class="fas fa-clipboard-list"></i> สถานะรายการ #<?= $order['id'] ?></h1>

        <div class="order-summary">
            <div class="order-summary-row">
                <span class="label">รหัสรายการ</span>
                <span>#<?= $order['id'] ?></span>
            </div>
            <div class="order-summary-row">
                <span class="label">เกม</span>
                <span><?= htmlspecialchars($order['game_name']) ?></span>
            </div>
            <div class="order-summary-row">
                <span class="label">แพ็คเกจ</span>
                <span><?= htmlspecialchars($order['package_name']) ?></span>
            </div>
            <div class="order-summary-row">
                <span class="label">UID ผู้เล่น</span>
                <span><?= htmlspecialchars($order['game_uid']) ?></span>
            </div>
            <div class="order-summary-row">
                <span class="label">ราคา</span>
                <span><?= number_format($order['price'], 0) ?> ฿</span>
            </div>
            <div class="order-summary-row">
                <span class="label">สถานะ</span>
                <span id="statusBadge" class="badge badge-<?= $order['status'] ?>"><?= $statusLabels[$order['status']] ?></span>
            </div>
            <div class="order-summary-row">
                <span class="label">วันที่สั่ง</span>
                <span><?= date('d/m/Y H:i:s', strtotime($order['created_at'])) ?></span>
            </div>
            <?php if ($order['completed_at']): ?>
            <div class="order-summary-row">
                <span class="label">วันที่เสร็จ</span>
                <span class="text-success"><?= date('d/m/Y H:i:s', strtotime($order['completed_at'])) ?></span>
            </div>
            <?php endif; ?>
        </div>

        <!-- Status Timeline -->
        <h3 class="mb-2">📌 สถานะการดำเนินการ</h3>
        <div class="status-timeline">
            <?php
            $steps = [
                ['status' => 'pending', 'icon' => 'fa-clock', 'title' => 'รอตรวจสอบ', 'desc' => 'รายการของคุณอยู่ระหว่างรอการตรวจสอบ'],
                ['status' => 'processing', 'icon' => 'fa-cog', 'title' => 'กำลังดำเนินการ', 'desc' => 'กำลังดำเนินการเติมเกมของคุณ'],
                ['status' => 'completed', 'icon' => 'fa-check', 'title' => 'สำเร็จ', 'desc' => 'เติมเกมสำเร็จ! ตรวจสอบในเกมได้เลย'],
            ];
            $statusOrder = ['pending' => 0, 'processing' => 1, 'completed' => 2];
            $currentIdx = $statusOrder[$order['status']] ?? 0;

            foreach ($steps as $i => $step):
                $class = '';
                if ($i < $currentIdx) $class = 'done';
                elseif ($i === $currentIdx) $class = 'active';
            ?>
            <div class="timeline-step <?= $class ?>">
                <div class="timeline-icon"><i class="fas <?= $step['icon'] ?>"></i></div>
                <div class="timeline-content">
                    <h4><?= $step['title'] ?></h4>
                    <p><?= $step['desc'] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if ($order['status'] === 'pending' || $order['status'] === 'processing'): ?>
        <div class="glass-card text-center mt-3">
            <i class="fas fa-hourglass-half" style="font-size: 2rem; color: var(--warning); margin-bottom: 10px;"></i>
            <h3>กรุณารอสักครู่...</h3>
            <p class="text-muted">ระบบจะอัพเดตสถานะอัตโนมัติทุก 10 วินาที</p>
            <div class="loading mt-1"><span class="spinner"></span> กำลังตรวจสอบสถานะ...</div>
        </div>
        <?php endif; ?>

        <?php if ($order['status'] === 'completed'): ?>
        <div class="glass-card text-center mt-3" style="border-color: var(--success);">
            <i class="fas fa-check-circle" style="font-size: 2.5rem; color: var(--success); margin-bottom: 10px;"></i>
            <h3 class="text-success">🎉 เติมเกมสำเร็จ!</h3>
            <p class="text-muted">ไอเทมได้ถูกส่งไปยังบัญชีของคุณแล้ว กรุณาตรวจสอบในเกม</p>
        </div>
        <?php endif; ?>
    </div>

    <script>document.addEventListener('DOMContentLoaded', () => App.Status.initPolling(<?= $orderId ?>));</script>
    <?php endif; ?>

    <!-- All Orders -->
    <div class="fade-in">
        <h2 class="mb-2">📋 รายการทั้งหมดของฉัน</h2>
        <?php if (empty($userOrders)): ?>
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <h3>ยังไม่มีรายการ</h3>
            <p>คุณยังไม่มีรายการสั่งซื้อ</p>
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
                        <th>UID</th>
                        <th>ราคา</th>
                        <th>สถานะ</th>
                        <th>วันที่</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($userOrders as $o): ?>
                    <tr>
                        <td>#<?= $o['id'] ?></td>
                        <td><?= htmlspecialchars($o['game_name']) ?></td>
                        <td><?= htmlspecialchars($o['package_name']) ?></td>
                        <td><?= htmlspecialchars($o['game_uid']) ?></td>
                        <td><?= number_format($o['price'], 0) ?> ฿</td>
                        <td><span class="badge badge-<?= $o['status'] ?>"><?= $statusLabels[$o['status']] ?></span></td>
                        <td><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></td>
                        <td>
                            <a href="order_status.php?id=<?= $o['id'] ?>" class="btn btn-glass btn-sm">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
