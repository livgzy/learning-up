<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $categories = Category::whereNull('parent_id')->with('children')->get();
        View::share('categories', $categories);

        Gate::define('instructor', function(User $user) {
            return $user->roles === 'instructor';
        });
        Gate::define('learning', function (User $user, Course $course) {
            // Cek apakah user terkait dengan course melalui tabel pivot
            return $course->students()->where('user_id', $user->id)->exists();
        });
    }
}
