<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach (['home', 'check.create', 'articles.index', 'about'] as $name)
    <url><loc>{{ route($name) }}</loc></url>
@endforeach
@foreach ($articles as $article)
    <url><loc>{{ route('articles.show', $article) }}</loc><lastmod>{{ $article->updated_at->toAtomString() }}</lastmod></url>
@endforeach
</urlset>
