// Ilustrasi SVG buatan sendiri (tanpa aset luar) untuk adegan parallax adat Jawa.
// Semua lapisan berukuran 640x1136 dan punya width/height eksplisit supaya
// Safari iOS & Firefox bisa menggambarnya ke canvas.
// Ubah warna adegan di objek C di bawah ini.

export const ART_W = 640;
export const ART_H = 1136;

export const C = {
    plum0: '#1b0c20', plum1: '#2e1233', plum2: '#4a1a3a',
    wine: '#5b1c27', wine2: '#7a2a33',
    ember: '#e0894f', glow: '#f6c77e',
    gold: '#c9a45c', gold2: '#f0d99c', cream: '#f5eddf',
    ink: '#12060d', wood: '#4b2218', wood2: '#6b3a2a',
};

function rng(seed) {
    let s = seed >>> 0;
    return () => (s = (s * 1664525 + 1013904223) >>> 0) / 4294967296;
}
const f = (n) => Number(n).toFixed(1);

function wrap(inner, defs = '') {
    return `<svg xmlns="http://www.w3.org/2000/svg" width="${ART_W}" height="${ART_H}" viewBox="0 0 ${ART_W} ${ART_H}"><defs>${defs}</defs>${inner}</svg>`;
}
const stops = (arr) => arr.map(([o, c, a]) => `<stop offset="${o}" stop-color="${c}"${a != null ? ` stop-opacity="${a}"` : ''}/>`).join('');

/* ---------- potongan kecil yang dipakai ulang ---------- */

function canopy(r, x, base, h, col) {
    const w = h * 0.3;
    let s = `<path d="M${f(x - w * 0.06)} ${f(base)} L${f(x - w * 0.04)} ${f(base - h * 0.55)} H${f(x + w * 0.04)} L${f(x + w * 0.06)} ${f(base)}Z" fill="${col}"/>`;
    for (let i = 0; i < 6; i++) {
        const cx = x + (r() - 0.5) * w * 1.5;
        const cy = base - h * 0.55 - r() * h * 0.42;
        s += `<ellipse cx="${f(cx)}" cy="${f(cy)}" rx="${f(w * (0.34 + r() * 0.26))}" ry="${f(h * (0.1 + r() * 0.08))}" fill="${col}"/>`;
    }
    return s;
}

function palm(x, base, h, lean, col) {
    const tx = x + lean, ty = base - h;
    let s = `<path d="M${f(x - 5)} ${f(base)} Q${f(x + lean * 0.2)} ${f(base - h * 0.55)} ${f(tx - 3)} ${f(ty)} L${f(tx + 3)} ${f(ty)} Q${f(x + lean * 0.2 + 8)} ${f(base - h * 0.55)} ${f(x + 5)} ${f(base)}Z" fill="${col}"/>`;
    for (let i = 0; i < 7; i++) {
        const a = -Math.PI * 0.95 + (i / 6) * Math.PI * 0.9;
        const len = h * 0.36;
        const ex = tx + Math.cos(a) * len, ey = ty + Math.sin(a) * len * 0.55 + len * 0.35;
        s += `<path d="M${f(tx)} ${f(ty)} Q${f(tx + Math.cos(a) * len * 0.6)} ${f(ty - len * 0.28)} ${f(ex)} ${f(ey)}" stroke="${col}" stroke-width="5" fill="none" stroke-linecap="round"/>`;
    }
    return s;
}

// daun palem berbentuk lengkung dengan anak daun
function frond(x, y, len, ang, col, edge) {
    const cx = x + Math.cos(ang) * len * 0.55, cy = y + Math.sin(ang) * len * 0.55 - len * 0.18;
    const ex = x + Math.cos(ang) * len, ey = y + Math.sin(ang) * len + len * 0.1;
    let s = `<path d="M${f(x)} ${f(y)} Q${f(cx)} ${f(cy)} ${f(ex)} ${f(ey)}" stroke="${col}" stroke-width="5" fill="none" stroke-linecap="round"/>`;
    for (let t = 0.1; t < 0.98; t += 0.07) {
        const px = (1 - t) * (1 - t) * x + 2 * (1 - t) * t * cx + t * t * ex;
        const py = (1 - t) * (1 - t) * y + 2 * (1 - t) * t * cy + t * t * ey;
        const tx = 2 * (1 - t) * (cx - x) + 2 * t * (ex - cx);
        const ty = 2 * (1 - t) * (cy - y) + 2 * t * (ey - cy);
        const tl = Math.hypot(tx, ty) || 1;
        const nx = -ty / tl, ny = tx / tl;
        const ll = len * 0.2 * (1 - t * 0.6);
        for (const sg of [-1, 1]) {
            const lx = px + (nx * sg * 0.8 + tx / tl * 0.5) * ll, ly = py + (ny * sg * 0.8 + ty / tl * 0.5) * ll + ll * 0.35;
            s += `<path d="M${f(px)} ${f(py)} L${f(lx)} ${f(ly)}" stroke="${col}" stroke-width="3" stroke-linecap="round"/>`;
        }
    }
    s += `<path d="M${f(x)} ${f(y)} Q${f(cx)} ${f(cy)} ${f(ex)} ${f(ey)}" stroke="${edge}" stroke-width="1" fill="none" opacity=".55"/>`;
    return s;
}

function flower(x, y, r, rot = 0) {
    let s = `<g transform="translate(${f(x)} ${f(y)}) rotate(${rot})">`;
    for (let i = 0; i < 5; i++) {
        s += `<ellipse cx="0" cy="${f(-r * 0.62)}" rx="${f(r * 0.42)}" ry="${f(r * 0.62)}" fill="${C.cream}" transform="rotate(${i * 72})" opacity=".96"/>`;
    }
    s += `<circle r="${f(r * 0.22)}" fill="${C.glow}"/></g>`;
    return s;
}

function lantern(x, y, s, stringTop) {
    return `<g transform="translate(${f(x)} ${f(y)}) scale(${s})">
      <circle cx="0" cy="34" r="90" fill="url(#lg)"/>
      <path d="M0 ${stringTop} V0" stroke="${C.gold}" stroke-width="1.6"/>
      <path d="M-11 0 H11 L8 -6 H-8Z" fill="${C.gold}"/>
      <path d="M-9 0 Q-30 34 -9 68 H9 Q30 34 9 0Z" fill="url(#lb)" stroke="${C.gold}" stroke-width="1.4"/>
      <path d="M0 0 Q-12 34 0 68 M0 0 Q12 34 0 68" stroke="${C.wine}" stroke-width="1" fill="none" opacity=".6"/>
      <path d="M-9 68 H9 L6 74 H-6Z" fill="${C.gold}"/>
      <path d="M0 74 V92" stroke="${C.gold}" stroke-width="1.6"/><circle cx="0" cy="96" r="3.5" fill="${C.gold2}"/>
    </g>`;
}

const lanternDefs = `<radialGradient id="lg">${stops([[0, C.glow, 0.6], [1, C.glow, 0]])}</radialGradient>
<linearGradient id="lb" x1="0" y1="0" x2="1" y2="0">${stops([[0, '#a8782f'], [0.45, C.gold2], [1, '#a8782f']])}</linearGradient>`;

/* ---------- 1. langit ---------- */
export function artSky() {
    const r = rng(7);
    let stars = '';
    for (let i = 0; i < 46; i++) {
        stars += `<circle cx="${f(r() * 640)}" cy="${f(r() * 430)}" r="${f(0.6 + r() * 1.3)}" fill="${C.cream}" opacity="${(0.25 + r() * 0.55).toFixed(2)}"/>`;
    }
    let lines = '';
    for (let y = 6; y < 1136; y += 11) lines += `<rect x="0" y="${y}" width="640" height="1" fill="${C.cream}" opacity=".05"/>`;
    return wrap(`
    <rect width="640" height="1136" fill="url(#sk)"/>
    <circle cx="320" cy="650" r="400" fill="url(#gl)"/>
    ${stars}
    <path d="M520 150 A34 34 0 1 0 540 214 A27 27 0 1 1 520 150Z" fill="${C.gold2}" opacity=".95"/>
    ${lines}`,
        `<linearGradient id="sk" x1="0" y1="0" x2="0" y2="1">${stops([[0, C.plum0], [0.3, C.plum1], [0.52, C.plum2], [0.7, C.wine2], [0.85, '#b5593f'], [1, C.ember]])}</linearGradient>
     <radialGradient id="gl">${stops([[0, C.glow, 0.55], [0.5, C.ember, 0.18], [1, C.ember, 0]])}</radialGradient>`);
}

/* ---------- 2. burung ---------- */
export function artBirds() {
    const bird = (x, y, s) => `<path d="M${x - 16 * s} ${y} Q${x - 8 * s} ${y - 12 * s} ${x} ${y} Q${x + 8 * s} ${y - 12 * s} ${x + 16 * s} ${y}" stroke="${C.gold2}" stroke-width="${f(2.2 * s)}" fill="none" stroke-linecap="round"/>`;
    return wrap(bird(120, 230, 1.2) + bird(168, 262, 0.9) + bird(96, 280, 0.75) + bird(420, 190, 0.7) + bird(452, 214, 0.55));
}

/* ---------- 3. pohon jauh ---------- */
export function artFar() {
    const r = rng(3);
    const col = '#56243f';
    let trees = '';
    for (let i = 0; i < 13; i++) trees += canopy(r, 20 + i * 50 + r() * 20, 880, 170 + r() * 110, col);
    trees += palm(60, 880, 250, 18, col) + palm(585, 880, 270, -22, col) + palm(470, 880, 200, 10, col);
    return wrap(`
    <path d="M0 790 C110 730 230 790 330 752 S560 718 640 770 V1136 H0Z" fill="${col}"/>
    ${trees}
    <rect x="0" y="860" width="640" height="276" fill="${col}"/>
    <rect x="0" y="700" width="640" height="200" fill="url(#hz)"/>`,
        `<linearGradient id="hz" x1="0" y1="0" x2="0" y2="1">${stops([[0, C.ember, 0], [1, C.ember, 0.35]])}</linearGradient>`);
}

/* ---------- 4. pohon tengah + pohon emas ---------- */
export function artMid() {
    const r = rng(11);
    const col = '#2f1024';
    let trees = '';
    for (let i = 0; i < 4; i++) trees += canopy(r, -10 + i * 55, 900, 330 + r() * 120, col);
    for (let i = 0; i < 4; i++) trees += canopy(r, 650 - i * 55, 900, 330 + r() * 120, col);
    trees += palm(150, 900, 300, -26, col) + palm(500, 900, 320, 30, col);

    const g = rng(21);
    let tree = '';
    const leaf = (x, y, a) => `<ellipse cx="${f(x)}" cy="${f(y)}" rx="3.6" ry="9" fill="${C.gold2}" transform="rotate(${f(a)} ${f(x)} ${f(y)})" opacity=".95"/>`;
    const br = (x, y, len, ang, d, w) => {
        const x2 = x + Math.cos(ang) * len, y2 = y - Math.sin(ang) * len;
        tree += `<path d="M${f(x)} ${f(y)} L${f(x2)} ${f(y2)}" stroke="${C.gold}" stroke-width="${f(w)}" stroke-linecap="round"/>`;
        if (d === 0) {
            tree += leaf(x2, y2, (90 - (ang * 180) / Math.PI) * -1 + 90) + `<circle cx="${f(x2)}" cy="${f(y2)}" r="2.6" fill="${C.cream}"/>`;
            return;
        }
        const n = d > 2 && g() > 0.45 ? 3 : 2;
        for (let k = 0; k < n; k++) {
            br(x2, y2, len * 0.76, ang + (k - (n - 1) / 2) * 0.66 + (g() - 0.5) * 0.22, d - 1, Math.max(1.2, w * 0.7));
        }
    };
    br(320, 600, 96, Math.PI / 2, 6, 10);

    return wrap(`
    ${trees}
    <g transform="translate(320 924) scale(.88) translate(-320 -924)"><circle cx="320" cy="430" r="260" fill="url(#tg)"/>${tree}</g>
    <rect x="0" y="880" width="640" height="256" fill="${col}"/>`,
        `<radialGradient id="tg">${stops([[0, C.glow, 0.42], [1, C.glow, 0]])}</radialGradient>`);
}

/* ---------- 5. rumah joglo ---------- */
export function artJoglo() {
    const roof = '#2a0f22', gold = C.gold;
    const tierPath = {
        low: 'M12 696 Q40 690 118 618 H522 Q600 690 628 696 L606 710 H34Z',
        mid: 'M98 618 L186 512 H454 L542 618Z',
        up: 'M172 512 L256 424 H384 L468 512Z',
        crown: 'M256 424 L320 352 L384 424Z',
    };
    let tiles = '';
    for (const k of Object.keys(tierPath)) {
        tiles += `<clipPath id="c_${k}"><path d="${tierPath[k]}"/></clipPath>`;
    }
    const hatch = (k, y0, y1, step) => {
        let h = '';
        for (let y = y0; y < y1; y += step) h += `<rect x="0" y="${y}" width="640" height="1.2" fill="${gold}" opacity=".28"/>`;
        return `<g clip-path="url(#c_${k})">${h}</g>`;
    };
    let pillars = '';
    for (const x of [112, 188, 258, 366, 442, 518]) {
        pillars += `<rect x="${x - 8}" y="708" width="16" height="152" fill="${C.wood}"/>
        <rect x="${x - 11}" y="708" width="22" height="9" fill="${gold}"/><rect x="${x - 11}" y="850" width="22" height="9" fill="${gold}"/>
        <rect x="${x - 2}" y="720" width="3" height="128" fill="${C.wood2}" opacity=".7"/>`;
    }
    let lattice = '';
    for (const [x0, x1] of [[120, 254], [374, 512]]) {
        lattice += `<rect x="${x0}" y="722" width="${x1 - x0}" height="132" fill="#26101a"/>`;
        for (let i = -140; i < 140; i += 16) {
            lattice += `<path d="M${x0 + i} 722 l132 132 M${x0 + i + 132} 722 l-132 132" stroke="${gold}" stroke-width="1" opacity=".3"/>`;
        }
        lattice += `<rect x="${x0}" y="722" width="${x1 - x0}" height="132" fill="none" stroke="${gold}" stroke-width="1.6" opacity=".8"/>`;
    }
    let garland = '';
    for (let x = 40; x < 610; x += 15) {
        garland += `<path d="M${x} 710 v${6 + ((x / 15) % 3) * 3}" stroke="${C.cream}" stroke-width=".8" opacity=".7"/><circle cx="${x}" cy="${722 + ((x / 15) % 3) * 3}" r="3" fill="${C.cream}" opacity=".9"/>`;
    }
    const finial = `<path d="M320 352 V318" stroke="${gold}" stroke-width="3"/><path d="M320 296 L331 316 L320 336 L309 316Z" fill="${C.gold2}"/><circle cx="320" cy="290" r="4" fill="${gold}"/>`;
    const ends = [[12, 696], [628, 696], [98, 618], [542, 618], [172, 512], [468, 512]]
        .map(([x, y]) => `<path d="M${x - 7} ${y} L${x} ${y - 20} L${x + 7} ${y}Z" fill="${gold}" opacity=".9"/>`).join('');

    return wrap(`
    <g transform="translate(320 964) scale(.88) translate(-320 -964) translate(0 40)">
      <rect x="0" y="884" width="640" height="300" fill="url(#gr)"/>
      <path d="M296 892 H344 L480 1110 H160Z" fill="url(#pt)"/>
      <path d="M296 892 L160 1110 M344 892 L480 1110" stroke="${C.gold2}" stroke-width="1.2" opacity=".5"/>
      <rect x="226" y="876" width="188" height="12" fill="${C.wood2}"/><rect x="206" y="888" width="228" height="12" fill="#55291f"/>
      <rect x="60" y="858" width="520" height="22" fill="#33161c"/><rect x="60" y="858" width="520" height="3" fill="${gold}"/>
      ${lattice}
      <path d="M274 860 V762 Q320 676 366 762 V860Z" fill="url(#dr)" stroke="${gold}" stroke-width="3"/>
      <path d="M320 700 V860" stroke="${C.wine}" stroke-width="2" opacity=".35"/>
      ${pillars}
      <defs>${tiles}</defs>
      <path d="${tierPath.low}" fill="${roof}" stroke="${gold}" stroke-width="2.4"/>${hatch('low', 622, 706, 9)}
      <path d="M26 704 Q320 692 614 704" stroke="${gold}" stroke-width="3" fill="none"/>
      <path d="${tierPath.mid}" fill="${roof}" stroke="${gold}" stroke-width="2.4"/>${hatch('mid', 522, 614, 9)}
      <path d="M104 612 H536" stroke="${gold}" stroke-width="3"/>
      <path d="${tierPath.up}" fill="${roof}" stroke="${gold}" stroke-width="2.4"/>${hatch('up', 430, 508, 9)}
      <path d="M178 506 H462" stroke="${gold}" stroke-width="3"/>
      <path d="${tierPath.crown}" fill="${roof}" stroke="${gold}" stroke-width="2.4"/>${hatch('crown', 360, 420, 8)}
      ${finial}${ends}${garland}
    </g>`,
        `<linearGradient id="gr" x1="0" y1="0" x2="0" y2="1">${stops([[0, '#2b1020'], [1, C.ink]])}</linearGradient>
     <linearGradient id="pt" x1="0" y1="0" x2="0" y2="1">${stops([[0, C.gold2, 0.5], [1, C.gold2, 0.1]])}</linearGradient>
     <linearGradient id="dr" x1="0" y1="0" x2="0" y2="1">${stops([[0, '#fff0c8'], [0.5, C.glow], [1, '#c8803f']])}</linearGradient>`);
}

/* ---------- 6. sulur & daun palem ---------- */
export function artVines() {
    const col = '#241030', edge = C.gold;
    const r = rng(5);
    let s = '';
    for (const [x, y, len, ang] of [[-10, -10, 330, 0.55], [-10, -10, 300, 0.95], [-10, 30, 250, 0.22], [-10, -10, 230, 1.3]]) s += frond(x, y, len, ang, col, edge);
    for (const [x, y, len, ang] of [[650, -10, 330, Math.PI - 0.55], [650, -10, 300, Math.PI - 0.95], [650, 30, 250, Math.PI - 0.22], [650, -10, 230, Math.PI - 1.3]]) s += frond(x, y, len, ang, col, edge);
    for (const x0 of [70, 140, 210, 430, 500, 575]) {
        const len = 90 + r() * 170;
        s += `<path d="M${x0} -4 C${x0 + 18} ${len * 0.3} ${x0 - 18} ${len * 0.6} ${x0 + 6} ${len}" stroke="${col}" stroke-width="3" fill="none"/>`;
        for (let t = 0.2; t < 1; t += 0.2) {
            const yy = len * t, xx = x0 + (t % 0.4 < 0.2 ? 8 : -8);
            s += `<ellipse cx="${f(xx)}" cy="${f(yy)}" rx="9" ry="4.5" fill="${col}" transform="rotate(${t % 0.4 < 0.2 ? 28 : -28} ${f(xx)} ${f(yy)})"/>`;
        }
    }
    return wrap(s);
}

/* ---------- 7. pohon depan + lampion + bunga ---------- */
export function artFront() {
    const col = C.ink;
    const r = rng(17);
    let s = '';
    // batang kiri & kanan
    s += `<path d="M-20 1136 L-20 280 Q40 560 70 760 Q92 960 150 1136Z" fill="${col}"/>`;
    s += `<path d="M-10 360 Q90 330 190 262 Q215 246 232 228" stroke="${col}" stroke-width="16" fill="none" stroke-linecap="round"/>`;
    s += `<path d="M660 1136 L660 360 Q600 620 570 800 Q550 980 500 1136Z" fill="${col}"/>`;
    s += `<path d="M650 430 Q560 420 470 372 Q440 356 420 336" stroke="${col}" stroke-width="14" fill="none" stroke-linecap="round"/>`;
    for (let i = 0; i < 9; i++) {
        s += `<ellipse cx="${f(-10 + r() * 190)}" cy="${f(40 + r() * 170)}" rx="${f(50 + r() * 50)}" ry="${f(22 + r() * 22)}" fill="${col}"/>`;
        s += `<ellipse cx="${f(450 + r() * 200)}" cy="${f(60 + r() * 170)}" rx="${f(50 + r() * 50)}" ry="${f(22 + r() * 22)}" fill="${col}"/>`;
    }
    s += lantern(150, 290, 1.25, -42) + lantern(500, 372, 1.05, -40);
    // bunga kamboja & melati di bawah
    let fl = '';
    const spots = [[40, 1070], [92, 1036], [28, 1010], [130, 1090], [600, 1060], [548, 1090], [612, 1000], [575, 1025]];
    spots.forEach(([x, y], i) => { fl += `<ellipse cx="${x + 26}" cy="${y + 14}" rx="38" ry="10" fill="${col}" transform="rotate(${i % 2 ? -24 : 24} ${x} ${y})"/>` + flower(x, y, 17 + (i % 3) * 3, i * 31); });
    s += `<rect x="-5" y="1050" width="650" height="100" fill="${col}"/>` + fl;
    return wrap(s, lanternDefs);
}

/* ---------- 8. pendopo bagian belakang (kelir, gunungan, gong) ---------- */
export function artPendopo() {
    const gold = C.gold;
    let lattice = '';
    for (const [x0, x1] of [[0, 112], [528, 640]]) {
        lattice += `<rect x="${x0}" y="430" width="${x1 - x0}" height="470" fill="#2a1019"/>`;
        for (let i = -470; i < 120; i += 22) lattice += `<path d="M${x0 + i} 430 l470 470 M${x0 + i + 470} 430 l-470 470" stroke="${gold}" stroke-width="1" opacity=".26"/>`;
    }
    let beams = '';
    for (let i = 0; i < 7; i++) beams += `<rect x="${i * 4}" y="${i * 58}" width="${640 - i * 8}" height="26" fill="${i % 2 ? '#2f1220' : '#3a1626'}"/><rect x="${i * 4}" y="${i * 58 + 26}" width="${640 - i * 8}" height="2" fill="${gold}" opacity=".55"/>`;
    let floorLines = '';
    for (let i = -8; i <= 8; i++) floorLines += `<path d="M320 900 L${320 + i * 130} 1136" stroke="${gold}" stroke-width="1" opacity=".22"/>`;
    for (const y of [925, 955, 995, 1045, 1105]) floorLines += `<rect x="0" y="${y}" width="640" height="1" fill="${gold}" opacity=".22"/>`;
    const wayang = (x, flip) => `<g transform="translate(${x} 700) scale(${flip} 1)" fill="#1f0b18">
        <ellipse cx="0" cy="-70" rx="13" ry="16"/><path d="M-9 -88 L0 -112 L9 -88Z"/><path d="M-20 -54 Q0 -66 20 -54 L26 40 Q0 62 -26 40Z"/>
        <path d="M18 -48 Q50 -20 62 -70" stroke="#1f0b18" stroke-width="5" fill="none"/><path d="M-26 40 L-44 110 H44 L26 40Z"/></g>`;
    return wrap(`
    <rect width="640" height="1136" fill="url(#wl)"/>
    ${beams}
    ${lattice}
    <rect x="132" y="470" width="376" height="380" rx="8" fill="${C.wood}" stroke="${gold}" stroke-width="5"/>
    <rect x="146" y="484" width="348" height="352" rx="4" fill="url(#kl)"/>
    ${wayang(220, 1)}${wayang(420, -1)}
    <path d="M320 508 C366 572 404 640 396 744 C392 806 362 834 320 840 C278 834 248 806 244 744 C236 640 274 572 320 508Z" fill="#1f0b18" stroke="${gold}" stroke-width="2"/>
    <path d="M320 640 Q358 660 358 724 V820 H282 V724 Q282 660 320 640Z" fill="none" stroke="${C.gold2}" stroke-width="2" opacity=".85"/>
    <path d="M320 548 V640 M320 580 Q296 566 290 546 M320 580 Q344 566 350 546 M320 606 Q290 596 280 574 M320 606 Q350 596 360 574" stroke="${C.gold2}" stroke-width="2" fill="none" opacity=".85"/>
    <circle cx="320" cy="758" r="14" fill="${gold}" opacity=".9"/>
    <rect x="0" y="880" width="640" height="256" fill="url(#fl)"/>
    ${floorLines}
    <path d="M280 900 H360 L470 1136 H170Z" fill="${C.wine}" stroke="${gold}" stroke-width="2"/>
    <path d="M296 900 L196 1136 M344 900 L444 1136" stroke="${gold}" stroke-width="1.2" opacity=".5"/>
    <g>
      <rect x="520" y="600" width="12" height="300" fill="${C.wood}"/><rect x="606" y="600" width="12" height="300" fill="${C.wood}"/><rect x="512" y="594" width="114" height="14" fill="${C.wood2}" stroke="${gold}"/>
      <path d="M569 608 V664" stroke="${gold}" stroke-width="2"/><circle cx="569" cy="730" r="66" fill="url(#gg)" stroke="#8a5f22" stroke-width="3"/><circle cx="569" cy="730" r="22" fill="#a8782f" stroke="${C.gold2}"/>
      <rect x="510" y="896" width="120" height="14" fill="${C.wood2}"/>
    </g>
    <g>
      <rect x="28" y="640" width="10" height="260" fill="${C.wood}"/><rect x="106" y="640" width="10" height="260" fill="${C.wood}"/><rect x="20" y="634" width="104" height="12" fill="${C.wood2}" stroke="${gold}"/>
      <path d="M72 646 V690" stroke="${gold}" stroke-width="2"/><circle cx="72" cy="745" r="52" fill="url(#gg)" stroke="#8a5f22" stroke-width="3"/><circle cx="72" cy="745" r="17" fill="#a8782f" stroke="${C.gold2}"/>
      <rect x="14" y="896" width="116" height="14" fill="${C.wood2}"/>
    </g>
    <rect width="640" height="1136" fill="url(#vg)"/>`,
        `<linearGradient id="wl" x1="0" y1="0" x2="0" y2="1">${stops([[0, '#24101c'], [0.5, '#3a1424'], [1, '#2a0f1c']])}</linearGradient>
     <radialGradient id="kl">${stops([[0, '#fff5d6'], [0.6, '#f0cf8e'], [1, '#c8863f']])}</radialGradient>
     <linearGradient id="fl" x1="0" y1="0" x2="0" y2="1">${stops([[0, '#3a1626'], [1, C.ink]])}</linearGradient>
     <radialGradient id="gg" cx=".4" cy=".35">${stops([[0, C.gold2], [0.6, C.gold], [1, '#8a5f22']])}</radialGradient>
     <radialGradient id="vg" cx=".5" cy=".55" r=".75">${stops([[0.55, '#000', 0], [1, '#000', 0.55]])}</radialGradient>`);
}

/* ---------- 9. pendopo bagian depan (tumpang sari, lampu, soko guru) ---------- */
export function artFrame() {
    const gold = C.gold;
    let beams = '';
    const widths = [240, 320, 400, 480, 560, 640];
    widths.forEach((w, i) => {
        const y = 300 + i * 38;
        beams += `<rect x="${(640 - w) / 2}" y="${y}" width="${w}" height="34" fill="${i % 2 ? '#2f1220' : '#3d1828'}"/>
        <rect x="${(640 - w) / 2}" y="${y + 32}" width="${w}" height="2.4" fill="${gold}"/>`;
        for (let x = (640 - w) / 2 + 10; x < (640 + w) / 2 - 8; x += 22) beams += `<rect x="${x}" y="${y + 8}" width="8" height="14" fill="${gold}" opacity=".35"/>`;
    });
    let band = `<rect x="0" y="528" width="640" height="46" fill="#33121f"/><rect x="0" y="528" width="640" height="3" fill="${gold}"/><rect x="0" y="571" width="640" height="3" fill="${gold}"/>`;
    for (let x = 14; x < 640; x += 28) band += `<path d="M${x} 551 l9 -14 l9 14 l-9 14Z" fill="${gold}" opacity=".6"/>`;
    const pillar = (x, w) => `<rect x="${x - w / 2}" y="574" width="${w}" height="570" fill="url(#pl)"/>
        <rect x="${x - w / 2 - 6}" y="574" width="${w + 12}" height="16" fill="${gold}"/><rect x="${x - w / 2 - 3}" y="600" width="${w + 6}" height="8" fill="${gold}" opacity=".7"/>
        <rect x="${x - w / 2 - 6}" y="1060" width="${w + 12}" height="14" fill="${gold}"/>`;
    const lamp = (x) => `<path d="M${x} 574 V650" stroke="${gold}" stroke-width="2"/>
        <circle cx="${x}" cy="690" r="64" fill="url(#lm)"/>
        <path d="M${x - 14} 650 H${x + 14} L${x + 10} 642 H${x - 10}Z" fill="${gold}"/>
        <path d="M${x - 11} 650 Q${x - 36} 690 ${x - 11} 730 H${x + 11} Q${x + 36} 690 ${x + 11} 650Z" fill="url(#lf)" stroke="${gold}" stroke-width="1.6"/>
        <path d="M${x - 11} 730 H${x + 11} L${x + 7} 738 H${x - 7}Z" fill="${gold}"/>`;
    return wrap(`
    ${beams}${band}
    ${pillar(36, 70)}${pillar(604, 70)}${pillar(170, 46)}${pillar(470, 46)}
    ${lamp(238)}${lamp(402)}`,
        `<linearGradient id="pl" x1="0" y1="0" x2="1" y2="0">${stops([[0, '#2c120f'], [0.45, '#6b3a2a'], [1, '#2c120f']])}</linearGradient>
     <radialGradient id="lm">${stops([[0, C.glow, 0.55], [1, C.glow, 0]])}</radialGradient>
     <linearGradient id="lf" x1="0" y1="0" x2="1" y2="0">${stops([[0, '#a8782f'], [0.5, C.gold2], [1, '#a8782f']])}</linearGradient>`);
}
