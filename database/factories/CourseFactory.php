<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Course>
 */
class CourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'category_id' => mt_rand(6, 20),
            'instructor_id' => $this->faker->randomElement([6, 7, 8, 10, 11, 13, 16, 17, 20, 22, 23, 24, 25, 27, 28]),
            'course_img' => 'img/courseImg/defaultCourse.png',
            'title' => $this->faker->sentence(5),
            'sub_title' => $this->faker->sentence(10),
            'slug' => $this->faker->unique()->slug(3),
            'description' => $this->faker->paragraph(25),
            'price_id' => mt_rand(1, 9),
            'discount' => null,
            'level'=> $this->faker->randomElement(['Beginner', 'Intermediet', 'Advance']),
            'language'=> $this->faker->country(),
        ];
    }
}
