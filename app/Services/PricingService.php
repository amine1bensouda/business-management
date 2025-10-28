<?php

namespace App\Services;

use App\Models\Product;
use App\Models\PricingRule;
use App\Models\Client;

class PricingService
{
    /**
     * Calculate the final price for a product with all applicable rules
     */
    public static function calculatePrice(Product $product, $quantity = 1, Client $client = null, $context = [])
    {
        $basePrice = $product->price;
        $totalPrice = $basePrice * $quantity;
        
        // Récupérer toutes les règles applicables
        $applicableRules = self::getApplicableRules($product, $quantity, $client, $context);
        
        $totalDiscount = 0;
        $appliedRules = [];
        
        foreach ($applicableRules as $rule) {
            $discount = $rule->calculateDiscount($product, $quantity, $client);
            if ($discount > 0) {
                $totalDiscount += $discount;
                $appliedRules[] = [
                    'rule' => $rule,
                    'discount' => $discount
                ];
            }
        }
        
        $finalPrice = max(0, $totalPrice - $totalDiscount);
        
        return [
            'base_price' => $basePrice,
            'total_price' => $totalPrice,
            'total_discount' => $totalDiscount,
            'final_price' => $finalPrice,
            'applied_rules' => $appliedRules,
            'discount_percentage' => $totalPrice > 0 ? ($totalDiscount / $totalPrice) * 100 : 0
        ];
    }

    /**
     * Get all applicable pricing rules for a product
     */
    public static function getApplicableRules(Product $product, $quantity = 1, Client $client = null, $context = [])
    {
        $query = PricingRule::active()->valid();
        
        // Règles générales (pas liées à des produits spécifiques)
        $generalRules = $query->whereDoesntHave('products')->get();
        
        // Règles spécifiques au produit
        $productRules = $query->whereHas('products', function($q) use ($product) {
            $q->where('product_id', $product->id);
        })->get();
        
        $allRules = $generalRules->merge($productRules);
        
        // Filtrer les règles applicables
        return $allRules->filter(function($rule) use ($product, $quantity, $client, $context) {
            return $rule->meetsConditions($product, $quantity, $client);
        });
    }

    /**
     * Calculate bulk pricing for multiple products
     */
    public static function calculateBulkPricing($items, Client $client = null)
    {
        $totalBasePrice = 0;
        $totalFinalPrice = 0;
        $totalDiscount = 0;
        $itemDetails = [];
        
        foreach ($items as $item) {
            $product = $item['product'];
            $quantity = $item['quantity'];
            
            $pricing = self::calculatePrice($product, $quantity, $client);
            
            $totalBasePrice += $pricing['total_price'];
            $totalFinalPrice += $pricing['final_price'];
            $totalDiscount += $pricing['total_discount'];
            
            $itemDetails[] = [
                'product' => $product,
                'quantity' => $quantity,
                'pricing' => $pricing
            ];
        }
        
        return [
            'total_base_price' => $totalBasePrice,
            'total_final_price' => $totalFinalPrice,
            'total_discount' => $totalDiscount,
            'items' => $itemDetails,
            'discount_percentage' => $totalBasePrice > 0 ? ($totalDiscount / $totalBasePrice) * 100 : 0
        ];
    }

    /**
     * Get the best price for a product (considering all rules)
     */
    public static function getBestPrice(Product $product, $quantity = 1, Client $client = null)
    {
        $pricing = self::calculatePrice($product, $quantity, $client);
        return $pricing['final_price'];
    }

    /**
     * Check if a product has any active discounts
     */
    public static function hasActiveDiscounts(Product $product, Client $client = null)
    {
        $rules = self::getApplicableRules($product, 1, $client);
        return $rules->count() > 0;
    }

    /**
     * Get all active discounts for a product
     */
    public static function getActiveDiscounts(Product $product, Client $client = null)
    {
        return self::getApplicableRules($product, 1, $client);
    }

    /**
     * Calculate price for a quote or invoice
     */
    public static function calculateQuotePricing($items, Client $client = null)
    {
        return self::calculateBulkPricing($items, $client);
    }
}






