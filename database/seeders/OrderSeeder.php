<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\Client;
use App\Models\Product;
use App\Models\Quote;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // S'assurer qu'il y a des clients et des produits
        if (Client::count() == 0 || Product::count() == 0) {
            $this->command->info('Création des clients et produits nécessaires...');
            
            // Créer quelques clients
            $clients = [
                ['name' => 'Entreprise ABC', 'email' => 'contact@abc.com', 'phone' => '01 23 45 67 89'],
                ['name' => 'Société XYZ', 'email' => 'info@xyz.com', 'phone' => '01 98 76 54 32'],
                ['name' => 'Client Test', 'email' => 'test@client.com', 'phone' => '01 11 22 33 44'],
            ];
            
            foreach ($clients as $clientData) {
                Client::firstOrCreate(
                    ['email' => $clientData['email']],
                    $clientData
                );
            }
            
            // Créer quelques produits
            $products = [
                ['name' => 'Ordinateur Portable', 'sku' => 'LAPTOP-001', 'price' => 899.99, 'stock_quantity' => 10, 'is_active' => true],
                ['name' => 'Souris Sans Fil', 'sku' => 'MOUSE-001', 'price' => 29.99, 'stock_quantity' => 50, 'is_active' => true],
                ['name' => 'Clavier Mécanique', 'sku' => 'KEYBOARD-001', 'price' => 149.99, 'stock_quantity' => 20, 'is_active' => true],
                ['name' => 'Écran 24 pouces', 'sku' => 'MONITOR-001', 'price' => 299.99, 'stock_quantity' => 15, 'is_active' => true],
            ];
            
            foreach ($products as $productData) {
                Product::firstOrCreate(
                    ['sku' => $productData['sku']],
                    $productData
                );
            }
        }

        $clients = Client::all();
        $products = Product::where('is_active', true)->get();

        if ($clients->count() == 0 || $products->count() == 0) {
            $this->command->error('Impossible de créer les commandes : pas de clients ou produits disponibles');
            return;
        }

        // Créer des commandes de test
        $orders = [
            [
                'order_number' => 'CMD-202510-0001',
                'client_id' => $clients->random()->id,
                'order_date' => now()->subDays(5),
                'delivery_date' => now()->addDays(2),
                'status' => 'in_progress',
                'notes' => 'Commande urgente pour équipement informatique',
                'delivery_address' => '123 Rue de la Paix, 75001 Paris',
                'subtotal' => 0,
                'vat_amount' => 0,
                'total' => 0,
            ],
            [
                'order_number' => 'CMD-202510-0002',
                'client_id' => $clients->random()->id,
                'order_date' => now()->subDays(3),
                'delivery_date' => now()->addDays(4),
                'status' => 'pending',
                'notes' => 'Commande standard avec installation',
                'delivery_address' => '456 Avenue des Champs, 75008 Paris',
                'subtotal' => 0,
                'vat_amount' => 0,
                'total' => 0,
            ],
            [
                'order_number' => 'CMD-202510-0003',
                'client_id' => $clients->random()->id,
                'order_date' => now()->subDays(10),
                'delivery_date' => now()->subDays(3),
                'status' => 'completed',
                'notes' => 'Commande livrée avec succès',
                'delivery_address' => '789 Boulevard Saint-Germain, 75006 Paris',
                'subtotal' => 0,
                'vat_amount' => 0,
                'total' => 0,
            ],
            [
                'order_number' => 'CMD-202510-0004',
                'client_id' => $clients->random()->id,
                'order_date' => now()->subDays(7),
                'delivery_date' => now()->subDays(1),
                'status' => 'cancelled',
                'notes' => 'Commande annulée par le client',
                'delivery_address' => '321 Rue de Rivoli, 75001 Paris',
                'subtotal' => 0,
                'vat_amount' => 0,
                'total' => 0,
            ],
        ];

        foreach ($orders as $orderData) {
            $order = Order::create($orderData);
            
            // Ajouter des articles aléatoires
            $selectedProducts = $products->random(rand(2, 4));
            $subtotal = 0;
            
            foreach ($selectedProducts as $product) {
                $quantity = rand(1, 3);
                $unitPrice = $product->price;
                $totalPrice = $unitPrice * $quantity;
                
                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'total_price' => $totalPrice,
                    'description' => $product->name,
                ]);
                
                $subtotal += $totalPrice;
            }
            
            // Calculer la TVA et le total
            $vatRate = 20;
            $vatAmount = ($subtotal * $vatRate) / 100;
            $total = $subtotal + $vatAmount;
            
            // Mettre à jour les totaux
            $order->update([
                'subtotal' => $subtotal,
                'vat_amount' => $vatAmount,
                'total' => $total,
            ]);
        }

        $this->command->info('Commandes de test créées avec succès !');
    }
}
