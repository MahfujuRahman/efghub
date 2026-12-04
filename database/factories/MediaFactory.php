<?php

namespace Database\Factories;

use App\Enums\MediaTypeEnum;
use App\Models\Media;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Media>
 */
class MediaFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->uuid().'.png';

        return [
            'storage' => 'testing',
            'src' => 'media/banner/'.$name,
            'path' => 'media/banner',
            'extension' => 'png',
            'size' => '1024',
            'type' => MediaTypeEnum::Image,
            'original_file' => $name,
            'variants' => null,
        ];
    }
}
