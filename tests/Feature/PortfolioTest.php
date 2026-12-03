<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Database\Seeders\PortfolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_seeded_portfolio_data(): void
    {
        $this->seed(PortfolioSeeder::class);

        $response = $this->get(route('home'));

        $response->assertSuccessful();
        $response->assertSee('Arfa Setyo Bimo');
        $response->assertSee('Website Portofolio');
        $response->assertSee('Game Ular Python');
        $response->assertSee('Sistem Booking Lapangan');
    }

    public function test_about_page_displays_bio_and_skills_from_database(): void
    {
        $this->seed(PortfolioSeeder::class);

        $response = $this->get(route('about.index'));

        $response->assertSuccessful();
        $response->assertSee('Arfa Setyo Bimo');
        $response->assertSee('HTML &amp; Semantic Markup', false);
        $response->assertSee('Universitas Paramadina');
    }

    public function test_projects_page_displays_all_projects_and_matrix(): void
    {
        $this->seed(PortfolioSeeder::class);

        $response = $this->get(route('projects.index'));

        $response->assertSuccessful();
        $response->assertSee('Matriks Spesifikasi Proyek');
        $response->assertSee('Sistem Booking Lapangan');
    }

    public function test_contact_page_renders_and_stores_message(): void
    {
        $this->seed(PortfolioSeeder::class);

        $this->get(route('contact.create'))
            ->assertSuccessful()
            ->assertSee('@arfabimoo_');

        $response = $this->post(route('contact.store'), [
            'nama' => 'Pengunjung Test',
            'email' => 'visitor@example.com',
            'kategori' => 'diskusi',
            'pesan' => 'Halo Bimo, salam kenal!',
            'source' => 'contact',
        ]);

        $response->assertRedirect(route('contact.create'));
        $response->assertSessionHas('contact_success');
        $this->assertDatabaseHas('tbl_kontak', [
            'nama' => 'Pengunjung Test',
            'email' => 'visitor@example.com',
        ]);
    }

    public function test_contact_form_validates_required_fields(): void
    {
        $response = $this->from(route('contact.create'))->post(route('contact.store'), [
            'nama' => '',
            'email' => 'invalid-email',
            'pesan' => '',
        ]);

        $response->assertRedirect(route('contact.create'));
        $response->assertSessionHasErrors(['nama', 'email', 'pesan']);
        $this->assertSame(0, ContactMessage::query()->count());
    }

    public function test_legacy_php_routes_redirect_to_laravel_routes(): void
    {
        $this->get('/index.php')->assertRedirect('/');
        $this->get('/about.php')->assertRedirect('/tentang');
        $this->get('/proyek.php')->assertRedirect('/proyek');
        $this->get('/contact.php')->assertRedirect('/kontak');
        $this->get('/kontak.php')->assertRedirect('/kontak');
    }

    public function test_portfolio_models_support_factories_and_scopes(): void
    {
        Project::factory()->create(['is_featured' => true, 'urutan' => 2]);
        Project::factory()->create(['is_featured' => false, 'urutan' => 1]);
        Education::factory()->create(['urutan' => 1]);
        Experience::factory()->create(['urutan' => 1]);
        Skill::factory()->create(['kategori' => 'spesialisasi', 'urutan' => 1]);
        Skill::factory()->create(['kategori' => 'metodologi', 'urutan' => 1]);
        Profile::factory()->create();

        $this->assertCount(1, Project::query()->featured()->get());
        $this->assertCount(1, Skill::query()->category('spesialisasi')->get());
        $this->assertCount(1, Skill::query()->category('metodologi')->get());
    }
}
