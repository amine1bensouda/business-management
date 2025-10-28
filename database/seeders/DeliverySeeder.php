<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Delivery;
use App\Models\Order;
use App\Models\Client;
use App\Models\Employee;
use App\Models\Product;

class DeliverySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // S'assurer qu'il y a des commandes, clients, employés et produits
        if (Order::count() == 0 || Client::count() == 0 || Product::count() == 0) {
            $this->command->info('Création des données nécessaires...');
            
            // Créer quelques employés
            $employees = [
                ['first_name' => 'Jean', 'last_name' => 'Dupont', 'email' => 'jean.dupont@entreprise.com', 'phone' => '01 23 45 67 89', 'position' => 'Livreur'],
                ['first_name' => 'Marie', 'last_name' => 'Martin', 'email' => 'marie.martin@entreprise.com', 'phone' => '01 98 76 54 32', 'position' => 'Responsable logistique'],
            ];
            
            foreach ($employees as $employeeData) {
                Employee::firstOrCreate(
                    ['email' => $employeeData['email']],
                    $employeeData
                );
            }
        }

        $orders = Order::whereIn('status', ['in_progress', 'confirmed'])->get();
        $clients = Client::all();
        $employees = Employee::all();
        $products = Product::where('is_active', true)->get();

        if ($orders->count() == 0 || $clients->count() == 0 || $products->count() == 0) {
            $this->command->error('Impossible de créer les livraisons : pas de commandes, clients ou produits disponibles');
            $this->command->info('Commandes disponibles: ' . Order::count());
            $this->command->info('Clients disponibles: ' . Client::count());
            $this->command->info('Produits disponibles: ' . Product::count());
            return;
        }

        // Créer des livraisons de test
        $deliveries = [
            [
                'delivery_number' => 'LIV-202510-0002',
                'order_id' => $orders->first()->id ?? null,
                'client_id' => $clients->random()->id,
                'employee_id' => $employees->random()->id ?? null,
                'delivery_date' => now()->addDays(1),
                'status' => 'pending',
                'delivery_address' => '123 Rue de la Paix, 75001 Paris',
                'tracking_number' => '1Z999AA1234567890',
                'carrier' => 'UPS',
                'shipping_address' => '123 Rue de la Paix, 75001 Paris',
                'notes' => 'Livraison urgente - Appeler avant livraison',
            ],
            [
                'delivery_number' => 'LIV-202510-0003',
                'order_id' => $orders->skip(1)->first()->id ?? null,
                'client_id' => $clients->random()->id,
                'employee_id' => $employees->random()->id ?? null,
                'delivery_date' => now()->addDays(2),
                'status' => 'in_transit',
                'delivery_address' => '456 Avenue des Champs, 75008 Paris',
                'tracking_number' => '1Z999BB2345678901',
                'carrier' => 'FedEx',
                'shipping_address' => '456 Avenue des Champs, 75008 Paris',
                'notes' => 'Livraison standard',
            ],
            [
                'delivery_number' => 'LIV-202510-0004',
                'order_id' => $orders->skip(2)->first()->id ?? null,
                'client_id' => $clients->random()->id,
                'employee_id' => $employees->random()->id ?? null,
                'delivery_date' => now()->subDays(1),
                'status' => 'delivered',
                'delivery_address' => '789 Boulevard Saint-Germain, 75006 Paris',
                'tracking_number' => '1Z999CC3456789012',
                'carrier' => 'DHL',
                'shipping_address' => '789 Boulevard Saint-Germain, 75006 Paris',
                'notes' => 'Livraison effectuée avec succès',
            ],
            [
                'delivery_number' => 'LIV-202510-0005',
                'order_id' => $orders->skip(3)->first()->id ?? null,
                'client_id' => $clients->random()->id,
                'employee_id' => $employees->random()->id ?? null,
                'delivery_date' => now()->subDays(2),
                'status' => 'failed',
                'delivery_address' => '321 Rue de Rivoli, 75001 Paris',
                'tracking_number' => '1Z999DD4567890123',
                'carrier' => 'Colissimo',
                'shipping_address' => '321 Rue de Rivoli, 75001 Paris',
                'notes' => 'Échec de livraison - Adresse incorrecte',
            ],
        ];

        foreach ($deliveries as $deliveryData) {
            $delivery = Delivery::create($deliveryData);
            
            // Ajouter des articles aléatoires
            $selectedProducts = $products->random(rand(1, 3));
            
            foreach ($selectedProducts as $product) {
                $quantity = rand(1, 2);
                $deliveredQuantity = $delivery->status === 'delivered' ? $quantity : rand(0, $quantity);
                
                $delivery->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'delivered_quantity' => $deliveredQuantity,
                    'notes' => $product->name,
                ]);
            }
        }

        $this->command->info('Livraisons de test créées avec succès !');
    }
}
