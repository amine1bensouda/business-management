<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Client;
use App\Models\Employee;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission.soft:view_orders')->only(['index', 'show']);
        $this->middleware('permission.soft:create_orders')->only(['create', 'store']);
        $this->middleware('permission.soft:edit_orders')->only(['edit', 'update']);
        $this->middleware('permission.soft:delete_orders')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Project::with(['client', 'manager']);

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('project_code', 'like', "%{$search}%");
            });
        }

        // Filtrage par statut
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filtrage par client
        if ($request->filled('client_id')) {
            $query->where('client_id', $request->client_id);
        }

        // Filtrage par manager
        if ($request->filled('manager_id')) {
            $query->where('manager_id', $request->manager_id);
        }

        // Tri
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $projects = $query->paginate(15)->appends(request()->query());

        // Données pour les filtres
        $clients = Client::orderBy('name')->get(['id', 'name']);
        $managers = Employee::orderBy('name')->get(['id', 'name']);

        // Statistiques
        $stats = [
            'total' => Project::count(),
            'active' => Project::whereIn('status', ['planning', 'in_progress'])->count(),
            'completed' => Project::where('status', 'completed')->count(),
            'overdue' => Project::where('deadline', '<', now())->whereNotIn('status', ['completed', 'cancelled'])->count(),
        ];

        return view('projects.index', compact('projects', 'clients', 'managers', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clients = Client::orderBy('name')->get(['id', 'name']);
        $managers = Employee::orderBy('name')->get(['id', 'name']);
        
        return view('projects.create', compact('clients', 'managers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'project_code' => 'nullable|string|max:50|unique:projects',
            'client_id' => 'required|exists:clients,id',
            'manager_id' => 'nullable|exists:employees,id',
            'start_date' => 'required|date',
            'deadline' => 'required|date|after:start_date',
            'budget' => 'nullable|numeric|min:0',
            'status' => 'required|in:planning,in_progress,on_hold,completed,cancelled',
            'priority' => 'required|in:low,medium,high,urgent',
            'notes' => 'nullable|string|max:1000',
            'attachments' => 'nullable|array|max:5',
            'attachments.*' => 'file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:5120',
        ]);

        $data = $request->all();

        // Générer un code de projet si non fourni
        if (empty($data['project_code'])) {
            $data['project_code'] = 'PRJ-' . strtoupper(Str::random(6));
        }

        $project = Project::create($data);

        // Gérer les fichiers joints
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $filename = Str::slug($project->name) . '_' . time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('projects/' . $project->id, $filename, 'public');
                
                $project->attachments()->create([
                    'filename' => $file->getClientOriginalName(),
                    'path' => $path,
                    'size' => $file->getSize(),
                    'mime_type' => $file->getMimeType(),
                ]);
            }
        }

        return redirect()->route('projects.index')
            ->with('success', 'Projet créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        $project->load(['client', 'manager', 'attachments', 'tasks', 'team']);
        
        // Statistiques du projet
        $stats = [
            'total_tasks' => $project->tasks()->count(),
            'completed_tasks' => $project->tasks()->where('status', 'completed')->count(),
            'team_members' => $project->team()->count(),
            'progress_percentage' => $project->tasks()->count() > 0 
                ? round(($project->tasks()->where('status', 'completed')->count() / $project->tasks()->count()) * 100, 2)
                : 0,
        ];

        return view('projects.show', compact('project', 'stats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        $clients = Client::orderBy('name')->get(['id', 'name']);
        $managers = Employee::orderBy('name')->get(['id', 'name']);
        
        return view('projects.edit', compact('project', 'clients', 'managers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'project_code' => 'nullable|string|max:50|unique:projects,project_code,' . $project->id,
            'client_id' => 'required|exists:clients,id',
            'manager_id' => 'nullable|exists:employees,id',
            'start_date' => 'required|date',
            'deadline' => 'required|date|after:start_date',
            'budget' => 'nullable|numeric|min:0',
            'status' => 'required|in:planning,in_progress,on_hold,completed,cancelled',
            'priority' => 'required|in:low,medium,high,urgent',
            'notes' => 'nullable|string|max:1000',
            'attachments' => 'nullable|array|max:5',
            'attachments.*' => 'file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:5120',
        ]);

        $data = $request->all();

        $project->update($data);

        // Gérer les nouveaux fichiers joints
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $filename = Str::slug($project->name) . '_' . time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('projects/' . $project->id, $filename, 'public');
                
                $project->attachments()->create([
                    'filename' => $file->getClientOriginalName(),
                    'path' => $path,
                    'size' => $file->getSize(),
                    'mime_type' => $file->getMimeType(),
                ]);
            }
        }

        return redirect()->route('projects.index')
            ->with('success', 'Projet mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        // Supprimer les fichiers joints
        foreach ($project->attachments as $attachment) {
            Storage::disk('public')->delete($attachment->path);
        }

        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'Projet supprimé avec succès.');
    }

    /**
     * Change project status
     */
    public function changeStatus(Request $request, Project $project)
    {
        $request->validate([
            'status' => 'required|in:planning,in_progress,on_hold,completed,cancelled'
        ]);

        $project->update(['status' => $request->status]);

        $statusLabels = [
            'planning' => 'Planification',
            'in_progress' => 'En cours',
            'on_hold' => 'En attente',
            'completed' => 'Terminé',
            'cancelled' => 'Annulé'
        ];

        return redirect()->back()
            ->with('success', "Statut du projet changé en: {$statusLabels[$request->status]}");
    }

    /**
     * Add team member to project
     */
    public function addTeamMember(Request $request, Project $project)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'role' => 'nullable|string|max:100',
        ]);

        // Vérifier si l'employé n'est pas déjà dans l'équipe
        if ($project->team()->where('employee_id', $request->employee_id)->exists()) {
            return redirect()->back()
                ->with('error', 'Cet employé fait déjà partie de l\'équipe du projet.');
        }

        $project->team()->create([
            'employee_id' => $request->employee_id,
            'role' => $request->role,
            'joined_at' => now(),
        ]);

        return redirect()->back()
            ->with('success', 'Membre ajouté à l\'équipe avec succès.');
    }

    /**
     * Remove team member from project
     */
    public function removeTeamMember(Project $project, $teamMemberId)
    {
        $project->team()->where('id', $teamMemberId)->delete();

        return redirect()->back()
            ->with('success', 'Membre retiré de l\'équipe avec succès.');
    }

    /**
     * Bulk operations on projects
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:change_status,delete',
            'project_ids' => 'required|array|min:1',
            'project_ids.*' => 'exists:projects,id'
        ]);

        $projectIds = $request->project_ids;
        $action = $request->action;
        $count = 0;

        switch ($action) {
            case 'change_status':
                $request->validate([
                    'status' => 'required|in:planning,in_progress,on_hold,completed,cancelled'
                ]);
                
                Project::whereIn('id', $projectIds)->update(['status' => $request->status]);
                $count = count($projectIds);
                break;
            case 'delete':
                Project::whereIn('id', $projectIds)->delete();
                $count = count($projectIds);
                break;
        }

        return redirect()->back()
            ->with('success', "Action '{$action}' appliquée à {$count} projet(s) avec succès.");
    }

    /**
     * Export projects to PDF
     */
    public function exportPdf(Request $request)
    {
        $query = Project::with(['client', 'manager']);

        // Appliquer les mêmes filtres que dans index
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('project_code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('client_id')) {
            $query->where('client_id', $request->client_id);
        }

        $projects = $query->get();

        $pdf = \PDF::loadView('exports.projects-pdf', compact('projects'));
        return $pdf->download('projects_' . date('Y-m-d_H-i-s') . '.pdf');
    }

    /**
     * Get projects for API
     */
    public function apiIndex()
    {
        $projects = Project::with(['client:id,name', 'manager:id,name'])
            ->whereIn('status', ['planning', 'in_progress'])
            ->orderBy('deadline')
            ->get(['id', 'name', 'project_code', 'client_id', 'manager_id', 'status', 'deadline']);

        return response()->json([
            'success' => true,
            'data' => $projects
        ]);
    }
}

