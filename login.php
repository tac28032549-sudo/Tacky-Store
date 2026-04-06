<?php
$pageTitle = 'Admin Login';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth_check.php';
if (isAdmin()) { header('Location: index.php'); exit; }
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Tacky Store</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="toast-container" id="toastContainer"></div>
    <main style="padding-top: 0;">
        <div class="auth-page">
            <div class="auth-card fade-in">
                <div class="text-center mb-3">
                    <i class="fas fa-shield-alt" style="font-size: 2.5rem; color: var(--primary);"></i>
                </div>
                <h1>Admin Panel</h1>
                <p class="auth-sub">เข้าสู่ระบบผู้ดูแล Tacky Store</p>

                <form id="adminLoginForm">
                    <div class="form-group">
                        <label class="form-label" for="username"><i class="fas fa-user-shield"></i> ชื่อผู้ใช้</label>
                        <input type="text" class="form-input" id="username" name="username" placeholder="admin" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="password"><i class="fas fa-lock"></i> รหัสผ่าน</label>
                        <input type="password" class="form-input" id="password" name="password" placeholder="รหัสผ่าน" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg btn-block">
                        <i class="fas fa-sign-in-alt"></i> เข้าสู่ระบบ
                    </button>
                </form>
                <div class="auth-footer">
                    <a href="../index.php"><i class="fas fa-arrow-left"></i> กลับหน้าแรก</a>
                </div>
            </div>
        </div>
    </main>
    <script>
        // Inline admin login since path is different
        const App = { UI: {
            toast(msg, type) {
                const c = document.getElementById('toastContainer');
                const icons = { success: 'fa-check-circle', error: 'fa-times-circle', info: 'fa-info-circle' };
                const t = document.createElement('div');
                t.className = `toast toast-${type}`;
                t.innerHTML = `<i class="fas ${icons[type]} toast-icon"></i><span>${msg}</span>`;
                c.appendChild(t);
                setTimeout(() => { t.classList.add('toast-out'); setTimeout(() => t.remove(), 300); }, 3500);
            }
        }};

        document.getElementById('adminLoginForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = e.target.querySelector('button[type="submit"]');
            btn.disabled = true;
            btn.innerHTML = '<span class="loading"><span class="spinner"></span> กำลังดำเนินการ...</span>';

            const data = new FormData(e.target);
            try {
                const res = await fetch('../api/admin.php?action=login', { method: 'POST', body: data });
                const json = await res.json();
                if (json.success) {
                    App.UI.toast('เข้าสู่ระบบสำเร็จ!', 'success');
                    setTimeout(() => window.location.href = 'index.php', 800);
                } else {
                    App.UI.toast(json.message, 'error');
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-sign-in-alt"></i> เข้าสู่ระบบ';
                }
            } catch { App.UI.toast('เกิดข้อผิดพลาด', 'error'); btn.disabled = false; btn.innerHTML = '<i class="fas fa-sign-in-alt"></i> เข้าสู่ระบบ'; }
        });
    </script>
</body>
</html>
