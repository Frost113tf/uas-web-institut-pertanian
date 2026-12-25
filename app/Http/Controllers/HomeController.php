<?php

namespace App\Http\Controllers;

use App\Support\SampleData;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('public.home', [
            'commodities' => SampleData::commodities()->take(4),
            'posts' => SampleData::posts()->take(3),
            'announcements' => SampleData::activeAnnouncements()->take(3),
            'studyPrograms' => SampleData::studyPrograms(),
            'facilities' => SampleData::facilities()->take(4),
        ]);
    }
}
