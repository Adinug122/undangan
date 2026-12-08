<!DOCTYPE html>
<html lang="id" class="locked">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#1b0c20">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Undangan Pernikahan | {{ $undangan['nama_pria'] }} & {{ $undangan['nama_wanita'] }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/undangan-jawa.css') }}">
    <noscript><style>html.locked,html.locked body{overflow:auto!important}.invitation-content{display:block!important}</style></noscript>
</head>
<body>
    <div class="ambient ambient-one"></div><div class="ambient ambient-two"></div>
    <div class="music-control">
        <button id="musicToggle" aria-label="Putar atau jeda musik"><span class="music-bars"><i></i><i></i><i></i><i></i></span></button>
    </div>
    <audio id="bgMusic" loop preload="none">
        <!-- Ganti dengan file musik milik sendiri: public/audio/gending-jawa.mp3 -->
        <source src="{{ asset('music/kuatno.mp3') }}" type="audio/mpeg">
    </audio>

    <main>
        {{-- ADEGAN PARALLAX: halaman digulir, kamera maju dari joglo ke pendopo --}}
        <section class="journey" id="journey">
            <div class="stage" id="stage">
                <div class="scene-host" id="sceneHost" aria-hidden="true"></div>
                <div class="stage-shade"></div>

                <div class="ov ov-cover" id="ovCover">
                    <div class="cover-top">
                        <p class="eyebrow reveal">THE WEDDING OF</p>
                        <h1 class="cover-names reveal">{{ $undangan['panggilan_pria'] }} <span>&</span> {{ $undangan['panggilan_wanita'] }}</h1>
                        <p class="cover-date reveal">{{ $undangan['tanggal'] }}</p>
                    </div>
                    <div class="cover-foot">
                        <p class="to-label">Kepada Yth.</p>
                        <p class="guest-name" id="guestName">Bapak/Ibu/Saudara/i</p>
                        <button class="gold-button" id="openInvitation" type="button"><span>✧</span> BUKA UNDANGAN <span>✧</span></button>
                        <p class="small-note">Mohon maaf apabila terdapat kesalahan penulisan nama dan gelar</p>
                    </div>
                </div>

                <div class="ov ov-mid" id="ovMid">
                    <p class="mid-script">Sugeng Rawuh</p>
                    <p class="mid-sub">Selamat datang di hari bahagia kami</p>
                </div>

                <div class="ov ov-end" id="ovEnd">
                    <p class="eyebrow">KAMI MENGUNDANG ANDA</p>
                    <p class="end-date">{{ $undangan['tanggal'] }}</p>
                    <span class="scroll-cue" aria-hidden="true"></span>
                </div>
            </div>
        </section>

        <div id="invitationContent" class="invitation-content">
            <section class="hero section">
                <div class="hero-pattern"></div>
                <p class="eyebrow reveal">BISMILLAHIRRAHMANIRRAHIM</p>
                <div class="gold-line"></div>
                <p class="intro reveal">Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud menyelenggarakan pernikahan putra-putri kami:</p>
                <div class="couple-grid">
                    <article class="person-card reveal">
                        <div class="portrait portrait-man"><span>✧</span></div>
                        <p class="person-title">The Groom</p>
                        <h2>{{ $undangan['nama_pria'] }}</h2>
                        <p>Putra dari</p><p class="parents">{{ $undangan['ortu_pria'] }}</p>
                    </article>
                    <div class="ampersand">&</div>
                    <article class="person-card reveal">
                        <div class="portrait portrait-woman"><span>❀</span></div>
                        <p class="person-title">The Bride</p>
                        <h2>{{ $undangan['nama_wanita'] }}</h2>
                        <p>Putri dari</p><p class="parents">{{ $undangan['ortu_wanita'] }}</p>
                    </article>
                </div>
                <p class="closing-quote reveal">“Dan di antara tanda-tanda kekuasaan-Nya ialah Dia menciptakan pasangan-pasangan untukmu...”</p>
                <p class="quote-source">QS. Ar-Rum: 21</p>
            </section>

            <section class="wayang-section section">
                <p class="eyebrow reveal">PAWIYATAN KASIH</p>
                <h2 class="section-title reveal">Janji Suci dalam <em>Keanggunan Jawa</em></h2>
                <p class="section-desc reveal">Dua hati, satu tujuan, dalam ikatan suci yang penuh doa dan restu.</p>
                <div class="wayang-stage"><div id="mainWayang" class="main-wayang"></div><div class="stage-glow"></div></div>
                <div class="batik-divider">✦ ❧ ✦ ❧ ✦</div>
            </section>

            <section class="event-section section">
                <p class="eyebrow reveal">SAVE THE DATE</p>
                <h2 class="section-title reveal">Rangkaian <em>Acara</em></h2>
                <p class="section-desc reveal">Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir.</p>
                <div class="countdown reveal" id="countdown">
                    <div><strong id="days">00</strong><span>Hari</span></div>
                    <div><strong id="hours">00</strong><span>Jam</span></div>
                    <div><strong id="minutes">00</strong><span>Menit</span></div>
                    <div><strong id="seconds">00</strong><span>Detik</span></div>
                </div>
                <div class="event-cards">
                    <article class="event-card reveal">
                        <div class="event-icon">❧</div><p class="event-kicker">ACARA PERTAMA</p><h3>Akad Nikah</h3>
                        <p class="event-date">{{ $undangan['tanggal'] }}</p><p>{{ $undangan['akad_jam'] }}</p>
                        <div class="event-separator">✦</div><p class="event-place">{{ $undangan['lokasi'] }}</p>
                    </article>
                    <article class="event-card reveal">
                        <div class="event-icon">❦</div><p class="event-kicker">ACARA KEDUA</p><h3>Resepsi</h3>
                        <p class="event-date">{{ $undangan['tanggal'] }}</p><p>{{ $undangan['resepsi_jam'] }}</p>
                        <div class="event-separator">✦</div><p class="event-place">{{ $undangan['lokasi'] }}</p>
                    </article>
                </div>
                <div class="address reveal"><p>{{ $undangan['alamat'] }}</p><a class="outline-button" href="{{ $undangan['maps'] }}" target="_blank" rel="noopener">LIHAT LOKASI ↗</a></div>
            </section>

            <section class="gallery-section section">
                <p class="eyebrow reveal">OUR MOMENTS</p><h2 class="section-title reveal">Galeri <em>Bahagia</em></h2>
                <p class="section-desc reveal">Setiap kisah memiliki keindahannya sendiri.</p>
                <div class="gallery-grid">
                    <div class="gallery-item reveal"><img src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=900&q=85" alt="Dekorasi pernikahan"><span>01</span></div>
                    <div class="gallery-item tall reveal"><img src="https://images.unsplash.com/photo-1537633552985-df8429e8048b?auto=format&fit=crop&w=900&q=85" alt="Momen pasangan"><span>02</span></div>
                    <div class="gallery-item reveal"><img src="https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&w=900&q=85" alt="Momen pernikahan"><span>03</span></div>
                </div>
                <p class="gallery-hint">Ganti foto contoh di atas dengan foto prewedding Anda.</p>
            </section>

            <section class="gift-section section">
                <p class="eyebrow reveal">TANDA KASIH</p><h2 class="section-title reveal">Wedding <em>Gift</em></h2>
                <p class="section-desc reveal">Doa restu Anda merupakan hadiah terindah bagi kami. Namun apabila ingin berbagi tanda kasih, dapat melalui:</p>
                @foreach ($dataUndangan['gifts'] as $gift)
                <div class="bank-card reveal">
                    <div class="bank-top">
                        <span style="display:inline-flex;align-items:center;gap:10px">
                            <img class="bank-logo" src="{{ $gift['logo'] }}" alt="Logo {{ $gift['bank'] }}" loading="lazy">
                            <span>{{ $gift['bank'] }}</span>
                        </span>
                        <span>✦</span>
                    </div>
                    <p class="account-number">{{ $gift['number'] }}</p>
                    <p>a.n. {{ $gift['holder'] }}</p>
                    <button class="copy-button" data-copy="{{ $gift['number'] }}">SALIN NOMOR REKENING</button>
                </div>
                @endforeach
            </section>

            <section class="rsvp-section section" id="rsvp">
                <p class="eyebrow reveal">KIRIM DOA & KONFIRMASI</p><h2 class="section-title reveal">Ucapan <em>Bahagia</em></h2>
                @if(session('success'))<div class="success-message">{{ session('success') }}</div>@endif
                @if($errors->any())<div class="error-message">{{ $errors->first() }}</div>@endif
                <form class="rsvp-form reveal" method="POST" action="{{ route('undangan.rsvp') }}">
                    @csrf
                    <label>Nama Anda<input name="nama" type="text" autocomplete="name" placeholder="Tuliskan nama Anda" required maxlength="100" value="{{ old('nama') }}"></label>
                    <label>Konfirmasi Kehadiran<select name="kehadiran" required><option value="">Pilih konfirmasi</option><option value="Hadir">Insyaallah hadir</option><option value="Tidak Hadir">Mohon maaf, belum bisa hadir</option></select></label>
                    <label>Jumlah Tamu<select name="jumlah_tamu"><option value="1">1 orang</option><option value="2">2 orang</option><option value="3">3 orang</option><option value="4">4 orang</option><option value="5">5 orang</option></select></label>
                    <label>Ucapan & Doa<textarea name="pesan" rows="4" placeholder="Tuliskan doa terbaik untuk kedua mempelai..." maxlength="1000"></textarea></label>
                    <button class="gold-button submit-button" type="submit">KIRIM UCAPAN ✧</button>
                </form>
                <div class="guestbook">
                    @forelse($ucapan as $item)
                        <article class="wish"><strong>{{ $item->nama }}</strong><span>{{ $item->kehadiran }}</span><p>{{ $item->pesan }}</p></article>
                    @empty
                        <p class="empty-wishes">Jadilah yang pertama mengirimkan doa untuk kedua mempelai.</p>
                    @endforelse
                </div>
            </section>

            <footer class="footer-section">
                <div class="ornament">❧ ✦ ❧</div><p class="eyebrow">MATUR NUWUN</p>
                <h2>{{ $undangan['panggilan_pria'] }} <span>&</span> {{ $undangan['panggilan_wanita'] }}</h2>
                <p>Merupakan kebahagiaan bagi kami atas doa dan kehadiran Anda.</p>
                <p class="footer-script">With love,</p><p class="footer-names">{{ $undangan['nama_pria'] }} & {{ $undangan['nama_wanita'] }}</p>
                <small>© {{ date('Y') }} Wedding Invitation</small>
            </footer>
        </div>
    </main>

    <script>
        window.WEDDING_CONFIG = {
            date: @json($undangan['tanggal_iso']),
            groom: @json($undangan['panggilan_pria']),
            bride: @json($undangan['panggilan_wanita']),
            flash: @json((bool) (session('success') || $errors->any()))
        };
    </script>
    <script type="module" src="{{ asset('js/undangan-jawa.js') }}"></script>
</body>
</html>
