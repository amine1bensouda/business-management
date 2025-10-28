<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Client;
use App\Models\Product;
use App\Models\Employee;
use App\Models\Salary;
use App\Models\Payment;
use App\Models\Quote;
use App\Models\Invoice;
use App\Models\Order;

class TestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create admin user
        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'is_active' => true,
        ]);
        $admin->assignRole('admin');

        // Create regular user
        $user = User::factory()->create([
            'name' => 'Regular User',
            'email' => 'user@example.com',
            'is_active' => true,
        ]);
        $user->assignRole('employee');

        // Create clients
        $clients = Client::factory()->count(10)->create();

        // Create products
        $products = Product::factory()->count(20)->create();

        // Create employees
        $employees = Employee::factory()->count(8)->create();

        // Create salaries for employees
        foreach ($employees as $employee) {
            // Create 3-6 salary payments per employee
            Salary::factory()
                ->count(rand(3, 6))
                ->create(['employee_id' => $employee->id]);
        }

        // Create quotes
        $quotes = Quote::factory()->count(15)->create();

        // Create invoices (some from quotes)
        $invoices = Invoice::factory()->count(12)->create();

        // Create orders
        $orders = Order::factory()->count(10)->create();

        // Create payments
        foreach ($clients as $client) {
            // Create 2-5 payments per client
            Payment::factory()
                ->count(rand(2, 5))
                ->create(['client_id' => $client->id]);
        }

        // Create some payments linked to invoices
        $invoicePayments = Payment::factory()
            ->count(8)
            ->withInvoice()
            ->create();

        // Update some invoices to paid status
        foreach ($invoicePayments as $payment) {
            if ($payment->invoice) {
                $payment->invoice->update(['status' => 'paid']);
            }
        }

        $this->command->info('Test data created successfully!');
        $this->command->info('Admin: admin@example.com');
        $this->command->info('User: user@example.com');
        $this->command->info('Password: password');
    }
}






