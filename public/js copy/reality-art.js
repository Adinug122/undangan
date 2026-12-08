// Ilustrasi SVG buatan sendiri (tanpa aset luar) untuk adegan parallax bertema
// "Reality Club Presents..." : jalan malam, marquee bioskop, neon merah & teal.
// Semua lapisan berukuran 640x1136 dan punya width/height eksplisit supaya
// Safari iOS & Firefox bisa menggambarnya ke canvas.
//
// WARNA: nilai di bawah diambil (sampling piksel) dari cover album
// "Reality Club Presents..." (2023). Ubah warna adegan di objek C ini.

export const ART_W = 640;
export const ART_H = 1136;

export const C = {
    black: '#070C04',   // latar paling gelap (hitam kehijauan film)
    ink: '#0F140A',     // bayangan bangunan
    night: '#1B2D20',   // abu-hijau gelap untuk dinding / langit dekat horizon
    red: '#F81006',     // neon merah (inti tabung)
    red2: '#FC3A1E',    // merah-oranye untuk garis cahaya jalan (long exposure)
    deep: '#6B0702',    // halo merah gelap
    maroon: '#491108',  // merah marun gelap (tirai)
    brick: '#763520',   // bata gelap (lantai)
    teal: '#3EC2A8',    // neon teal (tabung hijau-biru)
    teal2: '#63C1B3',   // teal terang
    paper: '#E1EAF0',   // putih marquee
    amber: '#D58C4A',   // cahaya hangat pintu & lantai
    tan: '#8A663C',     // kusen kayu
    ash: '#C0BFAB',
    text: '#282F2D',    // tinta teks di marquee
};

// nama mempelai untuk teks di marquee (diisi dari WEDDING_CONFIG)
let NAMES = { groom: 'Aditya', bride: 'Sekar' };
export function setNames(n = {}) {
    if (n.groom) NAMES.groom = String(n.groom).slice(0, 14);
    if (n.bride) NAMES.bride = String(n.bride).slice(0, 14);
}
const esc = (s) => String(s).replace(/[&<>"']/g, (m) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m]));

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

// tabung neon: beberapa goresan bertumpuk (halo -> inti terang), tanpa filter supaya ringan
function neon(d, col, w = 4, core = '#fff4ee') {
    return `<g fill="none" stroke-linecap="round" stroke-linejoin="round">
      <path d="${d}" stroke="${col}" stroke-width="${f(w * 6)}" opacity=".08"/>
      <path d="${d}" stroke="${col}" stroke-width="${f(w * 3.4)}" opacity=".16"/>
      <path d="${d}" stroke="${col}" stroke-width="${f(w * 1.8)}" opacity=".34"/>
      <path d="${d}" stroke="${col}" stroke-width="${f(w)}"/>
      <path d="${d}" stroke="${core}" stroke-width="${f(w * 0.32)}" opacity=".8"/></g>`;
}

function bulb(x, y, r, col = C.amber) {
    return `<circle cx="${f(x)}" cy="${f(y)}" r="${f(r * 4)}" fill="url(#bh)" opacity=".7"/><circle cx="${f(x)}" cy="${f(y)}" r="${f(r)}" fill="${col}"/><circle cx="${f(x)}" cy="${f(y)}" r="${f(r * 0.45)}" fill="#fff7e6"/>`;
}
const bulbDefs = `<radialGradient id="bh">${stops([[0, C.amber, 0.65], [1, C.amber, 0]])}</radialGradient>`;

function windowsGrid(r, x0, y0, cols, rows, w, h, gx, gy, lit = 0.35) {
    let s = '';
    for (let i = 0; i < cols; i++) {
        for (let j = 0; j < rows; j++) {
            const on = r() < lit;
            s += `<rect x="${f(x0 + i * gx)}" y="${f(y0 + j * gy)}" width="${w}" height="${h}" fill="${on ? C.amber : C.night}" opacity="${on ? (0.35 + r() * 0.5).toFixed(2) : '.5'}"/>`;
        }
    }
    return s;
}

/* ---------- 1. langit malam ---------- */
export function artSky() {
    const r = rng(7);
    let stars = '';
    for (let i = 0; i < 34; i++) {
        stars += `<circle cx="${f(r() * 640)}" cy="${f(r() * 380)}" r="${f(0.5 + r() * 1.0)}" fill="${C.paper}" opacity="${(0.12 + r() * 0.35).toFixed(2)}"/>`;
    }
    let lines = '';
    for (let y = 4; y < 1136; y += 9) lines += `<rect x="0" y="${y}" width="640" height="1" fill="${C.paper}" opacity=".025"/>`;
    return wrap(`
    <rect width="640" height="1136" fill="url(#sk)"/>
    <ellipse cx="320" cy="860" rx="440" ry="320" fill="url(#rg)"/>
    <ellipse cx="60" cy="560" rx="260" ry="320" fill="url(#tg)"/>
    ${stars}${lines}`,
        `<linearGradient id="sk" x1="0" y1="0" x2="0" y2="1">${stops([[0, '#020402'], [0.34, C.black], [0.66, C.ink], [0.86, C.night], [1, C.ink]])}</linearGradient>
         <radialGradient id="rg">${stops([[0, C.red, 0.3], [0.5, C.deep, 0.18], [1, C.deep, 0]])}</radialGradient>
         <radialGradient id="tg">${stops([[0, C.teal, 0.16], [1, C.teal, 0]])}</radialGradient>`);
}

/* ---------- 2. bokeh lampu kota (melayang pelan) ---------- */
export function artBokeh() {
    const r = rng(9);
    const cols = [C.red, C.teal, C.amber, C.red2, C.teal2];
    let s = '';
    for (let i = 0; i < 30; i++) {
        const col = cols[Math.floor(r() * cols.length)];
        const x = r() * 640, y = 330 + r() * 640, rad = 9 + r() * 30;
        s += `<circle cx="${f(x)}" cy="${f(y)}" r="${f(rad)}" fill="${col}" fill-opacity="${(0.05 + r() * 0.12).toFixed(2)}" stroke="${col}" stroke-opacity=".28" stroke-width="1.2"/>`;
    }
    return wrap(s);
}

/* ---------- 3. siluet kota jauh ---------- */
export function artFar() {
    const r = rng(3);
    let b = '';
    let x = -10;
    while (x < 650) {
        const w = 42 + r() * 46, h = 150 + r() * 230, y = 900 - h;
        b += `<rect x="${f(x)}" y="${f(y)}" width="${f(w)}" height="${f(h + 10)}" fill="#0B1007"/>`;
        b += windowsGrid(r, x + 7, y + 14, Math.max(1, Math.floor((w - 12) / 12)), Math.floor((h - 24) / 17), 4, 7, 12, 17, 0.2);
        if (r() < 0.3) b += neon(`M${f(x)} ${f(y)} H${f(x + w)}`, r() < 0.5 ? C.teal : C.red, 1.6);
        x += w + 3 + r() * 6;
    }
    return wrap(`
    <rect x="0" y="880" width="640" height="256" fill="#0B1007"/>
    ${b}
    <rect x="0" y="700" width="640" height="210" fill="url(#hz)"/>`,
        `<linearGradient id="hz" x1="0" y1="0" x2="0" y2="1">${stops([[0, C.red, 0], [1, C.red, 0.18]])}</linearGradient>`);
}

/* ---------- 4. gedung samping + tabung neon vertikal ---------- */
export function artMid() {
    const r = rng(11);
    const left = `<rect x="-10" y="300" width="214" height="620" fill="#0A0F07"/>${windowsGrid(r, 14, 330, 6, 14, 14, 22, 30, 38, 0.28)}`;
    const right = `<rect x="436" y="250" width="214" height="670" fill="#0A0F07"/>${windowsGrid(r, 456, 280, 6, 15, 14, 22, 30, 38, 0.3)}`;
    // papan tabung vertikal: dua garis teal mengapit satu garis merah
    const tube = (x, y0, y1) => `<path d="M${x - 14} ${y0 + 40} V${y0 + 6} M${x + 14} ${y0 + 40} V${y0 + 6}" stroke="${C.tan}" stroke-width="3" opacity=".6"/>`
        + neon(`M${x - 14} ${y0} V${y1}`, C.teal, 3.4) + neon(`M${x + 14} ${y0} V${y1}`, C.teal, 3.4) + neon(`M${x} ${y0 + 10} V${y1 - 10}`, C.red, 3.4);
    return wrap(`
    ${left}${right}
    ${tube(96, 120, 360)}
    ${neon('M436 262 H650', C.red, 2.6)}
    ${neon('M-10 312 H204', C.teal, 2.6)}
    <rect x="0" y="880" width="640" height="256" fill="${C.black}"/>`);
}

/* ---------- 5. bioskop: marquee, papan neon, pintu bercahaya ---------- */
export function artTheater() {
    const r = rng(21);
    const G = 900;
    const yTop = (x) => (x <= 300 ? 650 : 650 - (x - 300) * 0.142);
    const yBot = (x) => (x <= 300 ? 752 : 752 - (x - 300) * 0.129);

    // badan gedung
    let body = `<rect x="70" y="430" width="500" height="${G - 430}" fill="url(#bd)"/>`;
    body += `<rect x="70" y="430" width="500" height="6" fill="${C.night}"/>`;
    body += windowsGrid(r, 92, 462, 11, 4, 20, 32, 42, 46, 0.22);

    // papan neon vertikal (kanan) - guratan kursif abstrak
    const blade = `<rect x="430" y="30" width="86" height="420" rx="6" fill="#0A0204" opacity=".7"/>`
        + neon('M512 30 V440', C.red, 3.6)
        + neon('M474 128 C418 118 408 214 440 276 C462 318 502 316 506 274 C510 234 470 214 452 250', C.red, 4.6)
        + neon('M440 348 C456 326 474 340 470 372 C466 404 448 414 444 392 C462 386 496 372 502 414 L506 436', C.red, 4.2)
        + neon('M452 62 C470 52 492 64 488 88', C.red, 3.6);

    // papan teal-merah-teal (kiri), seperti tabung "11"
    const tube = (x, y0, y1) => neon(`M${x - 14} ${y0} V${y1}`, C.teal, 3.6) + neon(`M${x + 14} ${y0} V${y1}`, C.teal, 3.6) + neon(`M${x} ${y0 + 14} V${y1 - 14}`, C.red, 3.6)
        + `<path d="M${x - 14} ${y1} V${y1 + 20} H${x + 14} V${y1}" stroke="${C.tan}" stroke-width="3" fill="none" opacity=".6"/>`;

    // marquee
    const poly = `M30 650 H300 L610 606 V712 L300 752 H30Z`;
    let bulbs = '';
    for (let x = 40; x <= 600; x += 20) bulbs += `<circle cx="${x}" cy="${f(yBot(x) + 6)}" r="2.6" fill="#fff3d6"/>`;
    let leftLines = '', rightLines = '';
    for (let i = 0; i < 7; i++) {
        const y = 668 + i * 11.5, w = 70 + r() * 70;
        leftLines += `<rect x="50" y="${f(y)}" width="${f(w)}" height="3.4" rx="1.7" fill="${C.text}" opacity="${i === 0 ? 0.85 : 0.55}"/>`;
        const x1 = 410, x2 = 410 + 60 + r() * 100;
        rightLines += `<path d="M${x1} ${f(y - (x1 - 300) * 0.136)} L${f(x2)} ${f(y - (x2 - 300) * 0.136)}" stroke="${C.text}" stroke-width="3.4" stroke-linecap="round" opacity="${i === 0 ? 0.85 : 0.55}"/>`;
    }
    // lockup nama: sans tebal + skrip miring (seperti wordmark di marquee)
    const g = esc(NAMES.groom), b = esc(NAMES.bride);
    const fs = Math.min(44, 222 / (g.length * 0.56 + 0.2 + b.length * 0.6));
    const wG = g.length * fs * 0.56, wB = b.length * fs * 1.25 * 0.48;
    const sx = 320 - (wG + 8 + wB) / 2 - 4;
    const lockup = `<text x="${f(sx)}" y="712" font-family="'Helvetica Neue',Helvetica,Arial,sans-serif" font-weight="800" font-size="${f(fs)}" letter-spacing="${f(-fs * 0.04)}" fill="${C.text}">${g}</text>
      <text x="${f(sx + wG + 8)}" y="716" font-family="'Snell Roundhand','Brush Script MT','Segoe Script','Lucida Handwriting',cursive" font-style="italic" font-weight="700" font-size="${f(fs * 1.25)}" fill="${C.text}">${b}</text>
      <text x="${f(sx + wG + 8 + wB + 6)}" y="${f(yBot(sx + wG + wB) - 6)}" font-family="Georgia,'Times New Roman',serif" font-style="italic" font-size="12" fill="${C.text}">Presents…</text>`;

    // pintu masuk bercahaya
    const door = `<path d="M262 900 V772 Q262 756 278 756 H362 Q378 756 378 772 V900Z" fill="url(#dr)" stroke="${C.tan}" stroke-width="5"/>
      <path d="M262 900 H378 L470 1030 H170Z" fill="url(#sp)"/>
      <path d="M296 900 L270 1010 M344 900 L370 1010" stroke="${C.amber}" stroke-width="1" opacity=".35"/>
      <rect x="296" y="840" width="48" height="60" fill="${C.deep}" opacity=".55"/>`;

    // kotak poster kiri (neon 'C') & kanan (garis warna-warni)
    const boxL = `<rect x="78" y="772" width="64" height="112" rx="3" fill="#0A0F07" stroke="${C.amber}" stroke-width="3"/>`
        + neon('M124 806 C100 798 92 826 104 842 C112 852 128 848 130 832 C124 822 110 828 114 842', C.red, 3);
    let stripes = '';
    [C.teal, C.paper, C.red, C.amber, C.teal2].forEach((c, i) => { stripes += `<rect x="${492 + i * 9}" y="760" width="7" height="92" fill="${c}" opacity=".85"/>`; });
    const boxR = `<rect x="486" y="752" width="58" height="108" rx="3" fill="#0A0F07" stroke="${C.amber}" stroke-width="3"/>${stripes}`;

    // lampu jalan kecil & bollard
    const lamp = `<rect x="220" y="800" width="5" height="100" fill="${C.black}"/><circle cx="222.5" cy="792" r="9" fill="${C.amber}"/>${bulb(222.5, 792, 5)}`;
    let bollards = '';
    for (const x of [96, 156, 214, 426, 484, 544]) bollards += `<rect x="${x}" y="888" width="9" height="34" rx="3" fill="${C.black}"/><rect x="${x}" y="888" width="9" height="3" fill="${C.amber}" opacity=".7"/>`;

    // jalan / trotoar berpetak
    let floorLines = '';
    for (let i = -9; i <= 9; i++) floorLines += `<path d="M320 900 L${320 + i * 120} 1136" stroke="${C.amber}" stroke-width="1" opacity=".16"/>`;
    for (const y of [918, 946, 986, 1040, 1110]) floorLines += `<rect x="0" y="${y}" width="640" height="1" fill="${C.amber}" opacity=".16"/>`;

    return wrap(`
    ${blade}
    ${body}
    ${tube(210, 90, 340)}
    ${neon('M70 430 H570', C.teal, 2.4)}
    <rect x="0" y="${G}" width="640" height="236" fill="url(#gr)"/>
    ${floorLines}
    <path d="${poly}" fill="url(#mq)" stroke="${C.paper}" stroke-width="2"/>
    ${neon('M22 646 H300 L618 602', C.teal, 3.2)}
    ${neon('M22 756 H300 L618 716', C.teal, 2)}
    ${leftLines}${rightLines}${lockup}${bulbs}
    ${boxL}${boxR}${door}${lamp}${bollards}`,
        `${bulbDefs}
         <linearGradient id="bd" x1="0" y1="0" x2="0" y2="1">${stops([[0, '#151C10'], [1, C.black]])}</linearGradient>
         <linearGradient id="gr" x1="0" y1="0" x2="0" y2="1">${stops([[0, C.brick, 0.55], [0.4, '#2a140c'], [1, C.black]])}</linearGradient>
         <linearGradient id="mq" x1="0" y1="0" x2="1" y2="0">${stops([[0, '#B9C4CB'], [0.35, C.paper], [0.7, '#F3F8FB'], [1, '#C6D0D6']])}</linearGradient>
         <linearGradient id="dr" x1="0" y1="0" x2="0" y2="1">${stops([[0, '#8A5A2B'], [0.45, C.amber], [1, '#F2C08A']])}</linearGradient>
         <linearGradient id="sp" x1="0" y1="0" x2="0" y2="1">${stops([[0, C.amber, 0.5], [1, C.amber, 0]])}</linearGradient>`);
}

/* ---------- 6. kabel gantung + bohlam (dekat kamera) ---------- */
export function artWires() {
    const q = (p0, p1, p2, t) => (1 - t) * (1 - t) * p0 + 2 * (1 - t) * t * p1 + t * t * p2;
    let s = '';
    const cables = [
        { a: [-10, 90], c: [320, 290], b: [650, 70], n: 12 },
        { a: [-10, 190], c: [300, 400], b: [650, 170], n: 10 },
    ];
    for (const L of cables) {
        s += `<path d="M${L.a[0]} ${L.a[1]} Q${L.c[0]} ${L.c[1]} ${L.b[0]} ${L.b[1]}" stroke="${C.ink}" stroke-width="3" fill="none"/>`;
        for (let i = 1; i < L.n; i++) {
            const t = i / L.n;
            const x = q(L.a[0], L.c[0], L.b[0], t), y = q(L.a[1], L.c[1], L.b[1], t);
            s += `<path d="M${f(x)} ${f(y)} v12" stroke="${C.ink}" stroke-width="1.6"/>` + bulb(x, y + 18, 4.2, i % 3 === 0 ? C.teal2 : C.amber);
        }
    }
    // sudut gedung gelap atas
    s += `<path d="M-10 -10 H150 L96 70 L-10 110Z" fill="${C.black}"/><path d="M650 -10 H500 L560 80 L650 120Z" fill="${C.black}"/>`;
    s += neon('M-10 110 L96 70 L150 -10', C.teal, 2.6) + neon('M650 120 L560 80 L500 -10', C.red, 2.6);
    return wrap(s, bulbDefs);
}

/* ---------- 7. tepi gedung dekat + garis cahaya jalan ---------- */
export function artFront() {
    const col = C.black;
    let s = '';
    s += `<path d="M-20 1136 V230 H66 L96 520 Q112 820 170 1136Z" fill="${col}"/>`;
    s += `<path d="M660 1136 V300 H576 L548 560 Q530 860 480 1136Z" fill="${col}"/>`;
    s += neon('M66 230 L96 520 Q112 820 170 1136', C.red, 2.6);
    s += neon('M576 300 L548 560 Q530 860 480 1136', C.teal, 2.6);
    // garis cahaya lampu mobil (long exposure) di jalan
    const streak = (d, w, a) => `<path d="${d}" stroke="url(#st)" stroke-width="${w}" opacity="${a}" fill="none" stroke-linecap="round"/>`;
    s += streak('M690 1000 C520 1040 380 1090 220 1160', 30, 0.9);
    s += streak('M700 1056 C540 1090 420 1120 300 1170', 16, 0.75);
    s += streak('M690 944 C560 990 450 1040 340 1100', 10, 0.55);
    s += streak('M-60 1090 C60 1100 160 1120 250 1150', 14, 0.45);
    s += `<rect x="-5" y="1090" width="650" height="60" fill="${col}" opacity=".55"/>`;
    return wrap(s,
        `<linearGradient id="st" x1="1" y1="0" x2="0" y2="1">${stops([[0, C.red2, 0], [0.35, C.red2, 1], [0.7, C.red, 0.7], [1, C.red, 0]])}</linearGradient>`);
}

/* ---------- 8. lobi bioskop (tirai merah, hati neon, lantai berpola) ---------- */
export function artLobby() {
    // lipatan tirai
    const curtain = (x0, x1, flip) => {
        let s = `<rect x="${x0}" y="360" width="${x1 - x0}" height="540" fill="url(#cv)"/>`;
        const n = 7, w = (x1 - x0) / n;
        for (let i = 0; i < n; i++) {
            const x = x0 + i * w;
            s += `<path d="M${f(x)} 360 Q${f(x + w * 0.5)} 640 ${f(x)} 900 H${f(x + w * 0.5)} Q${f(x + w)} 640 ${f(x + w * 0.5)} 360Z" fill="${i % 2 ? C.deep : C.maroon}" opacity=".85"/>`;
            s += `<path d="M${f(x + w * 0.5)} 360 Q${f(x + w)} 640 ${f(x + w * 0.5)} 900" stroke="${C.red}" stroke-width="1.2" fill="none" opacity=".4"/>`;
        }
        return s;
    };
    let valance = `<rect x="0" y="352" width="640" height="46" fill="${C.deep}"/><rect x="0" y="352" width="640" height="3" fill="${C.red}"/>`;
    for (let x = 0; x < 640; x += 40) valance += `<path d="M${x} 398 a20 20 0 0 0 40 0Z" fill="${C.deep}"/><path d="M${x} 398 a20 20 0 0 0 40 0" stroke="${C.red}" stroke-width="1.4" fill="none" opacity=".7"/>`;

    // lantai berpetak + karpet merah
    let floorLines = '';
    for (let i = -8; i <= 8; i++) floorLines += `<path d="M320 900 L${320 + i * 130} 1136" stroke="${C.amber}" stroke-width="1" opacity=".26"/>`;
    for (const y of [925, 955, 995, 1045, 1105]) floorLines += `<rect x="0" y="${y}" width="640" height="1" fill="${C.amber}" opacity=".26"/>`;

    const heart = 'M320 640 C246 586 236 520 278 504 C300 496 316 508 320 524 C324 508 340 496 362 504 C404 520 394 586 320 640Z';
    const ring = 'M196 568 a124 124 0 1 0 248 0 a124 124 0 1 0 -248 0';

    return wrap(`
    <rect width="640" height="1136" fill="url(#wl)"/>
    <ellipse cx="320" cy="600" rx="150" ry="260" fill="url(#bk)"/>
    ${curtain(0, 232)}${curtain(408, 640)}${valance}
    ${neon(ring, C.teal, 3.4)}
    ${neon(heart, C.red, 5)}
    <rect x="0" y="880" width="640" height="256" fill="url(#fl)"/>
    ${floorLines}
    <path d="M284 900 H356 L470 1136 H170Z" fill="${C.deep}" stroke="${C.amber}" stroke-width="2"/>
    <path d="M300 900 L212 1136 M340 900 L428 1136" stroke="${C.amber}" stroke-width="1.2" opacity=".5"/>
    ${bulb(24, 740, 6)}${bulb(616, 740, 6)}
    <rect width="640" height="1136" fill="url(#vg)"/>`,
        `${bulbDefs}
         <linearGradient id="wl" x1="0" y1="0" x2="0" y2="1">${stops([[0, '#0B1007'], [0.5, '#16100C'], [1, C.black]])}</linearGradient>
         <radialGradient id="bk">${stops([[0, C.red, 0.42], [0.55, C.deep, 0.22], [1, C.deep, 0]])}</radialGradient>
         <linearGradient id="cv" x1="0" y1="0" x2="0" y2="1">${stops([[0, C.maroon], [1, '#2a0804']])}</linearGradient>
         <linearGradient id="fl" x1="0" y1="0" x2="0" y2="1">${stops([[0, C.brick, 0.7], [0.3, '#2a140c'], [1, C.black]])}</linearGradient>
         <radialGradient id="vg" cx=".5" cy=".5" r=".78">${stops([[0.5, '#000', 0], [1, '#000', 0.6]])}</radialGradient>`);
}

/* ---------- 9. bingkai depan: langit-langit, pilar, lampu dinding ---------- */
export function artFrame() {
    let beams = '';
    const widths = [240, 320, 400, 480, 560, 640];
    widths.forEach((w, i) => {
        const y = 300 + i * 38, x0 = (640 - w) / 2;
        beams += `<rect x="${x0}" y="${y}" width="${w}" height="34" fill="${i % 2 ? '#0B1007' : '#141B10'}"/>
        <rect x="${x0}" y="${y + 31}" width="${w}" height="6" fill="${C.red}" opacity=".28"/>
        <rect x="${x0}" y="${y + 32}" width="${w}" height="2.4" fill="${C.red}"/>`;
        for (let x = x0 + 14; x < x0 + w - 8; x += 28) beams += `<circle cx="${x}" cy="${y + 15}" r="2.4" fill="${C.amber}" opacity=".6"/>`;
    });
    let band = `<rect x="0" y="528" width="640" height="46" fill="${C.black}"/><rect x="0" y="528" width="640" height="3" fill="${C.teal}"/><rect x="0" y="571" width="640" height="3" fill="${C.red}"/>`;
    for (let x = 14; x < 640; x += 28) band += `<circle cx="${x}" cy="551" r="4" fill="${(x / 28) % 2 < 1 ? C.amber : '#fff3d6'}" opacity=".85"/>`;
    const pillar = (x, w) => `<rect x="${x - w / 2}" y="574" width="${w}" height="570" fill="url(#pl)"/>
        <rect x="${x - w / 2}" y="574" width="3" height="570" fill="${C.teal}" opacity=".7"/><rect x="${x + w / 2 - 3}" y="574" width="3" height="570" fill="${C.red}" opacity=".7"/>
        <rect x="${x - w / 2 - 6}" y="574" width="${w + 12}" height="14" fill="${C.ink}"/><rect x="${x - w / 2 - 6}" y="586" width="${w + 12}" height="2.4" fill="${C.red}"/>
        <rect x="${x - w / 2 - 6}" y="1060" width="${w + 12}" height="14" fill="${C.ink}"/>`;
    const lamp = (x) => `<path d="M${x} 574 V650" stroke="${C.tan}" stroke-width="2"/>
        <circle cx="${x}" cy="690" r="64" fill="url(#lm)"/>
        <path d="M${x - 14} 650 H${x + 14} L${x + 10} 642 H${x - 10}Z" fill="${C.tan}"/>
        <path d="M${x - 11} 650 Q${x - 36} 690 ${x - 11} 730 H${x + 11} Q${x + 36} 690 ${x + 11} 650Z" fill="url(#lf)" stroke="${C.tan}" stroke-width="1.6"/>
        <path d="M${x - 11} 730 H${x + 11} L${x + 7} 738 H${x - 7}Z" fill="${C.tan}"/>`;
    return wrap(`
    ${beams}${band}
    ${pillar(36, 70)}${pillar(604, 70)}${pillar(170, 46)}${pillar(470, 46)}
    ${lamp(238)}${lamp(402)}`,
        `<linearGradient id="pl" x1="0" y1="0" x2="1" y2="0">${stops([[0, C.black], [0.5, '#1B2D20'], [1, C.black]])}</linearGradient>
         <radialGradient id="lm">${stops([[0, C.amber, 0.55], [1, C.amber, 0]])}</radialGradient>
         <linearGradient id="lf" x1="0" y1="0" x2="1" y2="0">${stops([[0, '#9a6430'], [0.5, '#F2C08A'], [1, '#9a6430']])}</linearGradient>`);
}
