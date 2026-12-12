@if(session('ok'))
    <div class="notice" role="status">{{ session('ok') }}</div>
@endif
@if($errors->any())
    <div class="notice" role="alert">
        <strong>Revise los datos ingresados.</strong>
        <ul>
            @foreach($errors->all() as $mensaje)
                <li>{{ $mensaje }}</li>
            @endforeach
        </ul>
    </div>
@endif
