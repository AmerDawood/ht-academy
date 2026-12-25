<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AcademySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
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

    public function test_practical_training_shows_only_for_in_person_and_blended_courses(): void
    {
        // حضوري ومدمج: القسم ظاهر. إلكتروني (أونلاين): القسم مخفي، وبالإنجليزي كمان
        $this->get('/courses/bls')->assertSee('<div id="c-pract" >', false);
        $this->get('/courses/ecg')->assertSee('<div id="c-pract" >', false);
        $this->get('/courses/infection')->assertSee('<div id="c-pract"  hidden >', false);
        $this->get('/courses/infection?lang=en')->assertSee('<div id="c-pract"  hidden >', false);
        $this->get('/courses/bls?lang=en')->assertSee('<div id="c-pract" >', false);
        $this->assertTrue(\App\Support\Courses::isOnline('Online'));
        $this->assertFalse(\App\Support\Courses::isOnline('مدمج'));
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
        Schema::drop('courses');
        Schema::drop('site_settings');
        $this->get('/')->assertOk()->assertSee('مهارتك الطبية');
        $this->get('/courses/bls')->assertOk();
    }
}
