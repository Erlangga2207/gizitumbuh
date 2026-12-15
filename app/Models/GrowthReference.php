<?php

namespace App\Models;

use App\Enums\Indicator;
use App\Enums\Sex;
use Illuminate\Database\Eloquent\Model;

/** Tabel acuan WHO, hanya-baca. Akses lewat GrowthReferenceRepository. */
class GrowthReference extends Model
{
    public $timestamps = false;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'indicator' => Indicator::class,
            'sex' => Sex::class,
        ];
    }
}
