<?php

namespace App\Http\Controllers;

use App\Support\Programs;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function __invoke(): View
    {
        return view('about', [
            'programs' => Programs::all(),
        ]);
    }
}
