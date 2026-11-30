<?php

namespace App\Http\Requests\Psb;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StorePortalRegistrationRequest extends FormRequest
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
        if ($this->user()?->isAdmin()) {
            return [];
        }

        $rules = [
            'no_hp' => ['required', 'string', 'max:20', 'regex:/^(\+62|62|0)[0-9\s-]{7,16}$/'],
            'alamat' => ['required', 'string', 'min:5', 'max:300'],
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'nisn' => ['required', 'string', 'digits:10', 'unique:santris,nisn'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date', 'before_or_equal:today'],
            'asal_sekolah' => ['required', 'string', 'max:150'],
            'jenjang_tujuan' => ['required', Rule::in(config('pesantren.jenjang'))],
            'pas_foto' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048', 'dimensions:max_width=4096,max_height=4096'],
            'kartu_keluarga' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'akta_kelahiran' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ];

        if ($this->user() === null) {
            $rules = [
                'name' => ['required', 'string', 'max:100'],
                'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
                'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
                ...$rules,
            ];
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wali wajib diisi.',
            'name.max' => 'Nama lengkap wali maksimal 100 karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.max' => 'Alamat email maksimal 255 karakter.',
            'email.unique' => 'Alamat email sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.letters' => 'Kata sandi harus mengandung setidaknya satu huruf.',
            'password.numbers' => 'Kata sandi harus mengandung setidaknya satu angka.',
            'no_hp.required' => 'Nomor WhatsApp wali wajib diisi.',
            'no_hp.max' => 'Nomor WhatsApp maksimal 20 karakter.',
            'no_hp.regex' => 'Format nomor WhatsApp tidak valid. Gunakan awalan 08, 62, atau +62.',
            'alamat.required' => 'Alamat domisili wajib diisi.',
            'alamat.min' => 'Alamat domisili minimal 5 karakter.',
            'alamat.max' => 'Alamat domisili maksimal 300 karakter.',
            'nama_lengkap.required' => 'Nama lengkap santri wajib diisi.',
            'nama_lengkap.max' => 'Nama lengkap santri maksimal 100 karakter.',
            'nisn.required' => 'NISN wajib diisi.',
            'nisn.digits' => 'NISN harus terdiri dari 10 digit angka.',
            'nisn.unique' => 'NISN sudah terdaftar.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin tidak valid.',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
            'tempat_lahir.max' => 'Tempat lahir maksimal 100 karakter.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.date' => 'Format tanggal lahir tidak valid.',
            'tanggal_lahir.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
            'asal_sekolah.required' => 'Asal sekolah wajib diisi.',
            'asal_sekolah.max' => 'Asal sekolah maksimal 150 karakter.',
            'jenjang_tujuan.required' => 'Jenjang / program tujuan wajib dipilih.',
            'jenjang_tujuan.in' => 'Jenjang / program tujuan tidak valid.',
            'pas_foto.required' => 'Pas foto calon santri wajib diunggah.',
            'pas_foto.image' => 'Pas foto harus berupa gambar.',
            'pas_foto.mimes' => 'Pas foto harus berformat JPG atau PNG.',
            'pas_foto.max' => 'Ukuran pas foto maksimal 2 MB.',
            'pas_foto.dimensions' => 'Dimensi pas foto terlalu besar (maksimal 4096 piksel).',
            'kartu_keluarga.required' => 'Kartu Keluarga wajib diunggah.',
            'kartu_keluarga.mimes' => 'Kartu Keluarga harus berformat JPG, PNG, atau PDF.',
            'kartu_keluarga.max' => 'Ukuran Kartu Keluarga maksimal 2 MB.',
            'akta_kelahiran.required' => 'Akta Kelahiran / SKL wajib diunggah.',
            'akta_kelahiran.mimes' => 'Akta Kelahiran / SKL harus berformat JPG, PNG, atau PDF.',
            'akta_kelahiran.max' => 'Ukuran Akta Kelahiran / SKL maksimal 2 MB.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nama lengkap wali',
            'email' => 'alamat email',
            'password' => 'kata sandi',
            'no_hp' => 'nomor WhatsApp wali',
            'alamat' => 'alamat domisili',
            'nama_lengkap' => 'nama lengkap santri',
            'nisn' => 'NISN',
            'jenis_kelamin' => 'jenis kelamin',
            'tempat_lahir' => 'tempat lahir',
            'tanggal_lahir' => 'tanggal lahir',
            'asal_sekolah' => 'asal sekolah',
            'jenjang_tujuan' => 'jenjang / program tujuan',
            'pas_foto' => 'pas foto',
            'kartu_keluarga' => 'Kartu Keluarga',
            'akta_kelahiran' => 'Akta Kelahiran / SKL',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'nama_lengkap' => trim((string) $this->input('nama_lengkap')),
            'nisn' => trim((string) $this->input('nisn')),
            'no_hp' => trim((string) $this->input('no_hp')),
            'alamat' => trim((string) $this->input('alamat')),
            'tempat_lahir' => trim((string) $this->input('tempat_lahir')),
            'asal_sekolah' => trim((string) $this->input('asal_sekolah')),
        ]);

        if ($this->has('name')) {
            $this->merge(['name' => trim((string) $this->input('name'))]);
        }

        if ($this->has('email')) {
            $this->merge(['email' => Str::lower(trim((string) $this->input('email')))]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function santriData(): array
    {
        return $this->safe()->only([
            'nama_lengkap',
            'nisn',
            'jenis_kelamin',
            'tanggal_lahir',
            'no_hp',
            'alamat',
            'tempat_lahir',
            'asal_sekolah',
            'jenjang_tujuan',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function accountData(): array
    {
        return $this->safe()->only(['name', 'email', 'password']);
    }
}
