<?php $pageTitle = 'สมัครสมาชิก'; require_once 'includes/header.php'; ?>

<div class="auth-page">
    <div class="auth-card fade-in">
        <div class="text-center mb-3">
            <i class="fas fa-user-plus" style="font-size: 2.5rem; color: var(--primary);"></i>
        </div>
        <h1>สมัครสมาชิก</h1>
        <p class="auth-sub">สร้างบัญชีใหม่เพื่อเริ่มเติมเกมกับเรา</p>

        <form id="registerForm">
            <div class="form-group">
                <label class="form-label" for="username"><i class="fas fa-user"></i> ชื่อผู้ใช้</label>
                <input type="text" class="form-input" id="username" name="username" placeholder="กรอกชื่อผู้ใช้" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="email"><i class="fas fa-envelope"></i> อีเมล</label>
                <input type="email" class="form-input" id="email" name="email" placeholder="กรอกอีเมล" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="password"><i class="fas fa-lock"></i> รหัสผ่าน</label>
                <input type="password" class="form-input" id="password" name="password" placeholder="อย่างน้อย 6 ตัวอักษร" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="confirmPassword"><i class="fas fa-lock"></i> ยืนยันรหัสผ่าน</label>
                <input type="password" class="form-input" id="confirmPassword" name="confirm_password" placeholder="กรอกรหัสผ่านอีกครั้ง" required>
            </div>
            <button type="submit" class="btn btn-primary btn-lg btn-block">
                <i class="fas fa-user-plus"></i> สมัครสมาชิก
            </button>
        </form>
        <div class="auth-footer">
            มีบัญชีอยู่แล้ว? <a href="login.php">เข้าสู่ระบบ</a>
        </div>
    </div>
</div>

<script>document.addEventListener('DOMContentLoaded', () => App.Auth.initRegister());</script>
<?php require_once 'includes/footer.php'; ?>
