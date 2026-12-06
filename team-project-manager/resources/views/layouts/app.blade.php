<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Team Project Manager') — Gestor de Proyectos</title>
    <script>
        (function () {
            const saved = localStorage.getItem('tpm_theme');
            if (saved === 'dark') {
                document.documentElement.setAttribute('data-theme', 'dark');
            }
        })();
    </script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=2">
</head>
<body>
@php
    $authUser = auth()->user();
    $pendingTasksBadge = $authUser ? $authUser->pendingAssignedTasksCount() : 0;
@endphp

<div class="app-shell">
    <!-- Sidebar -->
    <aside class="sidebar" id="appSidebar">
        <a href="{{ route('dashboard') }}" class="sidebar-brand">
            <div class="brand-icon">TP</div>
            <div class="brand-text">
                <strong>Team Project Mgr</strong>
                <span>Gestión Colaborativa</span>
            </div>
        </a>

        <nav class="sidebar-nav">
            <div class="nav-section-label">Espacio de trabajo</div>

            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/></svg>
                <span>Inicio</span>
            </a>

            <a href="{{ route('tasks.mine') }}" class="nav-link {{ request()->routeIs('tasks.mine') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                <span>Mis Tareas Pendientes</span>
                <span class="nav-badge {{ $pendingTasksBadge === 0 ? 'nav-badge-zero' : '' }}">{{ $pendingTasksBadge }}</span>
            </a>

            <div class="nav-section-label">Administración</div>

            <a href="{{ route('projects.index') }}" class="nav-link {{ request()->routeIs('projects.*') || request()->routeIs('tasks.create') || request()->routeIs('tasks.edit') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
                <span>Proyectos</span>
            </a>

            <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                <span>Usuarios</span>
            </a>

            <div class="nav-section-label">Atajo</div>

            <a href="{{ route('projects.create') }}" class="nav-link nav-link-cta">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
                <span>Crear Nuevo Proyecto</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="user-pill">
                <div class="avatar {{ $authUser->avatar_color_class }}">{{ $authUser->iniciales }}</div>
                <div class="user-pill-info">
                    <strong>{{ $authUser->nombre_completo }}</strong>
                    <span>{{ '@' . $authUser->username }}</span>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    <span>Cerrar sesión</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Area -->
    <div class="main-area">
        <header class="topbar">
            <div class="topbar-left">
                <button type="button" class="menu-toggle" onclick="document.getElementById('appSidebar').classList.toggle('open')" aria-label="Abrir menú">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                </button>
                <h1 class="page-heading">@yield('page_title', 'Panel Principal')</h1>
            </div>
            <div class="topbar-actions">
                <button type="button" class="theme-toggle" id="themeToggleBtn" onclick="toggleTheme()" title="Cambiar modo claro / oscuro" aria-label="Cambiar tema">
                    <svg id="themeIconSun" style="display:none;" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
                    <svg id="themeIconMoon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                </button>

                <a href="{{ route('tasks.mine') }}" class="btn btn-secondary btn-sm">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                    <span>Mis Tareas ({{ $pendingTasksBadge }})</span>
                </a>
                @yield('topbar_actions')
            </div>
        </header>

        <main class="content-wrapper">
            @if (session('success'))
                <div class="alert alert-success">
                    <span class="alert-icon">✓</span>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="alert-close" onclick="this.parentElement.remove()">&times;</button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-error">
                    <span class="alert-icon">✕</span>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="alert-close" onclick="this.parentElement.remove()">&times;</button>
                </div>
            @endif

            @if (session('info'))
                <div class="alert alert-info">
                    <span class="alert-icon">i</span>
                    <div>{{ session('info') }}</div>
                    <button type="button" class="alert-close" onclick="this.parentElement.remove()">&times;</button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    <span class="alert-icon">!</span>
                    <div>
                        <strong>Por favor corrige los siguientes errores:</strong>
                        <ul style="margin-top:6px; padding-left:18px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button type="button" class="alert-close" onclick="this.parentElement.remove()">&times;</button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<!-- Modal global para Finalizar Tarea (Regla 5 y Regla 9: Horas reales invertidas) -->
<div class="modal-backdrop" id="finalizeTaskModal" role="dialog" aria-modal="true" aria-labelledby="finalizeModalTitle">
    <div class="modal-box">
        <div class="modal-header">
            <h3 id="finalizeModalTitle">Finalizar tarea y registrar tiempo</h3>
            <button type="button" class="modal-close" onclick="closeFinalizeModal()">&times;</button>
        </div>
        <form id="finalizeTaskForm" method="POST" action="">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="finalizado">
            <div class="modal-body">
                <p style="font-size:13.5px; color:var(--text-muted); margin-bottom:14px;">
                    Estás por marcar como <strong style="color:var(--success-text);">Finalizada</strong> la tarea:
                    <strong id="finalizeTaskName" style="color:var(--text);"></strong>.
                </p>

                <div style="background:var(--surface-2); border:1px solid var(--border); border-radius:12px; padding:13px 15px; margin-bottom:16px; display:flex; justify-content:space-between; align-items:center;">
                    <span style="font-size:13px; color:var(--text-muted); font-weight:600;">Horas estimadas planeadas</span>
                    <strong id="finalizeEstimatedDisplay" class="hours-mono" style="font-size:16px; color:var(--primary);">0 h</strong>
                </div>

                <div class="form-group" style="margin-bottom:12px;">
                    <label for="finalizeRealHoursInput" class="form-label">
                        Horas reales invertidas <span class="required-mark">*</span>
                    </label>
                    <input
                        type="number"
                        id="finalizeRealHoursInput"
                        name="horas_reales"
                        class="form-control"
                        step="0.01"
                        min="0.01"
                        max="9999.99"
                        placeholder="Ej. 4.5"
                        required
                        oninput="updateHoursContrastPreview()"
                    >
                    <div class="form-hint">Dato obligatorio para contrastar lo planeado vs. lo verdaderamente invertido.</div>
                </div>

                <div id="hoursContrastPreview" style="display:none; padding:11px 14px; border-radius:10px; font-size:13px; font-weight:700;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeFinalizeModal()">Cancelar</button>
                <button type="submit" class="btn btn-success">✓ Confirmar y finalizar</button>
            </div>
        </form>
    </div>
</div>

<script>
    function syncThemeIcon() {
        const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        const sun = document.getElementById('themeIconSun');
        const moon = document.getElementById('themeIconMoon');
        if (sun && moon) {
            sun.style.display = isDark ? 'block' : 'none';
            moon.style.display = isDark ? 'none' : 'block';
        }
    }

    function toggleTheme() {
        const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        if (isDark) {
            document.documentElement.removeAttribute('data-theme');
            localStorage.setItem('tpm_theme', 'light');
        } else {
            document.documentElement.setAttribute('data-theme', 'dark');
            localStorage.setItem('tpm_theme', 'dark');
        }
        syncThemeIcon();
    }
    syncThemeIcon();

    let currentFinalizeEstimated = 0;

    function openFinalizeModal(actionUrl, taskName, estimatedHours) {
        currentFinalizeEstimated = parseFloat(estimatedHours) || 0;
        document.getElementById('finalizeTaskForm').action = actionUrl;
        document.getElementById('finalizeTaskName').textContent = taskName;
        document.getElementById('finalizeEstimatedDisplay').textContent = currentFinalizeEstimated.toFixed(2) + ' h';

        const input = document.getElementById('finalizeRealHoursInput');
        input.value = currentFinalizeEstimated > 0 ? currentFinalizeEstimated : '';
        updateHoursContrastPreview();

        document.getElementById('finalizeTaskModal').classList.add('open');
        setTimeout(() => input.focus(), 60);
    }

    function closeFinalizeModal() {
        document.getElementById('finalizeTaskModal').classList.remove('open');
    }

    function updateHoursContrastPreview() {
        const val = parseFloat(document.getElementById('finalizeRealHoursInput').value);
        const box = document.getElementById('hoursContrastPreview');
        if (isNaN(val) || val <= 0) {
            box.style.display = 'none';
            return;
        }
        const diff = +(val - currentFinalizeEstimated).toFixed(2);
        box.style.display = 'block';
        if (diff > 0) {
            box.style.background = 'var(--danger-soft)';
            box.style.color = 'var(--danger-text)';
            box.textContent = `Contraste: +${diff} h por encima de lo estimado.`;
        } else if (diff < 0) {
            box.style.background = 'var(--success-soft)';
            box.style.color = 'var(--success-text)';
            box.textContent = `Contraste: ${Math.abs(diff)} h ahorradas respecto a lo estimado.`;
        } else {
            box.style.background = 'var(--info-soft)';
            box.style.color = 'var(--info-text)';
            box.textContent = 'Contraste: tiempo invertido exactamente igual a lo planeado.';
        }
    }

    function handleTaskStatusSelect(selectEl, actionUrl, taskName, estimatedHours, previousStatus) {
        if (selectEl.value === 'finalizado') {
            selectEl.value = previousStatus;
            openFinalizeModal(actionUrl, taskName, estimatedHours);
        } else {
            selectEl.form.submit();
        }
    }

    document.getElementById('finalizeTaskModal').addEventListener('click', function (e) {
        if (e.target === this) {
            closeFinalizeModal();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeFinalizeModal();
        }
    });
</script>
@stack('scripts')
</body>
</html>
