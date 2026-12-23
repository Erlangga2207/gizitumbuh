@php
    $organization = ['@type' => 'Organization', 'name' => 'GiziTumbuh', 'url' => route('home')];
    $schema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Article',
                'headline' => $article->title,
                'description' => $article->excerpt,
                'image' => asset('images/og-image.jpg'),
                'datePublished' => $article->published_at?->toAtomString(),
                'dateModified' => $article->updated_at->toAtomString(),
                'inLanguage' => 'id',
                'mainEntityOfPage' => route('articles.show', $article),
                'author' => $organization,
                'publisher' => $organization,
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Edukasi gizi', 'item' => route('articles.index')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $article->title],
                ],
            ],
        ],
    ];
@endphp
<x-layouts.app :title="$article->title" :description="$article->excerpt" og-type="article">
    <x-slot:head><script type="application/ld+json">@json($schema)</script></x-slot:head>
    <article class="container-page py-8 sm:py-12">
        <a href="{{ route('articles.index') }}" class="inline-flex items-center gap-1 text-sm font-medium"><x-icon name="arrow-left" size="16" /> Semua artikel</a>
        <div class="mt-4 max-w-prose">
            @unless ($article->isPublished())
                <p class="badge badge-attention mb-3">Draf, hanya terlihat oleh admin</p>
            @endunless
            <p class="flex items-center gap-2 text-sm text-muted-foreground">
                <a href="{{ route('articles.index', ['topik' => $article->topic->value]) }}" class="font-semibold text-leaf-600">{{ $article->topic->label() }}</a>
                · <x-icon name="clock" size="14" /> {{ $article->reading_minutes }} menit baca
            </p>
            <h1 class="mt-2 text-[1.625rem] leading-[2.125rem] sm:text-3xl">{{ $article->title }}</h1>
            <p class="mt-3 text-lg text-muted-foreground">{{ $article->excerpt }}</p>
        </div>

        {{-- Aman: Markdown dirender dengan html_input=strip dan allow_unsafe_links=false (Article::bodyHtml). --}}
        <div class="prose-article mt-6">{!! $article->bodyHtml() !!}</div>

        @if ($article->sources->isNotEmpty())
            <aside class="mt-10 max-w-prose rounded-lg border border-border bg-surface-muted p-5" aria-labelledby="judul-sumber">
                <h2 id="judul-sumber" class="text-base font-semibold">Sumber</h2>
                <ol class="mt-3 list-decimal space-y-2 pl-5 text-sm">
                    @foreach ($article->sources as $source)
                        <li>
                            <a href="{{ $source->url }}" rel="noopener nofollow" target="_blank">{{ $source->title }}</a>
                            <span class="text-muted-foreground">· {{ $source->publisher }}</span>
                        </li>
                    @endforeach
                </ol>
            </aside>
        @endif

        <p class="mt-6 max-w-prose text-sm text-muted-foreground">Artikel ini bersifat edukasi umum dan tidak menggantikan pemeriksaan oleh tenaga kesehatan.</p>

        @if ($related->isNotEmpty())
            <section class="mt-12">
                <h2 class="text-xl font-semibold">Artikel terkait</h2>
                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    @foreach ($related as $item)
                        <x-article-card :article="$item" />
                    @endforeach
                </div>
            </section>
        @endif

        <div class="mt-10 rounded-lg border border-border bg-primary-soft p-6">
            <p class="font-semibold">Ingin tahu status gizi anak Anda?</p>
            <a href="{{ route('check.create') }}" class="btn btn-primary mt-3">Cek status gizi</a>
        </div>
    </article>
</x-layouts.app>
