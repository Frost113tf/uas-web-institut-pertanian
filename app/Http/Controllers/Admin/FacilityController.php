<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        return view('admin.facilities.index', [
            'facilities' => Facility::orderBy('sort_order')->orderBy('id')->paginate(10)->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('admin.facilities.form', ['facility' => new Facility]);
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        Facility::create($request->dataWithImage('facilities'));

        return redirect()->route('admin.fasilitas.index')->with('success', 'Fasilitas ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.form', ['facility' => $facility]);
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $facility->update($request->dataWithImage('facilities'));

        return redirect()->route('admin.fasilitas.index')->with('success', 'Fasilitas disimpan.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $facility->delete();

        return redirect()->route('admin.fasilitas.index')->with('success', 'Fasilitas dihapus.');
    }
}
