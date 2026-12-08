<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#2a1810">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="description" content="{{ $deskripsiMeta }}">
<meta property="og:type" content="website">
<meta property="og:locale" content="id_ID">
<meta property="og:title" content="{{ $judulMeta }}">
<meta property="og:description" content="{{ $deskripsiMeta }}">
<meta property="og:url" content="{{ $urlMeta }}">
@if ($gambarMeta)
<meta property="og:image" content="{{ $gambarMeta }}">
<meta property="og:image:alt" content="{{ $judulMeta }}">
@endif
<meta name="twitter:card" content="{{ $gambarMeta ? 'summary_large_image' : 'summary' }}">
<title>{{ $judulMeta }}</title>
<link rel="canonical" href="{{ route('invitation.public', ['slug' => $undangan->slug_undangan]) }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=Great+Vibes&family=Playfair+Display:wght@400;600&display=swap" rel="stylesheet">
@livewireStyles
<style>
:root{--deep:#2a1810;--brown:#4a2a1c;--cream:#f6efe2;--ivory:#fbf7ee;--gold:#c8a24e;--gold-d:#8a6a22;--ink:#3b2a1a;--safe-b:env(safe-area-inset-bottom,0px)}
*{box-sizing:border-box;-webkit-tap-highlight-color:transparent}
html{scroll-behavior:auto}
html:has(body.locked){overflow:hidden}
body{margin:0;font-family:'Cormorant Garamond',Georgia,serif;font-size:18px;line-height:1.5;color:var(--ink);background:#1b0f09;text-align:center;-webkit-text-size-adjust:100%}
body.locked{overflow:hidden;height:100dvh}
.fx{position:fixed;top:0;bottom:0;left:0;right:0;margin:0 auto;width:min(100vw,430px)}
#scene{z-index:0;background:linear-gradient(#e9cdbd,#dcb9a4);overflow:hidden}
#bg{position:absolute;inset:0;width:100%;height:100%;display:block}
#scene img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
main{position:relative;z-index:1;width:min(100%,430px);margin:0 auto}
p{margin:6px 0}
.script{font-family:'Great Vibes',cursive;font-weight:400;font-size:2.7rem;line-height:1.15;margin:0 0 12px}
.small{font-size:.95rem;opacity:.9}
.gn{width:54px;height:70px;display:block;margin:0 auto 10px}
:focus-visible{outline:3px solid var(--gold);outline-offset:3px}
.btn{font:inherit;font-weight:600;font-size:1.05rem;min-height:48px;padding:0 30px;border:0;border-radius:999px;cursor:pointer;color:#2a1810;background:linear-gradient(180deg,#e2c277,#b58a2e);box-shadow:0 8px 22px rgba(0,0,0,.35);text-decoration:none;display:inline-flex;align-items:center;justify-content:center;gap:8px}
.btn:active{transform:scale(.97)}.btn:disabled{opacity:.6}
.photo{width:130px;height:130px;border-radius:50%;border:4px solid var(--gold);background:#cdb48a center/cover;margin:0 auto 18px;box-shadow:0 8px 24px rgba(0,0,0,.35)}

/* cover foto */
#cover{z-index:40;display:flex;flex-direction:column;justify-content:space-between;align-items:center;color:#fff;text-align:center;padding:max(46px,env(safe-area-inset-top)) 22px max(34px,var(--safe-b));background:radial-gradient(ellipse at center,#56361f 0%,#1c1009 58%,#090503 100%);transition:transform .9s cubic-bezier(.7,0,.3,1)}
#cover::before{content:'';position:absolute;z-index:1;inset:0;background:linear-gradient(180deg,rgba(13,8,4,.2),rgba(13,8,4,.62))}
#cover>*{position:relative;z-index:2}
#cover .cover-photo{position:absolute;z-index:0;inset:0;width:100%;height:100%;object-fit:cover}
#cover .tw{font-family:'Great Vibes',cursive;font-size:2rem;line-height:1}
#cover .nm{font:400 1.7rem/1.2 'Playfair Display',serif;letter-spacing:.12em;text-transform:uppercase;margin-top:4px}
#cover .to b{display:block;font-size:1.4rem;margin:2px 0 14px}
#cover .note{font-size:.78rem;opacity:.8;margin-top:12px}
.opening #cover{transform:translateY(-101%)}
.opened #cover{display:none}

/* gerbang batik */
#gate{z-index:30;pointer-events:none}
#gate .p{position:absolute;top:0;bottom:0;width:57%;background:#5b4318 var(--pat);background-size:60px 60px;transition:transform 1.4s cubic-bezier(.7,0,.2,1)}
#gate .l{left:0;border-radius:0 46% 46% 0/0 20% 20% 0;box-shadow:6px 0 22px rgba(0,0,0,.5)}
#gate .r{right:0;border-radius:46% 0 0 46%/20% 0 0 20%;box-shadow:-6px 0 22px rgba(0,0,0,.5)}
.gate-open #gate .l{transform:translateX(-106%)}
.gate-open #gate .r{transform:translateX(106%)}
.opened #gate{display:none}

/* hero (adegan terlihat) */
.hero{height:100svh;padding-top:max(9vh,env(safe-area-inset-top));color:#5a3524}
.hero .script{font-size:3.4rem;margin:2px 0}
.hero .ls{letter-spacing:.3em}

/* kartu & seksi */
.sec{position:relative;padding:34px 16px}
.glass{background:rgba(255,251,242,.86);-webkit-backdrop-filter:blur(6px);backdrop-filter:blur(6px);border:1px solid rgba(200,162,78,.9);box-shadow:0 0 0 5px rgba(255,251,242,.45),0 16px 40px rgba(60,30,10,.28);border-radius:22px;padding:22px 20px 28px;overflow:hidden}
.glass .script,.panel .script{color:var(--gold-d)}
.cph{margin:-22px -20px 16px;aspect-ratio:5/4;background:#cdb48a center/cover;-webkit-mask-image:linear-gradient(#000 72%,transparent);mask-image:linear-gradient(#000 72%,transparent)}
.panel{background:var(--ivory);border:2px solid #d9b765;box-shadow:0 0 0 5px rgba(251,247,238,.5),0 16px 40px rgba(60,30,10,.28);border-radius:999px 999px 24px 24px;padding:64px 20px 38px}
.oval{display:block;width:190px;aspect-ratio:3/4;border-radius:999px;border:3px solid var(--gold);outline:1px solid rgba(200,162,78,.5);outline-offset:6px;margin:22px auto 16px;background:#cdb48a center/cover;object-fit:cover}
.panel h3,.glass h3{font:400 2.4rem 'Great Vibes',cursive;color:var(--gold-d);margin:0}
.panel .full{font-weight:600}
.dark{background:linear-gradient(rgba(61,36,22,.96),rgba(42,24,16,.98));color:var(--cream)}
.dark .script{color:var(--gold)}
.count{display:grid;grid-template-columns:repeat(4,1fr);gap:8px;margin:18px 0 20px}
.count div{background:linear-gradient(180deg,#d4ae5e,#a8812b);color:#2a1810;border-radius:10px;padding:10px 0}
.count b{display:block;font-size:1.8rem;line-height:1.1}.count small{font-size:.75rem}
.event{margin-top:22px}.event .glass{color:var(--ink)}
.gal{display:grid;grid-template-columns:1fr 1fr;gap:6px;margin-top:16px}
.gal div{aspect-ratio:3/4;background:#6b4a2e center/cover;border-radius:4px}
.gal div:first-child{grid-column:span 2;aspect-ratio:16/10}
.gal img{display:block;width:100%;height:100%;object-fit:cover;border-radius:4px}
.journey-photo{display:block;width:calc(100% + 40px);aspect-ratio:5/4;object-fit:cover;margin:-22px -20px 16px;-webkit-mask-image:linear-gradient(#000 72%,transparent);mask-image:linear-gradient(#000 72%,transparent)}
.ivory{background:var(--ivory)}
.ivory .script{color:var(--gold-d)}

/* form */
form{display:grid;gap:14px;text-align:left;margin-top:18px}
label.t{font-size:.95rem;display:block;margin-bottom:4px}
input[type=text],select,textarea{width:100%;font:inherit;font-size:16px;min-height:48px;padding:12px 14px;border:1px solid var(--gold);border-radius:10px;background:#fff;color:var(--ink)}
textarea{min-height:110px}
.seg{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.seg label{position:relative}
.seg input{position:absolute;opacity:0;pointer-events:none}
.seg span{display:flex;align-items:center;justify-content:center;min-height:48px;border:1px solid var(--gold);border-radius:10px;background:#fff;padding:6px}
.seg input:checked+span{background:var(--gold);color:#2a1810;font-weight:600}
.seg input:focus-visible+span{outline:3px solid var(--gold-d);outline-offset:2px}
.err{color:#9b2c2c;font-size:.9rem;min-height:1.1em}
#toast{margin-top:14px;font-weight:600;color:#4f6b2f}
#ucapan{padding:34px 16px;background:var(--ivory);color:var(--ink);text-align:center}
#ucapan .section-heading{max-width:520px;margin:0 auto 22px}
#ucapan .section-heading h2{font:400 2.2rem 'Great Vibes',cursive;color:var(--gold-d);margin:0 0 8px}
#ucapan .section-heading p:last-child{font-size:.95rem;color:#6b5541}
#ucapan .wishes-form{display:grid;gap:14px;max-width:520px;margin:18px auto 0;text-align:left}
#ucapan .form-field{display:block;color:#5a402b;font-size:.95rem}
#ucapan .form-field input,#ucapan .form-field textarea{display:block;width:100%;margin-top:8px;padding:12px 14px;border:1px solid var(--gold);border-radius:10px;background:#fff;color:var(--ink);font:inherit}
#ucapan .form-field textarea{min-height:110px}
#ucapan .button--primary{display:flex;align-items:center;justify-content:center;width:100%;min-height:48px;margin-top:8px;border:1px solid #8a6a22;border-radius:999px;background:linear-gradient(180deg,#e2c277,#b58a2e);color:#2a1810;font-weight:600;cursor:pointer}
#ucapan .button--primary:disabled{opacity:.6}
#ucapan .form-error{display:block;color:#9b2c2c;font-size:.9rem}
#ucapan .wishes-list{display:grid;gap:12px;max-width:650px;margin:28px auto 0;padding:0;list-style:none;text-align:left}
#ucapan .wish-card{display:flex;gap:12px;padding:14px;border:1px solid rgba(200,162,78,.65);border-radius:12px;background:#fffaf0;color:var(--ink)}
#ucapan .wish-card__initial{display:grid;flex:0 0 38px;width:38px;height:38px;place-items:center;border-radius:50%;background:#c8a24e;color:#2a1810}
#ucapan .wish-card__body p{margin:0 0 5px}
#ucapan .wish-card__name{font-weight:600}
#ucapan .wish-card__message{line-height:1.7}
#ucapan .wish-card__date{font-size:.8rem;color:#80613a}
#ucapan .wishes-empty{padding:14px;border:1px dashed #c8a24e;color:#6b5541;text-align:center}
#ucapan .form-success{padding:12px;border:1px solid #8a6a22;background:#f4e8cc;color:#5c441f}
#ucapan .pagination{display:flex;align-items:center;justify-content:center;gap:14px;margin-top:20px}
#ucapan .pagination .button{min-height:40px;padding:8px 14px;border:1px solid #c8a24e;border-radius:999px;background:transparent;color:#5c441f}

/* tombol melayang */
.ctrl{position:fixed;z-index:20;bottom:calc(16px + var(--safe-b));right:calc(50% - min(50vw,215px) + 14px);display:none;flex-direction:column;gap:10px}
.opened .ctrl{display:flex}
.ctrl button{width:46px;height:46px;border-radius:50%;border:0;background:rgba(61,36,22,.82);color:#fff;display:grid;place-items:center;cursor:pointer;box-shadow:0 4px 14px rgba(0,0,0,.35)}
.ctrl svg{width:22px;height:22px;fill:none;stroke:currentColor;stroke-width:2.2;stroke-linecap:round;stroke-linejoin:round}
.ctrl button[aria-pressed=true]{background:var(--gold);color:#2a1810}

.footer{
  text-align: center;
  background-color: rgba(61,36,22,.82);
  color: white;
}
#up{display:none}
@media (prefers-reduced-motion:reduce){#cover,#gate .p{transition-duration:.01s}}
footer{background:linear-gradient(180deg,#4a2c1a,#2a1810);color:#c8a24e;padding:30px 16px 24px;border-top:1px solid rgba(200,162,78,.4);margin-top:30px}
footer .script{color:#e2c277;font-size:2.2rem;margin:6px 0 4px}
footer p{opacity:.85;font-size:.85rem;margin:2px 0}
</style>
</head>
<body class="locked" data-theme="wayang">
<svg width="0" height="0" style="position:absolute" aria-hidden="true"><symbol id="gn" viewBox="0 0 100 130"><path d="M50 4C58 24 82 44 80 74C79 100 66 120 50 122C34 122 21 100 20 74C18 44 42 24 50 4Z" fill="#c9993a" stroke="#5a3a12" stroke-width="3"/><path d="M50 20C58 40 72 56 70 78C69 98 60 108 50 108C40 108 31 98 30 78C28 56 42 40 50 20Z" fill="#e6c46c" stroke="#8a5a1a" stroke-width="2"/><rect x="42" y="84" width="16" height="38" rx="8" fill="#6b3b24"/><circle cx="50" cy="56" r="5" fill="#8a5a1a"/></symbol></svg>

<div id="scene" class="fx" aria-hidden="true"><canvas id="bg"></canvas></div>
<div id="gate" class="fx" aria-hidden="true"><div class="p l"></div><div class="p r"></div></div>

<section id="cover" class="fx">
  @if ($dataUndangan['cover'])
    <img class="cover-photo" src="{{ $dataUndangan['cover'] }}" alt="">
  @endif
  <div><div class="tw">The Wedding of</div><div class="nm">{{ $dataUndangan['bride']['nick'] }} &amp; {{ $dataUndangan['groom']['nick'] }}</div>
    @if ($dataUndangan['weddingDate'])
      <p class="small">{{ $dataUndangan['weddingDate'] }}</p>
    @endif
  </div>
  @if ($dataUndangan['bride']['photo'] || $dataUndangan['cover'])
    <img class="oval" src="{{ $dataUndangan['bride']['photo'] ?: $dataUndangan['cover'] }}" alt="{{ $dataUndangan['bride']['name'] }}">
  @else
    <div class="oval" aria-hidden="true"></div>
  @endif
  <div class="to">
    <span class="small">Kepada Yth. Bapak/Ibu/Saudara/i</span>
    <b id="to-name">{{ $namaTamu }}</b>
    <button class="btn" id="open" type="button">BUKA UNDANGAN</button>
    <p class="note">Mohon maaf apabila ada kesalahan penulisan nama &amp; gelar</p>
  </div>
</section>

<main id="content">
  <section class="hero">
    <p class="small ls">THE WEDDING OF</p>
    <h1 class="script">{{ $dataUndangan['bride']['nick'] }} &amp; {{ $dataUndangan['groom']['nick'] }}</h1>
    @if ($dataUndangan['weddingDate'])
      <p class="ls">{{ $dataUndangan['weddingDate'] }}</p>
    @endif
    @if ($dataUndangan['city'])
      <p class="small">{{ $dataUndangan['city'] }}</p>
    @endif
  </section>

  @if ($dataUndangan['opening'] || $dataUndangan['quote'] || $dataUndangan['cover'])
    <section class="sec">
      <div class="glass">
        @if ($dataUndangan['cover'])
          <img class="journey-photo" src="{{ $dataUndangan['cover'] }}" alt="">
        @endif
        <h2 class="script">Our Journey</h2>
        @if ($dataUndangan['opening'])
          <p>{{ $dataUndangan['opening'] }}</p>
        @elseif ($dataUndangan['quote'])
          <p>{{ $dataUndangan['quote'] }}</p>
        @endif
        @if ($dataUndangan['quoteSource'])
          <p class="small">{{ $dataUndangan['quoteSource'] }}</p>
        @endif
      </div>
    </section>
  @endif

  <section class="sec">
    <div class="panel">
      <svg class="gn"><use href="#gn"/></svg>
      <h2 class="script">The Bride &amp; Groom</h2>
      <p class="small">Tanpa mengurangi rasa hormat, kami mengundang Bapak/Ibu/Saudara/i serta kerabat sekalian untuk menghadiri pernikahan kami.</p>
      @foreach ([$dataUndangan['bride'], $dataUndangan['groom']] as $index => $person)
        @if ($person['photo'])
          <img class="oval" src="{{ $person['photo'] }}" alt="{{ $person['name'] }}">
        @else
          <div class="oval" aria-hidden="true"></div>
        @endif
        <h3>{{ $person['nick'] }}</h3>
        <p class="full">{{ $person['name'] }}</p>
        @if ($person['parents'])
          <p class="small">{{ $person['parents'] }}</p>
        @endif
        @if ($index === 0)
          <h3 style="font-size:3rem;margin:14px 0">&amp;</h3>
        @endif
      @endforeach
    </div>
  </section>

  @if ($dataUndangan['akadAt'] || count($dataUndangan['events']))
    <section class="sec dark" id="date">
      <svg class="gn"><use href="#gn"/></svg>
      <h2 class="script">Save The Date</h2>
      @if ($dataUndangan['weddingDate'])
        <p>{{ $dataUndangan['weddingDate'] }}</p>
      @endif
      @if ($dataUndangan['akadAt'])
        <div class="count" data-countdown="{{ $dataUndangan['akadAt'] }}" aria-live="off">
          <div><b id="d">00</b><small>Hari</small></div><div><b id="h">00</b><small>Jam</small></div>
          <div><b id="m">00</b><small>Menit</small></div><div><b id="s">00</b><small>Detik</small></div>
        </div>
      @endif
      <div class="event-grid">
        @foreach ($dataUndangan['events'] as $event)
          <div class="event"><div class="glass">
            <h2 class="script">{{ $event['name'] }}</h2>
            <h3 style="font:600 1.2rem 'Cormorant Garamond'">{{ $event['formattedDate'] }}</h3>
            @if ($event['start'])
              <p>Pukul {{ $event['start'] }} WIB</p>
            @endif
            @if ($event['end'])
              <p class="small">Sampai {{ $event['end'] }} WIB</p>
            @endif
            @if ($event['place'])
              <p style="font-weight:600;margin-top:12px">{{ $event['place'] }}</p>
            @endif
            @if ($event['address'])
              <p class="small">{{ $event['address'] }}</p>
            @endif
            @if ($event['maps'])
              <a class="btn" style="margin-top:12px" href="{{ $event['maps'] }}" target="_blank" rel="noopener">Google Maps</a>
            @endif
            @if ($event['calendarUrl'])
              <a class="btn" style="margin-top:12px" href="{{ $event['calendarUrl'] }}" target="_blank" rel="noopener">Simpan Tanggal</a>
            @endif
          </div></div>
        @endforeach
      </div>
    </section>
  @endif

  @if (count($dataUndangan['gallery']))
    <section class="sec dark">
      <h2 class="script">Our Gallery</h2>
      <div class="gal">
        @foreach ($dataUndangan['gallery'] as $image)
          <div><img src="{{ $image }}" alt="Foto galeri pernikahan"></div>
        @endforeach
      </div>
    </section>
  @endif

  @if (count($dataUndangan['gifts']))
    <section class="sec">
      <div class="glass">
        <h2 class="script">Hadiah &amp; Rekening</h2>
        <p class="small">Kehadiran Anda sudah menjadi hadiah terbaik bagi kami. Jika berkenan, Anda dapat berbagi tanda kasih melalui informasi berikut.</p>
        <div style="margin-top:16px;display:flex;flex-direction:column;gap:12px;align-items:center">
          @foreach ($dataUndangan['gifts'] as $gift)
            <div style="background:#fff;border:2px solid #d9b765;border-radius:14px;padding:14px;width:min(100%,300px);text-align:center">
              <img src="{{ $gift['logo'] }}" alt="Logo {{ $gift['bank'] }}" loading="lazy" style="display:block;width:110px;height:44px;object-fit:contain;margin:0 auto 10px">
              <p style="font-weight:600;margin:0 0 6px">{{ $gift['bank'] }}</p>
              <p style="font-size:1.1rem;margin:0 0 8px">{{ $gift['number'] }}</p>
              <p style="margin:0;font-size:.85rem">a.n. {{ $gift['holder'] }}</p>
              <button class="btn" type="button" data-copy="{{ $gift['number'] }}">Salin nomor rekening</button>
            </div>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  @include('themes.partials.wishes')

  <section class="sec dark" style="padding-bottom:calc(90px + var(--safe-b))">
    @if ($dataUndangan['closing'])
      <p style="font-style:italic">{{ $dataUndangan['closing'] }}</p>
    @endif
    <p class="small">Kami yang berbahagia,</p>
    <h2 class="script" style="font-size:3.2rem">{{ $dataUndangan['bride']['nick'] }} &amp; {{ $dataUndangan['groom']['nick'] }}</h2>
  </section>
  <footer class="footer">
    <p class="script">{{ $dataUndangan['bride']['nick'] }} &amp; {{ $dataUndangan['groom']['nick'] }}</p>
    <p>© {{ now()->year }} Undangan Pernikahan</p>
    <p class="small">Dibuat oleh XeonDigital</p>
  </footer>
</main>

<div class="ctrl">
  <button id="up" type="button" aria-label="Ke atas"><svg viewBox="0 0 24 24"><path d="M6 15l6-6 6 6"/></svg></button>
  <button id="auto" type="button" aria-label="Gulir otomatis" aria-pressed="false"><svg viewBox="0 0 24 24"><path d="M12 5v14M6 13l6 6 6-6"/></svg></button>
  @if ($dataUndangan['music'])
  <button id="music" type="button" aria-label="Musik" aria-pressed="false"><svg viewBox="0 0 24 24"><path d="M4 9v6h4l5 4V5L8 9H4z"/><path d="M17 9c1.5 1.5 1.5 4.5 0 6"/></svg></button>
  @endif
</div>
@if ($dataUndangan['music'])
<audio id="bgm" loop preload="none" src="{{ $dataUndangan['music'] }}"></audio>
@endif

<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script>
// ---------- Adegan parallax: SVG buatan sendiri + Three.js ----------
(function(){
const rng=s=>()=>{s=s+0x6D2B79F5|0;let t=Math.imul(s^s>>>15,1|s);t=t+Math.imul(t^t>>>7,61|t)^t;return((t^t>>>14)>>>0)/4294967296};
const svg=b=>`<svg xmlns="http://www.w3.org/2000/svg" width="540" height="1000" viewBox="0 0 540 1000">${b}</svg>`;
const blob=(cx,cy,rx,ry,n,seed,fill,r0,r1,st)=>{const r=rng(seed);let o='';for(let i=0;i<n;i++){const a=r()*6.283,d=Math.sqrt(r());o+=`<circle cx="${(cx+Math.cos(a)*rx*d)|0}" cy="${(cy+Math.sin(a)*ry*d)|0}" r="${(r0+r()*(r1-r0)).toFixed(1)}" fill="${fill}"${st?` stroke="${st}" stroke-width="1.5"`:''}/>`}return o};
const frond=(x,y,len,ang,col,sw)=>{const ex=x+Math.cos(ang)*len,ey=y+Math.sin(ang)*len+len*.2,cx=(x+ex)/2,cy=Math.min(y,ey)-len*.25;let o=`<path d="M${x} ${y}Q${cx} ${cy} ${ex} ${ey}" stroke="${col}" stroke-width="${sw}" fill="none"/>`;
 for(let t=.08;t<1;t+=.04){const u=1-t,px=u*u*x+2*u*t*cx+t*t*ex,py=u*u*y+2*u*t*cy+t*t*ey,tx=2*u*(cx-x)+2*t*(ex-cx),ty=2*u*(cy-y)+2*t*(ey-cy),m=Math.hypot(tx,ty)||1,nx=-ty/m,ny=tx/m,L=len*.16*(1-t*.6),fx=tx/m*L*.7,fy=ty/m*L*.7;
  o+=`<path d="M${px|0} ${py|0}l${(nx*L+fx)|0} ${(ny*L+fy)|0}M${px|0} ${py|0}l${(-nx*L+fx)|0} ${(-ny*L+fy)|0}" stroke="${col}" stroke-width="1.4"/>`}return o};
const vine=(x,len,seed,col)=>{const r=rng(seed);let d=`M${x} -10`,o='',px=x,py=-10;for(let i=0;i<5;i++){px+=(r()-.5)*40;py+=len/5;d+=`L${px|0} ${py|0}`;o+=blob(px,py,9,12,6,seed+i,col,2,5)}return `<path d="${d}" stroke="${col}" stroke-width="2" fill="none"/>`+o};
const tiles=(x1t,x2t,yt,x1b,x2b,yb,step,col)=>{let o='';for(let y=yt+step;y<yb;y+=step){const k=(y-yt)/(yb-yt);o+=`<path d="M${(x1t+(x1b-x1t)*k)|0} ${y}H${(x2t+(x2b-x2t)*k)|0}" stroke="${col}" stroke-width="1.5"/>`}return o};
const lantern=(x,y)=>`<path d="M${x} ${y-90}V${y-28}" stroke="#7d5c17" stroke-width="2"/><ellipse cx="${x}" cy="${y}" rx="17" ry="28" fill="#d8b53c" stroke="#7d5c17" stroke-width="2"/>`+[-9,0,9].map(d=>`<path d="M${x+d} ${y-26}Q${x+d*1.6} ${y} ${x+d} ${y+26}" stroke="#7d5c17" stroke-width="1.5" fill="none"/>`).join('');

// --- lapisan luar ---
const sky=svg(`<defs><linearGradient id="g" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#e9cdbd"/><stop offset=".6" stop-color="#f0d8c8"/><stop offset="1" stop-color="#dcb9a4"/></linearGradient></defs><rect width="540" height="1000" fill="url(#g)"/>`+Array.from({length:150},(_,i)=>`<path d="M0 ${(i*6.7)|0}H540" stroke="#c49a86" stroke-opacity=".16"/>`).join(''));
const far=svg(`<g opacity=".85">`+blob(80,560,160,120,150,11,'#d6b6a8',8,18)+blob(460,540,170,130,150,12,'#d6b6a8',8,18)+blob(270,610,130,70,80,13,'#e0c5b7',6,14)+blob(270,860,320,120,200,14,'#d0ae9f',8,17)+`</g>`);
const mid=svg(blob(270,700,125,100,170,21,'#f2c97e',7,15,'#fbe6b0')+blob(40,690,150,170,200,22,'#b98c80',8,17,'#e9d3cb')+blob(500,690,150,170,200,23,'#b98c80',8,17,'#e9d3cb')+blob(30,520,90,70,90,24,'#f4e8e2',6,13,'#d9b9ac')+blob(520,500,80,60,80,26,'#f4e8e2',6,13,'#d9b9ac')+blob(270,910,300,70,120,25,'#a9786c',9,18)+`<rect y="925" width="540" height="75" fill="#a9786c"/>`);
const canopy=svg(vine(40,260,1,'#c9a393')+vine(95,170,2,'#d3b3a4')+vine(160,110,3,'#d8bcae')+frond(560,60,300,Math.PI*.95,'#c9a393',3)+frond(560,60,260,Math.PI*.8,'#d3b3a4',3)+frond(560,150,280,Math.PI*.9,'#c9a393',3)+frond(545,300,200,Math.PI*.88,'#d3b3a4',2));
// --- joglo ---
let jo=`<rect x="36" y="905" width="468" height="30" fill="#8d5b3a"/><rect x="36" y="905" width="468" height="5" fill="#dcb86e"/><rect x="100" y="852" width="340" height="53" fill="#4d2c1c"/>`;
for(let i=0;i<10;i++)jo+=`<path d="M${112+i*9} 856V905M${348+i*9} 856V905" stroke="#7a4a30" stroke-width="2"/>`;
jo+=`<rect x="232" y="856" width="76" height="49" fill="#ead8aa" stroke="#8a5a2e" stroke-width="2"/><path d="M270 856V905" stroke="#8a5a2e" stroke-width="2"/>`;
[100,196,336,430].forEach(x=>jo+=`<rect x="${x}" y="846" width="12" height="59" fill="#d1a85e" stroke="#8a5a2e" stroke-width="2"/>`);
jo+=`<path d="M58 852L132 776H408L482 852Z" fill="#b8874a" stroke="#6b4423" stroke-width="3"/>`+tiles(132,408,776,58,482,852,8,'#8f6128');
jo+=`<path d="M150 776L226 712H314L390 776Z" fill="#cb9c57" stroke="#6b4423" stroke-width="3"/>`+tiles(226,314,712,150,390,776,8,'#a07232');
jo+=`<rect x="218" y="704" width="104" height="9" rx="3" fill="#8a5a2e"/><path d="M270 704V684M262 692Q270 676 278 692" stroke="#8a5a2e" stroke-width="3" fill="none"/>`;
for(let x=64;x<=476;x+=14)jo+=`<circle cx="${x}" cy="852" r="7" fill="#e3c27e" stroke="#8a5a2e" stroke-width="1.5"/>`;
const joglo=svg(`<g transform="translate(270 905) scale(1.2) translate(-270 -905)">${jo}</g>`);
const front=svg(blob(0,790,130,200,170,31,'#c99a8e',9,19,'#f8ece6')+blob(540,790,130,200,170,32,'#c99a8e',9,19,'#f8ece6')+blob(30,540,60,60,50,33,'#f4e8e2',7,14,'#d9b9ac')+blob(515,545,60,60,50,34,'#f4e8e2',7,14,'#d9b9ac')+lantern(26,610)+lantern(514,610));
// --- pendopo ---
let fl='';for(let i=-6;i<=6;i++)fl+=`<path d="M270 680L${270+i*110} 1000" stroke="#5a331c" stroke-opacity=".5" stroke-width="2"/>`;
for(let k=1;k<=6;k++)fl+=`<path d="M0 ${(680+320*(k/6)**2)|0}H540" stroke="#5a331c" stroke-opacity=".5" stroke-width="2"/>`;
const gong=x=>`<rect x="${x-34}" y="660" width="68" height="14" fill="#4a2c1a"/><circle cx="${x}" cy="636" r="36" fill="#c8a24e" stroke="#6b4a1a" stroke-width="3"/><circle cx="${x}" cy="636" r="12" fill="#8a6a22"/>`;
const pdBack=svg(`<defs><linearGradient id="w" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#4a2c1a"/><stop offset="1" stop-color="#6e4630"/></linearGradient><radialGradient id="l"><stop offset="0" stop-color="#ffe3a0" stop-opacity=".9"/><stop offset="1" stop-color="#ffe3a0" stop-opacity="0"/></radialGradient></defs><rect width="540" height="1000" fill="url(#w)"/><ellipse cx="270" cy="500" rx="240" ry="270" fill="url(#l)"/><rect x="95" y="300" width="350" height="380" fill="#f1e1bd" fill-opacity=".92" stroke="#c8a24e" stroke-width="4"/><path d="M0 680H540V1000H0Z" fill="#7b4d2e"/>`+fl+
 `<path d="M270 320C300 400 370 470 360 580C355 660 320 690 270 690C220 690 185 660 180 580C170 470 240 400 270 320Z" fill="#c9993a" stroke="#5a3a12" stroke-width="3"/><path d="M270 370C292 430 335 480 330 570C326 630 305 660 270 660C235 660 214 630 210 570C205 480 248 430 270 370Z" fill="#e6c46c" stroke="#8a5a1a" stroke-width="2"/>`+blob(270,500,34,60,30,5,'#8a5a1a',3,6)+`<rect x="250" y="590" width="40" height="90" rx="20" fill="#6b3b24"/>`+gong(140)+gong(400));
let ce='';for(let k=0;k<7;k++)ce+=`<path d="M${30*k} ${38*k}H${540-30*k}L${540-30*(k+1)} ${38*(k+1)}H${30*(k+1)}Z" fill="${k%2?'#6b4429':'#4a2c1a'}" stroke="#c8a24e" stroke-width="2"/>`;
const pillar=(x,y,w,h)=>`<rect x="${x}" y="${y}" width="${w}" height="${h}" fill="#7a4c2c" stroke="#c8a24e" stroke-width="2"/>`+[.15,.5,.85].map(f=>`<rect x="${x}" y="${(y+h*f)|0}" width="${w}" height="10" fill="#c8a24e"/>`).join('');
const lamp=x=>`<circle cx="${x}" cy="300" r="55" fill="url(#l)"/><path d="M${x} 110V280" stroke="#c8a24e" stroke-width="2"/><ellipse cx="${x}" cy="300" rx="16" ry="24" fill="#ffd27a" stroke="#8a6a22" stroke-width="2"/>`;
const pdFrame=svg(`<defs><radialGradient id="l"><stop offset="0" stop-color="#ffe3a0" stop-opacity=".9"/><stop offset="1" stop-color="#ffe3a0" stop-opacity="0"/></radialGradient></defs>`+ce+`<rect x="210" y="266" width="120" height="30" fill="#2a1810" stroke="#c8a24e" stroke-width="2"/>`+pillar(125,230,24,470)+pillar(391,230,24,470)+lamp(190)+lamp(350)+pillar(0,0,56,1000)+pillar(484,0,56,1000));

// --- bunga depan ---
const fl2=(()=>{const r=rng(77),cols=['#e7a59b','#f3c8b6','#d27c77','#f6e1d3','#efb7a5'];let o=blob(270,950,300,60,170,41,'#8f9b7c',10,20);
 for(let i=0;i<18;i++){const x=(r()*540)|0,y=(880+r()*85)|0,s=(18+r()*22)|0,c=cols[i%5];
  o+=`<circle cx="${x}" cy="${y}" r="${s}" fill="${c}" stroke="#fff4ea" stroke-width="2"/><circle cx="${x}" cy="${y}" r="${(s*.66)|0}" fill="none" stroke="#b9645f" stroke-width="1.5"/><circle cx="${x}" cy="${y}" r="${(s*.33)|0}" fill="none" stroke="#b9645f" stroke-width="1.5"/>`}
 return svg(o)})();

// --- Three.js ---
const pat='<svg xmlns="http://www.w3.org/2000/svg" width="60" height="60"><rect width="60" height="60" fill="#5b4318"/><g fill="none" stroke="#d6a63a" stroke-width="2">'+[[0,0],[60,0],[30,30],[0,60],[60,60]].map(([x,y])=>[30,20,10].map(r=>`<circle cx="${x}" cy="${y}" r="${r}"/>`).join('')).join('')+'</g></svg>';
document.getElementById('gate').style.setProperty('--pat','url("data:image/svg+xml,'+encodeURIComponent(pat)+'")');
const mobile=matchMedia('(max-width:600px)').matches;
const renderFallback=()=>[sky,far,mid,canopy,joglo,front,fl2].forEach(art=>{const image=new Image();image.src='data:image/svg+xml;charset=utf-8,'+encodeURIComponent(art);document.getElementById('scene').appendChild(image)});
if(!window.THREE){renderFallback();return}
const canvas=document.getElementById('bg');
let renderer;
try{renderer=new THREE.WebGLRenderer({canvas,alpha:true,antialias:false,powerPreference:'low-power'})}catch(error){renderFallback();return}
const scene=new THREE.Scene();
renderer.setPixelRatio(Math.min(devicePixelRatio,mobile?1.25:2));
const camera=new THREE.PerspectiveCamera(50,1,.1,100);camera.position.z=10;
const tex=(s,w,h)=>new Promise(res=>{
 const draw=im=>{const c=document.createElement('canvas');c.width=w;c.height=h;c.getContext('2d').drawImage(im,0,0,w,h);const t=new THREE.CanvasTexture(c);t.generateMipmaps=false;t.minFilter=THREE.LinearFilter;res(t)};
 const load=(url,next)=>{const im=new Image();im.onload=()=>{try{draw(im)}catch(e){next&&next()}};im.onerror=()=>next&&next();im.src=url};
 load('data:image/svg+xml;charset=utf-8,'+encodeURIComponent(s),()=>load(URL.createObjectURL(new Blob([s],{type:'image/svg+xml'}))));
});
const Q=mobile?600:900,H=Q*1.85|0;
const defs=[['',sky,-34,1.15,360,667],['',far,-24,1.1,Q,H],['',mid,-16,1.1,Q,H],['',canopy,-12,1.1,Q,H],['jog',joglo,-8,1.06,Q,H],['',front,-2.5,1.1,Q,H],['flo',fl2,-1.2,1.1,Q,H]];
const layers=defs.map(([g,s,z,os,w,h],i)=>{const m=new THREE.Mesh(new THREE.PlaneGeometry(1,1),new THREE.MeshBasicMaterial({transparent:true,depthWrite:false}));m.position.z=z;m.renderOrder=i;m.visible=false;scene.add(m);const L={g,z,os,m,ready:false};tex(s,w,h).then(t=>{m.material.map=t;m.material.needsUpdate=true;L.ready=true});return L});
function fit(){const w=canvas.clientWidth,h=canvas.clientHeight;if(!w||!h)return;renderer.setSize(w,h,false);camera.aspect=w/h;camera.updateProjectionMatrix();
 layers.forEach(L=>{const vh=2*(10-L.z)*Math.tan(THREE.MathUtils.degToRad(25)),ph=Math.max(vh,vh*camera.aspect/.54)*L.os;L.m.scale.set(ph*.54,ph,1)})}
addEventListener('resize',fit);fit();
setTimeout(()=>{if(layers.some(L=>L.ready))return;canvas.style.display='none';renderFallback()},4000);

// burung
const bc=document.createElement('canvas');bc.width=64;bc.height=32;{const g=bc.getContext('2d');g.strokeStyle='#2b1d14';g.lineWidth=5;g.lineCap='round';g.beginPath();g.moveTo(4,20);g.quadraticCurveTo(18,2,32,18);g.quadraticCurveTo(46,2,60,20);g.stroke()}
const bt=new THREE.CanvasTexture(bc);
const birds=Array.from({length:14},()=>{const s=new THREE.Sprite(new THREE.SpriteMaterial({map:bt,transparent:true,depthWrite:false,opacity:0}));s.renderOrder=3.5;scene.add(s);return{s,x:Math.random()*16-8,y:1+Math.random()*8,sp:.5+Math.random()*1,ph:Math.random()*6,z:.5+Math.random()*.5}});

let tx=0,ty=0,t=0,rs=0,rise=1,birdsOn=false;
const mv=(x,y)=>{tx=(x/innerWidth-.5)*1.4;ty=(y/innerHeight-.5)*.8};
addEventListener('touchmove',e=>mv(e.touches[0].clientX,e.touches[0].clientY),{passive:true});
addEventListener('pointermove',e=>{if(e.pointerType==='mouse')mv(e.clientX,e.clientY)});
window.startScene=()=>{rs=performance.now();birdsOn=true};
const reduce=matchMedia('(prefers-reduced-motion:reduce)').matches;
function frame(){
  t+=reduce?0:.016;
  if(rs){const k=Math.min(1,(performance.now()-rs)/(reduce?1:2400));rise=Math.pow(1-k,3)}
  const p=Math.min(1,scrollY/Math.max(1,document.documentElement.scrollHeight-innerHeight));
  camera.position.set(tx*.6+Math.sin(t*.5)*.06,-ty*.4-p*.6,10-2.2*p);
  layers.forEach(L=>{L.m.visible=L.ready;L.m.position.y=L.g==='jog'?-rise*10:L.g==='flo'?-rise*6:0});
  birds.forEach(b=>{b.x+=b.sp*.016;if(b.x>8)b.x=-8;b.s.position.set(b.x,b.y+Math.sin(t*1.5+b.ph)*.3,-20);b.s.scale.set(b.z*1.6,b.z*(.5+.3*Math.sin(t*9+b.ph)),1);b.s.material.opacity=birdsOn?1:0});
  renderer.render(scene,camera);
  requestAnimationFrame(frame);
}
frame();

})();

// ---------- Buka undangan ----------
document.getElementById('open').addEventListener('click',()=>{
  const b=document.body;b.classList.add('opening');
  setTimeout(()=>{b.classList.add('gate-open');window.startScene&&startScene()},900);
  setTimeout(()=>{b.classList.remove('locked');b.classList.add('opened');scrollTo(0,0)},2900);
  const a=document.getElementById('bgm'),music=document.getElementById('music');
  if(a){a.volume=.6;a.play().then(()=>music&&music.setAttribute('aria-pressed','true')).catch(()=>{})}
});

// ---------- Tombol melayang ----------
(function(){
  const up=document.getElementById('up'),auto=document.getElementById('auto'),mus=document.getElementById('music'),a=document.getElementById('bgm');
  let on=false,last=0;
  function step(ts){if(!on)return;if(last)scrollBy(0,(ts-last)*.03);last=ts;requestAnimationFrame(step)}
  const stop=()=>{on=false;auto.setAttribute('aria-pressed','false')};
  auto.addEventListener('click',()=>{on=!on;auto.setAttribute('aria-pressed',on);last=0;if(on)requestAnimationFrame(step)});
  addEventListener('touchstart',stop,{passive:true});addEventListener('wheel',stop,{passive:true});
  up.addEventListener('click',()=>{stop();scrollTo({top:0,behavior:'smooth'})});
  if(mus&&a)mus.addEventListener('click',()=>{if(a.paused){a.play().then(()=>mus.setAttribute('aria-pressed','true')).catch(()=>{})}else{a.pause();mus.setAttribute('aria-pressed','false')}});
  addEventListener('scroll',()=>{up.style.display=scrollY>innerHeight?'grid':'none'},{passive:true});
})();

// ---------- Hitung mundur ----------
(function(){
  const countdown=document.querySelector('[data-countdown]');
  if(!countdown)return;
  const target=new Date(countdown.dataset.countdown).getTime(),el=['d','h','m','s'].map(i=>document.getElementById(i));
  function tick(){const x=Math.max(0,target-Date.now());[Math.floor(x/864e5),Math.floor(x/36e5)%24,Math.floor(x/6e4)%60,Math.floor(x/1e3)%60].forEach((v,i)=>el[i].textContent=String(v).padStart(2,'0'))}
  tick();setInterval(tick,1000);
})();

// ---------- Salin nomor rekening ----------
document.querySelectorAll('[data-copy]').forEach(button=>button.addEventListener('click',async()=>{
  try{
    await navigator.clipboard.writeText(button.dataset.copy);
    button.textContent='Nomor rekening tersalin';
  }catch(error){
    button.textContent='Tidak dapat menyalin nomor';
  }
}));
</script>
@livewireScripts
</body>
</html>
