<?php

namespace App\Services\Gateways;

/**
 * Interface for Payment Gateway implementations.
 * Demonstrates modularity and ease of adding new gateways.
 */
interface PaymentGatewayInterface
{
    /**
     * Process the payment with the provider's specific logic.
     * @param array $data
     * @return array [success => bool, transaction_id => string]
     */
    public function processPayment(array $data): array;

    /**
     * Refund a transaction.
     * @param string $transactionId
     * @return bool
     */
    public function refund(string $transactionId): bool;
}