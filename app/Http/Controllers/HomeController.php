<?php

namespace App\Http\Controllers;

use App\Content\Stories;
use App\Support\Campaigns;
use App\Support\Programs;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', [
            'programs' => Programs::all(),
            'campaigns' => Campaigns::featured(),
            'stories' => array_slice(Stories::published(), 0, 3),
            'stats' => config('anl.stats', []),
        ]);
    }
}
