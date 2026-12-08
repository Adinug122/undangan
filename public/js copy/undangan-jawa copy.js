// Wayang pengantin: Kamajaya & Kamaratih (dewa-dewi cinta, lambang restu pernikahan Jawa).
// Wayang kulit dibuat sebagai SVG berlapis (kulit timbul + bayangan kelir) dan miring 3D mengikuti kursor/jari.
const $ = (s) => document.querySelector(s);
const config = window.WEDDING_CONFIG || {};

document.body.insertAdjacentHTML('afterbegin', `<svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs>
<linearGradient id="gold" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#ffe9a0"/><stop offset=".5" stop-color="#e2a93c"/><stop offset="1" stop-color="#8f4f12"/></linearGradient>
<linearGradient id="red" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#c8332a"/><stop offset="1" stop-color="#5e0f0c"/></linearGradient>
<linearGradient id="grn" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#2f7a5c"/><stop offset="1" stop-color="#0f3326"/></linearGradient>
<linearGradient id="horn" x1="0" x2="1"><stop offset="0" stop-color="#2b1708"/><stop offset=".5" stop-color="#6a4020"/><stop offset="1" stop-color="#1c0e05"/></linearGradient>
<pattern id="batik" width="14" height="14" patternUnits="userSpaceOnUse"><rect width="14" height="14" fill="url(#red)"/><path d="M7 1L13 7L7 13L1 7Z" fill="none" stroke="#f0c566" stroke-width="1"/><circle cx="7" cy="7" r="1.6" fill="#f0c566"/><circle cx="0" cy="0" r="1.2" fill="#2a1406"/><circle cx="14" cy="14" r="1.2" fill="#2a1406"/></pattern>
<pattern id="batik2" width="14" height="14" patternUnits="userSpaceOnUse"><rect width="14" height="14" fill="url(#grn)"/><path d="M7 1L13 7L7 13L1 7Z" fill="none" stroke="#f0c566" stroke-width="1"/><circle cx="7" cy="7" r="1.6" fill="#f0c566"/><circle cx="0" cy="0" r="1.2" fill="#2a1406"/><circle cx="14" cy="14" r="1.2" fill="#2a1406"/></pattern>
<filter id="bevel" x="-10%" y="-10%" width="120%" height="120%"><feGaussianBlur in="SourceAlpha" stdDeviation="1.8" result="b"/><feSpecularLighting in="b" surfaceScale="5" specularConstant="1" specularExponent="24" lighting-color="#fff6cf" result="s"><feDistantLight azimuth="235" elevation="52"/></feSpecularLighting><feComposite in="s" in2="SourceAlpha" operator="in" result="s2"/><feComposite in="SourceGraphic" in2="s2" operator="arithmetic" k1="0" k2="1" k3="1" k4="0"/></filter>
</defs></svg>`);

function figure(f) {
    const arm = (cls, x, y1, y2, y3, w) => `<g class="wy-arm ${cls}" style="transform-origin:${x}px 124px">
<line x1="${x}" y1="124" x2="${x}" y2="${y1}" stroke="#2a1406" stroke-width="${w + 3}" stroke-linecap="round"/><line x1="${x}" y1="124" x2="${x}" y2="${y1}" stroke="url(#gold)" stroke-width="${w}" stroke-linecap="round"/>
<g class="wy-fore ${cls}" style="transform-origin:${x}px ${y1}px"><line x1="${x}" y1="${y1}" x2="${x}" y2="${y2}" stroke="#2a1406" stroke-width="${w + 2}" stroke-linecap="round"/><line x1="${x}" y1="${y1}" x2="${x}" y2="${y2}" stroke="url(#gold)" stroke-width="${w - 1}" stroke-linecap="round"/>
<path d="M${x - 4} ${y2 - 2}L${x + 4} ${y2 - 2}L${x + 7} ${y3}L${x + 1} ${y3 + 12}L${x - 4} ${y3 - 2}Z" fill="url(#gold)"/></g></g>`;
    const head = f
        ? `<circle cx="128" cy="76" r="15" fill="#1b0d06"/><path d="M137 60C138 40 156 32 168 42C170 48 166 52 160 52C152 46 142 50 141 62Z" fill="url(#gold)"/><g fill="#c8332a" stroke="none"><circle cx="126" cy="69" r="3.2"/><circle cx="133" cy="80" r="3"/><circle cx="121" cy="80" r="2.6"/></g><path d="M121 90L112 132L130 100Z" fill="url(#red)"/><path d="M149 92H160V114H149Z" fill="url(#gold)"/>`
        : `<path d="M130 66C122 36 142 14 166 22C176 28 174 44 160 46C150 42 140 48 140 62Z" fill="url(#gold)"/><path d="M146 20C140 4 152 -2 158 8C164 -2 176 6 168 22Z" fill="url(#gold)"/><path d="M138 56C140 40 152 30 166 34" fill="none" stroke="#7a1d14" stroke-width="2.4"/><g fill="#7a1d14" stroke="none"><circle cx="146" cy="36" r="2.6"/><circle cx="154" cy="28" r="2.2"/><circle cx="162" cy="24" r="1.8"/></g><path d="M130 66L120 92L132 84L128 108L142 90Z" fill="url(#red)"/>`;
    return `<g class="wy-sway" filter="url(#bevel)" stroke="#2a1406" stroke-width="1.2" stroke-linejoin="round">
<path d="M146 330H154L153 535H147Z" fill="url(#horn)"/>
${arm('b', 146, 196, 262, 260, 6)}
<path class="wy-sampur" d="M148 196C196 198 222 232 212 292C206 256 178 238 148 214Z" fill="url(#${f ? 'gold' : 'red'})"/>
<path d="M134 198H178L192 300L186 388H118L112 300Z" fill="url(#${f ? 'batik2' : 'batik'})"/>
<path d="M150 198L170 198L186 388H150Z" fill="url(#gold)" opacity=".92"/>
<g fill="#2a1406" stroke="none"><path d="M158 220l4 10-4 10-4-10Z"/><path d="M162 262l4 12-4 12-4-12Z"/><path d="M168 308l4 12-4 12-4-12Z"/><path d="M164 350l4 12-4 12-4-12Z"/></g>
<path d="M118 388L186 388L180 396L124 396Z" fill="url(#gold)"/>
<path d="M132 396H150L150 408C156 410 164 412 168 418L146 420L130 414Z" fill="url(#gold)"/><path d="M150 396H166L168 408C174 410 182 412 186 418L164 420L152 414Z" fill="url(#gold)"/>
<path d="M136 112H172L168 190H140Z" fill="url(#gold)"/>${f ? '<path d="M138 120H170L168 156H140Z" fill="url(#red)"/>' : ''}
<path d="M140 190H170V204H140Z" fill="url(#red)"/><g fill="#2a1406" stroke="none"><circle cx="147" cy="197" r="2"/><circle cx="155" cy="197" r="2"/><circle cx="163" cy="197" r="2"/></g>
<path d="M138 116Q154 150 170 116" fill="none" stroke="#7a1d14" stroke-width="5"/><path d="M140 128Q154 158 168 128" fill="none" stroke="#fff2c0" stroke-width="2" stroke-dasharray="2 3"/>
<g fill="#7a1d14" stroke="none"><path d="M148 150l6 10 6-10-6-6Z"/><path d="M148 172l6 9 6-9-6-6Z"/></g>
<path d="M140 60C140 48 150 42 160 46C166 50 166 58 170 64L179 70L169 73L171 78C171 82 167 84 166 87L167 93C160 99 150 99 144 92Z" fill="#1b0d06"/>
<path d="M160 58L167 56" stroke="#f0c566" stroke-width="1.6"/><ellipse cx="160" cy="59" rx="3" ry="1.3" fill="#f0c566" stroke="none"/>
${head}<ellipse cx="146" cy="82" rx="2.4" ry="4.5" fill="url(#gold)"/><path d="M134 112Q140 104 150 108L148 122Q138 124 134 112Z" fill="url(#gold)"/>
${arm('a', 152, 200, 276, 274, 7)}</g>`;
}

function wayangScene(el) {
    if (!el) return;
    el.classList.add('wy');
    const vb = 'viewBox="60 0 180 540"';
    el.innerHTML = '<div class="wy-rig">' + [false, true].map((f) => {
        const g = figure(f);
        return `<div class="wy-fig ${f ? 'bride' : 'groom'}"><svg class="wy-shadow" ${vb} aria-hidden="true">${g.replace(' filter="url(#bevel)"', '')}</svg>
<svg class="wy-main" ${vb} role="img" aria-label="${f ? 'Wayang Kamaratih' : 'Wayang Kamajaya'}">${g}</svg><span class="wy-name">${f ? 'Kamaratih' : 'Kamajaya'}</span></div>`;
    }).join('') + '</div>';
    const rig = el.querySelector('.wy-rig');
    el.addEventListener('pointermove', (e) => {
        const r = el.getBoundingClientRect();
        rig.style.transform = `rotateY(${((e.clientX - r.left) / r.width - .5) * 30}deg) rotateX(${-((e.clientY - r.top) / r.height - .5) * 14}deg)`;
    });
    el.addEventListener('pointerleave', () => { rig.style.transform = ''; });
}

wayangScene($('#coverWayang'));
wayangScene($('#mainWayang'));

const openBtn=$('#openInvitation');
openBtn?.addEventListener('click',()=>{
    $('#invitationContent').classList.add('open');
    $('#cover').style.display='none';
    document.body.classList.add('invitation-open');
    document.querySelectorAll('.reveal').forEach(el=>observer.observe(el));
    const audio=$('#bgMusic');
    audio?.play().then(()=>$('.music-control')?.classList.remove('paused')).catch(()=>{});
    window.scrollTo({top:0,behavior:'smooth'});
});
const observer=new IntersectionObserver(entries=>entries.forEach(e=>{
    if(e.isIntersecting){e.target.classList.add('visible');observer.unobserve(e.target);}
}),{threshold:.12});
document.querySelectorAll('.cover .reveal').forEach(el=>el.classList.add('visible'));

const music=$('#bgMusic'),musicButton=$('#musicToggle');
musicButton?.addEventListener('click',()=>{
    if(music.paused){music.play().then(()=>$('.music-control').classList.remove('paused')).catch(()=>{});}
    else{music.pause();$('.music-control').classList.add('paused');}
});
$('.music-control')?.classList.add('paused');

function updateCountdown(){
    const target=new Date(config.date).getTime(),now=Date.now(),diff=Math.max(0,target-now);
    const values={days:Math.floor(diff/86400000),hours:Math.floor(diff%86400000/3600000),minutes:Math.floor(diff%3600000/60000),seconds:Math.floor(diff%60000/1000)};
    Object.entries(values).forEach(([id,val])=>{const el=document.getElementById(id);if(el)el.textContent=String(val).padStart(2,'0');});
}
updateCountdown();setInterval(updateCountdown,1000);

document.querySelectorAll('[data-copy]').forEach(btn=>btn.addEventListener('click',async()=>{
    try{await navigator.clipboard.writeText(btn.dataset.copy);btn.textContent='BERHASIL DISALIN ✓';}
    catch(e){btn.textContent='SALIN MANUAL: '+btn.dataset.copy;}
}));
