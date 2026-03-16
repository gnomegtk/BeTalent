<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class GatewayFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->company . ' Gateway',
            'is_active' => true,
            'priority' => $this->faker->unique()->numberBetween(1, 100),
        ];
    }
}