<x-layouts.admin :title="$article->exists ? 'Ubah artikel' : 'Tulis artikel'">
    @php
        $sources = old('sources', $article->exists ? $article->sources->map->only(['title', 'publisher', 'url'])->all() : []);
        $sources = array_pad($sources, max(count($sources) + 1, 2), ['title' => '', 'publisher' => '', 'url' => '']);
    @endphp
    <form method="POST" action="{{ $article->exists ? route('admin.articles.update', $article) : route('admin.articles.store') }}" class="space-y-6" x-data="{ busy: false }" @submit="busy = true">
        @csrf
        @if ($article->exists)
            @method('PUT')
        @endif
        <div class="card space-y-5">
            <x-input name="title" label="Judul" :value="$article->title" required maxlength="160" />
            <x-input name="slug" label="Slug (alamat URL)" :value="$article->slug" maxlength="160" hint="Kosongkan untuk dibuat otomatis dari judul." />
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="topic" class="field-label">Topik</label>
                    <select id="topic" name="topic" class="field-input" required>
                        @foreach (\App\Enums\ArticleTopic::cases() as $t)
                            <option value="{{ $t->value }}" @selected(old('topic', $article->topic?->value) === $t->value)>{{ $t->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="status" class="field-label">Status</label>
                    <select id="status" name="status" class="field-input" required>
                        @foreach (\App\Enums\ArticleStatus::cases() as $s)
                            <option value="{{ $s->value }}" @selected(old('status', $article->status?->value) === $s->value)>{{ $s->label() }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label for="excerpt" class="field-label">Ringkasan</label>
                <textarea id="excerpt" name="excerpt" rows="2" maxlength="300" class="field-input h-auto py-3" required @error('excerpt') aria-invalid="true" aria-describedby="excerpt-error" @enderror>{{ old('excerpt', $article->excerpt) }}</textarea>
                @error('excerpt')<p id="excerpt-error" class="field-error"><x-icon name="octagon-alert" size="16" />{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="body" class="field-label">Isi (Markdown)</label>
                <textarea id="body" name="body" rows="18" class="field-input h-auto py-3 font-mono text-sm" required aria-describedby="body-hint" @error('body') aria-invalid="true" @enderror>{{ old('body', $article->body) }}</textarea>
                <p id="body-hint" class="mt-1.5 text-sm text-muted-foreground">Pakai ## untuk subjudul, - untuk poin, dan > untuk kotak "Kapan harus ke tenaga kesehatan". HTML tidak akan ditampilkan.</p>
                @error('body')<p class="field-error"><x-icon name="octagon-alert" size="16" />{{ $message }}</p>@enderror
            </div>
        </div>

        <fieldset class="card">
            <legend class="sr-only">Sumber rujukan</legend>
            <h2 class="text-lg font-semibold">Sumber rujukan</h2>
            <p class="mt-1 text-sm text-muted-foreground">Setiap klaim di artikel harus berasal dari sumber ini. URL wajib https. Baris kosong diabaikan.</p>
            <div class="mt-4 space-y-4">
                @foreach ($sources as $i => $source)
                    <div class="grid gap-3 rounded-md border border-border p-3 sm:grid-cols-[2fr_1fr_2fr]">
                        <x-input name="sources[{{ $i }}][title]" id="source-{{ $i }}-title" label="Judul sumber" :value="$source['title']" />
                        <x-input name="sources[{{ $i }}][publisher]" id="source-{{ $i }}-publisher" label="Penerbit" :value="$source['publisher']" />
                        <x-input name="sources[{{ $i }}][url]" id="source-{{ $i }}-url" label="URL" type="url" :value="$source['url']" placeholder="https://" />
                        @foreach (['title', 'publisher', 'url'] as $f)
                            @error("sources.$i.$f")<p class="field-error sm:col-span-3"><x-icon name="octagon-alert" size="16" />{{ $message }}</p>@enderror
                        @endforeach
                    </div>
                @endforeach
            </div>
        </fieldset>

        <div class="flex flex-wrap items-center gap-3">
            <x-button loading>Simpan</x-button>
            <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>

    @if ($article->exists)
        <form method="POST" action="{{ route('admin.articles.destroy', $article) }}" class="mt-10 border-t border-border pt-6"
            x-data @submit="if (!confirm('Hapus artikel ini beserta sumber dan pemetaannya?')) $event.preventDefault()">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger"><x-icon name="trash-2" size="18" /> Hapus artikel</button>
        </form>
    @endif
</x-layouts.admin>
