<x-layouts.app title="Daftar">
    <div class="container-page flex justify-center py-12">
        <div class="w-full max-w-md">
            <h1 class="text-center text-[1.625rem] leading-[2.125rem] sm:text-3xl">Daftar akun orang tua</h1>
            <p class="mt-2 text-center text-muted-foreground">Gratis. Simpan riwayat pengukuran dan lihat grafik pertumbuhan anak.</p>
            <form method="POST" action="{{ route('register') }}" class="card mt-8 space-y-5" x-data="{ busy: false }" @submit="busy = true">
                @csrf
                <x-input name="name" label="Nama Anda" required autofocus autocomplete="name" />
                <x-input name="email" label="Email" type="email" required autocomplete="email" />
                <x-input name="password" label="Kata sandi" type="password" required autocomplete="new-password" hint="Minimal 8 karakter, berisi huruf dan angka." />
                <x-input name="password_confirmation" label="Ulangi kata sandi" type="password" required autocomplete="new-password" />
                <x-button class="w-full" loading>Daftar</x-button>
                <p class="text-xs text-muted-foreground">Kami hanya menyimpan nama, email, dan data anak yang Anda masukkan. Data anak hanya bisa dilihat oleh Anda.</p>
            </form>
            <p class="mt-6 text-center text-sm text-muted-foreground">Sudah punya akun? <a href="{{ route('login') }}" class="font-medium">Masuk</a></p>
        </div>
    </div>
</x-layouts.app>
