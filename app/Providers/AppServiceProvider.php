<?php

namespace App\Providers;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::before(fn (User $user): ?bool => $user->is_admin ? true : null);

        Gate::define('viewAnyCourse', fn (User $user): bool => true);
        Gate::define('createCourse', fn (User $user): bool => true);
        Gate::define('viewCourse', fn (User $user, Course $course): bool => $user->id === $course->user_id);
        Gate::define('updateCourse', fn (User $user, Course $course): bool => $user->id === $course->user_id);
        Gate::define('deleteCourse', fn (User $user, Course $course): bool => $user->id === $course->user_id);

        Gate::define('viewAnyStudent', fn (User $user): bool => true);
        Gate::define('createStudent', fn (User $user): bool => true);
        Gate::define('viewStudent', fn (User $user, Student $student): bool => true);
        Gate::define('updateStudent', fn (User $user, Student $student): bool => true);
        Gate::define('deleteStudent', fn (User $user, Student $student): bool => true);
    }
}
