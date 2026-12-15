<x-layouts.admin title="Pemetaan kategori ke artikel">
    <p class="max-w-2xl text-muted-foreground">Pilih artikel yang muncul di halaman hasil untuk setiap kategori status gizi. Urutan menentukan prioritas. Halaman hasil menampilkan maksimal 3 artikel, dimulai dari indeks dengan tingkat terberat.</p>

    <form method="POST" action="{{ route('admin.mappings.update') }}" class="mt-6 space-y-6">
        @csrf
        @foreach ($indicators as $indicator)
            <section class="card">
                <h2 class="text-lg font-semibold">{{ $indicator->label() }} <span class="text-sm font-normal text-muted-foreground">· {{ $indicator->longLabel() }}</span></h2>
                <div class="mt-4 divide-y divide-border">
                    @foreach (\App\Enums\NutritionCategory::forIndicator($indicator) as $category)
                        @php $selected = old('mappings.'.$category->value, $current[$category->value] ?? []); @endphp
                        <div class="grid gap-3 py-4 lg:grid-cols-[220px_1fr]">
                            <div>
                                <p class="font-medium">{{ $category->label() }}</p>
                                <x-status-badge :severity="$category->severity()" class="mt-1 text-xs" />
                            </div>
                            <div class="grid gap-2 sm:grid-cols-3">
                                @for ($i = 0; $i < 3; $i++)
                                    <div>
                                        <label for="map-{{ $category->value }}-{{ $i }}" class="mb-1 block text-xs font-medium text-muted-foreground">Urutan {{ $i + 1 }}</label>
                                        <select id="map-{{ $category->value }}-{{ $i }}" name="mappings[{{ $category->value }}][]" class="field-input h-11 text-sm">
                                            <option value="">Tidak ada</option>
                                            @foreach ($articles as $article)
                                                <option value="{{ $article->id }}" @selected(($selected[$i] ?? null) == $article->id)>{{ $article->title }}{{ $article->status->value === 'draft' ? ' (draf)' : '' }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                @endfor
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endforeach
        <div class="sticky bottom-4">
            <button type="submit" class="btn btn-primary shadow-card">Simpan pemetaan</button>
        </div>
    </form>
</x-layouts.admin>
