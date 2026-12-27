<x-layouts.admin title="Artikel">
    <a href="{{ route('admin.articles.create') }}" class="btn btn-primary"><x-icon name="plus" size="18" /> Tulis artikel</a>
    <div class="card relative mt-6 overflow-x-auto p-0">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-border text-left text-muted-foreground">
                    <th class="px-4 py-3 font-medium">Judul</th>
                    <th class="px-4 py-3 font-medium">Topik</th>
                    <th class="px-4 py-3 font-medium">Status</th>
                    <th class="px-4 py-3 text-right font-medium">Sumber</th>
                    <th class="px-4 py-3"><span class="sr-only">Aksi</span></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($articles as $article)
                    <tr class="even:bg-surface-muted">
                        <td class="px-4 py-3"><a href="{{ route('articles.show', $article) }}" class="font-medium">{{ $article->title }}</a></td>
                        <td class="px-4 py-3">{{ $article->topic->label() }}</td>
                        <td class="px-4 py-3"><span @class(['badge', 'badge-normal' => $article->isPublished(), 'border-input-border bg-surface text-ink-600' => ! $article->isPublished()])>{{ $article->status->label() }}</span></td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ $article->sources_count }}</td>
                        <td class="px-4 py-3 text-right"><a href="{{ route('admin.articles.edit', $article) }}" class="inline-flex items-center gap-1 font-medium"><x-icon name="pencil" size="16" /> Ubah</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-muted-foreground">Belum ada artikel.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.admin>
