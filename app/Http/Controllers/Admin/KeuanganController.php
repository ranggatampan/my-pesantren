<?php

namespace App\Http\Controllers\Admin;

use App\Enums\JenisTransaksi;
use App\Enums\StatusTagihan;
use App\Enums\StatusTransaksi;
use App\Http\Controllers\Controller;
use App\Models\Santri;
use App\Models\TagihanSpp;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KeuanganController extends Controller
{
    public function __invoke(Request $request): View
    {
        $pendingTopUps = Transaction::query()
            ->where('jenis', JenisTransaksi::Topup->value)
            ->where('status', StatusTransaksi::Pending->value)
            ->with('wallet.user')
            ->latest()
            ->get();

        $topUpHistory = Transaction::query()
            ->where('jenis', JenisTransaksi::Topup->value)
            ->where('status', '!=', StatusTransaksi::Pending->value)
            ->with('wallet.user')
            ->latest()
            ->limit(15)
            ->get();

        // Hanya santri diterima & masih aktif yang bisa dibuatkan tagihan SPP baru
        $santris = Santri::query()
            ->aktif()
            ->orderBy('nama_lengkap')
            ->get();

        $tagihans = TagihanSpp::query()
            ->with('santri.user')
            ->latest()
            ->limit(50)
            ->get();

        return view('admin.keuangan', [
            'user' => $request->user(),
            'pendingTopUps' => $pendingTopUps,
            'topUpHistory' => $topUpHistory,
            'santris' => $santris,
            'tagihans' => $tagihans,
            'summary' => [
                'totalSaldo' => (int) Wallet::query()->sum('saldo'),
                'pendingTopUp' => $pendingTopUps->count(),
                'belumDibayar' => TagihanSpp::query()->where('status', StatusTagihan::BelumDibayar->value)->count(),
            ],
        ]);
    }
}
