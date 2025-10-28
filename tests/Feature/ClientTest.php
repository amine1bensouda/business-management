<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ClientTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $user;
    protected $client;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create roles and permissions
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
        
        // Create user with permissions
        $this->user = User::factory()->create();
        $this->user->assignRole('admin');
        
        // Create test client
        $this->client = Client::factory()->create();
    }

    /** @test */
    public function authenticated_user_can_view_clients_index()
    {
        $response = $this->actingAs($this->user)->get('/clients');

        $response->assertStatus(200);
        $response->assertViewIs('clients.index');
    }

    /** @test */
    public function authenticated_user_can_view_client_create_form()
    {
        $response = $this->actingAs($this->user)->get('/clients/create');

        $response->assertStatus(200);
        $response->assertViewIs('clients.create');
    }

    /** @test */
    public function authenticated_user_can_create_client()
    {
        $clientData = [
            'name' => $this->faker->name,
            'email' => $this->faker->unique()->safeEmail,
            'phone' => $this->faker->phoneNumber,
            'address' => $this->faker->address,
            'city' => $this->faker->city,
            'postal_code' => $this->faker->postcode,
            'country' => 'France',
            'type' => 'individual',
        ];

        $response = $this->actingAs($this->user)->post('/clients', $clientData);

        $response->assertRedirect('/clients');
        $this->assertDatabaseHas('clients', [
            'name' => $clientData['name'],
            'email' => $clientData['email'],
        ]);
    }

    /** @test */
    public function client_creation_requires_valid_data()
    {
        $response = $this->actingAs($this->user)->post('/clients', []);

        $response->assertSessionHasErrors(['name', 'type']);
    }

    /** @test */
    public function authenticated_user_can_view_client_details()
    {
        $response = $this->actingAs($this->user)->get("/clients/{$this->client->id}");

        $response->assertStatus(200);
        $response->assertViewIs('clients.show');
        $response->assertViewHas('client', $this->client);
    }

    /** @test */
    public function authenticated_user_can_edit_client()
    {
        $updatedData = [
            'name' => 'Updated Client Name',
            'email' => $this->client->email,
            'phone' => $this->client->phone,
            'address' => $this->client->address,
            'city' => $this->client->city,
            'postal_code' => $this->client->postal_code,
            'country' => $this->client->country,
            'type' => $this->client->type,
        ];

        $response = $this->actingAs($this->user)->put("/clients/{$this->client->id}", $updatedData);

        $response->assertRedirect('/clients');
        $this->assertDatabaseHas('clients', [
            'id' => $this->client->id,
            'name' => 'Updated Client Name',
        ]);
    }

    /** @test */
    public function authenticated_user_can_delete_client()
    {
        $response = $this->actingAs($this->user)->delete("/clients/{$this->client->id}");

        $response->assertRedirect('/clients');
        $this->assertDatabaseMissing('clients', [
            'id' => $this->client->id,
        ]);
    }

    /** @test */
    public function guest_cannot_access_clients()
    {
        $response = $this->get('/clients');
        $response->assertRedirect('/login');
    }

    /** @test */
    public function user_without_permission_cannot_create_client()
    {
        /** @var User $userWithoutPermission */
        $userWithoutPermission = User::factory()->create();
        $userWithoutPermission->assignRole('employee');

        $clientData = [
            'name' => $this->faker->name,
            'type' => 'individual',
        ];

        $response = $this->actingAs($userWithoutPermission)->post('/clients', $clientData);

        $response->assertStatus(403);
    }
}
