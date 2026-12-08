<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>{{ 'The Wedding of '.($undangan->nama_panggilan_wanita ?: $undangan->nama_wanita).' & '.($undangan->nama_panggilan_pria ?: $undangan->nama_pria) }}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,500;0,600;1,400&family=Parisienne&display=swap" rel="stylesheet">
{{-- Kalau project sudah pakai Vite+Tailwind, hapus 2 script CDN ini & pakai @vite. Alpine sudah ada di Livewire 3. --}}
<script src="https://cdn.tailwindcss.com/3.4.17"></script>
<script>
tailwind.config = { theme: { extend: { fontFamily: { serif: ['Lora', 'Georgia', 'serif'], script: ['Parisienne', 'cursive'] } } } }
</script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
<style>
  [x-cloak]{display:none!important}
  /* motif toile: ganti url() dengan ilustrasi merak/pohon hitam-putih kamu */
  .bg-toile{background:url('images/toile.webp') center/cover no-repeat,
            radial-gradient(circle at 20% 10%,#fff,#e4e2de 70%)}
  .bg-toile-dark{background:linear-gradient(rgb(30 30 30/.9),rgb(30 30 30/.9)),url('images/toile.webp') center/cover,#2a2a2a}
  @media (prefers-reduced-motion:reduce){*{transition:none!important;animation:none!important}}
</style>
</head>

<body class="bg-stone-900 font-serif text-stone-100 antialiased">

<div
  x-data="invitation()"
  x-init="init()"
  @keydown.escape.window="lightbox = null"
  class="mx-auto min-h-screen max-w-md overflow-x-hidden bg-stone-900 shadow-2xl"
>
  <audio x-ref="audio" :src="d.music" loop preload="none" x-on:error="musicError = true; playing = false"></audio>

  <!-- 1. SAMPUL -->
  <section x-show="!opened"
    x-transition:leave="transition duration-700 ease-in-out"
    x-transition:leave-start="translate-y-0 opacity-100"
    x-transition:leave-end="-translate-y-full opacity-0"
    class="fixed inset-0 z-50 mx-auto flex max-w-md flex-col items-center justify-end bg-stone-800 bg-cover bg-center px-8 pb-16 text-center"
    :style="`background-image:linear-gradient(to top,rgb(20 20 20/.92) 25%,rgb(20 20 20/.35)),url('${d.cover}')`">
    <p class="text-xs tracking-widest text-stone-300">The Wedding of</p>
    <h1 class="mt-2 text-4xl font-medium" x-text="names"></h1>
    <p class="mt-6 text-sm text-stone-300">Kepada Yth.</p>
    <p class="mt-1 text-lg font-medium" x-text="guest"></p>
    <p class="mt-1 text-sm text-stone-400">Di Tempat</p>
    <button @click="open()"
      class="mt-8 rounded-full bg-stone-100 px-7 py-3 text-sm font-medium text-stone-900 transition hover:bg-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
      Buka Undangan
    </button>
  </section>

  <!-- tombol musik -->
  <button x-show="opened && d.music" x-cloak @click="toggleMusic()" :aria-label="playing ? 'Matikan musik' : 'Putar musik'"
    class="fixed bottom-5 right-5 z-40 grid size-11 place-items-center rounded-full bg-stone-100/90 text-stone-900 shadow-lg backdrop-blur">
    <svg class="size-5" :class="playing && 'animate-spin [animation-duration:4s]'" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3v10.55A4 4 0 1 0 14 17V7h4V3z"/></svg>
    <span x-show="!playing" class="absolute h-0.5 w-6 rotate-45 bg-stone-900"></span>
  </button>
  <p x-show="musicError" x-cloak role="status" class="fixed bottom-20 right-5 z-40 max-w-64 rounded-lg bg-stone-100 px-4 py-2 text-sm text-stone-900 shadow-lg">
    Musik tidak dapat diputar. Periksa file musik atau coba lagi.
  </p>

  <!-- 2. HERO -->
  <section class="flex min-h-screen flex-col items-center justify-center bg-stone-800 bg-cover bg-center px-8 text-center"
    :style="`background-image:linear-gradient(rgb(20 20 20/.5),rgb(20 20 20/.78)),url('${d.cover}')`">
    <p class="text-xs tracking-widest text-stone-200">The Wedding of</p>
    <h2 class="mt-3 text-5xl font-medium leading-tight" x-text="names"></h2>
    <p x-show="d.akadAt" class="mt-5 text-stone-200" x-text="fmtDate(d.akadAt)"></p>
    <p class="text-sm text-stone-300" x-text="d.city"></p>

    <div class="mt-10 w-full">
      <p class="mb-3 text-sm text-stone-200">Countdown To <span class="block text-xs text-stone-400">Our Happy Day</span></p>
      <div class="grid grid-cols-4 gap-2" role="timer">
        <template x-for="[k,l] in [['d','Hari'],['h','Jam'],['m','Menit'],['s','Detik']]" :key="k">
          <div class="rounded-xl bg-white/10 py-3 backdrop-blur">
            <div class="text-2xl font-semibold tabular-nums" x-text="String(t[k]).padStart(2,'0')">00</div>
            <div class="text-xs text-stone-300" x-text="l"></div>
          </div>
        </template>
      </div>
    </div>
  </section>

  <!-- 3. PEMBUKA -->
  <section class="bg-toile px-7 pb-10 pt-20 text-center text-stone-800">
    <p class="text-xs tracking-widest text-stone-500">The Wedding of</p>
    <h2 class="mt-2 text-4xl font-medium" x-text="names"></h2>
    <p class="mt-10 text-sm leading-7" x-text="d.opening"></p>
  </section>

  <!-- 4. MEMPELAI -->
  <section class="bg-toile px-7 pb-24 text-center text-stone-800">
    <template x-for="(p,i) in [d.bride, d.groom]" :key="i">
      <figure :class="i ? 'mt-4' : 'mt-8'">
        <div class="mx-auto h-72 w-52 overflow-hidden rounded-t-full border-[6px] border-white bg-stone-300 shadow-xl">
          <img x-show="p.photo" :src="p.photo" :alt="p.name" loading="lazy" class="size-full object-cover">
        </div>
        <h3 class="mt-6 text-2xl font-medium" x-text="p.name"></h3>
        <p class="mx-auto mt-2 max-w-64 text-sm leading-6 text-stone-600" x-text="p.parents"></p>
        <a x-show="p.ig" :href="p.ig" target="_blank" rel="noopener" :aria-label="'Instagram ' + p.nick"
          class="mx-auto mt-4 grid size-9 place-items-center rounded-full bg-stone-800 text-white">
          <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".5" fill="currentColor"/></svg>
        </a>
        <p x-show="!i" class="mt-8 font-script text-5xl text-stone-500">&amp;</p>
      </figure>
    </template>
  </section>

  <!-- kutipan -->
  <section x-show="d.quote" class="bg-toile-dark px-7 py-16 text-center">
    <p class="text-sm leading-7 text-stone-200" x-text="d.quote"></p>
    <p x-show="d.quoteSource" class="mt-4 text-sm font-medium text-white" x-text="'(' + d.quoteSource + ')'"></p>
  </section>

  <!-- 5. WAKTU & TEMPAT -->
  <section x-show="d.events.length" class="bg-toile-dark space-y-8 px-6 pb-20">
    <template x-for="e in d.events" :key="e.name">
      <article class="rounded-b-3xl rounded-t-[8rem] border border-white/20 bg-stone-100/95 px-7 pb-9 pt-16 text-center text-stone-800 shadow-xl">
        <h3 class="text-3xl font-medium" x-text="e.name"></h3>
        <p class="mt-3 text-sm text-stone-600" x-text="e.note"></p>
        <p class="mt-4 font-medium" x-text="fmtDate(e.date)"></p>
        <p class="text-sm" x-text="'Pukul : ' + e.start + (e.end ? ' - ' + e.end + ' WIB' : ' WIB - Selesai')"></p>
        <p class="mt-5 font-semibold" x-text="e.place"></p>
        <p class="mx-auto mt-1 max-w-60 text-sm leading-6 text-stone-600" x-text="e.address"></p>
        <div class="mt-6 flex flex-wrap justify-center gap-2">
          <a x-show="e.maps" :href="e.maps" target="_blank" rel="noopener" class="rounded-full bg-stone-800 px-5 py-2 text-sm text-white transition hover:bg-stone-700">Buka Peta</a>
          <a :href="calendarUrl(e)" target="_blank" rel="noopener" class="rounded-full border border-stone-800 px-5 py-2 text-sm transition hover:bg-stone-800 hover:text-white">Simpan ke Kalender</a>
        </div>
      </article>
    </template>
  </section>

  <!-- 6. GALERI -->
  <section x-show="d.gallery.length" class="bg-toile-dark px-5 pb-20 text-center">
    <h2 class="text-3xl font-medium">Our Gallery</h2>
    <div class="mt-8 grid grid-cols-2 gap-2">
      <template x-for="(src,i) in d.gallery" :key="i">
        <button @click="lightbox = src" :aria-label="'Perbesar foto ' + (i+1)"
          class="aspect-[3/4] overflow-hidden rounded-lg bg-stone-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-white">
          <img :src="src" :alt="'Foto galeri ' + (i+1)" loading="lazy" class="size-full object-cover transition duration-300 hover:scale-105">
        </button>
      </template>
    </div>
  </section>

  <!-- lightbox -->
  <div x-show="lightbox" x-cloak x-transition.opacity @click="lightbox = null"
    class="fixed inset-0 z-[60] grid place-items-center bg-black/90 p-4" role="dialog" aria-modal="true">
    <img :src="lightbox" alt="" class="max-h-full max-w-full rounded-lg object-contain">
    <button class="absolute right-4 top-4 grid size-10 place-items-center rounded-full bg-white/15 text-2xl" aria-label="Tutup">&times;</button>
  </div>

  <!-- 7. AMPLOP DIGITAL -->
  <section x-show="d.gifts.length" class="bg-toile-dark px-6 pb-20 text-center">
    <h2 class="text-3xl font-medium">Amplop Digital</h2>
    <p class="mx-auto mt-3 max-w-72 text-sm leading-6 text-stone-300">Doa restu Anda sudah cukup bagi kami. Bila ingin memberi tanda kasih, dapat melalui:</p>
    <div class="mt-8 space-y-4">
      <template x-for="g in d.gifts" :key="g.number">
        <div x-data="{ copied:false }" class="rounded-2xl border border-white/20 bg-white/10 p-6 backdrop-blur">
          <p class="text-lg font-semibold" x-text="g.bank"></p>
          <p class="mt-2 text-2xl tracking-wide tabular-nums" x-text="g.number"></p>
          <p class="mt-1 text-sm text-stone-300" x-text="'a.n. ' + g.holder"></p>
          <button @click="navigator.clipboard.writeText(g.number).then(()=>{copied=true;setTimeout(()=>copied=false,2000)})"
            class="mt-4 rounded-full bg-stone-100 px-5 py-2 text-sm font-medium text-stone-900 transition hover:bg-white"
            x-text="copied ? 'Tersalin' : 'Salin Nomor'"></button>
        </div>
      </template>
    </div>
  </section>

  <!-- 8. UCAPAN -->
  <section id="ucapan" class="bg-toile-dark px-5 pb-20">
    <h2 class="text-center text-3xl font-medium">Best Wishes</h2>
    <p class="mt-2 text-center text-sm text-stone-300">Kirimkan Ucapan dan Doa terbaik anda untuk kami</p>

    @if (session('success'))
      <p role="status" class="mt-5 rounded-xl bg-emerald-900/70 p-3 text-center text-sm text-emerald-100">
        {{ session('success') }}
      </p>
    @endif

    <form method="POST" action="{{ route('wishes.store', ['slug' => $undangan->slug_undangan]) }}"
      class="mt-8 space-y-3 rounded-2xl bg-white/10 p-4 backdrop-blur">
      @csrf
      @if ($kodeTamu)
        <input type="hidden" name="kode_tamu" value="{{ $kodeTamu }}">
      @endif
      <div>
        <input name="nama_pengirim" type="text" placeholder="Nama" autocomplete="name"
          value="{{ $tamu ? $tamu->nama_tamu : old('nama_pengirim') }}" @readonly($tamu)
          required maxlength="255"
          class="w-full rounded-lg bg-stone-100 px-4 py-3 text-sm text-stone-900 placeholder:text-stone-500 focus:outline-none focus:ring-2 focus:ring-stone-400">
        @error('nama_pengirim')
          <p class="mt-1 text-xs text-red-300">{{ $message }}</p>
        @enderror
      </div>
      <div>
        <textarea name="isi_ucapan" rows="4" placeholder="Ucapan dan doa" required minlength="3" maxlength="2000"
          class="w-full rounded-lg bg-stone-100 px-4 py-3 text-sm text-stone-900 placeholder:text-stone-500 focus:outline-none focus:ring-2 focus:ring-stone-400">{{ old('isi_ucapan') }}</textarea>
        @error('isi_ucapan')
          <p class="mt-1 text-xs text-red-300">{{ $message }}</p>
        @enderror
      </div>
      <button type="submit" class="w-full rounded-lg bg-stone-100 py-3 text-sm font-medium text-stone-900 transition hover:bg-white">Kirim</button>
    </form>

    <ul class="mt-6 space-y-3">
      @forelse ($wishes as $wish)
        <li class="flex gap-3 rounded-xl bg-white/10 p-4 text-left backdrop-blur">
          <span class="grid size-9 shrink-0 place-items-center rounded-full bg-stone-100 text-sm font-semibold uppercase text-stone-900">
            {{ mb_substr($wish->nama_pengirim, 0, 1) }}
          </span>
          <div class="min-w-0">
            <p class="text-sm font-semibold">{{ $wish->nama_pengirim }}</p>
            <p class="mt-1 break-words text-sm leading-6 text-stone-200">{{ $wish->isi_ucapan }}</p>
            <p class="mt-1 text-xs text-stone-400">{{ $wish->created_at?->format('d/m/Y H:i') }}</p>
          </div>
        </li>
      @empty
        <li class="rounded-xl bg-white/10 p-4 text-center text-sm text-stone-300">Belum ada ucapan. Jadilah yang pertama.</li>
      @endforelse
    </ul>

    @if ($wishes->hasPages())
      <div class="mt-4 flex items-center justify-between text-sm">
        @if ($wishes->previousPageUrl())
          <a href="{{ $wishes->previousPageUrl() }}#ucapan" class="rounded-full bg-white/10 px-4 py-2">&laquo; Sebelumnya</a>
        @else
          <span class="rounded-full bg-white/10 px-4 py-2 opacity-40">&laquo; Sebelumnya</span>
        @endif
        <span>Halaman {{ $wishes->currentPage() }} dari {{ $wishes->lastPage() }}</span>
        @if ($wishes->nextPageUrl())
          <a href="{{ $wishes->nextPageUrl() }}#ucapan" class="rounded-full bg-white/10 px-4 py-2">Berikutnya &raquo;</a>
        @else
          <span class="rounded-full bg-white/10 px-4 py-2 opacity-40">Berikutnya &raquo;</span>
        @endif
      </div>
    @endif
  </section>

  <!-- 9. PENUTUP -->
  <section class="bg-toile px-7 py-20 text-center text-stone-800">
    <h2 class="text-4xl font-medium" x-text="names"></h2>
    <p class="mt-6 text-sm leading-7" x-text="d.closing"></p>
    <p class="mt-6 text-sm">Wassalamualaikum wr. wb.</p>
  </section>
</div>

<script>
const invitationData = {{ \Illuminate\Support\Js::from($dataUndangan) }};
const initialGuestName = {{ \Illuminate\Support\Js::from($namaTamu) }};

function invitation() {
  return {
    d: invitationData,

    /* ===== STATE ===== */
    guest: initialGuestName,
    opened: false, playing: false, musicError: false, lightbox: null,
    t: { d: 0, h: 0, m: 0, s: 0 },

    get names() { return this.d.bride.nick + ' & ' + this.d.groom.nick },

    init() {
      document.documentElement.classList.add('overflow-hidden');
      this.tick(); setInterval(() => this.tick(), 1000);
    },
    open() {
      this.opened = true;
      document.documentElement.classList.remove('overflow-hidden');
      window.scrollTo(0, 0);
      if (this.d.music) this.toggleMusic(true);
    },
    toggleMusic(force) {
      const a = this.$refs.audio, play = typeof force === 'boolean' ? force : a.paused;
      if (!this.d.music) return;
      if (!play) {
        a.pause();
        this.playing = false;
        this.musicError = false;
        return;
      }

      this.musicError = false;
      a.play().then(() => {
        this.playing = !a.paused;
      }).catch(() => {
        this.playing = false;
        this.musicError = true;
      });
    },
    tick() {
      const target = this.d.akadAt ? new Date(this.d.akadAt).getTime() : NaN;
      const diff = Number.isFinite(target) ? Math.max(0, target - Date.now()) : 0;
      this.t = { d: Math.floor(diff / 864e5), h: Math.floor(diff / 36e5) % 24,
                 m: Math.floor(diff / 6e4) % 60, s: Math.floor(diff / 1e3) % 60 };
    },
    fmtDate(s) {
      if (!s) return '';
      return new Date(s.length === 10 ? s + 'T00:00:00' : s)
        .toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
    },
    calendarUrl(e) {
      const z = (date, time) => new Date(`${date}T${time}:00+07:00`).toISOString().replace(/[-:]|\.\d{3}/g, '');
      const end = e.end ? z(e.date, e.end)
        : new Date(new Date(`${e.date}T${e.start}:00+07:00`).getTime() + 72e5).toISOString().replace(/[-:]|\.\d{3}/g, '');
      return 'https://calendar.google.com/calendar/render?' + new URLSearchParams({
        action: 'TEMPLATE', text: e.name + ' ' + this.names,
        dates: z(e.date, e.start) + '/' + end, location: e.address });
    },
  }
}
</script>
</body>
</html>