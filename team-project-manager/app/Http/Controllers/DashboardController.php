<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectHistory;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        $accessibleProjects = $user->accessibleProjectsQuery()
            ->with(['encargado', 'collaborators', 'tasks'])
            ->latest('updated_at')
            ->get();

        $accessibleIds = $accessibleProjects->pluck('id');

        $managedCount = $accessibleProjects->where('encargado_id', $user->id)->count();
        $collaboratingCount = $accessibleProjects->where('encargado_id', '!=', $user->id)->count();
        $finishedProjectsCount = $accessibleProjects->where('status', Project::STATUS_FINALIZADO)->count();

        $myPendingTasks = Task::query()
            ->with(['project'])
            ->where('encargado_id', $user->id)
            ->whereIn('project_id', $accessibleIds)
            ->where('status', '!=', Task::STATUS_FINALIZADO)
            ->orderByRaw("FIELD(status, 'en_proceso', 'en_revision', 'agendado')")
            ->latest('updated_at')
            ->take(6)
            ->get();

        $myPendingTotal = Task::query()
            ->where('encargado_id', $user->id)
            ->whereIn('project_id', $accessibleIds)
            ->where('status', '!=', Task::STATUS_FINALIZADO)
            ->count();

        $myCompletedTotal = Task::query()
            ->where('encargado_id', $user->id)
            ->whereIn('project_id', $accessibleIds)
            ->where('status', Task::STATUS_FINALIZADO)
            ->count();

        $recentActivity = ProjectHistory::query()
            ->with(['project', 'user'])
            ->whereIn('project_id', $accessibleIds)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->take(8)
            ->get();

        return view('dashboard', [
            'user' => $user,
            'projects' => $accessibleProjects->take(6),
            'totalProjects' => $accessibleProjects->count(),
            'managedCount' => $managedCount,
            'collaboratingCount' => $collaboratingCount,
            'finishedProjectsCount' => $finishedProjectsCount,
            'myPendingTasks' => $myPendingTasks,
            'myPendingTotal' => $myPendingTotal,
            'myCompletedTotal' => $myCompletedTotal,
            'recentActivity' => $recentActivity,
        ]);
    }
}
