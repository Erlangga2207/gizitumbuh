<x-layouts.app title="Edukasi gizi balita, stunting, dan MPASI" description="Artikel edukasi gizi balita dari sumber resmi WHO dan Kemenkes, ditulis dalam bahasa yang mudah dipahami.">
    <div class="container-page py-8 sm:py-12">
        <h1 class="text-[1.625rem] leading-[2.125rem] sm:text-3xl">Edukasi gizi</h1>
        <p class="mt-2 max-w-2xl text-muted-foreground">Bacaan singkat dari sumber resmi untuk membantu Anda memahami dan mendukung tumbuh kembang si kecil.</p>

        <nav class="mt-6 flex flex-wrap gap-2" aria-label="Filter topik">
            <a href="{{ route('articles.index') }}" @class(['badge no-underline hover:no-underline', 'border-primary bg-primary text-primary-foreground' => ! $topic, 'border-input-border bg-surface text-foreground' => $topic])>Semua</a>
            @foreach (\App\Enums\ArticleTopic::cases() as $t)
                <a href="{{ route('articles.index', ['topik' => $t->value]) }}" @class(['badge no-underline hover:no-underline', 'border-primary bg-primary text-primary-foreground' => $topic === $t, 'border-input-border bg-surface text-foreground' => $topic !== $t])>{{ $t->label() }}</a>
            @endforeach
        </nav>

        @if ($articles->isEmpty())
            <div class="mt-8"><x-empty-state message="Belum ada artikel untuk topik ini." /></div>
        @else
            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($articles as $article)
                    <x-article-card :article="$article" />
                @endforeach
            </div>
        @endif
    </div>
</x-layouts.app>
