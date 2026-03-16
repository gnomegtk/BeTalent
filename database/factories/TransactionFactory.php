<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Transaction;
use App\Models\Client;
use App\Models\Gateway;

/**
 * @extends Factory<Transaction>
 */
class TransactionFactory extends Factory
{
    protected $model = Transaction::class;

    public function definition(): array
    {
        return [
            'client_id'        => Client::factory(),
            'gateway_id'       => Gateway::factory(),
            'external_id'      => uniqid('txn_', true),
            'status'           => 'PENDING',
            'amount'           => $this->faker->numberBetween(100, 10000),
            'card_last_numbers'=> (string)$this->faker->numberBetween(1000, 9999),
        ];
    }
}
