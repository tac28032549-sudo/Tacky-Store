<?php
$pageTitle = 'จัดการรายการ';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../includes/db.php';
requireAdmin();

$filterStatus = $_GET['status'] ?? 'all';
$where = '';
$params = [];
if ($filterStatus !== 'all' && in_array($filterStatus, ['pending', 'processing', 'completed', 'cancelled'])) {
    $where = "WHERE o.status = ?";
    $params = [$filterStatus];
}

$orders = fetchAll(
    "SELECT o.*, u.username, u.email, p.game_name, p.package_name, p.price, p.game_slug
     FROM orders o
     JOIN users u ON o.user_id = u.id
     JOIN products p ON o.product_id = p.id
     {$where}
     ORDER BY o.created_at DESC",
    $params
);

$statusLabels = ['pending' => 'รอตรวจสอบ', 'processing' => 'กำลังดำเนินการ', 'completed' => 'สำเร็จ', 'cancelled' => 'ยกเลิก'];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการรายการ | Admin Tacky Store</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="toast-container" id="toastContainer"></div>

    <!-- Admin Navbar -->
    <nav class="navbar" style="background: rgba(11,7,19,0.95);">
        <div class="container navbar-inner">
            <a href="index.php" class="navbar-brand">
                <i class="fas fa-shield-alt"></i>
                <span>Tacky <span class="text-accent">Store</span> <small style="font-size:0.7rem; color:var(--warning);">ADMIN</small></span>
            </a>
            <div class="navbar-actions">
                <a href="index.php" class="btn btn-glass btn-sm"><i class="fas fa-tachometer-alt"></i> แดชบอร์ด</a>
                <a href="orders.php" class="btn btn-glass btn-sm" style="background:var(--glass);"><i class="fas fa-list"></i> รายการ</a>
                <a href="users.php" class="btn btn-glass btn-sm"><i class="fas fa-users"></i> สมาชิก</a>
                <a href="topup_manage.php" class="btn btn-glass btn-sm"><i class="fas fa-coins"></i> เติมพ้อย</a>
                <a href="../api/admin.php?action=logout" class="btn btn-danger btn-sm"><i class="fas fa-sign-out-alt"></i> ออก</a>
            </div>
        </div>
    </nav>

    <main>
        <div class="container section">
            <div class="page-header fade-in">
                <h1>📋 จัดการรายการสั่งซื้อ</h1>
                <p>ดูและอัพเดตสถานะรายการสั่งซื้อของลูกค้า</p>
            </div>

            <!-- Filters -->
            <div class="game-tabs mb-3 fade-in">
                <a href="orders.php" class="game-tab <?= $filterStatus === 'all' ? 'active' : '' ?>">📦 ทั้งหมด</a>
                <a href="orders.php?status=pending" class="game-tab <?= $filterStatus === 'pending' ? 'active' : '' ?>">⏳ รอดำเนินการ</a>
                <a href="orders.php?status=processing" class="game-tab <?= $filterStatus === 'processing' ? 'active' : '' ?>">🔄 กำลังดำเนินการ</a>
                <a href="orders.php?status=completed" class="game-tab <?= $filterStatus === 'completed' ? 'active' : '' ?>">✅ สำเร็จ</a>
                <a href="orders.php?status=cancelled" class="game-tab <?= $filterStatus === 'cancelled' ? 'active' : '' ?>">❌ ยกเลิก</a>
            </div>

            <?php if (empty($orders)): ?>
            <div class="empty-state fade-in">
                <i class="fas fa-inbox"></i>
                <h3>ไม่มีรายการ</h3>
                <p>ไม่พบรายการที่ตรงกับตัวกรอง</p>
            </div>
            <?php else: ?>
            <div class="table-wrap fade-in">
                <table>
                    <thead>
                        <tr>
                            <th>รหัส</th>
                            <th>ผู้สั่ง</th>
                            <th>เกม</th>
                            <th>แพ็คเกจ</th>
                            <th>UID</th>
                            <th>ราคา</th>
                            <th>สถานะ</th>
                            <th>วันที่</th>
                            <th>จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $o): ?>
                        <tr data-status="<?= $o['status'] ?>">
                            <td><strong>#<?= $o['id'] ?></strong></td>
                            <td>
                                <div><?= htmlspecialchars($o['username']) ?></div>
                                <small class="text-muted"><?= htmlspecialchars($o['email']) ?></small>
                            </td>
                            <td><?= htmlspecialchars($o['game_name']) ?></td>
                            <td><?= htmlspecialchars($o['package_name']) ?></td>
                            <td><code style="background:var(--glass); padding:2px 8px; border-radius:4px;"><?= htmlspecialchars($o['game_uid']) ?></code></td>
                            <td><strong><?= number_format($o['price'], 0) ?> ฿</strong></td>
                            <td><span class="badge badge-<?= $o['status'] ?>"><?= $statusLabels[$o['status']] ?></span></td>
                            <td><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></td>
                            <td>
                                <?php if ($o['status'] === 'pending'): ?>
                                <div class="gap-row" style="gap:6px;">
                                    <button onclick="updateStatus(<?= $o['id'] ?>, 'processing')" class="btn btn-glass btn-sm" title="เริ่มดำเนินการ">
                                        <i class="fas fa-play"></i>
                                    </button>
                                    <button onclick="updateStatus(<?= $o['id'] ?>, 'completed')" class="btn btn-success btn-sm" title="ทำรายการเสร็จ">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button onclick="updateStatus(<?= $o['id'] ?>, 'cancelled')" class="btn btn-danger btn-sm" title="ยกเลิก">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                <?php elseif ($o['status'] === 'processing'): ?>
                                <div class="gap-row" style="gap:6px;">
                                    <button onclick="updateStatus(<?= $o['id'] ?>, 'completed')" class="btn btn-success btn-sm" title="ทำรายการเสร็จ">
                                        <i class="fas fa-check"></i> เสร็จสิ้น
                                    </button>
                                    <button onclick="updateStatus(<?= $o['id'] ?>, 'cancelled')" class="btn btn-danger btn-sm" title="ยกเลิก">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                <?php else: ?>
                                <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Confirm Modal -->
    <div id="confirmModal" style="display:none; position:fixed; inset:0; z-index:9999; background:rgba(0,0,0,0.7); backdrop-filter:blur(5px); align-items:center; justify-content:center;">
        <div style="background:var(--bg-card); border:1px solid var(--border-light); border-radius:var(--radius-lg); padding:32px; max-width:400px; width:90%; text-align:center; box-shadow:var(--shadow-lg);">
            <i class="fas fa-question-circle" style="font-size:3rem; color:var(--primary-light); margin-bottom:16px;"></i>
            <h3 id="confirmTitle" style="margin-bottom:8px;">ยืนยัน</h3>
            <p id="confirmMessage" style="color:var(--text-muted); margin-bottom:24px;"></p>
            <div style="display:flex; gap:10px; justify-content:center;">
                <button onclick="confirmAction(false)" class="btn btn-glass">ยกเลิก</button>
                <button id="confirmBtn" onclick="confirmAction(true)" class="btn btn-primary">ยืนยัน</button>
            </div>
        </div>
    </div>

    <script>
        function toast(msg, type) {
            const c = document.getElementById('toastContainer');
            if (!c) return;
            const icons = { success: 'fa-check-circle', error: 'fa-times-circle', info: 'fa-info-circle' };
            const t = document.createElement('div');
            t.className = 'toast toast-' + type;
            t.innerHTML = '<i class="fas ' + (icons[type] || icons.info) + ' toast-icon"></i><span>' + msg + '</span>';
            c.appendChild(t);
            setTimeout(function() { t.classList.add('toast-out'); setTimeout(function() { t.remove(); }, 300); }, 3500);
        }

        var pendingResolve = null;

        function showConfirm(title, message) {
            return new Promise(function(resolve) {
                pendingResolve = resolve;
                document.getElementById('confirmTitle').textContent = title;
                document.getElementById('confirmMessage').textContent = message;
                document.getElementById('confirmModal').style.display = 'flex';
            });
        }

        function confirmAction(yes) {
            document.getElementById('confirmModal').style.display = 'none';
            if (pendingResolve) {
                pendingResolve(yes);
                pendingResolve = null;
            }
        }

        async function updateStatus(orderId, status) {
            var labels = { processing: 'เริ่มดำเนินการ', completed: 'ทำรายการเสร็จสิ้น', cancelled: 'ยกเลิกรายการ' };
            var confirmed = await showConfirm('ยืนยันการดำเนินการ', (labels[status] || '') + ' รายการ #' + orderId + ' ?');
            if (!confirmed) return;

            try {
                var data = new FormData();
                data.append('order_id', orderId);
                data.append('status', status);

                var apiUrl = window.location.pathname.replace(/admin\/orders\.php.*/, 'api/admin.php?action=update_status');
                var res = await fetch(apiUrl, { method: 'POST', body: data });
                var text = await res.text();

                try {
                    var json = JSON.parse(text);
                } catch(e) {
                    console.error('API response:', text);
                    toast('เกิดข้อผิดพลาด: API ตอบกลับไม่ถูกต้อง', 'error');
                    return;
                }

                if (json.success) {
                    toast('อัพเดตสถานะสำเร็จ!', 'success');
                    setTimeout(function() { location.reload(); }, 800);
                } else {
                    toast(json.message || 'ไม่สามารถอัพเดตได้', 'error');
                }
            } catch(e) {
                console.error('updateStatus error:', e);
                toast('เกิดข้อผิดพลาด: ' + e.message, 'error');
            }
        }
    </script>
</body>
</html>
