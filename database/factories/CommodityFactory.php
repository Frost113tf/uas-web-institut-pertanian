<?php

namespace Database\Factories;

use App\Enums\CommodityCategory;
use App\Enums\GrowthStatus;
use App\Models\Commodity;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Commodity>
 */
class CommodityFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Padi Ciherang',
            'category' => CommodityCategory::Pangan,
            'garden_block' => 'A-03',
            'growth_status' => GrowthStatus::Tumbuh,
            'description' => 'Petak contoh.',
            'is_published' => true,
        ];
    }
}
