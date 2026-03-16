<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiEndpointsTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function products_crud()
    {
        // Create an ADMIN user because Level 3 requires roles for CRUD
        $user = User::factory()->create(['role' => 'ADMIN']);

        $response = $this->actingAs($user)->postJson('/api/products', [
            'name'   => 'Test Product',
            'amount' => 100
        ]);

        $response->assertStatus(201);
        
        $response = $this->getJson('/api/products');
        $response->assertStatus(200);
    }
}