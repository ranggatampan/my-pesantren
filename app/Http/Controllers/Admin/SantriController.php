<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PendaftaranStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSantriStatusRequest;
use App\Models\Santri;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SantriController extends Controller
{
    public function updateStatus(UpdateSantriStatusRequest $request, Santri $santri): RedirectResponse
    {
        $status = PendaftaranStatus::from($request->validated('status'));

        DB::transaction(function () use ($santri, $status): void {
            $locked = Santri::query()->lockForUpdate()->findOrFail($santri->getKey());

            if ($locked->status_pendaftaran !== PendaftaranStatus::Pending) {
                throw ValidationException::withMessages([
                    'status' => 'Status pendaftaran santri sudah final dan tidak dapat diubah kembali.',
                ]);
            }

            $locked->update([
                'status_pendaftaran' => $status,
                'status_santri' => 'aktif',
                'tanggal_nonaktif' => null,
            ]);
        });

        return redirect()
            ->route('admin.dashboard')
            ->with('success', "Status pendaftaran {$santri->nama_lengkap} diubah menjadi {$status->label()}.");
    }

    public function updateKeaktifan(Request $request, Santri $santri): RedirectResponse
    {
        if ($santri->status_pendaftaran !== PendaftaranStatus::Diterima) {
            return back()->withErrors([
                'status_santri' => 'Hanya santri yang sudah diterima yang dapat diubah status keaktifannya.',
            ]);
        }

        $validated = $request->validate([
            'status_santri' => ['required', Rule::in(array_keys(Santri::STATUS_SANTRI_LIST))],
        ]);

        $newStatus = $validated['status_santri'];

        $santri->update([
            'status_santri' => $newStatus,
            'tanggal_nonaktif' => $newStatus === 'aktif' ? null : now()->toDateString(),
        ]);

        $label = Santri::STATUS_SANTRI_LIST[$newStatus];

        return redirect()
            ->route('admin.dashboard', ['tab' => 'santri'])
            ->with('success', "Status santri {$santri->nama_lengkap} berhasil diubah menjadi {$label}.");
    }
}
