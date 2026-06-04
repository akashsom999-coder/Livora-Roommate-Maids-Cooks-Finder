// =============================================
// main.js — Livora Platform Main JavaScript
// =============================================

'use strict';

// ─── Navbar scroll shadow ─────────────────────
(function () {
    const navbar = document.querySelector('.livora-navbar');
    if (!navbar) return;
    window.addEventListener('scroll', () => {
        navbar.classList.toggle('scrolled', window.scrollY > 20);
    }, { passive: true });
})();

// ─── Counter animation ────────────────────────
function animateCounters() {
    const counters = document.querySelectorAll('[data-count]');
    counters.forEach(el => {
        const target = parseInt(el.dataset.count, 10);
        const suffix = el.dataset.suffix || '';
        let current = 0;
        const step = Math.ceil(target / 60);
        const interval = setInterval(() => {
            current = Math.min(current + step, target);
            el.textContent = current.toLocaleString() + suffix;
            if (current >= target) clearInterval(interval);
        }, 25);
    });
}

// Trigger counters when stats section is visible
const statsSection = document.querySelector('.stats-section');
if (statsSection) {
    const observer = new IntersectionObserver(entries => {
        if (entries[0].isIntersecting) {
            animateCounters();
            observer.disconnect();
        }
    }, { threshold: 0.3 });
    observer.observe(statsSection);
}

// ─── Flash message auto-dismiss ───────────────
document.querySelectorAll('.flash-alert').forEach(alert => {
    setTimeout(() => {
        if (alert) {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }
    }, 4000);
});

// ─── Form Validation ──────────────────────────
(function () {
    'use strict';
    const forms = document.querySelectorAll('.needs-validation');
    forms.forEach(form => {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');

            // Custom password confirm check
            const pass    = form.querySelector('#password');
            const confirm = form.querySelector('#confirm_password');
            if (pass && confirm) {
                if (pass.value !== confirm.value) {
                    event.preventDefault();
                    event.stopPropagation();
                    confirm.setCustomValidity('Passwords do not match');
                    confirm.classList.add('is-invalid');
                    showFieldError(confirm, 'Passwords do not match');
                } else {
                    confirm.setCustomValidity('');
                    confirm.classList.remove('is-invalid');
                }
            }
        }, false);
    });
})();

// Helper: show error below a field
function showFieldError(field, message) {
    let errEl = field.nextElementSibling;
    if (!errEl || !errEl.classList.contains('invalid-feedback')) {
        errEl = document.createElement('div');
        errEl.className = 'invalid-feedback';
        field.parentNode.insertBefore(errEl, field.nextSibling);
    }
    errEl.textContent = message;
}

// ─── Password visibility toggle ───────────────
document.querySelectorAll('.toggle-password').forEach(btn => {
    btn.addEventListener('click', function () {
        const input = document.getElementById(this.dataset.target);
        if (!input) return;
        const isText = input.type === 'text';
        input.type = isText ? 'password' : 'text';
        this.querySelector('i').className = isText ? 'bi bi-eye' : 'bi bi-eye-slash';
    });
});

// ─── Real-time password strength ──────────────
const passwordInput = document.getElementById('password');
const strengthBar   = document.getElementById('password-strength');
if (passwordInput && strengthBar) {
    passwordInput.addEventListener('input', function () {
        const val  = this.value;
        let score  = 0;
        const tips = [];

        if (val.length >= 8)              score++;
        if (/[A-Z]/.test(val))           score++;
        if (/[0-9]/.test(val))           score++;
        if (/[^A-Za-z0-9]/.test(val))   score++;

        const levels = ['', 'danger', 'warning', 'info', 'success'];
        const labels = ['', 'Weak', 'Fair', 'Good', 'Strong'];

        strengthBar.style.width = (score * 25) + '%';
        strengthBar.className   = 'progress-bar bg-' + (levels[score] || 'secondary');

        const label = document.getElementById('strength-label');
        if (label) label.textContent = labels[score] || '';
    });
}

// ─── Search page: live filter ─────────────────
const cityFilter = document.getElementById('filterCity');
const typeFilter = document.getElementById('filterType');
const priceFilter = document.getElementById('filterPrice');

function applyFilters() {
    const city  = cityFilter  ? cityFilter.value.toLowerCase()  : '';
    const type  = typeFilter  ? typeFilter.value.toLowerCase()  : '';
    const price = priceFilter ? parseInt(priceFilter.value) || 999999 : 999999;

    document.querySelectorAll('.listing-card-wrap').forEach(card => {
        const cardCity  = (card.dataset.city  || '').toLowerCase();
        const cardType  = (card.dataset.type  || '').toLowerCase();
        const cardPrice = parseInt(card.dataset.price) || 0;

        const show =
            (!city  || cardCity.includes(city))  &&
            (!type  || cardType === type)         &&
            (cardPrice <= price);

        card.style.display = show ? '' : 'none';
    });

    const visible = document.querySelectorAll('.listing-card-wrap:not([style*="none"])').length;
    const countEl = document.getElementById('results-count');
    if (countEl) countEl.textContent = visible + ' result' + (visible !== 1 ? 's' : '');
}

[cityFilter, typeFilter, priceFilter].forEach(el => {
    if (el) el.addEventListener('input', applyFilters);
});

// ─── Chat auto-scroll ─────────────────────────
const chatContainer = document.querySelector('.chat-container');
if (chatContainer) {
    chatContainer.scrollTop = chatContainer.scrollHeight;
}

// ─── Chat message send (AJAX) ─────────────────
const chatForm = document.getElementById('chatForm');
if (chatForm) {
    chatForm.addEventListener('submit', async function (e) {
        e.preventDefault();
        const input    = this.querySelector('input[name="message"]');
        const receiver = this.querySelector('input[name="receiver_id"]').value;
        const message  = input.value.trim();
        if (!message) return;

        const formData = new FormData();
        formData.append('message', message);
        formData.append('receiver_id', receiver);

        try {
            const res  = await fetch('../backend/send_message.php', { method: 'POST', body: formData });
            const data = await res.json();
            if (data.success) {
                appendChatMessage(message, 'sent', 'Just now');
                input.value = '';
                chatContainer.scrollTop = chatContainer.scrollHeight;
            }
        } catch (err) {
            console.error('Chat error:', err);
        }
    });
}

function appendChatMessage(text, type, time) {
    if (!chatContainer) return;
    const div = document.createElement('div');
    div.className = 'chat-msg ' + type;
    div.innerHTML = `<div>${escapeHtml(text)}</div><div class="chat-msg-time">${time}</div>`;
    chatContainer.appendChild(div);
}

function escapeHtml(s) {
    return s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
}

// ─── Booking form AJAX ────────────────────────
const bookingForm = document.getElementById('bookingForm');
if (bookingForm) {
    bookingForm.addEventListener('submit', async function (e) {
        e.preventDefault();
        const btn = this.querySelector('[type="submit"]');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Sending…';

        try {
            const res  = await fetch('../backend/send_booking.php', {
                method: 'POST',
                body: new FormData(this)
            });
            const data = await res.json();

            const alertDiv = document.getElementById('bookingAlert');
            if (alertDiv) {
                alertDiv.className = 'flash-alert alert ' + (data.success ? 'alert-success' : 'alert-danger');
                alertDiv.textContent = data.message;
                alertDiv.style.display = 'block';
            }
            if (data.success) this.reset();
        } catch (err) {
            console.error('Booking error:', err);
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-send me-2"></i>Send Request';
        }
    });
}

// ─── Delete confirmation ───────────────────────
document.querySelectorAll('.btn-delete').forEach(btn => {
    btn.addEventListener('click', function (e) {
        if (!confirm('Are you sure you want to delete this listing? This cannot be undone.')) {
            e.preventDefault();
        }
    });
});

// ─── Toast notification helper ────────────────
window.showToast = function (message, type = 'success') {
    const container = document.getElementById('toast-container') || createToastContainer();
    const id   = 'toast-' + Date.now();
    const icon = type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill';
    const html = `
        <div id="${id}" class="toast align-items-center text-white bg-${type === 'success' ? 'success' : 'danger'} border-0"
             role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body d-flex align-items-center gap-2">
                    <i class="bi ${icon}"></i> ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto"
                        data-bs-dismiss="toast"></button>
            </div>
        </div>`;
    container.insertAdjacentHTML('beforeend', html);
    const toastEl = new bootstrap.Toast(document.getElementById(id), { delay: 3500 });
    toastEl.show();
};

function createToastContainer() {
    const el = document.createElement('div');
    el.id = 'toast-container';
    el.className = 'toast-container position-fixed top-0 end-0 p-3';
    el.style.zIndex = 9999;
    document.body.appendChild(el);
    return el;
}

// ─── Image preview on file input ──────────────
document.querySelectorAll('.img-upload-input').forEach(input => {
    input.addEventListener('change', function () {
        const preview = document.getElementById(this.dataset.preview);
        if (!preview || !this.files[0]) return;
        preview.src = URL.createObjectURL(this.files[0]);
        preview.style.display = 'block';
    });
});

// ─── Price range display ──────────────────────
const priceRange = document.getElementById('priceRange');
const priceDisplay = document.getElementById('priceDisplay');
if (priceRange && priceDisplay) {
    priceRange.addEventListener('input', function () {
        priceDisplay.textContent = '₹' + parseInt(this.value).toLocaleString();
    });
}
