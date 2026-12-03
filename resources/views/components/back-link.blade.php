{{-- Pulsante "indietro" riutilizzabile: <x-back-link :href="...">Testo</x-back-link> --}}
@props(['href'])

{{-- $attributes->merge: unisce le classi di default con eventuali classi extra --}}
<a href="{{ $href }}" {{ $attributes->merge(['class' => 'btn btn-sm btn-outline-primary rounded-pill px-3 mb-3']) }}>
    <i class="bi bi-chevron-left me-1"></i>{{ $slot }}
</a>