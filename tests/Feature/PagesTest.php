<?php

namespace Tests\Feature;

use Tests\TestCase;

class PagesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_all_pages_render(): void
    {
        foreach (['/', '/courses', '/courses/bls', '/enroll', '/enroll/bls', '/contact', '/login', '/register', '/terms', '/privacy', '/dashboard', '/admin', '/admin/login'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_admin_dashboard_has_all_sections(): void
    {
        $response = $this->get('/admin')->assertOk();
        foreach (['overview', 'courses', 'course', 'categories', 'content', 'trainers', 'students', 'requests', 'certificates', 'payments', 'reports', 'messages', 'settings'] as $section) {
            $response->assertSee('id="v-'.$section.'"', false);
        }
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
}
