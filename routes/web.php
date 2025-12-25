<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\MylearningController;
use App\Http\Controllers\DashboardInstructorController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TransactionController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
// Route Guest
Route::middleware(['guest'])->group(function () {
    // Route Login Form
    Route::get('login', [LogController::class, "index"])->name("login");
    Route::post('login', [LogController::class, "authenticate"]);

    // Route Signup User
    Route::get('/user/signup', [UserController::class, 'create'])->name('user.signup');
    Route::post('/user/signup', [UserController::class, 'store'])->name('user.signup');
});

// Route Home (Open)
Route::get('/', [HomeController::class, "index"]);
Route::get('/categories/{category:slug}', [HomeController::class, "showCategory"]);
Route::get('/categories/{category:slug}/{subcategory:slug}', [HomeController::class, "showSubCategory"]);
Route::get('course/{course:slug}', [HomeController::class, "showCourse"]);

// Route auth
Route::middleware(['auth'])->group(function () {
    // Route Changepassword User
    Route::get('user/change-password/', [PasswordController::class, 'editPasswordUser']);
    Route::post('user/change-password/', [PasswordController::class, 'changePassword']);
    
    // Route Logout
    Route::post('logout', [LogController::class, "logout"]);

    // Route Edit User
    Route::get('/user/edit-profile', [UserController::class, 'edit']);

    // Route Resource User
    Route::resource('user', UserController::class)->except(['create', 'store', 'edit']);
    Route::get('/dashboard/purchase-history', [HomeController::class, 'purchaseHistory']);

    // Route Mylearning
    Route::get('mylearning/', [MylearningController::class, 'myCourse']);
    Route::get('mylearning/{course:slug}', [MylearningController::class, 'myLearning']);

    Route::get('payment/checkout/{course:slug}', [TransactionController::class, 'index']);
    Route::post('payment/checkout/{course:slug}', [TransactionController::class, 'transaction']);
});

// Route Instructor Dashboard
Route::get('instructor/perfomance', [DashboardInstructorController::class, 'perfomance'])->middleware('instructor');
Route::get('instructor/profile', [DashboardInstructorController::class, 'edit'])->middleware('instructor');
Route::get('instructor/change-password/', [PasswordController::class, 'editPasswordInstructor'])->middleware('instructor');
Route::resource('instructor/course', CourseController::class)->except(['show'])->middleware('instructor');
Route::get('instructor/searching-course', [DashboardInstructorController::class, 'searchNameCourse'])->middleware('instructor');
Route::get('instructor/perfomance', [DashboardInstructorController::class, 'PerfomanceGraph'])->middleware('instructor');
