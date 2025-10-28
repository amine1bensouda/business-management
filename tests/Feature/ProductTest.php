<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $user;
    protected $product;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create roles and permissions
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
        
        // Create user with permissions
        $this->user = User::factory()->create();
        $this->user->assignRole('admin');
        
        // Create test product
        $this->product = Product::factory()->create();
    }

    /** @test */
    public function authenticated_user_can_view_products_index()
    {
        $response = $this->actingAs($this->user)->get('/products');

        $response->assertStatus(200);
        $response->assertViewIs('products.index');
    }

    /** @test */
    public function authenticated_user_can_view_product_create_form()
    {
        $response = $this->actingAs($this->user)->get('/products/create');

        $response->assertStatus(200);
        $response->assertViewIs('products.create');
    }

    /** @test */
    public function authenticated_user_can_create_product()
    {
        $productData = [
            'name' => $this->faker->words(3, true),
            'description' => $this->faker->sentence,
            'price' => $this->faker->randomFloat(2, 10, 1000),
            'stock_quantity' => $this->faker->numberBetween(0, 100),
            'sku' => $this->faker->unique()->bothify('SKU-####'),
            'category' => $this->faker->word,
        ];

        $response = $this->actingAs($this->user)->post('/products', $productData);

        $response->assertRedirect('/products');
        $this->assertDatabaseHas('products', [
            'name' => $productData['name'],
            'sku' => $productData['sku'],
        ]);
    }

    /** @test */
    public function product_creation_requires_valid_data()
    {
        $response = $this->actingAs($this->user)->post('/products', []);

        $response->assertSessionHasErrors(['name', 'price', 'sku']);
    }

    /** @test */
    public function authenticated_user_can_view_product_details()
    {
        $response = $this->actingAs($this->user)->get("/products/{$this->product->id}");

        $response->assertStatus(200);
        $response->assertViewIs('products.show');
        $response->assertViewHas('product', $this->product);
    }

    /** @test */
    public function authenticated_user_can_edit_product()
    {
        $updatedData = [
            'name' => 'Updated Product Name',
            'description' => $this->product->description,
            'price' => $this->product->price,
            'stock_quantity' => $this->product->stock_quantity,
            'sku' => $this->product->sku,
            'category' => $this->product->category,
        ];

        $response = $this->actingAs($this->user)->put("/products/{$this->product->id}", $updatedData);

        $response->assertRedirect('/products');
        $this->assertDatabaseHas('products', [
            'id' => $this->product->id,
            'name' => 'Updated Product Name',
        ]);
    }

    /** @test */
    public function authenticated_user_can_delete_product()
    {
        $response = $this->actingAs($this->user)->delete("/products/{$this->product->id}");

        $response->assertRedirect('/products');
        $this->assertDatabaseMissing('products', [
            'id' => $this->product->id,
        ]);
    }

    /** @test */
    public function guest_cannot_access_products()
    {
        $response = $this->get('/products');
        $response->assertRedirect('/login');
    }

    /** @test */
    public function user_without_permission_cannot_create_product()
    {
        /** @var User $userWithoutPermission */
        $userWithoutPermission = User::factory()->create();
        $userWithoutPermission->assignRole('employee');

        $productData = [
            'name' => $this->faker->words(3, true),
            'price' => $this->faker->randomFloat(2, 10, 1000),
            'sku' => $this->faker->unique()->bothify('SKU-####'),
        ];

        $response = $this->actingAs($userWithoutPermission)->post('/products', $productData);

        $response->assertStatus(403);
    }

    /** @test */
    public function product_sku_must_be_unique()
    {
        $existingProduct = Product::factory()->create(['sku' => 'UNIQUE-SKU-123']);
        
        $productData = [
            'name' => $this->faker->words(3, true),
            'price' => $this->faker->randomFloat(2, 10, 1000),
            'sku' => 'UNIQUE-SKU-123', // Same SKU as existing product
        ];

        $response = $this->actingAs($this->user)->post('/products', $productData);

        $response->assertSessionHasErrors(['sku']);
    }

    /** @test */
    public function product_price_must_be_positive()
    {
        $productData = [
            'name' => $this->faker->words(3, true),
            'price' => -10, // Negative price
            'sku' => $this->faker->unique()->bothify('SKU-####'),
        ];

        $response = $this->actingAs($this->user)->post('/products', $productData);

        $response->assertSessionHasErrors(['price']);
    }

    /** @test */
    public function product_stock_quantity_can_be_zero()
    {
        $productData = [
            'name' => $this->faker->words(3, true),
            'price' => $this->faker->randomFloat(2, 10, 1000),
            'sku' => $this->faker->unique()->bothify('SKU-####'),
            'stock_quantity' => 0,
        ];

        $response = $this->actingAs($this->user)->post('/products', $productData);

        $response->assertRedirect('/products');
        $this->assertDatabaseHas('products', [
            'stock_quantity' => 0,
        ]);
    }
}
