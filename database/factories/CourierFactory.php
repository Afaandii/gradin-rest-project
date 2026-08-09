<?php

namespace Database\Factories;

use App\Models\Courier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Courier>
 */
class CourierFactory extends Factory
{
    protected $model = Courier::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'full_name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'address' => fake()->address(),
            'vechile_type' => fake()->randomElement(['Motor', 'Mobil', 'Sepeda', 'Truk']),
            'license_plate' => 'B ' . fake()->numberBetween(1000, 9999) . ' ' . fake()->lexify('???'),
            'level' => fake()->numberBetween(1, 5),
            'rating' => fake()->randomFloat(2, 1, 5),
            'task_status' => fake()->randomElement(['available', 'on_delivery', 'resting']),
            'courier_status' => fake()->randomElement(['active', 'inactive', 'suspended']),
            'is_active' => true,
        ];
    }
}
