<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\Project;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        View::composer('*', function ($view) {
            if (Auth::check()) {
                $user = Auth::user();
                $pendingCount = $user->hasRole('admin')
                    ? Project::pending()->count()
                    : 0;
                $view->with('pendingCount', $pendingCount);
            } else {
                $view->with('pendingCount', 0);
            }
        });
    }
}
