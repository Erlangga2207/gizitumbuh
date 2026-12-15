<x-layouts.app :title="$child->exists ? 'Ubah data anak' : 'Tambah anak'">
    <div class="container-page py-8 sm:py-12">
        <a href="{{ $child->exists ? route('children.show', $child) : route('dashboard') }}" class="inline-flex items-center gap-1 text-sm font-medium"><x-icon name="arrow-left" size="16" /> Kembali</a>
        <h1 class="mt-3 text-[1.625rem] leading-[2.125rem] sm:text-3xl">{{ $child->exists ? 'Ubah data '.$child->name : 'Tambah anak' }}</h1>

        <form method="POST" action="{{ $child->exists ? route('children.update', $child) : route('children.store') }}" class="card mt-6 max-w-xl space-y-5" x-data="{ busy: false }" @submit="busy = true">
            @csrf
            @if ($child->exists)
                @method('PUT')
            @endif
            <x-input name="name" label="Nama panggilan" :value="$child->name" required maxlength="60" hint="Cukup nama panggilan, tidak perlu nama lengkap." />
            <x-radio-cards name="sex" label="Jenis kelamin" :options="\App\Enums\Sex::options()" :value="$child->sex?->value" required />
            <x-input name="birth_date" label="Tanggal lahir" type="date" :value="$child->birth_date?->toDateString()" max="{{ now()->toDateString() }}" required />
            <x-button loading>{{ $child->exists ? 'Simpan perubahan' : 'Simpan' }}</x-button>
        </form>

        @if ($child->exists)
            <form method="POST" action="{{ route('children.destroy', $child) }}" class="mt-8 max-w-xl"
                x-data @submit="if (!confirm({{ Js::from('Hapus data '.$child->name.' beserta seluruh riwayat pengukurannya?') }})) $event.preventDefault()">
                @csrf
                @method('DELETE')
                <h2 class="text-lg font-semibold">Hapus data anak</h2>
                <p class="mt-1 text-sm text-muted-foreground">Seluruh riwayat pengukuran ikut terhapus dan tidak bisa dikembalikan.</p>
                <button type="submit" class="btn btn-danger mt-3"><x-icon name="trash-2" size="18" /> Hapus</button>
            </form>
        @endif
    </div>
</x-layouts.app>
