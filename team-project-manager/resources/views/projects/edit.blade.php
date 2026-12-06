@extends('layouts.app')

@section('title', 'Editar Proyecto')
@section('page_title', 'Editar Proyecto: ' . $project->nombre)

@section('content')
    <div class="card" style="max-width:740px; margin:0 auto;">
        <div class="card-header">
            <div>
                <div class="card-title">Modificar Proyecto</div>
                <div class="card-subtitle">Solo el encargado puede actualizar la información o el estado del proyecto</div>
            </div>
            <a href="{{ route('projects.show', $project) }}" class="btn btn-secondary btn-sm">← Volver al proyecto</a>
        </div>
        <div class="card-body">
            @if ($unfinishedTasks > 0)
                <div class="alert alert-warning">
                    <strong>!</strong>
                    <div>
                        Este proyecto tiene <strong>{{ $unfinishedTasks }} tarea(s) pendiente(s)</strong> sin finalizar.
                        No podrá marcarse como <strong>Finalizado</strong> hasta que todas las tareas estén terminadas.
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('projects.update', $project) }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="nombre" class="form-label">Nombre del proyecto <span class="required-mark">*</span></label>
                    <input
                        type="text"
                        id="nombre"
                        name="nombre"
                        class="form-control @error('nombre') is-invalid @enderror"
                        value="{{ old('nombre', $project->nombre) }}"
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
                    >{{ old('descripcion', $project->descripcion) }}</textarea>
                    @error('descripcion')<span class="error-text">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="status" class="form-label">Estado del proyecto <span class="required-mark">*</span></label>
                    <select id="status" name="status" class="form-control @error('status') is-invalid @enderror" required>
                        @foreach (\App\Models\Project::STATUSES as $key => $label)
                            <option
                                value="{{ $key }}"
                                {{ old('status', $project->status) === $key ? 'selected' : '' }}
                                {{ $key === 'finalizado' && $unfinishedTasks > 0 ? 'disabled' : '' }}
                            >
                                {{ $label }} {{ $key === 'finalizado' && $unfinishedTasks > 0 ? "(bloqueado: {$unfinishedTasks} tarea(s) pendientes)" : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')<span class="error-text">{{ $message }}</span>@enderror
                </div>

                <div class="form-actions">
                    <a href="{{ route('projects.show', $project) }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
@endsection
