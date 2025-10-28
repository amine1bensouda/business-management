<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ApiClientTest extends TestCase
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
    public function authenticated_user_can_get_clients_list()
    {
        $response = $this->actingAs($this->user, 'sanctum')
                        ->getJson('/api/clients');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        '*' => [
                            'id',
                            'name',
                            'email',
                            'phone',
                            'type',
                            'created_at',
                            'updated_at'
                        ]
                    ]
                ]);
    }

    /** @test */
    public function authenticated_user_can_create_client_via_api()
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

        $response = $this->actingAs($this->user, 'sanctum')
                        ->postJson('/api/clients', $clientData);

        $response->assertStatus(201)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'id',
                        'name',
                        'email',
                        'phone',
                        'type',
                        'created_at',
                        'updated_at'
                    ]
                ]);

        $this->assertDatabaseHas('clients', [
            'name' => $clientData['name'],
            'email' => $clientData['email'],
        ]);
    }

    /** @test */
    public function client_creation_requires_valid_data()
    {
        $response = $this->actingAs($this->user, 'sanctum')
                        ->postJson('/api/clients', []);

        $response->assertStatus(422)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'errors'
                ]);
    }

    /** @test */
    public function authenticated_user_can_get_single_client()
    {
        $response = $this->actingAs($this->user, 'sanctum')
                        ->getJson("/api/clients/{$this->client->id}");

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        'id',
                        'name',
                        'email',
                        'phone',
                        'type',
                        'created_at',
                        'updated_at'
                    ]
                ]);
    }

    /** @test */
    public function authenticated_user_can_update_client()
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

        $response = $this->actingAs($this->user, 'sanctum')
                        ->putJson("/api/clients/{$this->client->id}", $updatedData);

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'id',
                        'name',
                        'email',
                        'phone',
                        'type',
                        'created_at',
                        'updated_at'
                    ]
                ]);

        $this->assertDatabaseHas('clients', [
            'id' => $this->client->id,
            'name' => 'Updated Client Name',
        ]);
    }

    /** @test */
    public function authenticated_user_can_delete_client()
    {
        $response = $this->actingAs($this->user, 'sanctum')
                        ->deleteJson("/api/clients/{$this->client->id}");

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Client deleted successfully'
                ]);

        $this->assertDatabaseMissing('clients', [
            'id' => $this->client->id,
        ]);
    }

    /** @test */
    public function unauthenticated_user_cannot_access_clients_api()
    {
        $response = $this->getJson('/api/clients');
        $response->assertStatus(401);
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

        $response = $this->actingAs($userWithoutPermission, 'sanctum')
                        ->postJson('/api/clients', $clientData);

        $response->assertStatus(403);
    }

    /** @test */
    public function client_search_works_correctly()
    {
        $searchClient = Client::factory()->create(['name' => 'Search Test Client']);

        $response = $this->actingAs($this->user, 'sanctum')
                        ->getJson('/api/clients?search=Search Test');

        $response->assertStatus(200)
                ->assertJsonFragment([
                    'name' => 'Search Test Client'
                ]);
    }

    /** @test */
    public function client_filtering_by_type_works()
    {
        $individualClient = Client::factory()->create(['type' => 'individual']);
        $companyClient = Client::factory()->create(['type' => 'company']);

        $response = $this->actingAs($this->user, 'sanctum')
                        ->getJson('/api/clients?type=individual');

        $response->assertStatus(200);
        
        $clients = $response->json('data');
        $this->assertTrue(collect($clients)->every(function ($client) {
            return $client['type'] === 'individual';
        }));
    }
}
