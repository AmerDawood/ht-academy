<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Course;
use App\Models\Trainer;
use App\Notifications\TrainerInvite;
use Database\Seeders\AcademySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

/** إضافة مدرّب من الإدارة بإيميله، ودعوته لتعيين كلمة السر، ودخوله */
class TrainerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(AcademySeeder::class);
    }

    private function admin(): static
    {
        return $this->actingAs(Admin::firstOrCreate(['email' => 'admin@example.com'], ['name' => 'مدير', 'password' => 'Admin-Pass-2026']), 'admin');
    }

    public function test_admin_adds_trainer_and_invite_is_emailed(): void
    {
        Notification::fake();

        $j = $this->admin()->postJson('/admin/api/trainers', ['n' => 'أ. ليلى سالم', 'e' => 'Laila@Example.com', 'r' => 'ممرضة'])->assertOk()->json();
        $this->assertSame('sent', $j['mail']);

        $t = Trainer::where('email', 'laila@example.com')->firstOrFail();
        $this->assertNull($t->password);
        $this->assertNotNull($t->invited_at);
        $this->assertSame('pending', $t->accountStatus());
        $this->assertSame('pending', collect($j['trainers'])->firstWhere('db', $t->id)['st']);

        Notification::assertSentTo($t, TrainerInvite::class, function (TrainerInvite $n) use ($t) {
            $mail = $n->toMail($t);

            return $n->invite && str_contains($mail->actionUrl, '/trainer/password/'.$n->token) && str_contains($mail->actionUrl, 'email=laila%40example.com');
        });
    }

    public function test_email_is_required_and_unique_for_new_trainers(): void
    {
        Notification::fake();
        $this->admin()->postJson('/admin/api/trainers', ['n' => 'بدون بريد'])->assertStatus(422)->assertJsonValidationErrors('e');
        $this->postJson('/admin/api/trainers', ['n' => 'أ', 'e' => 'same@example.com'])->assertOk();
        $this->postJson('/admin/api/trainers', ['n' => 'ب', 'e' => 'same@example.com'])->assertStatus(422)->assertJsonValidationErrors('e');
    }

    public function test_editing_without_changing_email_sends_nothing(): void
    {
        Notification::fake();
        $t = Trainer::create(['name' => 'قديم', 'email' => 'old@example.com']);
        $j = $this->admin()->postJson("/admin/api/trainers/{$t->id}", ['n' => 'قديم معدّل', 'e' => 'old@example.com'])->assertOk()->json();
        $this->assertArrayNotHasKey('mail', $j);
        Notification::assertNothingSent();

        // مدرّب قديم بدون بريد: التعديل بدون بريد مسموح
        $old = Trainer::create(['name' => 'بدون بريد']);
        $this->postJson("/admin/api/trainers/{$old->id}", ['n' => 'بدون بريد'])->assertOk();
        $this->assertSame('none', $old->fresh()->accountStatus());
    }

    public function test_trainer_sets_password_from_link_then_signs_in(): void
    {
        Notification::fake();
        $this->admin()->postJson('/admin/api/trainers', ['n' => 'أ. سامر', 'e' => 'samer@example.com'])->assertOk();
        $t = Trainer::where('email', 'samer@example.com')->first();
        $token = null;
        Notification::assertSentTo($t, TrainerInvite::class, function (TrainerInvite $n) use (&$token) {
            $token = $n->token;

            return true;
        });

        $this->get("/trainer/password/{$token}?email=samer@example.com")->assertOk()->assertSee('samer@example.com');

        // كلمة سر ضعيفة أو مش متطابقة
        $this->postJson('/trainer/password', ['token' => $token, 'email' => 'samer@example.com', 'password' => 'short', 'password_confirmation' => 'short'])
            ->assertStatus(422)->assertJsonValidationErrors('password');
        // رابط غلط
        $this->postJson('/trainer/password', ['token' => 'wrong', 'email' => 'samer@example.com', 'password' => 'Trainer-2026', 'password_confirmation' => 'Trainer-2026'])
            ->assertStatus(422)->assertJsonValidationErrors('password');

        $this->postJson('/trainer/password', ['token' => $token, 'email' => 'samer@example.com', 'password' => 'Trainer-2026', 'password_confirmation' => 'Trainer-2026'])
            ->assertOk()->assertJson(['redirect' => route('trainer')]);
        $this->assertAuthenticatedAs($t->fresh(), 'trainer');
        $this->assertSame('active', $t->fresh()->accountStatus());

        // الرابط ما بيشتغل مرة ثانية
        $this->postJson('/trainer/logout');
        $this->postJson('/trainer/password', ['token' => $token, 'email' => 'samer@example.com', 'password' => 'Another-2026', 'password_confirmation' => 'Another-2026'])
            ->assertStatus(422);

        // دخول عادي
        $this->postJson('/trainer/login', ['email' => 'samer@example.com', 'password' => 'Wrong-2026'])->assertStatus(422);
        $this->postJson('/trainer/login', ['email' => 'samer@example.com', 'password' => 'Trainer-2026'])->assertOk()->assertJson(['redirect' => route('trainer')]);
        $this->get('/trainer')->assertOk()->assertSee('أ. سامر');
    }

    public function test_trainer_page_lists_their_courses_and_needs_sign_in(): void
    {
        $this->get('/trainer')->assertRedirect(route('trainer.login'));
        $this->get('/trainer/login')->assertOk();

        $t = Trainer::create(['name' => 'أ. نادر', 'email' => 'nader@example.com']);
        $t->forceFill(['password' => 'Trainer-2026', 'joined_at' => now()])->save();
        $course = Course::first();
        $course->update(['trainer_id' => $t->id]);

        $this->postJson('/trainer/login', ['email' => 'nader@example.com', 'password' => 'Trainer-2026'])->assertOk();
        // المدرّب مش طالب ولا إدارة
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->get('/admin')->assertRedirect(route('admin.login'));
        // اللوحة بتنرسم بالـ JavaScript من بيانات TrainerData (window.ADMIN)
        $boot = $this->get('/trainer')->assertOk()->viewData('boot');
        $this->assertSame([$course->slug], array_column($boot['courses'], 'id'));
    }

    public function test_pending_trainer_cannot_sign_in_and_admin_can_resend(): void
    {
        Notification::fake();
        $t = Trainer::create(['name' => 'أ. رنا', 'email' => 'rana@example.com']);
        $this->postJson('/trainer/login', ['email' => 'rana@example.com', 'password' => 'Anything-2026'])->assertStatus(422);

        $this->admin()->postJson("/admin/api/trainers/{$t->id}/invite")->assertOk()->assertJson(['mail' => 'sent']);
        Notification::assertSentTo($t, TrainerInvite::class);

        $none = Trainer::create(['name' => 'بدون بريد']);
        $this->postJson("/admin/api/trainers/{$none->id}/invite")->assertStatus(422);
    }

    public function test_changing_email_cancels_old_password_and_invites_new_email(): void
    {
        Notification::fake();
        $t = Trainer::create(['name' => 'أ. خالد', 'email' => 'khaled@example.com']);
        $t->forceFill(['password' => 'Trainer-2026', 'joined_at' => now()])->save();

        $this->admin()->postJson("/admin/api/trainers/{$t->id}", ['n' => 'أ. خالد', 'e' => 'khaled.new@example.com'])->assertOk()->assertJson(['mail' => 'sent']);
        $t->refresh();
        $this->assertNull($t->password);
        $this->assertSame('pending', $t->accountStatus());
        Notification::assertSentTo($t, TrainerInvite::class);
    }

    public function test_save_still_works_when_mail_fails(): void
    {
        config(['mail.default' => 'smtp', 'mail.mailers.smtp.host' => '127.0.0.1', 'mail.mailers.smtp.port' => 1, 'mail.mailers.smtp.timeout' => 1]);
        $this->admin()->postJson('/admin/api/trainers', ['n' => 'أ. منى', 'e' => 'mona@example.com'])->assertOk()->assertJson(['mail' => 'failed']);
        $this->assertDatabaseHas('trainers', ['email' => 'mona@example.com']);
    }

    public function test_forgot_password_sends_link_without_revealing_accounts(): void
    {
        Notification::fake();
        $t = Trainer::create(['name' => 'أ. هدى', 'email' => 'huda@example.com']);
        $t->forceFill(['password' => 'Trainer-2026', 'joined_at' => now()])->save();

        $a = $this->postJson('/trainer/forgot', ['email' => 'huda@example.com'])->assertOk()->json('message');
        $b = $this->postJson('/trainer/forgot', ['email' => 'nobody@example.com'])->assertOk()->json('message');
        $this->assertSame($a, $b);
        Notification::assertSentTo($t, TrainerInvite::class, fn (TrainerInvite $n) => ! $n->invite);
    }

    public function test_invite_email_renders_in_arabic_and_english(): void
    {
        $t = Trainer::create(['name' => 'أ. سلمى', 'email' => 'salma@example.com']);
        $html = (string) (new TrainerInvite('tok123', true))->toMail($t)->render();
        $this->assertStringContainsString('dir="rtl"', $html);
        $this->assertStringContainsString('تعيين كلمة السر', $html);
        $this->assertStringContainsString('/trainer/password/tok123', $html);

        app()->setLocale('en');
        $html = (string) (new TrainerInvite('tok123', true))->toMail($t)->render();
        $this->assertStringContainsString('Set password', $html);
        $this->assertStringContainsString('dir="ltr"', $html);
    }
}
