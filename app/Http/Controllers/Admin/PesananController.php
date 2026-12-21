<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusPesanan;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateStatusPesananRequest;
use App\Models\Order;
use App\Services\KoperasiService;
use Illuminate\Http\RedirectResponse;

class PesananController extends Controller
{
    public function updateStatus(UpdateStatusPesananRequest $request, Order $order, KoperasiService $koperasi): RedirectResponse
    {
        $koperasi->updateStatus(
            $order,
            StatusPesanan::from($request->validated('status')),
            $request->validated('status_pengiriman'),
            $request->validated('catatan_admin'),
        );

        return back()->with('success', "Status pesanan {$order->kodePesanan()} berhasil diperbarui.");
    }
}
