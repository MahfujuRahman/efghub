<?php

namespace Database\Factories;

use App\Enums\MenuLocationEnum;
use App\Enums\StatusEnum;
use App\Models\MenuItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MenuItem>
 */
class MenuItemFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'location' => MenuLocationEnum::FooterHelp,
            'label' => fake()->words(2, true),
            'url' => '/faq',
            'icon' => null,
            'sort_order' => fake()->numberBetween(0, 20),
            'status' => StatusEnum::Active,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => StatusEnum::Inactive,
        ]);
    }
}
