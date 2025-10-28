<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return auth()->check() && auth()->user()->hasPermission('edit_products');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $productId = $this->route('product')->id;

        return [
            'name' => 'required|string|max:255|min:2',
            'description' => 'nullable|string|max:1000',
            'sku' => [
                'required',
                'string',
                'max:50',
                Rule::unique('products', 'sku')->ignore($productId)
            ],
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
            'name.min' => 'Le nom du produit doit contenir au moins 2 caractères.',
            'name.max' => 'Le nom du produit ne peut pas dépasser 255 caractères.',
            'sku.required' => 'Le SKU est obligatoire.',
            'sku.unique' => 'Ce SKU est déjà utilisé par un autre produit.',
            'sku.max' => 'Le SKU ne peut pas dépasser 50 caractères.',
            'price.required' => 'Le prix est obligatoire.',
            'price.numeric' => 'Le prix doit être un nombre.',
            'price.min' => 'Le prix doit être positif.',
            'price.max' => 'Le prix ne peut pas dépasser 999 999,99 €.',
            'cost_price.numeric' => 'Le prix de revient doit être un nombre.',
            'cost_price.min' => 'Le prix de revient doit être positif.',
            'stock_quantity.required' => 'La quantité en stock est obligatoire.',
            'stock_quantity.integer' => 'La quantité en stock doit être un nombre entier.',
            'stock_quantity.min' => 'La quantité en stock ne peut pas être négative.',
            'min_stock_level.required' => 'Le niveau de stock minimum est obligatoire.',
            'min_stock_level.integer' => 'Le niveau de stock minimum doit être un nombre entier.',
            'min_stock_level.min' => 'Le niveau de stock minimum ne peut pas être négatif.',
            'unit.required' => 'L\'unité est obligatoire.',
            'unit.max' => 'L\'unité ne peut pas dépasser 20 caractères.',
            'vat_rate.required' => 'Le taux de TVA est obligatoire.',
            'vat_rate.numeric' => 'Le taux de TVA doit être un nombre.',
            'vat_rate.min' => 'Le taux de TVA ne peut pas être négatif.',
            'vat_rate.max' => 'Le taux de TVA ne peut pas dépasser 100%.',
            'category.max' => 'La catégorie ne peut pas dépasser 100 caractères.',
            'image.image' => 'Le fichier doit être une image.',
            'image.mimes' => 'L\'image doit être au format JPEG, PNG, JPG ou GIF.',
            'image.max' => 'L\'image ne peut pas dépasser 2 Mo.',
        ];
    }
}
