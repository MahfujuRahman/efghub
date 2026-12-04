<?php

namespace Database\Factories;

use App\Enums\BannerPositionEnum;
use App\Enums\BannerSegmentEnum;
use App\Enums\StatusEnum;
use App\Models\Banner;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Banner>
 */
class BannerFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'subtitle' => fake()->sentence(8),
            'button_text' => 'Open an account',
            'media_id' => null,
            'link_url' => '/apply',
            'position' => BannerPositionEnum::Hero,
            'segment' => BannerSegmentEnum::Both,
            'sort_order' => fake()->numberBetween(0, 20),
            'starts_at' => null,
            'ends_at' => null,
            'status' => StatusEnum::Active,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => StatusEnum::Inactive,
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn (array $attributes): array => [
            'starts_at' => now()->subMonth(),
            'ends_at' => now()->subDay(),
        ]);
    }

    public function scheduled(): static
    {
        return $this->state(fn (array $attributes): array => [
            'starts_at' => now()->addDay(),
        ]);
    }
}
