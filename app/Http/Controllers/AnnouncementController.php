<?php

namespace App\Http\Controllers;

use App\Support\SampleData;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        return view('public.announcements.index', [
            'announcements' => SampleData::paginate(SampleData::activeAnnouncements(), 10),
        ]);
    }

    public function show(string $slug): View
    {
        // Pengumuman yang sudah berakhir tetap dapat dibuka lewat tautan langsung.
        $announcement = SampleData::announcements()->firstWhere('slug', $slug) ?? abort(404);

        return view('public.announcements.show', ['announcement' => $announcement]);
    }
}
