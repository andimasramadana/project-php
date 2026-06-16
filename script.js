const TARIFFS = {
    'Goride Reguler': 2500,
    'Goride Prioritas': 3000,
    'Gocar': 4500,
    'Gocar XL': 6000,
    'Gofood': 2000
};

const VOUCHERS = {
    'HEMAT10': { pct: 10, label: '✓ Diskon 10% berhasil diterapkan!' },
    'HEMAT20': { pct: 20, label: '✓ Diskon 20% berhasil diterapkan!' },
    'HEMAT30': { pct: 30, label: '✓ Diskon 30% berhasil diterapkan!' }
};

let soundEnabled = true;
let audioCtx = null;

function getAudioContext() {
    if (!audioCtx) audioCtx = new (window.AudioContext || window.webkitAudioContext)();
    return audioCtx;
}

function playTone(freq, duration, type = 'sine', vol = 0.1) {
    if (!soundEnabled) return;
    try {
        const ctx = getAudioContext();
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();
        osc.connect(gain);
        gain.connect(ctx.destination);
        osc.type = type;
        osc.frequency.setValueAtTime(freq, ctx.currentTime);
        gain.gain.setValueAtTime(vol, ctx.currentTime);
        gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + duration);
        osc.start(ctx.currentTime);
        osc.stop(ctx.currentTime + duration);
    } catch(e) {}
}

function playSuccess() {
    playTone(523, 0.1);
    setTimeout(() => playTone(659, 0.1), 100);
    setTimeout(() => playTone(784, 0.2), 200);
}

function playError() {
    playTone(200, 0.3, 'sawtooth');
}

function playClick() {
    playTone(880, 0.05, 'square', 0.05);
}

function toggleSound() {
    soundEnabled = !soundEnabled;
    const btn = document.getElementById('soundBtn');
    btn.innerHTML = soundEnabled ? '<i class="fas fa-volume-up"></i>' : '<i class="fas fa-volume-xmark"></i>';
    showToast(soundEnabled ? 'info' : 'info', soundEnabled ? 'Suara Aktif 🔊' : 'Suara Dimatikan 🔇');
}

function showToast(type, message) {
    const toast = document.getElementById('toast');
    const icons = { success: 'fa-circle-check', error: 'fa-circle-xmark', info: 'fa-circle-info' };
    toast.innerHTML = `<i class="fas ${icons[type] || icons.info}"></i> ${message}`;
    toast.className = `show toast-${type}`;
    clearTimeout(toast._timer);
    toast._timer = setTimeout(() => { toast.className = ''; }, 3200);
}

function updateTimeAndGreeting() {
    const now = new Date();
    const hour = now.getHours();
    const timeStr = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
    const clockEl = document.getElementById('clockTime');
    if (clockEl) clockEl.textContent = timeStr;

    let greeting = 'Selamat Malam!';
    if (hour >= 5 && hour < 11) greeting = 'Selamat Pagi!';
    else if (hour >= 11 && hour < 15) greeting = 'Selamat Siang!';
    else if (hour >= 15 && hour < 18) greeting = 'Selamat Sore!';

    const greetEl = document.getElementById('greetText');
    if (greetEl) greetEl.textContent = greeting;
}

setInterval(updateTimeAndGreeting, 30000);
updateTimeAndGreeting();

function estimatePrice() {
    const jarakEl = document.getElementById('jarak');
    const layananEl = document.getElementById('layanan');
    const estEl = document.getElementById('estAmount');
    const priceBox = document.getElementById('priceEstimate');
    const distanceFill = document.getElementById('distanceFill');

    if (!jarakEl || !layananEl) return;
    const jarak = parseFloat(jarakEl.value);
    const layanan = layananEl.value;
    const tarif = TARIFFS[layanan] || 2500;

    const maxKm = 50;
    if (distanceFill) {
        const pct = Math.min((jarak / maxKm) * 100, 100);
        distanceFill.style.width = (isNaN(jarak) ? 0 : pct) + '%';
    }

    if (isNaN(jarak) || jarak <= 0) {
        if (estEl) estEl.textContent = '— Isi jarak dulu —';
        if (priceBox) priceBox.classList.remove('has-price');
        return;
    }

    const subtotal = jarak * tarif;
    const admin = 1000;
    const total = subtotal + admin;
    if (estEl) {
        estEl.textContent = 'Rp ' + total.toLocaleString('id-ID');
    }
    if (priceBox) priceBox.classList.add('has-price');
}

function checkVoucher() {
    playClick();
    const vEl = document.getElementById('voucher');
    const badge = document.getElementById('voucherBadge');
    if (!vEl || !badge) return;
    const code = vEl.value.toUpperCase().trim();

    if (!code) {
        badge.innerHTML = '';
        return;
    }

    if (VOUCHERS[code]) {
        badge.innerHTML = `<span style="color:var(--yellow)">${VOUCHERS[code].label}</span>`;
        playSuccess();
    } else {
        badge.innerHTML = `<span style="color:var(--pink)">✗ Kode voucher tidak valid.</span>`;
        playError();
    }
}

function handleFormSubmit(event) {
    const noHp = document.getElementById('no_hp').value;
    if (noHp.length < 10 || noHp.length > 12) {
        event.preventDefault();
        showToast('error', 'Nomor HP harus 10–12 digit!');
        playError();
        document.getElementById('no_hp').focus();
        return false;
    }
    playSuccess();
    const btn = document.getElementById('submitBtn');
    if (btn) {
        btn.style.opacity = '0.7';
        btn.style.pointerEvents = 'none';
        const content = btn.querySelector('.btn-content');
        if (content) content.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Memproses...</span>';
    }
}

function loadAvatar(event) {
    const file = event.target.files[0];
    if (!file) return;
    const output = document.getElementById('avatarImage');
    output.src = URL.createObjectURL(file);
    output.onload = () => URL.revokeObjectURL(output.src);
    showToast('success', 'Foto profil berhasil diubah!');
}

function toggleTheme() {
    playClick();
    document.body.classList.toggle('light-theme');
    const btn = document.getElementById('themeBtn');
    const isLight = document.body.classList.contains('light-theme');
    btn.innerHTML = isLight ? '<i class="fas fa-moon"></i>' : '<i class="fas fa-sun"></i>';
    localStorage.setItem('ojol-theme', isLight ? 'light' : 'dark');
}

function shareReceipt() {
    playClick();
    if (navigator.share) {
        navigator.share({ title: 'Struk OJOL PIRAKA', text: 'Cek struk perjalanan saya!' })
            .catch(() => {});
    } else {
        showToast('info', 'Gunakan tombol Cetak untuk menyimpan struk.');
    }
}

function animateCounters() {
    const counters = document.querySelectorAll('.stat-num[data-target]');
    counters.forEach(el => {
        const target = parseInt(el.dataset.target, 10);
        const isDecimal = el.dataset.decimal === 'true';
        const duration = 2000;
        const steps = 60;
        const step = target / steps;
        let current = 0;
        let count = 0;
        const interval = setInterval(() => {
            count++;
            current = Math.min(current + step, target);
            if (isDecimal) {
                el.textContent = (current / 100).toFixed(1);
            } else {
                el.textContent = Math.floor(current).toLocaleString('id-ID');
            }
            if (count >= steps) clearInterval(interval);
        }, duration / steps);
    });
}

function initParticles() {
    const canvas = document.getElementById('particleCanvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');

    let W, H, particles;

    function resize() {
        W = canvas.width = window.innerWidth;
        H = canvas.height = window.innerHeight;
    }

    const COLORS = ['#ff0099', '#00ffff', '#ccff00', '#9d00ff', '#ff6b00'];

    function createParticles() {
        particles = Array.from({ length: 70 }, () => ({
            x: Math.random() * W,
            y: Math.random() * H,
            r: Math.random() * 2 + 0.5,
            vx: (Math.random() - 0.5) * 0.5,
            vy: (Math.random() - 0.5) * 0.5,
            color: COLORS[Math.floor(Math.random() * COLORS.length)],
            alpha: Math.random() * 0.5 + 0.1,
            pulse: Math.random() * Math.PI * 2
        }));
    }

    function drawParticles() {
        ctx.clearRect(0, 0, W, H);
        const time = performance.now() * 0.001;

        particles.forEach(p => {
            p.x += p.vx;
            p.y += p.vy;
            p.pulse += 0.02;

            if (p.x < 0) p.x = W;
            if (p.x > W) p.x = 0;
            if (p.y < 0) p.y = H;
            if (p.y > H) p.y = 0;

            const alpha = p.alpha * (0.7 + 0.3 * Math.sin(p.pulse));
            ctx.beginPath();
            ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
            ctx.fillStyle = p.color + Math.floor(alpha * 255).toString(16).padStart(2, '0');
            ctx.fill();
        });

        particles.forEach((p, i) => {
            for (let j = i + 1; j < particles.length; j++) {
                const q = particles[j];
                const dx = p.x - q.x;
                const dy = p.y - q.y;
                const dist = Math.sqrt(dx * dx + dy * dy);
                if (dist < 100) {
                    ctx.beginPath();
                    ctx.strokeStyle = p.color + Math.floor((1 - dist / 100) * 40).toString(16).padStart(2, '0');
                    ctx.lineWidth = 0.5;
                    ctx.moveTo(p.x, p.y);
                    ctx.lineTo(q.x, q.y);
                    ctx.stroke();
                }
            }
        });

        requestAnimationFrame(drawParticles);
    }

    resize();
    createParticles();
    drawParticles();
    window.addEventListener('resize', () => { resize(); createParticles(); });
}

function addButtonParticleEffect() {
    const btn = document.getElementById('submitBtn');
    if (!btn) return;
    btn.addEventListener('mousemove', e => {
        const rect = btn.getBoundingClientRect();
        const x = ((e.clientX - rect.left) / rect.width * 100).toFixed(1);
        const y = ((e.clientY - rect.top) / rect.height * 100).toFixed(1);
        btn.style.setProperty('--x', x + '%');
        btn.style.setProperty('--y', y + '%');
    });
}

function addInputRipple() {
    document.querySelectorAll('.form-group input, .form-group select').forEach(el => {
        el.addEventListener('focus', function() {
            playTone(660, 0.04, 'sine', 0.03);
        });
    });
}

function initScrollReveal() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.panel, .stat-item').forEach((el, i) => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = `opacity 0.6s ease ${i * 0.1}s, transform 0.6s ease ${i * 0.1}s`;
        observer.observe(el);
    });
}

function initReceiptAnimation() {
    const receipt = document.getElementById('receiptCard');
    if (!receipt) return;
    receipt.querySelectorAll('.r-row, .r-divider, .r-header, .r-footer').forEach((el, i) => {
        el.style.opacity = '0';
        el.style.transform = 'translateX(-10px)';
        el.style.transition = `opacity 0.4s ease ${0.3 + i * 0.06}s, transform 0.4s ease ${0.3 + i * 0.06}s`;
        setTimeout(() => {
            el.style.opacity = '1';
            el.style.transform = 'translateX(0)';
        }, 50);
    });
    showToast('success', 'Struk berhasil dibuat! 🎉');
    playSuccess();
}

window.onload = function () {
    setTimeout(() => {
        const loader = document.getElementById('pageLoader');
        if (loader) {
            loader.style.opacity = '0';
            setTimeout(() => { loader.style.display = 'none'; }, 600);
        }
    }, 900);

    if (localStorage.getItem('ojol-theme') === 'light') {
        document.body.classList.add('light-theme');
        const btn = document.getElementById('themeBtn');
        if (btn) btn.innerHTML = '<i class="fas fa-moon"></i>';
    }

    initParticles();
    initScrollReveal();
    animateCounters();
    addButtonParticleEffect();
    addInputRipple();
    initReceiptAnimation();

    if (window.innerWidth < 768 && document.querySelector('.receipt-card')) {
        document.querySelector('.result-panel').scrollIntoView({ behavior: 'smooth' });
    }
};
