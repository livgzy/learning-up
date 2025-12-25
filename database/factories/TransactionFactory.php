<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'user_id' => mt_rand(1, 28), // User yang akan dibuat otomatis
            'course_id' => mt_rand(1, 50), // Course yang akan dibuat otomatis
            'dicounted_price' => null,
            'amount' => $this->faker->randomNumber(6, true),
            'payment_date' => $this->faker->dateTimeBetween('-30 week', '+0 week'),
            'method_id' => mt_rand(1,9),           
            'created_at' => now(), // Tanggal transaksi
            'updated_at' => now(),

        ];
    }
}
