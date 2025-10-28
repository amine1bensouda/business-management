<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDeliveryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return auth()->check() && auth()->user()->hasPermission('edit_deliveries');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'order_id' => 'nullable|exists:orders,id',
            'client_id' => 'required|exists:clients,id',
            'employee_id' => 'nullable|exists:employees,id',
            'delivery_date' => 'required|date',
            'status' => 'required|in:pending,in_transit,delivered,failed',
            'tracking_number' => 'nullable|string|max:100',
            'carrier' => 'nullable|string|max:100',
            'shipping_address' => 'nullable|string|max:500',
            'notes' => 'nullable|string|max:1000',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'nullable|numeric|min:0',
            'items.*.description' => 'nullable|string|max:255',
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
            'order_id.exists' => 'La commande sélectionnée n\'existe pas.',
            'client_id.required' => 'Le client est obligatoire.',
            'client_id.exists' => 'Le client sélectionné n\'existe pas.',
            'employee_id.exists' => 'L\'employé sélectionné n\'existe pas.',
            'delivery_date.required' => 'La date de livraison est obligatoire.',
            'delivery_date.date' => 'La date de livraison doit être une date valide.',
            'status.required' => 'Le statut est obligatoire.',
            'status.in' => 'Le statut doit être : en attente, en transit, livrée ou échouée.',
            'tracking_number.max' => 'Le numéro de suivi ne peut pas dépasser 100 caractères.',
            'carrier.max' => 'Le transporteur ne peut pas dépasser 100 caractères.',
            'shipping_address.max' => 'L\'adresse de livraison ne peut pas dépasser 500 caractères.',
            'notes.max' => 'Les notes ne peuvent pas dépasser 1000 caractères.',
            'items.required' => 'Au moins un article est obligatoire.',
            'items.array' => 'Les articles doivent être sous forme de tableau.',
            'items.min' => 'Au moins un article est obligatoire.',
            'items.*.product_id.required' => 'Le produit est obligatoire pour chaque article.',
            'items.*.product_id.exists' => 'Le produit sélectionné n\'existe pas.',
            'items.*.quantity.required' => 'La quantité est obligatoire.',
            'items.*.quantity.integer' => 'La quantité doit être un nombre entier.',
            'items.*.quantity.min' => 'La quantité doit être d\'au moins 1.',
            'items.*.unit_price.numeric' => 'Le prix unitaire doit être un nombre.',
            'items.*.unit_price.min' => 'Le prix unitaire ne peut pas être négatif.',
            'items.*.description.max' => 'La description ne peut pas dépasser 255 caractères.',
        ];
    }
}







