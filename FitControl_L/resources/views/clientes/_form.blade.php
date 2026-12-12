@csrf
<div class="row g-3">
    <div class="col-md-4"><label class="form-label">Estado</label><select class="form-select" name="estado_cliente_id" required>@foreach($estados as $estado)<option value="{{ $estado->id }}" @selected(old('estado_cliente_id', $cliente->estado_cliente_id ?? '') == $estado->id)>{{ $estado->nombre }}</option>@endforeach</select></div>
    <div class="col-md-4"><label class="form-label">Nombre</label><input class="form-control" name="nombre" value="{{ old('nombre', $cliente->nombre ?? '') }}" required></div>
    <div class="col-md-4"><label class="form-label">Apellido</label><input class="form-control" name="apellido" value="{{ old('apellido', $cliente->apellido ?? '') }}" required></div>
    <div class="col-md-4"><label class="form-label">Identidad</label><input class="form-control" name="documento_identidad" value="{{ old('documento_identidad', $cliente->documento_identidad ?? '') }}" required></div>
    <div class="col-md-4"><label class="form-label">Teléfono</label><input class="form-control" name="telefono" value="{{ old('telefono', $cliente->telefono ?? '') }}" required></div>
    <div class="col-md-4"><label class="form-label">Correo</label><input class="form-control" type="email" name="correo" value="{{ old('correo', $cliente->correo ?? '') }}" required></div>
    <div class="col-md-4"><label class="form-label">Fecha de nacimiento</label><input class="form-control" type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento', isset($cliente) ? $cliente->fecha_nacimiento->format('Y-m-d') : '') }}" required></div>
    <div class="col-md-4"><label class="form-label">Usuario</label><input class="form-control" name="username" value="{{ old('username', $cliente->usuario->username ?? '') }}" required></div>
    <div class="col-md-4"><label class="form-label">{{ isset($cliente) ? 'Nueva contraseña (opcional)' : 'Contraseña' }}</label><input class="form-control" type="password" name="password" @required(! isset($cliente))></div>
    <div class="col-md-4"><label class="form-label">Confirmar contraseña</label><input class="form-control" type="password" name="password_confirmation" @required(! isset($cliente))></div>
</div>
@if($errors->any())<div class="alert alert-danger mt-3">Corrige los campos indicados.</div>@endif
<button class="btn btn-primary mt-4">Guardar</button> <a class="btn btn-link mt-4" href="{{ route('clientes.index') }}">Cancelar</a>
