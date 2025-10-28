<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Client;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ApiInvoiceTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $user;
    protected $client;
    protected $product;
    protected $invoice;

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
        $this->invoice = Invoice::factory()->create(['client_id' => $this->client->id]);
    }

    /** @test */
    public function authenticated_user_can_get_invoices_list()
    {
        $response = $this->actingAs($this->user, 'sanctum')
                        ->getJson('/api/invoices');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        '*' => [
                            'id',
                            'invoice_number',
                            'client_id',
                            'invoice_date',
                            'due_date',
                            'status',
                            'subtotal',
                            'vat_amount',
                            'total',
                            'paid_amount',
                            'created_at',
                            'updated_at'
                        ]
                    ]
                ]);
    }

    /** @test */
    public function authenticated_user_can_create_invoice_via_api()
    {
        $invoiceData = [
            'client_id' => $this->client->id,
            'invoice_date' => now()->format('Y-m-d'),
            'due_date' => now()->addDays(30)->format('Y-m-d'),
            'status' => 'draft',
            'subtotal' => 100.00,
            'vat_amount' => 20.00,
            'total' => 120.00,
            'notes' => 'Test invoice notes',
            'terms' => 'Payment terms: 30 days',
        ];

        $response = $this->actingAs($this->user, 'sanctum')
                        ->postJson('/api/invoices', $invoiceData);

        $response->assertStatus(201)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'id',
                        'invoice_number',
                        'client_id',
                        'invoice_date',
                        'due_date',
                        'status',
                        'subtotal',
                        'vat_amount',
                        'total',
                        'paid_amount',
                        'created_at',
                        'updated_at'
                    ]
                ]);

        $this->assertDatabaseHas('invoices', [
            'client_id' => $invoiceData['client_id'],
            'total' => $invoiceData['total'],
        ]);
    }

    /** @test */
    public function invoice_creation_requires_valid_data()
    {
        $response = $this->actingAs($this->user, 'sanctum')
                        ->postJson('/api/invoices', []);

        $response->assertStatus(422)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'errors'
                ]);
    }

    /** @test */
    public function authenticated_user_can_get_single_invoice()
    {
        $response = $this->actingAs($this->user, 'sanctum')
                        ->getJson("/api/invoices/{$this->invoice->id}");

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        'id',
                        'invoice_number',
                        'client_id',
                        'invoice_date',
                        'due_date',
                        'status',
                        'subtotal',
                        'vat_amount',
                        'total',
                        'paid_amount',
                        'created_at',
                        'updated_at'
                    ]
                ]);
    }

    /** @test */
    public function authenticated_user_can_update_invoice()
    {
        $updatedData = [
            'client_id' => $this->invoice->client_id,
            'invoice_date' => $this->invoice->invoice_date->format('Y-m-d'),
            'due_date' => $this->invoice->due_date->format('Y-m-d'),
            'status' => 'sent',
            'subtotal' => $this->invoice->subtotal,
            'vat_amount' => $this->invoice->vat_amount,
            'total' => $this->invoice->total,
            'notes' => 'Updated invoice notes',
            'terms' => $this->invoice->terms,
        ];

        $response = $this->actingAs($this->user, 'sanctum')
                        ->putJson("/api/invoices/{$this->invoice->id}", $updatedData);

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'id',
                        'invoice_number',
                        'client_id',
                        'invoice_date',
                        'due_date',
                        'status',
                        'subtotal',
                        'vat_amount',
                        'total',
                        'paid_amount',
                        'created_at',
                        'updated_at'
                    ]
                ]);

        $this->assertDatabaseHas('invoices', [
            'id' => $this->invoice->id,
            'status' => 'sent',
            'notes' => 'Updated invoice notes',
        ]);
    }

    /** @test */
    public function authenticated_user_can_delete_invoice()
    {
        $response = $this->actingAs($this->user, 'sanctum')
                        ->deleteJson("/api/invoices/{$this->invoice->id}");

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Invoice deleted successfully'
                ]);

        $this->assertDatabaseMissing('invoices', [
            'id' => $this->invoice->id,
        ]);
    }

    /** @test */
    public function unauthenticated_user_cannot_access_invoices_api()
    {
        $response = $this->getJson('/api/invoices');
        $response->assertStatus(401);
    }

    /** @test */
    public function user_without_permission_cannot_create_invoice()
    {
        /** @var User $userWithoutPermission */
        $userWithoutPermission = User::factory()->create();
        $userWithoutPermission->assignRole('employee');

        $invoiceData = [
            'client_id' => $this->client->id,
            'total' => 100.00,
        ];

        $response = $this->actingAs($userWithoutPermission, 'sanctum')
                        ->postJson('/api/invoices', $invoiceData);

        $response->assertStatus(403);
    }

    /** @test */
    public function invoice_can_be_created_with_items()
    {
        $invoiceData = [
            'client_id' => $this->client->id,
            'invoice_date' => now()->format('Y-m-d'),
            'due_date' => now()->addDays(30)->format('Y-m-d'),
            'status' => 'draft',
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
                        ->postJson('/api/invoices', $invoiceData);

        $response->assertStatus(201);
        
        $invoice = Invoice::latest()->first();
        $this->assertEquals(1, $invoice->items->count());
    }

    /** @test */
    public function invoice_status_can_be_updated_via_api()
    {
        $response = $this->actingAs($this->user, 'sanctum')
                        ->patchJson("/api/invoices/{$this->invoice->id}/status", [
                            'status' => 'sent'
                        ]);

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Invoice status updated successfully'
                ]);

        $this->assertEquals('sent', $this->invoice->fresh()->status);
    }

    /** @test */
    public function invoice_can_be_marked_as_paid_via_api()
    {
        $response = $this->actingAs($this->user, 'sanctum')
                        ->patchJson("/api/invoices/{$this->invoice->id}/payment", [
                            'paid_amount' => $this->invoice->total,
                            'status' => 'paid'
                        ]);

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Payment recorded successfully'
                ]);

        $this->assertEquals('paid', $this->invoice->fresh()->status);
        $this->assertEquals($this->invoice->total, $this->invoice->fresh()->paid_amount);
    }

    /** @test */
    public function invoice_search_works_correctly()
    {
        $searchInvoice = Invoice::factory()->create([
            'invoice_number' => 'INV-SEARCH-001',
            'client_id' => $this->client->id
        ]);

        $response = $this->actingAs($this->user, 'sanctum')
                        ->getJson('/api/invoices?search=INV-SEARCH');

        $response->assertStatus(200)
                ->assertJsonFragment([
                    'invoice_number' => 'INV-SEARCH-001'
                ]);
    }

    /** @test */
    public function invoice_filtering_by_status_works()
    {
        $draftInvoice = Invoice::factory()->create(['status' => 'draft', 'client_id' => $this->client->id]);
        $paidInvoice = Invoice::factory()->create(['status' => 'paid', 'client_id' => $this->client->id]);

        $response = $this->actingAs($this->user, 'sanctum')
                        ->getJson('/api/invoices?status=draft');

        $response->assertStatus(200);
        
        $invoices = $response->json('data');
        $this->assertTrue(collect($invoices)->every(function ($invoice) {
            return $invoice['status'] === 'draft';
        }));
    }

    /** @test */
    public function overdue_invoices_can_be_filtered()
    {
        $overdueInvoice = Invoice::factory()->create([
            'due_date' => now()->subDays(10),
            'status' => 'sent',
            'client_id' => $this->client->id
        ]);

        $response = $this->actingAs($this->user, 'sanctum')
                        ->getJson('/api/invoices?overdue=true');

        $response->assertStatus(200);
        
        $invoices = $response->json('data');
        $this->assertTrue(collect($invoices)->contains(function ($invoice) use ($overdueInvoice) {
            return $invoice['id'] === $overdueInvoice->id;
        }));
    }

    /** @test */
    public function invoice_filtering_by_client_works()
    {
        $anotherClient = Client::factory()->create();
        $clientInvoice = Invoice::factory()->create(['client_id' => $this->client->id]);
        $anotherInvoice = Invoice::factory()->create(['client_id' => $anotherClient->id]);

        $response = $this->actingAs($this->user, 'sanctum')
                        ->getJson("/api/invoices?client_id={$this->client->id}");

        $response->assertStatus(200);
        
        $invoices = $response->json('data');
        $this->assertTrue(collect($invoices)->every(function ($invoice) {
            return $invoice['client_id'] === $this->client->id;
        }));
    }

    /** @test */
    public function invoice_date_range_filtering_works()
    {
        $recentInvoice = Invoice::factory()->create([
            'invoice_date' => now()->subDays(5),
            'client_id' => $this->client->id
        ]);
        $oldInvoice = Invoice::factory()->create([
            'invoice_date' => now()->subDays(30),
            'client_id' => $this->client->id
        ]);

        $response = $this->actingAs($this->user, 'sanctum')
                        ->getJson('/api/invoices?date_from=' . now()->subDays(10)->format('Y-m-d') . '&date_to=' . now()->format('Y-m-d'));

        $response->assertStatus(200);
        
        $invoices = $response->json('data');
        $this->assertTrue(collect($invoices)->contains(function ($invoice) use ($recentInvoice) {
            return $invoice['id'] === $recentInvoice->id;
        }));
    }

    /** @test */
    public function invoice_pagination_works()
    {
        // Create multiple invoices
        Invoice::factory()->count(15)->create(['client_id' => $this->client->id]);

        $response = $this->actingAs($this->user, 'sanctum')
                        ->getJson('/api/invoices?page=1&per_page=10');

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
    public function invoice_can_be_created_from_quote_via_api()
    {
        $quote = \App\Models\Quote::factory()->create(['client_id' => $this->client->id]);
        
        $invoiceData = [
            'client_id' => $this->client->id,
            'quote_id' => $quote->id,
            'invoice_date' => now()->format('Y-m-d'),
            'due_date' => now()->addDays(30)->format('Y-m-d'),
            'total' => 100.00,
        ];

        $response = $this->actingAs($this->user, 'sanctum')
                        ->postJson('/api/invoices', $invoiceData);

        $response->assertStatus(201);
        $this->assertDatabaseHas('invoices', [
            'quote_id' => $quote->id,
        ]);
    }

    /** @test */
    public function invoice_number_must_be_unique_in_api()
    {
        $existingInvoice = Invoice::factory()->create(['invoice_number' => 'INV-001', 'client_id' => $this->client->id]);
        
        $invoiceData = [
            'client_id' => $this->client->id,
            'invoice_number' => 'INV-001', // Same invoice number
            'invoice_date' => now()->format('Y-m-d'),
            'due_date' => now()->addDays(30)->format('Y-m-d'),
            'total' => 100.00,
        ];

        $response = $this->actingAs($this->user, 'sanctum')
                        ->postJson('/api/invoices', $invoiceData);

        $response->assertStatus(422)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'errors' => [
                        'invoice_number'
                    ]
                ]);
    }
}
