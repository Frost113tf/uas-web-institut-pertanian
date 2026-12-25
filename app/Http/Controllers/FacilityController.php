<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        return view('public.facilities.index', [
            'facilities' => Facility::orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }
}
