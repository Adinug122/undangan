@if (in_array($tema, ['undangan-jawa', 'wayang', 'undangan-reality'], true))
    @include('themes.partials.3d-cover')
@else
    @include('themes.partials.cover')
    @include('themes.partials.music')
@endif

@include('themes.partials.hero')
@include('themes.partials.opening')
@include('themes.partials.couple')
@if (in_array($tema, ['undangan-jawa', 'wayang'], true))
    @include('themes.partials.wayang-stage')
@endif
@include('themes.partials.events')
@include('themes.partials.gallery')
@include('themes.partials.gifts')
@include('themes.partials.wishes')
@include('themes.partials.closing')

@if (in_array($tema, ['undangan-jawa', 'wayang', 'undangan-reality'], true))
    </div>
@endif
