@csrf
<div class="row g-3">
    <div class="col-md-6"><label class="form-label">Rol</label><select class="form-select" name="rol_id" required>@foreach($roles as $rol)<option value="{{ $rol->id }}" @selected(old('rol_id', $usuario->rol_id ?? '') == $rol->id)>{{ $rol->nombre }}</option>@endforeach</select></div>
    <div class="col-md-6"><label class="form-label">Nombre completo</label><input class="form-control" name="name" value="{{ old('name', $usuario->name ?? '') }}" required></div>
    <div class="col-md-6"><label class="form-label">Correo</label><input class="form-control" type="email" name="email" value="{{ old('email', $usuario->email ?? '') }}" required></div>
    <div class="col-md-6"><label class="form-label">Foto de perfil <span class="text-secondary">(opcional)</span></label><input class="form-control" type="file" name="foto" accept="image/jpeg,image/png,image/webp">@if(isset($usuario) && $usuario->foto)<img class="rounded-circle mt-2 object-fit-cover" width="48" height="48" src="{{ asset('storage/'.$usuario->foto) }}" alt="Foto actual de {{ $usuario->name }}">@endif</div>
</div>
@if(!isset($usuario))
    <div class="alert alert-info mt-3 mb-0">El usuario y la contrasena temporal se generan automaticamente y se enviaran despues de confirmar el correo.</div>
@else
    <div class="alert alert-light border mt-3 mb-0">Usuario asignado: <strong>{{ $usuario->username }}</strong></div>
@endif
@if($errors->any())<div class="alert alert-danger mt-3">Corrige los campos indicados.</div>@endif
<button class="btn btn-primary mt-4">Guardar</button> <a class="btn btn-light mt-4" href="{{ route('usuarios.index') }}">Cancelar</a>
