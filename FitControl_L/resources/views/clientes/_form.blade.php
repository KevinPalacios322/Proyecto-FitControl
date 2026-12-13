@csrf
<div class="row g-3">
    <div class="col-md-4"><label class="form-label">Nombre</label><input class="form-control" name="nombre" value="{{ old('nombre', $cliente->nombre ?? '') }}" required></div>
    <div class="col-md-4"><label class="form-label">Apellido</label><input class="form-control" name="apellido" value="{{ old('apellido', $cliente->apellido ?? '') }}" required></div>
    <div class="col-md-4"><label class="form-label">Identidad</label><input class="form-control" name="documento_identidad" value="{{ old('documento_identidad', $cliente->documento_identidad ?? '') }}" required></div>
    <div class="col-md-4"><label class="form-label">Telefono</label><input class="form-control" name="telefono" value="{{ old('telefono', $cliente->telefono ?? '') }}" required></div>
    <div class="col-md-4"><label class="form-label">Correo</label><input class="form-control" type="email" name="correo" value="{{ old('correo', $cliente->correo ?? '') }}" required></div>
    <div class="col-md-4"><label class="form-label">Fecha de nacimiento</label><input class="form-control" type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento', isset($cliente) ? $cliente->fecha_nacimiento->format('Y-m-d') : '') }}" required></div>
</div>
@if(!isset($cliente))
    <div class="alert alert-info mt-3 mb-0">El usuario se generara con nombre, apellido y los ultimos dos digitos del ano de nacimiento, por ejemplo: ana.martinez90. La contrasena temporal se enviara al confirmar el correo.</div>
@else
    <div class="alert alert-light border mt-3 mb-0">Usuario asignado: <strong>{{ $cliente->usuario->username }}</strong></div>
@endif
@if($errors->any())
    <div class="alert alert-danger mt-3 mb-0">
        <strong>Revisa lo siguiente:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<button class="btn btn-primary mt-4">Guardar</button> <a class="btn btn-link mt-4" href="{{ route('clientes.index') }}">Cancelar</a>
