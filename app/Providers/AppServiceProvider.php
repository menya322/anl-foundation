<?php

namespace App\Providers;

use App\Support\Programs;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::defaultView('vendor.pagination.anl');

        // Footer "Our Programs" column, fixed in code (see App\Support\Programs).
        View::composer('partials.footer', function ($view) {
            $view->with('footerPrograms', Programs::footer());
        });
    }
}
