<?php

namespace Tests\Feature;

use App\Models\InternshipApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Socialite\Facades\Socialite;
use Mockery;
use Mockery\MockInterface;
use Tests\TestCase;

class SurmaWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_and_separated_login_pages_render(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Masuk ke akunmu')
            ->assertSee('Masuk dengan Google')
            ->assertSee('Portal admin / staf')
            ->assertDontSee('Kembali ke Beranda');

        $this->get('/login')
            ->assertOk()
            ->assertSee('Masuk ke akunmu')
            ->assertSee('Portal admin / staf')
            ->assertDontSee('Kembali ke Beranda');

        $this->get('/register')
            ->assertOk()
            ->assertDontSee('Kembali ke Beranda');

        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Portal admin')
            ->assertSee('portal mahasiswa')
            ->assertDontSee('Kembali ke Beranda');

        // Beranda wajib login dulu; tamu diarahkan ke login (tujuan disimpan sebagai intended).
        $this->get('/beranda')->assertRedirect('/login');

        $mhs = User::factory()->create(['role' => 'mahasiswa']);
        $this->actingAs($mhs)->get('/beranda')
            ->assertOk()
            ->assertSee('Sistem Pengajuan Surat Magang')
            ->assertSee('surma-cal-grid');
    }

    public function test_authenticated_users_are_redirected_from_root_to_their_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $mhs = User::factory()->create(['role' => 'mahasiswa']);

        // Mahasiswa baru (belum ada pengajuan) langsung ke form pengajuan; admin ke panelnya.
        $this->actingAs($mhs)->get('/')->assertRedirect('/pengajuan/buat');
        $this->actingAs($admin)->get('/')->assertRedirect('/admin/dashboard');
    }

    public function test_separated_authentication_blocks_wrong_portal(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'password' => bcrypt('secret123')]);
        $mhs = User::factory()->create(['role' => 'mahasiswa', 'password' => bcrypt('secret123')]);

        $this->post('/login', ['email' => $admin->email, 'password' => 'secret123'])
            ->assertSessionHasErrors('email');

        $this->post('/admin/login', ['email' => $mhs->email, 'password' => 'secret123'])
            ->assertSessionHasErrors('email');

        $this->post('/admin/login', ['email' => $admin->email, 'password' => 'secret123'])
            ->assertRedirect('/admin/dashboard');

        $this->post('/logout');

        // Belum punya pengajuan: setelah login langsung ke form pengajuan surat magang.
        $this->post('/login', ['email' => $mhs->email, 'password' => 'secret123'])
            ->assertRedirect('/pengajuan/buat');
    }

    public function test_guest_is_sent_to_login_first_and_returns_to_intended_beranda(): void
    {
        $mhs = User::factory()->create([
            'role' => 'mahasiswa',
            'password' => bcrypt('secret123'),
        ]);

        // 1) Tamu membuka beranda/form pengajuan -> dialihkan ke login, tujuan disimpan.
        $this->get('/beranda')->assertRedirect('/login');
        $this->get('/pengajuan/buat')->assertRedirect('/login');

        // 2) Setelah login, diarahkan ke halaman tujuan semula (form pengajuan terakhir).
        $this->post('/login', ['email' => $mhs->email, 'password' => 'secret123'])
            ->assertRedirect('/pengajuan/buat');
    }

    public function test_mahasiswa_with_existing_application_lands_on_dashboard_after_login(): void
    {
        $mhs = User::factory()->create([
            'role' => 'mahasiswa',
            'password' => bcrypt('secret123'),
        ]);
        InternshipApplication::create([
            'user_id' => $mhs->id,
            'nomor_pengajuan' => 'SRM-2026-0001',
            'nama_lengkap' => $mhs->name,
            'asal_instansi' => 'Universitas Contoh',
            'tempat_magang' => 'Divisi Contoh',
            'tanggal_mulai' => '2027-02-01',
            'tanggal_selesai' => '2027-05-01',
            'status' => 'menunggu_verifikasi',
        ]);

        $this->post('/login', ['email' => $mhs->email, 'password' => 'secret123'])
            ->assertRedirect('/dashboard');
    }

    public function test_google_oauth_handles_unconfigured_state_gracefully(): void
    {
        config()->set('services.google.client_id', null);
        config()->set('services.google.client_secret', null);

        $this->get('/auth/google')
            ->assertRedirect('/login')
            ->assertSessionHas('warning');
    }

    private function configureGoogleForTest(): void
    {
        config()->set('services.google.client_id', 'test-client-id');
        config()->set('services.google.client_secret', 'test-client-secret');
    }

    private function mockGoogleProvider(MockInterface $provider): void
    {
        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);
    }

    private function mockGoogleUser(?string $id, ?string $email): MockInterface
    {
        $googleUser = Mockery::mock();
        $googleUser->shouldReceive('getId')->andReturn($id);
        $googleUser->shouldReceive('getEmail')->andReturn($email);
        $googleUser->shouldReceive('getName')->andReturn('Budi Google');
        $googleUser->shouldReceive('getNickname')->andReturn('budi');
        $googleUser->shouldReceive('getAvatar')->andReturn('https://example.com/avatar.png');

        return $googleUser;
    }

    public function test_google_oauth_redirects_to_google_when_configured(): void
    {
        $this->configureGoogleForTest();

        $provider = Mockery::mock();
        $provider->shouldReceive('scopes')
            ->with(['openid', 'profile', 'email'])
            ->andReturnSelf();
        $provider->shouldReceive('redirect')
            ->andReturn(redirect()->away('https://accounts.google.com/o/oauth2/auth?client_id=test-client-id'));
        $this->mockGoogleProvider($provider);

        $this->get('/auth/google')
            ->assertRedirect('https://accounts.google.com/o/oauth2/auth?client_id=test-client-id');
    }

    public function test_google_oauth_callback_creates_and_logs_in_new_mahasiswa(): void
    {
        $this->configureGoogleForTest();

        $provider = Mockery::mock();
        $provider->shouldReceive('user')
            ->andReturn($this->mockGoogleUser('google-123', 'budi@example.com'));
        $this->mockGoogleProvider($provider);

        // Pengguna Google baru (belum ada pengajuan) langsung ke form pengajuan.
        $this->get('/auth/google/callback')->assertRedirect('/pengajuan/buat');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'budi@example.com',
            'google_id' => 'google-123',
            'role' => 'mahasiswa',
        ]);
    }

    public function test_google_oauth_callback_without_email_fails_gracefully(): void
    {
        $this->configureGoogleForTest();

        $provider = Mockery::mock();
        $provider->shouldReceive('user')
            ->andReturn($this->mockGoogleUser('google-456', null));
        $this->mockGoogleProvider($provider);

        $this->get('/auth/google/callback')
            ->assertRedirect('/login')
            ->assertSessionHas('error');
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['google_id' => 'google-456']);
    }

    public function test_full_internship_flow_with_multiple_documents_interview_followup_and_evaluation(): void
    {
        Storage::fake('local');

        $admin = User::factory()->create(['role' => 'admin']);
        $staf = User::factory()->create(['role' => 'administrasi']);
        $mhs = User::factory()->create(['role' => 'mahasiswa', 'asal_instansi' => 'ITB']);

        // Mahasiswa submits application with 3 documents (>2 documents!)
        $response = $this->actingAs($mhs)->post('/pengajuan', [
            'nama_lengkap' => 'Rani Dewi',
            'nim' => '13521001',
            'asal_instansi' => 'ITB',
            'jurusan' => 'Teknik Informatika',
            'tempat_magang' => 'Divisi TI',
            'posisi_magang' => 'Software Engineer Intern',
            'tanggal_mulai' => '2027-01-10',
            'tanggal_selesai' => '2027-04-10',
            'documents' => [
                [
                    'jenis_dokumen' => 'surat_pengantar',
                    'nama_dokumen' => 'Surat Pengantar Kampus',
                    'file' => UploadedFile::fake()->create('pengantar.pdf', 120, 'application/pdf'),
                ],
                [
                    'jenis_dokumen' => 'proposal',
                    'nama_dokumen' => 'Proposal Magang',
                    'file' => UploadedFile::fake()->create('proposal.pdf', 180, 'application/pdf'),
                ],
                [
                    'jenis_dokumen' => 'cv',
                    'nama_dokumen' => 'Curriculum Vitae',
                    'file' => UploadedFile::fake()->create('cv.pdf', 90, 'application/pdf'),
                ],
            ],
        ]);

        $app = InternshipApplication::firstOrFail();
        $response->assertRedirect(route('pengajuan.show', $app));
        $this->assertCount(3, $app->documents);

        // Mahasiswa can also add a 4th document later
        $this->actingAs($mhs)->post(route('pengajuan.dokumen.store', $app), [
            'documents' => [
                [
                    'jenis_dokumen' => 'transkrip',
                    'nama_dokumen' => 'Transkrip Nilai',
                    'file' => UploadedFile::fake()->create('transkrip.pdf', 100, 'application/pdf'),
                ],
            ],
        ])->assertRedirect();

        $this->assertCount(4, $app->fresh()->documents);

        // Staff administrasi approves file structure & all documents
        $this->actingAs($staf)->post(route('admin.pengajuan.persetujuan', $app), [
            'status_persetujuan_berkas' => 'disetujui',
            'catatan_berkas' => 'Semua 4 dokumen lengkap dan valid.',
            'approve_all_documents' => 1,
        ])->assertRedirect();

        $this->assertSame('disetujui', $app->fresh()->status_persetujuan_berkas);
        $this->assertSame('berkas_disetujui', $app->fresh()->status);
        $this->assertSame(4, $app->documents()->where('status', 'disetujui')->count());

        // Administrasi cannot access admin-only staff user management
        $this->actingAs($staf)->get('/admin/pengguna')->assertRedirect('/admin/dashboard');

        // Admin schedules interview
        $this->actingAs($admin)->post(route('admin.pengajuan.interview', $app), [
            'tanggal_interview' => '2027-01-05',
            'waktu_mulai' => '10:00',
            'waktu_selesai' => '11:00',
            'metode' => 'online',
            'lokasi_atau_link' => 'https://meet.google.com/abc-defg-hij',
            'pewawancara' => 'Kepala Divisi TI',
            'status' => 'terjadwal',
        ])->assertRedirect();

        $this->assertSame('interview_terjadwal', $app->fresh()->status);

        // Admin declares Lulus + follow-up info (Pengambilan Kartu Nama)
        $this->actingAs($admin)->post(route('admin.pengajuan.keputusan', $app), [
            'hasil_interview' => 'lulus',
            'status_aplikasi' => 'lulus_interview',
            'catatan_hasil_interview' => 'Sangat baik.',
            'info_tindak_lanjut_judul' => 'Pengambilan Kartu Nama',
            'info_tindak_lanjut' => 'Silakan mengambil Kartu Nama di Ruang SDM.',
            'lokasi_tindak_lanjut' => 'Gedung A Lt. 2',
            'pic_tindak_lanjut' => 'Ibu Rina',
        ])->assertRedirect();

        // Admin inputs performance evaluation
        $this->actingAs($admin)->post(route('admin.penilaian.store', $app), [
            'periode_penilaian' => 'Akhir Magang',
            'nilai_kedisiplinan' => 90,
            'nilai_kompetensi' => 88,
            'nilai_kerjasama' => 92,
            'nilai_komunikasi' => 86,
            'nilai_inisiatif' => 88,
            'nilai_kualitas_kerja' => 90,
            'status_kelulusan' => 'sangat_baik',
            'catatan_mentor' => 'Kinerja luar biasa.',
            'is_published' => 1,
        ])->assertRedirect(route('admin.penilaian.index'));

        // Student dashboard immediately shows BOTH follow-up announcement AND performance evaluation!
        $this->actingAs($mhs)->get('/dashboard')
            ->assertOk()
            ->assertSee('Pengambilan Kartu Nama')
            ->assertSee('Penilaian Kinerja Internship')
            ->assertSee('89.00')
            ->assertSee('Predikat A');
    }

    public function test_role_guard_redirects_mahasiswa_away_from_admin_backend(): void
    {
        $mhs = User::factory()->create(['role' => 'mahasiswa']);
        $this->actingAs($mhs)->get('/admin/dashboard')->assertRedirect('/dashboard');
    }

    public function test_public_internship_schedule_renders_without_leaking_private_data(): void
    {
        $mhs = User::factory()->create([
            'role' => 'mahasiswa',
            'email' => 'rahasia@example.com',
        ]);

        $app = InternshipApplication::create([
            'user_id' => $mhs->id,
            'nomor_pengajuan' => 'SRM-2026-9999',
            'nama_lengkap' => 'Dewi Kartika',
            'nim' => '99887766',
            'asal_instansi' => 'Universitas Gadjah Mada',
            'no_hp' => '081999888777',
            'tempat_magang' => 'Divisi Humas',
            'posisi_magang' => 'Public Relations Intern',
            'tanggal_mulai' => '2027-02-01',
            'tanggal_selesai' => '2027-05-01',
            'status' => 'magang_aktif',
            'status_persetujuan_berkas' => 'disetujui',
            'hasil_interview' => 'lulus',
        ]);

        $app->interviews()->create([
            'tanggal_interview' => '2027-01-20',
            'waktu_mulai' => '09:30',
            'metode' => 'online',
            'lokasi_atau_link' => 'https://meet.google.com/rahasia-xyz-123',
            'status' => 'terjadwal',
        ]);

        // Beranda kini di belakang login; jadwal publik tetap bisa diakses tamu via /jadwal-magang.
        $this->get('/beranda')->assertRedirect('/login');

        $this->actingAs($mhs)->get('/beranda')
            ->assertOk()
            ->assertSee('Kalender Jadwal Magang')
            ->assertSee('Jadwal Mahasiswa Magang')
            ->assertSee('Dewi Kartika')
            ->assertDontSee('081999888777')
            ->assertDontSee('rahasia@example.com')
            ->assertDontSee('https://meet.google.com/rahasia-xyz-123');

        $this->get('/jadwal-magang?q=Dewi')
            ->assertOk()
            ->assertSee('Kalender Jadwal Magang')
            ->assertSee('Dewi Kartika')
            ->assertSee('Universitas Gadjah Mada')
            ->assertSee('Divisi Humas')
            ->assertDontSee('081999888777')
            ->assertDontSee('https://meet.google.com/rahasia-xyz-123');
    }

    public function test_theme_toggle_renders_across_portals(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $mhs = User::factory()->create(['role' => 'mahasiswa']);

        $this->get('/')->assertOk()->assertSee('toggleSurmaTheme');
        $this->get('/login')->assertOk()->assertSee('toggleSurmaTheme');
        $this->get('/admin/login')->assertOk()->assertSee('toggleSurmaTheme');
        $this->actingAs($mhs)->get('/dashboard')->assertOk()->assertSee('toggleSurmaTheme');
        $this->actingAs($admin)->get('/admin/dashboard')->assertOk()->assertSee('toggleSurmaTheme');
    }

    public function test_admin_can_preview_documents_inline_with_authorization(): void
    {
        Storage::fake('local');

        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'mahasiswa']);
        $other = User::factory()->create(['role' => 'mahasiswa']);

        $app = InternshipApplication::create([
            'user_id' => $owner->id,
            'nomor_pengajuan' => 'SRM-2026-8888',
            'nama_lengkap' => 'Raka Putra',
            'asal_instansi' => 'Universitas Pancasila',
            'tempat_magang' => 'Divisi TI',
            'tanggal_mulai' => '2027-01-10',
            'tanggal_selesai' => '2027-04-10',
            'status' => 'menunggu_verifikasi',
            'status_persetujuan_berkas' => 'menunggu',
        ]);

        $file = UploadedFile::fake()->create('surat-pengantar.pdf', 50, 'application/pdf');
        $path = $file->store('documents/'.$app->id, 'local');

        $doc = $app->documents()->create([
            'jenis_dokumen' => 'surat_pengantar',
            'nama_dokumen' => 'Surat Pengantar UP',
            'file_path' => $path,
            'original_name' => 'surat-pengantar.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => 51200,
            'status' => 'menunggu',
        ]);

        // Admin views show inline preview button & modal
        $this->actingAs($admin)->get(route('admin.pengajuan.show', $app))
            ->assertOk()
            ->assertSee('Lihat Dokumen')
            ->assertSee('doc-preview-modal');

        $this->actingAs($admin)->get(route('admin.dokumen.index'))
            ->assertOk()
            ->assertSee('openDocPreview')
            ->assertSee('doc-preview-modal');

        // Preview endpoint serves PDF inline for admin and owner, blocks other student
        $resp = $this->actingAs($admin)->get(route('dokumen.preview', $doc));
        $resp->assertOk();
        $this->assertStringContainsString('inline', (string) $resp->headers->get('Content-Disposition'));
        $this->assertStringContainsString('application/pdf', (string) $resp->headers->get('Content-Type'));
        $this->assertSame('nosniff', $resp->headers->get('X-Content-Type-Options'));

        $this->actingAs($owner)->get(route('dokumen.preview', $doc))->assertOk();
        $this->actingAs($other)->get(route('dokumen.preview', $doc))->assertForbidden();
    }

    public function test_unified_sidebar_and_professional_document_upload_with_svg_support(): void
    {
        Storage::fake('local');

        $mhs = User::factory()->create(['role' => 'mahasiswa']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($mhs)->get(route('pengajuan.create'))
            ->assertOk()
            ->assertSee('Anda bisa tambahkan Surat pengantar Dari kampus/SMK/SMA, Surat persetujuan magang, MoA Dari instansi anda dengan file maksimal 5 Mb Dan dalam tipe PDF, Docx, PNG, SVG.')
            ->assertSee('Surat Persetujuan Magang')
            ->assertSee('MoA dari Instansi')
            ->assertDontSee('w-14 shrink-0');

        $svgContent = '<svg xmlns="http://www.w3.org/2000/svg" width="10" height="10"></svg>';
        $svgFile = UploadedFile::fake()->createWithContent('moa-instansi.svg', $svgContent);

        $response = $this->actingAs($mhs)->post('/pengajuan', [
            'nama_lengkap' => 'Siti Aminah',
            'asal_instansi' => 'Universitas Pancasila',
            'tempat_magang' => 'Divisi SDM',
            'tanggal_mulai' => '2027-02-01',
            'tanggal_selesai' => '2027-05-01',
            'documents' => [
                [
                    'jenis_dokumen' => 'surat_pengantar',
                    'nama_dokumen' => 'Surat Pengantar Kampus',
                    'file' => UploadedFile::fake()->create('pengantar.pdf', 100, 'application/pdf'),
                ],
                [
                    'jenis_dokumen' => 'surat_persetujuan_magang',
                    'nama_dokumen' => 'Surat Persetujuan Magang',
                    'file' => UploadedFile::fake()->create('persetujuan.png', 100, 'image/png'),
                ],
                [
                    'jenis_dokumen' => 'moa',
                    'nama_dokumen' => 'MoA dari Instansi',
                    'file' => $svgFile,
                ],
            ],
        ]);

        $app = InternshipApplication::firstOrFail();
        $response->assertRedirect(route('pengajuan.show', $app));
        $this->assertCount(3, $app->documents);

        $moaDoc = $app->documents()->where('jenis_dokumen', 'moa')->firstOrFail();
        $preview = $this->actingAs($admin)->get(route('dokumen.preview', $moaDoc));
        $preview->assertOk();
        $this->assertStringContainsString('image/svg+xml', (string) $preview->headers->get('Content-Type'));
        $this->assertStringContainsString('sandbox', (string) $preview->headers->get('Content-Security-Policy'));
        $this->assertSame('nosniff', $preview->headers->get('X-Content-Type-Options'));
    }
}
