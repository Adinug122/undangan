// Adegan parallax jalan malam -> marquee bioskop -> lobi (tema Reality Club).
// 9 lapisan SVG dipasang sebagai bidang Three.js pada kedalaman berbeda.
// Kamera maju mengikuti scroll. Kalau Three.js / WebGL / tekstur gagal,
// lapisan yang sama digambar sebagai <img> biasa dengan rumus kamera yang sama,
// jadi hasilnya tetap muncul dan tetap ada efek parallax.

import * as ART from './reality-art.js';

const { ART_W, ART_H } = ART;
const ART_ASPECT = ART_W / ART_H;
const FOV = 50;
const TAN = Math.tan((FOV * Math.PI) / 360);
const TRAVEL = 14; // jarak kamera maju (satuan dunia)

const clamp = (v, a = 0, b = 1) => Math.min(b, Math.max(a, v));
const smooth = (a, b, x) => { const t = clamp((x - a) / (b - a)); return t * t * (3 - 2 * t); };
const ease = (p) => p * p * (3 - 2 * p);

// d = jarak lapisan dari kamera. alpha(p) = keterlihatan menurut progres scroll (0..1).
export const LAYERS = [
    { id: 'sky',     art: ART.artSky,     d: 80, alpha: (p) => 1 - smooth(0.78, 0.86, p) },
    { id: 'bokeh',   art: ART.artBokeh,   d: 70, alpha: (p) => 1 - smooth(0.6, 0.78, p), drift: { x: 2.4, y: 0.35, sx: 0.14, sy: 0.5 } },
    { id: 'far',     art: ART.artFar,     d: 56, alpha: (p) => 1 - smooth(0.62, 0.8, p) },
    { id: 'mid',     art: ART.artMid,     d: 42, alpha: (p) => 1 - smooth(0.46, 0.7, p) },
    { id: 'theater', art: ART.artTheater, d: 28, alpha: (p) => 1 - smooth(0.52, 0.8, p), door: 0.73 },
    { id: 'wires',   art: ART.artWires,   d: 16, alpha: (p) => 1 - smooth(0.38, 0.6, p) },
    { id: 'front',   art: ART.artFront,   d: 9,  alpha: (p) => 1 - smooth(0.3, 0.55, p) },
    { id: 'lobby',   art: ART.artLobby,   d: 40, alpha: (p) => smooth(0.5, 0.78, p) },
    { id: 'frame',   art: ART.artFrame,   d: 24, alpha: (p) => smooth(0.6, 0.85, p) },
];

// Ukuran bidang tiap lapisan + seberapa turun kamera (agar pintu bioskop berakhir di tengah layar).
export function computeGeometry(aspect) {
    const S = Math.max(1.04, (1.07 * aspect) / ART_ASPECT);
    const geom = {};
    for (const L of LAYERS) {
        const H = 2 * L.d * TAN * S;
        geom[L.id] = { H, W: H * ART_ASPECT };
    }
    const jog = LAYERS.find((l) => l.id === 'theater');
    const drop = (jog.door - 0.5) * geom.theater.H;
    return { S, geom, drop };
}

export function cameraAt(p, drop, tilt = { x: 0, y: 0 }) {
    const e = ease(p);
    return { x: tilt.x * 0.35, y: -drop * e + tilt.y * 0.2, travel: TRAVEL * e };
}

function layerPose(L, t, reduce) {
    if (!L.drift || reduce) return { x: 0, y: 0 };
    return { x: Math.sin(t * L.drift.sx) * L.drift.x, y: Math.sin(t * L.drift.sy) * L.drift.y };
}

function svgDataUri(svg) {
    return 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(svg);
}

function svgToCanvas(svg, w, h) {
    const attempt = (src) => new Promise((resolve, reject) => {
        const img = new Image();
        img.decoding = 'async';
        img.onload = () => {
            try {
                const c = document.createElement('canvas');
                c.width = w; c.height = h;
                c.getContext('2d').drawImage(img, 0, 0, w, h);
                resolve(c);
            } catch (e) { reject(e); }
        };
        img.onerror = () => reject(new Error('svg gagal dimuat'));
        img.src = src;
    });
    return attempt(svgDataUri(svg)).catch(() => {
        const url = URL.createObjectURL(new Blob([svg], { type: 'image/svg+xml' }));
        return attempt(url).finally(() => URL.revokeObjectURL(url));
    });
}

export function initParallax({ stage, host, journey, threeP, onProgress }) {
    const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const isSmall = matchMedia('(max-width: 700px), (pointer: coarse)').matches;
    ART.setNames(window.WEDDING_CONFIG ? { groom: window.WEDDING_CONFIG.groom, bride: window.WEDDING_CONFIG.bride } : {});
    const svgs = LAYERS.map((L) => L.art());

    let W = stage.clientWidth || 390, H = stage.clientHeight || 700;
    let G = computeGeometry(W / H);
    let mode = 'dom';
    let target = 0, cur = 0, running = false, visible = true, raf = 0, last = 0, t = 0;
    const tilt = { x: 0, y: 0, tx: 0, ty: 0 };

    /* ---------- mode cadangan: <img> + rumus kamera yang sama ---------- */
    const domEls = LAYERS.map((L, i) => {
        const el = new Image();
        el.className = 'px-layer';
        el.alt = ''; el.draggable = false; el.decoding = 'async';
        el.src = svgDataUri(svgs[i]);
        host.appendChild(el);
        return el;
    });

    function sizeDom() {
        const fpx = H / 2 / TAN;
        LAYERS.forEach((L, i) => {
            const g = G.geom[L.id];
            const w = (g.W * fpx) / L.d, h = (g.H * fpx) / L.d;
            const el = domEls[i];
            el.style.width = w + 'px'; el.style.height = h + 'px';
            el.style.marginLeft = -w / 2 + 'px'; el.style.marginTop = -h / 2 + 'px';
        });
    }

    function renderDom(p) {
        const fpx = H / 2 / TAN;
        const cam = cameraAt(p, G.drop, tilt);
        LAYERS.forEach((L, i) => {
            const el = domEls[i];
            const a = L.alpha(p);
            const r = L.d - cam.travel;
            if (a < 0.01 || r < 1.2) { if (el.style.visibility !== 'hidden') el.style.visibility = 'hidden'; return; }
            const pose = layerPose(L, t, reduce);
            const dx = ((pose.x - cam.x) / r) * fpx, dy = (-(pose.y - cam.y) / r) * fpx;
            el.style.visibility = 'visible';
            el.style.opacity = a.toFixed(3);
            el.style.transform = `translate3d(${dx.toFixed(1)}px,${dy.toFixed(1)}px,0) scale(${(L.d / r).toFixed(4)})`;
        });
    }

    /* ---------- mode utama: Three.js ---------- */
    let gl = null;

    async function startGL() {
        const THREE = await threeP;
        if (!THREE) return;
        let renderer;
        try {
            renderer = new THREE.WebGLRenderer({ antialias: false, alpha: false, powerPreference: 'high-performance' });
        } catch (e) { return; }
        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, isSmall ? 1.25 : 1.5));
        renderer.setClearColor(0x070c04, 1);
        renderer.setSize(W, H, false);

        const tw = isSmall ? 480 : 640, th = Math.round((tw * ART_H) / ART_W);
        let canvases;
        try {
            canvases = await Promise.all(svgs.map((s) => svgToCanvas(s, tw, th)));
        } catch (e) { renderer.dispose(); return; }

        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(FOV, W / H, 0.1, 300);
        const plane = new THREE.PlaneGeometry(1, 1);
        const meshes = LAYERS.map((L, i) => {
            const tex = new THREE.CanvasTexture(canvases[i]);
            tex.colorSpace = THREE.SRGBColorSpace;
            tex.minFilter = THREE.LinearFilter;
            tex.magFilter = THREE.LinearFilter;
            tex.generateMipmaps = false;
            tex.anisotropy = 2;
            const mat = new THREE.MeshBasicMaterial({ map: tex, transparent: true, depthTest: false, depthWrite: false });
            const m = new THREE.Mesh(plane, mat);
            m.renderOrder = i;
            m.position.z = -L.d;
            scene.add(m);
            return m;
        });

        // percikan cahaya neon melayang (titik bercahaya)
        const N = isSmall ? 55 : 110;
        const pos = new Float32Array(N * 3), spd = new Float32Array(N);
        const seed = (i, rnd) => {
            pos[i * 3] = (rnd() - 0.5) * 16;
            pos[i * 3 + 1] = -9 + rnd() * 16;
            pos[i * 3 + 2] = -(2 + rnd() * 34);
            spd[i] = 0.2 + rnd() * 0.5;
        };
        for (let i = 0; i < N; i++) seed(i, Math.random);
        const pg = new THREE.BufferGeometry();
        pg.setAttribute('position', new THREE.BufferAttribute(pos, 3));
        const sc = document.createElement('canvas'); sc.width = sc.height = 64;
        const sx = sc.getContext('2d'), grd = sx.createRadialGradient(32, 32, 0, 32, 32, 32);
        grd.addColorStop(0, 'rgba(255,236,226,1)'); grd.addColorStop(0.35, 'rgba(252,58,30,.55)'); grd.addColorStop(1, 'rgba(248,16,6,0)');
        sx.fillStyle = grd; sx.fillRect(0, 0, 64, 64);
        const dust = new THREE.Points(pg, new THREE.PointsMaterial({
            map: new THREE.CanvasTexture(sc), size: 0.16, sizeAttenuation: true, transparent: true,
            depthTest: false, depthWrite: false, blending: THREE.AdditiveBlending, opacity: 0.85,
        }));
        dust.renderOrder = 100; dust.frustumCulled = false;
        scene.add(dust);

        renderer.domElement.className = 'px-canvas';
        renderer.domElement.addEventListener('webglcontextlost', (e) => { e.preventDefault(); useDom(); });

        gl = {
            renderer, camera, meshes, dust, pos, spd, seed, N,
            resize() {
                renderer.setSize(W, H, false);
                camera.aspect = W / H; camera.updateProjectionMatrix();
                LAYERS.forEach((L, i) => meshes[i].scale.set(G.geom[L.id].W, G.geom[L.id].H, 1));
            },
            render(p, dt) {
                const cam = cameraAt(p, G.drop, tilt);
                camera.position.set(cam.x, cam.y, -cam.travel);
                LAYERS.forEach((L, i) => {
                    const m = meshes[i], a = L.alpha(p), r = L.d - cam.travel;
                    m.visible = a > 0.01 && r > 1.2;
                    if (!m.visible) return;
                    const pose = layerPose(L, t, reduce);
                    m.position.x = pose.x; m.position.y = pose.y;
                    m.material.opacity = a;
                });
                if (!reduce) {
                    for (let i = 0; i < N; i++) {
                        pos[i * 3 + 1] += Math.sin(t * spd[i] + i) * 0.004 + spd[i] * dt * 0.12;
                        pos[i * 3] += Math.cos(t * 0.3 + i) * 0.003;
                        if (pos[i * 3 + 2] > camera.position.z - 1.5 || pos[i * 3 + 1] > 8) {
                            seed(i, Math.random);
                            pos[i * 3 + 2] = camera.position.z - (6 + Math.random() * 30);
                            pos[i * 3 + 1] = -9 + Math.random() * 6;
                        }
                    }
                    pg.attributes.position.needsUpdate = true;
                }
                dust.visible = p < 0.97;
                renderer.render(scene, camera);
            },
        };
        gl.resize();
        host.insertBefore(renderer.domElement, host.firstChild);
        host.classList.add('is-gl');
        mode = 'gl';
        wake();
    }

    function useDom() {
        mode = 'dom';
        host.classList.remove('is-gl');
        gl?.renderer.domElement.remove();
        wake();
    }

    /* ---------- loop ---------- */
    function progress() {
        const rect = journey.getBoundingClientRect();
        const span = Math.max(1, rect.height - H);
        return clamp(-rect.top / span);
    }

    function frame(now) {
        raf = 0;
        if (!running) return;
        const dt = Math.min(0.05, (now - last) / 1000 || 0.016); last = now; t += dt;
        target = progress();
        cur = reduce ? target : cur + (target - cur) * Math.min(1, dt * 7);
        if (Math.abs(target - cur) < 0.0004) cur = target;
        const k = reduce ? 1 : Math.min(1, dt * 5);
        tilt.x += (tilt.tx - tilt.x) * k; tilt.y += (tilt.ty - tilt.y) * k;
        if (mode === 'gl') gl.render(cur, dt); else renderDom(cur);
        onProgress?.(cur);
        raf = requestAnimationFrame(frame);
    }
    function wake() {
        const should = visible && !document.hidden;
        if (should && !running) { running = true; last = performance.now(); raf = requestAnimationFrame(frame); }
        else if (!should) { running = false; }
    }

    new IntersectionObserver((es) => { visible = es[0].isIntersecting; wake(); }, { rootMargin: '80px' }).observe(journey);
    document.addEventListener('visibilitychange', wake);

    function onResize() {
        const w = stage.clientWidth, h = stage.clientHeight;
        if (!w || !h) return;
        // abaikan perubahan kecil tinggi (bar alamat HP naik-turun)
        if (Math.abs(w - W) < 2 && Math.abs(h - H) < 80) return;
        W = w; H = h; G = computeGeometry(W / H);
        sizeDom(); gl?.resize();
    }
    new ResizeObserver(onResize).observe(stage);
    sizeDom();
    wake();

    /* ---------- sentuhan / mouse / gyro: geser sedikit ---------- */
    if (!reduce) {
        stage.addEventListener('pointermove', (e) => {
            if (e.pointerType !== 'mouse') return;
            const r = stage.getBoundingClientRect();
            tilt.tx = ((e.clientX - r.left) / r.width - 0.5) * 2;
            tilt.ty = -((e.clientY - r.top) / r.height - 0.5) * 2;
        }, { passive: true });
        let sx0 = null, sy0 = null;
        stage.addEventListener('touchstart', (e) => { sx0 = e.touches[0].clientX; sy0 = e.touches[0].clientY; }, { passive: true });
        stage.addEventListener('touchmove', (e) => {
            if (sx0 == null) return;
            tilt.tx = clamp((e.touches[0].clientX - sx0) / 160, -1, 1);
            tilt.ty = clamp(-(e.touches[0].clientY - sy0) / 260, -1, 1) * 0.6;
        }, { passive: true });
        const rest = () => { sx0 = sy0 = null; tilt.tx = tilt.ty = 0; };
        stage.addEventListener('touchend', rest, { passive: true });
        stage.addEventListener('touchcancel', rest, { passive: true });
    }

    function enableTilt() {
        if (reduce) return;
        const attach = () => addEventListener('deviceorientation', (e) => {
            if (e.gamma == null) return;
            tilt.tx = clamp(e.gamma / 25, -1, 1);
            tilt.ty = clamp(-((e.beta || 50) - 50) / 30, -1, 1);
        }, { passive: true });
        try {
            if (typeof DeviceOrientationEvent !== 'undefined' && typeof DeviceOrientationEvent.requestPermission === 'function') {
                DeviceOrientationEvent.requestPermission().then((s) => { if (s === 'granted') attach(); }).catch(() => {});
            } else attach();
        } catch (e) { /* abaikan */ }
    }

    startGL().catch(() => { /* tetap pakai mode cadangan */ });

    return { enableTilt, mode: () => mode };
}
