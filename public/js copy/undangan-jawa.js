import { initParallax } from './jawa-parallax.js';
import { makeWayang } from './jawa-wayang.js';

const $ = (s) => document.querySelector(s);
const config = window.WEDDING_CONFIG || {};
const root = document.documentElement;
const clamp = (v, a = 0, b = 1) => Math.min(b, Math.max(a, v));
const smooth = (a, b, x) => { const t = clamp((x - a) / (b - a)); return t * t * (3 - 2 * t); };
const reduceMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;

/* ---------- Three.js dimuat dari CDN (cadangan: unpkg). Kalau gagal, situs tetap jalan. ---------- */
async function loadThree() {
    const urls = [
        'https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.module.js',
        'https://unpkg.com/three@0.160.0/build/three.module.js',
    ];
    for (const u of urls) {
        try { return await import(u); } catch (e) { /* coba sumber berikutnya */ }
    }
    return null;
}
const threeP = loadThree();

/* ---------- nama tamu dari ?to=Nama+Tamu ---------- */
const guest = new URLSearchParams(location.search).get('to');
if (guest) {
    const clean = guest.replace(/\s+/g, ' ').trim().slice(0, 80);
    if ($('#guestName')) $('#guestName').textContent = clean;
    const nameInput = document.querySelector('input[name="nama"]');
    if (nameInput && !nameInput.value) nameInput.value = clean;
}

/* ---------- adegan parallax ---------- */
const ovCover = $('#ovCover'), ovMid = $('#ovMid'), ovEnd = $('#ovEnd');
const parallax = initParallax({
    stage: $('#stage'),
    host: $('#sceneHost'),
    journey: $('#journey'),
    threeP,
    onProgress(p) {
        const cover = 1 - smooth(0.04, 0.16, p);
        ovCover.style.opacity = cover.toFixed(3);
        ovCover.style.visibility = cover < 0.01 ? 'hidden' : 'visible';
        ovCover.style.transform = `translate3d(0,${(-p * 60).toFixed(1)}px,0)`;

        const mid = smooth(0.26, 0.4, p) * (1 - smooth(0.52, 0.64, p));
        ovMid.style.opacity = mid.toFixed(3);
        ovMid.style.transform = `translate3d(0,${((1 - smooth(0.26, 0.4, p)) * 24).toFixed(1)}px,0)`;

        const end = smooth(0.84, 0.96, p);
        ovEnd.style.opacity = end.toFixed(3);
        ovEnd.style.transform = `translate3d(0,${((1 - end) * 24).toFixed(1)}px,0)`;
    },
});

/* ---------- wayang 3D di bagian Pawiyatan Kasih ---------- */
threeP.then((THREE) => { if (THREE) makeWayang(THREE, $('#mainWayang')); });

/* ---------- buka undangan ---------- */
const music = $('#bgMusic'), musicBox = $('.music-control'), musicButton = $('#musicToggle');
const content = $('#invitationContent');
const revealObserver = new IntersectionObserver((entries) => entries.forEach((e) => {
    if (e.isIntersecting) { e.target.classList.add('visible'); revealObserver.unobserve(e.target); }
}), { threshold: 0.12 });
document.querySelectorAll('.ov .reveal').forEach((el) => el.classList.add('visible'));

let glideId = 0, opened = false;
function cancelGlide() { glideId++; }
['touchstart', 'wheel', 'keydown', 'pointerdown'].forEach((ev) => addEventListener(ev, cancelGlide, { passive: true }));

function glideTo(y, ms) {
    const id = ++glideId, y0 = scrollY, t0 = performance.now();
    if (reduceMotion) { scrollTo({ top: y, behavior: 'instant' }); return; }
    const step = (now) => {
        if (id !== glideId) return;
        const k = clamp((now - t0) / ms);
        const e = k < 0.5 ? 4 * k * k * k : 1 - Math.pow(-2 * k + 2, 3) / 2;
        scrollTo({ top: y0 + (y - y0) * e, behavior: 'instant' });
        if (k < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
}

function journeyEnd() {
    const j = $('#journey');
    return j.offsetTop + j.offsetHeight - $('#stage').clientHeight;
}

function openInvitation({ glide = true, toRsvp = false } = {}) {
    if (opened) return;
    opened = true;
    root.classList.remove('locked');
    document.body.classList.add('invitation-open');
    content.classList.add('open');
    content.querySelectorAll('.reveal').forEach((el) => revealObserver.observe(el));
    parallax.enableTilt();
    if (!toRsvp) music?.play().then(() => musicBox?.classList.remove('paused')).catch(() => {});
    if (toRsvp) {
        const t = $('#rsvp');
        if (t) scrollTo({ top: t.offsetTop - 12, behavior: 'instant' });
    } else if (glide) {
        glideTo(journeyEnd(), 9000);
    }
}

$('#openInvitation')?.addEventListener('click', () => openInvitation());

// setelah kirim RSVP halaman dimuat ulang: langsung buka dan turun ke form
if (config.flash) openInvitation({ glide: false, toRsvp: true });
else if (location.hash === '#open') openInvitation();

// jangan biarkan layar tergeser sebelum undangan dibuka (iOS)
addEventListener('touchmove', (e) => { if (root.classList.contains('locked')) e.preventDefault(); }, { passive: false });

/* ---------- musik ---------- */
musicBox?.classList.add('paused');
musicButton?.addEventListener('click', () => {
    if (music.paused) music.play().then(() => musicBox.classList.remove('paused')).catch(() => {});
    else { music.pause(); musicBox.classList.add('paused'); }
});

/* ---------- hitung mundur ---------- */
function updateCountdown() {
    const diff = Math.max(0, new Date(config.date).getTime() - Date.now());
    const values = {
        days: Math.floor(diff / 86400000),
        hours: Math.floor((diff % 86400000) / 3600000),
        minutes: Math.floor((diff % 3600000) / 60000),
        seconds: Math.floor((diff % 60000) / 1000),
    };
    Object.entries(values).forEach(([id, val]) => { const el = document.getElementById(id); if (el) el.textContent = String(val).padStart(2, '0'); });
}
updateCountdown(); setInterval(updateCountdown, 1000);

/* ---------- salin nomor rekening ---------- */
document.querySelectorAll('[data-copy]').forEach((btn) => btn.addEventListener('click', async () => {
    try { await navigator.clipboard.writeText(btn.dataset.copy); btn.textContent = 'BERHASIL DISALIN ✓'; }
    catch (e) { btn.textContent = 'SALIN MANUAL: ' + btn.dataset.copy; }
}));
