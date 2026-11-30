<?php

namespace App\Http\Controllers\WaliSantri;

use App\Enums\PendaftaranStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\WaliSantri\StoreSantriRequest;
use Illuminate\Http\RedirectResponse;

class SantriController extends Controller
{
    public function store(StoreSantriRequest $request): RedirectResponse
    {
        $santri = $request->user()->santris()->create([
            ...$request->validated(),
            'status_pendaftaran' => PendaftaranStatus::Pending,
        ]);

        return redirect()
            ->route('parent.dashboard')
            ->with('success', "Pendaftaran {$santri->nama_lengkap} berhasil dikirim dan menunggu verifikasi admin.");
    }
}
