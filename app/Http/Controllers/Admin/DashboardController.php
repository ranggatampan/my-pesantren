<?php

namespace App\Http\Controllers\Admin;

use App\Enums\JenisKelamin;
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
    public function __invoke(Request $request): View
    {
        $activeTab = $request->query('tab') === 'santri' ? 'santri' : 'pendaftaran';
        $search = trim((string) $request->query('q', ''));

        $pendaftaranQuery = Santri::query()->with('user')->latest();
        $santriDiterimaQuery = Santri::query()
            ->with('user')
            ->where('status_pendaftaran', PendaftaranStatus::Diterima)
            ->orderByRaw("CASE status_santri WHEN 'aktif' THEN 0 WHEN 'lulus' THEN 1 ELSE 2 END")
            ->latest('updated_at');

        if ($search !== '') {
            $applySearch = function ($query) use ($search): void {
                $query->where(function ($q) use ($search): void {
                    $q->where('nama_lengkap', 'like', "%{$search}%")
                        ->orWhere('nisn', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
                });
            };

            if ($activeTab === 'santri') {
                $applySearch($santriDiterimaQuery);
            } else {
                $applySearch($pendaftaranQuery);
            }
        }

        $santris = $pendaftaranQuery
            ->paginate(6, ['*'], 'page')
            ->withQueryString();

        $santriDiterima = $santriDiterimaQuery
            ->paginate(6, ['*'], 'santri_page')
            ->withQueryString();

        $allSantri = Santri::query()
            ->select(['status_pendaftaran', 'status_santri', 'jenis_kelamin'])
            ->get();

        $psbSetting = PsbSetting::current();

        $totalPendaftar = $allSantri->count();
        $menungguCount = $allSantri->where('status_pendaftaran', PendaftaranStatus::Pending)->count();
        $diterimaCount = $allSantri->where('status_pendaftaran', PendaftaranStatus::Diterima)->count();
        $ditolakCount = $allSantri->where('status_pendaftaran', PendaftaranStatus::Ditolak)->count();

        $diterimaCollection = $allSantri->where('status_pendaftaran', PendaftaranStatus::Diterima);
        $aktifCount = $diterimaCollection->where('status_santri', 'aktif')->count();
        $lulusCount = $diterimaCollection->where('status_santri', 'lulus')->count();
        $keluarCount = $diterimaCollection->where('status_santri', 'keluar')->count();

        $lakiCount = $allSantri->where('jenis_kelamin', JenisKelamin::LakiLaki)->count();
        $perempuanCount = $allSantri->where('jenis_kelamin', JenisKelamin::Perempuan)->count();

        if ($totalPendaftar > 0) {
            $lakiPercent = (int) round(($lakiCount / $totalPendaftar) * 100);
            $perempuanPercent = max(0, 100 - $lakiPercent);
        } else {
            $lakiPercent = 0;
            $perempuanPercent = 0;
        }

        return view('admin.dashboard', [
            'user' => $request->user(),
            'activeTab' => $activeTab,
            'search' => $search,
            'santris' => $santris,
            'santriDiterima' => $santriDiterima,
            'psbSetting' => $psbSetting,
            'stepIcons' => PsbSetting::STEP_ICONS,
            'pendaftarCounts' => [
                'total' => $totalPendaftar,
                'pending' => $menungguCount,
                'diterima' => $diterimaCount,
                'ditolak' => $ditolakCount,
            ],
            'keaktifanCounts' => [
                'aktif' => $aktifCount,
                'lulus' => $lulusCount,
                'keluar' => $keluarCount,
            ],
            'genderStats' => [
                'lakiCount' => $lakiCount,
                'perempuanCount' => $perempuanCount,
                'lakiPercent' => $lakiPercent,
                'perempuanPercent' => $perempuanPercent,
                'hasData' => $totalPendaftar > 0,
            ],
            'stats' => [
                [
                    'label' => 'Total Pendaftar',
                    'value' => (string) $totalPendaftar,
                    'note' => 'Semua pendaftaran',
                    'icon' => 'users',
                ],
                [
                    'label' => 'Menunggu Verifikasi',
                    'value' => (string) $menungguCount,
                    'note' => 'Perlu ditinjau',
                    'icon' => 'clock',
                ],
                [
                    'label' => 'Diterima',
                    'value' => (string) $diterimaCount,
                    'note' => 'Lulus seleksi',
                    'icon' => 'check',
                ],
                [
                    'label' => 'Ditolak',
                    'value' => (string) $ditolakCount,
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
