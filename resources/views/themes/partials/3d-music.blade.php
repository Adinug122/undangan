@if (filled($dataUndangan['music']))
    <div class="music-control">
        <button id="musicToggle" type="button" aria-label="Putar atau jeda musik">
            <span class="music-bars" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
        </button>
    </div>
    <audio id="bgMusic" loop preload="none" src="{{ $dataUndangan['music'] }}"></audio>
@endif
