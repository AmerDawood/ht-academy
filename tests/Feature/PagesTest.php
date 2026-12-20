<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AcademySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(AcademySeeder::class);
    }

    public function test_public_pages_render(): void
    {
        foreach (['/', '/courses', '/courses/bls', '/enroll', '/enroll/bls', '/contact', '/login', '/register', '/terms', '/privacy', '/admin/login'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_home_shows_seeded_content(): void
    {
        $this->get('/')->assertSee('مهارتك الطبية')->assertSee('الأكثر طلبًا الآن')->assertSee('من التسجيل حتى الشهادة.');
    }

    public function test_unknown_course_returns_404(): void
    {
        $this->get('/courses/not-a-course')->assertNotFound();
        $this->get('/enroll/not-a-course')->assertNotFound();
    }

    public function test_course_page_shows_course_title(): void
    {
        $this->get('/courses/bls')->assertSee('الإنعاش القلبي الرئوي BLS');
    }

    public function test_dashboards_need_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->postJson('/admin/api/courses', ['t' => 'x'])->assertUnauthorized();
    }

    public function test_student_dashboard_shows_the_student(): void
    {
        $user = User::factory()->create(['name' => 'سلمى ناصر']);
        $this->actingAs($user)->get('/dashboard')->assertOk()->assertSee('سلمى ناصر');
    }

    public function test_pages_still_render_without_database_tables(): void
    {
        // قبل ما ينعمل migrate: الموقع بيرجع للبيانات التجريبية بـ config/courses.php
        \Illuminate\Support\Facades\Schema::drop('courses');
        \Illuminate\Support\Facades\Schema::drop('site_settings');
        $this->get('/')->assertOk()->assertSee('مهارتك الطبية');
        $this->get('/courses/bls')->assertOk();
    }
}
