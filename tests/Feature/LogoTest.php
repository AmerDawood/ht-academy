<?php

namespace Tests\Feature;

use Database\Seeders\AcademySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** الشعار الجديد: النسخة العربية بالعربي والإنجليزية بالإنجليزي */
class LogoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(AcademySeeder::class);
    }

    public function test_arabic_pages_use_the_arabic_logo(): void
    {
        foreach (['/', '/login', '/trainer/login', '/admin/login'] as $url) {
            $this->get($url)->assertOk()->assertSee('assets/img/logo/logo-ar-h', false)
                ->assertDontSee('assets/img/logo/logo-en', false)->assertSee('assets/img/logo/mark.svg', false);
        }
    }

    public function test_english_pages_use_the_english_logo(): void
    {
        $this->get('/lang/en');
        foreach (['/', '/login', '/trainer/login', '/admin/login'] as $url) {
            $this->get($url)->assertOk()->assertSee('assets/img/logo/logo-en-h', false)
                ->assertDontSee('assets/img/logo/logo-ar', false);
        }
    }

    public function test_logo_files_exist(): void
    {
        foreach (['ar', 'en'] as $l) {
            foreach (['-h', '-h-white', '', '-white'] as $v) {
                $this->assertFileExists(public_path("assets/img/logo/logo-{$l}{$v}.svg"));
            }
        }
        $this->assertFileExists(public_path('assets/img/logo/mark.svg'));
        $this->assertFileExists(public_path('favicon.ico'));
    }
}
