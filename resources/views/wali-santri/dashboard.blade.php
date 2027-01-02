<x-layouts.dashboard title="Informasi" :hide-header="true">
    @if ($servicesLocked)
        <section class="mb-6 rounded-2xl border border-amber-200 bg-amber-50 p-5 text-amber-900">
            <p class="text-xs font-bold uppercase tracking-wider text-amber-700">Status Verifikasi Pendaftaran</p>
            <p class="mt-1 text-sm font-semibold">
                Ada {{ $pendingSantris }} pendaftaran santri yang masih menunggu verifikasi admin.
            </p>
            <p class="mt-0.5 text-xs text-amber-800/80">
                Beberapa layanan transaksi akan otomatis terbuka setelah pendaftaran diverifikasi.
            </p>
        </section>
    @endif

    @include('partials.wali.informasi')
</x-layouts.dashboard>
