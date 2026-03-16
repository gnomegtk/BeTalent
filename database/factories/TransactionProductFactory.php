<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\TransactionProduct;
use App\Models\Transaction;
use App\Models\Product;

/**
 * @extends Factory<TransactionProduct>
 */
class TransactionProductFactory extends Factory
{
    protected $model = TransactionProduct::class;

    public function definition(): array
    {
        return [
            'transaction_id' => Transaction::factory(),
            'product_id'     => Product::factory(),
            'quantity'       => $this->faker->numberBetween(1, 5),
        ];
    }
}
