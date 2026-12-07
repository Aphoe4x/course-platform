<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Lesson>
 */
class LessonFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);

        return [
            'course_id' => Course::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1, 99999),
            'summary' => fake()->sentence(10),
            'content' => fake()->paragraphs(2, true),
            'video_path' => null,
            'position' => fake()->numberBetween(1, 10),
            'duration_minutes' => fake()->numberBetween(5, 40),
            'is_free' => false,
        ];
    }
}
