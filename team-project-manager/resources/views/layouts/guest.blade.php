<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Acceso') — Team Project Manager</title>
    <script>
        (function () {
            if (localStorage.getItem('tpm_theme') === 'dark') {
                document.documentElement.setAttribute('data-theme', 'dark');
            }
        })();
    </script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=2">
</head>
<body>
<div class="auth-split">
    <!-- Panel Izquierdo Visual -->
    <section class="auth-showcase">
        <div class="auth-orb-1"></div>
        <div class="auth-orb-2"></div>

        <div class="auth-showcase-inner">
            <div style="display:flex; align-items:center; gap:12px;">
                <div class="brand-icon">TP</div>
                <div>
                    <strong style="font-size:17px; display:block; letter-spacing:-0.3px;">Team Project Manager</strong>
                    <span style="font-size:12px; color:#94a3b8;">Plataforma de Gestión en Equipo</span>
                </div>
            </div>

            <h2 class="auth-hero-heading">Organiza proyectos, tareas y equipos en un solo lugar.</h2>
            <p class="auth-hero-desc">
                Control de roles por proyecto, flujo de estados reversibles, contraste entre horas estimadas y reales, e historial completo de actividad.
            </p>

            <div class="auth-feature-list">
                <div class="auth-feature-item">
                    <div class="auth-feature-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <div>
                        <strong>Acceso seguro por proyecto</strong>
                        <span>Solo encargados y colaboradores autorizados pueden ver y trabajar en cada proyecto.</span>
                    </div>
                </div>

                <div class="auth-feature-item">
                    <div class="auth-feature-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <div>
                        <strong>Contraste real de horas invertidas</strong>
                        <span>Mide el desempeño comparando las horas planeadas contra las reales al finalizar cada tarea.</span>
                    </div>
                </div>

                <div class="auth-feature-item">
                    <div class="auth-feature-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                    </div>
                    <div>
                        <strong>Panel central de Mis Tareas Pendientes</strong>
                        <span>Visualiza todas tus tareas asignadas ordenadas por estatus sin entrar proyecto por proyecto.</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="auth-showcase-inner" style="font-size:12px; color:#94a3b8; margin-top:28px;">
            Proyecto Final Avanzado · Laravel 12 &amp; MySQL
        </div>
    </section>

    <!-- Panel Derecho de Formulario -->
    <section class="auth-form-pane">
        <div class="auth-card @yield('card_class')">
            @if (session('success'))
                <div class="alert alert-success">
                    <span class="alert-icon">✓</span>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-error">
                    <span class="alert-icon">✕</span>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            @if (session('info'))
                <div class="alert alert-info">
                    <span class="alert-icon">i</span>
                    <div>{{ session('info') }}</div>
                </div>
            @endif

            @yield('content')
        </div>
    </section>
</div>

<script>
    function togglePasswordVisibility(inputId) {
        const input = document.getElementById(inputId);
        if (!input) return;
        input.type = input.type === 'password' ? 'text' : 'password';
    }
</script>
@stack('scripts')
</body>
</html>
