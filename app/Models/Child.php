<?php

namespace App\Models;

use App\Enums\Sex;
use App\Services\Anthropometry\AgeCalculator;
use Database\Factories\ChildFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['name', 'sex', 'birth_date'])]
class Child extends Model
{
    /** @use HasFactory<ChildFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'sex' => Sex::class,
            'birth_date' => 'immutable_date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function measurements(): HasMany
    {
        return $this->hasMany(Measurement::class);
    }

    public function latestMeasurement(): HasOne
    {
        return $this->hasOne(Measurement::class)->latestOfMany('measured_at');
    }

    public function ageLabel(): string
    {
        return (new AgeCalculator)->label($this->birth_date, now()->toImmutable());
    }

    public function ageInMonths(): int
    {
        return (new AgeCalculator)->inMonths($this->birth_date, now()->toImmutable());
    }
}
