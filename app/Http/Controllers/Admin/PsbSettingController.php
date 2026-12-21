<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePsbSettingRequest;
use App\Models\PsbSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PsbSettingController extends Controller
{
    public function toggle(): RedirectResponse
    {
        $setting = PsbSetting::forUpdate();
        $setting->update([
            'is_open' => ! $setting->is_open,
        ]);

        $statusLabel = $setting->is_open ? 'dibuka' : 'ditutup';

        return back()->with('success', "Pendaftaran Santri Baru berhasil {$statusLabel}.");
    }

    public function updateSantriCount(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'total_santri_pondok' => ['required', 'integer', 'min:0', 'max:1000000'],
        ], [
            'total_santri_pondok.required' => 'Jumlah santri pondok wajib diisi.',
            'total_santri_pondok.integer' => 'Jumlah santri pondok harus berupa angka bulat.',
            'total_santri_pondok.min' => 'Jumlah santri pondok minimal 0.',
        ]);

        $setting = PsbSetting::forUpdate();
        $setting->update([
            'total_santri_pondok' => (int) $validated['total_santri_pondok'],
        ]);

        return back()->with('success', 'Total santri pondok berhasil diperbarui.');
    }

    public function updateInfo(UpdatePsbSettingRequest $request): RedirectResponse
    {
        $requirements = $request->parsedRequirements();

        if ($requirements === []) {
            return back()
                ->withInput()
                ->withErrors(['requirements_text' => 'Minimal harus ada satu dokumen persyaratan.']);
        }

        $validated = $request->validated();
        unset($validated['requirements_text']);
        $validated['requirements'] = $requirements;

        $setting = PsbSetting::forUpdate();
        $setting->update($validated);

        return back()->with('success', 'Informasi Pendaftaran Santri Baru berhasil diperbarui.');
    }
}
