<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Gateway;
use App\Models\Product;
use App\Models\Client;

class PurchaseTest extends TestCase
{
    use RefreshDatabase; // Ensures a clean database for each test to avoid ID conflicts

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_purchase_fails_with_invalid_client()
    {
        $gateway = Gateway::factory()->create();
        $product = Product::factory()->create();

        $response = $this->postJson('/api/purchase', [
            'client_id'  => 9999, // Non-existent ID
            'gateway_id' => $gateway->id,
            'cardNumber' => '1234567812345678',
            'cvv'        => '010',
            'products'   => [
                ['product_id' => $product->id, 'quantity' => 1]
            ]
        ]);

        // Should return 404 because the validation passes but the model is not found
        $response->assertStatus(404);
    }

    public function test_purchase_fails_with_invalid_gateway()
    {
        $client = Client::factory()->create();
        $product = Product::factory()->create();

        $response = $this->postJson('/api/purchase', [
            'client_id'  => $client->id,
            'gateway_id' => 9999, // Non-existent ID
            'cardNumber' => '1234567812345678',
            'cvv'        => '010',
            'products'   => [
                ['product_id' => $product->id, 'quantity' => 1]
            ]
        ]);

        $response->assertStatus(404);
    }
}