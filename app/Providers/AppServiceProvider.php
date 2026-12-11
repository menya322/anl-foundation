<?php

namespace App\Providers;

use App\Models\Program;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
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

        // Footer "Our Programs" column: active programs in order, cached 1h.
        // Program::saved/deleted clears the cache (see Program::booted).
        View::composer('partials.footer', function ($view) {
            $view->with('footerPrograms', Cache::remember(Program::FOOTER_CACHE_KEY, now()->addHour(), fn () => Program::active()
                ->get(['title', 'slug'])
                ->map(fn (Program $p) => ['title' => $p->title, 'slug' => $p->slug])
                ->all()));
        });
    }
}
