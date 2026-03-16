<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\Client;
use App\Models\Product;
use App\Services\Gateways\GatewayManager;

/**
 * @OA\Schema(
 *   schema="TransactionService",
 *   description="Handles business rules for transactions"
 * )
 */
class TransactionService
{
    private $gatewayManager;

    public function __construct(GatewayManager $gatewayManager)
    {
        $this->gatewayManager = $gatewayManager;
    }

    public function createTransaction(Client $client, array $data)
    {
        $products = $data['products'] ?? [];
        $gatewayId = $data['gateway_id'];

        $amount = 0;
        foreach ($products as $p) {
            $product = Product::find($p['product_id'] ?? $p['id']);
            if ($product) {
                $amount += $p['quantity'] * $product->amount;
            }
        }

        $cardLastNumbers = substr($data['cardNumber'], -4);

        $transaction = Transaction::create([
            'client_id'        => $client->id,
            'gateway_id'       => $gatewayId,
            'amount'           => $amount,
            'status'           => 'PENDING',
            'external_id'      => uniqid('txn_', true),
            'card_last_numbers'=> $cardLastNumbers,
        ]);

        $gateway = $this->gatewayManager->resolveGateway((string)$gatewayId);
        $response = $gateway->charge([
            'amount'   => $amount,
            'client'   => $client,
            'products' => $products,
        ]);

        $transaction->update(['status' => $response['status']]);

        return $transaction;
    }
}
