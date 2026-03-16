<?php

namespace App\Services\Gateways;

use Illuminate\Support\Facades\Http;

/**
 * @OA\Schema(
 *   schema="GatewayTwoService",
 *   description="Integration with Gateway Two"
 * )
 */
class GatewayTwoService implements GatewayInterface
{
    private $headers = [
        'Gateway-Auth-Token' => 'tk_f2198cc671b5289fa856',
        'Gateway-Auth-Secret' => '3d15e8ed6131446ea7e3456728b1211f'
    ];

    public function charge(array $data)
    {
        $response = Http::withHeaders($this->headers)->post('http://gateways-mock:3002/transacoes', [
            'valor' => $data['amount'],
            'nome' => $data['client']->name,
            'email' => $data['client']->email,
            'numeroCartao' => $data['cardNumber'],
            'cvv' => $data['cvv'],
        ]);

        return $response->json();
    }

    public function refund($transactionId)
    {
        $response = Http::withHeaders($this->headers)->post('http://gateways-mock:3002/transacoes/reembolso', [
            'id' => $transactionId,
        ]);

        return $response->json();
    }

    public function getName()
    {
        return 'GatewayTwo';
    }
}
