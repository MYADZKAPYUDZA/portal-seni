<?php

namespace Database\Factories;

use App\Models\Artwork;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Artwork>
 */
class ArtworkFactory extends Factory
{
    protected $model = Artwork::class;

    public function definition(): array
    {
        return [
            'title' => fake()->unique()->sentence(3),
            'artist_name' => fake()->name(),
            'category' => fake()->randomElement(['Seni Lukis', 'Seni Patung', 'Kriya & Tekstil', 'Fotografi', 'Media Baru']),
            'year' => fake()->numberBetween(2020, 2026),
            'description' => collect(fake()->paragraphs(2))->implode("\n\n"),
            'image_path' => null,
            'is_featured' => false,
        ];
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }
}
