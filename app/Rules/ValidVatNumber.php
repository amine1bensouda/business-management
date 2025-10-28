<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class ValidVatNumber implements Rule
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

        // Remove spaces and convert to uppercase
        $vatNumber = strtoupper(preg_replace('/\s+/', '', $value));
        
        // Basic format validation for EU VAT numbers
        $pattern = '/^[A-Z]{2}[0-9A-Z]{2,12}$/';
        
        if (!preg_match($pattern, $vatNumber)) {
            return false;
        }

        // Country-specific validation patterns
        $countryPatterns = [
            'FR' => '/^FR[0-9]{2}[0-9]{9}$/', // France
            'DE' => '/^DE[0-9]{9}$/', // Germany
            'IT' => '/^IT[0-9]{11}$/', // Italy
            'ES' => '/^ES[0-9A-Z][0-9]{7}[0-9A-Z]$/', // Spain
            'BE' => '/^BE[0-9]{10}$/', // Belgium
            'NL' => '/^NL[0-9]{9}B[0-9]{2}$/', // Netherlands
            'GB' => '/^GB([0-9]{9}([0-9]{3})?|[A-Z]{2}[0-9]{3})$/', // UK
        ];

        $countryCode = substr($vatNumber, 0, 2);
        
        if (isset($countryPatterns[$countryCode])) {
            return preg_match($countryPatterns[$countryCode], $vatNumber);
        }

        // For other countries, just check basic format
        return true;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'Le numéro de TVA n\'est pas valide.';
    }
}
