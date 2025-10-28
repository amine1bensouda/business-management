<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Product;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
    }

    /** @test */
    public function admin_can_view_products_list()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)->get('/products');

        $response->assertStatus(200);
        $response->assertViewIs('products.index');
    }

    /** @test */
    public function admin_can_create_product()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $productData = [
            'name' => 'Test Product',
            'sku' => 'TEST-001',
            'price' => 99.99,
            'stock_quantity' => 10,
            'min_stock_level' => 5,
            'unit' => 'pcs',
            'vat_rate' => 20,
            'is_active' => true,
        ];

        $response = $this->actingAs($admin)->post('/products', $productData);

        $response->assertRedirect('/products');
        $this->assertDatabaseHas('products', [
            'name' => 'Test Product',
            'sku' => 'TEST-001',
        ]);
    }

    /** @test */
    public function admin_can_edit_product()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $product = Product::factory()->create();

        $updateData = [
            'name' => 'Updated Product',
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
            'name' => 'Updated Product',
        ]);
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
    public function user_without_permission_cannot_create_product()
    {
        $user = User::factory()->create();
        // Ne pas assigner de rôle admin

        $productData = [
            'name' => 'Test Product',
            'sku' => 'TEST-001',
            'price' => 99.99,
            'stock_quantity' => 10,
            'min_stock_level' => 5,
            'unit' => 'pcs',
            'vat_rate' => 20,
        ];

        $response = $this->actingAs($user)->post('/products', $productData);

        $response->assertStatus(403);
    }

    /** @test */
    public function employee_can_view_products_but_cannot_create()
    {
        $employee = User::factory()->create();
        $employee->assignRole('employee');

        // Peut voir la liste
        $response = $this->actingAs($employee)->get('/products');
        $response->assertStatus(200);

        // Ne peut pas créer
        $productData = [
            'name' => 'Test Product',
            'sku' => 'TEST-001',
            'price' => 99.99,
            'stock_quantity' => 10,
            'min_stock_level' => 5,
            'unit' => 'pcs',
            'vat_rate' => 20,
        ];

        $response = $this->actingAs($employee)->post('/products', $productData);
        $response->assertStatus(403);
    }
}






