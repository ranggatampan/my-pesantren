<?php

namespace Tests\Feature\Psb;

use App\Enums\PendaftaranStatus;
use App\Models\PsbSetting;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PsbManagementAndLockTest extends TestCase
{
    use RefreshDatabase;

    public function test_psb_setting_current_falls_back_to_open_without_inserting_on_public_get(): void
    {
        $this->assertDatabaseCount('psb_settings', 0);

        $setting = PsbSetting::current();
        $this->assertTrue($setting->is_open);
        $this->assertSame(1250, $setting->total_santri_pondok);

        $this->get(route('landing'))->assertOk()->assertSee('Pendaftaran sedang dibuka');
        $this->assertDatabaseCount('psb_settings', 0);
    }

    public function test_admin_can_update_total_santri_pondok_and_it_syncs_to_landing(): void
    {
        $admin = User::factory()->admin()->create();
        $wali = User::factory()->waliSantri()->create();

        $this->actingAs($wali)
            ->patch(route('admin.psb.santri-count'), [
                '_form' => 'update_santri_count',
                'total_santri_pondok' => 1450,
            ])
            ->assertForbidden();

        $this->actingAs($admin)
            ->from(route('admin.dashboard'))
            ->patch(route('admin.psb.santri-count'), [
                '_form' => 'update_santri_count',
                'total_santri_pondok' => -5,
            ])
            ->assertSessionHasErrors('total_santri_pondok');

        $this->actingAs($admin)
            ->from(route('admin.dashboard'))
            ->patch(route('admin.psb.santri-count'), [
                '_form' => 'update_santri_count',
                'total_santri_pondok' => 1450,
            ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('success');

        $this->assertSame(1450, PsbSetting::current()->total_santri_pondok);

        $this->get(route('landing'))
            ->assertOk()
            ->assertSee('1.450');
    }

    public function test_admin_can_update_psb_info_and_changes_render_dynamically_on_landing(): void
    {
        $admin = User::factory()->admin()->create();

        $payload = [
            '_form' => 'update_psb_info',
            'judul_utama' => 'Mari bergabung bersama Pondok Al-Hikmah.',
            'subjudul' => 'Gelombang 2 kini dibuka untuk seluruh calon santri baru.',
            'steps' => [
                ['title' => 'Isi Formulir', 'meta' => '15 menit', 'description' => 'Isi biodata santri.', 'icon' => 'book-open'],
                ['title' => 'Cek Berkas', 'meta' => '1 hari', 'description' => 'Panitia memeriksa dokumen.', 'icon' => 'shield-check'],
                ['title' => 'Wawancara', 'meta' => '60 menit', 'description' => 'Tes baca Al-Quran.', 'icon' => 'users'],
                ['title' => 'Masuk Asrama', 'meta' => '1 hari', 'description' => 'Registrasi ulang santri.', 'icon' => 'check'],
            ],
            'requirements_text' => "Kartu Keluarga\n\nAkta Kelahiran\nSurat Keterangan Sehat\n",
            'jadwal_judul' => 'Jadwal gelombang 2',
            'gelombang' => '2 (dua)',
            'periode' => '1 Februari – 31 Maret 2027',
            'kuota' => '80 santri',
            'tanggal_tes' => '10 April 2027',
            'catatan_kaki' => 'Pendaftaran ditutup sewaktu-waktu bila kuota terpenuhi.',
        ];

        $this->actingAs($admin)
            ->from(route('admin.dashboard'))
            ->patch(route('admin.psb.update'), $payload)
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('success');

        $setting = PsbSetting::current();
        $this->assertSame(['Kartu Keluarga', 'Akta Kelahiran', 'Surat Keterangan Sehat'], $setting->requirements);

        $this->get(route('landing'))
            ->assertOk()
            ->assertSee('Mari bergabung bersama Pondok Al-Hikmah.')
            ->assertSee('Gelombang 2 kini dibuka untuk seluruh calon santri baru.')
            ->assertSee('Jadwal gelombang 2')
            ->assertSee('1 Februari – 31 Maret 2027')
            ->assertSee('80 santri')
            ->assertSee('10 April 2027')
            ->assertSee('Pendaftaran ditutup sewaktu-waktu bila kuota terpenuhi.')
            ->assertSee('Surat Keterangan Sehat');
    }

    public function test_santri_status_is_locked_after_decision_in_both_backend_and_ui(): void
    {
        $admin = User::factory()->admin()->create();
        $accepted = Santri::factory()->diterima()->create(['nama_lengkap' => 'Santri Sudah Diterima']);
        $rejected = Santri::factory()->ditolak()->create(['nama_lengkap' => 'Santri Sudah Ditolak']);

        // Backend rejects Diterima -> Ditolak
        $this->actingAs($admin)
            ->from(route('admin.dashboard'))
            ->patch(route('admin.santri.status', $accepted), ['status' => 'ditolak'])
            ->assertSessionHasErrors('status');
        $this->assertSame(PendaftaranStatus::Diterima, $accepted->fresh()->status_pendaftaran);

        // Backend rejects Ditolak -> Diterima
        $this->actingAs($admin)
            ->from(route('admin.dashboard'))
            ->patch(route('admin.santri.status', $rejected), ['status' => 'diterima'])
            ->assertSessionHasErrors('status');
        $this->assertSame(PendaftaranStatus::Ditolak, $rejected->fresh()->status_pendaftaran);

        // UI disables BOTH Terima & Tolak buttons once decided while keeping Detail active
        $html = $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->getContent();

        $this->assertMatchesRegularExpression('/<button\b(?=[^>]*\sdisabled(?=[\s>]))(?=[^>]*aria-label="Terima pendaftaran Santri Sudah Diterima")[^>]*>/s', $html);
        $this->assertMatchesRegularExpression('/<button\b(?=[^>]*\sdisabled(?=[\s>]))(?=[^>]*aria-label="Tolak pendaftaran Santri Sudah Diterima")[^>]*>/s', $html);
        $this->assertMatchesRegularExpression('/<button\b(?=[^>]*\sdisabled(?=[\s>]))(?=[^>]*aria-label="Terima pendaftaran Santri Sudah Ditolak")[^>]*>/s', $html);
        $this->assertMatchesRegularExpression('/<button\b(?=[^>]*\sdisabled(?=[\s>]))(?=[^>]*aria-label="Tolak pendaftaran Santri Sudah Ditolak")[^>]*>/s', $html);
        $this->assertStringContainsString('aria-label="Lihat detail pendaftaran Santri Sudah Diterima"', $html);
    }

    public function test_closing_psb_manually_shows_closed_page_without_404_and_blocks_post_without_saving_files(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $wali = User::factory()->waliSantri()->create();

        // Non-admin cannot toggle
        $this->actingAs($wali)->patch(route('admin.psb.toggle'))->assertForbidden();

        // Admin closes PSB manually
        $this->actingAs($admin)
            ->from(route('admin.dashboard'))
            ->patch(route('admin.psb.toggle'))
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('success');

        $this->assertFalse(PsbSetting::current()->is_open);

        Auth::logout();

        // Landing shows closed badge
        $this->get(route('landing'))
            ->assertOk()
            ->assertSee('Pendaftaran ditutup')
            ->assertDontSee('Pendaftaran sedang dibuka');

        // Portal GET returns 200 closed info page (NOT 404, NO registration form)
        $this->get(route('psb.index'))
            ->assertOk()
            ->assertSee('Pendaftaran Santri Baru Sedang Ditutup')
            ->assertSee('Hubungi Panitia via WhatsApp')
            ->assertSee('https://wa.me/6281234567890', false)
            ->assertSee('Kembali ke Beranda')
            ->assertDontSee('Kirim Pendaftaran');

        // Portal POST with uploaded files is rejected cleanly BEFORE storing any files or records
        $this->post(route('psb.store'), [
            'name' => 'Calon Wali',
            'email' => 'calon@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Mawar No. 10',
            'nama_lengkap' => 'Santri Baru',
            'nisn' => '9876543210',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Sukabumi',
            'tanggal_lahir' => '2013-05-14',
            'asal_sekolah' => 'SDN 1',
            'jenjang_tujuan' => config('pesantren.jenjang')[0],
            'pas_foto' => UploadedFile::fake()->image('foto.jpg', 300, 400),
            'kartu_keluarga' => UploadedFile::fake()->create('kk.pdf', 50, 'application/pdf'),
            'akta_kelahiran' => UploadedFile::fake()->create('akta.pdf', 50, 'application/pdf'),
        ])
            ->assertRedirect(route('psb.index'))
            ->assertSessionHasErrors('psb');

        $this->assertDatabaseCount('santris', 0);
        $this->assertDatabaseMissing('users', ['email' => 'calon@example.com']);
        $this->assertSame([], Storage::disk('public')->allFiles());

        // Wali dashboard shows closed state & blocks POST /parent/santri
        $this->actingAs($wali)
            ->get(route('parent.dashboard'))
            ->assertOk()
            ->assertSee('Pendaftaran PSB Ditutup');

        $this->actingAs($wali)
            ->from(route('parent.dashboard'))
            ->post(route('parent.santri.store'), [
                'nama_lengkap' => 'Anak Wali',
                'nisn' => '1122334455',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '2013-05-14',
            ])
            ->assertRedirect(route('parent.dashboard'))
            ->assertSessionHasErrors('psb');

        $this->assertDatabaseCount('santris', 0);

        // Admin re-opens PSB
        $this->actingAs($admin)
            ->from(route('admin.dashboard'))
            ->patch(route('admin.psb.toggle'))
            ->assertRedirect(route('admin.dashboard'));

        $this->assertTrue(PsbSetting::current()->is_open);

        Auth::logout();

        $this->get(route('psb.index'))->assertOk()->assertSee('Kirim Pendaftaran');
    }
}
