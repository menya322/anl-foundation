<?php

namespace App\Http\Controllers;

use App\Support\Campaigns;
use App\Support\Programs;
use Illuminate\View\View;

class ProgramController extends Controller
{
    public function index(): View
    {
        return view('programs.index', [
            'programs' => Programs::all(),
        ]);
    }

    public function show(string $slug): View
    {
        $program = Programs::find($slug);

        abort_if($program === null, 404);

        return view('programs.show', [
            'program' => $program,
            'campaigns' => Campaigns::byProgram($slug),
            'others' => Programs::others($slug),
        ]);
    }
}
