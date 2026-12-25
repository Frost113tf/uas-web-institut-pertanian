<?php

namespace App\Http\Requests\Admin;

use App\Enums\CommodityCategory;
use App\Enums\GrowthStatus;
use App\Http\Requests\Admin\Concerns\StoresImage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CommodityRequest extends FormRequest
{
    use StoresImage;

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'latin_name' => ['nullable', 'string', 'max:150'],
            'variety' => ['nullable', 'string', 'max:100'],
            'category' => ['required', Rule::enum(CommodityCategory::class)],
            'garden_block' => ['required', 'string', 'max:20'],
            'area_m2' => ['nullable', 'numeric', 'min:0', 'max:99999999'],
            'planting_season' => ['nullable', 'string', 'max:100'],
            'planted_at' => ['nullable', 'date'],
            'harvest_estimate_at' => ['nullable', 'date', 'after_or_equal:planted_at'],
            'growth_status' => ['required', Rule::enum(GrowthStatus::class)],
            'study_program_id' => ['nullable', 'integer', 'exists:study_programs,id'],
            'description' => ['required', 'string'],
            'image' => $this->imageRules(),
            'is_published' => ['required', 'boolean'],
        ];
    }
}
