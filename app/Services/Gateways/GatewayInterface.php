<?php

namespace App\Services\Gateways;

/**
 * @OA\Schema(
 *   schema="GatewayInterface",
 *   description="Contract for all payment gateways"
 * )
 */
interface GatewayInterface
{
    public function charge(array $data);
    public function refund($transactionId);
    public function getName();
}
