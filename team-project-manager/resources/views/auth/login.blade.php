@extends('layouts.guest')

@section('title', 'Iniciar Sesión')

@section('content')
    <h1 class="auth-title">Bienvenido de nuevo</h1>
    <p class="auth-subtitle">Ingresa con tu correo electrónico o nombre de usuario para acceder a tus proyectos.</p>

    <form method="POST" action="{{ route('login.post') }}">
        @csrf

        <div class="form-group">
            <label for="login" class="form-label">Correo o nombre de usuario <span class="required-mark">*</span></label>
            <div class="input-icon-wrap">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                <input
                    type="text"
                    id="login"
                    name="login"
                    class="form-control @error('login') is-invalid @enderror"
                    value="{{ old('login') }}"
                    placeholder="ej. cmendoza o carlos@equipo.com"
                    required
                    autofocus
                >
            </div>
            @error('login')
                <span class="error-text">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Contraseña <span class="required-mark">*</span></label>
            <div class="input-icon-wrap">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    style="padding-right:40px;"
                    placeholder="Ingresa tu contraseña"
                    required
                    minlength="6"
                >
                <button type="button" class="password-toggle-btn" onclick="togglePasswordVisibility('password')" title="Mostrar u ocultar contraseña" aria-label="Mostrar contraseña">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                </button>
            </div>
            @error('password')
                <span class="error-text">{{ $message }}</span>
            @enderror
        </div>

        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:20px;">
            <label style="display:inline-flex; align-items:center; gap:8px; font-size:13px; color:var(--text-muted); cursor:pointer;">
                <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                <span>Mantener sesión iniciada</span>
            </label>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%; padding:11.5px 16px; font-size:14.5px;">
            Entrar al sistema →
        </button>
    </form>

    <div class="auth-footer">
        ¿Aún no tienes cuenta? <a href="{{ route('register') }}">Regístrate gratis</a>
    </div>

    <div class="demo-box">
        <div style="font-size:12px; font-weight:700; color:var(--text);">Acceso rápido de prueba (clic para rellenar):</div>
        <div class="demo-chip-row">
            <button type="button" class="demo-chip" onclick="fillDemo('cmendoza')">Carlos (Encargado)</button>
            <button type="button" class="demo-chip" onclick="fillDemo('mlopez')">Mariana (Colab. / Enc.)</button>
            <button type="button" class="demo-chip" onclick="fillDemo('rcastro')">Roberto (Colaborador)</button>
            <button type="button" class="demo-chip" onclick="fillDemo('sramirez')">Sofía (Externa P1)</button>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function fillDemo(username) {
        document.getElementById('login').value = username;
        document.getElementById('password').value = 'password123';
    }
</script>
@endpush
