<?php

namespace App\Services\Gateways;

use Illuminate\Support\Facades\Http;

/**
 * @OA\Schema(
 *   schema="GatewayOneService",
 *   description="Integration with Gateway One"
 * )
 */
class GatewayOneService implements GatewayInterface
{
    public function charge(array $data)
    {
        $response = Http::post('http://gateways-mock:3001/transactions', [
            'amount' => $data['amount'],
            'name' => $data['client']->name,
            'email' => $data['client']->email,
            'cardNumber' => $data['cardNumber'],
            'cvv' => $data['cvv'],
        ]);

        return $response->json();
    }

    public function refund($transactionId)
    {
        $response = Http::post("http://gateways-mock:3001/transactions/{$transactionId}/charge_back");
        return $response->json();
    }

    public function getName()
    {
        return 'GatewayOne';
    }
}
