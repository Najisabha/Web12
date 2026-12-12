<?php

namespace App\Providers;

use App\Learning\Curriculum;
use App\Models\User;
use Illuminate\Support\Facades\Route;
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
        View::composer(['components.subjects', 'components.site-footer'], function ($view) {
            $view->with('publicUnits', once(fn () => app(Curriculum::class)->definitions(true)));
        });

        Route::pattern('student', '[0-9]+');
        Route::bind('student', fn (string $id) => User::query()
            ->where('role', User::STUDENT)->findOrFail($id));
    }
}
