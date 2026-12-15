@props(['title'])
<x-layouts.app :title="$title.' · Admin'">
    <div class="container-page grid gap-8 py-8 md:grid-cols-[200px_1fr]">
        <nav aria-label="Menu admin" class="flex gap-1 md:flex-col">
            <p class="hidden px-3 pb-2 text-xs font-semibold uppercase tracking-wide text-muted-foreground md:block">Panel admin</p>
            <a href="{{ route('admin.articles.index') }}" @class(['nav-link flex items-center gap-2', 'bg-primary-soft text-primary' => request()->routeIs('admin.articles.*')])><x-icon name="file-text" size="18" /> Artikel</a>
            <a href="{{ route('admin.mappings.index') }}" @class(['nav-link flex items-center gap-2', 'bg-primary-soft text-primary' => request()->routeIs('admin.mappings.*')])><x-icon name="link" size="18" /> Pemetaan</a>
        </nav>
        <div class="min-w-0">
            <h1 class="text-2xl">{{ $title }}</h1>
            <div class="mt-6">{{ $slot }}</div>
        </div>
    </div>
</x-layouts.app>
