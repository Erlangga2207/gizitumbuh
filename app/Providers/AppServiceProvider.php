<?php

namespace App\Providers;

use App\Models\User;
use App\Services\Anthropometry\AgeCalculator;
use App\Services\Anthropometry\AssessmentService;
use App\Services\Anthropometry\GrowthReferenceRepository;
use App\Services\Anthropometry\NutritionClassifier;
use App\Services\Anthropometry\ZScoreCalculator;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(GrowthReferenceRepository::class);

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
        // Canonical, sitemap, dan aset selalu https di production, walau server di belakang proxy/CDN.
        URL::forceHttps($this->app->isProduction());

        Gate::define('admin', fn (User $user) => $user->isAdmin());

        // Cek tamu: 30 kali per menit per IP.
        RateLimiter::for('check', fn (Request $request) => Limit::perMinute(30)->by($request->ip()));

        // URL resource berbahasa Indonesia: /anak/tambah, /anak/{child}/ubah.
        Route::resourceVerbs(['create' => 'tambah', 'edit' => 'ubah']);
    }
}
