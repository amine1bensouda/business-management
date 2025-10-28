<?php

namespace App\Http\Controllers;

use App\Models\ProjectTask;
use App\Models\Project;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class ProjectTaskController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission.soft:manage_projects');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = ProjectTask::with(['project', 'assignedTo', 'createdBy']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('project', function($projectQuery) use ($search) {
                      $projectQuery->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('assignedTo', function($employeeQuery) use ($search) {
                      $employeeQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by project
        if ($request->filled('project_id')) {
            $query->where('project_id', $request->project_id);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by priority
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        // Filter by assigned employee
        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }

        $projectTasks = $query->orderBy('created_at', 'desc')->paginate(20);

        // Get projects and employees for filters
        $projects = Project::where('is_active', true)->orderBy('name')->get();
        $employees = Employee::where('is_active', true)->orderBy('name')->get();

        return view('project-tasks.index', compact('projectTasks', 'projects', 'employees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $projects = Project::where('is_active', true)->orderBy('name')->get();
        $employees = Employee::where('is_active', true)->orderBy('name')->get();
        
        return view('project-tasks.create', compact('projects', 'employees'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'project_id' => 'required|exists:projects,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'priority' => 'required|in:low,medium,high,urgent',
            'status' => 'required|in:pending,in_progress,completed,cancelled',
            'assigned_to' => 'nullable|exists:employees,id',
            'start_date' => 'nullable|date',
            'due_date' => 'nullable|date|after:start_date',
            'estimated_hours' => 'nullable|numeric|min:0',
            'actual_hours' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $projectTask = ProjectTask::create([
                'project_id' => $request->project_id,
                'title' => $request->title,
                'description' => $request->description,
                'priority' => $request->priority,
                'status' => $request->status,
                'assigned_to' => $request->assigned_to,
                'start_date' => $request->start_date,
                'due_date' => $request->due_date,
                'estimated_hours' => $request->estimated_hours,
                'actual_hours' => $request->actual_hours,
                'created_by' => auth()->id(),
            ]);

            return redirect()->route('project-tasks.index')
                ->with('success', 'Tâche de projet créée avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la création de la tâche: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(ProjectTask $projectTask)
    {
        $projectTask->load(['project', 'assignedTo', 'createdBy', 'comments']);
        return view('project-tasks.show', compact('projectTask'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProjectTask $projectTask)
    {
        $projects = Project::where('is_active', true)->orderBy('name')->get();
        $employees = Employee::where('is_active', true)->orderBy('name')->get();
        
        return view('project-tasks.edit', compact('projectTask', 'projects', 'employees'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ProjectTask $projectTask)
    {
        $validator = Validator::make($request->all(), [
            'project_id' => 'required|exists:projects,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'priority' => 'required|in:low,medium,high,urgent',
            'status' => 'required|in:pending,in_progress,completed,cancelled',
            'assigned_to' => 'nullable|exists:employees,id',
            'start_date' => 'nullable|date',
            'due_date' => 'nullable|date|after:start_date',
            'estimated_hours' => 'nullable|numeric|min:0',
            'actual_hours' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $projectTask->update([
                'project_id' => $request->project_id,
                'title' => $request->title,
                'description' => $request->description,
                'priority' => $request->priority,
                'status' => $request->status,
                'assigned_to' => $request->assigned_to,
                'start_date' => $request->start_date,
                'due_date' => $request->due_date,
                'estimated_hours' => $request->estimated_hours,
                'actual_hours' => $request->actual_hours,
            ]);

            return redirect()->route('project-tasks.index')
                ->with('success', 'Tâche de projet mise à jour avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la mise à jour de la tâche: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProjectTask $projectTask)
    {
        try {
            $projectTask->delete();

            return redirect()->route('project-tasks.index')
                ->with('success', 'Tâche de projet supprimée avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression de la tâche: ' . $e->getMessage());
        }
    }

    /**
     * Change task status.
     */
    public function changeStatus(Request $request, ProjectTask $projectTask)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,in_progress,completed,cancelled',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->with('error', 'Statut invalide.');
        }

        try {
            $projectTask->update(['status' => $request->status]);

            $statusLabels = [
                'pending' => 'En attente',
                'in_progress' => 'En cours',
                'completed' => 'Terminée',
                'cancelled' => 'Annulée',
            ];

            return redirect()->back()
                ->with('success', "Statut de la tâche changé en '{$statusLabels[$request->status]}' avec succès.");

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors du changement de statut: ' . $e->getMessage());
        }
    }

    /**
     * Add comment to task.
     */
    public function addComment(Request $request, ProjectTask $projectTask)
    {
        $validator = Validator::make($request->all(), [
            'comment' => 'required|string|max:1000',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->with('error', 'Commentaire requis.');
        }

        try {
            $projectTask->comments()->create([
                'comment' => $request->comment,
                'user_id' => auth()->id(),
            ]);

            return redirect()->back()
                ->with('success', 'Commentaire ajouté avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'ajout du commentaire: ' . $e->getMessage());
        }
    }

    /**
     * Bulk actions on project tasks.
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:change_status,change_priority,assign,delete',
            'task_ids' => 'required|array|min:1',
            'task_ids.*' => 'exists:project_tasks,id'
        ]);

        $taskIds = $request->task_ids;
        $action = $request->action;
        $count = 0;

        try {
            DB::beginTransaction();

            switch ($action) {
                case 'change_status':
                    $request->validate(['status' => 'required|in:pending,in_progress,completed,cancelled']);
                    ProjectTask::whereIn('id', $taskIds)->update(['status' => $request->status]);
                    $count = count($taskIds);
                    break;

                case 'change_priority':
                    $request->validate(['priority' => 'required|in:low,medium,high,urgent']);
                    ProjectTask::whereIn('id', $taskIds)->update(['priority' => $request->priority]);
                    $count = count($taskIds);
                    break;

                case 'assign':
                    $request->validate(['assigned_to' => 'required|exists:employees,id']);
                    ProjectTask::whereIn('id', $taskIds)->update(['assigned_to' => $request->assigned_to]);
                    $count = count($taskIds);
                    break;

                case 'delete':
                    ProjectTask::whereIn('id', $taskIds)->delete();
                    $count = count($taskIds);
                    break;
            }

            DB::commit();

            return redirect()->back()
                ->with('success', "Action '{$action}' appliquée à {$count} tâche(s) avec succès.");

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'action en lot: ' . $e->getMessage());
        }
    }

    /**
     * Export project tasks to CSV.
     */
    public function export(Request $request)
    {
        $query = ProjectTask::with(['project', 'assignedTo', 'createdBy']);

        // Apply same filters as index
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('project', function($projectQuery) use ($search) {
                      $projectQuery->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('assignedTo', function($employeeQuery) use ($search) {
                      $employeeQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('project_id')) {
            $query->where('project_id', $request->project_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }

        $projectTasks = $query->orderBy('created_at', 'desc')->get();

        $filename = 'project_tasks_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function() use ($projectTasks) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, ['ID', 'Projet', 'Titre', 'Description', 'Priorité', 'Statut', 'Assigné à', 'Date Début', 'Date Échéance', 'Heures Estimées', 'Heures Réelles', 'Créé par', 'Créé le']);
            
            // CSV data
            foreach ($projectTasks as $task) {
                fputcsv($file, [
                    $task->id,
                    $task->project->name,
                    $task->title,
                    $task->description,
                    $task->priority,
                    $task->status,
                    $task->assignedTo ? $task->assignedTo->name : '',
                    $task->start_date ? $task->start_date->format('d/m/Y') : '',
                    $task->due_date ? $task->due_date->format('d/m/Y') : '',
                    $task->estimated_hours,
                    $task->actual_hours,
                    $task->createdBy->name,
                    $task->created_at->format('d/m/Y H:i'),
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Get project tasks for API consumption.
     */
    public function apiIndex(Request $request)
    {
        $query = ProjectTask::with(['project', 'assignedTo', 'createdBy']);

        if ($request->filled('project_id')) {
            $query->where('project_id', $request->project_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }

        $projectTasks = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $projectTasks
        ]);
    }
}