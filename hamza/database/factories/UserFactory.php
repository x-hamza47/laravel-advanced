<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'age' => fake()->numberBetween(13, 50),
            'role' => fake()->randomElement(['admin', 'guest']),
            'password' => '123',
            'city' => fake()->randomElement(['Karachi', 'Lahore', 'Islamabad']),
            'status' => fake()->numberBetween(0, 1),
        ];
    }


}
