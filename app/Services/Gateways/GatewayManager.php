<?php

namespace App\Services\Gateways;

use InvalidArgumentException;

/**
 * @OA\Schema(
 *   schema="GatewayManager",
 *   description="Resolves gateways dynamically by name or ID"
 * )
 */
class GatewayManager
{
    /**
     * @var GatewayInterface[]
     */
    private $gateways = [];

    public function registerGateway(GatewayInterface $gateway)
    {
        // Register by name
        $this->gateways[$gateway->getName()] = $gateway;

        // Register by ID if available
        if (method_exists($gateway, 'getId')) {
            $this->gateways[$gateway->getId()] = $gateway;
        }
    }

    /**
     * Resolve a gateway by name or ID.
     *
     * @param string|int $key
     * @return GatewayInterface
     */
    public function resolveGateway($key)
    {
        if (!isset($this->gateways[$key])) {
            throw new InvalidArgumentException("Unknown gateway: {$key}");
        }
        return $this->gateways[$key];
    }

    public function allGateways()
    {
        return $this->gateways;
    }
}
