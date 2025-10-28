<?php

namespace App\Http\Controllers;

use App\Models\ProjectTeam;
use App\Models\Project;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class ProjectTeamController extends Controller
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
        $query = ProjectTeam::with(['project', 'employee']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('project', function($projectQuery) use ($search) {
                    $projectQuery->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('employee', function($employeeQuery) use ($search) {
                    $employeeQuery->where('name', 'like', "%{$search}%");
                });
            });
        }

        // Filter by project
        if ($request->filled('project_id')) {
            $query->where('project_id', $request->project_id);
        }

        // Filter by employee
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        // Filter by role
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $projectTeams = $query->orderBy('created_at', 'desc')->paginate(20);

        // Get projects and employees for filters
        $projects = Project::where('is_active', true)->orderBy('name')->get();
        $employees = Employee::where('is_active', true)->orderBy('name')->get();

        return view('project-teams.index', compact('projectTeams', 'projects', 'employees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $projects = Project::where('is_active', true)->orderBy('name')->get();
        $employees = Employee::where('is_active', true)->orderBy('name')->get();
        
        return view('project-teams.create', compact('projects', 'employees'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'project_id' => 'required|exists:projects,id',
            'employee_id' => 'required|exists:employees,id',
            'role' => 'required|string|max:100',
            'responsibilities' => 'nullable|string|max:500',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after:start_date',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Check if employee is already assigned to this project
            $existingAssignment = ProjectTeam::where('project_id', $request->project_id)
                ->where('employee_id', $request->employee_id)
                ->first();

            if ($existingAssignment) {
                return redirect()->back()
                    ->with('error', 'Cet employé est déjà assigné à ce projet.')
                    ->withInput();
            }

            $projectTeam = ProjectTeam::create([
                'project_id' => $request->project_id,
                'employee_id' => $request->employee_id,
                'role' => $request->role,
                'responsibilities' => $request->responsibilities,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'is_active' => $request->has('is_active'),
            ]);

            return redirect()->route('project-teams.index')
                ->with('success', 'Membre d\'équipe ajouté avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'ajout du membre d\'équipe: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(ProjectTeam $projectTeam)
    {
        $projectTeam->load(['project', 'employee']);
        return view('project-teams.show', compact('projectTeam'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProjectTeam $projectTeam)
    {
        $projects = Project::where('is_active', true)->orderBy('name')->get();
        $employees = Employee::where('is_active', true)->orderBy('name')->get();
        
        return view('project-teams.edit', compact('projectTeam', 'projects', 'employees'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ProjectTeam $projectTeam)
    {
        $validator = Validator::make($request->all(), [
            'project_id' => 'required|exists:projects,id',
            'employee_id' => 'required|exists:employees,id',
            'role' => 'required|string|max:100',
            'responsibilities' => 'nullable|string|max:500',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after:start_date',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Check if employee is already assigned to this project (excluding current record)
            $existingAssignment = ProjectTeam::where('project_id', $request->project_id)
                ->where('employee_id', $request->employee_id)
                ->where('id', '!=', $projectTeam->id)
                ->first();

            if ($existingAssignment) {
                return redirect()->back()
                    ->with('error', 'Cet employé est déjà assigné à ce projet.')
                    ->withInput();
            }

            $projectTeam->update([
                'project_id' => $request->project_id,
                'employee_id' => $request->employee_id,
                'role' => $request->role,
                'responsibilities' => $request->responsibilities,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'is_active' => $request->has('is_active'),
            ]);

            return redirect()->route('project-teams.index')
                ->with('success', 'Membre d\'équipe mis à jour avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la mise à jour du membre d\'équipe: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProjectTeam $projectTeam)
    {
        try {
            $projectTeam->delete();

            return redirect()->route('project-teams.index')
                ->with('success', 'Membre d\'équipe supprimé avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression du membre d\'équipe: ' . $e->getMessage());
        }
    }

    /**
     * Toggle team member active status.
     */
    public function toggleStatus(ProjectTeam $projectTeam)
    {
        try {
            $projectTeam->update(['is_active' => !$projectTeam->is_active]);
            
            $status = $projectTeam->is_active ? 'activé' : 'désactivé';
            
            return redirect()->back()
                ->with('success', "Membre d'équipe {$status} avec succès.");

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors du changement de statut: ' . $e->getMessage());
        }
    }

    /**
     * Bulk actions on project teams.
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:activate,deactivate,delete',
            'team_member_ids' => 'required|array|min:1',
            'team_member_ids.*' => 'exists:project_teams,id'
        ]);

        $teamMemberIds = $request->team_member_ids;
        $action = $request->action;
        $count = 0;

        try {
            DB::beginTransaction();

            switch ($action) {
                case 'activate':
                    ProjectTeam::whereIn('id', $teamMemberIds)->update(['is_active' => true]);
                    $count = count($teamMemberIds);
                    break;

                case 'deactivate':
                    ProjectTeam::whereIn('id', $teamMemberIds)->update(['is_active' => false]);
                    $count = count($teamMemberIds);
                    break;

                case 'delete':
                    ProjectTeam::whereIn('id', $teamMemberIds)->delete();
                    $count = count($teamMemberIds);
                    break;
            }

            DB::commit();

            return redirect()->back()
                ->with('success', "Action '{$action}' appliquée à {$count} membre(s) d'équipe avec succès.");

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'action en lot: ' . $e->getMessage());
        }
    }

    /**
     * Export project teams to CSV.
     */
    public function export(Request $request)
    {
        $query = ProjectTeam::with(['project', 'employee']);

        // Apply same filters as index
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('project', function($projectQuery) use ($search) {
                    $projectQuery->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('employee', function($employeeQuery) use ($search) {
                    $employeeQuery->where('name', 'like', "%{$search}%");
                });
            });
        }

        if ($request->filled('project_id')) {
            $query->where('project_id', $request->project_id);
        }

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $projectTeams = $query->orderBy('created_at', 'desc')->get();

        $filename = 'project_teams_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function() use ($projectTeams) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, ['ID', 'Projet', 'Employé', 'Rôle', 'Responsabilités', 'Date Début', 'Date Fin', 'Actif', 'Créé le']);
            
            // CSV data
            foreach ($projectTeams as $teamMember) {
                fputcsv($file, [
                    $teamMember->id,
                    $teamMember->project->name,
                    $teamMember->employee->name,
                    $teamMember->role,
                    $teamMember->responsibilities,
                    $teamMember->start_date ? $teamMember->start_date->format('d/m/Y') : '',
                    $teamMember->end_date ? $teamMember->end_date->format('d/m/Y') : '',
                    $teamMember->is_active ? 'Oui' : 'Non',
                    $teamMember->created_at->format('d/m/Y H:i'),
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Get project teams for API consumption.
     */
    public function apiIndex(Request $request)
    {
        $query = ProjectTeam::with(['project', 'employee']);

        if ($request->filled('project_id')) {
            $query->where('project_id', $request->project_id);
        }

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $projectTeams = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $projectTeams
        ]);
    }
}
