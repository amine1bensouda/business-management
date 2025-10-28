<?php

namespace Tests\Unit\Unit;

use App\Models\Client;
use App\Models\Quote;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Delivery;
use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientModelTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function client_can_have_quotes()
    {
        $client = Client::factory()->create();
        $quote = Quote::factory()->create(['client_id' => $client->id]);

        $this->assertTrue($client->quotes->contains($quote));
        $this->assertEquals(1, $client->quotes->count());
    }

    /** @test */
    public function client_can_have_invoices()
    {
        $client = Client::factory()->create();
        $invoice = Invoice::factory()->create(['client_id' => $client->id]);

        $this->assertTrue($client->invoices->contains($invoice));
        $this->assertEquals(1, $client->invoices->count());
    }

    /** @test */
    public function client_can_have_orders()
    {
        $client = Client::factory()->create();
        $order = Order::factory()->create(['client_id' => $client->id]);

        $this->assertTrue($client->orders->contains($order));
        $this->assertEquals(1, $client->orders->count());
    }

    /** @test */
    public function client_can_have_deliveries()
    {
        $client = Client::factory()->create();
        $delivery = Delivery::factory()->create(['client_id' => $client->id]);

        $this->assertTrue($client->deliveries->contains($delivery));
        $this->assertEquals(1, $client->deliveries->count());
    }

    /** @test */
    public function client_can_have_payments()
    {
        $client = Client::factory()->create();
        $payment = Payment::factory()->create(['client_id' => $client->id]);

        $this->assertTrue($client->payments->contains($payment));
        $this->assertEquals(1, $client->payments->count());
    }

    /** @test */
    public function client_fillable_attributes_are_correct()
    {
        $client = new Client();
        $fillable = $client->getFillable();

        $expectedFillable = [
            'name', 'email', 'phone', 'address', 'city', 'postal_code', 
            'country', 'siret', 'vat_number', 'type'
        ];

        $this->assertEquals($expectedFillable, $fillable);
    }

    /** @test */
    public function client_can_be_created_with_factory()
    {
        $client = Client::factory()->create();

        $this->assertInstanceOf(Client::class, $client);
        $this->assertNotNull($client->name);
        $this->assertNotNull($client->type);
    }

    /** @test */
    public function client_can_be_created_with_minimal_data()
    {
        $client = Client::create([
            'name' => 'Test Client',
            'type' => 'individual',
        ]);

        $this->assertInstanceOf(Client::class, $client);
        $this->assertEquals('Test Client', $client->name);
        $this->assertEquals('individual', $client->type);
    }
}
