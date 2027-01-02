<?php

use App\Http\Controllers\WaliSantri\TransactionHistoryController as WaliSantriTransactionHistoryController;
use App\Http\Controllers\Admin\CampaignReportController as AdminCampaignReportController;
use App\Http\Controllers\DonationReportController;
use App\Http\Controllers\AcademicCalendarController;
use App\Http\Controllers\Admin\InformasiController as AdminInformasiController;
use App\Http\Controllers\Admin\AcademicCalendarController as AdminAcademicCalendarController;
use App\Http\Controllers\Admin\CampaignController as AdminCampaignController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DonationController as AdminDonationController;
use App\Http\Controllers\Admin\DonationVerificationController as AdminDonationVerificationController;
use App\Http\Controllers\Admin\KeuanganController as AdminKeuanganController;
use App\Http\Controllers\Admin\KoperasiController as AdminKoperasiController;
use App\Http\Controllers\Admin\KoperasiSettingController as AdminKoperasiSettingController;
use App\Http\Controllers\Admin\PesananController as AdminPesananController;
use App\Http\Controllers\Admin\ProdukController as AdminProdukController;
use App\Http\Controllers\Admin\PsbSettingController as AdminPsbSettingController;
use App\Http\Controllers\Admin\SantriController as AdminSantriController;
use App\Http\Controllers\Admin\TagihanController as AdminTagihanController;
use App\Http\Controllers\Admin\TopUpController as AdminTopUpController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DonationPortalController;
use App\Http\Controllers\LandingCheckoutController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LandingDonationController;
use App\Http\Controllers\LandingOrderTrackingController;
use App\Http\Controllers\Psb\PortalController as PsbPortalController;
use App\Http\Controllers\WaliSantri\DashboardController as WaliSantriDashboardController;
use App\Http\Controllers\WaliSantri\DonationController as WaliSantriDonationController;
use App\Http\Controllers\WaliSantri\KoperasiController as WaliSantriKoperasiController;
use App\Http\Controllers\WaliSantri\SantriController as WaliSantriSantriController;
use App\Http\Controllers\WaliSantri\TagihanController as WaliSantriTagihanController;
use App\Http\Controllers\WaliSantri\WalletController as WaliSantriWalletController;
use App\Http\Controllers\WaliSantri\AcademicCalendarController as WaliSantriAcademicCalendarController;
use App\Http\Middleware\EnsurePsbIsOpen;
use App\Http\Middleware\EnsureWaliServicesUnlocked;
use Illuminate\Support\Facades\Route;
use App\Models\Transaction;
use Illuminate\Support\Facades\Storage;

Route::get('/', LandingController::class)->name('landing');

Route::get('/psb', [PsbPortalController::class, 'create'])->name('psb.index');
Route::get('/kalender', AcademicCalendarController::class)->name('kalender.index');
Route::get('/donasi', DonationPortalController::class)->name('donasi.index');
Route::get('/donasi/{campaign}/laporan', DonationReportController::class)->name('donasi.laporan');
Route::post('/psb', [PsbPortalController::class, 'store'])->middleware(['throttle:5,1', EnsurePsbIsOpen::class])->name('psb.store');

Route::post('/donasi', [LandingDonationController::class, 'store'])->middleware('throttle:6,1')->name('donasi.publik.store');
Route::post('/kopontren/checkout', [LandingCheckoutController::class, 'store'])->middleware('throttle:10,1')->name('kopontren.checkout');
Route::get('/kopontren/lacak', [LandingOrderTrackingController::class, 'show'])->middleware('throttle:20,1')->name('kopontren.lacak');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:10,1')->name('login.store');
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:5,1')->name('register.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/kalender', [AdminAcademicCalendarController::class, 'index'])->name('kalender.index');
    Route::post('/kalender', [AdminAcademicCalendarController::class, 'store'])->name('kalender.store');
    Route::patch('/kalender-pengaturan', [AdminAcademicCalendarController::class, 'updateSettings'])->name('kalender.settings.update');
    Route::patch('/kalender/{event}', [AdminAcademicCalendarController::class, 'update'])->name('kalender.update');
    Route::delete('/kalender/{event}', [AdminAcademicCalendarController::class, 'destroy'])->name('kalender.destroy');
    Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');
    Route::get('/informasi', [AdminInformasiController::class, 'index'])->name('informasi.index');
    Route::post('/informasi', [AdminInformasiController::class, 'store'])->name('informasi.store');
    Route::patch('/informasi/{informasi}', [AdminInformasiController::class, 'update'])->name('informasi.update');
    Route::delete('/informasi/{informasi}', [AdminInformasiController::class, 'destroy'])->name('informasi.destroy');

    Route::patch('/psb/toggle', [AdminPsbSettingController::class, 'toggle'])->name('psb.toggle');
    Route::patch('/psb/santri-count', [AdminPsbSettingController::class, 'updateSantriCount'])->name('psb.santri-count');
    Route::patch('/psb', [AdminPsbSettingController::class, 'updateInfo'])->name('psb.update');
    Route::patch('/santri/{santri}/status', [AdminSantriController::class, 'updateStatus'])->name('santri.status');
    Route::patch('/santri/{santri}/keaktifan', [AdminSantriController::class, 'updateKeaktifan'])->name('santri.keaktifan');


    Route::get('/keuangan', AdminKeuanganController::class)->name('keuangan.index');
    Route::patch('/topup/{transaction}/approve', [AdminTopUpController::class, 'approve'])->name('topup.approve');
    Route::patch('/topup/{transaction}/reject', [AdminTopUpController::class, 'reject'])->name('topup.reject');
    Route::post('/tagihan', [AdminTagihanController::class, 'store'])->name('tagihan.store');

    Route::get('/koperasi', AdminKoperasiController::class)->name('koperasi.index');
    Route::patch('/koperasi/pengaturan', [AdminKoperasiSettingController::class, 'update'])->name('koperasi.pengaturan.update');
    Route::post('/koperasi', [AdminProdukController::class, 'store'])->name('koperasi.store');
    Route::patch('/koperasi/pesanan/{order}/status', [AdminPesananController::class, 'updateStatus'])->name('koperasi.pesanan.status');
    Route::patch('/koperasi/{product}/toggle', [AdminProdukController::class, 'toggleStatus'])->name('koperasi.toggle');
    Route::patch('/koperasi/{product}', [AdminProdukController::class, 'update'])->name('koperasi.update');
    Route::delete('/koperasi/{product}', [AdminProdukController::class, 'destroy'])->name('koperasi.destroy');

    Route::get('/donasi', AdminDonationController::class)->name('donasi.index');
    Route::post('/donasi/{campaign}/laporan', [AdminCampaignReportController::class, 'store'])->name('donasi.laporan.store');
    Route::delete('/donasi/laporan/{report}', [AdminCampaignReportController::class, 'destroy'])->name('donasi.laporan.destroy');
    Route::post('/donasi', [AdminCampaignController::class, 'store'])->name('donasi.store');
    Route::patch('/donasi/{campaign}', [AdminCampaignController::class, 'update'])->name('donasi.update');
    Route::patch('/donasi/{campaign}/tutup', [AdminCampaignController::class, 'close'])->name('donasi.close');
    Route::patch('/donasi/{campaign}/aktifkan', [AdminCampaignController::class, 'activate'])->name('donasi.activate');
    Route::delete('/donasi/{campaign}', [AdminCampaignController::class, 'destroy'])->name('donasi.destroy');
    Route::patch('/donasi/{donation}/verifikasi', [AdminDonationVerificationController::class, 'verify'])->name('donasi.verifikasi');
    Route::patch('/donasi/{donation}/tolak', [AdminDonationVerificationController::class, 'reject'])->name('donasi.tolak');
});

Route::middleware(['auth', 'role:wali_santri'])->prefix('parent')->name('parent.')->group(function () {
    Route::get('/dashboard', WaliSantriDashboardController::class)->name('dashboard');
    Route::get('/e-wallet', [WaliSantriWalletController::class, 'index'])->name('ewallet');
    Route::get('/traktir-santri', [WaliSantriKoperasiController::class, 'index'])->name('traktir');
    Route::get('/donasi', [WaliSantriDonationController::class, 'index'])->name('donasi');
    Route::get('/donasi/{campaign}', [WaliSantriDonationController::class, 'show'])->name('donasi.show');
    Route::get('/kalender', WaliSantriAcademicCalendarController::class)->name('kalender');
    Route::get('/riwayat-pengeluaran', WaliSantriTransactionHistoryController::class)->name('riwayat');
    Route::post('/santri', [WaliSantriSantriController::class, 'store'])->middleware(EnsurePsbIsOpen::class)->name('santri.store');
    Route::post('/koperasi/checkout-keranjang', [WaliSantriKoperasiController::class, 'checkoutCart'])
        ->middleware(EnsureWaliServicesUnlocked::class)
        ->name('koperasi.checkout-cart');
    Route::post('/wallet/topup', [WaliSantriWalletController::class, 'store'])->middleware(EnsureWaliServicesUnlocked::class)->name('wallet.topup');
    Route::patch('/tagihan/{tagihan}/bayar', [WaliSantriTagihanController::class, 'pay'])->middleware(EnsureWaliServicesUnlocked::class)->name('tagihan.bayar');

    Route::post('/koperasi/{product}/beli', [WaliSantriKoperasiController::class, 'store'])->middleware(EnsureWaliServicesUnlocked::class)->name('koperasi.beli');

    Route::post('/donasi/{campaign}/donasi', [WaliSantriDonationController::class, 'store'])->middleware(EnsureWaliServicesUnlocked::class)->name('donasi.store');
});

Route::middleware('auth')->get('/bukti-topup/{transaction}', function (Transaction $transaction) {
    $user = request()->user();
    $isOwner = $transaction->wallet && $transaction->wallet->user_id === $user->id;

    abort_unless($user->isAdmin() || $isOwner, 403);

    $path = $transaction->bukti_transfer;
    abort_unless($path, 404);

    if (Storage::disk('public')->exists($path)) {
        return Storage::disk('public')->response($path);
    }

    if (Storage::disk('local')->exists($path)) {
        return Storage::disk('local')->response($path);
    }

    abort(404);
})->name('bukti-topup.show');
