@props(['article'])
<article class="card flex flex-col">
    <p class="text-xs font-semibold uppercase tracking-wide text-leaf-600">{{ $article->topic->label() }}</p>
    <h3 class="mt-2 text-lg font-semibold leading-snug">
        <a href="{{ route('articles.show', $article) }}" class="text-foreground">{{ $article->title }}</a>
    </h3>
    <p class="mt-2 flex-1 text-sm text-muted-foreground">{{ $article->excerpt }}</p>
    <p class="mt-4 flex items-center gap-1.5 text-xs text-muted-foreground">
        <x-icon name="clock" size="14" /> {{ $article->reading_minutes }} menit baca
    </p>
</article>
