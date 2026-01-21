<?php

namespace Database\Factories;

use App\Models\Drug;
use App\Models\User;
use App\Models\DrugCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Drug>
 */
class DrugFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'drug_name' => fake()->words(2, true),
            'batch_number' => fake()->unique()->bothify('BATCH-####'),
            'quantity' => fake()->numberBetween(10, 1000),
            'expiry_date' => Carbon::now()->addMonths(fake()->numberBetween(1, 24)),
            'unit_price' => fake()->randomFloat(2, 100, 10000),
            'supplier' => fake()->company(),
            'location' => fake()->words(2, true),
            'status' => 'active',
            'user_id' => User::factory(),
            'drug_category_id' => DrugCategory::factory(),
        ];
    }

    /**
     * Indicate that the drug is expired.
     */
    public function expired(): static
    {
        return $this->state(fn (array $attributes) => [
            'expiry_date' => Carbon::now()->subDays(fake()->numberBetween(1, 30)),
            'status' => 'expired',
        ]);
    }

    /**
     * Indicate that the drug is near expiry.
     */
    public function nearExpiry(): static
    {
        return $this->state(fn (array $attributes) => [
            'expiry_date' => Carbon::now()->addDays(fake()->numberBetween(1, 30)),
            'status' => 'near_expiry',
        ]);
    }
}
