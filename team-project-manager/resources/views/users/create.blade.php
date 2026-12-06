@extends('layouts.app')

@section('title', 'Nuevo Usuario')
@section('page_title', 'Registrar Nuevo Usuario')

@section('content')
    <div class="card" style="max-width:740px; margin:0 auto;">
        <div class="card-header">
            <div>
                <div class="card-title">Alta de Usuario</div>
                <div class="card-subtitle">Todos los campos son obligatorios y se validan estrictamente</div>
            </div>
            <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm">← Volver al listado</a>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('users.store') }}">
                @csrf

                <div class="form-grid">
                    <div class="form-group">
                        <label for="nombre" class="form-label">Nombre <span class="required-mark">*</span></label>
                        <input type="text" id="nombre" name="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre') }}" required minlength="2" maxlength="100" placeholder="Ej. Sofía">
                        @error('nombre')<span class="error-text">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="apellido" class="form-label">Apellido <span class="required-mark">*</span></label>
                        <input type="text" id="apellido" name="apellido" class="form-control @error('apellido') is-invalid @enderror" value="{{ old('apellido') }}" required minlength="2" maxlength="100" placeholder="Ej. Ramírez">
                        @error('apellido')<span class="error-text">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">Correo electrónico <span class="required-mark">*</span></label>
                        <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required maxlength="150" placeholder="sofia@equipo.com">
                        @error('email')<span class="error-text">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="username" class="form-label">Nombre de usuario <span class="required-mark">*</span></label>
                        <input type="text" id="username" name="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username') }}" required minlength="3" maxlength="60" pattern="[A-Za-z0-9._-]+" placeholder="sramirez">
                        @error('username')<span class="error-text">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group form-group-full">
                        <label for="telefono" class="form-label">Teléfono <span class="required-mark">*</span></label>
                        <input type="tel" id="telefono" name="telefono" class="form-control @error('telefono') is-invalid @enderror" value="{{ old('telefono') }}" required minlength="7" maxlength="20" placeholder="4921234567">
                        @error('telefono')<span class="error-text">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Contraseña <span class="required-mark">*</span></label>
                        <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" required minlength="6" placeholder="Mínimo 6 caracteres">
                        @error('password')<span class="error-text">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">Confirmar contraseña <span class="required-mark">*</span></label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required minlength="6" placeholder="Repite la contraseña">
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Guardar Usuario</button>
                </div>
            </form>
        </div>
    </div>
@endsection
