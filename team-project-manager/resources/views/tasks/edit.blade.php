@extends('layouts.app')

@section('title', 'Editar Tarea — ' . $task->nombre)
@section('page_title', 'Editar Tarea')

@section('content')
    <div class="card" style="max-width:760px; margin:0 auto;">
        <div class="card-header">
            <div>
                <div class="card-title">Editar Tarea en "{{ $project->nombre }}"</div>
                <div class="card-subtitle">Puedes avanzar o volver a un estado anterior. Solo el encargado puede finalizarla.</div>
            </div>
            <a href="{{ route('projects.show', $project) }}" class="btn btn-secondary btn-sm">← Volver al proyecto</a>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('tasks.update', [$project, $task]) }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="nombre" class="form-label">Nombre de la tarea <span class="required-mark">*</span></label>
                    <input
                        type="text"
                        id="nombre"
                        name="nombre"
                        class="form-control @error('nombre') is-invalid @enderror"
                        value="{{ old('nombre', $task->nombre) }}"
                        required
                        minlength="3"
                        maxlength="150"
                    >
                    @error('nombre')<span class="error-text">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="descripcion" class="form-label">Descripción <span class="required-mark">*</span></label>
                    <textarea
                        id="descripcion"
                        name="descripcion"
                        class="form-control @error('descripcion') is-invalid @enderror"
                        required
                        minlength="5"
                        maxlength="2000"
                    >{{ old('descripcion', $task->descripcion) }}</textarea>
                    @error('descripcion')<span class="error-text">{{ $message }}</span>@enderror
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="horas_estimadas" class="form-label">Horas estimadas <span class="required-mark">*</span></label>
                        <input
                            type="number"
                            id="horas_estimadas"
                            name="horas_estimadas"
                            class="form-control @error('horas_estimadas') is-invalid @enderror"
                            value="{{ old('horas_estimadas', $task->horas_estimadas) }}"
                            step="0.01"
                            min="0.01"
                            max="9999.99"
                            required
                        >
                        @error('horas_estimadas')<span class="error-text">{{ $message }}</span>@enderror
                    </div>

                    @php
                        $isAssignee = $task->isAssignee(auth()->user());
                    @endphp
                    <div class="form-group">
                        <label for="taskEditStatus" class="form-label">Estado <span class="required-mark">*</span></label>
                        @if ($isAssignee)
                            <select id="taskEditStatus" name="status" class="form-control @error('status') is-invalid @enderror" required onchange="toggleRealHoursField()">
                                @foreach (\App\Models\Task::COLLABORATOR_STATUSES as $stKey => $stLabel)
                                    <option value="{{ $stKey }}" {{ old('status', $task->status) === $stKey ? 'selected' : '' }}>{{ $stLabel }}</option>
                                @endforeach
                                @if ($isManager)
                                    <option value="finalizado" {{ old('status', $task->status) === 'finalizado' ? 'selected' : '' }}>Finalizado</option>
                                @endif
                            </select>
                            @if (! $isManager)
                                <div class="form-hint">Solo el encargado del proyecto puede marcarla como Finalizado.</div>
                            @endif
                        @elseif ($isManager)
                            <select id="taskEditStatus" name="status" class="form-control @error('status') is-invalid @enderror" required onchange="toggleRealHoursField()">
                                <option value="{{ $task->status }}" {{ old('status', $task->status) === $task->status ? 'selected' : '' }}>
                                    {{ $task->status_label }} (estado actual)
                                </option>
                                @if (! $task->isFinished())
                                    <option value="finalizado" {{ old('status', $task->status) === 'finalizado' ? 'selected' : '' }}>Finalizado</option>
                                @endif
                            </select>
                            <div class="form-hint">
                                Solo el responsable asignado ({{ $task->encargado ? $task->encargado->nombre_completo : 'sin asignar' }}) puede mover esta tarea entre Agendado, En proceso y En revisión. Como encargado puedes finalizarla.
                            </div>
                        @else
                            <input type="hidden" id="taskEditStatus" name="status" value="{{ $task->status }}">
                            <input type="text" class="form-control" value="{{ $task->status_label }}" disabled>
                            <div class="form-hint">
                                Solo el responsable asignado ({{ $task->encargado ? $task->encargado->nombre_completo : 'sin asignar' }}) puede cambiar el estado de esta tarea.
                            </div>
                        @endif
                        @error('status')<span class="error-text">{{ $message }}</span>@enderror
                    </div>

                    @if ($isManager)
                        <div class="form-group form-group-full" id="realHoursWrapper" style="{{ old('status', $task->status) === 'finalizado' ? '' : 'display:none;' }}">
                            <label for="horas_reales" class="form-label">Horas reales invertidas <span class="required-mark">*</span></label>
                            <input
                                type="number"
                                id="horas_reales"
                                name="horas_reales"
                                class="form-control @error('horas_reales') is-invalid @enderror"
                                value="{{ old('horas_reales', $task->horas_reales) }}"
                                step="0.01"
                                min="0.01"
                                max="9999.99"
                                placeholder="Ingresa el tiempo real invertido para finalizar"
                            >
                            <div class="form-hint">Requerido cuando el estado es Finalizado para contrastar horas planeadas vs. invertidas.</div>
                            @error('horas_reales')<span class="error-text">{{ $message }}</span>@enderror
                        </div>
                    @endif

                    <div class="form-group form-group-full">
                        <label for="encargado_id" class="form-label">Responsable de la tarea</label>
                        <select id="encargado_id" name="encargado_id" class="form-control @error('encargado_id') is-invalid @enderror">
                            <option value="">Sin asignar</option>
                            @if ($isManager)
                                @foreach ($members as $m)
                                    <option value="{{ $m->id }}" {{ (string) old('encargado_id', $task->encargado_id) === (string) $m->id ? 'selected' : '' }}>
                                        {{ $m->nombre_completo }} ({{ '@' . $m->username }}) {{ $m->id === $project->encargado_id ? '— Encargado' : '' }}
                                    </option>
                                @endforeach
                            @else
                                @if ($task->encargado && $task->encargado_id !== auth()->id())
                                    <option value="{{ $task->encargado_id }}" {{ (string) old('encargado_id', $task->encargado_id) === (string) $task->encargado_id ? 'selected' : '' }}>
                                        {{ $task->encargado->nombre_completo }} (actual)
                                    </option>
                                @endif
                                <option value="{{ auth()->id() }}" {{ (string) old('encargado_id', $task->encargado_id) === (string) auth()->id() ? 'selected' : '' }}>
                                    Asignármela a mí ({{ auth()->user()->nombre_completo }})
                                </option>
                            @endif
                        </select>
                        @error('encargado_id')<span class="error-text">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('projects.show', $project) }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function toggleRealHoursField() {
        const statusSel = document.getElementById('taskEditStatus');
        const wrapper = document.getElementById('realHoursWrapper');
        const input = document.getElementById('horas_reales');
        if (!wrapper || !input) return;

        if (statusSel.value === 'finalizado') {
            wrapper.style.display = '';
            input.required = true;
        } else {
            wrapper.style.display = 'none';
            input.required = false;
        }
    }
    toggleRealHoursField();
</script>
@endpush
