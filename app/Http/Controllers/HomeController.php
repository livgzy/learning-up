<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Course;
use App\Models\Transaction;

class HomeController extends Controller
{
    public function index() {
        return view('home');
    }

    public function showCategory(Category $category) {

        $courses = $category->coursesThroughChildren;

        return view('category', [
            'title' => $category->name,
            'description' => $category->description,
            'courses' => $courses->load('user',  'prices')
        ]);
    }

    public function showSubCategory(string $category, Category $subcategory) {

        return view('category', [
            'title' => $subcategory->name,
            'description' => $subcategory->description,
            'courses' => $subcategory->courses->load('category', 'user', 'prices'),
            
        ]);
    }
    public function showCourse(Course $course)
    {
        $isEnrolled = false;
        if (auth()->user()) {
        $isEnrolled = $course->items()->where('user_id', auth()->user()->id)->exists();
        }
        $total = $course->load('students');
        return view('course', compact('course', 'total', 'isEnrolled'));
    }

    public function purchaseHistory() 
    {
        $transactions = Transaction::with('courses', 'methods')->where('user_id', auth()->user()->id)->get();
        return view('user.purchase-history', [
            'transactions' => $transactions
        ]);
    }
}
