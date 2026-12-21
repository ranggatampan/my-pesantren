<?php

namespace App\Http\Controllers\Psb;

use App\Enums\PendaftaranStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Psb\StorePortalRegistrationRequest;
use App\Models\Order;
use App\Models\PsbSetting;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class PortalController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user?->isAdmin()) {
            return redirect()
                ->route('admin.dashboard')
                ->with('info', 'Akun admin tidak dapat mendaftarkan santri melalui portal. Kelola pendaftaran dari dashboard admin.');
        }

        $psb = PsbSetting::current();

        if (! $psb->is_open) {
            $waPhone = Order::normalizePhone(config('pesantren.phone_link') ?? config('pesantren.phone'));
            $waMessage = rawurlencode(
                "Assalamu'alaikum Panitia PSB ".config('pesantren.short_name').', saya ingin menanyakan informasi jadwal pendaftaran santri baru.',
            );

            return view('psb.closed', [
                'pesantren' => config('pesantren'),
                'psb' => $psb,
                'whatsappUrl' => $waPhone ? "https://wa.me/{$waPhone}?text={$waMessage}" : null,
            ]);
        }

        return view('psb.index', [
            'pesantren' => config('pesantren'),
            'psb' => $psb,
            'user' => $user,
            'jenjangOptions' => collect(config('pesantren.jenjang'))
                ->mapWithKeys(fn (string $jenjang): array => [$jenjang => $jenjang])
                ->all(),
            'steps' => [
                ['title' => 'Kirim formulir', 'description' => 'Lengkapi data calon santri dan kirim melalui formulir di samping.'],
                ['title' => 'Verifikasi admin', 'description' => 'Panitia memeriksa kelengkapan data dan NISN calon santri.'],
                ['title' => 'Pantau status', 'description' => 'Status Diterima atau Ditolak tampil pada tabel riwayat di dashboard wali.'],
            ],
        ]);
    }

    public function store(StorePortalRegistrationRequest $request): RedirectResponse
    {
        $user = $request->user();

        if ($user?->isAdmin()) {
            return redirect()
                ->route('admin.dashboard')
                ->with('info', 'Akun admin tidak dapat mendaftarkan santri melalui portal. Kelola pendaftaran dari dashboard admin.');
        }

        [$wali, $santri, $createdAccount] = $this->storeRegistration($request, $user);

        if ($createdAccount) {
            Auth::login($wali);
            $request->session()->regenerate();
        }

        return redirect()
            ->route('parent.dashboard')
            ->with('success', "Pendaftaran {$santri->nama_lengkap} berhasil dikirim dan menunggu verifikasi admin.");
    }

    /**
     * @return array{0: User, 1: Santri, 2: bool}
     */
    private function storeRegistration(StorePortalRegistrationRequest $request, ?User $user): array
    {
        $storedFiles = [];

        try {
            $storedFiles['pas_foto'] = $request->file('pas_foto')->store('psb/foto', 'public');
            $storedFiles['kartu_keluarga'] = $request->file('kartu_keluarga')->store('psb/dokumen', 'public');
            $storedFiles['akta_kelahiran'] = $request->file('akta_kelahiran')->store('psb/dokumen', 'public');

            return DB::transaction(function () use ($request, $user, $storedFiles): array {
                $createdAccount = $user === null;

                if ($createdAccount) {
                    $account = $request->accountData();

                    $user = User::create([
                        'name' => $account['name'],
                        'email' => $account['email'],
                        'password' => $account['password'],
                        'role' => UserRole::WaliSantri,
                    ]);
                }

                $santri = $user->santris()->create([
                    ...$request->santriData(),
                    ...$storedFiles,
                    'status_pendaftaran' => PendaftaranStatus::Pending,
                ]);

                return [$user, $santri, $createdAccount];
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete(array_values($storedFiles));

            throw $exception;
        }
    }
}
