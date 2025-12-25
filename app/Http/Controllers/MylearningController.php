<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Course;
use Illuminate\Support\Facades\Gate;

class MylearningController extends Controller
{
    public function myCourse() {
        $courses = User::with('enrollment.user')->find(auth()->user()->id);
        return view('mylearning.index', [
            'courses' => $courses
        ]);
    }
    public function myLearning(Course $course) {
        if (Gate::denies('learning', $course)) {
            return redirect('/');
        }
        return view('mylearning.learning', [
            'learnings' => $course->load('user', 'contents', 'requirements'),
            'firstContent' => $course->contents()->first()
        ]);
    }
}
