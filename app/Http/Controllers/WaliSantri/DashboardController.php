<?php

namespace App\Http\Controllers\WaliSantri;

use App\Models\Informasi;
use App\Enums\PendaftaranStatus;
use App\Enums\StatusDonasi;
use App\Enums\StatusPesanan;
use App\Http\Controllers\Controller;
use App\Models\AcademicCalendarSetting;
use App\Models\AcademicEvent;
use App\Models\Campaign;
use App\Models\Product;
use App\Models\PsbSetting;
use App\Models\TagihanSpp;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the wali santri dashboard.
     */
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $wallet = $user->wallet()->firstOrCreate([]);

        $tagihans = TagihanSpp::query()
            ->whereHas('santri', fn ($query) => $query->where('user_id', $user->id))
            ->with('santri')
            ->orderByDesc('bulan_tahun')
            ->latest()
            ->get();

        $topUps = $wallet->transactions()
            ->where('jenis', 'topup')
            ->latest()
            ->limit(5)
            ->get();

        $products = Product::query()
            ->tersedia()
            ->orderBy('nama_produk')
            ->get();

        $orders = $user->orders()
            ->with('items.product')
            ->latest()
            ->limit(5)
            ->get();

        $activeOrders = $user->orders()
            ->with('items.product')
            ->whereIn('status', [StatusPesanan::Pending->value, StatusPesanan::Diproses->value])
            ->latest()
            ->get();

        $campaigns = Campaign::query()
            ->aktif()
            ->withCount([
                'donations as donors_count' => fn ($query) => $query->where('status', StatusDonasi::Terverifikasi->value),
                'reports',
            ])
            ->withSum('reports as disbursed_sum', 'nominal_tersalurkan')
            ->latest()
            ->get();

        $donations = $user->donations()
            ->with('campaign')
            ->latest()
            ->limit(5)
            ->get();

        return view('wali-santri.dashboard', [
            'user' => $user,
            'wallet' => $wallet,
            'santris' => $user->santris()->latest()->get(),
            'servicesLocked' => $user->hasPendingSantriVerification(),
            'pendingSantris' => $user->santris()
                ->where('status_pendaftaran', PendaftaranStatus::Pending->value)
                ->count(),
            'tagihans' => $tagihans,
            'topUps' => $topUps,
            'products' => $products,
            'orders' => $orders,
            'activeOrders' => $activeOrders,
            'psb' => PsbSetting::current(),
            'campaigns' => $campaigns,
            'donations' => $donations,
            'calendarSetting' => AcademicCalendarSetting::current(),
            'calendarEvents' => AcademicEvent::query()
                ->orderBy('tanggal_mulai')
                ->orderBy('id')
                ->get()
                ->map(fn (AcademicEvent $event): array => $event->toCalendarArray())
                ->values()
                ->all(),
            'calendarKategoriOptions' => AcademicEvent::KATEGORI,
            'informasis' => Informasi::query()
                ->published()
                ->whereIn('target_penerima', ['Wali Santri', 'Publik'])
                ->latest('tanggal_publikasi')
                ->latest('id')
                ->limit(6)
                ->get(),
        ]);
    }
}
