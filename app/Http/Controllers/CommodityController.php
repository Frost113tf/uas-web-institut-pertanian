<?php

namespace App\Http\Controllers;

use App\Enums\CommodityCategory;
use App\Enums\GrowthStatus;
use App\Models\Commodity;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommodityController extends Controller
{
    public function index(Request $request): View
    {
        // Hanya teks yang dipakai, supaya URL seperti ?q[]=x tidak menimbulkan kesalahan.
        $input = array_filter($request->only('q', 'kategori', 'status'), 'is_string');

        $keyword = trim($input['q'] ?? '');
        $category = CommodityCategory::tryFrom($input['kategori'] ?? '');
        $status = GrowthStatus::tryFrom($input['status'] ?? '');

        $commodities = Commodity::published()
            ->when($keyword !== '', fn ($query) => $query->search($keyword, ['name', 'latin_name', 'variety']))
            ->when($category, fn ($query) => $query->where('category', $category))
            ->when($status, fn ($query) => $query->where('growth_status', $status))
            ->orderBy('name')
            ->orderBy('id')
            ->paginate(12)
            ->withQueryString();

        return view('public.commodities.index', [
            'commodities' => $commodities,
            'keyword' => $keyword,
            'category' => $category,
            'status' => $status,
        ]);
    }

    public function show(string $slug): View
    {
        $commodity = Commodity::published()->with('studyProgram')->where('slug', $slug)->firstOrFail();

        return view('public.commodities.show', [
            'commodity' => $commodity,
            'related' => Commodity::published()
                ->where('category', $commodity->category)
                ->whereKeyNot($commodity->id)
                ->orderBy('name')
                ->take(3)
                ->get(),
        ]);
    }
}
