<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\PaymentMethod;


class TransactionController extends Controller
{
    public function index(Course $course) 
    {   
        $methods = PaymentMethod::all();
        return view('payment', [
            'course' => $course->load('prices'),
            'methods' => $methods

        ]);
    }
    public function transaction(Request $request, Course $course) 
    {   
        $request->validate([
            'method_id' => 'required'
        ]);
        $amount = $course->prices->price;
        if (!$course->discount) {
            $discounted_price = $course->price * $course->discount;
            $amount = $course->prices->price - $discounted_price;
        }
        $payment_date = date("Y-m-d");
        $method = $request->method_id;
        Transaction::create([
            'user_id' => auth()->user()->id,
            'course_id' => $course->id,
            'discounted_price' => $discounted_price,
            'amount' => $amount,
            'payment_date' => $payment_date,
            'method_id' => $method
        ]);

        $course->students()->attach(auth()->user()->id, ['progress' => 0]);

        return redirect('/mylearning');
    }
}
