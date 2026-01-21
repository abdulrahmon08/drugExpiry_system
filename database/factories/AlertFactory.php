<?php

namespace Database\Factories;

use App\Models\Alert;
use App\Models\Drug;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Alert>
 */
class AlertFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'alert_type' => fake()->randomElement(['expired', 'near_expiry']),
            'alert_message' => fake()->sentence(),
            'drug_id' => Drug::factory(),
            'status' => 'active',
        ];
    }

    /**
     * Indicate that the alert is resolved.
     */
    public function resolved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'resolved',
            'resolved_at' => now(),
        ]);
    }

    /**
     * Indicate that the alert is dismissed.
     */
    public function dismissed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'dismissed',
            'resolved_at' => now(),
        ]);
    }
}
