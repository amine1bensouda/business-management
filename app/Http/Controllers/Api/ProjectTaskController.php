<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProjectTask;
use App\Models\Project;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class ProjectTaskController extends Controller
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

        // Pagination
        $perPage = $request->get('per_page', 20);
        $projectTasks = $query->orderBy('created_at', 'desc')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $projectTasks
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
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
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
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

            return response()->json([
                'success' => true,
                'message' => 'Project task created successfully',
                'data' => $projectTask->load(['project', 'assignedTo', 'createdBy'])
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error creating project task: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(ProjectTask $projectTask): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $projectTask->load(['project', 'assignedTo', 'createdBy', 'comments'])
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ProjectTask $projectTask): JsonResponse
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
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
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

            return response()->json([
                'success' => true,
                'message' => 'Project task updated successfully',
                'data' => $projectTask->fresh(['project', 'assignedTo', 'createdBy'])
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating project task: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProjectTask $projectTask): JsonResponse
    {
        try {
            $projectTask->delete();

            return response()->json([
                'success' => true,
                'message' => 'Project task deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting project task: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Change task status.
     */
    public function changeStatus(Request $request, ProjectTask $projectTask): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,in_progress,completed,cancelled',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid status',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $projectTask->update(['status' => $request->status]);

            $statusLabels = [
                'pending' => 'Pending',
                'in_progress' => 'In Progress',
                'completed' => 'Completed',
                'cancelled' => 'Cancelled',
            ];

            return response()->json([
                'success' => true,
                'message' => "Task status changed to '{$statusLabels[$request->status]}' successfully",
                'data' => $projectTask
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error changing task status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Add comment to task.
     */
    public function addComment(Request $request, ProjectTask $projectTask): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'comment' => 'required|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Comment is required',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $comment = $projectTask->comments()->create([
                'comment' => $request->comment,
                'user_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Comment added successfully',
                'data' => $comment
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error adding comment: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk actions on project tasks.
     */
    public function bulkAction(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'action' => 'required|in:change_status,change_priority,assign,delete',
            'task_ids' => 'required|array|min:1',
            'task_ids.*' => 'exists:project_tasks,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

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

            return response()->json([
                'success' => true,
                'message' => "Bulk action '{$action}' applied to {$count} task(s) successfully"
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
     * Get project tasks by project.
     */
    public function byProject(Project $project): JsonResponse
    {
        $projectTasks = ProjectTask::where('project_id', $project->id)
            ->with(['assignedTo', 'createdBy'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $projectTasks
        ]);
    }

    /**
     * Get project task statistics.
     */
    public function statistics(): JsonResponse
    {
        $stats = [
            'total_tasks' => ProjectTask::count(),
            'pending_tasks' => ProjectTask::where('status', 'pending')->count(),
            'in_progress_tasks' => ProjectTask::where('status', 'in_progress')->count(),
            'completed_tasks' => ProjectTask::where('status', 'completed')->count(),
            'cancelled_tasks' => ProjectTask::where('status', 'cancelled')->count(),
            'by_priority' => ProjectTask::selectRaw('priority, COUNT(*) as count')
                ->groupBy('priority')
                ->pluck('count', 'priority'),
            'overdue_tasks' => ProjectTask::where('due_date', '<', now())
                ->where('status', '!=', 'completed')
                ->count(),
            'total_estimated_hours' => ProjectTask::sum('estimated_hours'),
            'total_actual_hours' => ProjectTask::sum('actual_hours'),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get active project tasks.
     */
    public function active(): JsonResponse
    {
        $projectTasks = ProjectTask::whereIn('status', ['pending', 'in_progress'])
            ->with(['project', 'assignedTo'])
            ->orderBy('due_date', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $projectTasks
        ]);
    }
}