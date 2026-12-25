<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Commodity;
use App\Models\Facility;
use App\Models\Post;
use App\Models\StudyProgram;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('public.home', [
            // Komoditas yang terakhir diperbarui staf kebun tampil lebih dulu.
            'commodities' => Commodity::published()->latest('updated_at')->latest('id')->take(4)->get(),
            'posts' => Post::published()->latest('published_at')->take(3)->get(),
            'announcements' => Announcement::published()->active()->latest('published_at')->take(3)->get(),
            'studyPrograms' => StudyProgram::orderBy('id')->get(),
            'facilities' => Facility::orderBy('sort_order')->orderBy('id')->take(4)->get(),
        ]);
    }
}
