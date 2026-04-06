/* =============================================
   TopupStor - App.js (Core Module)
   ============================================= */
const App = (() => {
    // ---------- UI Module ----------
    const UI = {
        init() {
            this.initNavScroll();
            this.initParticles();
            this.initPromoSlider();
            this.initAnimations();
            document.addEventListener('click', (e) => {
                const dd = document.getElementById('dropdownMenu');
                if (dd && !e.target.closest('.user-dropdown')) dd.classList.remove('show');
            });
        },

        toggleNav() {
            document.getElementById('navMenu')?.classList.toggle('show');
        },

        toggleDropdown() {
            document.getElementById('dropdownMenu')?.classList.toggle('show');
        },

        initNavScroll() {
            const nav = document.getElementById('navbar');
            if (!nav) return;
            window.addEventListener('scroll', () => {
                nav.classList.toggle('scrolled', window.scrollY > 30);
            });
        },

        initParticles() {
            const container = document.querySelector('.particles');
            if (!container) return;
            for (let i = 0; i < 30; i++) {
                const p = document.createElement('div');
                p.className = 'particle';
                p.style.cssText = `
                    left: ${Math.random() * 100}%;
                    width: ${2 + Math.random() * 4}px;
                    height: ${2 + Math.random() * 4}px;
                    animation-duration: ${5 + Math.random() * 10}s;
                    animation-delay: ${Math.random() * 5}s;
                `;
                container.appendChild(p);
            }
        },

        initPromoSlider() {
            const track = document.querySelector('.promo-track');
            if (!track) return;
            const slides = track.children;
            const dots = document.querySelectorAll('.promo-dot');
            let idx = 0, timer;

            const go = (i) => {
                idx = i % slides.length;
                track.style.transform = `translateX(-${idx * 100}%)`;
                dots.forEach((d, j) => d.classList.toggle('active', j === idx));
            };

            const auto = () => { timer = setInterval(() => go(idx + 1), 4000); };
            dots.forEach((d, i) => d.addEventListener('click', () => { clearInterval(timer); go(i); auto(); }));
            auto();
        },

        initAnimations() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(e => {
                    if (e.isIntersecting) {
                        e.target.classList.add('slide-up');
                        observer.unobserve(e.target);
                    }
                });
            }, { threshold: 0.1 });
            document.querySelectorAll('.animate-on-scroll').forEach(el => observer.observe(el));
        },

        toast(message, type = 'info') {
            const container = document.getElementById('toastContainer');
            if (!container) return;
            const icons = { success: 'fa-check-circle', error: 'fa-times-circle', info: 'fa-info-circle' };
            const t = document.createElement('div');
            t.className = `toast toast-${type}`;
            t.innerHTML = `<i class="fas ${icons[type] || icons.info} toast-icon"></i><span>${message}</span>`;
            container.appendChild(t);
            setTimeout(() => { t.classList.add('toast-out'); setTimeout(() => t.remove(), 300); }, 3500);
        },

        showLoading(btn) {
            btn.dataset.original = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span class="loading"><span class="spinner"></span> กำลังดำเนินการ...</span>';
        },

        hideLoading(btn) {
            btn.disabled = false;
            btn.innerHTML = btn.dataset.original;
        }
    };

    // ---------- Auth Module ----------
    const Auth = {
        initLogin() {
            document.getElementById('loginForm')?.addEventListener('submit', async (e) => {
                e.preventDefault();
                const btn = e.target.querySelector('button[type="submit"]');
                UI.showLoading(btn);

                const data = new FormData(e.target);
                try {
                    const res = await fetch('api/auth.php?action=login', { method: 'POST', body: data });
                    const json = await res.json();
                    if (json.success) {
                        UI.toast('เข้าสู่ระบบสำเร็จ!', 'success');
                        setTimeout(() => window.location.href = 'dashboard.php', 800);
                    } else {
                        UI.toast(json.message, 'error');
                        UI.hideLoading(btn);
                    }
                } catch { UI.toast('เกิดข้อผิดพลาด กรุณาลองใหม่', 'error'); UI.hideLoading(btn); }
            });
        },

        initRegister() {
            document.getElementById('registerForm')?.addEventListener('submit', async (e) => {
                e.preventDefault();
                const btn = e.target.querySelector('button[type="submit"]');
                const pw = document.getElementById('password').value;
                const cpw = document.getElementById('confirmPassword').value;

                if (pw.length < 6) { UI.toast('รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร', 'error'); return; }
                if (pw !== cpw) { UI.toast('รหัสผ่านไม่ตรงกัน', 'error'); return; }

                UI.showLoading(btn);
                const data = new FormData(e.target);
                try {
                    const res = await fetch('api/auth.php?action=register', { method: 'POST', body: data });
                    const json = await res.json();
                    if (json.success) {
                        UI.toast('สมัครสมาชิกสำเร็จ!', 'success');
                        setTimeout(() => window.location.href = 'login.php', 800);
                    } else {
                        UI.toast(json.message, 'error');
                        UI.hideLoading(btn);
                    }
                } catch { UI.toast('เกิดข้อผิดพลาด กรุณาลองใหม่', 'error'); UI.hideLoading(btn); }
            });
        }
    };

    // ---------- Products Module ----------
    const Products = {
        init() {
            this.initTabs();
        },

        initTabs() {
            document.querySelectorAll('.game-tab').forEach(tab => {
                tab.addEventListener('click', () => {
                    document.querySelectorAll('.game-tab').forEach(t => t.classList.remove('active'));
                    tab.classList.add('active');
                    const game = tab.dataset.game;
                    document.querySelectorAll('.product-section').forEach(s => {
                        s.style.display = (!game || game === 'all' || s.dataset.game === game) ? 'block' : 'none';
                    });
                });
            });
        }
    };

    // ---------- Order Module ----------
    const Order = {
        initForm() {
            document.getElementById('orderForm')?.addEventListener('submit', async (e) => {
                e.preventDefault();
                const btn = e.target.querySelector('button[type="submit"]');
                const uid = document.getElementById('gameUid').value.trim();

                if (!uid) { UI.toast('กรุณากรอก UID ผู้เล่น', 'error'); return; }

                UI.showLoading(btn);
                const data = new FormData(e.target);
                try {
                    const res = await fetch('api/order.php', { method: 'POST', body: data });
                    const json = await res.json();
                    if (json.success) {
                        UI.toast('สั่งซื้อสำเร็จ! กำลังไปหน้าสถานะ...', 'success');
                        setTimeout(() => window.location.href = 'order_status.php?id=' + json.order_id, 1000);
                    } else {
                        UI.toast(json.message, 'error');
                        UI.hideLoading(btn);
                    }
                } catch { UI.toast('เกิดข้อผิดพลาด กรุณาลองใหม่', 'error'); UI.hideLoading(btn); }
            });
        }
    };

    // ---------- Status Module ----------
    const Status = {
        polling: null,

        initPolling(orderId) {
            if (!orderId) return;
            this.checkStatus(orderId);
            this.polling = setInterval(() => this.checkStatus(orderId), 10000);
        },

        async checkStatus(orderId) {
            try {
                const res = await fetch(`api/order.php?id=${orderId}`);
                const json = await res.json();
                if (json.success) {
                    this.updateTimeline(json.order.status);
                    if (json.order.status === 'completed' || json.order.status === 'cancelled') {
                        clearInterval(this.polling);
                        if (json.order.status === 'completed') {
                            UI.toast('🎉 รายการของคุณเสร็จสิ้นแล้ว!', 'success');
                        }
                    }
                }
            } catch {}
        },

        updateTimeline(status) {
            const steps = document.querySelectorAll('.timeline-step');
            const statusOrder = ['pending', 'processing', 'completed'];
            const currentIdx = statusOrder.indexOf(status);

            steps.forEach((step, i) => {
                step.classList.remove('active', 'done');
                if (i < currentIdx) step.classList.add('done');
                else if (i === currentIdx) step.classList.add('active');
            });

            // Update badge
            const badge = document.getElementById('statusBadge');
            if (badge) {
                const labels = { pending: 'รอตรวจสอบ', processing: 'กำลังดำเนินการ', completed: 'สำเร็จ', cancelled: 'ยกเลิก' };
                badge.className = `badge badge-${status}`;
                badge.textContent = labels[status] || status;
            }
        }
    };

    // ---------- Admin Module ----------
    const Admin = {
        initLogin() {
            document.getElementById('adminLoginForm')?.addEventListener('submit', async (e) => {
                e.preventDefault();
                const btn = e.target.querySelector('button[type="submit"]');
                UI.showLoading(btn);
                const data = new FormData(e.target);
                try {
                    const res = await fetch('api/admin.php?action=login', { method: 'POST', body: data });
                    const json = await res.json();
                    if (json.success) {
                        UI.toast('เข้าสู่ระบบ Admin สำเร็จ!', 'success');
                        setTimeout(() => window.location.href = 'admin/index.php', 800);
                    } else {
                        UI.toast(json.message, 'error');
                        UI.hideLoading(btn);
                    }
                } catch { UI.toast('เกิดข้อผิดพลาด', 'error'); UI.hideLoading(btn); }
            });
        },

        async updateStatus(orderId, status) {
            if (!confirm('ยืนยันการเปลี่ยนสถานะ?')) return;
            try {
                const data = new FormData();
                data.append('order_id', orderId);
                data.append('status', status);
                const res = await fetch('api/admin.php?action=update_status', { method: 'POST', body: data });
                const json = await res.json();
                if (json.success) {
                    UI.toast('อัพเดตสถานะสำเร็จ!', 'success');
                    setTimeout(() => location.reload(), 800);
                } else {
                    UI.toast(json.message, 'error');
                }
            } catch { UI.toast('เกิดข้อผิดพลาด', 'error'); }
        },

        async filterOrders(status) {
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            event.target.classList.add('active');
            document.querySelectorAll('tbody tr').forEach(row => {
                row.style.display = (!status || status === 'all' || row.dataset.status === status) ? '' : 'none';
            });
        }
    };

    // Auto-init on DOM ready
    document.addEventListener('DOMContentLoaded', () => UI.init());

    return { UI, Auth, Products, Order, Status, Admin };
})();
