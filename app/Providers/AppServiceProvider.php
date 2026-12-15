<?php

namespace App\Providers;

use App\Services\Anthropometry\AgeCalculator;
use App\Services\Anthropometry\AssessmentService;
use App\Services\Anthropometry\GrowthReferenceRepository;
use App\Services\Anthropometry\NutritionClassifier;
use App\Services\Anthropometry\ZScoreCalculator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(NutritionClassifier::class, fn () => new NutritionClassifier(config('anthropometry.categories')));

        $this->app->singleton(AssessmentService::class, fn ($app) => new AssessmentService(
            $app->make(AgeCalculator::class),
            $app->make(ZScoreCalculator::class),
            $app->make(NutritionClassifier::class),
            $app->make(GrowthReferenceRepository::class),
            config('anthropometry.flags'),
            config('anthropometry.max_age_months'),
        ));
    }

    public function boot(): void
    {
        //
    }
}
