<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Invoice;
use App\Models\Client;
use App\Models\Product;
use App\Models\Quote;

class InvoiceSeeder extends Seeder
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
            $this->command->error('Impossible de créer les factures : pas de clients ou produits disponibles');
            return;
        }

        // Créer des factures de test
        $invoices = [
            [
                'invoice_number' => 'FAC-202510-0001',
                'client_id' => $clients->random()->id,
                'invoice_date' => now()->subDays(10),
                'due_date' => now()->subDays(5),
                'status' => 'paid',
                'notes' => 'Facture pour équipement informatique complet',
                'terms' => 'Paiement à 30 jours. Garantie 2 ans.',
                'subtotal' => 0,
                'vat_amount' => 0,
                'total' => 0,
                'paid_amount' => 0,
            ],
            [
                'invoice_number' => 'FAC-202510-0002',
                'client_id' => $clients->random()->id,
                'invoice_date' => now()->subDays(5),
                'due_date' => now()->addDays(25),
                'status' => 'sent',
                'notes' => 'Facture pour services de maintenance',
                'terms' => 'Paiement à 15 jours. Installation incluse.',
                'subtotal' => 0,
                'vat_amount' => 0,
                'total' => 0,
                'paid_amount' => 0,
            ],
            [
                'invoice_number' => 'FAC-202510-0003',
                'client_id' => $clients->random()->id,
                'invoice_date' => now()->subDays(2),
                'due_date' => now()->addDays(28),
                'status' => 'draft',
                'notes' => 'Facture en cours de finalisation',
                'terms' => 'Conditions à définir.',
                'subtotal' => 0,
                'vat_amount' => 0,
                'total' => 0,
                'paid_amount' => 0,
            ],
            [
                'invoice_number' => 'FAC-202510-0004',
                'client_id' => $clients->random()->id,
                'invoice_date' => now()->subDays(15),
                'due_date' => now()->subDays(10),
                'status' => 'overdue',
                'notes' => 'Facture en retard de paiement',
                'terms' => 'Paiement comptant.',
                'subtotal' => 0,
                'vat_amount' => 0,
                'total' => 0,
                'paid_amount' => 0,
            ],
        ];

        foreach ($invoices as $invoiceData) {
            $invoice = Invoice::create($invoiceData);
            
            // Ajouter des articles aléatoires
            $selectedProducts = $products->random(rand(2, 4));
            $subtotal = 0;
            
            foreach ($selectedProducts as $product) {
                $quantity = rand(1, 3);
                $unitPrice = $product->price;
                $totalPrice = $unitPrice * $quantity;
                
                $invoice->items()->create([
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
            $invoice->update([
                'subtotal' => $subtotal,
                'vat_amount' => $vatAmount,
                'total' => $total,
            ]);
            
            // Si la facture est payée, mettre à jour le montant payé
            if ($invoice->status === 'paid') {
                $invoice->update(['paid_amount' => $total]);
            }
        }

        $this->command->info('Factures de test créées avec succès !');
    }
}







