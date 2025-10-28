<?php

namespace App\Traits;

use App\Models\ProductHistory;
use Illuminate\Support\Facades\Auth;

trait TracksProductHistory
{
    protected static function bootTracksProductHistory()
    {
        static::created(function ($model) {
            $model->recordHistory('created', null, null, 'Produit créé');
        });

        static::updated(function ($model) {
            $model->recordHistory('updated', $model->getOriginal(), $model->getChanges());
        });

        static::deleted(function ($model) {
            $model->recordHistory('deleted', $model->getAttributes(), null, 'Produit supprimé');
        });
    }

    public function recordHistory($action, $oldData = null, $newData = null, $description = null)
    {
        $changes = [];
        
        if ($oldData && $newData) {
            foreach ($newData as $field => $newValue) {
                if (isset($oldData[$field]) && $oldData[$field] != $newValue) {
                    $changes[] = [
                        'field' => $field,
                        'old_value' => $oldData[$field],
                        'new_value' => $newValue
                    ];
                }
            }
        }

        if (empty($changes) && !$description) {
            return;
        }

        foreach ($changes as $change) {
            ProductHistory::create([
                'product_id' => $this->id,
                'user_id' => Auth::id(),
                'action' => $action,
                'field' => $change['field'],
                'old_value' => $change['old_value'],
                'new_value' => $change['new_value'],
                'description' => $description ?: "Champ '{$change['field']}' modifié",
                'metadata' => [
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                ]
            ]);
        }

        // Enregistrer une entrée générale si pas de changements spécifiques
        if (empty($changes) && $description) {
            ProductHistory::create([
                'product_id' => $this->id,
                'user_id' => Auth::id(),
                'action' => $action,
                'description' => $description,
                'metadata' => [
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                ]
            ]);
        }
    }

    public function recordCustomHistory($action, $field = null, $oldValue = null, $newValue = null, $description = null)
    {
        ProductHistory::create([
            'product_id' => $this->id,
            'user_id' => Auth::id(),
            'action' => $action,
            'field' => $field,
            'old_value' => $oldValue,
            'new_value' => $newValue,
            'description' => $description,
            'metadata' => [
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]
        ]);
    }

    public function history()
    {
        return $this->hasMany(ProductHistory::class)->orderBy('created_at', 'desc');
    }
}






