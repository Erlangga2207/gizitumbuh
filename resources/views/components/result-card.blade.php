@props(['result', 'showName' => true])
@php
    $severity = $result->overallSeverity;
@endphp
<section {{ $attributes->merge(['class' => 'card']) }} aria-labelledby="judul-hasil">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <x-status-badge :severity="$severity" />
        <p class="text-sm text-muted-foreground">
            Diukur {{ $result->input->measuredAt->translatedFormat('j M Y') }}
        </p>
    </div>
    <h2 id="judul-hasil" class="mt-3 text-xl font-semibold">
        @if ($showName && $result->input->childName)
            {{ $result->input->childName }} ·
        @endif
        {{ $result->ageLabel }}
    </h2>
    <p class="mt-1 text-sm text-muted-foreground">
        {{ $result->input->sex->label() }} ·
        BB {{ number_format($result->input->weightKg, 2, ',', '.') }} kg ·
        {{ $result->ageInMonths < 24 ? 'PB' : 'TB' }} {{ number_format($result->correctedLengthCm, 1, ',', '.') }} cm
        @if ($result->correctedLengthCm != $result->input->lengthHeightCm)
            (dikoreksi dari {{ number_format($result->input->lengthHeightCm, 1, ',', '.') }} cm, diukur {{ strtolower($result->input->position->label()) }})
        @endif
    </p>

    <div class="mt-5 grid gap-4 md:grid-cols-3">
        @foreach ($result->indicesBySeverity() as $index)
            <article class="rounded-md border border-border p-4" x-data="{ info: false }">
                <div class="flex items-start justify-between gap-2">
                    <h3 class="text-sm font-semibold text-muted-foreground">{{ $index->indicator->label() }}</h3>
                    @if ($index->severity())
                        <x-icon :name="$index->severity()->icon()" size="18" @class([
                            'text-status-normal-fg' => $index->severity()->value === 'normal',
                            'text-status-attention-fg' => $index->severity()->value === 'attention',
                            'text-status-referral-fg' => $index->severity()->value === 'referral',
                        ]) />
                    @endif
                </div>
                @if ($index->category)
                    <p class="mt-1 text-lg font-semibold leading-snug">{{ $index->category->label() }}</p>
                    <p class="mt-1 text-sm tabular-nums text-muted-foreground">z-score {{ $index->formattedZ() }} SD</p>
                    <x-zscore-scale :index="$index" />
                @else
                    <p class="mt-1 text-sm text-muted-foreground">
                        Panjang/tinggi badan di luar rentang tabel BB/PB atau BB/TB, jadi indeks ini tidak dihitung.
                    </p>
                @endif
                <button type="button" class="mt-3 inline-flex cursor-pointer items-center gap-1 text-sm font-medium text-primary" @click="info = !info" :aria-expanded="info">
                    <x-icon name="circle-help" size="16" /> Apa artinya?
                </button>
                <p x-show="info" x-cloak class="mt-2 text-sm text-muted-foreground">{{ $index->indicator->explanation() }}</p>
            </article>
        @endforeach
    </div>

    <div @class([
        'alert mt-5',
        'border-status-normal-border bg-status-normal-bg text-status-normal-fg' => $severity->value === 'normal',
        'border-status-attention-border bg-status-attention-bg text-status-attention-fg' => $severity->value === 'attention',
        'border-status-referral-border bg-status-referral-bg text-status-referral-fg' => $severity->value === 'referral',
    ])>
        <x-icon :name="$severity->icon()" class="mt-0.5" />
        <p><span class="font-semibold">Langkah berikutnya:</span> {{ $severity->message() }}</p>
    </div>

    <p class="mt-4 flex items-start gap-2 text-sm text-muted-foreground">
        <x-icon name="info" size="16" class="mt-1" />
        <span>Hasil ini skrining edukatif, bukan diagnosis. z-score menunjukkan seberapa jauh ukuran anak dari rata-rata anak seusianya menurut standar WHO.</span>
    </p>
</section>
