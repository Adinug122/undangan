@if ($dataUndangan['music'])
    <div class="music-control" wire:ignore x-show="opened" x-cloak>
        <audio
            x-ref="audio"
            src="{{ $dataUndangan['music'] }}"
            loop
            preload="none"
            x-on:error="musicError = true; playing = false"
        ></audio>
        <button
            class="music-control__button"
            type="button"
            x-on:click="toggleMusic()"
            x-bind:aria-label="playing ? 'Matikan musik' : 'Putar musik'"
            x-bind:title="playing ? 'Matikan musik' : 'Putar musik'"
        >
            <svg x-show="! playing" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false">
                <path d="M8 5.5v13l10.5-6.5L8 5.5Z" fill="currentColor"/>
            </svg>
            <svg x-show="playing" x-cloak viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false">
                <path d="M7 5h3.5v14H7zM13.5 5H17v14h-3.5z" fill="currentColor"/>
            </svg>
        </button>
        <p class="music-control__error" x-show="musicError" role="status">
            Musik tidak dapat diputar. Coba tekan tombol musik lagi.
        </p>
    </div>
@endif
