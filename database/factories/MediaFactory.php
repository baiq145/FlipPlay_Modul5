<?php

namespace Database\Factories;

use App\Models\Media;
use Illuminate\Database\Eloquent\Factories\Factory;

class MediaFactory extends Factory
{
    protected $model = Media::class;

    public function definition(): array
    {
        return [
            'title' => fake()->unique()->sentence(3),
            'type' => fake()->randomElement(['Anime', 'Drama', 'Manga', 'Film']),
            'genre' => fake()->randomElement(['Action', 'Comedy', 'Romance', 'Thriller']),
            'description' => fake()->sentence(12),
            'release_year' => fake()->numberBetween(2000, 2026),
        ];
    }
}
