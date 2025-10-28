<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
    }

    /** @test */
    public function user_can_view_payments_list()
    {
        $user = User::factory()->create();
        $user->assignRole('employee');

        Payment::factory()->count(3)->create();

        $response = $this->actingAs($user)->get('/payments');

        $response->assertStatus(200);
        $response->assertViewIs('payments.index');
    }

    /** @test */
    public function user_can_create_payment()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');

        $client = Client::factory()->create();

        $paymentData = [
            'client_id' => $client->id,
            'amount' => 1500.00,
            'payment_date' => now()->format('Y-m-d'),
            'payment_method' => 'bank_transfer',
            'reference' => 'PAY123',
            'notes' => 'Payment for services',
        ];

        $response = $this->actingAs($user)->post('/payments', $paymentData);

        $response->assertRedirect('/payments');
        $this->assertDatabaseHas('payments', [
            'client_id' => $client->id,
            'amount' => 1500.00,
        ]);
    }

    /** @test */
    public function user_can_create_payment_with_invoice()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');

        $client = Client::factory()->create();
        $invoice = Invoice::factory()->create(['client_id' => $client->id, 'total' => 2000.00]);

        $paymentData = [
            'client_id' => $client->id,
            'invoice_id' => $invoice->id,
            'amount' => 2000.00,
            'payment_date' => now()->format('Y-m-d'),
            'payment_method' => 'bank_transfer',
            'reference' => 'PAY123',
        ];

        $response = $this->actingAs($user)->post('/payments', $paymentData);

        $response->assertRedirect('/payments');
        $this->assertDatabaseHas('payments', [
            'client_id' => $client->id,
            'invoice_id' => $invoice->id,
            'amount' => 2000.00,
        ]);

        // Check that invoice status is updated to paid
        $this->assertDatabaseHas('invoices', [
            'id' => $invoice->id,
            'status' => 'paid',
        ]);
    }

    /** @test */
    public function user_can_view_payment_details()
    {
        $user = User::factory()->create();
        $user->assignRole('employee');

        $payment = Payment::factory()->create();

        $response = $this->actingAs($user)->get("/payments/{$payment->id}");

        $response->assertStatus(200);
        $response->assertViewIs('payments.show');
        $response->assertViewHas('payment', $payment);
    }

    /** @test */
    public function user_can_update_payment()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');

        $payment = Payment::factory()->create();

        $updateData = [
            'client_id' => $payment->client_id,
            'amount' => 2000.00,
            'payment_date' => $payment->payment_date->format('Y-m-d'),
            'payment_method' => 'cash',
            'reference' => 'PAY456',
            'notes' => 'Updated payment',
        ];

        $response = $this->actingAs($user)->put("/payments/{$payment->id}", $updateData);

        $response->assertRedirect('/payments');
        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'amount' => 2000.00,
            'payment_method' => 'cash',
        ]);
    }

    /** @test */
    public function user_can_delete_payment()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');

        $payment = Payment::factory()->create();

        $response = $this->actingAs($user)->delete("/payments/{$payment->id}");

        $response->assertRedirect('/payments');
        $this->assertDatabaseMissing('payments', [
            'id' => $payment->id,
        ]);
    }

    /** @test */
    public function payment_creation_requires_valid_data()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');

        $response = $this->actingAs($user)->post('/payments', []);

        $response->assertSessionHasErrors(['client_id', 'amount', 'payment_date', 'payment_method']);
    }

    /** @test */
    public function payment_amount_must_be_positive()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');

        $client = Client::factory()->create();

        $paymentData = [
            'client_id' => $client->id,
            'amount' => -100, // Negative amount
            'payment_date' => now()->format('Y-m-d'),
            'payment_method' => 'bank_transfer',
        ];

        $response = $this->actingAs($user)->post('/payments', $paymentData);

        $response->assertSessionHasErrors(['amount']);
    }

    /** @test */
    public function payment_client_must_exist()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');

        $paymentData = [
            'client_id' => 999, // Non-existent client
            'amount' => 1500.00,
            'payment_date' => now()->format('Y-m-d'),
            'payment_method' => 'bank_transfer',
        ];

        $response = $this->actingAs($user)->post('/payments', $paymentData);

        $response->assertSessionHasErrors(['client_id']);
    }

    /** @test */
    public function payment_method_must_be_valid()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');

        $client = Client::factory()->create();

        $paymentData = [
            'client_id' => $client->id,
            'amount' => 1500.00,
            'payment_date' => now()->format('Y-m-d'),
            'payment_method' => 'invalid_method',
        ];

        $response = $this->actingAs($user)->post('/payments', $paymentData);

        $response->assertSessionHasErrors(['payment_method']);
    }
}






