<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PendaftaranStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSantriStatusRequest;
use App\Models\Santri;
use Illuminate\Http\RedirectResponse;

class SantriController extends Controller
{
    public function updateStatus(UpdateSantriStatusRequest $request, Santri $santri): RedirectResponse
    {
        $status = PendaftaranStatus::from($request->validated('status'));

        $santri->update([
            'status_pendaftaran' => $status,
        ]);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', "Status pendaftaran {$santri->nama_lengkap} diubah menjadi {$status->label()}.");
    }
}
