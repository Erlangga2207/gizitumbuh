<x-layouts.app title="Dasbor">
    <div class="container-page py-8 sm:py-12">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-[1.625rem] leading-[2.125rem] sm:text-3xl">Halo, {{ auth()->user()->name }}</h1>
                <p class="mt-1 text-muted-foreground">Status gizi terakhir setiap anak Anda.</p>
            </div>
            @if ($children->isNotEmpty())
                <a href="{{ route('children.create') }}" class="btn btn-secondary"><x-icon name="plus" size="18" /> Tambah anak</a>
            @endif
        </div>

        <div class="mt-8">
            @forelse ($children as $child)
                @if ($loop->first)<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">@endif
                <article class="card flex flex-col">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-semibold">
                                <a href="{{ route('children.show', $child) }}" class="text-foreground">{{ $child->name }}</a>
                            </h2>
                            <p class="text-sm text-muted-foreground">{{ $child->sex->label() }} · {{ $child->ageLabel() }}</p>
                        </div>
                        <x-icon name="baby" class="text-muted-foreground" />
                    </div>
                    <div class="mt-4 flex-1">
                        @if ($child->latestMeasurement)
                            <x-status-badge :severity="$child->latestMeasurement->overall_severity" />
                            <p class="mt-2 text-sm text-muted-foreground">Diukur terakhir {{ $child->latestMeasurement->measured_at->translatedFormat('j M Y') }}</p>
                        @else
                            <p class="text-sm text-muted-foreground">Belum ada pengukuran.</p>
                        @endif
                    </div>
                    <div class="mt-5 flex flex-wrap gap-2">
                        <a href="{{ route('children.show', $child) }}#tambah-pengukuran" class="btn btn-primary">Tambah pengukuran</a>
                        <a href="{{ route('children.show', $child) }}" class="btn btn-secondary">Detail</a>
                    </div>
                </article>
                @if ($loop->last)</div>@endif
            @empty
                <x-empty-state message="Belum ada data anak. Tambahkan anak pertama untuk mulai memantau." action="Tambah anak" :href="route('children.create')" />
            @endforelse
        </div>
    </div>
</x-layouts.app>
