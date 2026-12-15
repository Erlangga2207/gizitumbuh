<x-layouts.app title="Halaman tidak ditemukan">
    <div class="container-page flex flex-col items-center py-20 text-center">
        <p class="text-sm font-semibold text-muted-foreground tabular-nums">404</p>
        <h1 class="mt-2 text-3xl">Halaman tidak ditemukan</h1>
        <p class="mt-3 max-w-md text-muted-foreground">Halaman yang Anda cari tidak ada atau sudah dipindahkan.</p>
        <a href="{{ route('home') }}" class="btn btn-primary mt-6">Kembali ke beranda</a>
    </div>
</x-layouts.app>
