<?php

if (!function_exists('money')) {
    /**
     * Format a number as currency
     *
     * @param float $amount
     * @param int $decimals
     * @return string
     */
    function money($amount, $decimals = 2)
    {
        $currency = config('app.currency', 'MAD');
        return number_format($amount, $decimals) . ' ' . $currency;
    }
}

if (!function_exists('format_price')) {
    /**
     * Format a price with currency
     *
     * @param float $price
     * @param int $decimals
     * @return string
     */
    function format_price($price, $decimals = 2)
    {
        return money($price, $decimals);
    }
}

if (!function_exists('format_cost')) {
    /**
     * Format a cost with currency
     *
     * @param float $cost
     * @param int $decimals
     * @return string
     */
    function format_cost($cost, $decimals = 2)
    {
        return money($cost, $decimals);
    }
}

if (!function_exists('generate_invoice_number')) {
    /**
     * Generate a unique invoice number
     *
     * @return string
     */
    function generate_invoice_number()
    {
        $year = date('Y');
        $count = \App\Models\Invoice::whereYear('created_at', $year)->count() + 1;
        return 'INV-' . $year . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
}

if (!function_exists('generate_quote_number')) {
    /**
     * Generate a unique quote number
     *
     * @return string
     */
    function generate_quote_number()
    {
        $year = date('Y');
        $count = \App\Models\Quote::whereYear('created_at', $year)->count() + 1;
        return 'QUO-' . $year . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
}

if (!function_exists('generate_order_number')) {
    /**
     * Generate a unique order number
     *
     * @return string
     */
    function generate_order_number()
    {
        $year = date('Y');
        $count = \App\Models\Order::whereYear('created_at', $year)->count() + 1;
        return 'ORD-' . $year . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
}

if (!function_exists('generate_delivery_number')) {
    /**
     * Generate a unique delivery number
     *
     * @return string
     */
    function generate_delivery_number()
    {
        $year = date('Y');
        $count = \App\Models\Delivery::whereYear('created_at', $year)->count() + 1;
        return 'DEL-' . $year . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
}

if (!function_exists('generate_payment_number')) {
    /**
     * Generate a unique payment number
     *
     * @return string
     */
    function generate_payment_number()
    {
        $year = date('Y');
        $count = \App\Models\Payment::whereYear('created_at', $year)->count() + 1;
        return 'PAY-' . $year . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
}

if (!function_exists('calculate_vat')) {
    /**
     * Calculate VAT amount
     *
     * @param float $amount
     * @param float $vatRate
     * @return float
     */
    function calculate_vat($amount, $vatRate)
    {
        return $amount * ($vatRate / 100);
    }
}

if (!function_exists('calculate_total_with_vat')) {
    /**
     * Calculate total amount with VAT
     *
     * @param float $amount
     * @param float $vatRate
     * @return float
     */
    function calculate_total_with_vat($amount, $vatRate)
    {
        return $amount + calculate_vat($amount, $vatRate);
    }
}

if (!function_exists('format_date')) {
    /**
     * Format a date
     *
     * @param mixed $date
     * @param string $format
     * @return string
     */
    function format_date($date, $format = 'd/m/Y')
    {
        if (!$date) return '';
        
        if (is_string($date)) {
            $date = \Carbon\Carbon::parse($date);
        }
        
        return $date->format($format);
    }
}

if (!function_exists('format_datetime')) {
    /**
     * Format a datetime
     *
     * @param mixed $datetime
     * @param string $format
     * @return string
     */
    function format_datetime($datetime, $format = 'd/m/Y H:i')
    {
        if (!$datetime) return '';
        
        if (is_string($datetime)) {
            $datetime = \Carbon\Carbon::parse($datetime);
        }
        
        return $datetime->format($format);
    }
}

if (!function_exists('get_status_label')) {
    /**
     * Get status label with color
     *
     * @param string $status
     * @param string $type
     * @return array
     */
    function get_status_label($status, $type = 'default')
    {
        $statusLabels = [
            'invoice' => [
                'draft' => ['label' => 'Brouillon', 'color' => 'secondary'],
                'sent' => ['label' => 'Envoyée', 'color' => 'warning'],
                'paid' => ['label' => 'Payée', 'color' => 'success'],
                'overdue' => ['label' => 'En retard', 'color' => 'danger'],
                'cancelled' => ['label' => 'Annulée', 'color' => 'dark'],
            ],
            'quote' => [
                'draft' => ['label' => 'Brouillon', 'color' => 'secondary'],
                'sent' => ['label' => 'Envoyé', 'color' => 'warning'],
                'accepted' => ['label' => 'Accepté', 'color' => 'success'],
                'rejected' => ['label' => 'Rejeté', 'color' => 'danger'],
                'expired' => ['label' => 'Expiré', 'color' => 'dark'],
            ],
            'order' => [
                'pending' => ['label' => 'En attente', 'color' => 'warning'],
                'in_progress' => ['label' => 'En cours', 'color' => 'info'],
                'completed' => ['label' => 'Terminé', 'color' => 'success'],
                'cancelled' => ['label' => 'Annulé', 'color' => 'danger'],
            ],
            'delivery' => [
                'pending' => ['label' => 'En attente', 'color' => 'warning'],
                'in_transit' => ['label' => 'En transit', 'color' => 'info'],
                'delivered' => ['label' => 'Livré', 'color' => 'success'],
                'failed' => ['label' => 'Échec', 'color' => 'danger'],
                'returned' => ['label' => 'Retourné', 'color' => 'secondary'],
            ],
            'project' => [
                'planning' => ['label' => 'Planification', 'color' => 'info'],
                'in_progress' => ['label' => 'En cours', 'color' => 'primary'],
                'on_hold' => ['label' => 'En attente', 'color' => 'warning'],
                'completed' => ['label' => 'Terminé', 'color' => 'success'],
                'cancelled' => ['label' => 'Annulé', 'color' => 'danger'],
            ],
            'employee' => [
                'active' => ['label' => 'Actif', 'color' => 'success'],
                'inactive' => ['label' => 'Inactif', 'color' => 'warning'],
                'terminated' => ['label' => 'Terminé', 'color' => 'danger'],
            ],
            'product' => [
                'active' => ['label' => 'Actif', 'color' => 'success'],
                'inactive' => ['label' => 'Inactif', 'color' => 'secondary'],
            ],
        ];

        if (isset($statusLabels[$type][$status])) {
            return $statusLabels[$type][$status];
        }

        return ['label' => ucfirst($status), 'color' => 'secondary'];
    }
}

if (!function_exists('get_priority_label')) {
    /**
     * Get priority label with color
     *
     * @param string $priority
     * @return array
     */
    function get_priority_label($priority)
    {
        $priorityLabels = [
            'low' => ['label' => 'Faible', 'color' => 'success'],
            'medium' => ['label' => 'Moyen', 'color' => 'warning'],
            'high' => ['label' => 'Élevé', 'color' => 'danger'],
            'urgent' => ['label' => 'Urgent', 'color' => 'dark'],
        ];

        return $priorityLabels[$priority] ?? ['label' => ucfirst($priority), 'color' => 'secondary'];
    }
}

if (!function_exists('get_payment_method_label')) {
    /**
     * Get payment method label
     *
     * @param string $method
     * @return string
     */
    function get_payment_method_label($method)
    {
        $methods = [
            'cash' => 'Espèces',
            'bank_transfer' => 'Virement bancaire',
            'check' => 'Chèque',
            'credit_card' => 'Carte de crédit',
            'other' => 'Autre',
        ];

        return $methods[$method] ?? ucfirst($method);
    }
}

if (!function_exists('get_employment_type_label')) {
    /**
     * Get employment type label
     *
     * @param string $type
     * @return string
     */
    function get_employment_type_label($type)
    {
        $types = [
            'full_time' => 'Temps plein',
            'part_time' => 'Temps partiel',
            'contract' => 'Contrat',
            'intern' => 'Stagiaire',
        ];

        return $types[$type] ?? ucfirst($type);
    }
}

if (!function_exists('calculate_age')) {
    /**
     * Calculate age from birth date
     *
     * @param mixed $birthDate
     * @return int|null
     */
    function calculate_age($birthDate)
    {
        if (!$birthDate) return null;
        
        if (is_string($birthDate)) {
            $birthDate = \Carbon\Carbon::parse($birthDate);
        }
        
        return $birthDate->age;
    }
}

if (!function_exists('get_file_size')) {
    /**
     * Get human readable file size
     *
     * @param int $bytes
     * @return string
     */
    function get_file_size($bytes)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }
}

if (!function_exists('generate_barcode')) {
    /**
     * Generate EAN-13 barcode
     *
     * @param int $id
     * @return string
     */
    function generate_barcode($id)
    {
        $barcode = str_pad($id, 12, '0', STR_PAD_LEFT);
        $barcode = '2' . $barcode; // Préfixe pour identifier nos produits
        
        // Calculer la clé de contrôle EAN-13
        $sum = 0;
        for ($i = 0; $i < 12; $i++) {
            $sum += intval($barcode[$i]) * (($i % 2 == 0) ? 1 : 3);
        }
        $checkDigit = (10 - ($sum % 10)) % 10;
        
        return $barcode . $checkDigit;
    }
}

if (!function_exists('slugify')) {
    /**
     * Create a URL-friendly slug
     *
     * @param string $text
     * @return string
     */
    function slugify($text)
    {
        return \Illuminate\Support\Str::slug($text);
    }
}

if (!function_exists('truncate_text')) {
    /**
     * Truncate text to specified length
     *
     * @param string $text
     * @param int $length
     * @param string $suffix
     * @return string
     */
    function truncate_text($text, $length = 100, $suffix = '...')
    {
        if (strlen($text) <= $length) {
            return $text;
        }
        
        return substr($text, 0, $length) . $suffix;
    }
}

if (!function_exists('is_overdue')) {
    /**
     * Check if a date is overdue
     *
     * @param mixed $date
     * @return bool
     */
    function is_overdue($date)
    {
        if (!$date) return false;
        
        if (is_string($date)) {
            $date = \Carbon\Carbon::parse($date);
        }
        
        return $date->isPast();
    }
}

if (!function_exists('get_days_until')) {
    /**
     * Get days until a date
     *
     * @param mixed $date
     * @return int
     */
    function get_days_until($date)
    {
        if (!$date) return 0;
        
        if (is_string($date)) {
            $date = \Carbon\Carbon::parse($date);
        }
        
        return $date->diffInDays(now(), false);
    }
}