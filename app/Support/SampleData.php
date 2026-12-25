<?php

namespace App\Support;

use App\Enums\CommodityCategory;
use App\Enums\GrowthStatus;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Data contoh untuk halaman publik selama database belum dibuat.
 * Kelas ini dihapus setelah controller memakai model Eloquent.
 */
class SampleData
{
    /** Komoditas yang sudah diterbitkan. */
    public static function commodities(): Collection
    {
        $programs = self::studyPrograms()->keyBy('name');

        return self::load('commodities')
            ->where('is_published', true)
            ->each(function (object $commodity) use ($programs) {
                $commodity->slug = Str::slug($commodity->name);
                $commodity->category = CommodityCategory::from($commodity->category);
                $commodity->growth_status = GrowthStatus::from($commodity->growth_status);
                $commodity->planted_at = self::date($commodity->planted_at);
                $commodity->harvest_estimate_at = self::date($commodity->harvest_estimate_at);
                $commodity->studyProgram = $programs->get($commodity->study_program);
            })
            ->values();
    }

    /** Berita yang sudah terbit, terbaru di atas. */
    public static function posts(): Collection
    {
        return self::published('posts')
            ->each(fn (object $post) => $post->author = 'Humas Institut Pertanian Meratus');
    }

    /** Pengumuman yang sudah terbit, termasuk yang sudah berakhir. */
    public static function announcements(): Collection
    {
        return self::published('announcements')
            ->each(function (object $announcement) {
                $announcement->expires_at = self::date($announcement->expires_at);
                $announcement->is_expired = $announcement->expires_at?->isPast() ?? false;
            });
    }

    public static function activeAnnouncements(): Collection
    {
        return self::announcements()->where('is_expired', false)->values();
    }

    public static function studyPrograms(): Collection
    {
        return self::load('study_programs')
            ->each(fn (object $program) => $program->slug = Str::slug($program->name));
    }

    public static function facilities(): Collection
    {
        return self::load('facilities')->sortBy('sort_order')->values();
    }

    public static function settings(): array
    {
        return require database_path('data/settings.php');
    }

    public static function paginate(Collection $items, int $perPage): LengthAwarePaginator
    {
        $page = LengthAwarePaginator::resolveCurrentPage();

        return (new LengthAwarePaginator(
            $items->forPage($page, $perPage)->values(),
            $items->count(),
            $perPage,
            $page,
            ['path' => LengthAwarePaginator::resolveCurrentPath()],
        ))->withQueryString();
    }

    private static function published(string $file): Collection
    {
        return self::load($file)
            ->where('is_published', true)
            ->each(function (object $item) {
                $item->slug = Str::slug($item->title);
                $item->published_at = self::date($item->published_at);
            })
            ->filter(fn (object $item) => $item->published_at->isPast())
            ->sortByDesc('published_at')
            ->values();
    }

    private static function load(string $file): Collection
    {
        return collect(require database_path("data/{$file}.php"))
            ->map(function (array $row) {
                $image = 'images/contoh/'.($row['image'] ?? '');
                $row['image_url'] = is_file(public_path($image)) ? asset($image) : null;

                return (object) $row;
            });
    }

    private static function date(?string $value): ?Carbon
    {
        return $value ? Carbon::parse($value) : null;
    }
}
