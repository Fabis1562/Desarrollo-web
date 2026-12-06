<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TaskController extends Controller
{
    private function authorizeProjectAccess(Project $proyecto): void
    {
        if (! $proyecto->hasMember(Auth::user())) {
            abort(403, 'Acceso denegado: no perteneces a este proyecto.');
        }
    }

    private function ensureTaskBelongsToProject(Project $proyecto, Task $tarea): void
    {
        if ((int) $tarea->project_id !== (int) $proyecto->id) {
            abort(404, 'La tarea no pertenece al proyecto indicado.');
        }
    }

    public function create(Project $proyecto): View|RedirectResponse
    {
        $this->authorizeProjectAccess($proyecto);

        if ($proyecto->status === Project::STATUS_FINALIZADO) {
            return redirect()
                ->route('projects.show', $proyecto)
                ->with('error', 'No se pueden crear nuevas tareas en un proyecto finalizado. Reabre el proyecto primero.');
        }

        return view('tasks.create', [
            'project' => $proyecto,
            'isManager' => $proyecto->isManager(Auth::user()),
            'members' => $proyecto->allMembers(),
        ]);
    }

    public function store(Request $request, Project $proyecto): RedirectResponse
    {
        $this->authorizeProjectAccess($proyecto);

        if ($proyecto->status === Project::STATUS_FINALIZADO) {
            return redirect()
                ->route('projects.show', $proyecto)
                ->with('error', 'No se pueden agregar tareas a un proyecto que ya está finalizado.');
        }

        $user = Auth::user();
        $isManager = $proyecto->isManager($user);
        $allowedMemberIds = $isManager
            ? $proyecto->allMembers()->pluck('id')->all()
            : [$user->id];

        $validated = $request->validate([
            'nombre' => ['required', 'string', 'min:3', 'max:150'],
            'descripcion' => ['required', 'string', 'min:5', 'max:2000'],
            'status' => ['required', Rule::in(array_keys(Task::COLLABORATOR_STATUSES))],
            'horas_estimadas' => ['required', 'numeric', 'gt:0', 'max:9999.99'],
            'encargado_id' => ['nullable', 'integer', Rule::in($allowedMemberIds)],
        ], [
            'horas_estimadas.gt' => 'Las horas estimadas deben ser mayores a 0.',
            'encargado_id.in' => $isManager
                ? 'Solo puedes asignar la tarea a miembros del proyecto.'
                : 'Como colaborador solo puedes dejarte la tarea sin asignar o asignártela a ti mismo.',
            'status.in' => 'Las tareas nuevas deben iniciar en Agendado, En proceso o En revisión.',
        ]);

        $task = $proyecto->tasks()->create([
            'nombre' => $validated['nombre'],
            'descripcion' => $validated['descripcion'],
            'status' => $validated['status'],
            'horas_estimadas' => $validated['horas_estimadas'],
            'encargado_id' => $validated['encargado_id'] ?? null,
        ]);

        $assigneeText = 'sin asignar';
        if ($task->encargado_id) {
            $assignee = User::find($task->encargado_id);
            $assigneeText = $assignee ? "asignada a {$assignee->nombre_completo}" : 'asignada';
        }

        $proyecto->recordHistory(
            $user,
            'tarea_creada',
            "Creó la tarea \"{$task->nombre}\" ({$assigneeText}, estado \"{$task->status_label}\", {$task->horas_estimadas} h estimadas)."
        );

        return redirect()
            ->route('projects.show', $proyecto)
            ->with('success', "Tarea \"{$task->nombre}\" creada exitosamente.");
    }

    public function edit(Project $proyecto, Task $tarea): View|RedirectResponse
    {
        $this->authorizeProjectAccess($proyecto);
        $this->ensureTaskBelongsToProject($proyecto, $tarea);

        $isManager = $proyecto->isManager(Auth::user());
        if ($tarea->isFinished() && ! $isManager) {
            return redirect()
                ->route('projects.show', $proyecto)
                ->with('error', 'Solo el encargado del proyecto puede editar una tarea que ya fue finalizada.');
        }

        return view('tasks.edit', [
            'project' => $proyecto,
            'task' => $tarea->load('encargado'),
            'isManager' => $isManager,
            'members' => $proyecto->allMembers(),
        ]);
    }

    public function update(Request $request, Project $proyecto, Task $tarea): RedirectResponse
    {
        $this->authorizeProjectAccess($proyecto);
        $this->ensureTaskBelongsToProject($proyecto, $tarea);

        $user = Auth::user();
        $isManager = $proyecto->isManager($user);
        $isAssignee = $tarea->isAssignee($user);

        if ($tarea->isFinished() && ! $isManager) {
            return back()->with('error', 'Solo el encargado del proyecto puede modificar una tarea finalizada.');
        }

        if ($isAssignee) {
            $allowedStatuses = $isManager
                ? array_keys(Task::STATUSES)
                : array_keys(Task::COLLABORATOR_STATUSES);
        } elseif ($isManager) {
            $allowedStatuses = array_values(array_unique([$tarea->status, Task::STATUS_FINALIZADO]));
        } else {
            $allowedStatuses = [$tarea->status];
        }

        $allowedMemberIds = $isManager
            ? $proyecto->allMembers()->pluck('id')->all()
            : array_values(array_filter([$user->id, $tarea->encargado_id]));

        $rules = [
            'nombre' => ['required', 'string', 'min:3', 'max:150'],
            'descripcion' => ['required', 'string', 'min:5', 'max:2000'],
            'status' => ['required', Rule::in($allowedStatuses)],
            'horas_estimadas' => ['required', 'numeric', 'gt:0', 'max:9999.99'],
            'encargado_id' => ['nullable', 'integer', Rule::in($allowedMemberIds)],
        ];

        if ($request->input('status') === Task::STATUS_FINALIZADO) {
            $rules['horas_reales'] = ['required', 'numeric', 'gt:0', 'max:9999.99'];
        } else {
            $rules['horas_reales'] = ['nullable', 'numeric', 'gt:0', 'max:9999.99'];
        }

        $validated = $request->validate($rules, [
            'status.in' => ! $isAssignee
                ? 'Solo el responsable asignado a esta tarea puede cambiar su estado (el encargado del proyecto solo puede finalizarla).'
                : 'Solamente el encargado del proyecto puede marcar una tarea como Finalizado.',
            'horas_estimadas.gt' => 'Las horas estimadas deben ser mayores a 0.',
            'horas_reales.required' => 'Al finalizar una tarea es obligatorio ingresar las horas reales invertidas.',
            'horas_reales.gt' => 'Las horas reales invertidas deben ser mayores a 0.',
            'encargado_id.in' => $isManager
                ? 'El usuario seleccionado no pertenece al proyecto.'
                : 'Como colaborador solo puedes asignarte la tarea a ti mismo o mantener la asignación actual.',
        ]);

        if ($proyecto->status === Project::STATUS_FINALIZADO && $validated['status'] !== Task::STATUS_FINALIZADO) {
            return back()
                ->withErrors(['status' => 'El proyecto está finalizado. Cambia primero el estado del proyecto para reabrir una tarea.'])
                ->withInput();
        }

        $oldStatus = $tarea->status;
        $oldStatusLabel = $tarea->status_label;
        $oldAssigneeId = $tarea->encargado_id;
        $oldName = $tarea->nombre;

        $updateData = [
            'nombre' => $validated['nombre'],
            'descripcion' => $validated['descripcion'],
            'status' => $validated['status'],
            'horas_estimadas' => $validated['horas_estimadas'],
            'encargado_id' => $validated['encargado_id'] ?? null,
        ];

        if ($validated['status'] === Task::STATUS_FINALIZADO) {
            $updateData['horas_reales'] = $validated['horas_reales'];
            $updateData['finalizada_at'] = $tarea->finalizada_at ?? now();
        } else {
            $updateData['horas_reales'] = null;
            $updateData['finalizada_at'] = null;
        }

        $tarea->update($updateData);
        $tarea->refresh();

        $details = [];
        if ($oldName !== $tarea->nombre) {
            $details[] = "renombró de \"{$oldName}\" a \"{$tarea->nombre}\"";
        }
        if ($oldStatus !== $tarea->status) {
            $details[] = "estado de \"{$oldStatusLabel}\" a \"{$tarea->status_label}\"";
        }
        if ((int) $oldAssigneeId !== (int) $tarea->encargado_id) {
            $newAssignee = $tarea->encargado_id ? User::find($tarea->encargado_id)?->nombre_completo : 'Sin asignar';
            $details[] = "asignación a {$newAssignee}";
        }

        if ($tarea->status === Task::STATUS_FINALIZADO && $oldStatus !== Task::STATUS_FINALIZADO) {
            $proyecto->recordHistory(
                $user,
                'tarea_finalizada',
                "Finalizó la tarea \"{$tarea->nombre}\" (Estimadas: {$tarea->horas_estimadas} h | Reales: {$tarea->horas_reales} h)."
            );
        } else {
            $accion = $oldStatus !== $tarea->status ? 'tarea_estado' : 'tarea_actualizada';
            $summary = ! empty($details)
                ? "Actualizó la tarea \"{$tarea->nombre}\": " . implode(', ', $details) . '.'
                : "Actualizó los detalles de la tarea \"{$tarea->nombre}\".";
            $proyecto->recordHistory($user, $accion, $summary);
        }

        return redirect()
            ->route('projects.show', $proyecto)
            ->with('success', "Tarea \"{$tarea->nombre}\" actualizada correctamente.");
    }

    public function changeStatus(Request $request, Project $proyecto, Task $tarea): RedirectResponse
    {
        $this->authorizeProjectAccess($proyecto);
        $this->ensureTaskBelongsToProject($proyecto, $tarea);

        $user = Auth::user();
        $isManager = $proyecto->isManager($user);
        $isAssignee = $tarea->isAssignee($user);

        $targetStatus = (string) $request->input('status', '');

        if (! array_key_exists($targetStatus, Task::STATUSES)) {
            return back()->with('error', 'El estado seleccionado no es válido.');
        }

        if ($targetStatus === Task::STATUS_FINALIZADO) {
            if (! $isManager) {
                return back()->with('error', 'Solamente el encargado del proyecto puede finalizar la tarea.');
            }
        } else {
            if (! $isAssignee) {
                $respName = $tarea->encargado ? $tarea->encargado->nombre_completo : 'un responsable asignado';

                return back()->with(
                    'error',
                    "Solo el responsable de esta tarea ({$respName}) puede cambiar su estado."
                );
            }
        }

        if ($tarea->isFinished() && ! $isManager) {
            return back()->with('error', 'Solo el encargado del proyecto puede reabrir una tarea finalizada.');
        }

        if ($proyecto->status === Project::STATUS_FINALIZADO && $targetStatus !== Task::STATUS_FINALIZADO) {
            return back()->with('error', 'El proyecto está finalizado. Reabre el proyecto primero para devolver esta tarea a un estado anterior.');
        }

        $horasReales = null;
        if ($targetStatus === Task::STATUS_FINALIZADO) {
            $validated = $request->validate([
                'horas_reales' => ['required', 'numeric', 'gt:0', 'max:9999.99'],
            ], [
                'horas_reales.required' => 'Debes ingresar las horas reales invertidas para finalizar la tarea.',
                'horas_reales.numeric' => 'Las horas reales invertidas deben ser un número válido.',
                'horas_reales.gt' => 'Las horas reales invertidas deben ser mayores a 0.',
            ]);
            $horasReales = (float) $validated['horas_reales'];
        }

        $oldStatus = $tarea->status;
        $oldLabel = $tarea->status_label;

        if ($oldStatus === $targetStatus && $targetStatus !== Task::STATUS_FINALIZADO) {
            return back()->with('info', 'La tarea ya tiene ese estado.');
        }

        if ($targetStatus === Task::STATUS_FINALIZADO) {
            $tarea->update([
                'status' => Task::STATUS_FINALIZADO,
                'horas_reales' => $horasReales,
                'finalizada_at' => now(),
            ]);
            $tarea->refresh();

            $diff = $tarea->diferencia_horas;
            $diffLabel = $diff > 0 ? "+{$diff} h sobre lo estimado" : ($diff < 0 ? abs($diff) . ' h menos de lo estimado' : 'exacto a lo estimado');

            $proyecto->recordHistory(
                $user,
                'tarea_finalizada',
                "Finalizó la tarea \"{$tarea->nombre}\" (Estimadas: {$tarea->horas_estimadas} h | Reales: {$tarea->horas_reales} h — {$diffLabel})."
            );

            return back()->with('success', "Tarea \"{$tarea->nombre}\" finalizada con {$tarea->horas_reales} h reales invertidas.");
        }

        $tarea->update([
            'status' => $targetStatus,
            'horas_reales' => null,
            'finalizada_at' => null,
        ]);
        $tarea->refresh();

        $proyecto->recordHistory(
            $user,
            'tarea_estado',
            "Cambió el estado de la tarea \"{$tarea->nombre}\" de \"{$oldLabel}\" a \"{$tarea->status_label}\"."
        );

        return back()->with('success', "Estado de \"{$tarea->nombre}\" actualizado a {$tarea->status_label}.");
    }

    public function assign(Request $request, Project $proyecto, Task $tarea): RedirectResponse
    {
        $this->authorizeProjectAccess($proyecto);
        $this->ensureTaskBelongsToProject($proyecto, $tarea);

        $user = Auth::user();
        $isManager = $proyecto->isManager($user);

        if ($tarea->isFinished() && ! $isManager) {
            return back()->with('error', 'No se puede reasignar una tarea que ya está finalizada.');
        }

        if ($isManager) {
            $memberIds = $proyecto->allMembers()->pluck('id')->all();
            $validated = $request->validate([
                'encargado_id' => ['nullable', 'integer', Rule::in($memberIds)],
            ], [
                'encargado_id.in' => 'Solo puedes asignar la tarea a miembros del proyecto.',
            ]);

            $newAssigneeId = $validated['encargado_id'] ?? null;
            $tarea->update(['encargado_id' => $newAssigneeId]);

            if ($newAssigneeId) {
                $assignee = User::find($newAssigneeId);
                $proyecto->recordHistory(
                    $user,
                    'tarea_asignada',
                    "Asignó la tarea \"{$tarea->nombre}\" a {$assignee->nombre_completo} (@{$assignee->username})."
                );

                return back()->with('success', "Tarea asignada a {$assignee->nombre_completo}.");
            }

            $proyecto->recordHistory(
                $user,
                'tarea_asignada',
                "Dejó sin asignar la tarea \"{$tarea->nombre}\"."
            );

            return back()->with('success', 'La tarea quedó sin asignar.');
        }

        // Colaborador: solo puede auto-asignarse tareas sin asignar
        if ($request->filled('encargado_id') && (int) $request->input('encargado_id') !== (int) $user->id) {
            abort(403, 'Como colaborador solo puedes asignarte tareas a ti mismo.');
        }

        if ((int) $tarea->encargado_id === (int) $user->id) {
            return back()->with('info', 'Esta tarea ya está asignada a ti.');
        }

        if ($tarea->encargado_id !== null) {
            return back()->with('error', 'Esta tarea ya tiene un responsable asignado. Solo el encargado del proyecto puede reasignarla.');
        }

        $tarea->update(['encargado_id' => $user->id]);

        $proyecto->recordHistory(
            $user,
            'tarea_asignada',
            "Se auto-asignó la tarea \"{$tarea->nombre}\"."
        );

        return back()->with('success', "Te has asignado la tarea \"{$tarea->nombre}\".");
    }

    public function destroy(Project $proyecto, Task $tarea): RedirectResponse
    {
        $this->authorizeProjectAccess($proyecto);
        $this->ensureTaskBelongsToProject($proyecto, $tarea);

        $user = Auth::user();
        if (! $proyecto->isManager($user)) {
            abort(403, 'Solo el encargado del proyecto puede eliminar tareas.');
        }

        $nombre = $tarea->nombre;
        $tarea->delete();

        $proyecto->recordHistory(
            $user,
            'tarea_eliminada',
            "Eliminó la tarea \"{$nombre}\" del proyecto."
        );

        return redirect()
            ->route('projects.show', $proyecto)
            ->with('success', "Tarea \"{$nombre}\" eliminada correctamente.");
    }

    /**
     * Vista dedicada: Mis Tareas Pendientes (ordenadas por estatus a través de todos los proyectos).
     */
    public function myTasks(Request $request): View
    {
        $user = Auth::user();
        $accessibleProjects = $user->accessibleProjectsQuery()
            ->orderBy('nombre')
            ->get();

        $accessibleProjectIds = $accessibleProjects->pluck('id');

        $statusFilter = (string) $request->query('estado', 'pendientes');
        $projectFilter = (string) $request->query('proyecto_id', '');

        $baseQuery = Task::query()
            ->with(['project.encargado', 'encargado'])
            ->where('encargado_id', $user->id)
            ->whereIn('project_id', $accessibleProjectIds);

        // Contadores globales del usuario en todos sus proyectos
        $counts = [
            'agendado' => (clone $baseQuery)->where('status', Task::STATUS_AGENDADO)->count(),
            'en_proceso' => (clone $baseQuery)->where('status', Task::STATUS_EN_PROCESO)->count(),
            'en_revision' => (clone $baseQuery)->where('status', Task::STATUS_EN_REVISION)->count(),
            'finalizado' => (clone $baseQuery)->where('status', Task::STATUS_FINALIZADO)->count(),
        ];
        $counts['pendientes'] = $counts['agendado'] + $counts['en_proceso'] + $counts['en_revision'];
        $counts['todas'] = $counts['pendientes'] + $counts['finalizado'];

        $pendingEstimatedHours = round(
            (float) (clone $baseQuery)->where('status', '!=', Task::STATUS_FINALIZADO)->sum('horas_estimadas'),
            2
        );

        $tasksQuery = (clone $baseQuery)
            ->when(ctype_digit($projectFilter) && $accessibleProjectIds->contains((int) $projectFilter), function ($q) use ($projectFilter) {
                $q->where('project_id', (int) $projectFilter);
            });

        if ($statusFilter === 'pendientes') {
            $tasksQuery->where('status', '!=', Task::STATUS_FINALIZADO);
        } elseif (array_key_exists($statusFilter, Task::STATUSES)) {
            $tasksQuery->where('status', $statusFilter);
        }

        // Ordenadas por estatus en orden lógico de flujo
        $tasks = $tasksQuery
            ->orderByRaw("FIELD(status, 'agendado', 'en_proceso', 'en_revision', 'finalizado')")
            ->orderBy('project_id')
            ->latest('updated_at')
            ->get();

        return view('tasks.my-tasks', [
            'user' => $user,
            'tasks' => $tasks,
            'accessibleProjects' => $accessibleProjects,
            'statusFilter' => $statusFilter,
            'projectFilter' => $projectFilter,
            'counts' => $counts,
            'pendingEstimatedHours' => $pendingEstimatedHours,
        ]);
    }
}
