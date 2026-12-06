@extends('layouts.app')

@section('title', 'Mis Tareas Pendientes')
@section('page_title', 'Mis Tareas Pendientes')

@section('topbar_actions')
    <a href="{{ route('projects.index') }}" class="btn btn-secondary btn-sm">Ver mis proyectos</a>
@endsection

@section('content')
    <section class="hero-banner" style="padding:24px 28px;">
        <div class="hero-content">
            <span class="hero-eyebrow">⚡ Vista Consolidada Personal</span>
            <h2 class="hero-title">Mis Tareas Pendientes</h2>
            <p class="hero-subtitle">
                Todas las tareas asignadas a <strong>{{ $user->nombre_completo }}</strong> en todos tus proyectos, ordenadas automáticamente por estatus sin entrar proyecto por proyecto.
            </p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('projects.index') }}" class="btn btn-hero-glass">Explorar proyectos →</a>
        </div>
    </section>

    <!-- KPIs por Estatus -->
    <div class="grid-4">
        <div class="kpi-card">
            <div>
                <div class="kpi-label">Total Pendientes</div>
                <div class="kpi-value">{{ $counts['pendientes'] }}</div>
                <div class="kpi-meta">{{ number_format($pendingEstimatedHours, 1) }} h estimadas pendientes</div>
            </div>
            <div class="kpi-icon kpi-amber">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
        </div>

        <div class="kpi-card">
            <div>
                <div class="kpi-label">Agendadas</div>
                <div class="kpi-value">{{ $counts['agendado'] }}</div>
                <div class="kpi-meta">Listas para iniciar</div>
            </div>
            <div class="kpi-icon kpi-sky">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            </div>
        </div>

        <div class="kpi-card">
            <div>
                <div class="kpi-label">En Proceso / Revisión</div>
                <div class="kpi-value">{{ $counts['en_proceso'] + $counts['en_revision'] }}</div>
                <div class="kpi-meta">{{ $counts['en_proceso'] }} en proceso · {{ $counts['en_revision'] }} en revisión</div>
            </div>
            <div class="kpi-icon kpi-indigo">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
            </div>
        </div>

        <div class="kpi-card">
            <div>
                <div class="kpi-label">Finalizadas</div>
                <div class="kpi-value">{{ $counts['finalizado'] }}</div>
                <div class="kpi-meta">De {{ $counts['todas'] }} tareas asignadas</div>
            </div>
            <div class="kpi-icon kpi-green">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            </div>
        </div>
    </div>

    <!-- Pestañas de filtro por estatus + filtro por proyecto -->
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:18px;">
        <div class="filter-tabs" style="margin-bottom:0;">
            @php
                $tabs = [
                    'pendientes' => ['label' => 'Todas pendientes', 'count' => $counts['pendientes']],
                    'agendado' => ['label' => 'Agendado', 'count' => $counts['agendado']],
                    'en_proceso' => ['label' => 'En proceso', 'count' => $counts['en_proceso']],
                    'en_revision' => ['label' => 'En revisión', 'count' => $counts['en_revision']],
                    'finalizado' => ['label' => 'Finalizadas', 'count' => $counts['finalizado']],
                    'todas' => ['label' => 'Todas', 'count' => $counts['todas']],
                ];
            @endphp

            @foreach ($tabs as $tabKey => $tabInfo)
                <a
                    href="{{ route('tasks.mine', array_filter(['estado' => $tabKey, 'proyecto_id' => $projectFilter])) }}"
                    class="tab-pill {{ $statusFilter === $tabKey ? 'active' : '' }}"
                >
                    <span>{{ $tabInfo['label'] }}</span>
                    <span class="tab-count">{{ $tabInfo['count'] }}</span>
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('tasks.mine') }}" style="display:flex; gap:8px; align-items:center;">
            <input type="hidden" name="estado" value="{{ $statusFilter }}">
            <select name="proyecto_id" class="form-control form-control-sm" style="width:230px;" onchange="this.form.submit()">
                <option value="">Todos los proyectos</option>
                @foreach ($accessibleProjects as $proj)
                    <option value="{{ $proj->id }}" {{ $projectFilter === (string) $proj->id ? 'selected' : '' }}>
                        {{ $proj->nombre }}
                    </option>
                @endforeach
            </select>
            @if ($projectFilter !== '')
                <a href="{{ route('tasks.mine', ['estado' => $statusFilter]) }}" class="btn btn-ghost btn-sm">Limpiar</a>
            @endif
        </form>
    </div>

    <!-- Lista de Tareas Ordenadas por Estatus -->
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Mis Tareas ({{ $tasks->count() }})</div>
                <div class="card-subtitle">Ordenadas por estatus: Agendado → En proceso → En revisión → Finalizado</div>
            </div>
        </div>

        @if ($tasks->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                </div>
                <h4>No tienes tareas en esta vista</h4>
                <p>No hay tareas asignadas a ti con el filtro seleccionado. Puedes entrar a un proyecto para asignarte tareas disponibles.</p>
                <a href="{{ route('projects.index') }}" class="btn btn-primary btn-sm">Ir a mis proyectos</a>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Estatus</th>
                            <th>Tarea</th>
                            <th>Proyecto</th>
                            <th>Horas (Est. / Real)</th>
                            <th>Cambiar Estatus Rápido</th>
                            <th style="text-align:right;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tasks as $task)
                            @php
                                $proj = $task->project;
                                $isProjectManager = $proj->isManager($user);
                                $canChange = $task->canChangeWorkflowStatus($user, $proj);
                                $canFinalize = $task->canBeFinalizedBy($user, $proj);
                            @endphp
                            <tr class="status-row-accent-{{ $task->status }}">
                                <td>
                                    <span class="badge badge-dot badge-{{ $task->status }}">{{ $task->status_label }}</span>
                                </td>
                                <td style="max-width:280px;">
                                    <strong style="display:block;">{{ $task->nombre }}</strong>
                                    <span style="font-size:12.4px; color:var(--text-muted);">{{ \Illuminate\Support\Str::limit($task->descripcion, 90) }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('projects.show', $proj) }}" style="font-weight:700; color:var(--primary); display:block;">
                                        {{ $proj->nombre }}
                                    </a>
                                    <span class="badge {{ $isProjectManager ? 'badge-purple' : 'badge-slate' }}" style="font-size:11px; margin-top:4px;">
                                        {{ $isProjectManager ? 'Encargado' : 'Colaborador' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="hours-box">
                                        <span>Est.: <strong class="hours-mono">{{ number_format($task->horas_estimadas, 2) }} h</strong></span>
                                        @if ($task->horas_reales !== null)
                                            <span>Real: <strong class="hours-mono">{{ number_format($task->horas_reales, 2) }} h</strong></span>
                                            @php $diff = $task->diferencia_horas; @endphp
                                            @if ($diff > 0)
                                                <span class="diff-over">+{{ number_format($diff, 2) }} h</span>
                                            @elseif ($diff < 0)
                                                <span class="diff-under">{{ number_format(abs($diff), 2) }} h menos</span>
                                            @else
                                                <span class="diff-exact">Exacto</span>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if ($canChange)
                                        <form method="POST" action="{{ route('tasks.status', [$proj, $task]) }}">
                                            @csrf
                                            @method('PATCH')
                                            <select
                                                name="status"
                                                class="form-control form-control-sm"
                                                style="min-width:132px;"
                                                onchange="handleTaskStatusSelect(this, '{{ route('tasks.status', [$proj, $task]) }}', '{{ addslashes($task->nombre) }}', {{ $task->horas_estimadas }}, '{{ $task->status }}')"
                                            >
                                                @foreach (\App\Models\Task::COLLABORATOR_STATUSES as $stKey => $stLabel)
                                                    <option value="{{ $stKey }}" {{ $task->status === $stKey ? 'selected' : '' }}>{{ $stLabel }}</option>
                                                @endforeach
                                                @if ($isProjectManager)
                                                    <option value="finalizado" {{ $task->status === 'finalizado' ? 'selected' : '' }}>Finalizado</option>
                                                @endif
                                            </select>
                                        </form>
                                    @else
                                        <span style="font-size:12px; color:var(--text-soft);">Bloqueado</span>
                                    @endif
                                </td>
                                <td style="text-align:right; white-space:nowrap;">
                                    @if ($isProjectManager && ! $task->isFinished() && $proj->status !== 'finalizado')
                                        <button
                                            type="button"
                                            class="btn btn-success btn-xs"
                                            onclick="openFinalizeModal('{{ route('tasks.status', [$proj, $task]) }}', '{{ addslashes($task->nombre) }}', {{ $task->horas_estimadas }})"
                                        >
                                            ✓ Finalizar
                                        </button>
                                    @endif
                                    <a href="{{ route('projects.show', $proj) }}" class="btn btn-secondary btn-xs">Ir al proyecto</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
