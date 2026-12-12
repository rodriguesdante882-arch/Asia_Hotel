@props(['items'])
@if($items->hasPages())
    <nav class="pager" aria-label="Paginación">
        <small>Página {{ $items->currentPage() }} de {{ $items->lastPage() }}</small>
        @if($items->previousPageUrl())
            <a class="btn light small" href="{{ $items->previousPageUrl() }}">Anterior</a>
        @endif
        @if($items->nextPageUrl())
            <a class="btn light small" href="{{ $items->nextPageUrl() }}">Siguiente</a>
        @endif
    </nav>
@endif
