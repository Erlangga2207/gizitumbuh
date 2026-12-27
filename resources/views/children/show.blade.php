<x-layouts.app :title="$child->name">
    <div class="container-page py-8 sm:py-12">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1 text-sm font-medium"><x-icon name="arrow-left" size="16" /> Dasbor</a>

        <div class="mt-3 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-[1.625rem] leading-[2.125rem] sm:text-3xl">{{ $child->name }}</h1>
                <p class="mt-1 text-muted-foreground">
                    {{ $child->sex->label() }} · lahir {{ $child->birth_date->translatedFormat('j M Y') }} · umur {{ $child->ageLabel() }}
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="#tambah-pengukuran" class="btn btn-primary"><x-icon name="plus" size="18" /> Tambah pengukuran</a>
                <a href="{{ route('children.edit', $child) }}" class="btn btn-secondary"><x-icon name="pencil" size="18" /> Ubah</a>
            </div>
        </div>

        @if ($result)
            <x-result-card :result="$result" :show-name="false" class="mt-6" />
        @else
            <div class="mt-6">
                <x-empty-state message="Belum ada pengukuran untuk {{ $child->name }}. Isi formulir di bawah untuk melihat status gizinya." />
            </div>
        @endif

        @if ($chart)
            <section class="card mt-8" aria-labelledby="judul-grafik"
                x-data="growthChart(@js($chart))">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 id="judul-grafik" class="text-xl font-semibold">Grafik pertumbuhan</h2>
                    <div class="flex rounded-md border border-input-border p-1" role="tablist" aria-label="Pilih indeks">
                        @foreach (\App\Enums\DisplayIndicator::cases() as $indicator)
                            <button type="button" role="tab" class="cursor-pointer rounded-sm px-3 py-1.5 text-sm font-medium"
                                :class="tab === '{{ $indicator->value }}' ? 'bg-primary text-primary-foreground' : 'text-ink-600 hover:bg-surface-muted'"
                                :aria-selected="tab === '{{ $indicator->value }}'" @click="show('{{ $indicator->value }}')">
                                {{ $indicator->shortLabel() }}
                            </button>
                        @endforeach
                    </div>
                </div>
                <p class="mt-2 text-sm text-muted-foreground">Titik oranye adalah pengukuran {{ $child->name }}. Garis tengah adalah rata-rata standar WHO, area merah muda di bawah garis −2 SD perlu diwaspadai.</p>
                <div class="relative mt-4 h-[280px] sm:h-[360px]">
                    <canvas x-ref="canvas" role="img" :aria-label="ariaLabel()"></canvas>
                </div>

                <details class="mt-4">
                    <summary class="cursor-pointer text-sm font-medium text-primary">Lihat sebagai tabel</summary>
                    @foreach (['wfa' => ['Umur (bln)', 'Berat (kg)'], 'lhfa' => ['Umur (bln)', 'Panjang/tinggi (cm)'], 'wflh' => ['Panjang/tinggi (cm)', 'Berat (kg)']] as $key => $cols)
                        <table class="mt-3 w-full text-sm" x-show="tab === '{{ $key }}'">
                            <thead><tr class="border-b border-border text-left text-muted-foreground">
                                <th class="py-2 font-medium">{{ $cols[0] }}</th><th class="py-2 text-right font-medium">{{ $cols[1] }}</th><th class="py-2 text-right font-medium">z-score</th>
                            </tr></thead>
                            <tbody>
                                @foreach ($chart[$key]['points'] as $point)
                                    <tr class="border-b border-border tabular-nums">
                                        <td class="py-2">{{ number_format($point['x'], 1, ',', '.') }}</td>
                                        <td class="py-2 text-right">{{ number_format($point['y'], 1, ',', '.') }}</td>
                                        <td class="py-2 text-right">{{ $point['z'] === null ? '–' : \App\Services\Anthropometry\IndexResult::format($point['z']) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endforeach
                </details>
            </section>
        @endif

        <section id="tambah-pengukuran" class="card mt-8 scroll-mt-6" aria-labelledby="judul-tambah">
            <h2 id="judul-tambah" class="text-xl font-semibold">Tambah pengukuran</h2>
            <form method="POST" action="{{ route('children.measurements.store', $child) }}" class="mt-4 max-w-xl space-y-5" novalidate
                x-data="{
                    measured: @js(old('measured_at', now()->toDateString())),
                    position: @js(old('measurement_position', $child->ageInMonths() < 24 ? 'lying' : 'standing')),
                    touched: true,
                    busy: false,
                }" @submit="busy = true">
                @csrf
                @error('assessment')
                    <div class="alert border-status-referral-border bg-status-referral-bg text-status-referral-fg" role="alert">
                        <x-icon name="octagon-alert" class="mt-0.5" />
                        <p>{{ $message }}</p>
                    </div>
                @enderror
                @error('birth_date')
                    <div class="alert border-status-referral-border bg-status-referral-bg text-status-referral-fg" role="alert">
                        <x-icon name="octagon-alert" class="mt-0.5" />
                        <p>{{ $message }}</p>
                    </div>
                @enderror
                @include('check._measurement-fields')
                <x-button loading>Simpan pengukuran</x-button>
            </form>
        </section>

        @if ($measurements->isNotEmpty())
            <section class="mt-8" aria-labelledby="judul-riwayat">
                <h2 id="judul-riwayat" class="text-xl font-semibold">Riwayat pengukuran</h2>

                {{-- Desktop: tabel --}}
                <div class="card relative mt-4 hidden overflow-x-auto p-0 md:block">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-border text-left text-muted-foreground">
                                <th class="px-4 py-3 font-medium">Tanggal</th>
                                <th class="px-4 py-3 font-medium">Umur</th>
                                <th class="px-4 py-3 text-right font-medium">Berat</th>
                                <th class="px-4 py-3 text-right font-medium">Panjang/tinggi</th>
                                <th class="px-4 py-3 text-right font-medium">BB/U</th>
                                <th class="px-4 py-3 text-right font-medium">PB-TB/U</th>
                                <th class="px-4 py-3 text-right font-medium">BB/PB-TB</th>
                                <th class="px-4 py-3 font-medium">Status</th>
                                <th class="px-4 py-3"><span class="sr-only">Aksi</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($measurements as $m)
                                <tr class="tabular-nums even:bg-surface-muted">
                                    <td class="px-4 py-3">{{ $m->measured_at->translatedFormat('j M Y') }}</td>
                                    <td class="px-4 py-3">{{ $m->age_in_months }} bln</td>
                                    <td class="px-4 py-3 text-right">{{ number_format($m->weight_kg, 2, ',', '.') }} kg</td>
                                    <td class="px-4 py-3 text-right">{{ number_format($m->length_height_cm, 1, ',', '.') }} cm</td>
                                    @foreach (['zscore_wfa', 'zscore_lhfa', 'zscore_wflh'] as $col)
                                        <td class="px-4 py-3 text-right">{{ $m->{$col} === null ? '–' : \App\Services\Anthropometry\IndexResult::format($m->{$col}) }}</td>
                                    @endforeach
                                    <td class="px-4 py-3"><x-status-badge :severity="$m->overall_severity" class="whitespace-nowrap" /></td>
                                    <td class="px-4 py-3 text-right">
                                        @include('children._delete-measurement', ['measurement' => $m])
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Mobile: kartu --}}
                <ul class="mt-4 space-y-3 md:hidden">
                    @foreach ($measurements as $m)
                        <li class="card">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="font-semibold">{{ $m->measured_at->translatedFormat('j M Y') }}</p>
                                    <p class="text-sm text-muted-foreground tabular-nums">{{ $m->age_in_months }} bln · {{ number_format($m->weight_kg, 2, ',', '.') }} kg · {{ number_format($m->length_height_cm, 1, ',', '.') }} cm</p>
                                </div>
                                @include('children._delete-measurement', ['measurement' => $m])
                            </div>
                            <x-status-badge :severity="$m->overall_severity" class="mt-3" />
                            <dl class="mt-3 grid grid-cols-3 gap-2 text-sm tabular-nums">
                                @foreach (['BB/U' => 'zscore_wfa', 'PB-TB/U' => 'zscore_lhfa', 'BB/PB-TB' => 'zscore_wflh'] as $label => $col)
                                    <div><dt class="text-xs text-muted-foreground">{{ $label }}</dt><dd>{{ $m->{$col} === null ? '–' : \App\Services\Anthropometry\IndexResult::format($m->{$col}) }}</dd></div>
                                @endforeach
                            </dl>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        @if ($result)
            @include('partials.recommended-articles', ['articles' => $articles])
        @endif
    </div>
</x-layouts.app>
