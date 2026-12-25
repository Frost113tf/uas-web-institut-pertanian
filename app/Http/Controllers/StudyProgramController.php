<?php

namespace App\Http\Controllers;

use App\Models\StudyProgram;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(): View
    {
        return view('public.study-programs.index', [
            'studyPrograms' => StudyProgram::orderBy('id')->get(),
        ]);
    }

    public function show(string $slug): View
    {
        $studyProgram = StudyProgram::where('slug', $slug)->firstOrFail();

        return view('public.study-programs.show', [
            'studyProgram' => $studyProgram,
            'commodities' => $studyProgram->commodities()->published()->orderBy('name')->get(),
        ]);
    }
}
