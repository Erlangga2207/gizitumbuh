<x-layouts.app title="Masuk">
    <div class="container-page flex justify-center py-12">
        <div class="w-full max-w-md">
            <h1 class="text-center text-[1.625rem] leading-[2.125rem] sm:text-3xl">Masuk ke GiziTumbuh</h1>
            <p class="mt-2 text-center text-muted-foreground">Pantau riwayat pengukuran dan grafik pertumbuhan anak.</p>
            <form method="POST" action="{{ route('login') }}" class="card mt-8 space-y-5" x-data="{ busy: false }" @submit="busy = true">
                @csrf
                <x-input name="email" label="Email" type="email" required autofocus autocomplete="email" />
                <x-input name="password" label="Kata sandi" type="password" required autocomplete="current-password" />
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="remember" value="1" class="size-4 accent-primary"> Ingat saya
                </label>
                <x-button class="w-full" loading>Masuk</x-button>
            </form>
            <p class="mt-6 text-center text-sm text-muted-foreground">Belum punya akun? <a href="{{ route('register') }}" class="font-medium">Daftar gratis</a></p>
        </div>
    </div>
</x-layouts.app>
