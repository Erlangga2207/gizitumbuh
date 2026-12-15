<x-layouts.app title="Hasil cek status gizi">
    <div class="container-page py-8 sm:py-12">
        <a href="{{ route('check.create') }}" class="inline-flex items-center gap-1 text-sm font-medium"><x-icon name="arrow-left" size="16" /> Cek lagi</a>
        <h1 class="mt-3 text-[1.625rem] leading-[2.125rem] sm:text-3xl">Hasil cek status gizi</h1>

        <x-result-card :result="$result" class="mt-6" />

        @include('partials.recommended-articles', ['articles' => $articles])

        @guest
            <section class="mt-10 flex flex-col gap-4 rounded-lg border border-border bg-primary-soft p-6 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-xl font-semibold">Simpan dan pantau perkembangan</h2>
                    <p class="mt-1 text-muted-foreground">Hasil ini tidak disimpan. Daftar gratis untuk menyimpan riwayat pengukuran dan melihat grafik pertumbuhan anak.</p>
                </div>
                <a href="{{ route('register') }}" class="btn btn-primary shrink-0">Daftar gratis</a>
            </section>
        @endguest
    </div>
</x-layouts.app>
