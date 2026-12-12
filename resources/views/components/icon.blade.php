@props(['name'])
@php
        $paths = [
            'panel'=>'M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z',
            'reservas'=>'M4 5h16v16H4z M8 3v4 M16 3v4 M4 10h16 M8 14h3 M14 14h2',
            'huespedes'=>'M12 13a4 4 0 1 0 0-8 4 4 0 0 0 0 8z M4 21c0-8 16-8 16 0',
            'reportes'=>'M3 3v17h18 M7 16v-4 M12 16V8 M17 16V5',
            'admin'=>'M3 7h18 M3 17h18 M8 4v6 M16 14v6',
        ];
@endphp
<svg class="icon" aria-hidden="true" viewBox="0 0 24 24">
    <path d="{{ $paths[$name] }}">
    </path>
</svg>
