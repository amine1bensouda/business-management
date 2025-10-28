<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Client;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('permission:view_projects')->only(['index', 'show']);
        $this->middleware('permission:create_projects')->only(['store']);
        $this->middleware('permission:edit_projects')->only(['update']);
        $this->middleware('permission:delete_projects')->only(['destroy']);
    }

    /**
     * Display a listing of projects
     */
    public function index(Request $request): JsonResponse
    {
        $query = Project::with(['client', 'manager', 'team.employee']);

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by client
        if ($request->has('client_id')) {
            $query->where('client_id', $request->client_id);
        }

        // Filter by manager
        if ($request->has('manager_id')) {
            $query->where('manager_id', $request->manager_id);
        }

        // Filter by priority
        if ($request->has('priority')) {
            $query->where('priority', $request->priority);
        }

        // Date range filter
        if ($request->has('date_from')) {
            $query->where('start_date', '>=', $request->date_from);
        }
        if ($request->has('date_to')) {
            $query->where('deadline', '<=', $request->date_to);
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('project_code', 'like', "%{$search}%");
            });
        }

        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $projects = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $projects
        ]);
    }

    /**
     * Store a newly created project
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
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
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->all();

        // Generate project code if not provided
        if (empty($data['project_code'])) {
            $data['project_code'] = 'PRJ-' . strtoupper(Str::random(6));
        }

        $project = Project::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Project created successfully',
            'data' => $project->load(['client', 'manager'])
        ], 201);
    }

    /**
     * Display the specified project
     */
    public function show(Project $project): JsonResponse
    {
        $project->load(['client', 'manager', 'attachments', 'tasks', 'team.employee']);

        // Project statistics
        $stats = [
            'total_tasks' => $project->tasks()->count(),
            'completed_tasks' => $project->tasks()->where('status', 'completed')->count(),
            'team_members' => $project->team()->count(),
            'progress_percentage' => $project->tasks()->count() > 0 
                ? round(($project->tasks()->where('status', 'completed')->count() / $project->tasks()->count()) * 100, 2)
                : 0,
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'project' => $project,
                'stats' => $stats
            ]
        ]);
    }

    /**
     * Update the specified project
     */
    public function update(Request $request, Project $project): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string|max:1000',
            'project_code' => 'nullable|string|max:50|unique:projects,project_code,' . $project->id,
            'client_id' => 'sometimes|exists:clients,id',
            'manager_id' => 'nullable|exists:employees,id',
            'start_date' => 'sometimes|date',
            'deadline' => 'sometimes|date',
            'budget' => 'nullable|numeric|min:0',
            'status' => 'sometimes|in:planning,in_progress,on_hold,completed,cancelled',
            'priority' => 'sometimes|in:low,medium,high,urgent',
            'notes' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $project->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Project updated successfully',
            'data' => $project->load(['client', 'manager'])
        ]);
    }

    /**
     * Remove the specified project
     */
    public function destroy(Project $project): JsonResponse
    {
        // Delete attachments
        foreach ($project->attachments as $attachment) {
            Storage::disk('public')->delete($attachment->path);
        }

        $project->delete();

        return response()->json([
            'success' => true,
            'message' => 'Project deleted successfully'
        ]);
    }

    /**
     * Change project status
     */
    public function changeStatus(Request $request, Project $project): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:planning,in_progress,on_hold,completed,cancelled'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $project->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => 'Project status updated successfully',
            'data' => $project
        ]);
    }

    /**
     * Add team member to project
     */
    public function addTeamMember(Request $request, Project $project): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'employee_id' => 'required|exists:employees,id',
            'role' => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Check if employee is already in the team
        if ($project->team()->where('employee_id', $request->employee_id)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Employee is already part of the project team'
            ], 422);
        }

        $teamMember = $project->team()->create([
            'employee_id' => $request->employee_id,
            'role' => $request->role,
            'joined_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Team member added successfully',
            'data' => $teamMember->load('employee')
        ], 201);
    }

    /**
     * Remove team member from project
     */
    public function removeTeamMember(Project $project, $teamMemberId): JsonResponse
    {
        $project->team()->where('id', $teamMemberId)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Team member removed successfully'
        ]);
    }

    /**
     * Get project statistics
     */
    public function statistics(): JsonResponse
    {
        $stats = [
            'total_projects' => Project::count(),
            'active_projects' => Project::whereIn('status', ['planning', 'in_progress'])->count(),
            'completed_projects' => Project::where('status', 'completed')->count(),
            'overdue_projects' => Project::where('deadline', '<', now())->whereNotIn('status', ['completed', 'cancelled'])->count(),
            'status_breakdown' => Project::selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->get(),
            'priority_breakdown' => Project::selectRaw('priority, COUNT(*) as count')
                ->groupBy('priority')
                ->get(),
            'monthly_stats' => Project::selectRaw('DATE_FORMAT(start_date, "%Y-%m") as month, COUNT(*) as count')
                ->where('start_date', '>=', now()->subMonths(12))
                ->groupBy('month')
                ->orderBy('month')
                ->get(),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get active projects for dashboard
     */
    public function active(): JsonResponse
    {
        $projects = Project::with(['client:id,name', 'manager:id,name'])
            ->whereIn('status', ['planning', 'in_progress'])
            ->orderBy('deadline')
            ->get(['id', 'name', 'project_code', 'client_id', 'manager_id', 'status', 'deadline', 'priority']);

        return response()->json([
            'success' => true,
            'data' => $projects
        ]);
    }
}
