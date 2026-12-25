<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        return view('public.announcements.index', [
            'announcements' => Announcement::published()->active()->latest('published_at')->paginate(10)->withQueryString(),
        ]);
    }

    public function show(string $slug): View
    {
        // Pengumuman yang sudah berakhir tetap dapat dibuka lewat tautan langsung, jadi tanpa active().
        return view('public.announcements.show', [
            'announcement' => Announcement::published()->where('slug', $slug)->firstOrFail(),
        ]);
    }
}
