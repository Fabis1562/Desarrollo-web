@extends('layouts.app')

@section('title', 'Nuevo Proyecto')
@section('page_title', 'Crear Nuevo Proyecto')

@section('content')
    <div class="card" style="max-width:780px; margin:0 auto;">
        <div class="card-header">
            <div>
                <div class="card-title">Nuevo Proyecto en Equipo</div>
                <div class="card-subtitle">Al crearlo te asignarás automáticamente como <strong>Encargado del Proyecto</strong></div>
            </div>
            <a href="{{ route('projects.index') }}" class="btn btn-secondary btn-sm">← Volver</a>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('projects.store') }}">
                @csrf

                <div class="form-group">
                    <label for="nombre" class="form-label">Nombre del proyecto <span class="required-mark">*</span></label>
                    <input
                        type="text"
                        id="nombre"
                        name="nombre"
                        class="form-control @error('nombre') is-invalid @enderror"
                        value="{{ old('nombre') }}"
                        placeholder="Ej. Rediseño del Portal Corporativo"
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
                        placeholder="Describe el alcance, objetivos y entregables del proyecto..."
                        required
                        minlength="5"
                        maxlength="2000"
                    >{{ old('descripcion') }}</textarea>
                    @error('descripcion')<span class="error-text">{{ $message }}</span>@enderror
                </div>

                <div class="form-grid" style="margin-bottom:16px;">
                    <div class="form-group">
                        <label for="status" class="form-label">Estado inicial <span class="required-mark">*</span></label>
                        <select id="status" name="status" class="form-control @error('status') is-invalid @enderror" required>
                            <option value="agendado" {{ old('status', 'agendado') === 'agendado' ? 'selected' : '' }}>Agendado</option>
                            <option value="en_proceso" {{ old('status') === 'en_proceso' ? 'selected' : '' }}>En proceso</option>
                        </select>
                        <div class="form-hint">Un proyecto solo podrá finalizarse cuando todas sus tareas estén terminadas.</div>
                        @error('status')<span class="error-text">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Encargado asignado</label>
                        <input type="text" class="form-control" value="{{ auth()->user()->nombre_completo }} ({{ '@' . auth()->user()->username }})" disabled>
                        <div class="form-hint">Solo el encargado puede gestionar colaboradores y finalizar tareas/proyecto.</div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Colaboradores iniciales (opcional)</label>
                    @if ($availableUsers->isEmpty())
                        <div class="form-hint">No hay otros usuarios registrados aún. Podrás agregarlos después desde el proyecto.</div>
                    @else
                        <div class="member-select-list">
                            @foreach ($availableUsers as $u)
                                <label class="member-check-item">
                                    <input
                                        type="checkbox"
                                        name="colaboradores[]"
                                        value="{{ $u->id }}"
                                        {{ in_array($u->id, old('colaboradores', [])) ? 'checked' : '' }}
                                    >
                                    <div style="min-width:0;">
                                        <strong style="display:block; font-size:13px;">{{ $u->nombre_completo }}</strong>
                                        <span style="font-size:11.5px; color:var(--text-muted);">{{ '@' . $u->username }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    @endif
                    @error('colaboradores')<span class="error-text">{{ $message }}</span>@enderror
                    @error('colaboradores.*')<span class="error-text">{{ $message }}</span>@enderror
                </div>

                <div class="form-actions">
                    <a href="{{ route('projects.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Crear Proyecto</button>
                </div>
            </form>
        </div>
    </div>
@endsection
