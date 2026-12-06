@extends('layouts.guest')

@section('title', 'Crear Cuenta')
@section('card_class', 'auth-card-wide')

@section('content')
    <h1 class="auth-title">Crea tu cuenta</h1>
    <p class="auth-subtitle">Completa los 5 campos de tu perfil y tu contraseña para unirte al equipo.</p>

    <form method="POST" action="{{ route('register.post') }}">
        @csrf

        <div class="form-grid">
            <div class="form-group">
                <label for="nombre" class="form-label">Nombre <span class="required-mark">*</span></label>
                <input type="text" id="nombre" name="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre') }}" placeholder="Ej. Laura" required minlength="2" maxlength="100">
                @error('nombre')<span class="error-text">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="apellido" class="form-label">Apellido <span class="required-mark">*</span></label>
                <input type="text" id="apellido" name="apellido" class="form-control @error('apellido') is-invalid @enderror" value="{{ old('apellido') }}" placeholder="Ej. Martínez" required minlength="2" maxlength="100">
                @error('apellido')<span class="error-text">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Correo electrónico <span class="required-mark">*</span></label>
                <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="laura@empresa.com" required maxlength="150">
                @error('email')<span class="error-text">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="username" class="form-label">Nombre de usuario <span class="required-mark">*</span></label>
                <input type="text" id="username" name="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username') }}" placeholder="laura.martinez" required minlength="3" maxlength="60" pattern="[A-Za-z0-9._-]+">
                @error('username')<span class="error-text">{{ $message }}</span>@enderror
            </div>

            <div class="form-group form-group-full">
                <label for="telefono" class="form-label">Teléfono <span class="required-mark">*</span></label>
                <input type="tel" id="telefono" name="telefono" class="form-control @error('telefono') is-invalid @enderror" value="{{ old('telefono') }}" placeholder="4921234567" required minlength="7" maxlength="20">
                @error('telefono')<span class="error-text">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Contraseña <span class="required-mark">*</span></label>
                <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Mínimo 6 caracteres" required minlength="6">
                @error('password')<span class="error-text">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation" class="form-label">Confirmar contraseña <span class="required-mark">*</span></label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Repite la contraseña" required minlength="6">
            </div>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%; margin-top:22px; padding:11.5px 16px; font-size:14.5px;">
            Crear cuenta y entrar →
        </button>
    </form>

    <div class="auth-footer">
        ¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión aquí</a>
    </div>
@endsection
