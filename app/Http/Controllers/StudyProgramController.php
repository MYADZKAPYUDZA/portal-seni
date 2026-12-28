<?php

namespace App\Http\Controllers;

use App\Models\StudyProgram;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(): View
    {
        $programs = StudyProgram::orderBy('id')->get();

        return view('public.study-programs.index', [
            'programs' => $programs,
        ]);
    }

    public function show(string $slug): View
    {
        $program = StudyProgram::where('slug', $slug)->firstOrFail();

        $otherPrograms = StudyProgram::whereKeyNot($program->id)
            ->orderBy('id')
            ->take(4)
            ->get();

        return view('public.study-programs.show', [
            'program' => $program,
            'otherPrograms' => $otherPrograms,
        ]);
    }
}
