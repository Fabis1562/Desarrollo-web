<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectHistory;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProjectController extends Controller
{
    private function authorizeAccess(Project $proyecto): void
    {
        if (! $proyecto->hasMember(Auth::user())) {
            abort(403, 'Acceso denegado: solo puedes acceder a proyectos donde eres encargado o colaborador.');
        }
    }

    private function authorizeManager(Project $proyecto): void
    {
        if (! $proyecto->isManager(Auth::user())) {
            abort(403, 'Acceso denegado: solo el encargado del proyecto puede realizar esta acción.');
        }
    }

    public function index(Request $request): View
    {
        $user = Auth::user();
        $statusFilter = (string) $request->query('status', '');
        $roleFilter = (string) $request->query('rol', '');
        $search = trim((string) $request->query('q', ''));

        $projects = $user->accessibleProjectsQuery()
            ->with(['encargado', 'collaborators', 'tasks'])
            ->when(array_key_exists($statusFilter, Project::STATUSES), function ($query) use ($statusFilter) {
                $query->where('status', $statusFilter);
            })
            ->when($roleFilter === 'encargado', function ($query) use ($user) {
                $query->where('encargado_id', $user->id);
            })
            ->when($roleFilter === 'colaborador', function ($query) use ($user) {
                $query->where('encargado_id', '!=', $user->id);
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('nombre', 'like', "%{$search}%")
                        ->orWhere('descripcion', 'like', "%{$search}%");
                });
            })
            ->orderByRaw("FIELD(status, 'en_proceso', 'agendado', 'finalizado')")
            ->latest('updated_at')
            ->paginate(9)
            ->withQueryString();

        return view('projects.index', [
            'projects' => $projects,
            'statusFilter' => $statusFilter,
            'roleFilter' => $roleFilter,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        $availableUsers = User::query()
            ->where('id', '!=', Auth::id())
            ->orderBy('nombre')
            ->orderBy('apellido')
            ->get();

        return view('projects.create', [
            'availableUsers' => $availableUsers,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'min:3', 'max:150'],
            'descripcion' => ['required', 'string', 'min:5', 'max:2000'],
            'status' => ['required', Rule::in([Project::STATUS_AGENDADO, Project::STATUS_EN_PROCESO])],
            'colaboradores' => ['nullable', 'array'],
            'colaboradores.*' => ['integer', 'distinct', 'exists:users,id', Rule::notIn([Auth::id()])],
        ], [
            'status.in' => 'Un proyecto nuevo solo puede iniciar en estado Agendado o En proceso.',
            'colaboradores.*.not_in' => 'Ya eres el encargado del proyecto, no necesitas agregarte como colaborador.',
        ]);

        $user = Auth::user();

        $project = Project::create([
            'nombre' => $validated['nombre'],
            'descripcion' => $validated['descripcion'],
            'status' => $validated['status'],
            'encargado_id' => $user->id,
        ]);

        $project->recordHistory(
            $user,
            'proyecto_creado',
            "Creó el proyecto \"{$project->nombre}\" con estado inicial \"{$project->status_label}\"."
        );

        $collaboratorIds = $validated['colaboradores'] ?? [];
        if (! empty($collaboratorIds)) {
            $project->collaborators()->syncWithoutDetaching($collaboratorIds);
            $addedUsers = User::whereIn('id', $collaboratorIds)->get();
            foreach ($addedUsers as $member) {
                $project->recordHistory(
                    $user,
                    'colaborador_agregado',
                    "Agregó a {$member->nombre_completo} (@{$member->username}) como colaborador al crear el proyecto."
                );
            }
        }

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Proyecto creado exitosamente. Eres el encargado de este proyecto.');
    }

    public function show(Request $request, Project $proyecto): View
    {
        $this->authorizeAccess($proyecto);

        $proyecto->load(['encargado', 'collaborators']);

        $taskStatusFilter = (string) $request->query('task_status', '');
        $taskAssigneeFilter = (string) $request->query('assignee', '');

        $allTasks = $proyecto->tasks()
            ->with('encargado')
            ->orderByRaw("FIELD(status, 'agendado', 'en_proceso', 'en_revision', 'finalizado')")
            ->latest('updated_at')
            ->get();

        $filteredTasks = $allTasks->filter(function (Task $task) use ($taskStatusFilter, $taskAssigneeFilter) {
            if ($taskStatusFilter !== '' && $task->status !== $taskStatusFilter) {
                return false;
            }
            if ($taskAssigneeFilter === 'sin_asignar' && $task->encargado_id !== null) {
                return false;
            }
            if ($taskAssigneeFilter === 'mias' && (int) $task->encargado_id !== (int) Auth::id()) {
                return false;
            }
            if (ctype_digit($taskAssigneeFilter) && (int) $task->encargado_id !== (int) $taskAssigneeFilter) {
                return false;
            }

            return true;
        });

        $memberIds = $proyecto->allMembers()->pluck('id');
        $addableUsers = User::query()
            ->whereNotIn('id', $memberIds)
            ->orderBy('nombre')
            ->orderBy('apellido')
            ->get();

        $totalTasks = $allTasks->count();
        $finishedTasks = $allTasks->where('status', Task::STATUS_FINALIZADO)->count();
        $unfinishedTasks = $totalTasks - $finishedTasks;
        $progressPercent = $totalTasks > 0 ? (int) round(($finishedTasks / $totalTasks) * 100) : 0;

        $totalEstimatedHours = round((float) $allTasks->sum('horas_estimadas'), 2);
        $finishedEstimatedHours = round((float) $allTasks->where('status', Task::STATUS_FINALIZADO)->sum('horas_estimadas'), 2);
        $totalRealHours = round((float) $allTasks->where('status', Task::STATUS_FINALIZADO)->sum('horas_reales'), 2);

        return view('projects.show', [
            'project' => $proyecto,
            'isManager' => $proyecto->isManager(Auth::user()),
            'members' => $proyecto->allMembers(),
            'addableUsers' => $addableUsers,
            'tasks' => $filteredTasks,
            'allTasks' => $allTasks,
            'taskStatusFilter' => $taskStatusFilter,
            'taskAssigneeFilter' => $taskAssigneeFilter,
            'totalTasks' => $totalTasks,
            'finishedTasks' => $finishedTasks,
            'unfinishedTasks' => $unfinishedTasks,
            'progressPercent' => $progressPercent,
            'totalEstimatedHours' => $totalEstimatedHours,
            'finishedEstimatedHours' => $finishedEstimatedHours,
            'totalRealHours' => $totalRealHours,
            'recentHistoryCount' => $proyecto->histories()->count(),
        ]);
    }

    public function edit(Project $proyecto): View
    {
        $this->authorizeManager($proyecto);

        return view('projects.edit', [
            'project' => $proyecto,
            'unfinishedTasks' => $proyecto->unfinishedTasksCount(),
        ]);
    }

    public function update(Request $request, Project $proyecto): RedirectResponse
    {
        $this->authorizeManager($proyecto);

        $validated = $request->validate([
            'nombre' => ['required', 'string', 'min:3', 'max:150'],
            'descripcion' => ['required', 'string', 'min:5', 'max:2000'],
            'status' => ['required', Rule::in(array_keys(Project::STATUSES))],
        ]);

        if ($validated['status'] === Project::STATUS_FINALIZADO) {
            $pendingCount = $proyecto->unfinishedTasksCount();
            if ($pendingCount > 0) {
                return back()
                    ->withErrors([
                        'status' => "No se puede finalizar el proyecto porque aún tiene {$pendingCount} tarea(s) sin finalizar.",
                    ])
                    ->withInput();
            }
        }

        $oldName = $proyecto->nombre;
        $oldDescription = $proyecto->descripcion;
        $oldStatus = $proyecto->status;
        $oldStatusLabel = $proyecto->status_label;

        $proyecto->update($validated);
        $proyecto->refresh();

        $changes = [];
        if ($oldName !== $proyecto->nombre) {
            $changes[] = "nombre de \"{$oldName}\" a \"{$proyecto->nombre}\"";
        }
        if ($oldDescription !== $proyecto->descripcion) {
            $changes[] = 'descripción del proyecto';
        }
        if ($oldStatus !== $proyecto->status) {
            $changes[] = "estado de \"{$oldStatusLabel}\" a \"{$proyecto->status_label}\"";
        }

        if (! empty($changes)) {
            $accion = $proyecto->status === Project::STATUS_FINALIZADO && $oldStatus !== Project::STATUS_FINALIZADO
                ? 'proyecto_finalizado'
                : ($oldStatus !== $proyecto->status ? 'proyecto_estado' : 'proyecto_actualizado');

            $proyecto->recordHistory(
                Auth::user(),
                $accion,
                'Actualizó el proyecto: ' . implode(', ', $changes) . '.'
            );
        }

        return redirect()
            ->route('projects.show', $proyecto)
            ->with('success', 'Proyecto actualizado correctamente.');
    }

    public function changeStatus(Request $request, Project $proyecto): RedirectResponse
    {
        $this->authorizeManager($proyecto);

        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Project::STATUSES))],
        ]);

        if ($validated['status'] === Project::STATUS_FINALIZADO) {
            $pendingCount = $proyecto->unfinishedTasksCount();
            if ($pendingCount > 0) {
                return back()->with(
                    'error',
                    "No se puede finalizar el proyecto: todavía hay {$pendingCount} tarea(s) que no están en estado Finalizado."
                );
            }
        }

        $oldStatus = $proyecto->status;
        $oldLabel = $proyecto->status_label;

        if ($oldStatus === $validated['status']) {
            return back()->with('info', 'El proyecto ya se encuentra en ese estado.');
        }

        $proyecto->update(['status' => $validated['status']]);
        $proyecto->refresh();

        $accion = $proyecto->status === Project::STATUS_FINALIZADO ? 'proyecto_finalizado' : 'proyecto_estado';
        $proyecto->recordHistory(
            Auth::user(),
            $accion,
            "Cambió el estado del proyecto de \"{$oldLabel}\" a \"{$proyecto->status_label}\"."
        );

        $message = $proyecto->status === Project::STATUS_FINALIZADO
            ? '¡Proyecto marcado como Finalizado exitosamente!'
            : "Estado del proyecto actualizado a {$proyecto->status_label}.";

        return back()->with('success', $message);
    }

    public function destroy(Project $proyecto): RedirectResponse
    {
        $this->authorizeManager($proyecto);

        $nombre = $proyecto->nombre;
        $proyecto->delete();

        return redirect()
            ->route('projects.index')
            ->with('success', "Proyecto \"{$nombre}\" eliminado correctamente.");
    }

    public function addCollaborator(Request $request, Project $proyecto): RedirectResponse
    {
        $this->authorizeManager($proyecto);

        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ], [
            'user_id.required' => 'Selecciona un usuario para agregar como colaborador.',
            'user_id.exists' => 'El usuario seleccionado no existe.',
        ]);

        $member = User::findOrFail($validated['user_id']);

        if ((int) $member->id === (int) $proyecto->encargado_id) {
            return back()->with('error', 'El encargado del proyecto ya forma parte del equipo.');
        }

        if ($proyecto->isCollaborator($member)) {
            return back()->with('error', "{$member->nombre_completo} ya es colaborador de este proyecto.");
        }

        $proyecto->collaborators()->attach($member->id);

        $proyecto->recordHistory(
            Auth::user(),
            'colaborador_agregado',
            "Agregó a {$member->nombre_completo} (@{$member->username}) como colaborador del proyecto."
        );

        return back()->with('success', "{$member->nombre_completo} fue agregado al equipo del proyecto.");
    }

    public function removeCollaborator(Project $proyecto, User $usuario): RedirectResponse
    {
        $this->authorizeManager($proyecto);

        if ((int) $usuario->id === (int) $proyecto->encargado_id) {
            return back()->with('error', 'No puedes eliminar al encargado del proyecto.');
        }

        if (! $proyecto->isCollaborator($usuario)) {
            return back()->with('error', 'Este usuario no es colaborador del proyecto.');
        }

        $unassignedCount = $proyecto->tasks()
            ->where('encargado_id', $usuario->id)
            ->where('status', '!=', Task::STATUS_FINALIZADO)
            ->update(['encargado_id' => null]);

        $proyecto->collaborators()->detach($usuario->id);

        $extra = $unassignedCount > 0
            ? " Se liberaron {$unassignedCount} tarea(s) pendiente(s) que tenía asignadas."
            : '';

        $proyecto->recordHistory(
            Auth::user(),
            'colaborador_eliminado',
            "Eliminó a {$usuario->nombre_completo} (@{$usuario->username}) de los colaboradores del proyecto.{$extra}"
        );

        return back()->with('success', "{$usuario->nombre_completo} fue eliminado del proyecto.{$extra}");
    }

    public function history(Request $request, Project $proyecto): View
    {
        $this->authorizeAccess($proyecto);

        $proyecto->load(['encargado', 'collaborators']);
        $actionFilter = (string) $request->query('accion', '');
        $memberFilter = (string) $request->query('miembro', '');

        $histories = $proyecto->histories()
            ->with('user')
            ->when(array_key_exists($actionFilter, ProjectHistory::ACTION_LABELS), function ($query) use ($actionFilter) {
                $query->where('accion', $actionFilter);
            })
            ->when(ctype_digit($memberFilter), function ($query) use ($memberFilter) {
                $query->where('user_id', (int) $memberFilter);
            })
            ->paginate(20)
            ->withQueryString();

        return view('projects.history', [
            'project' => $proyecto,
            'isManager' => $proyecto->isManager(Auth::user()),
            'members' => $proyecto->allMembers(),
            'histories' => $histories,
            'actionFilter' => $actionFilter,
            'memberFilter' => $memberFilter,
        ]);
    }
}
