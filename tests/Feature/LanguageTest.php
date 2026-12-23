<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\User;
use Database\Seeders\AcademySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** اللغتين: عربي (الافتراضي، rtl) وإنجليزي (ltr) بزر اللغة */
class LanguageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(AcademySeeder::class);
    }

    public function test_arabic_is_the_default(): void
    {
        $this->get('/')->assertOk()->assertSee('<html lang="ar"', false)->assertSee('<body dir="rtl"', false)
            ->assertSee('مهارتك الطبية')->assertSee('English');
    }

    public function test_switch_to_english_and_back(): void
    {
        $this->from('/courses')->get('/lang/en')->assertRedirect('/courses')->assertCookie('lang', 'en', false);

        $this->get('/')->assertSee('<html lang="en"', false)->assertSee('<body dir="ltr"', false)
            ->assertSee('Your medical skill')->assertSee('Most popular now')->assertDontSee('مهارتك الطبية');
        $this->get('/courses/bls')->assertOk()->assertSee('Basic Life Support');

        $this->get('/lang/ar');
        $this->get('/')->assertSee('مهارتك الطبية');
    }

    public function test_unknown_language_is_404(): void
    {
        $this->get('/lang/fr')->assertNotFound();
    }

    public function test_english_validation_messages(): void
    {
        $this->get('/lang/en');
        $this->postJson('/contact', ['name' => 'a', 'phone' => '1', 'body' => 'x'])
            ->assertUnprocessable()->assertJsonPath('errors.body.0', 'Write your message (at least 10 characters)');
    }

    public function test_dashboards_in_english(): void
    {
        $this->withUnencryptedCookie('lang', 'en');
        $this->actingAs(User::factory()->create())->get('/dashboard')->assertOk()
            ->assertSee('<html lang="en" dir="ltr">', false)->assertSee('Student dashboard');

        $admin = Admin::create(['name' => 'Hassan', 'email' => 'admin@test.ps', 'password' => 'Secret123', 'role' => 'مدير عام']);
        $this->actingAs($admin, 'admin')->withUnencryptedCookie('lang', 'en')->get('/admin')->assertOk()
            ->assertSee('<html lang="en" dir="ltr">', false)->assertSee('Admin dashboard');
    }
}
