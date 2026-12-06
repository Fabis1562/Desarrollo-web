@extends('layouts.app')

@section('title', 'Inicio')
@section('page_title', 'Panel Principal')

@section('topbar_actions')
    <a href="{{ route('projects.create') }}" class="btn btn-primary btn-sm">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        <span>Nuevo Proyecto</span>
    </a>
@endsection

@section('content')
    @php
        $hour = now()->hour;
        $greeting = $hour < 12 ? 'Buenos días' : ($hour < 19 ? 'Buenas tardes' : 'Buenas noches');
    @endphp

    <!-- Hero Banner -->
    <section class="hero-banner">
        <div class="hero-content">
            <span class="hero-eyebrow">✨ Espacio de Trabajo Activo</span>
            <h2 class="hero-title">{{ $greeting }}, {{ $user->nombre }}</h2>
            <p class="hero-subtitle">
                Participas en <strong>{{ $totalProjects }} proyecto(s)</strong> y tienes
                <strong>{{ $myPendingTotal }} tarea(s) pendiente(s)</strong> asignada(s) en este momento.
            </p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('tasks.mine') }}" class="btn btn-hero-light">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                <span>Mis Tareas Pendientes ({{ $myPendingTotal }})</span>
            </a>
            <a href="{{ route('projects.create') }}" class="btn btn-hero-glass">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                <span>Nuevo Proyecto</span>
            </a>
        </div>
    </section>

    <!-- KPIs -->
    <div class="grid-4">
        <div class="kpi-card">
            <div>
                <div class="kpi-label">Mis Proyectos</div>
                <div class="kpi-value">{{ $totalProjects }}</div>
                <div class="kpi-meta">{{ $managedCount }} encargado · {{ $collaboratingCount }} colaborador</div>
            </div>
            <div class="kpi-icon kpi-indigo">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
            </div>
        </div>

        <div class="kpi-card">
            <div>
                <div class="kpi-label">Tareas Pendientes</div>
                <div class="kpi-value">{{ $myPendingTotal }}</div>
                <div class="kpi-meta"><a href="{{ route('tasks.mine') }}" style="color:var(--primary); font-weight:700;">Ir a Mis Tareas →</a></div>
            </div>
            <div class="kpi-icon kpi-amber">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
        </div>

        <div class="kpi-card">
            <div>
                <div class="kpi-label">Tareas Finalizadas</div>
                <div class="kpi-value">{{ $myCompletedTotal }}</div>
                <div class="kpi-meta">Completadas en tus proyectos</div>
            </div>
            <div class="kpi-icon kpi-green">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            </div>
        </div>

        <div class="kpi-card">
            <div>
                <div class="kpi-label">Proyectos Cerrados</div>
                <div class="kpi-value">{{ $finishedProjectsCount }}</div>
                <div class="kpi-meta">De {{ $totalProjects }} con acceso</div>
            </div>
            <div class="kpi-icon kpi-sky">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
            </div>
        </div>
    </div>

    <div class="grid-2">
        <!-- Mis Tareas Pendientes Preview -->
        <div class="card">
            <div class="card-header">
                <div>
                    <div class="card-title">Mis Tareas Pendientes</div>
                    <div class="card-subtitle">Asignaciones activas en todos tus proyectos</div>
                </div>
                <a href="{{ route('tasks.mine') }}" class="btn btn-secondary btn-sm">Ver todas →</a>
            </div>
            <div class="card-body" style="padding:0;">
                @if ($myPendingTasks->isEmpty())
                    <div class="empty-state">
                        <h4>¡Todo al día!</h4>
                        <p>No tienes tareas pendientes asignadas por ahora.</p>
                    </div>
                @else
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Tarea / Proyecto</th>
                                    <th>Estado</th>
                                    <th>Est.</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($myPendingTasks as $task)
                                    <tr class="status-row-accent-{{ $task->status }}">
                                        <td>
                                            <a href="{{ route('projects.show', $task->project) }}" style="font-weight:700; display:block;">
                                                {{ $task->nombre }}
                                            </a>
                                            <span style="font-size:12px; color:var(--text-muted);">{{ $task->project->nombre }}</span>
                                        </td>
                                        <td>
                                            <span class="badge badge-dot badge-{{ $task->status }}">{{ $task->status_label }}</span>
                                        </td>
                                        <td class="hours-mono" style="color:var(--text-secondary);">{{ number_format($task->horas_estimadas, 1) }} h</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <!-- Actividad Reciente -->
        <div class="card">
            <div class="card-header">
                <div>
                    <div class="card-title">Actividad Reciente del Equipo</div>
                    <div class="card-subtitle">Últimos eventos del historial de tus proyectos</div>
                </div>
            </div>
            <div class="card-body">
                @if ($recentActivity->isEmpty())
                    <div class="empty-state" style="padding:28px 12px;">
                        <h4>Sin actividad registrada</h4>
                        <p>Cuando tú o tu equipo trabajen en un proyecto verás el registro aquí.</p>
                    </div>
                @else
                    <div class="timeline">
                        @foreach ($recentActivity as $event)
                            <div class="timeline-item" style="padding:11px 14px;">
                                <span class="timeline-dot timeline-dot-{{ $event->badge_variant }}"></span>
                                <div class="timeline-meta">
                                    <span style="display:inline-flex; align-items:center; gap:7px; font-weight:700; font-size:13px;">
                                        @if ($event->user)
                                            <span class="avatar avatar-sm {{ $event->user->avatar_color_class }}">{{ $event->user->iniciales }}</span>
                                            {{ $event->user->nombre_completo }}
                                        @else
                                            Usuario eliminado
                                        @endif
                                    </span>
                                    <span class="timeline-time">{{ $event->created_at->diffForHumans() }}</span>
                                </div>
                                <div class="timeline-detail" style="font-size:13px;">
                                    <span class="badge badge-{{ $event->badge_variant }}" style="font-size:11px; margin-right:6px;">{{ $event->accion_label }}</span>
                                    {{ $event->detalle }}
                                </div>
                                <div style="margin-top:6px;">
                                    <a href="{{ route('projects.history', $event->project) }}" style="font-size:12px; color:var(--primary); font-weight:700;">
                                        {{ $event->project->nombre }} →
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Proyectos recientes -->
    <div class="card" style="margin-top:24px;">
        <div class="card-header">
            <div>
                <div class="card-title">Tus Proyectos Recientes</div>
                <div class="card-subtitle">Solo proyectos donde eres encargado o colaborador</div>
            </div>
            <a href="{{ route('projects.index') }}" class="btn btn-secondary btn-sm">Ver todos →</a>
        </div>
        <div class="card-body">
            @if ($projects->isEmpty())
                <div class="empty-state">
                    <h4>Todavía no participas en ningún proyecto</h4>
                    <p>Crea tu primer proyecto para convertirte en encargado e invitar a tus colaboradores.</p>
                    <a href="{{ route('projects.create') }}" class="btn btn-primary">Crear mi primer proyecto</a>
                </div>
            @else
                <div class="grid-3">
                    @foreach ($projects as $project)
                        @php
                            $tTotal = $project->tasks->count();
                            $tDone = $project->tasks->where('status', 'finalizado')->count();
                            $pct = $tTotal > 0 ? (int) round(($tDone / $tTotal) * 100) : 0;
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

                                <div>
                                    <div style="display:flex; justify-content:space-between; font-size:12px; color:var(--text-muted); margin-bottom:6px;">
                                        <span>Avance ({{ $tDone }}/{{ $tTotal }} tareas)</span>
                                        <strong style="color:var(--text);">{{ $pct }}%</strong>
                                    </div>
                                    <div class="progress-track">
                                        <div class="progress-fill {{ $pct === 100 && $tTotal > 0 ? 'progress-fill-done' : '' }}" style="width: {{ $pct }}%;"></div>
                                    </div>
                                </div>

                                <div style="display:flex; justify-content:space-between; align-items:center; padding-top:10px; border-top:1px solid var(--border);">
                                    <div class="avatar-stack">
                                        @foreach ($team->take(4) as $m)
                                            <span class="avatar avatar-sm {{ $m->avatar_color_class }}" title="{{ $m->nombre_completo }}">{{ $m->iniciales }}</span>
                                        @endforeach
                                        @if ($team->count() > 4)
                                            <span class="avatar-more">+{{ $team->count() - 4 }}</span>
                                        @endif
                                    </div>
                                    <div style="display:flex; align-items:center; gap:8px;">
                                        <span class="badge {{ $project->isManager($user) ? 'badge-purple' : 'badge-slate' }}">
                                            {{ $project->isManager($user) ? 'Encargado' : 'Colaborador' }}
                                        </span>
                                        <a href="{{ route('projects.show', $project) }}" style="color:var(--primary); font-weight:700; font-size:13px;">Abrir →</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
