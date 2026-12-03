{{-- Riquadro fotografico. Uso: <x-photo-slot :src="asset('img/hero.jpg')" alt="…" class="hero-frame" caption="Foto: …" tone="sage|cotto" />
     Senza :src mostra il segnaposto con didascalia; con :src mostra <img class="ph"> (object-fit: cover). Il contenuto interno ($slot) sta sopra la foto. --}}
@props(['src' => null, 'alt' => '', 'caption' => null, 'tone' => null, 'loading' => 'lazy'])
<figure {{ $attributes->class(['photo-slot', 'tone-' . $tone => $tone]) }}>
    @if ($src)
    <img class="ph" src="{{ $src }}" alt="{{ $alt }}" loading="{{ $loading }}">@else<div
            class="ph"></div>
    @endif
    {{ $slot }}
    @if (!$src && $caption)
        <figcaption>{{ $caption }}</figcaption>
    @endif
</figure>
