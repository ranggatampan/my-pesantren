<?php

namespace App\Http\Controllers;

use App\Enums\StatusDonasi;
use App\Models\Campaign;
use App\Models\KoperasiSetting;
use App\Models\Product;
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

        $products = Product::query()
            ->tersedia()
            ->orderBy('nama_produk')
            ->get()
            ->map(fn (Product $product): array => $product->toLandingCard())
            ->values()
            ->all();

        $koperasiSetting = KoperasiSetting::current()->toFrontendConfig();

        $authUser = auth()->user();
        $isWali = $authUser?->isWaliSantri() ?? false;
        $waliSantris = $isWali
            ? $authUser->santris()
                ->orderBy('nama_lengkap')
                ->get(['id', 'nama_lengkap', 'jenjang_tujuan', 'status_pendaftaran'])
                ->map(fn ($santri): array => [
                    'id' => $santri->id,
                    'nama' => $santri->nama_lengkap,
                    'jenjang' => $santri->jenjang_tujuan ?: 'Santri',
                    'status' => $santri->status_pendaftaran->label(),
                ])
                ->all()
            : [];

        $waliWalletSaldo = $isWali ? (int) ($authUser->wallet?->saldo ?? 0) : 0;
        $waliServicesLocked = $isWali ? $authUser->hasPendingSantriVerification() : true;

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
            'products' => $products,
            'koperasiSetting' => $koperasiSetting,
            'isWali' => $isWali,
            'waliSantris' => $waliSantris,
            'waliWalletSaldo' => $waliWalletSaldo,
            'waliServicesLocked' => $waliServicesLocked,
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
