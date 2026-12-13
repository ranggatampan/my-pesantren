<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateKoperasiSettingRequest;
use App\Models\KoperasiSetting;
use Illuminate\Http\RedirectResponse;

class KoperasiSettingController extends Controller
{
    public function update(UpdateKoperasiSettingRequest $request): RedirectResponse
    {
        $setting = KoperasiSetting::current();
        $setting->update($request->validated());

        return back()->with('success', 'Pengaturan promo ongkir dan koordinat kopontren berhasil disimpan.');
    }
}
