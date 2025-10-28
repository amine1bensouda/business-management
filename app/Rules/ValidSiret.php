<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class ValidSiret implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        if (empty($value)) {
            return true; // Nullable field
        }

        // Remove spaces and check length
        $siret = preg_replace('/\s+/', '', $value);
        
        if (strlen($siret) !== 14 || !ctype_digit($siret)) {
            return false;
        }

        // Luhn algorithm for SIRET validation
        $sum = 0;
        $alternate = false;
        
        for ($i = strlen($siret) - 1; $i >= 0; $i--) {
            $digit = intval($siret[$i]);
            
            if ($alternate) {
                $digit *= 2;
                if ($digit > 9) {
                    $digit = ($digit % 10) + 1;
                }
            }
            
            $sum += $digit;
            $alternate = !$alternate;
        }
        
        return ($sum % 10) === 0;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'Le numéro SIRET n\'est pas valide.';
    }
}
