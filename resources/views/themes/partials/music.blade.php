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
            <span aria-hidden="true" x-text="playing ? '♫' : '♪'"></span>
        </button>
        <p class="music-control__error" x-show="musicError" role="status">
            Musik tidak dapat diputar. Coba tekan tombol musik lagi.
        </p>
    </div>
@endif
