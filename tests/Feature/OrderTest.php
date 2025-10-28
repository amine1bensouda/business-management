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

class OrderTest extends TestCase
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
    public function authenticated_user_can_view_orders_index()
    {
        $response = $this->actingAs($this->user)->get('/orders');

        $response->assertStatus(200);
        $response->assertViewIs('orders.index');
    }

    /** @test */
    public function authenticated_user_can_view_order_create_form()
    {
        $response = $this->actingAs($this->user)->get('/orders/create');

        $response->assertStatus(200);
        $response->assertViewIs('orders.create');
    }

    /** @test */
    public function authenticated_user_can_create_order()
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

        $response = $this->actingAs($this->user)->post('/orders', $orderData);

        $response->assertRedirect('/orders');
        $this->assertDatabaseHas('orders', [
            'client_id' => $orderData['client_id'],
            'total' => $orderData['total'],
        ]);
    }

    /** @test */
    public function order_creation_requires_valid_data()
    {
        $response = $this->actingAs($this->user)->post('/orders', []);

        $response->assertSessionHasErrors(['client_id', 'order_date', 'total']);
    }

    /** @test */
    public function authenticated_user_can_view_order_details()
    {
        $response = $this->actingAs($this->user)->get("/orders/{$this->order->id}");

        $response->assertStatus(200);
        $response->assertViewIs('orders.show');
        $response->assertViewHas('order', $this->order);
    }

    /** @test */
    public function authenticated_user_can_edit_order()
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

        $response = $this->actingAs($this->user)->put("/orders/{$this->order->id}", $updatedData);

        $response->assertRedirect('/orders');
        $this->assertDatabaseHas('orders', [
            'id' => $this->order->id,
            'status' => 'confirmed',
            'notes' => 'Updated order notes',
        ]);
    }

    /** @test */
    public function authenticated_user_can_delete_order()
    {
        $response = $this->actingAs($this->user)->delete("/orders/{$this->order->id}");

        $response->assertRedirect('/orders');
        $this->assertDatabaseMissing('orders', [
            'id' => $this->order->id,
        ]);
    }

    /** @test */
    public function guest_cannot_access_orders()
    {
        $response = $this->get('/orders');
        $response->assertRedirect('/login');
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

        $response = $this->actingAs($userWithoutPermission)->post('/orders', $orderData);

        $response->assertStatus(403);
    }

    /** @test */
    public function order_can_have_items()
    {
        $orderItem = OrderItem::factory()->create([
            'order_id' => $this->order->id,
            'product_id' => $this->product->id,
            'quantity' => 2,
            'unit_price' => 50.00,
            'total_price' => 100.00,
        ]);

        $this->assertTrue($this->order->items->contains($orderItem));
        $this->assertEquals(1, $this->order->items->count());
    }

    /** @test */
    public function order_total_calculation_is_correct()
    {
        $item1 = OrderItem::factory()->create([
            'order_id' => $this->order->id,
            'product_id' => $this->product->id,
            'quantity' => 2,
            'unit_price' => 25.00,
            'total_price' => 50.00,
        ]);

        $item2 = OrderItem::factory()->create([
            'order_id' => $this->order->id,
            'product_id' => $this->product->id,
            'quantity' => 1,
            'unit_price' => 30.00,
            'total_price' => 30.00,
        ]);

        $subtotal = $item1->total_price + $item2->total_price;
        $vatAmount = $subtotal * 0.20; // 20% VAT
        $total = $subtotal + $vatAmount;

        $this->assertEquals(80.00, $subtotal);
        $this->assertEquals(16.00, $vatAmount);
        $this->assertEquals(96.00, $total);
    }

    /** @test */
    public function order_status_can_be_updated()
    {
        $this->order->update(['status' => 'confirmed']);
        
        $this->assertEquals('confirmed', $this->order->fresh()->status);
    }

    /** @test */
    public function order_can_be_marked_as_completed()
    {
        $this->order->update(['status' => 'completed']);
        
        $this->assertEquals('completed', $this->order->fresh()->status);
    }

    /** @test */
    public function order_can_be_cancelled()
    {
        $this->order->update(['status' => 'cancelled']);
        
        $this->assertEquals('cancelled', $this->order->fresh()->status);
    }

    /** @test */
    public function order_number_must_be_unique()
    {
        $existingOrder = Order::factory()->create(['order_number' => 'ORD-001']);
        
        $orderData = [
            'client_id' => $this->client->id,
            'order_number' => 'ORD-001', // Same order number
            'order_date' => now()->format('Y-m-d'),
            'total' => 100.00,
        ];

        $response = $this->actingAs($this->user)->post('/orders', $orderData);

        $response->assertSessionHasErrors(['order_number']);
    }

    /** @test */
    public function order_delivery_date_can_be_null()
    {
        $orderData = [
            'client_id' => $this->client->id,
            'order_date' => now()->format('Y-m-d'),
            'delivery_date' => null,
            'total' => 100.00,
        ];

        $response = $this->actingAs($this->user)->post('/orders', $orderData);

        $response->assertRedirect('/orders');
        $this->assertDatabaseHas('orders', [
            'client_id' => $orderData['client_id'],
            'delivery_date' => null,
        ]);
    }

    /** @test */
    public function order_can_be_created_from_quote()
    {
        $quote = \App\Models\Quote::factory()->create(['client_id' => $this->client->id]);
        
        $orderData = [
            'client_id' => $this->client->id,
            'quote_id' => $quote->id,
            'order_date' => now()->format('Y-m-d'),
            'total' => 100.00,
        ];

        $response = $this->actingAs($this->user)->post('/orders', $orderData);

        $response->assertRedirect('/orders');
        $this->assertDatabaseHas('orders', [
            'quote_id' => $quote->id,
        ]);
    }

    /** @test */
    public function order_can_have_deliveries()
    {
        $delivery = \App\Models\Delivery::factory()->create([
            'order_id' => $this->order->id,
            'client_id' => $this->client->id,
        ]);

        $this->assertTrue($this->order->deliveries->contains($delivery));
        $this->assertEquals(1, $this->order->deliveries->count());
    }

    /** @test */
    public function order_can_have_invoices()
    {
        $invoice = \App\Models\Invoice::factory()->create([
            'client_id' => $this->client->id,
        ]);
        $this->order->invoices()->attach($invoice);

        $this->assertTrue($this->order->invoices->contains($invoice));
        $this->assertEquals(1, $this->order->invoices->count());
    }

    /** @test */
    public function order_status_scopes_work_correctly()
    {
        $pendingOrder = Order::factory()->create(['status' => 'pending', 'client_id' => $this->client->id]);
        $processingOrder = Order::factory()->create(['status' => 'in_progress', 'client_id' => $this->client->id]);
        $completedOrder = Order::factory()->create(['status' => 'completed', 'client_id' => $this->client->id]);
        $cancelledOrder = Order::factory()->create(['status' => 'cancelled', 'client_id' => $this->client->id]);

        $this->assertEquals(1, Order::pending()->count());
        $this->assertEquals(1, Order::processing()->count());
        $this->assertEquals(1, Order::completed()->count());
        $this->assertEquals(1, Order::cancelled()->count());
    }

    /** @test */
    public function order_status_badge_attribute_works()
    {
        $pendingOrder = Order::factory()->create(['status' => 'pending', 'client_id' => $this->client->id]);
        $processingOrder = Order::factory()->create(['status' => 'in_progress', 'client_id' => $this->client->id]);
        $completedOrder = Order::factory()->create(['status' => 'completed', 'client_id' => $this->client->id]);
        $cancelledOrder = Order::factory()->create(['status' => 'cancelled', 'client_id' => $this->client->id]);

        $this->assertEquals('warning', $pendingOrder->status_badge);
        $this->assertEquals('info', $processingOrder->status_badge);
        $this->assertEquals('success', $completedOrder->status_badge);
        $this->assertEquals('danger', $cancelledOrder->status_badge);
    }
}
