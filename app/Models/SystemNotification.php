<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SystemNotification extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'type',
        'title',
        'message',
        'data',
        'is_read',
        'user_id',
        'read_at',
        'priority',
        'category',
        'action_url',
        'expires_at',
    ];

    protected $casts = [
        'data' => 'array',
        'is_read' => 'boolean',
        'read_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    protected $dates = [
        'read_at',
        'expires_at',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    /**
     * Get the user that owns the notification.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope a query to only include unread notifications.
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    /**
     * Scope a query to only include read notifications.
     */
    public function scopeRead($query)
    {
        return $query->where('is_read', true);
    }

    /**
     * Scope a query to only include notifications by type.
     */
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope a query to only include notifications by category.
     */
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Scope a query to only include notifications by priority.
     */
    public function scopeByPriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    /**
     * Scope a query to only include active notifications (not expired).
     */
    public function scopeActive($query)
    {
        return $query->where(function($q) {
            $q->whereNull('expires_at')
              ->orWhere('expires_at', '>', now());
        });
    }

    /**
     * Scope a query to only include expired notifications.
     */
    public function scopeExpired($query)
    {
        return $query->where('expires_at', '<=', now());
    }

    /**
     * Mark the notification as read.
     */
    public function markAsRead()
    {
        $this->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
    }

    /**
     * Mark the notification as unread.
     */
    public function markAsUnread()
    {
        $this->update([
            'is_read' => false,
            'read_at' => null,
        ]);
    }

    /**
     * Check if the notification is expired.
     */
    public function isExpired()
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    /**
     * Get the notification priority label.
     */
    public function getPriorityLabelAttribute()
    {
        switch($this->priority) {
            case 'low':
                return 'Faible';
            case 'medium':
                return 'Moyenne';
            case 'high':
                return 'Élevée';
            case 'urgent':
                return 'Urgente';
            default:
                return 'Normale';
        }
    }

    /**
     * Get the notification priority color.
     */
    public function getPriorityColorAttribute()
    {
        switch($this->priority) {
            case 'low':
                return 'success';
            case 'medium':
                return 'warning';
            case 'high':
                return 'danger';
            case 'urgent':
                return 'danger';
            default:
                return 'info';
        }
    }

    /**
     * Get the notification type label.
     */
    public function getTypeLabelAttribute()
    {
        switch($this->type) {
            case 'stock_low':
                return 'Stock Bas';
            case 'invoice_overdue':
                return 'Facture en Retard';
            case 'order_pending':
                return 'Commande en Attente';
            case 'payment_received':
                return 'Paiement Reçu';
            case 'project_deadline':
                return 'Échéance de Projet';
            case 'system_alert':
                return 'Alerte Système';
            case 'user_action':
                return 'Action Utilisateur';
            case 'daily_report':
                return 'Rapport Quotidien';
            default:
                return 'Notification';
        }
    }

    /**
     * Get the notification category label.
     */
    public function getCategoryLabelAttribute()
    {
        switch($this->category) {
            case 'inventory':
                return 'Inventaire';
            case 'sales':
                return 'Ventes';
            case 'finance':
                return 'Finance';
            case 'project':
                return 'Projet';
            case 'system':
                return 'Système';
            case 'user':
                return 'Utilisateur';
            default:
                return 'Général';
        }
    }

    /**
     * Get the notification status label.
     */
    public function getStatusLabelAttribute()
    {
        if ($this->isExpired()) {
            return 'Expirée';
        }
        
        return $this->is_read ? 'Lue' : 'Non lue';
    }

    /**
     * Get the notification status color.
     */
    public function getStatusColorAttribute()
    {
        if ($this->isExpired()) {
            return 'secondary';
        }
        
        return $this->is_read ? 'success' : 'warning';
    }

    /**
     * Get the time since the notification was created.
     */
    public function getTimeAgoAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    /**
     * Get the time since the notification was read.
     */
    public function getReadTimeAgoAttribute()
    {
        return $this->read_at ? $this->read_at->diffForHumans() : null;
    }

    /**
     * Get the notification icon.
     */
    public function getIconAttribute()
    {
        switch($this->type) {
            case 'stock_low':
                return 'fas fa-exclamation-triangle';
            case 'invoice_overdue':
                return 'fas fa-file-invoice';
            case 'order_pending':
                return 'fas fa-shopping-cart';
            case 'payment_received':
                return 'fas fa-money-bill-wave';
            case 'project_deadline':
                return 'fas fa-calendar-alt';
            case 'system_alert':
                return 'fas fa-exclamation-circle';
            case 'user_action':
                return 'fas fa-user';
            case 'daily_report':
                return 'fas fa-chart-line';
            default:
                return 'fas fa-bell';
        }
    }

    /**
     * Get the notification badge color.
     */
    public function getBadgeColorAttribute()
    {
        switch($this->priority) {
            case 'low':
                return 'success';
            case 'medium':
                return 'warning';
            case 'high':
                return 'danger';
            case 'urgent':
                return 'danger';
            default:
                return 'primary';
        }
    }

    /**
     * Get the notification action button text.
     */
    public function getActionButtonTextAttribute()
    {
        switch($this->type) {
            case 'stock_low':
                return 'Voir le Stock';
            case 'invoice_overdue':
                return 'Voir la Facture';
            case 'order_pending':
                return 'Voir la Commande';
            case 'payment_received':
                return 'Voir le Paiement';
            case 'project_deadline':
                return 'Voir le Projet';
            case 'system_alert':
                return 'Voir les Détails';
            case 'user_action':
                return 'Voir l\'Action';
            case 'daily_report':
                return 'Voir le Rapport';
            default:
                return 'Voir';
        }
    }

    /**
     * Get the notification action button color.
     */
    public function getActionButtonColorAttribute()
    {
        switch($this->priority) {
            case 'low':
                return 'outline-success';
            case 'medium':
                return 'outline-warning';
            case 'high':
                return 'outline-danger';
            case 'urgent':
                return 'outline-danger';
            default:
                return 'outline-primary';
        }
    }

    /**
     * Get the notification action button icon.
     */
    public function getActionButtonIconAttribute()
    {
        switch($this->type) {
            case 'stock_low':
                return 'fas fa-boxes';
            case 'invoice_overdue':
                return 'fas fa-file-invoice';
            case 'order_pending':
                return 'fas fa-shopping-cart';
            case 'payment_received':
                return 'fas fa-money-bill-wave';
            case 'project_deadline':
                return 'fas fa-calendar-alt';
            case 'system_alert':
                return 'fas fa-exclamation-circle';
            case 'user_action':
                return 'fas fa-user';
            case 'daily_report':
                return 'fas fa-chart-line';
            default:
                return 'fas fa-eye';
        }
    }

    /**
     * Get the notification action button URL.
     */
    public function getActionButtonUrlAttribute()
    {
        if ($this->action_url) {
            return $this->action_url;
        }

        switch($this->type) {
            case 'stock_low':
                return route('products.index');
            case 'invoice_overdue':
                return route('invoices.index');
            case 'order_pending':
                return route('orders.index');
            case 'payment_received':
                return route('payments.index');
            case 'project_deadline':
                return route('projects.index');
            case 'system_alert':
                return route('dashboard');
            case 'user_action':
                return route('dashboard');
            case 'daily_report':
                return route('reports.index');
            default:
                return route('dashboard');
        }
    }

    /**
     * Get the notification action button target.
     */
    public function getActionButtonTargetAttribute()
    {
        return $this->action_url ? '_blank' : '_self';
    }

    /**
     * Get the notification action button class.
     */
    public function getActionButtonClassAttribute()
    {
        return "btn btn-sm {$this->action_button_color}";
    }

    /**
     * Get the notification action button attributes.
     */
    public function getActionButtonAttributesAttribute()
    {
        return [
            'class' => $this->action_button_class,
            'href' => $this->action_button_url,
            'target' => $this->action_button_target,
            'title' => $this->action_button_text,
        ];
    }

    /**
     * Get the notification action button HTML.
     */
    public function getActionButtonHtmlAttribute()
    {
        $attributes = $this->action_button_attributes;
        $attributesString = '';
        
        foreach ($attributes as $key => $value) {
            $attributesString .= " {$key}=\"{$value}\"";
        }
        
        return "<a{$attributesString}>
                    <i class=\"{$this->action_button_icon}\"></i>
                    {$this->action_button_text}
                </a>";
    }

    /**
     * Get the notification card class.
     */
    public function getCardClassAttribute()
    {
        $baseClass = 'card';
        $priorityClass = "border-{$this->priority_color}";
        $statusClass = $this->is_read ? 'opacity-75' : '';
        
        return trim("{$baseClass} {$priorityClass} {$statusClass}");
    }

    /**
     * Get the notification card header class.
     */
    public function getCardHeaderClassAttribute()
    {
        return "card-header bg-{$this->priority_color} text-white";
    }

    /**
     * Get the notification card body class.
     */
    public function getCardBodyClassAttribute()
    {
        return 'card-body';
    }

    /**
     * Get the notification card footer class.
     */
    public function getCardFooterClassAttribute()
    {
        return 'card-footer';
    }

    /**
     * Get the notification card HTML.
     */
    public function getCardHtmlAttribute()
    {
        return "<div class=\"{$this->card_class}\">
                    <div class=\"{$this->card_header_class}\">
                        <h6 class=\"mb-0\">
                            <i class=\"{$this->icon}\"></i>
                            {$this->title}
                        </h6>
                    </div>
                    <div class=\"{$this->card_body_class}\">
                        <p class=\"card-text\">{$this->message}</p>
                        <small class=\"text-muted\">{$this->time_ago}</small>
                    </div>
                    <div class=\"{$this->card_footer_class}\">
                        {$this->action_button_html}
                    </div>
                </div>";
    }

    /**
     * Get the notification list item class.
     */
    public function getListItemClassAttribute()
    {
        $baseClass = 'list-group-item';
        $priorityClass = "list-group-item-{$this->priority_color}";
        $statusClass = $this->is_read ? 'opacity-75' : '';
        
        return trim("{$baseClass} {$priorityClass} {$statusClass}");
    }

    /**
     * Get the notification list item HTML.
     */
    public function getListItemHtmlAttribute()
    {
        return "<div class=\"{$this->list_item_class}\">
                    <div class=\"d-flex w-100 justify-content-between\">
                        <h6 class=\"mb-1\">
                            <i class=\"{$this->icon}\"></i>
                            {$this->title}
                        </h6>
                        <small>{$this->time_ago}</small>
                    </div>
                    <p class=\"mb-1\">{$this->message}</p>
                    <small>{$this->action_button_html}</small>
                </div>";
    }

    /**
     * Get the notification dropdown item class.
     */
    public function getDropdownItemClassAttribute()
    {
        $baseClass = 'dropdown-item';
        $priorityClass = "text-{$this->priority_color}";
        $statusClass = $this->is_read ? 'opacity-75' : '';
        
        return trim("{$baseClass} {$priorityClass} {$statusClass}");
    }

    /**
     * Get the notification dropdown item HTML.
     */
    public function getDropdownItemHtmlAttribute()
    {
        return "<a class=\"{$this->dropdown_item_class}\" href=\"{$this->action_button_url}\">
                    <div class=\"d-flex w-100 justify-content-between\">
                        <div>
                            <i class=\"{$this->icon}\"></i>
                            <strong>{$this->title}</strong>
                        </div>
                        <small>{$this->time_ago}</small>
                    </div>
                    <div class=\"text-muted\">{$this->message}</div>
                </a>";
    }

    /**
     * Get the notification badge HTML.
     */
    public function getBadgeHtmlAttribute()
    {
        return "<span class=\"badge badge-{$this->badge_color}\">{$this->priority_label}</span>";
    }

    /**
     * Get the notification status badge HTML.
     */
    public function getStatusBadgeHtmlAttribute()
    {
        return "<span class=\"badge badge-{$this->status_color}\">{$this->status_label}</span>";
    }

    /**
     * Get the notification category badge HTML.
     */
    public function getCategoryBadgeHtmlAttribute()
    {
        return "<span class=\"badge badge-info\">{$this->category_label}</span>";
    }

    /**
     * Get the notification type badge HTML.
     */
    public function getTypeBadgeHtmlAttribute()
    {
        return "<span class=\"badge badge-secondary\">{$this->type_label}</span>";
    }

    /**
     * Get the notification priority badge HTML.
     */
    public function getPriorityBadgeHtmlAttribute()
    {
        return "<span class=\"badge badge-{$this->priority_color}\">{$this->priority_label}</span>";
    }

    /**
     * Get the notification all badges HTML.
     */
    public function getAllBadgesHtmlAttribute()
    {
        return "{$this->priority_badge_html} {$this->category_badge_html} {$this->type_badge_html} {$this->status_badge_html}";
    }

    /**
     * Get the notification summary.
     */
    public function getSummaryAttribute()
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'title' => $this->title,
            'message' => $this->message,
            'priority' => $this->priority,
            'category' => $this->category,
            'is_read' => $this->is_read,
            'read_at' => $this->read_at,
            'created_at' => $this->created_at,
            'expires_at' => $this->expires_at,
            'action_url' => $this->action_url,
            'icon' => $this->icon,
            'badge_color' => $this->badge_color,
            'status_label' => $this->status_label,
            'time_ago' => $this->time_ago,
        ];
    }

    /**
     * Get the notification details.
     */
    public function getDetailsAttribute()
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'title' => $this->title,
            'message' => $this->message,
            'data' => $this->data,
            'priority' => $this->priority,
            'category' => $this->category,
            'is_read' => $this->is_read,
            'read_at' => $this->read_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'expires_at' => $this->expires_at,
            'action_url' => $this->action_url,
            'user_id' => $this->user_id,
            'icon' => $this->icon,
            'badge_color' => $this->badge_color,
            'status_label' => $this->status_label,
            'time_ago' => $this->time_ago,
            'read_time_ago' => $this->read_time_ago,
            'is_expired' => $this->isExpired(),
        ];
    }

    /**
     * Get the notification for API response.
     */
    public function getApiResponseAttribute()
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'title' => $this->title,
            'message' => $this->message,
            'data' => $this->data,
            'priority' => $this->priority,
            'category' => $this->category,
            'is_read' => $this->is_read,
            'read_at' => $this->read_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'expires_at' => $this->expires_at,
            'action_url' => $this->action_url,
            'user_id' => $this->user_id,
            'icon' => $this->icon,
            'badge_color' => $this->badge_color,
            'status_label' => $this->status_label,
            'time_ago' => $this->time_ago,
            'read_time_ago' => $this->read_time_ago,
            'is_expired' => $this->isExpired(),
            'summary' => $this->summary,
            'details' => $this->details,
        ];
    }
}
