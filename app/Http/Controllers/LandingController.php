<?php

namespace App\Http\Controllers;
use App\Models\Informasi;
use App\Enums\StatusDonasi;
use App\Models\AcademicCalendarSetting;
use App\Models\AcademicEvent;
use App\Models\Campaign;
use App\Models\KoperasiSetting;
use App\Models\Product;
use App\Models\PsbSetting;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class LandingController extends Controller
{
    public function __invoke(): View
    {
        $activeCampaignsQuery = Campaign::query()->aktif();
        $activeCampaignsCount = (clone $activeCampaignsQuery)->count();

        $campaigns = $activeCampaignsQuery
            ->withCount([
                'donations as donors_count' => fn ($query) => $query->where('status', StatusDonasi::Terverifikasi->value),
                'reports',
            ])
            ->withSum('reports as disbursed_sum', 'nominal_tersalurkan')
            ->latest()
            ->limit(3)
            ->get()
            ->map(fn (Campaign $campaign): array => $campaign->toLandingCard())
            ->all();


        $products = Product::query()
            ->tersedia()
            ->orderBy('nama_produk')
            ->get()
            ->map(fn (Product $product): array => $product->toLandingCard())
            ->values()
            ->all();

        $koperasiSetting = KoperasiSetting::current()->toFrontendConfig();
        $psbSetting = PsbSetting::current();

        /** @var User|null $authUser */
        $authUser = Auth::user();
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
                [
                    'label' => 'Santri Aktif',
                    'value' => number_format($psbSetting->total_santri_pondok, 0, ',', '.'),
                    'suffix' => '+',
                    'count' => $psbSetting->total_santri_pondok,
                    'icon' => 'users',
                ],
                ['label' => 'Pengajar & Pembina', 'value' => '86', 'suffix' => '', 'count' => 86, 'icon' => 'graduation-cap'],
                ['label' => 'Unit Usaha Kopontren', 'value' => '12', 'suffix' => '', 'count' => 12, 'icon' => 'store'],
                ['label' => 'Tahun Berdiri', 'value' => '1998', 'suffix' => '', 'count' => null, 'icon' => 'calendar'],
            ],
            'about' => [
                'Pondok Pesantren Al-Hamdan berdiri sejak 1998 sebagai pesantren modern yang memadukan kurikulum nasional, pendidikan diniyah, dan pembinaan tahfidz Al-Qur\'an dalam satu ekosistem asrama yang utuh.',
                'Kami percaya pendidikan terbaik lahir dari keteladanan. Karena itu setiap santri didampingi pembina 24 jam, dilibatkan dalam kegiatan sosial, dan dilatih mandiri melalui unit usaha Kopontren yang dikelola bersama.',
            ],
            'vision' => 'Menjadi pesantren rujukan di Jawa Tengah yang melahirkan generasi Qur\'ani, berakhlak mulia, dan mandiri secara ekonomi pada tahun 2035.',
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
                'role' => 'Pengasuh Pondok Pesantren Al-Hamdan',
            ],
            'products' => $products,
            'koperasiSetting' => $koperasiSetting,
            'isWali' => $isWali,
            'waliSantris' => $waliSantris,
            'waliWalletSaldo' => $waliWalletSaldo,
            'waliServicesLocked' => $waliServicesLocked,
            'campaigns' => $campaigns,
            'activeCampaignsCount' => $activeCampaignsCount,
            'psb' => $psbSetting,
            'steps' => $psbSetting->steps,
            'requirements' => $psbSetting->requirements,
            'schedule' => $psbSetting->scheduleRows(),
            'calendarSetting' => AcademicCalendarSetting::current(),
            'upcomingEvents' => AcademicEvent::query()->publik()->mendatang()->limit(4)->get(),
            'informasis' => Informasi::query()
                ->published()
                ->where('target_penerima', 'Publik')
                ->latest('tanggal_publikasi')
                ->latest('id')
                ->limit(3)
                ->get(),

        ]);
    }
}
