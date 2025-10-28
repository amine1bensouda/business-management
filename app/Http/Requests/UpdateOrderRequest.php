<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return auth()->check() && auth()->user()->hasPermission('edit_orders');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'client_id' => 'required|exists:clients,id',
            'order_date' => 'required|date',
            'delivery_date' => 'required|date|after:order_date',
            'status' => 'required|in:pending,in_progress,completed,cancelled',
            'notes' => 'nullable|string|max:1000',
            'shipping_address' => 'nullable|string|max:500',
            'billing_address' => 'nullable|string|max:500',
            'vat_rate' => 'nullable|numeric|min:0|max:100',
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
            'client_id.required' => 'Le client est obligatoire.',
            'client_id.exists' => 'Le client sélectionné n\'existe pas.',
            'order_date.required' => 'La date de commande est obligatoire.',
            'order_date.date' => 'La date de commande doit être une date valide.',
            'delivery_date.required' => 'La date de livraison est obligatoire.',
            'delivery_date.date' => 'La date de livraison doit être une date valide.',
            'delivery_date.after' => 'La date de livraison doit être postérieure à la date de commande.',
            'status.required' => 'Le statut est obligatoire.',
            'status.in' => 'Le statut doit être : en attente, en cours, terminée ou annulée.',
            'notes.max' => 'Les notes ne peuvent pas dépasser 1000 caractères.',
            'shipping_address.max' => 'L\'adresse de livraison ne peut pas dépasser 500 caractères.',
            'billing_address.max' => 'L\'adresse de facturation ne peut pas dépasser 500 caractères.',
            'vat_rate.numeric' => 'Le taux de TVA doit être un nombre.',
            'vat_rate.min' => 'Le taux de TVA ne peut pas être négatif.',
            'vat_rate.max' => 'Le taux de TVA ne peut pas dépasser 100%.',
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




