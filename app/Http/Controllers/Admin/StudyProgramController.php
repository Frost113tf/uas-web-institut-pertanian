<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(): View
    {
        return view('admin.study-programs.index', [
            'studyPrograms' => StudyProgram::withCount('commodities')->orderBy('id')->paginate(10)->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('admin.study-programs.form', ['studyProgram' => new StudyProgram]);
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        StudyProgram::create($request->validated());

        return redirect()->route('admin.program-studi.index')->with('success', 'Program studi ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.study-programs.form', ['studyProgram' => $studyProgram]);
    }

    public function update(StudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $studyProgram->update($request->validated());

        return redirect()->route('admin.program-studi.index')->with('success', 'Program studi disimpan.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $studyProgram->delete();

        return redirect()->route('admin.program-studi.index')->with('success', 'Program studi dihapus.');
    }
}
