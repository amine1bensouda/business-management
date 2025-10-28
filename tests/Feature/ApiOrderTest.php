<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Client;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ApiOrderTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $user;
    protected $client;
    protected $product;
    protected $order;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create roles and permissions
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
        
        // Create user with permissions
        $this->user = User::factory()->create();
        $this->user->assignRole('admin');
        
        // Create test data
        $this->client = Client::factory()->create();
        $this->product = Product::factory()->create();
        $this->order = Order::factory()->create(['client_id' => $this->client->id]);
    }

    /** @test */
    public function authenticated_user_can_get_orders_list()
    {
        $response = $this->actingAs($this->user, 'sanctum')
                        ->getJson('/api/orders');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        '*' => [
                            'id',
                            'order_number',
                            'client_id',
                            'order_date',
                            'delivery_date',
                            'status',
                            'subtotal',
                            'vat_amount',
                            'total',
                            'created_at',
                            'updated_at'
                        ]
                    ]
                ]);
    }

    /** @test */
    public function authenticated_user_can_create_order_via_api()
    {
        $orderData = [
            'client_id' => $this->client->id,
            'order_date' => now()->format('Y-m-d'),
            'delivery_date' => now()->addDays(7)->format('Y-m-d'),
            'status' => 'pending',
            'subtotal' => 100.00,
            'vat_amount' => 20.00,
            'total' => 120.00,
            'notes' => 'Test order notes',
            'delivery_address' => '123 Test Street, Test City',
        ];

        $response = $this->actingAs($this->user, 'sanctum')
                        ->postJson('/api/orders', $orderData);

        $response->assertStatus(201)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'id',
                        'order_number',
                        'client_id',
                        'order_date',
                        'delivery_date',
                        'status',
                        'subtotal',
                        'vat_amount',
                        'total',
                        'created_at',
                        'updated_at'
                    ]
                ]);

        $this->assertDatabaseHas('orders', [
            'client_id' => $orderData['client_id'],
            'total' => $orderData['total'],
        ]);
    }

    /** @test */
    public function order_creation_requires_valid_data()
    {
        $response = $this->actingAs($this->user, 'sanctum')
                        ->postJson('/api/orders', []);

        $response->assertStatus(422)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'errors'
                ]);
    }

    /** @test */
    public function authenticated_user_can_get_single_order()
    {
        $response = $this->actingAs($this->user, 'sanctum')
                        ->getJson("/api/orders/{$this->order->id}");

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        'id',
                        'order_number',
                        'client_id',
                        'order_date',
                        'delivery_date',
                        'status',
                        'subtotal',
                        'vat_amount',
                        'total',
                        'created_at',
                        'updated_at'
                    ]
                ]);
    }

    /** @test */
    public function authenticated_user_can_update_order()
    {
        $updatedData = [
            'client_id' => $this->order->client_id,
            'order_date' => $this->order->order_date->format('Y-m-d'),
            'delivery_date' => $this->order->delivery_date ? $this->order->delivery_date->format('Y-m-d') : null,
            'status' => 'confirmed',
            'subtotal' => $this->order->subtotal,
            'vat_amount' => $this->order->vat_amount,
            'total' => $this->order->total,
            'notes' => 'Updated order notes',
            'delivery_address' => $this->order->delivery_address,
        ];

        $response = $this->actingAs($this->user, 'sanctum')
                        ->putJson("/api/orders/{$this->order->id}", $updatedData);

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'id',
                        'order_number',
                        'client_id',
                        'order_date',
                        'delivery_date',
                        'status',
                        'subtotal',
                        'vat_amount',
                        'total',
                        'created_at',
                        'updated_at'
                    ]
                ]);

        $this->assertDatabaseHas('orders', [
            'id' => $this->order->id,
            'status' => 'confirmed',
            'notes' => 'Updated order notes',
        ]);
    }

    /** @test */
    public function authenticated_user_can_delete_order()
    {
        $response = $this->actingAs($this->user, 'sanctum')
                        ->deleteJson("/api/orders/{$this->order->id}");

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Order deleted successfully'
                ]);

        $this->assertDatabaseMissing('orders', [
            'id' => $this->order->id,
        ]);
    }

    /** @test */
    public function unauthenticated_user_cannot_access_orders_api()
    {
        $response = $this->getJson('/api/orders');
        $response->assertStatus(401);
    }

    /** @test */
    public function user_without_permission_cannot_create_order()
    {
        /** @var User $userWithoutPermission */
        $userWithoutPermission = User::factory()->create();
        $userWithoutPermission->assignRole('employee');

        $orderData = [
            'client_id' => $this->client->id,
            'total' => 100.00,
        ];

        $response = $this->actingAs($userWithoutPermission, 'sanctum')
                        ->postJson('/api/orders', $orderData);

        $response->assertStatus(403);
    }

    /** @test */
    public function order_can_be_created_with_items()
    {
        $orderData = [
            'client_id' => $this->client->id,
            'order_date' => now()->format('Y-m-d'),
            'delivery_date' => now()->addDays(7)->format('Y-m-d'),
            'status' => 'pending',
            'subtotal' => 100.00,
            'vat_amount' => 20.00,
            'total' => 120.00,
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'quantity' => 2,
                    'unit_price' => 50.00,
                    'total_price' => 100.00,
                    'description' => 'Test product description',
                ]
            ]
        ];

        $response = $this->actingAs($this->user, 'sanctum')
                        ->postJson('/api/orders', $orderData);

        $response->assertStatus(201);
        
        $order = Order::latest()->first();
        $this->assertEquals(1, $order->items->count());
    }

    /** @test */
    public function order_status_can_be_updated_via_api()
    {
        $response = $this->actingAs($this->user, 'sanctum')
                        ->patchJson("/api/orders/{$this->order->id}/status", [
                            'status' => 'confirmed'
                        ]);

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Order status updated successfully'
                ]);

        $this->assertEquals('confirmed', $this->order->fresh()->status);
    }

    /** @test */
    public function order_can_be_marked_as_completed_via_api()
    {
        $response = $this->actingAs($this->user, 'sanctum')
                        ->patchJson("/api/orders/{$this->order->id}/status", [
                            'status' => 'completed'
                        ]);

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Order status updated successfully'
                ]);

        $this->assertEquals('completed', $this->order->fresh()->status);
    }

    /** @test */
    public function order_can_be_cancelled_via_api()
    {
        $response = $this->actingAs($this->user, 'sanctum')
                        ->patchJson("/api/orders/{$this->order->id}/status", [
                            'status' => 'cancelled'
                        ]);

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Order status updated successfully'
                ]);

        $this->assertEquals('cancelled', $this->order->fresh()->status);
    }

    /** @test */
    public function order_search_works_correctly()
    {
        $searchOrder = Order::factory()->create([
            'order_number' => 'ORD-SEARCH-001',
            'client_id' => $this->client->id
        ]);

        $response = $this->actingAs($this->user, 'sanctum')
                        ->getJson('/api/orders?search=ORD-SEARCH');

        $response->assertStatus(200)
                ->assertJsonFragment([
                    'order_number' => 'ORD-SEARCH-001'
                ]);
    }

    /** @test */
    public function order_filtering_by_status_works()
    {
        $pendingOrder = Order::factory()->create(['status' => 'pending', 'client_id' => $this->client->id]);
        $completedOrder = Order::factory()->create(['status' => 'completed', 'client_id' => $this->client->id]);

        $response = $this->actingAs($this->user, 'sanctum')
                        ->getJson('/api/orders?status=pending');

        $response->assertStatus(200);
        
        $orders = $response->json('data');
        $this->assertTrue(collect($orders)->every(function ($order) {
            return $order['status'] === 'pending';
        }));
    }

    /** @test */
    public function order_filtering_by_client_works()
    {
        $anotherClient = Client::factory()->create();
        $clientOrder = Order::factory()->create(['client_id' => $this->client->id]);
        $anotherOrder = Order::factory()->create(['client_id' => $anotherClient->id]);

        $response = $this->actingAs($this->user, 'sanctum')
                        ->getJson("/api/orders?client_id={$this->client->id}");

        $response->assertStatus(200);
        
        $orders = $response->json('data');
        $this->assertTrue(collect($orders)->every(function ($order) {
            return $order['client_id'] === $this->client->id;
        }));
    }

    /** @test */
    public function order_date_range_filtering_works()
    {
        $recentOrder = Order::factory()->create([
            'order_date' => now()->subDays(5),
            'client_id' => $this->client->id
        ]);
        $oldOrder = Order::factory()->create([
            'order_date' => now()->subDays(30),
            'client_id' => $this->client->id
        ]);

        $response = $this->actingAs($this->user, 'sanctum')
                        ->getJson('/api/orders?date_from=' . now()->subDays(10)->format('Y-m-d') . '&date_to=' . now()->format('Y-m-d'));

        $response->assertStatus(200);
        
        $orders = $response->json('data');
        $this->assertTrue(collect($orders)->contains(function ($order) use ($recentOrder) {
            return $order['id'] === $recentOrder->id;
        }));
    }

    /** @test */
    public function order_pagination_works()
    {
        // Create multiple orders
        Order::factory()->count(15)->create(['client_id' => $this->client->id]);

        $response = $this->actingAs($this->user, 'sanctum')
                        ->getJson('/api/orders?page=1&per_page=10');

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

    /** @test */
    public function order_can_be_created_from_quote_via_api()
    {
        $quote = \App\Models\Quote::factory()->create(['client_id' => $this->client->id]);
        
        $orderData = [
            'client_id' => $this->client->id,
            'quote_id' => $quote->id,
            'order_date' => now()->format('Y-m-d'),
            'total' => 100.00,
        ];

        $response = $this->actingAs($this->user, 'sanctum')
                        ->postJson('/api/orders', $orderData);

        $response->assertStatus(201);
        $this->assertDatabaseHas('orders', [
            'quote_id' => $quote->id,
        ]);
    }

    /** @test */
    public function order_number_must_be_unique_in_api()
    {
        $existingOrder = Order::factory()->create(['order_number' => 'ORD-001', 'client_id' => $this->client->id]);
        
        $orderData = [
            'client_id' => $this->client->id,
            'order_number' => 'ORD-001', // Same order number
            'order_date' => now()->format('Y-m-d'),
            'total' => 100.00,
        ];

        $response = $this->actingAs($this->user, 'sanctum')
                        ->postJson('/api/orders', $orderData);

        $response->assertStatus(422)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'errors' => [
                        'order_number'
                    ]
                ]);
    }

    /** @test */
    public function order_delivery_date_can_be_null_in_api()
    {
        $orderData = [
            'client_id' => $this->client->id,
            'order_date' => now()->format('Y-m-d'),
            'delivery_date' => null,
            'total' => 100.00,
        ];

        $response = $this->actingAs($this->user, 'sanctum')
                        ->postJson('/api/orders', $orderData);

        $response->assertStatus(201);
        $this->assertDatabaseHas('orders', [
            'client_id' => $orderData['client_id'],
            'delivery_date' => null,
        ]);
    }

    /** @test */
    public function order_can_have_deliveries_via_api()
    {
        $delivery = \App\Models\Delivery::factory()->create([
            'order_id' => $this->order->id,
            'client_id' => $this->client->id,
        ]);

        $response = $this->actingAs($this->user, 'sanctum')
                        ->getJson("/api/orders/{$this->order->id}");

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        'deliveries'
                    ]
                ]);
    }

    /** @test */
    public function order_can_have_invoices_via_api()
    {
        $invoice = \App\Models\Invoice::factory()->create([
            'client_id' => $this->client->id,
        ]);
        $this->order->invoices()->attach($invoice);

        $response = $this->actingAs($this->user, 'sanctum')
                        ->getJson("/api/orders/{$this->order->id}");

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        'invoices'
                    ]
                ]);
    }
}
