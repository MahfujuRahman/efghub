<?php

namespace Database\Factories;

use App\Models\SeoMeta;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SeoMeta>
 */
class SeoMetaFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'page_key' => fake()->unique()->slug(2),
            'meta_title' => fake()->sentence(4),
            'meta_description' => fake()->sentence(12),
            'meta_keywords' => null,
            'canonical_url' => null,
        ];
    }
}
