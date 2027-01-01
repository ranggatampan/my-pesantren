<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\CampaignReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CampaignReportController extends Controller
{
    public function store(Request $request, Campaign $campaign): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:120'],
            'deskripsi' => ['required', 'string', 'max:2000'],
            'nominal_tersalurkan' => ['required', 'integer', 'min:1'],
            'tanggal_penyaluran' => ['required', 'date'],
            'penerima' => ['nullable', 'string', 'max:120'],
            'bukti_foto' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:4096'],
        ], [
            'judul.required' => 'Judul laporan wajib diisi.',
            'deskripsi.required' => 'Rincian penyaluran wajib diisi.',
            'nominal_tersalurkan.required' => 'Nominal yang disalurkan wajib diisi.',
            'nominal_tersalurkan.min' => 'Nominal minimal Rp 1.',
            'tanggal_penyaluran.required' => 'Tanggal penyaluran wajib diisi.',
            'bukti_foto.mimes' => 'Bukti harus berupa gambar (JPG/PNG/WEBP) atau PDF.',
            'bukti_foto.max' => 'Ukuran file bukti maksimal 4 MB.',
        ]);

        $buktiPath = null;
        if ($request->hasFile('bukti_foto')) {
            $buktiPath = $request->file('bukti_foto')->store('laporan-donasi', 'public');
        }

        $campaign->reports()->create([
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
            'nominal_tersalurkan' => $validated['nominal_tersalurkan'],
            'tanggal_penyaluran' => $validated['tanggal_penyaluran'],
            'penerima' => $validated['penerima'] ?? null,
            'bukti_foto' => $buktiPath,
            'created_by' => $request->user()?->id,
        ]);

        return back()->with('success', 'Laporan penyaluran dana berhasil ditambahkan.');
    }

    public function destroy(CampaignReport $report): RedirectResponse
    {
        if ($report->bukti_foto && Storage::disk('public')->exists($report->bukti_foto)) {
            Storage::disk('public')->delete($report->bukti_foto);
        }

        $report->delete();

        return back()->with('success', 'Laporan penyaluran berhasil dihapus.');
    }
}
