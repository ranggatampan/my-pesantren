<?php

namespace App\Http\Controllers;

use App\Enums\StatusDonasi;
use App\Models\Campaign;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;

class LandingController extends Controller
{
    public function __invoke(): View
    {
        $campaigns = Campaign::query()
            ->aktif()
            ->withCount(['donations as donors_count' => fn ($query) => $query->where('status', StatusDonasi::Terverifikasi->value)])
            ->latest()
            ->limit(2)
            ->get()
            ->map(fn (Campaign $campaign): array => [
                'id' => $campaign->id,
                'title' => $campaign->judul,
                'summary' => Str::limit($campaign->deskripsi, 140),
                'tag' => $campaign->kategori,
                'raised' => $campaign->terkumpul,
                'target' => $campaign->target_dana,
                'donors' => $campaign->donors_count,
                'days_left' => $campaign->daysLeft(),
                'icon' => $campaign->ikon,
                'percentage' => $campaign->progressPercentage(),
            ])
            ->all();

        return view('landing', [
            'pesantren' => config('pesantren'),
            'stats' => [
                ['label' => 'Santri Aktif', 'value' => '1.250', 'suffix' => '+', 'count' => 1250, 'icon' => 'users'],
                ['label' => 'Pengajar & Pembina', 'value' => '86', 'suffix' => '', 'count' => 86, 'icon' => 'graduation-cap'],
                ['label' => 'Unit Usaha Kopontren', 'value' => '12', 'suffix' => '', 'count' => 12, 'icon' => 'store'],
                ['label' => 'Tahun Berdiri', 'value' => '1998', 'suffix' => '', 'count' => null, 'icon' => 'calendar'],
            ],
            'about' => [
                'Pondok Pesantren Al-Hikmah berdiri sejak 1998 sebagai pesantren modern yang memadukan kurikulum nasional, pendidikan diniyah, dan pembinaan tahfidz Al-Qur\'an dalam satu ekosistem asrama yang utuh.',
                'Kami percaya pendidikan terbaik lahir dari keteladanan. Karena itu setiap santri didampingi pembina 24 jam, dilibatkan dalam kegiatan sosial, dan dilatih mandiri melalui unit usaha Kopontren yang dikelola bersama.',
            ],
            'vision' => 'Menjadi pesantren rujukan di Jawa Barat yang melahirkan generasi Qur\'ani, berakhlak mulia, dan mandiri secara ekonomi pada tahun 2035.',
            'missions' => [
                'Menyelenggarakan pendidikan diniyah dan kurikulum nasional yang seimbang antara ilmu, adab, dan keterampilan.',
                'Membina tahfidz Al-Qur\'an, kajian kitab kuning, serta pembiasaan ibadah dan akhlak harian.',
                'Mengembangkan Kopontren dan unit usaha santri sebagai sarana belajar kemandirian ekonomi.',
            ],
            'values' => [
                ['title' => 'Ikhlas Beramal', 'description' => 'Setiap aktivitas diniatkan untuk ibadah dan kemaslahatan umat.', 'icon' => 'heart'],
                ['title' => 'Disiplin & Adab', 'description' => 'Tertib waktu, santun dalam pergaulan, dan bertanggung jawab atas amanah.', 'icon' => 'shield-check'],
                ['title' => 'Mandiri & Inovatif', 'description' => 'Terampil berwirausaha dan terbuka pada cara baru yang bermanfaat.', 'icon' => 'sparkles'],
            ],
            'quote' => [
                'text' => 'Ilmu yang bermanfaat adalah ilmu yang membentuk adab dan menghidupkan kepedulian pada sesama.',
                'author' => 'KH. Ahmad Fauzi',
                'role' => 'Pengasuh Pondok Pesantren Al-Hikmah',
            ],
            'products' => [
                [
                    'name' => 'Kopi Arabika Santri',
                    'category' => 'Olahan Kopi',
                    'description' => 'Single origin dari kebun pesantren, disangrai medium untuk rasa cokelat dan jeruk yang seimbang.',
                    'price' => 45000,
                    'unit' => '250 gram',
                    'badge' => 'Best Seller',
                    'icon' => 'coffee',
                    'tint_from' => '#F4E8D6',
                    'tint_to' => '#D9BC92',
                ],
                [
                    'name' => 'Madu Hutan Asli',
                    'category' => 'Hasil Bumi',
                    'description' => 'Madu murni dari peternak binaan pesantren, tanpa campuran gula dan tanpa pemanasan.',
                    'price' => 85000,
                    'unit' => '500 ml',
                    'badge' => 'Stok Terbatas',
                    'icon' => 'droplet',
                    'tint_from' => '#FBEBC6',
                    'tint_to' => '#E9C06A',
                ],
                [
                    'name' => 'Beras Organik Premium',
                    'category' => 'Sembako',
                    'description' => 'Beras pandan wangi dari sawah organik mitra pesantren, pulen dan beraroma alami.',
                    'price' => 78000,
                    'unit' => '5 kg',
                    'badge' => 'Baru',
                    'icon' => 'wheat',
                    'tint_from' => '#E7F2E4',
                    'tint_to' => '#BFD9BC',
                ],
                [
                    'name' => 'Batik Tulis Pesantren',
                    'category' => 'Kriya Santri',
                    'description' => 'Batik tulis motif khas pesantren karya santri, pewarna alami, dan dikerjakan secara handmade.',
                    'price' => 185000,
                    'unit' => 'per pcs',
                    'badge' => 'Handmade',
                    'icon' => 'palette',
                    'tint_from' => '#F0E4DC',
                    'tint_to' => '#C9A392',
                ],
            ],
            'campaigns' => $campaigns,
            'steps' => [
                ['title' => 'Pendaftaran Online', 'description' => 'Isi formulir pendaftaran dan unggah berkas persyaratan melalui portal PSB.', 'meta' => '±10 menit', 'icon' => 'book-open'],
                ['title' => 'Verifikasi Berkas', 'description' => 'Panitia memeriksa kelengkapan dan keabsahan dokumen calon santri.', 'meta' => '1–2 hari kerja', 'icon' => 'shield-check'],
                ['title' => 'Tes Seleksi', 'description' => 'Tes baca Al-Qur\'an, wawancara, dan potensi akademik bersama pembina.', 'meta' => '±90 menit', 'icon' => 'users'],
                ['title' => 'Daftar Ulang', 'description' => 'Pelunasan administrasi, pengambilan seragam, dan orientasi santri baru.', 'meta' => '2 hari', 'icon' => 'check'],
            ],
            'requirements' => [
                'Fotokopi Kartu Keluarga',
                'Akta Kelahiran',
                'Ijazah / Surat Keterangan Lulus',
                'Pas foto 3×4 (4 lembar)',
                'KTP orang tua / wali',
                'Surat keterangan sehat',
            ],
            'schedule' => [
                ['label' => 'Gelombang', 'value' => '1 (satu)'],
                ['label' => 'Periode', 'value' => '1 November – 31 Desember 2026'],
                ['label' => 'Kuota', 'value' => '120 santri'],
                ['label' => 'Tes seleksi', 'value' => '10 Januari 2027'],
            ],
        ]);
    }
}
