<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\View\View;

class ProgramController extends Controller
{
    public function index(): View
    {
        return view('programs.index', [
            'programs' => Program::active()->get(),
        ]);
    }

    public function show(Program $program): View
    {
        abort_unless($program->is_active, 404);

        return view('programs.show', [
            'program' => $program,
            'campaigns' => $program->campaigns()->published()->latest()->take(3)->get(),
            'others' => Program::active()->whereKeyNot($program->getKey())->get(),
        ]);
    }
}
