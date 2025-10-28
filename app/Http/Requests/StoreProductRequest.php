<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return auth()->check() && auth()->user()->hasPermission('create_products');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|string|max:255|min:2',
            'description' => 'nullable|string|max:1000',
            'sku' => 'required|string|unique:products,sku|max:50',
            'price' => 'required|numeric|min:0|max:999999.99',
            'cost_price' => 'nullable|numeric|min:0|max:999999.99',
            'stock_quantity' => 'required|integer|min:0',
            'min_stock_level' => 'required|integer|min:0',
            'unit' => 'required|string|max:20',
            'vat_rate' => 'required|numeric|min:0|max:100',
            'category' => 'nullable|string|max:100',
            'is_active' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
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
            'name.required' => 'Le nom du produit est obligatoire.',
            'name.min' => 'Le nom doit contenir au moins 2 caractères.',
            'sku.required' => 'Le SKU est obligatoire.',
            'sku.unique' => 'Ce SKU est déjà utilisé.',
            'price.required' => 'Le prix est obligatoire.',
            'price.min' => 'Le prix doit être positif.',
            'price.max' => 'Le prix ne peut pas dépasser 999 999,99 €.',
            'cost_price.min' => 'Le prix de revient doit être positif.',
            'cost_price.max' => 'Le prix de revient ne peut pas dépasser 999 999,99 €.',
            'stock_quantity.required' => 'La quantité en stock est obligatoire.',
            'stock_quantity.min' => 'La quantité en stock ne peut pas être négative.',
            'min_stock_level.required' => 'Le seuil minimum de stock est obligatoire.',
            'min_stock_level.min' => 'Le seuil minimum ne peut pas être négatif.',
            'unit.required' => 'L\'unité est obligatoire.',
            'vat_rate.required' => 'Le taux de TVA est obligatoire.',
            'vat_rate.min' => 'Le taux de TVA ne peut pas être négatif.',
            'vat_rate.max' => 'Le taux de TVA ne peut pas dépasser 100%.',
            'image.image' => 'Le fichier doit être une image.',
            'image.mimes' => 'L\'image doit être au format JPEG, PNG, JPG ou GIF.',
            'image.max' => 'L\'image ne peut pas dépasser 2MB.',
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
            'name' => 'nom du produit',
            'description' => 'description',
            'sku' => 'SKU',
            'price' => 'prix',
            'cost_price' => 'prix de revient',
            'stock_quantity' => 'quantité en stock',
            'min_stock_level' => 'seuil minimum',
            'unit' => 'unité',
            'vat_rate' => 'taux de TVA',
            'category' => 'catégorie',
            'is_active' => 'statut actif',
            'image' => 'image',
        ];
    }
}
