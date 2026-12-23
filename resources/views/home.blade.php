@php
    $sample = new \App\Services\Anthropometry\AssessmentResult(
        input: new \App\Services\Anthropometry\AssessmentInput(
            \App\Enums\Sex::Male, now()->toImmutable()->subMonths(18), now()->toImmutable(), 8.5, 76.0, \App\Enums\MeasurementPosition::Lying, 'Rafi',
        ),
        ageInDays: 548, ageInMonths: 18, ageLabel: '1 tahun 6 bulan', correctedLengthCm: 76.0,
        wfa: new \App\Services\Anthropometry\IndexResult(\App\Enums\DisplayIndicator::Wfa, -2.26, \App\Enums\NutritionCategory::Underweight),
        lhfa: new \App\Services\Anthropometry\IndexResult(\App\Enums\DisplayIndicator::Lhfa, -2.32, \App\Enums\NutritionCategory::Stunted),
        wflh: new \App\Services\Anthropometry\IndexResult(\App\Enums\DisplayIndicator::Wflh, -1.63, \App\Enums\NutritionCategory::NormalNutrition),
        overallSeverity: \App\Enums\Severity::Attention,
    );
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => 'GiziTumbuh',
        'url' => route('home'),
        'inLanguage' => 'id',
    ];
@endphp
<x-layouts.app>
    <x-slot:head><script type="application/ld+json">@json($schema)</script></x-slot:head>
    <section class="relative overflow-hidden border-b border-border bg-surface">
        <svg class="pointer-events-none absolute -right-24 -top-24 hidden size-96 text-leaf-300 opacity-30 lg:block" viewBox="0 0 200 200" fill="none" aria-hidden="true">
            <path d="M40 160c0-66 54-120 120-120 0 66-54 120-120 120Z" stroke="currentColor" stroke-width="2" />
            <path d="M40 160 120 80" stroke="currentColor" stroke-width="2" />
        </svg>
        <svg class="pointer-events-none absolute -bottom-20 -left-20 size-72 text-sun-400 opacity-20" viewBox="0 0 200 200" fill="none" aria-hidden="true">
            <path d="M20 180a80 80 0 0 1 160 0" stroke="currentColor" stroke-width="2" />
            <path d="M50 180a50 50 0 0 1 100 0" stroke="currentColor" stroke-width="2" />
        </svg>
        <div class="container-page relative grid items-center gap-10 py-12 lg:grid-cols-2 lg:py-16">
            <div>
                <p class="text-sm font-semibold text-leaf-600">Skrining gizi balita 0–60 bulan</p>
                <h1 class="mt-3 text-[2rem] leading-10 sm:text-display">Pantau tumbuh kembang si kecil, pahami gizinya</h1>
                <p class="mt-4 max-w-xl text-lg text-muted-foreground">
                    Masukkan berat, panjang atau tinggi badan, dan umur anak. Dalam semenit Anda tahu status gizinya menurut standar Permenkes No. 2 Tahun 2020, lengkap dengan bacaan yang sesuai kondisinya.
                </p>
                <div class="mt-6 flex flex-wrap items-center gap-4">
                    <a href="{{ route('check.create') }}" class="btn btn-primary btn-lg">Cek status gizi <x-icon name="arrow-right" size="18" /></a>
                    <a href="#cara-kerja" class="font-medium">Pelajari cara kerjanya</a>
                </div>
                <p class="mt-4 text-sm text-muted-foreground">Gratis dan tanpa akun. Hasil cek tamu tidak disimpan.</p>
            </div>
            <div>
                <p class="mb-2 text-xs font-medium uppercase tracking-wide text-muted-foreground">Contoh hasil</p>
                <x-result-card :result="$sample" />
            </div>
        </div>
    </section>

    <section class="bg-surface-muted">
        <div class="container-page flex flex-col gap-2 py-6 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-lg"><span class="text-2xl font-bold tabular-nums text-primary">19,8%</span> balita Indonesia mengalami stunting pada 2024.</p>
            <a href="https://www.badankebijakan.kemkes.go.id/ssgi-2024" class="text-sm" rel="noopener" target="_blank">Sumber: Kemenkes BKPK, SSGI 2024 <x-icon name="external-link" size="14" class="inline" /></a>
        </div>
    </section>

    <section id="cara-kerja" class="container-page py-10 sm:py-16">
        <h2 class="text-2xl">Cara kerja</h2>
        <ol class="mt-6 grid gap-6 md:grid-cols-3">
            <li class="border-l-2 border-accent pl-4">
                <p class="text-sm font-semibold text-sun-700">Langkah 1</p>
                <h3 class="mt-1 text-lg font-semibold">Ukur</h3>
                <p class="mt-1 text-muted-foreground">Timbang berat dan ukur panjang atau tinggi anak, sebaiknya di posyandu. Anak di bawah 2 tahun diukur berbaring.</p>
            </li>
            <li class="border-l-2 border-accent pl-4">
                <p class="text-sm font-semibold text-sun-700">Langkah 2</p>
                <h3 class="mt-1 text-lg font-semibold">Cek</h3>
                <p class="mt-1 text-muted-foreground">GiziTumbuh menghitung z-score untuk tiga indeks: BB/U, PB/U atau TB/U, dan BB/PB atau BB/TB, memakai tabel resmi WHO.</p>
            </li>
            <li class="border-l-2 border-accent pl-4">
                <p class="text-sm font-semibold text-sun-700">Langkah 3</p>
                <h3 class="mt-1 text-lg font-semibold">Pahami dan bertindak</h3>
                <p class="mt-1 text-muted-foreground">Baca langkah berikutnya dan artikel yang dipilih sesuai hasil anak. Daftar gratis untuk menyimpan riwayat dan melihat grafiknya.</p>
            </li>
        </ol>
    </section>

    @if ($articles->isNotEmpty())
        <section class="container-page pb-4">
            <div class="flex items-end justify-between gap-4">
                <h2 class="text-2xl">Artikel pilihan</h2>
                <a href="{{ route('articles.index') }}" class="text-sm font-medium">Semua artikel</a>
            </div>
            <div class="mt-6 grid gap-4 md:grid-cols-3">
                @foreach ($articles as $article)
                    <x-article-card :article="$article" />
                @endforeach
            </div>
        </section>
    @endif
</x-layouts.app>
