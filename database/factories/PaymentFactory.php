<?php

namespace Database\Factories;

use App\Models\Payment;
use App\Models\Client;
use App\Models\Invoice;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition()
    {
        return [
            'payment_number' => 'PAY-' . date('Y') . '-' . str_pad($this->faker->unique()->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT),
            'client_id' => Client::factory(),
            'invoice_id' => null, // Will be set optionally
            'amount' => $this->faker->numberBetween(100, 5000),
            'payment_date' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'payment_method' => $this->faker->randomElement([
                'cash', 'bank_transfer', 'check', 'credit_card', 'other'
            ]),
            'reference' => $this->faker->optional()->numerify('PAY####'),
            'notes' => $this->faker->optional()->sentence,
        ];
    }

    public function withInvoice()
    {
        return $this->state(function (array $attributes) {
            return [
                'invoice_id' => Invoice::factory(),
            ];
        });
    }

    public function cash()
    {
        return $this->state(function (array $attributes) {
            return [
                'payment_method' => 'cash',
            ];
        });
    }

    public function bankTransfer()
    {
        return $this->state(function (array $attributes) {
            return [
                'payment_method' => 'bank_transfer',
            ];
        });
    }

    public function check()
    {
        return $this->state(function (array $attributes) {
            return [
                'payment_method' => 'check',
            ];
        });
    }

    public function creditCard()
    {
        return $this->state(function (array $attributes) {
            return [
                'payment_method' => 'credit_card',
            ];
        });
    }

    public function thisMonth()
    {
        return $this->state(function (array $attributes) {
            return [
                'payment_date' => $this->faker->dateTimeBetween('now - 30 days', 'now'),
            ];
        });
    }

    public function thisYear()
    {
        return $this->state(function (array $attributes) {
            return [
                'payment_date' => $this->faker->dateTimeBetween('now - 1 year', 'now'),
            ];
        });
    }
}






