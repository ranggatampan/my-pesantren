<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CampaignRequest;
use App\Models\Campaign;
use Illuminate\Http\RedirectResponse;

class CampaignController extends Controller
{
    public function store(CampaignRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);
        $data['kategori'] = $data['kategori'] ?? 'Donasi';
        $data['ikon'] = $data['ikon'] ?? 'heart';

        $campaign = Campaign::query()->create($data);

        return back()->with('success', "Campaign \"{$campaign->judul}\" berhasil ditambahkan.");
    }

    public function update(CampaignRequest $request, Campaign $campaign): RedirectResponse
    {
        $data = $request->validated();

        if ($request->has('is_active')) {
            $data['is_active'] = $request->boolean('is_active');
        }

        $data['kategori'] = $data['kategori'] ?? $campaign->kategori;
        $data['ikon'] = $data['ikon'] ?? $campaign->ikon;

        $campaign->update($data);

        $message = "Campaign \"{$campaign->judul}\" berhasil diperbarui.";

        if ($campaign->is_active && $campaign->isExpired()) {
            $message .= ' Status masih Kedaluwarsa karena batas waktu belum dimajukan minimal hari ini.';
        }

        return back()->with('success', $message);
    }

    public function close(Campaign $campaign): RedirectResponse
    {
        $campaign->update(['is_active' => false]);

        return back()->with('success', "Campaign \"{$campaign->judul}\" ditutup dan tidak lagi menerima donasi.");
    }

    public function activate(Campaign $campaign): RedirectResponse
    {
        if ($campaign->isExpired()) {
            return back()->with('error', "Campaign \"{$campaign->judul}\" sudah kedaluwarsa. Perbarui batas waktu melalui tombol Edit untuk mengaktifkannya kembali.");
        }

        $campaign->update(['is_active' => true]);

        return back()->with('success', "Campaign \"{$campaign->judul}\" berhasil diaktifkan kembali.");
    }

    public function destroy(Campaign $campaign): RedirectResponse
    {
        if ($campaign->donations()->exists()) {
            $wasActive = $campaign->is_active;

            if ($wasActive) {
                $campaign->update(['is_active' => false]);
            }

            return back()->with(
                'success',
                $wasActive
                    ? "Campaign \"{$campaign->judul}\" memiliki riwayat donasi sehingga tidak dihapus, melainkan dinonaktifkan."
                    : "Campaign \"{$campaign->judul}\" tidak dapat dihapus karena sudah memiliki riwayat donasi."
            );
        }

        $judul = $campaign->judul;
        $campaign->delete();

        return back()->with('success', "Campaign \"{$judul}\" berhasil dihapus permanen.");
    }
}
