<section class="mt-10" aria-labelledby="judul-saran">
    <h2 id="judul-saran" class="text-2xl">Yang bisa Anda lakukan</h2>
    @if ($articles->isNotEmpty())
        <p class="mt-1 text-muted-foreground">Bacaan yang dipilih sesuai hasil pengukuran ini.</p>
        <div class="mt-5 grid gap-4 md:grid-cols-3">
            @foreach ($articles as $article)
                <x-article-card :article="$article" />
            @endforeach
        </div>
    @else
        <p class="mt-1 text-muted-foreground">Belum ada artikel untuk hasil ini. Lihat semua artikel di halaman <a href="{{ route('articles.index') }}">Edukasi</a>.</p>
    @endif
    <p class="mt-4 text-sm text-muted-foreground">
        Akurasi hasil bergantung pada cara menimbang dan mengukur.
        <a href="{{ route('articles.show', \App\Services\ArticleRecommender::MEASURING_SLUG) }}">Cara menimbang dan mengukur anak dengan benar</a>
    </p>
</section>
