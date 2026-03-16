<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'email'    => $this->faker->unique()->safeEmail(),
            'password' => bcrypt('password'),
            'role'     => 'USER',
        ];
    }
}
