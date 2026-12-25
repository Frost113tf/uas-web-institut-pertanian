<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Commodity;
use App\Models\Post;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'postCount' => Post::count(),
            'announcementCount' => Announcement::count(),
            'commodityCount' => Commodity::count(),
            // Hasilnya seperti ['tumbuh' => 6, 'siap_panen' => 4].
            'statusCounts' => Commodity::pluck('growth_status')->countBy(fn ($status) => $status->value),
            'latestCommodities' => Commodity::latest('updated_at')->latest('id')->take(5)->get(),
        ]);
    }
}
