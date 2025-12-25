<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardInstructorController extends Controller
{
    public function edit() 
    {
        return view('user.instructor.edit');
    }
    public function perfomance() 
    {
        return view('user.instructor.perfomance');
    }
    public function searchNameCourse(Request $request)
    {
        $searchCourse = $request->searchCourse;
        if ($searchCourse) {
            $query = "courses.title LIKE '%".$searchCourse."%'";

            $user = DB::table('courses')->join('tbl_kategori', 'tbl_kategori.id', '=', 'courses.category_id')->whereRaw($query)->where('instructor_id', auth()->user()->id)->get();

            return view('course.index', compact('user'));
        }
        
        $searchOrderBy = $request->searchOrderBy;
            $user = DB::table('courses')->where('instructor_id', auth()->user()->id)->orderByRaw('created_at '.$searchOrderBy)->get();

            return view('course.index', compact('user'));
    }
    
    public function PerfomanceGraph(Request $request) 
    {
        $total = Transaction::join('courses', 'transactions.course_id', '=', 'courses.id')
        ->where('courses.instructor_id', auth()->user()->id)
        ->sum('transactions.amount');

        if ($request->dateRange) {
            $last30days = collect(); 
                
                for ($i = $request->dateRange; $i >= 0; $i-=1) {
                    $date = Carbon::now()->subDays($i)->startOfDay();
                    $dateKey = $date->format('M d'); 

                    $totalRevenue = (int) Transaction::join('courses', 'transactions.course_id', '=', 'courses.id')
                    ->where('courses.instructor_id', auth()->user()->id)
                    ->whereDate('transactions.created_at', $date)
                    ->sum('transactions.amount');
    
                    $last30days->put($dateKey, $totalRevenue);
                }
                $keys = $last30days->keys();
                $values = $last30days->values();
        } else {
                $monthlyRevenue = collect(); 

                for ($i = 0; $i < 12; $i++) {
                    $startOfMonth = Carbon::now()->subMonths($i)->startOfMonth();
                    $endOfMonth = Carbon::now()->subMonths($i)->endOfMonth();
                    $monthKey = $startOfMonth->format('M');

                    $totalRevenue = (int) Transaction::join('courses', 'transactions.course_id', '=', 'courses.id')
                    ->where('courses.instructor_id', auth()->user()->id)
                    ->whereBetween('transactions.created_at', [$startOfMonth, $endOfMonth])
                    ->sum('transactions.amount');
    
                    $monthlyRevenue->put($monthKey, $totalRevenue);
                }
                $monthlyRevenue = $monthlyRevenue->reverse();
                $keys = $monthlyRevenue->keys();
                $values = $monthlyRevenue->values();
            }

            $courses = User::find(auth()->user()->id)
            ->courses() // Ambil relasi courses
            ->withCount('students') // Hitung jumlah student di setiap course
            ->get()
            ->pluck('students_count', 'title');

            $keysCourse = $courses->keys();
            $valuesCourse = $courses->values();

        return view('user.instructor.perfomance', [
            'dates' => $keys,
            'dateRevenue' => $values,
            'totalRevenue' => $total,
            'courses' => $keysCourse,
            'totalStudents' => $valuesCourse,
            'totalStudent' => $courses->sum()
            
        ]);
    }


}
