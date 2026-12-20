<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private array $student = [
        'name' => 'سلمى ناصر', 'email' => 'salma@example.com', 'phone' => '+970 599123456',
        'country' => 'فلسطين', 'gender' => 'female', 'password' => 'Test-Pass-2026',
    ];

    public function test_student_can_register_and_is_logged_in(): void
    {
        $this->postJson('/register', $this->student)->assertOk()->assertJson(['redirect' => route('dashboard')]);

        $user = User::firstWhere('email', 'salma@example.com');
        $this->assertSame('فلسطين', $user->country);
        $this->assertSame('female', $user->gender);
        $this->assertAuthenticatedAs($user);
    }

    public function test_register_validates_fields_and_duplicate_email(): void
    {
        $this->postJson('/register', ['name' => 'x'])->assertUnprocessable()->assertJsonValidationErrors(['name', 'email', 'phone', 'country', 'gender', 'password']);
        User::factory()->create(['email' => 'salma@example.com']);
        $this->postJson('/register', $this->student)->assertJsonValidationErrors(['email' => 'مسجّل من قبل']);
    }

    public function test_student_login_and_logout(): void
    {
        $user = User::factory()->create(['email' => 'a@example.com', 'password' => 'Test-Pass-2026']);
        $this->postJson('/login', ['email' => 'a@example.com', 'password' => 'wrong-pass'])->assertJsonValidationErrors('email');
        $this->assertGuest();

        $this->postJson('/login', ['email' => 'a@example.com', 'password' => 'Test-Pass-2026'])->assertOk();
        $this->assertAuthenticatedAs($user);
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_admin_login_is_separate_from_students(): void
    {
        Admin::create(['name' => 'مدير', 'email' => 'admin@example.com', 'password' => 'Admin-Pass-2026']);
        $student = User::factory()->create();

        // حساب طالب ما بيفتح لوحة الإدارة
        $this->actingAs($student)->get('/admin')->assertRedirect('/admin/login');

        $this->postJson('/admin/login', ['email' => 'admin@example.com', 'password' => 'nope'])->assertJsonValidationErrors('email');
        $this->postJson('/admin/login', ['email' => 'admin@example.com', 'password' => 'Admin-Pass-2026'])->assertOk()->assertJson(['redirect' => route('admin')]);
        $this->assertAuthenticated('admin');
        $this->withoutVite()->get('/admin')->assertOk();
    }

    public function test_admin_login_ignores_a_saved_student_page(): void
    {
        Admin::create(['name' => 'مدير', 'email' => 'admin@example.com', 'password' => 'Admin-Pass-2026']);
        $this->get('/dashboard')->assertRedirect('/login');

        $this->postJson('/admin/login', ['email' => 'admin@example.com', 'password' => 'Admin-Pass-2026'])
            ->assertOk()->assertJson(['redirect' => route('admin')]);
    }

    public function test_make_admin_command(): void
    {
        $this->artisan('academy:admin', ['email' => 'boss@example.com', '--name' => 'حسن'])
            ->expectsQuestion('كلمة السر (8 خانات على الأقل)', 'Boss-Pass-2026')
            ->assertSuccessful();
        $this->assertDatabaseHas('admins', ['email' => 'boss@example.com', 'name' => 'حسن']);
    }
}
