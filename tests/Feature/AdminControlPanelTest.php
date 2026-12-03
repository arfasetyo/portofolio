<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use App\Models\User;
use Database\Seeders\PortfolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminControlPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_admin_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.profile.edit'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.projects.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.messages.index'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_login_and_logout(): void
    {
        $this->seed(PortfolioSeeder::class);

        $this->post(route('admin.login.submit'), [
            'email' => 'admin@bimo.my.id',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->post(route('admin.login.submit'), [
            'email' => 'admin@bimo.my.id',
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();

        $this->get(route('admin.dashboard'))
            ->assertSuccessful()
            ->assertSee('Portfolio Overview');

        $this->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }

    public function test_admin_can_update_profile_and_see_changes_on_home_page(): void
    {
        $this->seed(PortfolioSeeder::class);
        $user = User::query()->firstOrFail();

        $response = $this->actingAs($user)->put(route('admin.profile.update'), [
            'nim' => '125103099',
            'nama' => 'Arfa Setyo Bimo',
            'tagline' => 'Laravel & Web Developer',
            'domisili' => 'Jakarta, Indonesia',
            'fokus_utama' => 'Laravel 13',
            'pendekatan' => 'Konsisten',
            'status_kerja' => 'STUDENT · WEB DEVELOPER',
            'email' => 'arfabimo31@gmail.com',
            'bio_ringkas' => 'Bio ringkas terbaru Bimo.',
            'bio_lengkap_text' => "Paragraf pertama.\nParagraf kedua.",
            'badges_text' => '# Laravel 13, # Sage Green',
            'avatar' => 'img/bimo.jpeg',
        ]);

        $response->assertRedirect(route('admin.profile.edit'));
        $this->assertDatabaseHas('tbl_data_pribadi', [
            'nim' => '125103099',
            'bio_ringkas' => 'Bio ringkas terbaru Bimo.',
        ]);

        $this->get(route('home'))
            ->assertSuccessful()
            ->assertSee('Bio ringkas terbaru Bimo.');
    }

    public function test_admin_can_crud_projects_skills_educations_and_experiences(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('admin.projects.store'), [
            'nomor' => '05',
            'nama' => 'Aplikasi Kasir',
            'singkatan' => 'KSR',
            'kategori' => 'WEB',
            'status' => 'Aktif',
            'urutan' => 5,
            'is_featured' => '1',
            'teknologi_text' => 'Laravel 13, Tailwind CSS',
            'fitur_kunci_text' => "Transaksi cepat\nLaporan harian",
        ])->assertRedirect(route('admin.projects.index'));

        $project = Project::query()->firstOrFail();
        $this->actingAs($user)->delete(route('admin.projects.destroy', $project))
            ->assertRedirect(route('admin.projects.index'));
        $this->assertDatabaseCount('tbl_portofolio', 0);

        $this->actingAs($user)->post(route('admin.skills.store'), [
            'nomor' => '01',
            'kategori' => 'spesialisasi',
            'judul' => 'Laravel Blade',
            'detail' => 'Templating view dinamis.',
            'level' => 85,
            'urutan' => 1,
        ])->assertRedirect(route('admin.skills.index'));

        $skill = Skill::query()->firstOrFail();
        $this->actingAs($user)->delete(route('admin.skills.destroy', $skill))
            ->assertRedirect(route('admin.skills.index'));
        $this->assertDatabaseCount('tbl_skill', 0);

        $this->actingAs($user)->post(route('admin.educations.store'), [
            'jurusan' => 'S1 Teknik Informatika',
            'instansi' => 'Universitas Paramadina',
            'periode' => '2025 - Sekarang',
            'urutan' => 1,
        ])->assertRedirect(route('admin.educations.index'));

        $education = Education::query()->firstOrFail();
        $this->actingAs($user)->delete(route('admin.educations.destroy', $education))
            ->assertRedirect(route('admin.educations.index'));
        $this->assertDatabaseCount('tbl_pendidikan', 0);

        $this->actingAs($user)->post(route('admin.experiences.store'), [
            'posisi' => 'Web Developer',
            'instansi' => 'Proyek Mandiri',
            'periode' => '2026',
            'urutan' => 1,
        ])->assertRedirect(route('admin.experiences.index'));

        $experience = Experience::query()->firstOrFail();
        $this->actingAs($user)->delete(route('admin.experiences.destroy', $experience))
            ->assertRedirect(route('admin.experiences.index'));
        $this->assertDatabaseCount('tbl_pengalaman', 0);
    }

    public function test_admin_can_view_toggle_and_delete_contact_messages(): void
    {
        $user = User::factory()->create();
        $message = ContactMessage::factory()->create(['is_read' => false]);

        $this->actingAs($user)->get(route('admin.messages.show', $message))
            ->assertSuccessful()
            ->assertSee($message->nama);

        $this->assertTrue($message->fresh()->is_read);

        $this->actingAs($user)->patch(route('admin.messages.toggle-read', $message))
            ->assertRedirect();

        $this->assertFalse($message->fresh()->is_read);

        $this->actingAs($user)->delete(route('admin.messages.destroy', $message))
            ->assertRedirect(route('admin.messages.index'));

        $this->assertDatabaseCount('tbl_kontak', 0);
    }
}
