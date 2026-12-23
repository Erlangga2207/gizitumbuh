<x-layouts.app title="Cek status gizi anak 0–60 bulan" description="Hitung status gizi anak dari berat, panjang atau tinggi badan, dan umur menurut Permenkes No. 2 Tahun 2020. Gratis, tanpa akun, dan hasil tidak disimpan.">
    <div class="container-page py-8 sm:py-12">
        <h1 class="text-[1.625rem] leading-[2.125rem] sm:text-3xl">Cek status gizi anak</h1>
        <p class="mt-2 max-w-2xl text-muted-foreground">Untuk anak usia 0–60 bulan. Hasil cek tanpa akun tidak disimpan.</p>

        <div class="mt-8 grid gap-8 lg:grid-cols-[minmax(0,560px)_1fr]">
            <form method="POST" action="{{ route('check.store') }}" class="card space-y-6" novalidate
                x-data="{
                    birth: @js(old('birth_date', '')),
                    measured: @js(old('measured_at', now()->toDateString())),
                    position: @js(old('measurement_position', 'lying')),
                    touched: @js(old('measurement_position') !== null),
                    busy: false,
                    months() {
                        if (!this.birth || !this.measured) return null;
                        const b = new Date(this.birth), m = new Date(this.measured);
                        let n = (m.getFullYear() - b.getFullYear()) * 12 + m.getMonth() - b.getMonth();
                        if (m.getDate() < b.getDate()) n--;
                        return n;
                    },
                    syncPosition() {
                        const n = this.months();
                        if (!this.touched && n !== null) this.position = n < 24 ? 'lying' : 'standing';
                    },
                }"
                x-init="$watch('birth', () => syncPosition()); $watch('measured', () => syncPosition())"
                @submit="busy = true">
                @csrf

                @error('assessment')
                    <div class="alert border-status-referral-border bg-status-referral-bg text-status-referral-fg" role="alert">
                        <x-icon name="octagon-alert" class="mt-0.5" />
                        <p>{{ $message }}</p>
                    </div>
                @enderror

                <fieldset class="space-y-4">
                    <legend class="mb-2 text-lg font-semibold">Data anak</legend>
                    <x-radio-cards name="sex" label="Jenis kelamin" :options="\App\Enums\Sex::options()" required />
                    <x-input name="birth_date" label="Tanggal lahir" type="date" max="{{ now()->toDateString() }}" required x-model="birth" />
                    <p class="text-sm text-muted-foreground" x-show="months() !== null && months() >= 0" x-cloak>
                        Umur saat diukur: <span class="font-semibold text-foreground" x-text="months() + ' bulan'"></span>
                        <span x-show="months() > 60" class="text-status-referral-fg">(di atas 60 bulan, tidak bisa dihitung)</span>
                    </p>
                </fieldset>

                <fieldset class="space-y-4">
                    <legend class="mb-2 text-lg font-semibold">Hasil pengukuran</legend>
                    @include('check._measurement-fields')
                </fieldset>

                <x-button size="lg" class="w-full" loading>Lihat hasil</x-button>
            </form>

            <aside class="h-fit rounded-lg border border-border bg-primary-soft p-5 sm:p-6">
                <h2 class="flex items-center gap-2 text-lg font-semibold"><x-icon name="ruler" class="text-primary" /> Cara mengukur yang benar</h2>
                <ul class="mt-3 list-disc space-y-2 pl-5 text-sm">
                    <li>Timbang anak dengan pakaian seminimal mungkin dan tanpa alas kaki.</li>
                    <li>Anak di bawah 2 tahun diukur panjangnya sambil berbaring, kepala menempel di papan ukur.</li>
                    <li>Anak 2 tahun ke atas diukur tingginya sambil berdiri tegak.</li>
                    <li>Hasil paling akurat jika diukur oleh kader posyandu atau tenaga kesehatan.</li>
                </ul>
                <a href="{{ route('articles.show', \App\Services\ArticleRecommender::MEASURING_SLUG) }}" class="mt-4 inline-flex items-center gap-1 text-sm font-medium">
                    Baca panduan lengkap <x-icon name="arrow-right" size="16" />
                </a>
            </aside>
        </div>
    </div>
</x-layouts.app>
