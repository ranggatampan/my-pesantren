<?php

namespace Tests\Feature\Admin;

use App\Enums\JenisKelamin;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SantriDetailModalTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_exposes_complete_detail_modal_data(): void
    {
        $wali = User::factory()->waliSantri()->create([
            'name' => 'Ibu Siti',
            'email' => 'siti@example.com',
        ]);

        Santri::factory()->create([
            'user_id' => $wali->id,
            'nama_lengkap' => 'Ahmad Fauzan',
            'nisn' => '1234567890',
            'jenis_kelamin' => JenisKelamin::LakiLaki,
            'tempat_lahir' => 'Semarang',
            'tanggal_lahir' => '2013-05-14',
            'asal_sekolah' => 'SD Negeri 1 Sukabumi',
            'jenjang_tujuan' => 'MTs / SMP Islam',
            'no_hp' => '081298765432',
            'alamat' => 'Jl. Melati No. 5, Sukabumi',
            'pas_foto' => 'psb/foto/foto.jpg',
            'kartu_keluarga' => 'psb/dokumen/kk.pdf',
            'akta_kelahiran' => 'psb/dokumen/akta.pdf',
        ]);

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('data-detail-open', false)
            ->assertSee('santri-detail-modal', false)
            ->assertSee('Data Lengkap Calon Santri')
            ->assertSee('Ahmad Fauzan')
            ->assertSee('1234567890')
            ->assertSee('Semarang')
            ->assertSee('Laki-laki')
            ->assertSee('SD Negeri 1 Sukabumi')
            ->assertSee('MTs / SMP Islam')
            ->assertSee('Ibu Siti')
            ->assertSee('siti@example.com')
            ->assertSee('081298765432')
            ->assertSee('Jl. Melati No. 5, Sukabumi')
            ->assertSee('Lihat Kartu Keluarga')
            ->assertSee('Lihat Akta Kelahiran')
            ->assertSee('https://wa.me/', false);
    }
}
