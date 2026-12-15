@props(['index'])
@php
    $min = -4;
    $max = 4;
    $pct = fn (float $v) => round(($v - $min) / ($max - $min) * 100, 2);
    $segments = app(\App\Services\Anthropometry\NutritionClassifier::class)->segments($index->indicator, $min, $max);
    $marker = $index->z === null ? null : $pct(max($min, min($max, $index->z)));
    $zoneClass = [
        'normal' => 'bg-status-normal-border',
        'attention' => 'bg-status-attention-border',
        'referral' => 'bg-status-referral-border',
    ];
@endphp
<div class="mt-4" aria-hidden="true">
    <div class="relative pt-3">
        @if ($marker !== null)
            <div class="absolute top-0 -translate-x-1/2 transition-[left] duration-300 ease-out"
                x-data="{ left: 50 }" x-init="$nextTick(() => left = {{ $marker }})" :style="`left: ${left}%`" style="left: {{ $marker }}%">
                <svg width="14" height="10" viewBox="0 0 14 10" class="fill-ink-900"><path d="M7 10 0 0h14z" /></svg>
            </div>
        @endif
        <div class="flex h-2.5 overflow-hidden rounded-full">
            @foreach ($segments as $segment)
                <div class="{{ $zoneClass[$segment['severity']->value] }}" style="width: {{ $pct($segment['to']) - $pct($segment['from']) }}%"></div>
            @endforeach
        </div>
    </div>
    <div class="relative mt-1 h-4 text-xs text-muted-foreground tabular-nums">
        @foreach ([-3, 0, 3] as $tick)
            <span class="absolute -translate-x-1/2" style="left: {{ $pct($tick) }}%">{{ $tick > 0 ? '+'.$tick : str_replace('-', '−', (string) $tick) }}</span>
        @endforeach
    </div>
</div>
