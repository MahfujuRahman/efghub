<?php

namespace Database\Factories;

use App\Enums\FaqCategoryEnum;
use App\Enums\StatusEnum;
use App\Models\Faq;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Faq>
 */
class FaqFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'question' => rtrim(fake()->sentence(), '.').'?',
            'answer' => '<p>'.fake()->paragraph().'</p>',
            'category' => fake()->randomElement(FaqCategoryEnum::cases()),
            'sort_order' => fake()->numberBetween(0, 50),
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
