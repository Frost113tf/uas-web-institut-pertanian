<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CommodityRequest;
use App\Models\Commodity;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommodityController extends Controller
{
    public function index(Request $request): View
    {
        $keyword = $request->string('q')->trim()->value();

        return view('admin.commodities.index', [
            'keyword' => $keyword,
            'commodities' => Commodity::query()
                ->when($keyword !== '', fn ($query) => $query->search($keyword, ['name', 'garden_block']))
                ->latest('id')
                ->paginate(10)
                ->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('admin.commodities.form', ['commodity' => new Commodity, 'studyPrograms' => StudyProgram::orderBy('name')->pluck('name', 'id')]);
    }

    public function store(CommodityRequest $request): RedirectResponse
    {
        Commodity::create($request->dataWithImage('commodities'));

        return redirect()->route('admin.komoditas.index')->with('success', 'Komoditas ditambahkan.');
    }

    public function edit(Commodity $commodity): View
    {
        return view('admin.commodities.form', ['commodity' => $commodity, 'studyPrograms' => StudyProgram::orderBy('name')->pluck('name', 'id')]);
    }

    public function update(CommodityRequest $request, Commodity $commodity): RedirectResponse
    {
        $commodity->update($request->dataWithImage('commodities'));

        return redirect()->route('admin.komoditas.index')->with('success', 'Komoditas disimpan.');
    }

    public function destroy(Commodity $commodity): RedirectResponse
    {
        $commodity->delete();

        return redirect()->route('admin.komoditas.index')->with('success', 'Komoditas dihapus.');
    }
}
