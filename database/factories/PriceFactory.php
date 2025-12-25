<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Price>
 */
class PriceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'tier' => $this->faker->word,
            'price' => $this->faker->numberBetween(100000, 600000),
        ];
    }

    public function withTierAndPriceSequence()
    {
        return $this->state(new Sequence(
            ['tier' => 'Tier 1', 'price' => 199000],
            ['tier' => 'Tier 2', 'price' => 279000],
            ['tier' => 'Tier 3', 'price' => 319000],
            ['tier' => 'Tier 4', 'price' => 349000],
            ['tier' => 'Tier 5', 'price' => 399000],
            ['tier' => 'Tier 6', 'price' => 449000],
            ['tier' => 'Tier 7', 'price' => 499000],
            ['tier' => 'Tier 8', 'price' => 549000],
            ['tier' => 'Tier 9', 'price' => 599000],
        ));
    }
}
