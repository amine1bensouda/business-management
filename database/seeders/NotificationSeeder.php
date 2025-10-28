<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Client;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class NotificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Récupérer un utilisateur admin
        $admin = User::whereHas('roles', function($query) {
            $query->where('name', 'admin');
        })->first();

        if (!$admin) {
            $this->command->warn('Aucun utilisateur admin trouvé. Créez d\'abord un utilisateur admin.');
            return;
        }

        // Créer quelques clients et produits pour les notifications
        $client = Client::first();
        $product = Product::first();

        if (!$client) {
            $client = Client::factory()->create();
        }

        if (!$product) {
            $product = Product::factory()->create();
        }

        // Créer des notifications directement en base de données
        $notifications = [
            [
                'id' => \Illuminate\Support\Str::uuid(),
                'type' => 'App\Notifications\InvoiceCreated',
                'notifiable_type' => 'App\Models\User',
                'notifiable_id' => $admin->id,
                'data' => json_encode([
                    'invoice_number' => 'INV-001',
                    'client_name' => $client->name,
                    'amount' => 1500.00,
                    'message' => 'Nouvelle facture <strong>INV-001</strong> créée pour <strong>' . $client->name . '</strong> d\'un montant de <strong>1 500,00 €</strong>'
                ]),
                'read_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => \Illuminate\Support\Str::uuid(),
                'type' => 'App\Notifications\LowStockAlert',
                'notifiable_type' => 'App\Models\User',
                'notifiable_id' => $admin->id,
                'data' => json_encode([
                    'product_name' => $product->name,
                    'current_stock' => 5,
                    'minimum_stock' => 10,
                    'message' => 'Stock faible pour le produit <strong>' . $product->name . '</strong>. Stock actuel: <strong>5</strong>, minimum requis: <strong>10</strong>'
                ]),
                'read_at' => null,
                'created_at' => now()->subMinutes(30),
                'updated_at' => now()->subMinutes(30),
            ],
            [
                'id' => \Illuminate\Support\Str::uuid(),
                'type' => 'App\Notifications\PaymentReceived',
                'notifiable_type' => 'App\Models\User',
                'notifiable_id' => $admin->id,
                'data' => json_encode([
                    'client_name' => $client->name,
                    'amount' => 750.00,
                    'payment_method' => 'Virement bancaire',
                    'message' => 'Paiement reçu de <strong>' . $client->name . '</strong> d\'un montant de <strong>750,00 €</strong> par virement bancaire'
                ]),
                'read_at' => now()->subMinutes(15),
                'created_at' => now()->subMinutes(45),
                'updated_at' => now()->subMinutes(15),
            ],
            [
                'id' => \Illuminate\Support\Str::uuid(),
                'type' => 'App\Notifications\QuoteCreated',
                'notifiable_type' => 'App\Models\User',
                'notifiable_id' => $admin->id,
                'data' => json_encode([
                    'quote_number' => 'QUO-001',
                    'client_name' => $client->name,
                    'amount' => 2000.00,
                    'message' => 'Nouveau devis <strong>QUO-001</strong> créé pour <strong>' . $client->name . '</strong> d\'un montant de <strong>2 000,00 €</strong>'
                ]),
                'read_at' => null,
                'created_at' => now()->subMinutes(10),
                'updated_at' => now()->subMinutes(10),
            ],
            [
                'id' => \Illuminate\Support\Str::uuid(),
                'type' => 'App\Notifications\InvoiceCreated',
                'notifiable_type' => 'App\Models\User',
                'notifiable_id' => $admin->id,
                'data' => json_encode([
                    'invoice_number' => 'INV-002',
                    'client_name' => $client->name,
                    'amount' => 3000.00,
                    'message' => 'Facture <strong>INV-002</strong> en retard pour <strong>' . $client->name . '</strong> d\'un montant de <strong>3 000,00 €</strong>'
                ]),
                'read_at' => null,
                'created_at' => now()->subMinutes(5),
                'updated_at' => now()->subMinutes(5),
            ]
        ];

        DB::table('notifications')->insert($notifications);

        $this->command->info('Notifications de test créées avec succès !');
    }
}
