<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Manuscript;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ManuscriptFactory extends Factory
{
    protected $model = Manuscript::class;

    public function definition(): array
    {
        return [
            'manuscript_no' => 'MSN-' . fake()->unique()->numerify('######'),
            'author_id' => User::factory(),
            'category_id' => Category::factory(),
            'editor_id' => null,
            'title' => fake()->sentence(10),
            'abstract' => fake()->paragraphs(3, true),
            'submission_date' => fake()->dateTimeBetween('-1 year', 'now'),
            'review_type' => fake()->randomElement(['single_blind', 'double_blind']),
            'open_access' => true,
            'plagiarism_score' => fake()->randomFloat(2, 0, 100),
            'citation_score' => fake()->randomFloat(2, 0, 50),
            'status' => 'draft',
            'published_at' => null,
        ];
    }

    public function submitted(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'submitted',
        ]);
    }

    public function underReview(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'under_review',
        ]);
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'approved',
        ]);
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'published',
            'published_at' => now(),
        ]);
    }
}
