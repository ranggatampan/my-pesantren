<?php

namespace Tests\Feature\Psb;

use App\Enums\PendaftaranStatus;
use App\Enums\UserRole;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class PortalRegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Melati No. 5, Sukabumi',
            'nama_lengkap' => 'Ahmad Fauzan',
            'nisn' => '1234567890',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Sukabumi',
            'tanggal_lahir' => '2013-05-14',
            'asal_sekolah' => 'SD Negeri 1 Sukabumi',
            'jenjang_tujuan' => 'MTs / SMP Islam',
            'pas_foto' => UploadedFile::fake()->image('pas_foto.jpg', 300, 400),
            'kartu_keluarga' => $this->fakePdf('kartu-keluarga.pdf'),
            'akta_kelahiran' => $this->fakePdf('akta-kelahiran.pdf'),
        ], $overrides);
    }

    private function fakePdf(string $name): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            $name,
            "%PDF-1.4\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n2 0 obj<</Type/Pages/Count 0>>endobj\ntrailer<</Root 1 0 R>>\n%%EOF"
        );
    }

    public function test_guest_sees_account_contact_santri_and_document_fields_on_the_portal(): void
    {
        $this->get('/psb')
            ->assertOk()
            ->assertSee('Data akun wali santri')
            ->assertSee('Data kontak wali')
            ->assertSee('Data calon santri')
            ->assertSee('Unggah berkas persyaratan')
            ->assertSee('Konfirmasi Kata Sandi')
            ->assertSee('Nomor WhatsApp Aktif')
            ->assertSee('Alamat Domisili Singkat')
            ->assertSee('Tempat Lahir')
            ->assertSee('Asal Sekolah')
            ->assertSee('Jenjang / Program Tujuan')
            ->assertSee('Pas Foto Calon Santri')
            ->assertSee('Kartu Keluarga')
            ->assertSee('Akta Kelahiran / SKL')
            ->assertSee('Kirim Pendaftaran');
    }

    public function test_guest_can_register_and_is_logged_in_automatically(): void
    {
        $response = $this->post('/psb', $this->validPayload());

        $response
            ->assertRedirect(route('parent.dashboard'))
            ->assertSessionHas('success');

        $user = User::query()->where('email', 'budi@example.com')->firstOrFail();
        $santri = Santri::query()->where('user_id', $user->id)->firstOrFail();

        $this->assertAuthenticatedAs($user);
        $this->assertSame(UserRole::WaliSantri, $user->role);
        $this->assertTrue(Hash::check('rahasia123', $user->password));
        $this->assertSame('081234567890', $santri->no_hp);
        $this->assertSame('Jl. Melati No. 5, Sukabumi', $santri->alamat);
        $this->assertSame('Sukabumi', $santri->tempat_lahir);
        $this->assertSame('SD Negeri 1 Sukabumi', $santri->asal_sekolah);
        $this->assertSame('MTs / SMP Islam', $santri->jenjang_tujuan);
        $this->assertSame(PendaftaranStatus::Pending, $santri->status_pendaftaran);
        $this->assertStringStartsWith('psb/foto/', $santri->pas_foto);
        $this->assertStringStartsWith('psb/dokumen/', $santri->kartu_keluarga);
        $this->assertStringStartsWith('psb/dokumen/', $santri->akta_kelahiran);
        Storage::disk('public')->assertExists([
            $santri->pas_foto,
            $santri->kartu_keluarga,
            $santri->akta_kelahiran,
        ]);
    }

    public function test_wali_santri_sees_identity_card_without_account_fields(): void
    {
        $wali = User::factory()->waliSantri()->create(['name' => 'Ibu Siti']);

        $this->actingAs($wali)
            ->get('/psb')
            ->assertOk()
            ->assertSee('Masuk sebagai wali santri')
            ->assertSee('Ibu Siti')
            ->assertSee('Data kontak wali')
            ->assertDontSee('Data akun wali santri')
            ->assertDontSee('Konfirmasi Kata Sandi');
    }

    public function test_wali_santri_can_register_without_creating_a_new_account(): void
    {
        $wali = User::factory()->waliSantri()->create();

        $this->actingAs($wali)
            ->post('/psb', $this->validPayload())
            ->assertRedirect(route('parent.dashboard'))
            ->assertSessionHas('success');

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseHas('santris', [
            'user_id' => $wali->id,
            'nisn' => '1234567890',
            'jenjang_tujuan' => 'MTs / SMP Islam',
            'status_pendaftaran' => PendaftaranStatus::Pending->value,
        ]);
        $this->assertCount(3, Storage::disk('public')->allFiles());
    }

    public function test_admin_is_redirected_to_the_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/psb')
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('info');
    }

    public function test_admin_cannot_create_a_santri_through_the_portal(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post('/psb', [
                'nama_lengkap' => 'Ahmad Fauzan',
                'nisn' => '1234567890',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '2013-05-14',
            ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('info');

        $this->assertDatabaseCount('santris', 0);
        $this->assertDatabaseCount('users', 1);
        $this->assertCount(0, Storage::disk('public')->allFiles());
    }

    public function test_guest_registration_requires_valid_account_contact_santri_data_and_documents(): void
    {
        $this->post('/psb', [])
            ->assertSessionHasErrors([
                'name',
                'email',
                'password',
                'no_hp',
                'alamat',
                'nama_lengkap',
                'nisn',
                'jenis_kelamin',
                'tempat_lahir',
                'tanggal_lahir',
                'asal_sekolah',
                'jenjang_tujuan',
                'pas_foto',
                'kartu_keluarga',
                'akta_kelahiran',
            ]);

        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('santris', 0);
    }

    public function test_portal_rejects_invalid_document_mime_and_oversized_photo(): void
    {
        $this->post('/psb', $this->validPayload([
            'pas_foto' => UploadedFile::fake()->image('pas_foto.jpg', 300, 400)->size(3000),
            'kartu_keluarga' => UploadedFile::fake()->create('kartu-keluarga.txt', 10, 'text/plain'),
            'akta_kelahiran' => UploadedFile::fake()->create('akta-kelahiran.pdf', 100, 'application/pdf'),
        ]))->assertSessionHasErrors(['pas_foto', 'kartu_keluarga']);

        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('santris', 0);
        $this->assertCount(0, Storage::disk('public')->allFiles());
    }

    public function test_alamat_domisili_must_be_at_least_five_characters(): void
    {
        $this->post('/psb', $this->validPayload(['alamat' => 'Desa']))
            ->assertSessionHasErrors(['alamat']);

        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('santris', 0);
        $this->assertCount(0, Storage::disk('public')->allFiles());
    }

    public function test_alamat_domisili_cannot_exceed_three_hundred_characters(): void
    {
        $this->post('/psb', $this->validPayload(['alamat' => str_repeat('A', 301)]))
            ->assertSessionHasErrors(['alamat']);

        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('santris', 0);
        $this->assertCount(0, Storage::disk('public')->allFiles());
    }

    public function test_email_and_nisn_must_be_unique(): void
    {
        $existing = User::factory()->waliSantri()->create(['email' => 'wali@example.com']);
        Santri::factory()->create(['user_id' => $existing->id, 'nisn' => '1234567890']);

        $this->post('/psb', $this->validPayload([
            'email' => 'wali@example.com',
        ]))->assertSessionHasErrors(['email', 'nisn']);

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('santris', 1);
        $this->assertCount(0, Storage::disk('public')->allFiles());
    }

    public function test_portal_deletes_uploaded_files_when_the_transaction_fails(): void
    {
        $this->withoutExceptionHandling();

        Santri::creating(function (): void {
            throw new RuntimeException('Simulasi kegagalan transaksi.');
        });

        try {
            $this->post('/psb', $this->validPayload());
            $this->fail('Pendaftaran seharusnya gagal dan melempar exception.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Simulasi kegagalan transaksi.', $exception->getMessage());
        } finally {
            Santri::flushEventListeners();
        }

        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('santris', 0);
        $this->assertCount(0, Storage::disk('public')->allFiles());
    }

    public function test_admin_and_wali_see_uploaded_documents_and_completeness(): void
    {
        $wali = User::factory()->waliSantri()->create(['name' => 'Ibu Siti']);
        $santri = Santri::factory()->create([
            'user_id' => $wali->id,
            'nama_lengkap' => 'Ahmad Fauzan',
            'jenjang_tujuan' => 'MA / SMA Islam',
            'no_hp' => '081298765432',
            'pas_foto' => 'psb/foto/foto.jpg',
            'kartu_keluarga' => 'psb/dokumen/kk.pdf',
            'akta_kelahiran' => 'psb/dokumen/akta.pdf',
        ]);
        Santri::factory()->create([
            'user_id' => $wali->id,
            'nama_lengkap' => 'Data Lama',
        ]);

        $this->actingAs($wali)
            ->get(route('parent.dashboard'))
            ->assertOk()
            ->assertSee('MA / SMA Islam')
            ->assertSee('Lengkap')
            ->assertSee('0/3 berkas');

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('psb/foto/foto.jpg')
            ->assertSee('psb/dokumen/kk.pdf')
            ->assertSee('psb/dokumen/akta.pdf')
            ->assertSee('081298765432')
            ->assertSee($santri->nama_lengkap);
    }
}
