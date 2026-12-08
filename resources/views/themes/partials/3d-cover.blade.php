<section class="journey" id="journey" aria-label="Sampul undangan">
    <div class="stage" id="stage">
        <div class="scene-host" id="sceneHost" aria-hidden="true"></div>
        <div class="stage-shade"></div>

        <div class="ov ov-cover" id="ovCover">
            <div class="cover-top">
                <p class="eyebrow reveal">THE WEDDING OF</p>
                <h1 class="cover-names reveal">
                    @if ($tema === 'undangan-reality')
                        <b>{{ $dataUndangan['groom']['nick'] }}</b>
                        <i class="amp">&amp;</i>
                        <span class="script">{{ $dataUndangan['bride']['nick'] }}</span>
                    @else
                        {{ $dataUndangan['groom']['nick'] }}
                        <span>&amp;</span>
                        {{ $dataUndangan['bride']['nick'] }}
                    @endif
                </h1>
                @if ($dataUndangan['weddingDate'])
                    <p class="cover-date reveal">{{ $dataUndangan['weddingDate'] }}</p>
                @endif
            </div>

            <div class="cover-foot">
                <p class="to-label">Kepada Yth.</p>
                <p class="guest-name" id="guestName">{{ $namaTamu }}</p>
                @if ($tema === 'undangan-reality')
                    <button class="neon-button" id="openInvitation" type="button"><span>✦</span> BUKA UNDANGAN <span>✦</span></button>
                @else
                    <button class="gold-button" id="openInvitation" type="button"><span>✧</span> BUKA UNDANGAN <span>✧</span></button>
                @endif
                <p class="small-note">Mohon maaf apabila terdapat kesalahan penulisan nama dan gelar</p>
            </div>
        </div>

        <div class="ov ov-mid" id="ovMid">
            <p class="mid-script">{{ $tema === 'undangan-reality' ? 'Welcome to the Club' : 'Sugeng Rawuh' }}</p>
            <p class="mid-sub">Selamat datang di hari bahagia kami</p>
        </div>

        <div class="ov ov-end" id="ovEnd">
            <p class="eyebrow">KAMI MENGUNDANG ANDA</p>
            @if ($dataUndangan['weddingDate'])
                <p class="end-date">{{ $dataUndangan['weddingDate'] }}</p>
            @endif
            <span class="scroll-cue" aria-hidden="true"></span>
        </div>
    </div>
</section>

<div id="invitationContent" class="invitation-content">
