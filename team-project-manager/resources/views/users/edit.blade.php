@extends('layouts.app')

@section('title', 'Editar Usuario')
@section('page_title', 'Editar Usuario: ' . $usuario->nombre_completo)

@section('content')
    <div class="card" style="max-width:740px; margin:0 auto;">
        <div class="card-header">
            <div>
                <div class="card-title">Modificar Datos del Usuario</div>
                <div class="card-subtitle">Deja los campos de contraseña vacíos si deseas mantener la actual</div>
            </div>
            <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm">← Volver al listado</a>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('users.update', $usuario) }}">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <div class="form-group">
                        <label for="nombre" class="form-label">Nombre <span class="required-mark">*</span></label>
                        <input type="text" id="nombre" name="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $usuario->nombre) }}" required minlength="2" maxlength="100">
                        @error('nombre')<span class="error-text">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="apellido" class="form-label">Apellido <span class="required-mark">*</span></label>
                        <input type="text" id="apellido" name="apellido" class="form-control @error('apellido') is-invalid @enderror" value="{{ old('apellido', $usuario->apellido) }}" required minlength="2" maxlength="100">
                        @error('apellido')<span class="error-text">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">Correo electrónico <span class="required-mark">*</span></label>
                        <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $usuario->email) }}" required maxlength="150">
                        @error('email')<span class="error-text">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="username" class="form-label">Nombre de usuario <span class="required-mark">*</span></label>
                        <input type="text" id="username" name="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username', $usuario->username) }}" required minlength="3" maxlength="60" pattern="[A-Za-z0-9._-]+">
                        @error('username')<span class="error-text">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group form-group-full">
                        <label for="telefono" class="form-label">Teléfono <span class="required-mark">*</span></label>
                        <input type="tel" id="telefono" name="telefono" class="form-control @error('telefono') is-invalid @enderror" value="{{ old('telefono', $usuario->telefono) }}" required minlength="7" maxlength="20">
                        @error('telefono')<span class="error-text">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Nueva contraseña (opcional)</label>
                        <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" minlength="6" placeholder="Dejar vacío para conservar">
                        @error('password')<span class="error-text">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">Confirmar nueva contraseña</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" minlength="6" placeholder="Repite la nueva contraseña">
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Actualizar Usuario</button>
                </div>
            </form>
        </div>
    </div>
@endsection
