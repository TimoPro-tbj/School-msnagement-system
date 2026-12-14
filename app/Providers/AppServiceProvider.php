<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\URL;
use App\Models\Courses;
use App\Models\Schools;
use App\Models\Students;
use App\Models\Teachers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            $user = Auth::user();
            $school = $user?->school;

            $view->with([
                'school' => $school,
                'schoolName' => $school?->schoolname ?? 'Default School',
                'schoolBadge' => $school?->badge_path ?? 'default-badge.png',
                'email' => $user?->email ?? 'default-email',
            ]);
        });

        Gate::define('isAdmin', fn($user) => $user?->role === 'admin');
        Gate::define('isTeacher', fn($user) => $user?->role === 'teacher');
        Gate::define('isStudent', fn($user) => $user?->role === 'student');

        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}