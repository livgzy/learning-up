<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Buat beberapa user
        $users = User::factory(10)->create();

        // Buat beberapa course
        $courses = Course::factory(5)->create();

        // Assign course ke user di table pivot course_user dan buat transaction
        foreach ($users as $user) {
            $enrolledCourses = $courses->random(rand(1, 3)); // Random 1-3 course per user

            foreach ($enrolledCourses as $course) {
                // Simpan di table pivot course_user
                $user->courses()->attach($course->id);

                // Simpan ke tabel transactions
                Transaction::create([
                    'user_id' => $user->id,
                    'course_id' => $course->id,
                ]);
            }
        }
    }
}
