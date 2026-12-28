<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CampaignRequest;
use App\Models\Campaign;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Throwable;

class CampaignController extends Controller
{
    public function store(CampaignRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['gambar', 'hapus_gambar']);
        $data['is_active'] = $request->boolean('is_active', true);
        $data['kategori'] = $data['kategori'] ?? 'Donasi';
        $data['ikon'] = $data['ikon'] ?? 'heart';

        $newImagePath = null;

        if ($request->hasFile('gambar')) {
            $newImagePath = $request->file('gambar')->store('campaigns', 'public');
            $data['gambar'] = $newImagePath;
        }

        try {
            $campaign = Campaign::query()->create($data);
        } catch (Throwable $e) {
            if ($newImagePath !== null) {
                Storage::disk('public')->delete($newImagePath);
            }

            throw $e;
        }

        return back()->with('success', "Campaign \"{$campaign->judul}\" berhasil ditambahkan.");
    }

    public function update(CampaignRequest $request, Campaign $campaign): RedirectResponse
    {
        $data = $request->safe()->except(['gambar', 'hapus_gambar']);

        if ($request->has('is_active')) {
            $data['is_active'] = $request->boolean('is_active');
        }

        $data['kategori'] = $data['kategori'] ?? $campaign->kategori;
        $data['ikon'] = $data['ikon'] ?? $campaign->ikon;

        $oldImagePath = $campaign->gambar;
        $newImagePath = null;
        $shouldDeleteOldImage = false;

        if ($request->hasFile('gambar')) {
            $newImagePath = $request->file('gambar')->store('campaigns', 'public');
            $data['gambar'] = $newImagePath;
            $shouldDeleteOldImage = $oldImagePath !== null && $oldImagePath !== $newImagePath;
        } elseif ($request->boolean('hapus_gambar')) {
            $data['gambar'] = null;
            $shouldDeleteOldImage = $oldImagePath !== null;
        }

        try {
            $campaign->update($data);
        } catch (Throwable $e) {
            if ($newImagePath !== null) {
                Storage::disk('public')->delete($newImagePath);
            }

            throw $e;
        }

        if ($shouldDeleteOldImage && $oldImagePath !== null) {
            Storage::disk('public')->delete($oldImagePath);
        }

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
        $imagePath = $campaign->gambar;
        $campaign->delete();

        if ($imagePath !== null) {
            Storage::disk('public')->delete($imagePath);
        }

        return back()->with('success', "Campaign \"{$judul}\" berhasil dihapus permanen.");
    }
}
