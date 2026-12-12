@props(['url'])
@can('administrar')
    <details class="sheet">
        <summary>Eliminar registro sin dependencias</summary>
        <form method="post" action="{{ $url }}" class="fields">
            @csrf @method('DELETE')
            <label class="field">
                <span>Motivo de eliminación</span>
                <input name="motivo" minlength="4" maxlength="200" required>
            </label>
            <div>
                <button class="btn light">Confirmar eliminación</button>
            </div>
        </form>
    </details>
@endcan
