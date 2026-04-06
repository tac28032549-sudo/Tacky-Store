<?php
$pageTitle = 'จัดการเติมพ้อย';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../includes/db.php';
requireAdmin();

$filterStatus = $_GET['status'] ?? 'all';
$where = '';
$params = [];
if ($filterStatus !== 'all' && in_array($filterStatus, ['pending', 'approved', 'rejected'])) {
    $where = "WHERE tr.status = ?";
    $params = [$filterStatus];
}

$requests = fetchAll(
    "SELECT tr.*, u.username, u.email, u.balance
     FROM topup_requests tr
     JOIN users u ON tr.user_id = u.id
     {$where}
     ORDER BY tr.created_at DESC",
    $params
);

$statusLabels = ['pending' => 'รอตรวจสอบ', 'approved' => 'อนุมัติ', 'rejected' => 'ปฏิเสธ'];
$statusBadge = ['pending' => 'badge-pending', 'approved' => 'badge-completed', 'rejected' => 'badge-cancelled'];
$methodLabels = ['promptpay' => 'พร้อมเพย์', 'bank' => 'โอนธนาคาร', 'truewallet' => 'TrueMoney'];
$bankLabels = ['ktb' => 'กรุงไทย', 'scb' => 'ไทยพาณิชย์'];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการเติมพ้อย | Admin Tacky Store</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="toast-container" id="toastContainer"></div>

    <nav class="navbar" style="background: rgba(11,7,19,0.95);">
        <div class="container navbar-inner">
            <a href="index.php" class="navbar-brand">
                <i class="fas fa-shield-alt"></i>
                <span>Tacky <span class="text-accent">Store</span> <small style="font-size:0.7rem; color:var(--warning);">ADMIN</small></span>
            </a>
            <div class="navbar-actions">
                <a href="index.php" class="btn btn-glass btn-sm"><i class="fas fa-tachometer-alt"></i> แดชบอร์ด</a>
                <a href="orders.php" class="btn btn-glass btn-sm"><i class="fas fa-list"></i> รายการ</a>
                <a href="users.php" class="btn btn-glass btn-sm"><i class="fas fa-users"></i> สมาชิก</a>
                <a href="topup_manage.php" class="btn btn-glass btn-sm" style="background:var(--glass);"><i class="fas fa-coins"></i> เติมพ้อย</a>
                <a href="../api/admin.php?action=logout" class="btn btn-danger btn-sm"><i class="fas fa-sign-out-alt"></i> ออก</a>
            </div>
        </div>
    </nav>

    <main>
        <div class="container section">
            <div class="page-header fade-in">
                <h1>💰 จัดการรายการเติมพ้อย</h1>
                <p>อนุมัติหรือปฏิเสธรายการแจ้งชำระเงินเพื่อเติมพ้อยให้ลูกค้า</p>
            </div>

            <!-- Filters -->
            <div class="game-tabs mb-3 fade-in">
                <a href="topup_manage.php" class="game-tab <?= $filterStatus === 'all' ? 'active' : '' ?>">📦 ทั้งหมด</a>
                <a href="topup_manage.php?status=pending" class="game-tab <?= $filterStatus === 'pending' ? 'active' : '' ?>">⏳ รอตรวจสอบ</a>
                <a href="topup_manage.php?status=approved" class="game-tab <?= $filterStatus === 'approved' ? 'active' : '' ?>">✅ อนุมัติ</a>
                <a href="topup_manage.php?status=rejected" class="game-tab <?= $filterStatus === 'rejected' ? 'active' : '' ?>">❌ ปฏิเสธ</a>
            </div>

            <?php if (empty($requests)): ?>
            <div class="empty-state fade-in">
                <i class="fas fa-inbox"></i>
                <h3>ไม่มีรายการ</h3>
            </div>
            <?php else: ?>
            <div class="table-wrap fade-in">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>ผู้ใช้</th>
                            <th>จำนวน</th>
                            <th>ช่องทาง</th>
                            <th>สลิป</th>
                            <th>พ้อยปัจจุบัน</th>
                            <th>สถานะ</th>
                            <th>วันที่</th>
                            <th>จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($requests as $r): ?>
                        <tr>
                            <td><strong>#<?= $r['id'] ?></strong></td>
                            <td>
                                <div><?= htmlspecialchars($r['username']) ?></div>
                                <small class="text-muted"><?= htmlspecialchars($r['email']) ?></small>
                            </td>
                            <td><strong style="color:var(--warning);"><?= number_format($r['amount'], 0) ?> ฿</strong></td>
                            <td>
                                <?= $methodLabels[$r['payment_method']] ?? $r['payment_method'] ?>
                                <?php if ($r['bank_name']): ?>
                                <br><small style="color: var(--primary-light);"><?= $bankLabels[$r['bank_name']] ?? $r['bank_name'] ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($r['slip_image']): ?>
                                <button onclick="viewSlip('../uploads/slips/<?= htmlspecialchars($r['slip_image']) ?>')" class="btn btn-glass btn-sm" style="border-color: var(--primary);">
                                    <i class="fas fa-image"></i> ดูสลิป
                                </button>
                                <?php else: ?>
                                <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td><i class="fas fa-coins" style="color:var(--warning);"></i> <?= number_format($r['balance'], 0) ?></td>
                            <td><span class="badge <?= $statusBadge[$r['status']] ?>"><?= $statusLabels[$r['status']] ?></span></td>
                            <td><?= date('d/m/Y H:i', strtotime($r['created_at'])) ?></td>
                            <td>
                                <?php if ($r['status'] === 'pending'): ?>
                                <div class="gap-row" style="gap:6px;">
                                    <button onclick="approveTopup(<?= $r['id'] ?>, <?= $r['user_id'] ?>, <?= $r['amount'] ?>)" class="btn btn-success btn-sm">
                                        <i class="fas fa-check"></i> อนุมัติ
                                    </button>
                                    <button onclick="rejectTopup(<?= $r['id'] ?>)" class="btn btn-danger btn-sm">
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

    <!-- Slip Viewer Modal -->
    <div id="slipModal" style="display:none; position:fixed; inset:0; z-index:9998; background:rgba(0,0,0,0.85); backdrop-filter:blur(8px); align-items:center; justify-content:center; cursor:pointer;" onclick="this.style.display='none'">
        <div style="max-width:500px; width:90%; text-align:center;" onclick="event.stopPropagation()">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                <h3 style="color:#fff;"><i class="fas fa-receipt"></i> สลิปการโอน</h3>
                <button onclick="document.getElementById('slipModal').style.display='none'" class="btn btn-glass btn-sm"><i class="fas fa-times"></i></button>
            </div>
            <img id="slipModalImg" style="max-width:100%; max-height:70vh; border-radius:12px; border:2px solid var(--primary);" />
            <p class="text-muted mt-1" style="font-size:0.8rem;">คลิกที่ไหนก็ได้เพื่อปิด</p>
        </div>
    </div>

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
        function viewSlip(url) {
            document.getElementById('slipModalImg').src = url;
            document.getElementById('slipModal').style.display = 'flex';
        }

        function toast(msg, type) {
            var c = document.getElementById('toastContainer');
            if (!c) return;
            var icons = { success: 'fa-check-circle', error: 'fa-times-circle', info: 'fa-info-circle' };
            var t = document.createElement('div');
            t.className = 'toast toast-' + type;
            t.innerHTML = '<i class="fas ' + (icons[type] || icons.info) + ' toast-icon"></i><span>' + msg + '</span>';
            c.appendChild(t);
            setTimeout(function() { t.classList.add('toast-out'); setTimeout(function() { t.remove(); }, 300); }, 3500);
        }

        var pendingResolve = null;
        function showConfirm(title, msg) {
            return new Promise(function(resolve) {
                pendingResolve = resolve;
                document.getElementById('confirmTitle').textContent = title;
                document.getElementById('confirmMessage').textContent = msg;
                document.getElementById('confirmModal').style.display = 'flex';
            });
        }
        function confirmAction(yes) {
            document.getElementById('confirmModal').style.display = 'none';
            if (pendingResolve) { pendingResolve(yes); pendingResolve = null; }
        }

        async function approveTopup(requestId, userId, amount) {
            var ok = await showConfirm('อนุมัติเติมพ้อย', 'อนุมัติรายการ #' + requestId + ' จำนวน ' + amount.toLocaleString() + ' บาท?');
            if (!ok) return;

            try {
                var data = new FormData();
                data.append('request_id', requestId);
                data.append('action_type', 'approve');

                var apiUrl = window.location.pathname.replace(/admin\/topup_manage\.php.*/, 'api/admin.php?action=manage_topup');
                var res = await fetch(apiUrl, { method: 'POST', body: data });
                var json = await res.json();
                if (json.success) {
                    toast('อนุมัติสำเร็จ! เติมพ้อยให้ลูกค้าแล้ว', 'success');
                    setTimeout(function() { location.reload(); }, 800);
                } else { toast(json.message, 'error'); }
            } catch(e) { toast('เกิดข้อผิดพลาด: ' + e.message, 'error'); }
        }

        async function rejectTopup(requestId) {
            var ok = await showConfirm('ปฏิเสธรายการ', 'ปฏิเสธรายการ #' + requestId + ' ?');
            if (!ok) return;

            try {
                var data = new FormData();
                data.append('request_id', requestId);
                data.append('action_type', 'reject');

                var apiUrl = window.location.pathname.replace(/admin\/topup_manage\.php.*/, 'api/admin.php?action=manage_topup');
                var res = await fetch(apiUrl, { method: 'POST', body: data });
                var json = await res.json();
                if (json.success) {
                    toast('ปฏิเสธรายการแล้ว', 'info');
                    setTimeout(function() { location.reload(); }, 800);
                } else { toast(json.message, 'error'); }
            } catch(e) { toast('เกิดข้อผิดพลาด', 'error'); }
        }
    </script>
</body>
</html>
