<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $products = [
            [
                'name' => 'Ordinateur Portable Dell',
                'description' => 'Ordinateur portable Dell Inspiron 15 pouces, processeur Intel i5, 8GB RAM, 256GB SSD',
                'sku' => 'DELL-LAPTOP-001',
                'price' => 899.99,
                'cost_price' => 650.00,
                'stock_quantity' => 15,
                'min_stock_level' => 5,
                'unit' => 'pcs',
                'vat_rate' => 20.00,
                'category' => 'Informatique',
                'is_active' => true,
            ],
            [
                'name' => 'Souris Sans Fil Logitech',
                'description' => 'Souris sans fil Logitech MX Master 3, connectivité Bluetooth et USB',
                'sku' => 'LOGITECH-MOUSE-001',
                'price' => 79.99,
                'cost_price' => 45.00,
                'stock_quantity' => 50,
                'min_stock_level' => 10,
                'unit' => 'pcs',
                'vat_rate' => 20.00,
                'category' => 'Périphériques',
                'is_active' => true,
            ],
            [
                'name' => 'Clavier Mécanique Corsair',
                'description' => 'Clavier mécanique Corsair K95 RGB Platinum, switches Cherry MX Speed',
                'sku' => 'CORSAIR-KB-001',
                'price' => 199.99,
                'cost_price' => 120.00,
                'stock_quantity' => 8,
                'min_stock_level' => 3,
                'unit' => 'pcs',
                'vat_rate' => 20.00,
                'category' => 'Périphériques',
                'is_active' => true,
            ],
            [
                'name' => 'Écran 27 pouces Samsung',
                'description' => 'Écran LED 27 pouces Samsung, résolution 4K, 60Hz, HDMI et DisplayPort',
                'sku' => 'SAMSUNG-MONITOR-001',
                'price' => 349.99,
                'cost_price' => 250.00,
                'stock_quantity' => 12,
                'min_stock_level' => 4,
                'unit' => 'pcs',
                'vat_rate' => 20.00,
                'category' => 'Moniteurs',
                'is_active' => true,
            ],
            [
                'name' => 'Câble HDMI 2m',
                'description' => 'Câble HDMI haute vitesse 2 mètres, support 4K 60Hz',
                'sku' => 'HDMI-CABLE-001',
                'price' => 12.99,
                'cost_price' => 6.50,
                'stock_quantity' => 100,
                'min_stock_level' => 20,
                'unit' => 'pcs',
                'vat_rate' => 20.00,
                'category' => 'Câbles',
                'is_active' => true,
            ],
            [
                'name' => 'Webcam Logitech C920',
                'description' => 'Webcam HD Logitech C920, 1080p, micro intégré, support USB',
                'sku' => 'LOGITECH-WEBCAM-001',
                'price' => 89.99,
                'cost_price' => 55.00,
                'stock_quantity' => 25,
                'min_stock_level' => 5,
                'unit' => 'pcs',
                'vat_rate' => 20.00,
                'category' => 'Périphériques',
                'is_active' => true,
            ],
            [
                'name' => 'Disque Dur Externe 1TB',
                'description' => 'Disque dur externe Seagate 1TB, USB 3.0, portable',
                'sku' => 'SEAGATE-HDD-001',
                'price' => 59.99,
                'cost_price' => 35.00,
                'stock_quantity' => 30,
                'min_stock_level' => 8,
                'unit' => 'pcs',
                'vat_rate' => 20.00,
                'category' => 'Stockage',
                'is_active' => true,
            ],
            [
                'name' => 'SSD 500GB Samsung',
                'description' => 'SSD Samsung 970 EVO Plus 500GB, NVMe M.2, haute performance',
                'sku' => 'SAMSUNG-SSD-001',
                'price' => 129.99,
                'cost_price' => 80.00,
                'stock_quantity' => 18,
                'min_stock_level' => 6,
                'unit' => 'pcs',
                'vat_rate' => 20.00,
                'category' => 'Stockage',
                'is_active' => true,
            ],
            [
                'name' => 'Casque Gaming SteelSeries',
                'description' => 'Casque gaming SteelSeries Arctis 7, sans fil, 7.1 surround',
                'sku' => 'STEELSERIES-HEADPHONE-001',
                'price' => 149.99,
                'cost_price' => 90.00,
                'stock_quantity' => 0,
                'min_stock_level' => 3,
                'unit' => 'pcs',
                'vat_rate' => 20.00,
                'category' => 'Audio',
                'is_active' => true,
            ],
            [
                'name' => 'Tablette iPad Air',
                'description' => 'Tablette Apple iPad Air 10.9 pouces, 64GB, Wi-Fi, dernière génération',
                'sku' => 'APPLE-IPAD-001',
                'price' => 599.99,
                'cost_price' => 450.00,
                'stock_quantity' => 5,
                'min_stock_level' => 2,
                'unit' => 'pcs',
                'vat_rate' => 20.00,
                'category' => 'Tablettes',
                'is_active' => true,
            ],
        ];

        foreach ($products as $productData) {
            Product::create($productData);
        }

        $this->command->info('Produits de test créés avec succès !');
    }
}







