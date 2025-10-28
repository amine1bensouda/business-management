<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ApiProductTest extends TestCase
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
    public function authenticated_user_can_get_products_list()
    {
        $response = $this->actingAs($this->user, 'sanctum')
                        ->getJson('/api/products');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        '*' => [
                            'id',
                            'name',
                            'description',
                            'price',
                            'stock_quantity',
                            'sku',
                            'category',
                            'created_at',
                            'updated_at'
                        ]
                    ]
                ]);
    }

    /** @test */
    public function authenticated_user_can_create_product_via_api()
    {
        $productData = [
            'name' => $this->faker->words(3, true),
            'description' => $this->faker->sentence,
            'price' => $this->faker->randomFloat(2, 10, 1000),
            'stock_quantity' => $this->faker->numberBetween(0, 100),
            'sku' => $this->faker->unique()->bothify('SKU-####'),
            'category' => $this->faker->word,
        ];

        $response = $this->actingAs($this->user, 'sanctum')
                        ->postJson('/api/products', $productData);

        $response->assertStatus(201)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'id',
                        'name',
                        'description',
                        'price',
                        'stock_quantity',
                        'sku',
                        'category',
                        'created_at',
                        'updated_at'
                    ]
                ]);

        $this->assertDatabaseHas('products', [
            'name' => $productData['name'],
            'sku' => $productData['sku'],
        ]);
    }

    /** @test */
    public function product_creation_requires_valid_data()
    {
        $response = $this->actingAs($this->user, 'sanctum')
                        ->postJson('/api/products', []);

        $response->assertStatus(422)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'errors'
                ]);
    }

    /** @test */
    public function authenticated_user_can_get_single_product()
    {
        $response = $this->actingAs($this->user, 'sanctum')
                        ->getJson("/api/products/{$this->product->id}");

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        'id',
                        'name',
                        'description',
                        'price',
                        'stock_quantity',
                        'sku',
                        'category',
                        'created_at',
                        'updated_at'
                    ]
                ]);
    }

    /** @test */
    public function authenticated_user_can_update_product()
    {
        $updatedData = [
            'name' => 'Updated Product Name',
            'description' => $this->product->description,
            'price' => $this->product->price,
            'stock_quantity' => $this->product->stock_quantity,
            'sku' => $this->product->sku,
            'category' => $this->product->category,
        ];

        $response = $this->actingAs($this->user, 'sanctum')
                        ->putJson("/api/products/{$this->product->id}", $updatedData);

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'id',
                        'name',
                        'description',
                        'price',
                        'stock_quantity',
                        'sku',
                        'category',
                        'created_at',
                        'updated_at'
                    ]
                ]);

        $this->assertDatabaseHas('products', [
            'id' => $this->product->id,
            'name' => 'Updated Product Name',
        ]);
    }

    /** @test */
    public function authenticated_user_can_delete_product()
    {
        $response = $this->actingAs($this->user, 'sanctum')
                        ->deleteJson("/api/products/{$this->product->id}");

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Product deleted successfully'
                ]);

        $this->assertDatabaseMissing('products', [
            'id' => $this->product->id,
        ]);
    }

    /** @test */
    public function unauthenticated_user_cannot_access_products_api()
    {
        $response = $this->getJson('/api/products');
        $response->assertStatus(401);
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

        $response = $this->actingAs($userWithoutPermission, 'sanctum')
                        ->postJson('/api/products', $productData);

        $response->assertStatus(403);
    }

    /** @test */
    public function product_sku_must_be_unique_in_api()
    {
        $existingProduct = Product::factory()->create(['sku' => 'UNIQUE-SKU-123']);
        
        $productData = [
            'name' => $this->faker->words(3, true),
            'price' => $this->faker->randomFloat(2, 10, 1000),
            'sku' => 'UNIQUE-SKU-123', // Same SKU as existing product
        ];

        $response = $this->actingAs($this->user, 'sanctum')
                        ->postJson('/api/products', $productData);

        $response->assertStatus(422)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'errors' => [
                        'sku'
                    ]
                ]);
    }

    /** @test */
    public function product_price_must_be_positive_in_api()
    {
        $productData = [
            'name' => $this->faker->words(3, true),
            'price' => -10, // Negative price
            'sku' => $this->faker->unique()->bothify('SKU-####'),
        ];

        $response = $this->actingAs($this->user, 'sanctum')
                        ->postJson('/api/products', $productData);

        $response->assertStatus(422)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'errors' => [
                        'price'
                    ]
                ]);
    }

    /** @test */
    public function product_search_works_correctly()
    {
        $searchProduct = Product::factory()->create(['name' => 'Search Test Product']);

        $response = $this->actingAs($this->user, 'sanctum')
                        ->getJson('/api/products?search=Search Test');

        $response->assertStatus(200)
                ->assertJsonFragment([
                    'name' => 'Search Test Product'
                ]);
    }

    /** @test */
    public function product_filtering_by_category_works()
    {
        $electronicsProduct = Product::factory()->create(['category' => 'electronics']);
        $clothingProduct = Product::factory()->create(['category' => 'clothing']);

        $response = $this->actingAs($this->user, 'sanctum')
                        ->getJson('/api/products?category=electronics');

        $response->assertStatus(200);
        
        $products = $response->json('data');
        $this->assertTrue(collect($products)->every(function ($product) {
            return $product['category'] === 'electronics';
        }));
    }

    /** @test */
    public function product_filtering_by_price_range_works()
    {
        $cheapProduct = Product::factory()->create(['price' => 10.00]);
        $expensiveProduct = Product::factory()->create(['price' => 100.00]);

        $response = $this->actingAs($this->user, 'sanctum')
                        ->getJson('/api/products?min_price=5&max_price=50');

        $response->assertStatus(200);
        
        $products = $response->json('data');
        $this->assertTrue(collect($products)->every(function ($product) {
            return $product['price'] >= 5 && $product['price'] <= 50;
        }));
    }

    /** @test */
    public function product_low_stock_filter_works()
    {
        $lowStockProduct = Product::factory()->create(['stock_quantity' => 5]);
        $highStockProduct = Product::factory()->create(['stock_quantity' => 50]);

        $response = $this->actingAs($this->user, 'sanctum')
                        ->getJson('/api/products?low_stock=10');

        $response->assertStatus(200);
        
        $products = $response->json('data');
        $this->assertTrue(collect($products)->every(function ($product) {
            return $product['stock_quantity'] <= 10;
        }));
    }

    /** @test */
    public function product_pagination_works()
    {
        // Create multiple products
        Product::factory()->count(15)->create();

        $response = $this->actingAs($this->user, 'sanctum')
                        ->getJson('/api/products?page=1&per_page=10');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data',
                    'meta' => [
                        'current_page',
                        'per_page',
                        'total',
                        'last_page'
                    ]
                ]);
    }
}
