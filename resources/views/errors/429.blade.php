<x-layouts.app title="Terlalu banyak permintaan">
    <div class="container-page flex flex-col items-center py-20 text-center">
        <p class="text-sm font-semibold text-muted-foreground tabular-nums">429</p>
        <h1 class="mt-2 text-3xl">Terlalu banyak permintaan</h1>
        <p class="mt-3 max-w-md text-muted-foreground">Anda mengirim terlalu banyak permintaan dalam waktu singkat. Tunggu sebentar lalu coba lagi.</p>
        <a href="{{ route('home') }}" class="btn btn-primary mt-6">Kembali ke beranda</a>
    </div>
</x-layouts.app>
