<?php

namespace Database\Seeders;

use App\Models\Transaction;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;

class CourseUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $transactions = Transaction::all();

        foreach ($transactions as $transaction) {
            DB::table('course_user')->insert([
                'user_id' => $transaction->user_id,
                'course_id' => $transaction->course_id,
                'created_at' => now(),
                'updated_at' => now(),    
                'progress' => 0,
            ]);
        }
    }
}
