<?php
$pageTitle = 'จัดการสมาชิก';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../includes/db.php';
requireAdmin();

$users = fetchAll(
    "SELECT u.*,
            (SELECT COUNT(*) FROM orders WHERE user_id = u.id) as total_orders,
            (SELECT COUNT(*) FROM orders WHERE user_id = u.id AND status = 'completed') as completed_orders,
            (SELECT COALESCE(SUM(p.price), 0) FROM orders o JOIN products p ON o.product_id = p.id WHERE o.user_id = u.id AND o.status = 'completed') as total_spent
     FROM users u ORDER BY u.created_at DESC"
);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการสมาชิก | Admin Tacky Store</title>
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
                <a href="orders.php" class="btn btn-glass btn-sm"><i class="fas fa-list"></i> รายการ</a>
                <a href="users.php" class="btn btn-glass btn-sm" style="background:var(--glass);"><i class="fas fa-users"></i> สมาชิก</a>
                <a href="topup_manage.php" class="btn btn-glass btn-sm"><i class="fas fa-coins"></i> เติมพ้อย</a>
                <a href="../api/admin.php?action=logout" class="btn btn-danger btn-sm"><i class="fas fa-sign-out-alt"></i> ออก</a>
            </div>
        </div>
    </nav>

    <main>
        <div class="container section">
            <div class="page-header fade-in">
                <h1>👥 จัดการข้อมูลสมาชิก</h1>
                <p>ดูข้อมูลสมาชิกทั้งหมด, เติมพ้อย, ดูประวัติสั่งซื้อ</p>
            </div>

            <!-- Users Table -->
            <div class="table-wrap fade-in">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>ชื่อผู้ใช้</th>
                            <th>อีเมล</th>
                            <th>พ้อย</th>
                            <th>รายการ</th>
                            <th>ยอดใช้จ่าย</th>
                            <th>สมัครเมื่อ</th>
                            <th>จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                        <tr>
                            <td><strong>#<?= $u['id'] ?></strong></td>
                            <td>
                                <div style="display:flex; align-items:center; gap:8px;">
                                    <div style="width:32px; height:32px; background:var(--glass); border-radius:50%; display:flex; align-items:center; justify-content:center; color:var(--primary-light);">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <strong><?= htmlspecialchars($u['username']) ?></strong>
                                </div>
                            </td>
                            <td><small><?= htmlspecialchars($u['email']) ?></small></td>
                            <td>
                                <span style="color: var(--warning); font-weight: 700;">
                                    <i class="fas fa-coins"></i> <?= number_format($u['balance'], 0) ?>
                                </span>
                            </td>
                            <td>
                                <?= $u['completed_orders'] ?>/<?= $u['total_orders'] ?>
                                <small class="text-muted">(สำเร็จ/ทั้งหมด)</small>
                            </td>
                            <td><strong><?= number_format($u['total_spent'], 0) ?> P</strong></td>
                            <td><?= date('d/m/Y H:i', strtotime($u['created_at'])) ?></td>
                            <td>
                                <div class="gap-row" style="gap:6px;">
                                    <button onclick="openAddPoints(<?= $u['id'] ?>, '<?= htmlspecialchars($u['username']) ?>', <?= $u['balance'] ?>)" 
                                            class="btn btn-primary btn-sm" title="เติมพ้อย">
                                        <i class="fas fa-plus-circle"></i> เติมพ้อย
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Add Points Modal -->
    <div id="addPointsModal" style="display:none; position:fixed; inset:0; z-index:9999; background:rgba(0,0,0,0.7); backdrop-filter:blur(5px); align-items:center; justify-content:center;">
        <div style="background:var(--bg-card); border:1px solid var(--border-light); border-radius:var(--radius-lg); padding:32px; max-width:450px; width:90%; box-shadow:var(--shadow-lg);">
            <h2 style="margin-bottom: 20px; text-align:center;"><i class="fas fa-coins" style="color:var(--warning);"></i> เติมพ้อยให้ลูกค้า</h2>
            <div class="order-summary mb-2">
                <div class="order-summary-row">
                    <span class="label">ผู้ใช้</span>
                    <span id="modalUsername">-</span>
                </div>
                <div class="order-summary-row">
                    <span class="label">พ้อยปัจจุบัน</span>
                    <span id="modalCurrentPoints" style="color: var(--warning);">0</span>
                </div>
            </div>
            <form id="addPointsForm">
                <input type="hidden" name="user_id" id="modalUserId">
                <div class="form-group">
                    <label class="form-label"><i class="fas fa-coins"></i> จำนวนพ้อยที่ต้องการเติม</label>
                    <input type="number" class="form-input" name="points" id="modalPoints" min="1" placeholder="กรอกจำนวนพ้อย" required>
                </div>
                <div style="display:flex; gap:10px;">
                    <button type="button" onclick="closeModal()" class="btn btn-glass" style="flex:1;">ยกเลิก</button>
                    <button type="submit" class="btn btn-primary" style="flex:1;"><i class="fas fa-plus-circle"></i> เติมพ้อย</button>
                </div>
            </form>
        </div>
    </div>

    <script>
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

        function openAddPoints(userId, username, currentPoints) {
            document.getElementById('modalUserId').value = userId;
            document.getElementById('modalUsername').textContent = username;
            document.getElementById('modalCurrentPoints').textContent = currentPoints.toLocaleString() + ' Points';
            document.getElementById('modalPoints').value = '';
            document.getElementById('addPointsModal').style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('addPointsModal').style.display = 'none';
        }

        document.getElementById('addPointsForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            var btn = e.target.querySelector('button[type="submit"]');
            btn.disabled = true;
            btn.innerHTML = '<span class="loading"><span class="spinner"></span></span>';

            var data = new FormData(e.target);
            try {
                var apiUrl = window.location.pathname.replace(/admin\/users\.php.*/, 'api/admin.php?action=add_points');
                var res = await fetch(apiUrl, { method: 'POST', body: data });
                var json = await res.json();
                if (json.success) {
                    toast('เติมพ้อยสำเร็จ!', 'success');
                    closeModal();
                    setTimeout(function() { location.reload(); }, 800);
                } else {
                    toast(json.message, 'error');
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-plus-circle"></i> เติมพ้อย';
                }
            } catch(e) {
                toast('เกิดข้อผิดพลาด: ' + e.message, 'error');
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-plus-circle"></i> เติมพ้อย';
            }
        });
    </script>
</body>
</html>
