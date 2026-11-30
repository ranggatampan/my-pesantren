<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GenerateTagihanRequest;
use App\Models\Santri;
use App\Services\SppPaymentService;
use Illuminate\Http\RedirectResponse;

class TagihanController extends Controller
{
    public function __construct(private readonly SppPaymentService $sppPaymentService) {}

    public function store(GenerateTagihanRequest $request): RedirectResponse
    {
        $santri = Santri::findOrFail($request->validated('santri_id'));

        $tagihan = $this->sppPaymentService->generateBill(
            $santri,
            $request->validated('bulan_tahun'),
            (int) $request->validated('nominal'),
        );

        return redirect()
            ->route('admin.keuangan.index')
            ->with('success', "Tagihan SPP {$tagihan->periodeLabel()} untuk {$santri->nama_lengkap} berhasil diterbitkan.");
    }
}
