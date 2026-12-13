<?php

namespace App\Http\Requests\Landing;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreLandingCheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'distinct', Rule::exists('products', 'id')],
            'items.*.jumlah' => ['required', 'integer', 'min:1', 'max:99'],
            'tipe_pembeli' => ['required', 'string', Rule::in(['umum', 'wali_santri', 'titip_santri'])],
            'nama_pemesan' => [
                'nullable',
                'string',
                'max:120',
                Rule::requiredIf(fn (): bool => $this->input('tipe_pembeli') !== 'wali_santri'),
            ],
            'no_hp_pemesan' => [
                'nullable',
                'string',
                'max:25',
                'regex:/^(\+62|62|0)8[0-9]{7,12}$/',
                Rule::requiredIf(fn (): bool => $this->input('tipe_pembeli') !== 'wali_santri'),
            ],
            'santri_id' => [
                'nullable',
                'integer',
                Rule::exists('santris', 'id')->where(fn ($query) => $query->where('user_id', $this->user()?->id ?? 0)),
            ],
            'nama_santri_tujuan' => [
                'nullable',
                'string',
                'max:150',
                Rule::requiredIf(fn (): bool => $this->input('tipe_pembeli') === 'titip_santri'),
            ],
            'metode_pengambilan' => ['required', 'string', Rule::in(['ambil_pondok', 'delivery', 'asrama'])],
            'alamat_pengiriman' => [
                'nullable',
                'string',
                'max:500',
                Rule::requiredIf(fn (): bool => $this->input('metode_pengambilan') === 'delivery'),
            ],
            'latitude' => [
                'nullable',
                'numeric',
                'between:-90,90',
                Rule::requiredIf(fn (): bool => $this->input('metode_pengambilan') === 'delivery'),
            ],
            'longitude' => [
                'nullable',
                'numeric',
                'between:-180,180',
                Rule::requiredIf(fn (): bool => $this->input('metode_pengambilan') === 'delivery'),
            ],
            'metode_pembayaran' => [
                'required',
                'string',
                Rule::in(array_merge(config('pesantren.payment.public_methods', ['Transfer Bank', 'QRIS']), ['E-Wallet'])),
            ],
            'bukti_pembayaran' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:2048',
                Rule::requiredIf(fn (): bool => $this->input('metode_pembayaran') !== 'E-Wallet'),
            ],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $tipe = $this->input('tipe_pembeli');
                $pengambilan = $this->input('metode_pengambilan');
                $pembayaran = $this->input('metode_pembayaran');
                $user = $this->user();

                if ($tipe === 'wali_santri' && (! $user || ! $user->isWaliSantri())) {
                    $validator->errors()->add('tipe_pembeli', 'Silakan masuk sebagai Wali Santri untuk menggunakan mode akun wali.');
                }

                if ($tipe === 'umum' && $pengambilan === 'asrama') {
                    $validator->errors()->add('metode_pengambilan', 'Pembeli umum hanya dapat memilih Ambil di Pondok atau Delivery.');
                }

                if ($tipe === 'titip_santri' && $pengambilan !== 'asrama') {
                    $validator->errors()->add('metode_pengambilan', 'Pesanan titipan santri diantar langsung ke asrama pondok.');
                }

                if ($pembayaran === 'E-Wallet' && ($tipe !== 'wali_santri' || ! $user || ! $user->isWaliSantri())) {
                    $validator->errors()->add('metode_pembayaran', 'Pembayaran E-Wallet hanya tersedia bagi Wali Santri yang sudah masuk.');
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'items.required' => 'Keranjang belanja masih kosong.',
            'items.min' => 'Pilih minimal satu produk sebelum checkout.',
            'items.*.product_id.exists' => 'Produk yang dipilih tidak ditemukan.',
            'items.*.jumlah.min' => 'Jumlah produk minimal 1.',
            'tipe_pembeli.required' => 'Tipe pembeli wajib dipilih.',
            'nama_pemesan.required' => 'Nama pembeli wajib diisi.',
            'no_hp_pemesan.required' => 'Nomor WhatsApp wajib diisi.',
            'no_hp_pemesan.regex' => 'Format nomor WhatsApp tidak valid. Contoh: 081234567890.',
            'nama_santri_tujuan.required' => 'Nama santri / kelas tujuan wajib diisi.',
            'metode_pengambilan.required' => 'Metode pengambilan wajib dipilih.',
            'alamat_pengiriman.required' => 'Alamat lengkap dan patokan wajib diisi untuk Delivery.',
            'latitude.required' => 'Titik koordinat lokasi pengantaran pada peta wajib dipilih.',
            'longitude.required' => 'Titik koordinat lokasi pengantaran pada peta wajib dipilih.',
            'metode_pembayaran.required' => 'Metode pembayaran wajib dipilih.',
            'bukti_pembayaran.required' => 'Bukti pembayaran wajib diunggah untuk Transfer Bank / QRIS.',
            'bukti_pembayaran.mimes' => 'Bukti pembayaran harus berformat JPG, PNG, atau PDF.',
            'bukti_pembayaran.max' => 'Ukuran bukti pembayaran maksimal 2 MB.',
        ];
    }
}
