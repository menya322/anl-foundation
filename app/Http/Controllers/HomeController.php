<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Program;
use App\Models\Story;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', [
            'programs' => Program::active()->get(),
            'campaigns' => Campaign::featured()->latest()->take(3)->get(),
            'stories' => Story::published()->take(3)->get(),
            'stats' => config('anl.stats', []),
        ]);
    }
}
