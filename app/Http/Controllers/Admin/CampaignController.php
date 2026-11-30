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

        return back()->with('success', "Campaign \"{$campaign->judul}\" berhasil diperbarui.");
    }

    public function close(Campaign $campaign): RedirectResponse
    {
        $campaign->update(['is_active' => false]);

        return back()->with('success', "Campaign \"{$campaign->judul}\" ditutup dan tidak lagi menerima donasi.");
    }
}
