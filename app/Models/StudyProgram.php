<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'level',
    'accreditation',
    'head_name',
    'description',
])]
class StudyProgram extends Model
{
    use HasSlug;

    protected function slugSource(): string
    {
        return 'name';
    }

    public function commodities(): HasMany
    {
        return $this->hasMany(Commodity::class);
    }
}
