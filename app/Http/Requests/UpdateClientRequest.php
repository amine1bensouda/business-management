<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateClientRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return auth()->check() && auth()->user()->hasPermission('edit_clients');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $clientId = $this->route('client')->id;
        
        return [
            'name' => 'required|string|max:255|min:2',
            'email' => 'nullable|email|unique:clients,email,' . $clientId . '|max:255',
            'phone' => 'nullable|string|max:20|regex:/^[0-9+\-\s\(\)]+$/',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:10|regex:/^[0-9]{5}$/',
            'country' => 'nullable|string|max:100',
            'siret' => 'nullable|string|max:14|regex:/^[0-9]{14}$/',
            'vat_number' => 'nullable|string|max:20|regex:/^[A-Z]{2}[0-9]{2}[A-Z0-9]{4}[0-9]{7}([A-Z0-9]{3})?$/',
            'type' => 'required|in:individual,company',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'name.required' => 'Le nom du client est obligatoire.',
            'name.min' => 'Le nom doit contenir au moins 2 caractères.',
            'email.email' => 'L\'adresse email doit être valide.',
            'email.unique' => 'Cette adresse email est déjà utilisée.',
            'phone.regex' => 'Le numéro de téléphone n\'est pas valide.',
            'postal_code.regex' => 'Le code postal doit contenir 5 chiffres.',
            'siret.regex' => 'Le SIRET doit contenir exactement 14 chiffres.',
            'vat_number.regex' => 'Le numéro de TVA n\'est pas valide.',
            'type.required' => 'Le type de client est obligatoire.',
            'type.in' => 'Le type doit être "particulier" ou "entreprise".',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'name' => 'nom',
            'email' => 'adresse email',
            'phone' => 'téléphone',
            'address' => 'adresse',
            'city' => 'ville',
            'postal_code' => 'code postal',
            'country' => 'pays',
            'siret' => 'SIRET',
            'vat_number' => 'numéro de TVA',
            'type' => 'type de client',
        ];
    }
}
