@extends('layouts.app')

@section('title', 'Historial — ' . $project->nombre)
@section('page_title', 'Historial del Proyecto')

@section('topbar_actions')
    <a href="{{ route('projects.show', $project) }}" class="btn btn-secondary btn-sm">← Volver al proyecto</a>
@endsection

@section('content')
    <section class="hero-banner" style="padding:22px 26px;">
        <div class="hero-content">
            <span class="hero-eyebrow">🕒 Auditoría de Cambios · {{ $project->status_label }}</span>
            <h2 class="hero-title" style="font-size:22px;">{{ $project->nombre }}</h2>
            <p class="hero-subtitle">Registro cronológico de quién realizó cada acción dentro del proyecto y en qué momento.</p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('projects.show', $project) }}" class="btn btn-hero-light btn-sm">← Regresar al proyecto</a>
        </div>
    </section>

    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Línea de Tiempo ({{ $histories->total() }})</div>
                <div class="card-subtitle">Filtra por tipo de evento o miembro del equipo</div>
            </div>
            <form method="GET" action="{{ route('projects.history', $project) }}" class="filter-bar" style="margin-bottom:0;">
                <select name="accion" class="form-control form-control-sm" style="width:190px;" onchange="this.form.submit()">
                    <option value="">Todas las acciones</option>
                    @foreach (\App\Models\ProjectHistory::ACTION_LABELS as $aKey => $aLabel)
                        <option value="{{ $aKey }}" {{ $actionFilter === $aKey ? 'selected' : '' }}>{{ $aLabel }}</option>
                    @endforeach
                </select>

                <select name="miembro" class="form-control form-control-sm" style="width:190px;" onchange="this.form.submit()">
                    <option value="">Todos los miembros</option>
                    @foreach ($members as $m)
                        <option value="{{ $m->id }}" {{ $memberFilter === (string) $m->id ? 'selected' : '' }}>{{ $m->nombre_completo }}</option>
                    @endforeach
                </select>

                @if ($actionFilter !== '' || $memberFilter !== '')
                    <a href="{{ route('projects.history', $project) }}" class="btn btn-ghost btn-sm">Limpiar</a>
                @endif
            </form>
        </div>

        <div class="card-body">
            @if ($histories->isEmpty())
                <div class="empty-state">
                    <h4>Sin eventos registrados</h4>
                    <p>No se encontraron registros en el historial con los filtros seleccionados.</p>
                </div>
            @else
                <div class="timeline">
                    @foreach ($histories as $item)
                        <div class="timeline-item">
                            <span class="timeline-dot timeline-dot-{{ $item->badge_variant }}"></span>
                            <div class="timeline-meta">
                                <div class="timeline-user">
                                    @if ($item->user)
                                        <div class="avatar avatar-sm {{ $item->user->avatar_color_class }}">{{ $item->user->iniciales }}</div>
                                        <span>{{ $item->user->nombre_completo }}</span>
                                        <span style="font-size:12px; color:var(--text-muted); font-weight:500;">({{ '@' . $item->user->username }})</span>
                                    @else
                                        <span>Usuario eliminado</span>
                                    @endif
                                    <span class="badge badge-{{ $item->badge_variant }}">{{ $item->accion_label }}</span>
                                </div>
                                <div class="timeline-time" title="{{ $item->created_at->format('d/m/Y H:i:s') }}">
                                    <strong>{{ $item->created_at->format('d/m/Y H:i') }}</strong> · {{ $item->created_at->diffForHumans() }}
                                </div>
                            </div>
                            <div class="timeline-detail">{{ $item->detalle }}</div>
                        </div>
                    @endforeach
                </div>

                {{ $histories->links() }}
            @endif
        </div>
    </div>
@endsection
