@extends('layouts.app')

@section('title', $project->nombre)
@section('page_title', $project->nombre)

@section('topbar_actions')
    <a href="{{ route('projects.history', $project) }}" class="btn btn-secondary btn-sm">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        <span>Historial ({{ $recentHistoryCount }})</span>
    </a>
    @if ($project->status !== 'finalizado')
        <a href="{{ route('tasks.create', $project) }}" class="btn btn-primary btn-sm">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            <span>Nueva Tarea</span>
        </a>
    @endif
@endsection

@section('content')
    <!-- Banner Superior del Proyecto -->
    <section class="hero-banner" style="padding:24px 28px;">
        <div class="hero-content" style="max-width:700px;">
            <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap; margin-bottom:10px;">
                <span class="hero-eyebrow" style="margin-bottom:0;">
                    ● {{ $project->status_label }}
                </span>
                <span class="hero-eyebrow" style="margin-bottom:0; background:rgba(139,92,246,0.28);">
                    {{ $isManager ? '★ Encargado del Proyecto' : 'Colaborador' }}
                </span>
                <span style="font-size:12px; color:#c7d2fe;">Creado el {{ $project->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <h2 class="hero-title" style="font-size:24px;">{{ $project->nombre }}</h2>
            <p class="hero-subtitle">{{ $project->descripcion }}</p>
        </div>

        @if ($isManager)
            <div style="position:relative; z-index:2; display:flex; flex-direction:column; align-items:flex-end; gap:9px;">
                <div style="display:flex; gap:8px; flex-wrap:wrap;">
                    <a href="{{ route('projects.edit', $project) }}" class="btn btn-hero-glass btn-sm">Editar</a>
                    <form method="POST" action="{{ route('projects.destroy', $project) }}" onsubmit="return confirm('¿Seguro que deseas eliminar el proyecto y todas sus tareas e historial?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                    </form>
                </div>

                <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                    @if ($project->status !== 'finalizado')
                        <form method="POST" action="{{ route('projects.status', $project) }}">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="form-control form-control-sm" style="background:rgba(255,255,255,0.95); color:#0f172a; border-color:transparent;" onchange="this.form.submit()" aria-label="Cambiar estado del proyecto">
                                <option value="agendado" {{ $project->status === 'agendado' ? 'selected' : '' }}>Estado: Agendado</option>
                                <option value="en_proceso" {{ $project->status === 'en_proceso' ? 'selected' : '' }}>Estado: En proceso</option>
                            </select>
                        </form>

                        <form method="POST" action="{{ route('projects.status', $project) }}" onsubmit="return confirm('¿Marcar el proyecto como Finalizado?');">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="finalizado">
                            <button
                                type="submit"
                                class="btn btn-success btn-sm"
                                {{ $unfinishedTasks > 0 ? 'disabled' : '' }}
                                title="{{ $unfinishedTasks > 0 ? "Faltan {$unfinishedTasks} tarea(s) por terminar." : 'Finalizar proyecto' }}"
                            >
                                ✓ Finalizar Proyecto
                            </button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('projects.status', $project) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="en_proceso">
                            <button type="submit" class="btn btn-hero-light btn-sm">↺ Reabrir proyecto</button>
                        </form>
                    @endif
                </div>

                @if ($project->status !== 'finalizado' && $unfinishedTasks > 0)
                    <span style="font-size:11.8px; color:#fde68a; font-weight:600;">
                        ⚠ Faltan {{ $unfinishedTasks }} tarea(s) por terminar para finalizar el proyecto.
                    </span>
                @elseif ($project->status !== 'finalizado' && $totalTasks > 0)
                    <span style="font-size:11.8px; color:#6ee7b7; font-weight:700;">
                        ✓ ¡Todas las tareas están terminadas! Ya puedes finalizar el proyecto.
                    </span>
                @endif
            </div>
        @endif
    </section>

    <!-- Métricas del Proyecto + Contraste Visual de Horas -->
    @php
        $hoursDiff = round($totalRealHours - $finishedEstimatedHours, 2);
        $maxCompare = max($finishedEstimatedHours, $totalRealHours, 0.01);
        $estBarPct = $finishedTasks > 0 ? min(100, round(($finishedEstimatedHours / $maxCompare) * 100)) : 0;
        $realBarPct = $finishedTasks > 0 ? min(100, round(($totalRealHours / $maxCompare) * 100)) : 0;
    @endphp
    <div class="grid-4">
        <div class="kpi-card">
            <div style="flex:1;">
                <div class="kpi-label">Avance Global</div>
                <div class="kpi-value">{{ $progressPercent }}%</div>
                <div class="progress-track" style="margin-top:9px; height:6px;">
                    <div class="progress-fill {{ $progressPercent === 100 && $totalTasks > 0 ? 'progress-fill-done' : '' }}" style="width:{{ $progressPercent }}%;"></div>
                </div>
                <div class="kpi-meta">{{ $finishedTasks }} de {{ $totalTasks }} tareas finalizadas</div>
            </div>
            <div class="kpi-icon kpi-indigo">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            </div>
        </div>

        <div class="kpi-card">
            <div>
                <div class="kpi-label">Tareas Pendientes</div>
                <div class="kpi-value">{{ $unfinishedTasks }}</div>
                <div class="kpi-meta">Agendado / Proceso / Revisión</div>
            </div>
            <div class="kpi-icon kpi-amber">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            </div>
        </div>

        <div class="kpi-card">
            <div>
                <div class="kpi-label">Horas Estimadas</div>
                <div class="kpi-value">{{ number_format($totalEstimatedHours, 1) }} h</div>
                <div class="kpi-meta">{{ number_format($finishedEstimatedHours, 1) }} h en finalizadas</div>
            </div>
            <div class="kpi-icon kpi-sky">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
        </div>

        <div class="kpi-card">
            <div style="flex:1;">
                <div class="kpi-label">Reales vs Estimadas</div>
                <div class="kpi-value">{{ number_format($totalRealHours, 1) }} h</div>
                <div class="kpi-meta">
                    @if ($finishedTasks === 0)
                        Sin tareas finalizadas aún
                    @elseif ($hoursDiff > 0)
                        <span class="diff-over">+{{ number_format($hoursDiff, 2) }} h sobre lo planeado</span>
                    @elseif ($hoursDiff < 0)
                        <span class="diff-under">{{ number_format(abs($hoursDiff), 2) }} h ahorradas</span>
                    @else
                        <span class="diff-exact">Exacto a lo estimado</span>
                    @endif
                </div>
            </div>
            <div class="kpi-icon kpi-green">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
            </div>
        </div>
    </div>

    <div class="grid-project-detail">
        <!-- Columna Principal: TAREAS (Lista o Kanban) -->
        <div class="card">
            <div class="card-header">
                <div>
                    <div class="card-title">Tareas del Proyecto ({{ $tasks->count() }})</div>
                    <div class="card-subtitle">
                        Solo el responsable asignado puede cambiar el estado de su tarea (Agendado ↔ En proceso ↔ En revisión). Solo el encargado del proyecto puede Finalizar.
                    </div>
                </div>
                <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                    <div class="view-switcher" role="group" aria-label="Cambiar vista de tareas">
                        <button type="button" id="btnViewTable" class="view-btn active" onclick="setTaskView('table')">
                            ☰ Lista
                        </button>
                        <button type="button" id="btnViewKanban" class="view-btn" onclick="setTaskView('kanban')">
                            ▦ Tablero Kanban
                        </button>
                    </div>
                    @if ($project->status !== 'finalizado')
                        <a href="{{ route('tasks.create', $project) }}" class="btn btn-primary btn-sm">+ Nueva Tarea</a>
                    @endif
                </div>
            </div>

            <div class="card-body" style="padding:13px 20px; border-bottom:1px solid var(--border); background:var(--surface-2);">
                <form method="GET" action="{{ route('projects.show', $project) }}" class="filter-bar" style="margin-bottom:0;">
                    <select name="task_status" class="form-control form-control-sm" style="width:170px;" onchange="this.form.submit()">
                        <option value="">Todos los estados</option>
                        @foreach (\App\Models\Task::STATUSES as $k => $lbl)
                            <option value="{{ $k }}" {{ $taskStatusFilter === $k ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>

                    <select name="assignee" class="form-control form-control-sm" style="width:205px;" onchange="this.form.submit()">
                        <option value="">Todos los responsables</option>
                        <option value="mias" {{ $taskAssigneeFilter === 'mias' ? 'selected' : '' }}>Asignadas a mí</option>
                        <option value="sin_asignar" {{ $taskAssigneeFilter === 'sin_asignar' ? 'selected' : '' }}>Sin asignar</option>
                        @foreach ($members as $m)
                            <option value="{{ $m->id }}" {{ $taskAssigneeFilter === (string) $m->id ? 'selected' : '' }}>{{ $m->nombre_completo }}</option>
                        @endforeach
                    </select>

                    @if ($taskStatusFilter !== '' || $taskAssigneeFilter !== '')
                        <a href="{{ route('projects.show', $project) }}" class="btn btn-ghost btn-sm">Ver todas</a>
                    @endif
                </form>
            </div>

            @if ($tasks->isEmpty())
                <div class="empty-state">
                    <h4>No hay tareas para mostrar</h4>
                    <p>Agrega la primera tarea del proyecto o limpia los filtros activos.</p>
                    @if ($project->status !== 'finalizado')
                        <a href="{{ route('tasks.create', $project) }}" class="btn btn-primary btn-sm">Crear tarea</a>
                    @endif
                </div>
            @else
                <!-- VISTA 1: TABLA -->
                <div id="tasksTableView" class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Tarea</th>
                                <th>Responsable</th>
                                <th>Estado</th>
                                <th>Horas (Est. vs Real)</th>
                                <th style="text-align:right;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tasks as $task)
                                @php
                                    $canChangeStatus = $task->canChangeWorkflowStatus(auth()->user(), $project);
                                    $canFinalize = $task->canBeFinalizedBy(auth()->user(), $project);
                                @endphp
                                <tr class="status-row-accent-{{ $task->status }}">
                                    <td style="max-width:260px;">
                                        <strong style="display:block; font-size:14px;">{{ $task->nombre }}</strong>
                                        <span style="font-size:12.3px; color:var(--text-muted); display:block; margin-top:2px;">{{ \Illuminate\Support\Str::limit($task->descripcion, 90) }}</span>
                                    </td>

                                    <td>
                                        @if ($isManager && (! $task->isFinished() || $project->status !== 'finalizado'))
                                            <form method="POST" action="{{ route('tasks.assign', [$project, $task]) }}">
                                                @csrf
                                                @method('PATCH')
                                                <select name="encargado_id" class="form-control form-control-sm" style="min-width:150px;" onchange="this.form.submit()" aria-label="Asignar colaborador">
                                                    <option value="">Sin asignar</option>
                                                    @foreach ($members as $m)
                                                        <option value="{{ $m->id }}" {{ (int) $task->encargado_id === (int) $m->id ? 'selected' : '' }}>
                                                            {{ $m->nombre_completo }} {{ $m->id === $project->encargado_id ? '(Enc.)' : '' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </form>
                                        @else
                                            @if ($task->encargado)
                                                <div style="display:flex; align-items:center; gap:7px;">
                                                    <div class="avatar avatar-sm {{ $task->encargado->avatar_color_class }}">{{ $task->encargado->iniciales }}</div>
                                                    <span style="font-size:13px; font-weight:600;">{{ $task->encargado->nombre_completo }}</span>
                                                </div>
                                            @else
                                                <span class="badge badge-slate">Sin asignar</span>
                                            @endif

                                            @if (! $isManager && ! $task->isFinished() && $task->encargado_id === null)
                                                <form method="POST" action="{{ route('tasks.assign', [$project, $task]) }}" style="margin-top:6px;">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="encargado_id" value="{{ auth()->id() }}">
                                                    <button type="submit" class="btn btn-secondary btn-xs">+ Asignarme</button>
                                                </form>
                                            @endif
                                        @endif
                                    </td>

                                    <td>
                                        @if ($canChangeStatus)
                                            <form method="POST" action="{{ route('tasks.status', [$project, $task]) }}">
                                                @csrf
                                                @method('PATCH')
                                                <select
                                                    name="status"
                                                    class="form-control form-control-sm"
                                                    style="min-width:130px;"
                                                    onchange="handleTaskStatusSelect(this, '{{ route('tasks.status', [$project, $task]) }}', '{{ addslashes($task->nombre) }}', {{ $task->horas_estimadas }}, '{{ $task->status }}')"
                                                    aria-label="Estado de tarea"
                                                >
                                                    @foreach (\App\Models\Task::COLLABORATOR_STATUSES as $stKey => $stLabel)
                                                        <option value="{{ $stKey }}" {{ $task->status === $stKey ? 'selected' : '' }}>{{ $stLabel }}</option>
                                                    @endforeach
                                                    @if ($isManager)
                                                        <option value="finalizado" {{ $task->status === 'finalizado' ? 'selected' : '' }}>Finalizado</option>
                                                    @endif
                                                </select>
                                            </form>
                                        @else
                                            <span class="badge badge-dot badge-{{ $task->status }}">{{ $task->status_label }}</span>
                                            @if (! $task->isFinished() && $project->status !== 'finalizado')
                                                <span style="display:block; font-size:11px; color:var(--text-soft); margin-top:4px;">
                                                    {{ $task->encargado ? 'Solo ' . $task->encargado->nombre : 'Asigna un responsable' }}
                                                </span>
                                            @endif
                                        @endif
                                    </td>

                                    <td>
                                        <div class="hours-box">
                                            <span>Est.: <strong class="hours-mono">{{ number_format($task->horas_estimadas, 2) }} h</strong></span>
                                            @if ($task->horas_reales !== null)
                                                <span>Real: <strong class="hours-mono">{{ number_format($task->horas_reales, 2) }} h</strong></span>
                                                @php $diff = $task->diferencia_horas; @endphp
                                                @if ($diff > 0)
                                                    <span class="diff-over">+{{ number_format($diff, 2) }} h excedido</span>
                                                @elseif ($diff < 0)
                                                    <span class="diff-under">{{ number_format(abs($diff), 2) }} h ahorradas</span>
                                                @else
                                                    <span class="diff-exact">Exacto</span>
                                                @endif
                                            @else
                                                <span style="color:var(--text-soft);">Pendiente</span>
                                            @endif
                                        </div>
                                    </td>

                                    <td style="text-align:right; white-space:nowrap;">
                                        @if ($canFinalize)
                                            <button
                                                type="button"
                                                class="btn btn-success btn-xs"
                                                onclick="openFinalizeModal('{{ route('tasks.status', [$project, $task]) }}', '{{ addslashes($task->nombre) }}', {{ $task->horas_estimadas }})"
                                            >
                                                ✓ Finalizar
                                            </button>
                                        @endif

                                        @if ($isManager || ! $task->isFinished())
                                            <a href="{{ route('tasks.edit', [$project, $task]) }}" class="btn btn-secondary btn-xs">Editar</a>
                                        @endif

                                        @if ($isManager)
                                            <form method="POST" action="{{ route('tasks.destroy', [$project, $task]) }}" style="display:inline;" onsubmit="return confirm('¿Eliminar la tarea {{ addslashes($task->nombre) }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-xs">Eliminar</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- VISTA 2: TABLERO KANBAN (4 ESTADOS) -->
                <div id="tasksKanbanView" class="kanban-grid" style="display:none;">
                    @foreach (\App\Models\Task::STATUSES as $colKey => $colLabel)
                        @php
                            $colTasks = $tasks->where('status', $colKey);
                        @endphp
                        <div class="kanban-col">
                            <div class="kanban-col-head">
                                <span class="badge badge-dot badge-{{ $colKey }}">{{ $colLabel }}</span>
                                <span style="font-size:12px; font-weight:700; color:var(--text-muted);">{{ $colTasks->count() }}</span>
                            </div>

                            @forelse ($colTasks as $task)
                                @php
                                    $canChangeStatus = $task->canChangeWorkflowStatus(auth()->user(), $project);
                                    $canFinalize = $task->canBeFinalizedBy(auth()->user(), $project);
                                @endphp
                                <div class="kanban-card">
                                    <div>
                                        <strong style="display:block; font-size:13.8px; margin-bottom:3px;">{{ $task->nombre }}</strong>
                                        <p style="font-size:12.2px; color:var(--text-muted);">{{ \Illuminate\Support\Str::limit($task->descripcion, 85) }}</p>
                                    </div>

                                    <div style="display:flex; align-items:center; justify-content:space-between; gap:8px; font-size:12px;">
                                        @if ($task->encargado)
                                            <div style="display:flex; align-items:center; gap:6px;">
                                                <span class="avatar avatar-sm {{ $task->encargado->avatar_color_class }}">{{ $task->encargado->iniciales }}</span>
                                                <span style="font-weight:600;">{{ $task->encargado->nombre }}</span>
                                            </div>
                                        @else
                                            <span class="badge badge-slate">Sin asignar</span>
                                        @endif

                                        <span class="hours-mono" style="color:var(--text-secondary);">
                                            {{ number_format($task->horas_estimadas, 1) }}h
                                            @if ($task->horas_reales !== null)
                                                / <strong style="color:var(--primary);">{{ number_format($task->horas_reales, 1) }}h</strong>
                                            @endif
                                        </span>
                                    </div>

                                    <div style="display:flex; align-items:center; justify-content:space-between; gap:6px; padding-top:8px; border-top:1px solid var(--border); flex-wrap:wrap;">
                                        @if ($canChangeStatus)
                                            <form method="POST" action="{{ route('tasks.status', [$project, $task]) }}">
                                                @csrf
                                                @method('PATCH')
                                                <select
                                                    name="status"
                                                    class="form-control form-control-sm"
                                                    onchange="handleTaskStatusSelect(this, '{{ route('tasks.status', [$project, $task]) }}', '{{ addslashes($task->nombre) }}', {{ $task->horas_estimadas }}, '{{ $task->status }}')"
                                                >
                                                    @foreach (\App\Models\Task::COLLABORATOR_STATUSES as $stKey => $stLabel)
                                                        <option value="{{ $stKey }}" {{ $task->status === $stKey ? 'selected' : '' }}>{{ $stLabel }}</option>
                                                    @endforeach
                                                    @if ($isManager)
                                                        <option value="finalizado" {{ $task->status === 'finalizado' ? 'selected' : '' }}>Finalizado</option>
                                                    @endif
                                                </select>
                                            </form>
                                        @elseif (! $task->isFinished() && $project->status !== 'finalizado')
                                            <span style="font-size:11px; color:var(--text-soft);">
                                                {{ $task->encargado ? 'Estado: solo ' . $task->encargado->nombre : 'Sin responsable' }}
                                            </span>
                                        @endif

                                        <div style="display:flex; gap:5px; margin-left:auto;">
                                            @if (! $isManager && ! $task->isFinished() && $task->encargado_id === null)
                                                <form method="POST" action="{{ route('tasks.assign', [$project, $task]) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="encargado_id" value="{{ auth()->id() }}">
                                                    <button type="submit" class="btn btn-secondary btn-xs">+ Tomar</button>
                                                </form>
                                            @endif
                                            @if ($canFinalize)
                                                <button type="button" class="btn btn-success btn-xs" onclick="openFinalizeModal('{{ route('tasks.status', [$project, $task]) }}', '{{ addslashes($task->nombre) }}', {{ $task->horas_estimadas }})">✓</button>
                                            @endif
                                            @if ($isManager || ! $task->isFinished())
                                                <a href="{{ route('tasks.edit', [$project, $task]) }}" class="btn btn-secondary btn-xs">Editar</a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div style="text-align:center; padding:18px 8px; font-size:12px; color:var(--text-soft);">
                                    Sin tareas en {{ strtolower($colLabel) }}
                                </div>
                            @endforelse
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Columna Derecha: EQUIPO + CONTRASTE HORAS + HISTORIAL -->
        <div style="display:flex; flex-direction:column; gap:20px;">
            @if ($finishedTasks > 0)
                <div class="card">
                    <div class="card-body">
                        <div style="font-weight:800; font-size:14.5px; margin-bottom:4px;">Contraste de Horas (Finalizadas)</div>
                        <div style="font-size:12.2px; color:var(--text-muted);">Comparación visual entre tiempo planeado y real invertido</div>
                        <div class="hours-compare-bar">
                            <div class="hours-bar-row">
                                <span class="hours-bar-label">Estimadas</span>
                                <div class="progress-track" style="flex:1;">
                                    <div class="progress-fill" style="width:{{ $estBarPct }}%;"></div>
                                </div>
                                <strong class="hours-mono">{{ number_format($finishedEstimatedHours, 1) }}h</strong>
                            </div>
                            <div class="hours-bar-row">
                                <span class="hours-bar-label">Reales</span>
                                <div class="progress-track" style="flex:1;">
                                    <div class="progress-fill" style="width:{{ $realBarPct }}%; background:{{ $hoursDiff > 0 ? 'linear-gradient(90deg,#f59e0b,#ef4444)' : 'linear-gradient(90deg,#10b981,#059669)' }};"></div>
                                </div>
                                <strong class="hours-mono">{{ number_format($totalRealHours, 1) }}h</strong>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <div>
                        <div class="card-title">Equipo del Proyecto</div>
                        <div class="card-subtitle">{{ $members->count() }} miembro(s) con acceso</div>
                    </div>
                </div>
                <div class="card-body">
                    <div style="margin-bottom:16px;">
                        <div style="font-size:11px; font-weight:700; text-transform:uppercase; color:var(--text-muted); margin-bottom:8px;">Encargado</div>
                        <div style="display:flex; align-items:center; gap:10px; padding:10px 12px; border-radius:11px; background:var(--purple-soft); border:1px solid var(--primary-border);">
                            <div class="avatar avatar-sm {{ $project->encargado->avatar_color_class }}">{{ $project->encargado->iniciales }}</div>
                            <div style="min-width:0; flex:1;">
                                <strong style="display:block; font-size:13.3px;">{{ $project->encargado->nombre_completo }}</strong>
                                <span style="font-size:11.8px; color:var(--text-muted);">{{ '@' . $project->encargado->username }}</span>
                            </div>
                            <span class="badge badge-purple" style="font-size:11px;">Líder</span>
                        </div>
                    </div>

                    <div style="margin-bottom:16px;">
                        <div style="font-size:11px; font-weight:700; text-transform:uppercase; color:var(--text-muted); margin-bottom:8px;">
                            Colaboradores ({{ $project->collaborators->count() }})
                        </div>

                        @if ($project->collaborators->isEmpty())
                            <p style="font-size:13px; color:var(--text-muted); padding:10px; background:var(--surface-2); border-radius:9px;">
                                Aún no hay colaboradores agregados.
                            </p>
                        @else
                            <div style="display:flex; flex-direction:column; gap:8px;">
                                @foreach ($project->collaborators as $colab)
                                    <div style="display:flex; align-items:center; gap:10px; padding:9px 11px; border-radius:10px; background:var(--surface-2); border:1px solid var(--border);">
                                        <div class="avatar avatar-sm {{ $colab->avatar_color_class }}">{{ $colab->iniciales }}</div>
                                        <div style="min-width:0; flex:1;">
                                            <strong style="display:block; font-size:13px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                                {{ $colab->nombre_completo }}
                                            </strong>
                                            <span style="font-size:11.5px; color:var(--text-muted);">{{ '@' . $colab->username }}</span>
                                        </div>
                                        @if ($isManager)
                                            <form method="POST" action="{{ route('projects.collaborators.remove', [$project, $colab]) }}" onsubmit="return confirm('¿Quitar a {{ addslashes($colab->nombre_completo) }} del proyecto?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-xs">Quitar</button>
                                            </form>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    @if ($isManager)
                        <div style="padding-top:14px; border-top:1px solid var(--border);">
                            <div style="font-size:12.5px; font-weight:700; margin-bottom:8px;">Agregar colaborador</div>
                            @if ($addableUsers->isEmpty())
                                <p style="font-size:12.5px; color:var(--text-muted);">Todos los usuarios registrados ya participan en este proyecto.</p>
                            @else
                                <form method="POST" action="{{ route('projects.collaborators.add', $project) }}" style="display:flex; flex-direction:column; gap:8px;">
                                    @csrf
                                    <select name="user_id" class="form-control form-control-sm" required>
                                        <option value="">Selecciona un usuario...</option>
                                        @foreach ($addableUsers as $au)
                                            <option value="{{ $au->id }}">{{ $au->nombre_completo }} ({{ '@' . $au->username }})</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-primary btn-sm" style="width:100%;">+ Agregar al equipo</button>
                                </form>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div style="font-weight:800; font-size:14.5px; margin-bottom:4px;">Historial de Actividad</div>
                    <p style="font-size:12.5px; color:var(--text-muted); margin-bottom:12px;">
                        Consulta exactamente qué miembro realizó cada acción y cuándo ocurrió.
                    </p>
                    <a href="{{ route('projects.history', $project) }}" class="btn btn-secondary btn-sm" style="width:100%;">
                        Ver historial completo ({{ $recentHistoryCount }})
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function setTaskView(mode) {
        const tableEl = document.getElementById('tasksTableView');
        const kanbanEl = document.getElementById('tasksKanbanView');
        const btnTable = document.getElementById('btnViewTable');
        const btnKanban = document.getElementById('btnViewKanban');
        if (!tableEl || !kanbanEl) return;

        if (mode === 'kanban') {
            tableEl.style.display = 'none';
            kanbanEl.style.display = 'grid';
            btnKanban.classList.add('active');
            btnTable.classList.remove('active');
        } else {
            tableEl.style.display = 'block';
            kanbanEl.style.display = 'none';
            btnTable.classList.add('active');
            btnKanban.classList.remove('active');
        }
        localStorage.setItem('tpm_task_view', mode);
    }

    const savedTaskView = localStorage.getItem('tpm_task_view');
    if (savedTaskView === 'kanban') {
        setTaskView('kanban');
    }
</script>
@endpush
