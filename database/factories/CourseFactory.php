<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);

        return [
            'user_id' => User::factory()->state(['role' => User::ROLE_TUTOR]),
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1, 99999),
            'summary' => fake()->sentence(14),
            'description' => fake()->paragraphs(3, true),
            'level' => fake()->randomElement(['beginner', 'intermediate', 'advanced']),
            'status' => Course::STATUS_DRAFT,
            'price' => 0,
        ];
    }

    public function published(): static
    {
        return $this->state(fn () => ['status' => Course::STATUS_PUBLISHED]);
    }
}
