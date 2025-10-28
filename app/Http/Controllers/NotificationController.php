<?php

namespace App\Http\Controllers;

use App\Models\SystemNotification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission.soft:manage_notifications');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = SystemNotification::with(['user']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%");
            });
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by status
        if ($request->filled('is_read')) {
            $query->where('is_read', $request->boolean('is_read'));
        }

        // Filter by user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Pagination
        $perPage = $request->get('per_page', 20);
        $notifications = $query->orderBy('created_at', 'desc')->paginate($perPage);

        // Get filter options
        $users = User::orderBy('name')->get();

        return view('notifications.index', compact('notifications', 'users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::orderBy('name')->get();
        
        return view('notifications.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'title' => 'required|string|max:200',
            'message' => 'required|string|max:1000',
            'type' => 'required|in:info,warning,error,success',
            'priority' => 'required|in:low,medium,high,urgent',
            'is_read' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            SystemNotification::create([
                'user_id' => $request->user_id,
                'title' => $request->title,
                'message' => $request->message,
                'type' => $request->type,
                'priority' => $request->priority,
                'is_read' => $request->boolean('is_read', false),
            ]);

            return redirect()->route('notifications.index')
                ->with('success', 'Notification créée avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la création de la notification: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(SystemNotification $notification)
    {
        return view('notifications.show', compact('notification'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SystemNotification $notification)
    {
        $users = User::orderBy('name')->get();
        
        return view('notifications.edit', compact('notification', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SystemNotification $notification)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'title' => 'required|string|max:200',
            'message' => 'required|string|max:1000',
            'type' => 'required|in:info,warning,error,success',
            'priority' => 'required|in:low,medium,high,urgent',
            'is_read' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $notification->update([
                'user_id' => $request->user_id,
                'title' => $request->title,
                'message' => $request->message,
                'type' => $request->type,
                'priority' => $request->priority,
                'is_read' => $request->boolean('is_read', $notification->is_read),
            ]);

            return redirect()->route('notifications.index')
                ->with('success', 'Notification mise à jour avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la mise à jour de la notification: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SystemNotification $notification)
    {
        try {
            $notification->delete();

            return redirect()->route('notifications.index')
                ->with('success', 'Notification supprimée avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression de la notification: ' . $e->getMessage());
        }
    }

    /**
     * Mark notification as read.
     */
    public function markAsRead(SystemNotification $notification)
    {
        try {
            $notification->update(['is_read' => true]);
            
            return redirect()->back()
                ->with('success', 'Notification marquée comme lue.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors du marquage de la notification: ' . $e->getMessage());
        }
    }

    /**
     * Mark notification as unread.
     */
    public function markAsUnread(SystemNotification $notification)
    {
        try {
            $notification->update(['is_read' => false]);
            
            return redirect()->back()
                ->with('success', 'Notification marquée comme non lue.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors du marquage de la notification: ' . $e->getMessage());
        }
    }

    /**
     * Bulk actions on notifications.
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:mark_read,mark_unread,delete',
            'notification_ids' => 'required|array|min:1',
            'notification_ids.*' => 'exists:system_notifications,id'
        ]);

        $notificationIds = $request->notification_ids;
        $action = $request->action;
        $count = 0;

        try {
            DB::beginTransaction();

            switch ($action) {
                case 'mark_read':
                    SystemNotification::whereIn('id', $notificationIds)->update(['is_read' => true]);
                    $count = count($notificationIds);
                    break;

                case 'mark_unread':
                    SystemNotification::whereIn('id', $notificationIds)->update(['is_read' => false]);
                    $count = count($notificationIds);
                    break;

                case 'delete':
                    SystemNotification::whereIn('id', $notificationIds)->delete();
                    $count = count($notificationIds);
                    break;
            }

            DB::commit();

            return redirect()->back()
                ->with('success', "Action '{$action}' appliquée à {$count} notification(s) avec succès.");

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'action en lot: ' . $e->getMessage());
        }
    }

    /**
     * Mark all notifications as read for current user.
     */
    public function markAllAsRead()
    {
        try {
            SystemNotification::where('user_id', auth()->id())
                ->where('is_read', false)
                ->update(['is_read' => true]);

            return redirect()->back()
                ->with('success', 'Toutes les notifications ont été marquées comme lues.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors du marquage des notifications: ' . $e->getMessage());
        }
    }

    /**
     * Get unread notifications count for current user.
     */
    public function unreadCount()
    {
        $count = SystemNotification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->count();

        return response()->json(['count' => $count]);
    }

    /**
     * Get recent notifications for current user.
     */
    public function recent()
    {
        $notifications = SystemNotification::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return response()->json($notifications);
    }

    /**
     * Export notifications.
     */
    public function export(Request $request)
    {
        $query = SystemNotification::with(['user']);

        // Apply filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('is_read')) {
            $query->where('is_read', $request->boolean('is_read'));
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $notifications = $query->orderBy('created_at', 'desc')->get();

        $filename = 'notifications_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($notifications) {
            $file = fopen('php://output', 'w');
            
            // Add CSV headers
            fputcsv($file, ['ID', 'Utilisateur', 'Titre', 'Message', 'Type', 'Priorité', 'Lu', 'Créé le']);
            
            // Add data rows
            foreach ($notifications as $notification) {
                fputcsv($file, [
                    $notification->id,
                    $notification->user ? $notification->user->name : '',
                    $notification->title,
                    $notification->message,
                    $notification->type,
                    $notification->priority,
                    $notification->is_read ? 'Oui' : 'Non',
                    $notification->created_at->format('d/m/Y H:i'),
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * API index for notifications.
     */
    public function apiIndex(Request $request)
    {
        $query = SystemNotification::with(['user']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%");
            });
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by status
        if ($request->filled('is_read')) {
            $query->where('is_read', $request->boolean('is_read'));
        }

        // Filter by user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Pagination
        $perPage = $request->get('per_page', 20);
        $notifications = $query->orderBy('created_at', 'desc')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $notifications
        ]);
    }
}