<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    protected $model = StudyProgram::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(3, true),
            'degree' => 'Sarjana (S.Sn.)',
            'description' => collect(fake()->paragraphs(2))->implode("\n\n"),
        ];
    }
}
