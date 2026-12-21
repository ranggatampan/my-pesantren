<?php

namespace App\Http\Controllers\Admin;

use App\Enums\JenisTransaksi;
use App\Enums\PendaftaranStatus;
use App\Enums\StatusTagihan;
use App\Enums\StatusTransaksi;
use App\Http\Controllers\Controller;
use App\Models\PsbSetting;
use App\Models\Santri;
use App\Models\TagihanSpp;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the administrator dashboard.
     */
    public function __invoke(Request $request): View
    {
        $santris = Santri::query()->with('user')->latest()->get();
        $psbSetting = PsbSetting::current();

        return view('admin.dashboard', [
            'user' => $request->user(),
            'santris' => $santris,
            'psbSetting' => $psbSetting,
            'stepIcons' => PsbSetting::STEP_ICONS,
            'stats' => [
                [
                    'label' => 'Total Pendaftar',
                    'value' => (string) $santris->count(),
                    'note' => 'Semua pendaftaran',
                    'icon' => 'users',
                ],
                [
                    'label' => 'Menunggu Verifikasi',
                    'value' => (string) $santris->where('status_pendaftaran', PendaftaranStatus::Pending)->count(),
                    'note' => 'Perlu ditinjau',
                    'icon' => 'clock',
                ],
                [
                    'label' => 'Diterima',
                    'value' => (string) $santris->where('status_pendaftaran', PendaftaranStatus::Diterima)->count(),
                    'note' => 'Lulus seleksi',
                    'icon' => 'check',
                ],
                [
                    'label' => 'Ditolak',
                    'value' => (string) $santris->where('status_pendaftaran', PendaftaranStatus::Ditolak)->count(),
                    'note' => 'Tidak lulus',
                    'icon' => 'close',
                ],
            ],
            'keuangan' => [
                'pendingTopUp' => Transaction::query()
                    ->where('jenis', JenisTransaksi::Topup->value)
                    ->where('status', StatusTransaksi::Pending->value)
                    ->count(),
                'belumDibayar' => TagihanSpp::query()
                    ->where('status', StatusTagihan::BelumDibayar->value)
                    ->count(),
                'totalSaldo' => (int) Wallet::query()->sum('saldo'),
            ],
        ]);
    }
}
