@extends('layouts.app')

@section('title', 'Nueva Tarea — ' . $project->nombre)
@section('page_title', 'Crear Nueva Tarea')

@section('content')
    <div class="card" style="max-width:760px; margin:0 auto;">
        <div class="card-header">
            <div>
                <div class="card-title">Nueva Tarea en "{{ $project->nombre }}"</div>
                <div class="card-subtitle">Define la descripción, horas estimadas, estado inicial y responsable</div>
            </div>
            <a href="{{ route('projects.show', $project) }}" class="btn btn-secondary btn-sm">← Volver al proyecto</a>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('tasks.store', $project) }}">
                @csrf

                <div class="form-group">
                    <label for="nombre" class="form-label">Nombre de la tarea <span class="required-mark">*</span></label>
                    <input
                        type="text"
                        id="nombre"
                        name="nombre"
                        class="form-control @error('nombre') is-invalid @enderror"
                        value="{{ old('nombre') }}"
                        placeholder="Ej. Diseñar esquema de base de datos"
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
                        placeholder="Especifica los criterios de aceptación y detalles técnicos de la tarea..."
                        required
                        minlength="5"
                        maxlength="2000"
                    >{{ old('descripcion') }}</textarea>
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
                            value="{{ old('horas_estimadas') }}"
                            step="0.01"
                            min="0.01"
                            max="9999.99"
                            placeholder="Ej. 3.5"
                            required
                        >
                        <div class="form-hint">Debe ser un valor numérico mayor a 0.</div>
                        @error('horas_estimadas')<span class="error-text">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="status" class="form-label">Estado inicial <span class="required-mark">*</span></label>
                        <select id="status" name="status" class="form-control @error('status') is-invalid @enderror" required>
                            @foreach (\App\Models\Task::COLLABORATOR_STATUSES as $stKey => $stLabel)
                                <option value="{{ $stKey }}" {{ old('status', 'agendado') === $stKey ? 'selected' : '' }}>{{ $stLabel }}</option>
                            @endforeach
                        </select>
                        <div class="form-hint">Para finalizar se requiere autorización del encargado y registrar horas reales.</div>
                        @error('status')<span class="error-text">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group form-group-full">
                        <label for="encargado_id" class="form-label">Encargado / Responsable de la tarea</label>
                        <select id="encargado_id" name="encargado_id" class="form-control @error('encargado_id') is-invalid @enderror">
                            <option value="">Sin asignar (cualquier colaborador podrá tomarla)</option>
                            @if ($isManager)
                                @foreach ($members as $m)
                                    <option value="{{ $m->id }}" {{ (string) old('encargado_id') === (string) $m->id ? 'selected' : '' }}>
                                        {{ $m->nombre_completo }} ({{ '@' . $m->username }}) {{ $m->id === $project->encargado_id ? '— Encargado del proyecto' : '' }}
                                    </option>
                                @endforeach
                            @else
                                <option value="{{ auth()->id() }}" {{ (string) old('encargado_id') === (string) auth()->id() ? 'selected' : '' }}>
                                    Asignármela a mí ({{ auth()->user()->nombre_completo }})
                                </option>
                            @endif
                        </select>
                        @error('encargado_id')<span class="error-text">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('projects.show', $project) }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Guardar Tarea</button>
                </div>
            </form>
        </div>
    </div>
@endsection
