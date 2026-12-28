<?php

namespace Database\Factories;

use App\Models\Exhibition;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Exhibition>
 */
class ExhibitionFactory extends Factory
{
    protected $model = Exhibition::class;

    public function definition(): array
    {
        $start = fake()->dateTimeBetween('+1 week', '+6 months');

        return [
            'title' => fake()->unique()->sentence(4),
            'description' => collect(fake()->paragraphs(3))->implode("\n\n"),
            'location' => 'Galeri Utama ISBN',
            'start_date' => $start->format('Y-m-d'),
            'end_date' => date('Y-m-d', strtotime($start->format('Y-m-d').' +45 days')),
            'poster_path' => null,
        ];
    }

    public function ongoing(): static
    {
        return $this->state(fn (array $attributes) => [
            'start_date' => now()->subDays(10)->toDateString(),
            'end_date' => now()->addDays(20)->toDateString(),
        ]);
    }

    public function finished(): static
    {
        return $this->state(fn (array $attributes) => [
            'start_date' => now()->subDays(60)->toDateString(),
            'end_date' => now()->subDays(30)->toDateString(),
        ]);
    }
}
