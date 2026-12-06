@extends('layouts.app')

@section('title', 'Proyectos')
@section('page_title', 'Mis Proyectos')

@section('topbar_actions')
    <a href="{{ route('projects.create') }}" class="btn btn-primary btn-sm">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        <span>Nuevo Proyecto</span>
    </a>
@endsection

@section('content')
    <div class="card" style="margin-bottom:22px;">
        <div class="card-body" style="padding:16px 20px;">
            <form method="GET" action="{{ route('projects.index') }}" class="filter-bar" style="margin-bottom:0;">
                <input
                    type="text"
                    name="q"
                    value="{{ $search }}"
                    class="form-control form-control-sm"
                    style="width:260px;"
                    placeholder="Buscar proyecto por nombre o descripción..."
                >

                <select name="status" class="form-control form-control-sm" style="width:170px;">
                    <option value="">Todos los estados</option>
                    @foreach (\App\Models\Project::STATUSES as $key => $label)
                        <option value="{{ $key }}" {{ $statusFilter === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>

                <select name="rol" class="form-control form-control-sm" style="width:170px;">
                    <option value="">Todos mis roles</option>
                    <option value="encargado" {{ $roleFilter === 'encargado' ? 'selected' : '' }}>Soy Encargado</option>
                    <option value="colaborador" {{ $roleFilter === 'colaborador' ? 'selected' : '' }}>Soy Colaborador</option>
                </select>

                <button type="submit" class="btn btn-primary btn-sm">Filtrar</button>

                @if ($search !== '' || $statusFilter !== '' || $roleFilter !== '')
                    <a href="{{ route('projects.index') }}" class="btn btn-ghost btn-sm">Limpiar</a>
                @endif
            </form>
        </div>
    </div>

    @if ($projects->isEmpty())
        <div class="card">
            <div class="empty-state">
                <div class="empty-state-icon">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
                </div>
                <h4>No tienes proyectos que coincidan con este criterio</h4>
                <p>Recuerda que solo tienes acceso a proyectos donde eres encargado o colaborador. Puedes crear uno nuevo ahora.</p>
                <a href="{{ route('projects.create') }}" class="btn btn-primary">Crear nuevo proyecto</a>
            </div>
        </div>
    @else
        <div class="grid-3">
            @foreach ($projects as $project)
                @php
                    $isManager = $project->isManager(auth()->user());
                    $tTotal = $project->tasks->count();
                    $tDone = $project->tasks->where('status', 'finalizado')->count();
                    $pct = $tTotal > 0 ? (int) round(($tDone / $tTotal) * 100) : 0;
                    $estHours = round((float) $project->tasks->sum('horas_estimadas'), 1);
                    $team = $project->allMembers();
                @endphp
                <div class="project-card">
                    <div class="project-card-stripe stripe-{{ $project->status }}"></div>
                    <div class="project-card-body">
                        <div class="project-card-head">
                            <a href="{{ route('projects.show', $project) }}" class="project-card-title">{{ $project->nombre }}</a>
                            <span class="badge badge-dot badge-{{ $project->status }}">{{ $project->status_label }}</span>
                        </div>

                        <p class="project-card-desc">{{ $project->descripcion }}</p>

                        <div style="display:flex; align-items:center; justify-content:space-between; font-size:12.5px; color:var(--text-muted);">
                            <div style="display:flex; align-items:center; gap:7px; min-width:0;">
                                <div class="avatar avatar-sm {{ $project->encargado->avatar_color_class }}">{{ $project->encargado->iniciales }}</div>
                                <span style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis; font-weight:600; color:var(--text-secondary);">
                                    {{ $project->encargado->nombre_completo }}
                                </span>
                            </div>
                            <span class="badge {{ $isManager ? 'badge-purple' : 'badge-slate' }}">
                                {{ $isManager ? 'Encargado' : 'Colaborador' }}
                            </span>
                        </div>

                        <div>
                            <div style="display:flex; justify-content:space-between; font-size:12px; color:var(--text-muted); margin-bottom:6px;">
                                <span>{{ $tDone }}/{{ $tTotal }} tareas · {{ $estHours }} h est.</span>
                                <strong style="color:var(--text);">{{ $pct }}%</strong>
                            </div>
                            <div class="progress-track">
                                <div class="progress-fill {{ $pct === 100 && $tTotal > 0 ? 'progress-fill-done' : '' }}" style="width: {{ $pct }}%;"></div>
                            </div>
                        </div>

                        <div style="display:flex; justify-content:space-between; align-items:center; padding-top:11px; border-top:1px solid var(--border);">
                            <div class="avatar-stack">
                                @foreach ($team->take(4) as $m)
                                    <span class="avatar avatar-sm {{ $m->avatar_color_class }}" title="{{ $m->nombre_completo }}">{{ $m->iniciales }}</span>
                                @endforeach
                                @if ($team->count() > 4)
                                    <span class="avatar-more">+{{ $team->count() - 4 }}</span>
                                @endif
                            </div>
                            <div style="display:flex; gap:6px;">
                                <a href="{{ route('projects.history', $project) }}" class="btn btn-ghost btn-xs">Historial</a>
                                <a href="{{ route('projects.show', $project) }}" class="btn btn-primary btn-xs">Gestionar →</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{ $projects->links() }}
    @endif
@endsection
