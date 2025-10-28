<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProjectTeam;
use App\Models\Project;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class ProjectTeamController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('permission.soft:manage_projects');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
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

        // Pagination
        $perPage = $request->get('per_page', 20);
        $projectTeams = $query->orderBy('created_at', 'desc')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $projectTeams
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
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
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Check if employee is already assigned to this project
            $existingAssignment = ProjectTeam::where('project_id', $request->project_id)
                ->where('employee_id', $request->employee_id)
                ->first();

            if ($existingAssignment) {
                return response()->json([
                    'success' => false,
                    'message' => 'This employee is already assigned to this project'
                ], 422);
            }

            $projectTeam = ProjectTeam::create([
                'project_id' => $request->project_id,
                'employee_id' => $request->employee_id,
                'role' => $request->role,
                'responsibilities' => $request->responsibilities,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'is_active' => $request->boolean('is_active', true),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Project team member added successfully',
                'data' => $projectTeam->load(['project', 'employee'])
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error adding project team member: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(ProjectTeam $projectTeam): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $projectTeam->load(['project', 'employee'])
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ProjectTeam $projectTeam): JsonResponse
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
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Check if employee is already assigned to this project (excluding current record)
            $existingAssignment = ProjectTeam::where('project_id', $request->project_id)
                ->where('employee_id', $request->employee_id)
                ->where('id', '!=', $projectTeam->id)
                ->first();

            if ($existingAssignment) {
                return response()->json([
                    'success' => false,
                    'message' => 'This employee is already assigned to this project'
                ], 422);
            }

            $projectTeam->update([
                'project_id' => $request->project_id,
                'employee_id' => $request->employee_id,
                'role' => $request->role,
                'responsibilities' => $request->responsibilities,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'is_active' => $request->boolean('is_active', $projectTeam->is_active),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Project team member updated successfully',
                'data' => $projectTeam->fresh(['project', 'employee'])
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating project team member: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProjectTeam $projectTeam): JsonResponse
    {
        try {
            $projectTeam->delete();

            return response()->json([
                'success' => true,
                'message' => 'Project team member removed successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error removing project team member: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle team member active status.
     */
    public function toggleStatus(ProjectTeam $projectTeam): JsonResponse
    {
        try {
            $projectTeam->update(['is_active' => !$projectTeam->is_active]);
            
            $status = $projectTeam->is_active ? 'activated' : 'deactivated';
            
            return response()->json([
                'success' => true,
                'message' => "Project team member {$status} successfully",
                'data' => $projectTeam
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error changing team member status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk actions on project teams.
     */
    public function bulkAction(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'action' => 'required|in:activate,deactivate,delete',
            'team_member_ids' => 'required|array|min:1',
            'team_member_ids.*' => 'exists:project_teams,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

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

            return response()->json([
                'success' => true,
                'message' => "Bulk action '{$action}' applied to {$count} team member(s) successfully"
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error performing bulk action: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get project teams by project.
     */
    public function byProject(Project $project): JsonResponse
    {
        $projectTeams = ProjectTeam::where('project_id', $project->id)
            ->with(['employee'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $projectTeams
        ]);
    }

    /**
     * Get project team statistics.
     */
    public function statistics(): JsonResponse
    {
        $stats = [
            'total_team_members' => ProjectTeam::count(),
            'active_team_members' => ProjectTeam::where('is_active', true)->count(),
            'inactive_team_members' => ProjectTeam::where('is_active', false)->count(),
            'by_role' => ProjectTeam::selectRaw('role, COUNT(*) as count')
                ->groupBy('role')
                ->pluck('count', 'role'),
            'by_project' => ProjectTeam::with('project')
                ->selectRaw('project_id, COUNT(*) as count')
                ->groupBy('project_id')
                ->get()
                ->map(function($item) {
                    return [
                        'project' => $item->project,
                        'count' => $item->count
                    ];
                }),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get active project teams.
     */
    public function active(): JsonResponse
    {
        $projectTeams = ProjectTeam::where('is_active', true)
            ->with(['project', 'employee'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $projectTeams
        ]);
    }
}
