<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Product;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminProductPermissionsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
    }

    /** @test */
    public function admin_has_all_product_permissions()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        // Vérifier que l'admin a toutes les permissions produits
        $this->assertTrue($admin->hasPermission('view_products'));
        $this->assertTrue($admin->hasPermission('create_products'));
        $this->assertTrue($admin->hasPermission('edit_products'));
        $this->assertTrue($admin->hasPermission('delete_products'));
    }

    /** @test */
    public function admin_can_access_product_index()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)->get('/products');
        $response->assertStatus(200);
        $response->assertViewIs('products.index');
    }

    /** @test */
    public function admin_can_access_product_create_form()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)->get('/products/create');
        $response->assertStatus(200);
        $response->assertViewIs('products.create');
    }

    /** @test */
    public function admin_can_create_product()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $productData = [
            'name' => 'Produit Test Admin',
            'sku' => 'ADMIN-001',
            'description' => 'Produit créé par admin',
            'price' => 199.99,
            'cost_price' => 100.00,
            'stock_quantity' => 50,
            'min_stock_level' => 10,
            'unit' => 'pcs',
            'vat_rate' => 20,
            'category' => 'Test',
            'is_active' => true,
        ];

        $response = $this->actingAs($admin)->post('/products', $productData);
        
        $response->assertRedirect('/products');
        $this->assertDatabaseHas('products', [
            'name' => 'Produit Test Admin',
            'sku' => 'ADMIN-001',
        ]);
    }

    /** @test */
    public function admin_can_edit_product()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $product = Product::factory()->create();

        $response = $this->actingAs($admin)->get("/products/{$product->id}/edit");
        $response->assertStatus(200);
        $response->assertViewIs('products.edit');
    }

    /** @test */
    public function admin_can_update_product()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $product = Product::factory()->create();

        $updateData = [
            'name' => 'Produit Modifié par Admin',
            'sku' => $product->sku,
            'price' => $product->price,
            'stock_quantity' => $product->stock_quantity,
            'min_stock_level' => $product->min_stock_level,
            'unit' => $product->unit,
            'vat_rate' => $product->vat_rate,
            'is_active' => $product->is_active,
        ];

        $response = $this->actingAs($admin)->put("/products/{$product->id}", $updateData);
        
        $response->assertRedirect('/products');
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Produit Modifié par Admin',
        ]);
    }

    /** @test */
    public function admin_can_view_product_details()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $product = Product::factory()->create();

        $response = $this->actingAs($admin)->get("/products/{$product->id}");
        $response->assertStatus(200);
        $response->assertViewIs('products.show');
    }

    /** @test */
    public function admin_can_delete_product()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $product = Product::factory()->create();

        $response = $this->actingAs($admin)->delete("/products/{$product->id}");
        
        $response->assertRedirect('/products');
        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
    }

    /** @test */
    public function admin_can_toggle_product_status()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $product = Product::factory()->create(['is_active' => true]);

        $response = $this->actingAs($admin)->post("/products/{$product->id}/toggle-status");
        
        $response->assertRedirect();
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'is_active' => false,
        ]);
    }

    /** @test */
    public function admin_can_update_stock()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $product = Product::factory()->create(['stock_quantity' => 10]);

        $stockData = [
            'stock_quantity' => 5,
            'action' => 'add'
        ];

        $response = $this->actingAs($admin)->post("/products/{$product->id}/update-stock", $stockData);
        
        $response->assertRedirect();
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock_quantity' => 15, // 10 + 5
        ]);
    }

    /** @test */
    public function admin_can_export_products()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        Product::factory()->count(3)->create();

        $response = $this->actingAs($admin)->get('/products/export');
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
    }

    /** @test */
    public function admin_can_perform_bulk_actions()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $products = Product::factory()->count(3)->create();

        $bulkData = [
            'action' => 'activate',
            'product_ids' => $products->pluck('id')->toArray()
        ];

        $response = $this->actingAs($admin)->post('/products/bulk-action', $bulkData);
        
        $response->assertRedirect();
        
        foreach ($products as $product) {
            $this->assertDatabaseHas('products', [
                'id' => $product->id,
                'is_active' => true,
            ]);
        }
    }

    /** @test */
    public function admin_can_generate_barcode()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $product = Product::factory()->create(['barcode' => null]);

        $response = $this->actingAs($admin)->get("/products/{$product->id}/generate-barcode");
        
        $response->assertRedirect();
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
        ]);
        
        $product->refresh();
        $this->assertNotNull($product->barcode);
    }

    /** @test */
    public function admin_can_view_product_statistics()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)->get('/products-statistics');
        $response->assertStatus(200);
        
        $data = $response->json();
        $this->assertArrayHasKey('total', $data['data']);
        $this->assertArrayHasKey('active', $data['data']);
        $this->assertArrayHasKey('low_stock', $data['data']);
    }
}






