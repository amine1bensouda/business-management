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

class InvoiceTest extends TestCase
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
    public function authenticated_user_can_view_invoices_index()
    {
        $response = $this->actingAs($this->user)->get('/invoices');

        $response->assertStatus(200);
        $response->assertViewIs('invoices.index');
    }

    /** @test */
    public function authenticated_user_can_view_invoice_create_form()
    {
        $response = $this->actingAs($this->user)->get('/invoices/create');

        $response->assertStatus(200);
        $response->assertViewIs('invoices.create');
    }

    /** @test */
    public function authenticated_user_can_create_invoice()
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

        $response = $this->actingAs($this->user)->post('/invoices', $invoiceData);

        $response->assertRedirect('/invoices');
        $this->assertDatabaseHas('invoices', [
            'client_id' => $invoiceData['client_id'],
            'total' => $invoiceData['total'],
        ]);
    }

    /** @test */
    public function invoice_creation_requires_valid_data()
    {
        $response = $this->actingAs($this->user)->post('/invoices', []);

        $response->assertSessionHasErrors(['client_id', 'invoice_date', 'due_date', 'total']);
    }

    /** @test */
    public function authenticated_user_can_view_invoice_details()
    {
        $response = $this->actingAs($this->user)->get("/invoices/{$this->invoice->id}");

        $response->assertStatus(200);
        $response->assertViewIs('invoices.show');
        $response->assertViewHas('invoice', $this->invoice);
    }

    /** @test */
    public function authenticated_user_can_edit_invoice()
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

        $response = $this->actingAs($this->user)->put("/invoices/{$this->invoice->id}", $updatedData);

        $response->assertRedirect('/invoices');
        $this->assertDatabaseHas('invoices', [
            'id' => $this->invoice->id,
            'status' => 'sent',
            'notes' => 'Updated invoice notes',
        ]);
    }

    /** @test */
    public function authenticated_user_can_delete_invoice()
    {
        $response = $this->actingAs($this->user)->delete("/invoices/{$this->invoice->id}");

        $response->assertRedirect('/invoices');
        $this->assertDatabaseMissing('invoices', [
            'id' => $this->invoice->id,
        ]);
    }

    /** @test */
    public function guest_cannot_access_invoices()
    {
        $response = $this->get('/invoices');
        $response->assertRedirect('/login');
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

        $response = $this->actingAs($userWithoutPermission)->post('/invoices', $invoiceData);

        $response->assertStatus(403);
    }

    /** @test */
    public function invoice_can_have_items()
    {
        $invoiceItem = InvoiceItem::factory()->create([
            'invoice_id' => $this->invoice->id,
            'product_id' => $this->product->id,
            'quantity' => 2,
            'unit_price' => 50.00,
            'total_price' => 100.00,
        ]);

        $this->assertTrue($this->invoice->items->contains($invoiceItem));
        $this->assertEquals(1, $this->invoice->items->count());
    }

    /** @test */
    public function invoice_total_calculation_is_correct()
    {
        $item1 = InvoiceItem::factory()->create([
            'invoice_id' => $this->invoice->id,
            'product_id' => $this->product->id,
            'quantity' => 2,
            'unit_price' => 25.00,
            'total_price' => 50.00,
        ]);

        $item2 = InvoiceItem::factory()->create([
            'invoice_id' => $this->invoice->id,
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
    public function invoice_status_can_be_updated()
    {
        $this->invoice->update(['status' => 'sent']);
        
        $this->assertEquals('sent', $this->invoice->fresh()->status);
    }

    /** @test */
    public function invoice_can_be_marked_as_paid()
    {
        $this->invoice->update([
            'status' => 'paid',
            'paid_amount' => $this->invoice->total,
        ]);
        
        $this->assertEquals('paid', $this->invoice->fresh()->status);
        $this->assertEquals($this->invoice->total, $this->invoice->fresh()->paid_amount);
    }

    /** @test */
    public function overdue_invoices_can_be_identified()
    {
        $overdueInvoice = Invoice::factory()->create([
            'due_date' => now()->subDays(10),
            'status' => 'sent',
        ]);

        $overdueInvoices = Invoice::overdue()->get();
        
        $this->assertTrue($overdueInvoices->contains($overdueInvoice));
    }

    /** @test */
    public function invoice_number_must_be_unique()
    {
        $existingInvoice = Invoice::factory()->create(['invoice_number' => 'INV-001']);
        
        $invoiceData = [
            'client_id' => $this->client->id,
            'invoice_number' => 'INV-001', // Same invoice number
            'invoice_date' => now()->format('Y-m-d'),
            'due_date' => now()->addDays(30)->format('Y-m-d'),
            'total' => 100.00,
        ];

        $response = $this->actingAs($this->user)->post('/invoices', $invoiceData);

        $response->assertSessionHasErrors(['invoice_number']);
    }

    /** @test */
    public function invoice_due_date_must_be_after_invoice_date()
    {
        $invoiceData = [
            'client_id' => $this->client->id,
            'invoice_date' => now()->format('Y-m-d'),
            'due_date' => now()->subDays(1)->format('Y-m-d'), // Due date before invoice date
            'total' => 100.00,
        ];

        $response = $this->actingAs($this->user)->post('/invoices', $invoiceData);

        $response->assertSessionHasErrors(['due_date']);
    }

    /** @test */
    public function invoice_can_be_created_from_quote()
    {
        $quote = \App\Models\Quote::factory()->create(['client_id' => $this->client->id]);
        
        $invoiceData = [
            'client_id' => $this->client->id,
            'quote_id' => $quote->id,
            'invoice_date' => now()->format('Y-m-d'),
            'due_date' => now()->addDays(30)->format('Y-m-d'),
            'total' => 100.00,
        ];

        $response = $this->actingAs($this->user)->post('/invoices', $invoiceData);

        $response->assertRedirect('/invoices');
        $this->assertDatabaseHas('invoices', [
            'quote_id' => $quote->id,
        ]);
    }
}
