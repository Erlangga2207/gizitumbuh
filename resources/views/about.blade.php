@php
    $bands = config('anthropometry.categories');
    $fmt = fn ($v) => str_replace('-', '−', (string) $v);
    $conditions = function (array $list) use ($fmt) {
        $rows = [];
        $prev = null;
        foreach ($list as $band) {
            $cat = \App\Enums\NutritionCategory::from($band['category']);
            $lower = $prev === null ? null : ($prev['inclusive'] ? 'z > '.$fmt($prev['max']) : 'z ≥ '.$fmt($prev['max']));
            $upper = $band['max'] === null ? null : ($band['inclusive'] ? 'z ≤ '.$fmt($band['max']) : 'z < '.$fmt($band['max']));
            $rows[] = [$cat, implode(' dan ', array_filter([$lower, $upper]))];
            $prev = $band;
        }

        return $rows;
    };
@endphp
<x-layouts.app title="Tentang & metodologi" description="Sumber data, rumus z-score, dan kategori status gizi yang dipakai GiziTumbuh.">
    <div class="container-page py-8 sm:py-12">
        <div class="max-w-prose">
            <h1 class="text-[1.625rem] leading-[2.125rem] sm:text-3xl">Tentang & metodologi</h1>
            <p class="mt-3 text-lg text-muted-foreground">GiziTumbuh membantu orang tua mengecek status gizi anak usia 0–60 bulan dan langsung memberi bacaan yang sesuai hasilnya. GiziTumbuh adalah alat bantu skrining dan edukasi, <strong class="text-foreground">bukan alat diagnosis</strong>.</p>
        </div>

        <div class="prose-article mt-8">
            <h2>Sumber data</h2>
            <p>Perhitungan mengikuti <strong>Permenkes No. 2 Tahun 2020 tentang Standar Antropometri Anak</strong>, yang memakai <a href="https://www.who.int/tools/child-growth-standards/standards" rel="noopener" target="_blank">WHO Child Growth Standards</a> untuk anak 0–60 bulan. Tabel acuan (730 baris parameter L, M, dan S) disalin dari tabel resmi WHO lewat paket open-source pygrowup (lisensi BSD) tanpa mengubah angka.</p>

            <h2>Tiga indeks yang dihitung</h2>
            <ul>
                @foreach (\App\Enums\DisplayIndicator::cases() as $indicator)
                    <li><strong>{{ $indicator->label() }}</strong> ({{ strtolower($indicator->longLabel()) }}). {{ $indicator->explanation() }}</li>
                @endforeach
            </ul>

            <h2>Cara menghitung, singkatnya</h2>
            <p>Untuk setiap indeks, ukuran anak dibandingkan dengan tabel acuan WHO untuk jenis kelamin dan umur (atau panjang badan) yang sama. Hasilnya berupa <strong>z-score</strong>, yaitu seberapa jauh ukuran anak dari rata-rata anak seusianya. Angka 0 berarti tepat di rata-rata, −2 berarti dua simpangan baku di bawah rata-rata.</p>
            <p>Rumus yang dipakai adalah metode LMS dari WHO: <code>z = ((y / M)<sup>L</sup> − 1) / (L × S)</code>, dengan <em>y</em> berat atau panjang badan anak. Untuk indeks berbasis berat, nilai di luar ±3 dihitung dengan metode <em>restricted z-score</em> WHO. Beberapa aturan lain:</p>
            <ul>
                <li>Umur dihitung dalam bulan penuh.</li>
                <li>Anak di bawah 24 bulan seharusnya diukur berbaring. Jika diukur berdiri, hasilnya ditambah 0,7 cm. Anak 24 bulan ke atas yang diukur berbaring dikurangi 0,7 cm.</li>
                <li>Tabel BB/PB dan BB/TB berjarak 0,5 cm, jadi nilai di antaranya dihitung dengan interpolasi linear.</li>
                <li>Hasil yang tidak masuk akal secara biologis (misalnya BB/U di bawah −6 atau di atas +5) ditolak supaya Anda memeriksa ulang data yang dimasukkan.</li>
            </ul>
            <p>Seluruh perhitungan diuji otomatis dengan 10 kasus uji yang nilainya dicocokkan dengan implementasi referensi.</p>
        </div>

        <h2 class="mt-10 text-xl font-semibold">Kategori status gizi (Permenkes No. 2 Tahun 2020)</h2>
        <div class="mt-4 grid gap-4 lg:grid-cols-3">
            @foreach (\App\Enums\DisplayIndicator::cases() as $indicator)
                <div class="card relative overflow-x-auto">
                    <h3 class="text-base font-semibold">{{ $indicator->label() }}</h3>
                    <table class="mt-3 w-full text-sm">
                        <thead><tr class="border-b border-border text-left text-muted-foreground"><th class="py-2 font-medium">Kategori</th><th class="py-2 font-medium">z-score</th></tr></thead>
                        <tbody>
                            @foreach ($conditions($bands[$indicator->value]) as [$category, $condition])
                                <tr class="border-b border-border align-top">
                                    <td class="py-2 pr-2">{{ $category->label() }}<br><x-status-badge :severity="$category->severity()" class="mt-1 px-1.5 py-0.5 text-xs" /></td>
                                    <td class="py-2 tabular-nums whitespace-nowrap">{{ $condition }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endforeach
        </div>

        <div class="prose-article mt-10">
            <h2>Tingkat keseluruhan</h2>
            <p>Tingkat keseluruhan adalah tingkat terberat dari ketiga indeks.</p>
            <ul>
                @foreach (\App\Enums\Severity::cases() as $severity)
                    <li><strong>{{ $severity->label() }}</strong>: {{ $severity->message() }}</li>
                @endforeach
            </ul>

            <h2>Batasan</h2>
            <ul>
                <li>Hasil adalah skrining edukatif, bukan diagnosis. Diagnosis hanya bisa ditegakkan oleh tenaga kesehatan.</li>
                <li>Akurasi bergantung pada cara menimbang dan mengukur. Baca <a href="{{ route('articles.show', \App\Services\ArticleRecommender::MEASURING_SLUG) }}">panduan menimbang dan mengukur</a>.</li>
                <li>IMT/U dan lingkar kepala belum dihitung.</li>
            </ul>

            <h2>Data yang kami simpan</h2>
            <p>Cek tanpa akun tidak disimpan sama sekali. Jika Anda mendaftar, kami menyimpan nama, email, kata sandi (dalam bentuk hash), serta nama panggilan, jenis kelamin, tanggal lahir, dan riwayat pengukuran anak yang Anda masukkan. Data anak hanya bisa dilihat oleh akun Anda, dan bisa Anda hapus kapan saja.</p>

            <h2>Tim</h2>
            <p>GiziTumbuh dibuat untuk IT Competition 2026 cabang Web Development oleh mahasiswa Teknologi Rekayasa Perangkat Lunak: Erlangga Haryo Pangestu, Ibni Atha Fauzi, dan Kurniawan.</p>
        </div>
    </div>
</x-layouts.app>
