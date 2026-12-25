<?php

namespace App\Http\Controllers;

use App\Enums\CommodityCategory;
use App\Enums\GrowthStatus;
use App\Support\SampleData;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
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

        $commodities = SampleData::commodities()
            ->when($keyword !== '', fn ($items) => $items->filter(
                fn (object $item) => Str::contains("{$item->name}|{$item->latin_name}|{$item->variety}", $keyword, ignoreCase: true)
            ))
            ->when($category, fn ($items) => $items->where('category', $category))
            ->when($status, fn ($items) => $items->where('growth_status', $status));

        return view('public.commodities.index', [
            'commodities' => SampleData::paginate($commodities, 12),
            'keyword' => $keyword,
            'category' => $category,
            'status' => $status,
        ]);
    }

    public function show(string $slug): View
    {
        $commodities = SampleData::commodities();
        $commodity = $commodities->firstWhere('slug', $slug) ?? abort(404);

        return view('public.commodities.show', [
            'commodity' => $commodity,
            'related' => $commodities
                ->where('category', $commodity->category)
                ->where('slug', '!=', $commodity->slug)
                ->take(3),
        ]);
    }
}
