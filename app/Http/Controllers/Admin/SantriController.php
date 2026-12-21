<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PendaftaranStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSantriStatusRequest;
use App\Models\Santri;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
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
            ]);
        });

        return redirect()
            ->route('admin.dashboard')
            ->with('success', "Status pendaftaran {$santri->nama_lengkap} diubah menjadi {$status->label()}.");
    }
}
