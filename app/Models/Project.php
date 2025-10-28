<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'project_code', 'client_id', 'manager_id',
        'start_date', 'deadline', 'budget', 'status', 'priority', 'notes'
    ];

    protected $casts = [
        'start_date' => 'date',
        'deadline' => 'date',
        'budget' => 'decimal:2',
    ];

    // Relations
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function manager()
    {
        return $this->belongsTo(Employee::class, 'manager_id');
    }

    public function team()
    {
        return $this->hasMany(ProjectTeam::class);
    }

    public function tasks()
    {
        return $this->hasMany(ProjectTask::class);
    }

    public function attachments()
    {
        return $this->hasMany(ProjectAttachment::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->whereIn('status', ['planning', 'in_progress']);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeOverdue($query)
    {
        return $query->where('deadline', '<', now())
            ->whereNotIn('status', ['completed', 'cancelled']);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByPriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    public function scopeByClient($query, $clientId)
    {
        return $query->where('client_id', $clientId);
    }

    public function scopeByManager($query, $managerId)
    {
        return $query->where('manager_id', $managerId);
    }

    // Accessors
    public function getStatusBadgeAttribute()
    {
        $badges = [
            'planning' => 'secondary',
            'in_progress' => 'primary',
            'on_hold' => 'warning',
            'completed' => 'success',
            'cancelled' => 'danger'
        ];

        return $badges[$this->status] ?? 'secondary';
    }

    public function getPriorityBadgeAttribute()
    {
        $badges = [
            'low' => 'success',
            'medium' => 'warning',
            'high' => 'danger',
            'urgent' => 'dark'
        ];

        return $badges[$this->priority] ?? 'secondary';
    }

    public function getStatusTextAttribute()
    {
        $labels = [
            'planning' => 'Planification',
            'in_progress' => 'En cours',
            'on_hold' => 'En attente',
            'completed' => 'Terminé',
            'cancelled' => 'Annulé'
        ];

        return $labels[$this->status] ?? $this->status;
    }

    public function getPriorityTextAttribute()
    {
        $labels = [
            'low' => 'Faible',
            'medium' => 'Moyenne',
            'high' => 'Élevée',
            'urgent' => 'Urgente'
        ];

        return $labels[$this->priority] ?? $this->priority;
    }

    public function getIsOverdueAttribute()
    {
        return $this->deadline < now() && !in_array($this->status, ['completed', 'cancelled']);
    }

    public function getDaysRemainingAttribute()
    {
        if ($this->is_overdue) {
            return -$this->deadline->diffInDays(now());
        }
        
        return $this->deadline->diffInDays(now());
    }

    public function getProgressPercentageAttribute()
    {
        $totalTasks = $this->tasks()->count();
        if ($totalTasks === 0) {
            return 0;
        }
        
        $completedTasks = $this->tasks()->where('status', 'completed')->count();
        return round(($completedTasks / $totalTasks) * 100, 2);
    }

    public function getFormattedBudgetAttribute()
    {
        return $this->budget ? money($this->budget) : 'Non défini';
    }

    public function getDurationAttribute()
    {
        return $this->start_date->diffInDays($this->deadline);
    }

    public function getTeamMembersCountAttribute()
    {
        return $this->team()->count();
    }

    public function getTasksCountAttribute()
    {
        return $this->tasks()->count();
    }

    public function getCompletedTasksCountAttribute()
    {
        return $this->tasks()->where('status', 'completed')->count();
    }

    // Methods
    public function isActive()
    {
        return in_array($this->status, ['planning', 'in_progress']);
    }

    public function isCompleted()
    {
        return $this->status === 'completed';
    }

    public function isCancelled()
    {
        return $this->status === 'cancelled';
    }

    public function canBeDeleted()
    {
        return $this->status === 'cancelled' || $this->tasks()->count() === 0;
    }

    public function getTeamMembers()
    {
        return $this->team()->with('employee')->get();
    }

    public function addTeamMember($employeeId, $role = null)
    {
        if (!$this->team()->where('employee_id', $employeeId)->exists()) {
            return $this->team()->create([
                'employee_id' => $employeeId,
                'role' => $role,
                'joined_at' => now(),
            ]);
        }
        
        return null;
    }

    public function removeTeamMember($employeeId)
    {
        return $this->team()->where('employee_id', $employeeId)->delete();
    }

    public function getAttachments()
    {
        return $this->attachments()->orderBy('created_at', 'desc')->get();
    }

    public function addAttachment($file, $description = null)
    {
        $filename = Str::slug($this->name) . '_' . time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('projects/' . $this->id, $filename, 'public');
        
        return $this->attachments()->create([
            'filename' => $file->getClientOriginalName(),
            'path' => $path,
            'size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'description' => $description,
        ]);
    }

    public function getUpcomingDeadlines($days = 7)
    {
        return static::where('deadline', '<=', now()->addDays($days))
            ->where('deadline', '>=', now())
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->orderBy('deadline')
            ->get();
    }

    public static function getOverdueProjects()
    {
        return static::overdue()->orderBy('deadline')->get();
    }

    public static function getProjectStatistics()
    {
        return [
            'total' => static::count(),
            'active' => static::active()->count(),
            'completed' => static::completed()->count(),
            'overdue' => static::overdue()->count(),
            'by_status' => static::selectRaw('status, count(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status'),
            'by_priority' => static::selectRaw('priority, count(*) as count')
                ->groupBy('priority')
                ->pluck('count', 'priority'),
        ];
    }
}

