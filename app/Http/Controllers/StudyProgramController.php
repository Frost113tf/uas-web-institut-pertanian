<?php

namespace App\Http\Controllers;

use App\Support\SampleData;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(): View
    {
        return view('public.study-programs.index', [
            'studyPrograms' => SampleData::studyPrograms(),
        ]);
    }

    public function show(string $slug): View
    {
        $studyProgram = SampleData::studyPrograms()->firstWhere('slug', $slug) ?? abort(404);

        return view('public.study-programs.show', [
            'studyProgram' => $studyProgram,
            'commodities' => SampleData::commodities()->where('study_program', $studyProgram->name),
        ]);
    }
}
