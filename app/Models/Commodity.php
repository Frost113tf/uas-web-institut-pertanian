<?php

namespace App\Models;

use App\Enums\CommodityCategory;
use App\Enums\GrowthStatus;
use App\Models\Concerns\HasImage;
use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'study_program_id',
    'name',
    'latin_name',
    'variety',
    'category',
    'garden_block',
    'area_m2',
    'planting_season',
    'planted_at',
    'harvest_estimate_at',
    'growth_status',
    'description',
    'image_path',
    'is_published',
])]
class Commodity extends Model
{
    use HasFactory, HasImage, HasSlug;

    protected function casts(): array
    {
        return [
            'category' => CommodityCategory::class,
            'growth_status' => GrowthStatus::class,
            'area_m2' => 'float',
            'planted_at' => 'date',
            'harvest_estimate_at' => 'date',
            'is_published' => 'boolean',
        ];
    }

    protected function slugSource(): string
    {
        return 'name';
    }

    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    /** Mencari kata kunci di salah satu kolom. whereLike tidak membedakan huruf besar dan kecil. */
    public function scopeSearch(Builder $query, string $keyword, array $columns): void
    {
        $query->where(function (Builder $query) use ($keyword, $columns) {
            foreach ($columns as $column) {
                $query->orWhereLike($column, "%{$keyword}%");
            }
        });
    }
}
