<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function __invoke(): View
    {
        return view('about', [
            'programs' => Program::active()->get(['id', 'title', 'slug', 'excerpt']),
        ]);
    }
}
