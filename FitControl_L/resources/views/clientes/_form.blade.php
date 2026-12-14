@csrf
<div class="row g-3">
    <div class="col-md-4"><label class="form-label">Nombre</label><input class="form-control" name="nombre" value="{{ old('nombre', $cliente->nombre ?? '') }}" required></div>
    <div class="col-md-4"><label class="form-label">Apellido</label><input class="form-control" name="apellido" value="{{ old('apellido', $cliente->apellido ?? '') }}" required></div>
    <div class="col-md-4"><label class="form-label">Identidad</label><input class="form-control" name="documento_identidad" value="{{ old('documento_identidad', $cliente->documento_identidad ?? '') }}" required></div>
    <div class="col-md-4"><label class="form-label">Telefono</label><input class="form-control" name="telefono" value="{{ old('telefono', $cliente->telefono ?? '') }}" required></div>
    <div class="col-md-4"><label class="form-label">Correo</label><input class="form-control" type="email" name="correo" value="{{ old('correo', $cliente->correo ?? '') }}" required></div>
    <div class="col-md-4"><label class="form-label">Fecha de nacimiento</label><input class="form-control" type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento', isset($cliente) ? $cliente->fecha_nacimiento->format('Y-m-d') : '') }}" required></div>
    <div class="col-md-4"><label class="form-label">Foto de perfil <span class="text-secondary">(opcional)</span></label><input class="form-control" type="file" name="foto" accept="image/jpeg,image/png,image/webp">@if(isset($cliente) && $cliente->usuario?->foto)<img class="rounded-circle mt-2 object-fit-cover" width="48" height="48" src="{{ asset('storage/'.$cliente->usuario->foto) }}" alt="Foto actual de {{ $cliente->nombre }}">@endif</div>
</div>
@if(!isset($cliente))
    <div class="alert alert-info mt-3 mb-0">Se enviara un correo de verificacion al crear el cliente. Sus credenciales temporales se enviaran solo despues de confirmar el pago de su membresia.</div>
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
