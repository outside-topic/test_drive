<?php

namespace App\Providers;

use App\Models\Course;
use App\Models\OfficeAddress;
use App\Models\User;
use App\Policies\CoursePolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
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
        
        // $this->registerPol
        Schema::defaultStringLength(191);

        Gate::policy(Course::class, CoursePolicy::class);

        View::composer('components.layouts.home-layout', function ($view){
            $view->with('officeaddresses', OfficeAddress::all());
        });

    }
}
