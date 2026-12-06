@extends('layouts.app')

@section('title', 'Usuarios')
@section('page_title', 'Directorio de Usuarios')

@section('topbar_actions')
    <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        <span>Nuevo Usuario</span>
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Gestión de Usuarios (CRUD)</div>
                <div class="card-subtitle">Administra los miembros disponibles para asignar a proyectos y tareas</div>
            </div>
            <form method="GET" action="{{ route('users.index') }}" style="display:flex; gap:8px; align-items:center;">
                <input
                    type="text"
                    name="q"
                    value="{{ $search }}"
                    class="form-control form-control-sm"
                    style="width:250px;"
                    placeholder="Buscar por nombre, correo o usuario..."
                >
                <button type="submit" class="btn btn-secondary btn-sm">Buscar</button>
                @if ($search !== '')
                    <a href="{{ route('users.index') }}" class="btn btn-ghost btn-sm">Limpiar</a>
                @endif
            </form>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Usuario</th>
                        <th>Nombre de usuario</th>
                        <th>Correo electrónico</th>
                        <th>Teléfono</th>
                        <th>Participación</th>
                        <th style="text-align:right;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $u)
                        <tr>
                            <td>
                                <div style="display:flex; align-items:center; gap:11px;">
                                    <div class="avatar avatar-sm {{ $u->avatar_color_class }}">{{ $u->iniciales }}</div>
                                    <div>
                                        <a href="{{ route('users.show', $u) }}" style="font-weight:700;">
                                            {{ $u->nombre }} {{ $u->apellido }}
                                        </a>
                                        @if ($u->id === auth()->id())
                                            <span class="badge badge-indigo" style="font-size:10.5px; margin-left:4px;">Tú</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="hours-mono" style="color:var(--text-muted);">{{ '@' . $u->username }}</td>
                            <td>{{ $u->email }}</td>
                            <td>{{ $u->telefono }}</td>
                            <td>
                                <span class="badge badge-purple" title="Proyectos como encargado">{{ $u->managed_projects_count }} enc.</span>
                                <span class="badge badge-slate" title="Proyectos como colaborador">{{ $u->collaborating_projects_count }} colab.</span>
                                <span class="badge badge-sky" title="Tareas asignadas">{{ $u->assigned_tasks_count }} tareas</span>
                            </td>
                            <td style="text-align:right; white-space:nowrap;">
                                <a href="{{ route('users.show', $u) }}" class="btn btn-secondary btn-xs">Ver</a>
                                <a href="{{ route('users.edit', $u) }}" class="btn btn-secondary btn-xs">Editar</a>
                                @if ($u->id !== auth()->id())
                                    <form method="POST" action="{{ route('users.destroy', $u) }}" style="display:inline;" onsubmit="return confirm('¿Seguro que deseas eliminar al usuario {{ addslashes($u->nombre_completo) }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-xs">Eliminar</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <h4>No se encontraron usuarios</h4>
                                    <p>Intenta con otro término de búsqueda o registra un nuevo usuario.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="card-body" style="padding-top:4px;">
                {{ $users->links() }}
            </div>
        @endif
    </div>
@endsection
