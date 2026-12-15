{{-- Field pengukuran, dipakai cek tamu dan tambah pengukuran. Butuh Alpine: position, measured. --}}
<x-input name="measured_at" label="Tanggal ukur" type="date" :value="now()->toDateString()" max="{{ now()->toDateString() }}" required x-model="measured" />
<div class="grid gap-4 sm:grid-cols-2">
    <x-input name="weight_kg" label="Berat badan" suffix="kg" inputmode="decimal" placeholder="contoh: 8,5" required autocomplete="off" />
    <x-input name="length_height_cm" label="Panjang/tinggi badan" suffix="cm" inputmode="decimal" placeholder="contoh: 76" required autocomplete="off" />
</div>
<div>
    <x-radio-cards name="measurement_position" label="Posisi saat diukur" :options="\App\Enums\MeasurementPosition::options()" x-model="position" x-on:change="touched = true" />
    <p class="mt-1.5 text-sm text-muted-foreground">Anak di bawah 2 tahun diukur berbaring (panjang badan), 2 tahun ke atas berdiri (tinggi badan). Pilihan diisi otomatis sesuai umur.</p>
</div>
