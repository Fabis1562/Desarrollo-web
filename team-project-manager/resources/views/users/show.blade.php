@extends('layouts.app')

@section('title', $usuario->nombre_completo)
@section('page_title', 'Perfil de Usuario')

@section('content')
    <div class="card" style="max-width:740px; margin:0 auto;">
        <div class="card-header">
            <div style="display:flex; align-items:center; gap:15px;">
                <div class="avatar avatar-lg {{ $usuario->avatar_color_class }}">{{ $usuario->iniciales }}</div>
                <div>
                    <div class="card-title" style="font-size:20px;">{{ $usuario->nombre_completo }}</div>
                    <div class="card-subtitle">{{ '@' . $usuario->username }} · Miembro desde el {{ $usuario->created_at->format('d/m/Y') }}</div>
                </div>
            </div>
            <div style="display:flex; gap:8px;">
                <a href="{{ route('users.edit', $usuario) }}" class="btn btn-primary btn-sm">Editar</a>
                <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm">← Volver</a>
            </div>
        </div>
        <div class="card-body">
            <div class="form-grid" style="margin-bottom:22px;">
                <div style="background:var(--surface-2); padding:14px 16px; border-radius:12px; border:1px solid var(--border);">
                    <div style="font-size:11.5px; color:var(--text-muted); font-weight:700; text-transform:uppercase;">Nombre</div>
                    <div style="font-size:15px; font-weight:700; margin-top:4px;">{{ $usuario->nombre }}</div>
                </div>
                <div style="background:var(--surface-2); padding:14px 16px; border-radius:12px; border:1px solid var(--border);">
                    <div style="font-size:11.5px; color:var(--text-muted); font-weight:700; text-transform:uppercase;">Apellido</div>
                    <div style="font-size:15px; font-weight:700; margin-top:4px;">{{ $usuario->apellido }}</div>
                </div>
                <div style="background:var(--surface-2); padding:14px 16px; border-radius:12px; border:1px solid var(--border);">
                    <div style="font-size:11.5px; color:var(--text-muted); font-weight:700; text-transform:uppercase;">Correo electrónico</div>
                    <div style="font-size:15px; font-weight:700; margin-top:4px;">{{ $usuario->email }}</div>
                </div>
                <div style="background:var(--surface-2); padding:14px 16px; border-radius:12px; border:1px solid var(--border);">
                    <div style="font-size:11.5px; color:var(--text-muted); font-weight:700; text-transform:uppercase;">Nombre de usuario</div>
                    <div style="font-size:15px; font-weight:700; margin-top:4px;" class="hours-mono">{{ '@' . $usuario->username }}</div>
                </div>
                <div style="background:var(--surface-2); padding:14px 16px; border-radius:12px; border:1px solid var(--border);" class="form-group-full">
                    <div style="font-size:11.5px; color:var(--text-muted); font-weight:700; text-transform:uppercase;">Teléfono</div>
                    <div style="font-size:15px; font-weight:700; margin-top:4px;">{{ $usuario->telefono }}</div>
                </div>
            </div>

            <div class="grid-3">
                <div style="text-align:center; padding:16px; border-radius:12px; background:var(--purple-soft); border:1px solid var(--primary-border);">
                    <div style="font-size:26px; font-weight:800; color:var(--purple-text);">{{ $usuario->managed_projects_count }}</div>
                    <div style="font-size:12px; color:var(--purple-text); font-weight:700;">Encargado</div>
                </div>
                <div style="text-align:center; padding:16px; border-radius:12px; background:var(--info-soft); border:1px solid rgba(14,165,233,0.25);">
                    <div style="font-size:26px; font-weight:800; color:var(--info-text);">{{ $usuario->collaborating_projects_count }}</div>
                    <div style="font-size:12px; color:var(--info-text); font-weight:700;">Colaborador</div>
                </div>
                <div style="text-align:center; padding:16px; border-radius:12px; background:var(--success-soft); border:1px solid rgba(16,185,129,0.25);">
                    <div style="font-size:26px; font-weight:800; color:var(--success-text);">{{ $usuario->assigned_tasks_count }}</div>
                    <div style="font-size:12px; color:var(--success-text); font-weight:700;">Tareas asignadas</div>
                </div>
            </div>
        </div>
    </div>
@endsection
