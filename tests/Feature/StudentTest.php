<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Certificate;
use App\Models\ContactMessage;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\TaskSubmission;
use App\Models\User;
use App\Support\Courses;
use App\Support\Learning;
use Database\Seeders\AcademySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** لوحة الطالب: التقديم على دورة، الموافقة، صفحة الدورة بخطواتها، المهام، والإعدادات */
class StudentTest extends TestCase
{
    use RefreshDatabase;

    private User $student;

    private Course $course;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(AcademySeeder::class);
        $this->student = User::factory()->create(['name' => 'سلمى ناصر', 'email' => 'salma@example.com', 'phone' => '+970 599123456', 'password' => 'Test-Pass-2026']);
        $this->course = Course::visible()->where('status', 'published')->firstOrFail();
    }

    /** دورة فيها وحدة: درس فيديو، مهمة بالنص، ودرس ملف، ومهمة بدون وحدة */
    private function buildCurriculum(): array
    {
        $this->course->modules()->delete();
        $this->course->tasks()->delete();
        $m = $this->course->modules()->create(['title' => 'الوحدة الأولى', 'sort' => 1]);
        $video = $m->lessons()->create(['title' => 'درس الفيديو', 'type' => 'video', 'video_url' => 'https://youtu.be/dQw4w9WgXcQ', 'sort' => 1]);
        $task = $this->course->tasks()->create(['title' => 'مهمة الوحدة', 'course_module_id' => $m->id, 'sort' => 2, 'max_grade' => 20]);
        $file = $m->lessons()->create(['title' => 'ملف التلخيص', 'type' => 'file', 'sort' => 3]);
        $loose = $this->course->tasks()->create(['title' => 'مهمة نهائية', 'max_grade' => 10]);

        return compact('m', 'video', 'task', 'file', 'loose');
    }

    private function receipt(): UploadedFile
    {
        return UploadedFile::fake()->image('إشعار-الدفع.jpg', 600, 800);
    }

    private function enroll(string $status = 'active'): Enrollment
    {
        return Enrollment::create(['user_id' => $this->student->id, 'course_id' => $this->course->id, 'name' => $this->student->name,
            'phone' => $this->student->phone, 'email' => $this->student->email, 'status' => $status, 'approved_at' => $status === 'active' ? now() : null]);
    }

    public function test_new_student_sees_the_light_dashboard_with_courses_to_pick(): void
    {
        $this->actingAs($this->student)->get('/dashboard')->assertOk()
            ->assertSee('خلّينا نبدأ')
            ->assertSee($this->course->title)
            ->assertSee('data-apply="'.$this->course->slug.'"', false)
            ->assertSee('id="v-explore"', false)
            ->assertDontSee('id="v-courses"', false)
            ->assertDontSee('نموذج للعرض');
    }

    public function test_student_applies_from_the_dashboard_and_waits_for_review(): void
    {
        $this->actingAs($this->student);
        Storage::fake('local');
        $this->postJson('/dashboard/apply', ['course' => $this->course->slug])->assertJsonValidationErrors('receipt');
        $this->post('/dashboard/apply', ['course' => $this->course->slug, 'note' => 'بفضّل المسائي', 'receipt' => $this->receipt()], ['Accept' => 'application/json'])->assertOk();
        $this->post('/dashboard/apply', ['course' => $this->course->slug, 'receipt' => $this->receipt()], ['Accept' => 'application/json'])->assertStatus(422)->assertJson(['message' => 'قدّمت على هالدورة من قبل وطلبك قيد المراجعة']);

        $e = Enrollment::firstWhere('user_id', $this->student->id);
        $this->assertSame('pending', $e->status);
        $this->assertSame('+970 599123456', $e->phone);
        $this->assertStringContainsString('بفضّل المسائي', $e->note);

        $this->get('/dashboard')->assertOk()->assertSee('طلبك قيد المراجعة')->assertSee('مع إشعار الدفع')->assertSee('إلغاء الطلب');
        Storage::disk('local')->assertExists($e->receipt);
        // ما بيقدر يفتح الدورة قبل الموافقة
        $this->get('/dashboard/courses/'.$this->course->slug)->assertRedirect('/dashboard');

        $this->postJson("/dashboard/requests/{$e->id}/cancel")->assertOk();
        $this->assertModelMissing($e);
        Storage::disk('local')->assertMissing($e->receipt);
    }

    public function test_enroll_form_does_not_duplicate_requests_for_a_signed_in_student(): void
    {
        $this->enroll('pending');
        $this->actingAs($this->student)->post('/enroll', ['course' => $this->course->slug, 'name' => 'سلمى ناصر', 'phone' => '0599123456', 'receipt' => $this->receipt()], ['Accept' => 'application/json'])->assertStatus(422);
        $this->assertSame(1, Enrollment::count());
    }

    public function test_admin_approval_opens_the_full_dashboard(): void
    {
        Storage::fake('local');
        $this->actingAs($this->student)->post('/dashboard/apply', ['course' => $this->course->slug, 'receipt' => $this->receipt()], ['Accept' => 'application/json'])->assertOk();
        $e = Enrollment::firstWhere('user_id', $this->student->id);

        $this->actingAs(Admin::create(['name' => 'مدير', 'email' => 'a@example.com', 'password' => 'Admin-Pass-2026']), 'admin')
            ->postJson("/admin/api/requests/{$e->id}/approve")->assertOk();
        $this->assertNotNull($e->fresh()->approved_at);

        $this->actingAs($this->student)->get('/dashboard')->assertOk()
            ->assertSee('id="v-courses"', false)->assertSee('id="v-tasks"', false)
            ->assertSee('أهلاً بعودتك يا سلمى')
            ->assertSee('انقبل طلبك بدورة')
            ->assertSee('مدفوعة');
    }

    public function test_course_page_shows_steps_in_the_admin_order(): void
    {
        $c = $this->buildCurriculum();
        $this->enroll();

        $keys = Learning::keys($this->course);
        $this->assertSame(['l'.$c['video']->id, 't'.$c['task']->id, 'l'.$c['file']->id, 't'.$c['loose']->id], $keys);

        $this->actingAs($this->student)->get('/dashboard/courses/'.$this->course->slug)->assertOk()
            ->assertSeeInOrder(['درس الفيديو', 'مهمة الوحدة', 'ملف التلخيص', 'مهام الدورة', 'مهمة نهائية'])
            ->assertSee('youtube-nocookie.com/embed/dQw4w9WgXcQ', false)
            ->assertSee('data-start="l'.$c['video']->id.'"', false);
    }

    public function test_each_lesson_type_shows_what_it_needs_to_the_student(): void
    {
        $c = $this->buildCurriculum();
        $c['m']->lessons()->create(['title' => 'جلسة المختبر', 'type' => 'live', 'starts_at' => '2027-01-12 17:30', 'location' => 'مختبر المهارات', 'video_url' => 'https://meet.google.com/abc-defg-hij', 'sort' => 4]);
        $c['m']->lessons()->create(['title' => 'اختبار قصير', 'type' => 'quiz', 'video_url' => 'https://forms.gle/quiz1', 'description' => 'عشرة أسئلة', 'sort' => 5]);
        $c['m']->lessons()->create(['title' => 'قراءة مهمة', 'type' => 'text', 'description' => "السطر الأول\nالسطر الثاني", 'sort' => 6]);
        $this->enroll();

        $this->actingAs($this->student)->get('/dashboard/courses/'.$this->course->slug)->assertOk()
            ->assertSee('youtube-nocookie.com/embed/dQw4w9WgXcQ', false)
            ->assertSee('مختبر المهارات')->assertSee('ادخل الجلسة')->assertSee('https://meet.google.com/abc-defg-hij', false)
            ->assertSee('ابدأ الاختبار')->assertSee('عشرة أسئلة')
            ->assertSee('السطر الأول<br />', false);
    }

    public function test_free_lessons_open_as_a_preview_on_the_course_page(): void
    {
        $c = $this->buildCurriculum();
        $c['video']->update(['is_free' => true]);
        $c['m']->lessons()->create(['title' => 'درس مقفول', 'type' => 'text', 'description' => 'محتوى سري للمسجلين', 'sort' => 7]);

        $this->get('/courses/'.$this->course->slug)->assertOk();
        $lessons = collect(Courses::find($this->course->slug)['mods'][0][1])->keyBy('t');
        $this->assertSame(['k' => 'embed', 'u' => 'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ?rel=0'], $lessons['درس الفيديو']['pv']);
        $this->assertSame(['t' => 'درس مقفول', 'ty' => 'text', 'du' => '', 'free' => 0], $lessons['درس مقفول']); // المحتوى ما بيطلع للزائر
    }

    public function test_admin_reorders_lessons_and_tasks_together(): void
    {
        $c = $this->buildCurriculum();
        $this->actingAs(Admin::create(['name' => 'مدير', 'email' => 'a@example.com', 'password' => 'Admin-Pass-2026']), 'admin')
            ->postJson("/admin/api/modules/{$c['m']->id}/lessons/order", ['ids' => ['l'.$c['file']->id, 't'.$c['task']->id, 'l'.$c['video']->id]])->assertOk()
            ->assertJsonPath("curriculum.{$this->course->slug}.curr.0.les.1.8", 't');

        $this->assertSame(['l'.$c['file']->id, 't'.$c['task']->id, 'l'.$c['video']->id, 't'.$c['loose']->id], Learning::keys($this->course->fresh()));

        // نقل المهمة النهائية لداخل الوحدة: بتصير آخر خطوة فيها
        $this->post("/admin/api/tasks/{$c['loose']->id}", ['t' => 'مهمة نهائية', 'm' => $c['m']->id], ['Accept' => 'application/json'])->assertOk();
        $this->assertSame($c['m']->id, $c['loose']->fresh()->course_module_id);
        $this->assertSame('t'.$c['loose']->id, last(Learning::keys($this->course->fresh())));
    }

    public function test_student_completes_steps_submits_tasks_and_sees_the_grade(): void
    {
        Storage::fake('local');
        $c = $this->buildCurriculum();
        $e = $this->enroll();
        $slug = $this->course->slug;
        $this->actingAs($this->student);

        $this->postJson("/dashboard/courses/{$slug}/steps/l{$c['video']->id}", ['done' => true])->assertOk()->assertJson(['progress' => 25]);
        $this->postJson("/dashboard/courses/{$slug}/steps/l{$c['file']->id}", ['done' => true])->assertOk()->assertJson(['progress' => 50]);
        $this->postJson("/dashboard/courses/{$slug}/steps/l{$c['file']->id}", ['done' => false])->assertOk()->assertJson(['progress' => 25]);
        $this->postJson("/dashboard/courses/{$slug}/steps/l99999", ['done' => true])->assertNotFound();
        $this->assertSame('l'.$c['file']->id, $e->fresh()->last_step);

        // تسليم فاضي مرفوض، وبعدين نص وملف
        $this->postJson("/dashboard/courses/{$slug}/tasks/{$c['task']->id}", [])->assertStatus(422);
        $this->post("/dashboard/courses/{$slug}/tasks/{$c['task']->id}", ['body' => 'إجابتي', 'file' => UploadedFile::fake()->create('حل.pdf', 50)], ['Accept' => 'application/json'])
            ->assertOk()->assertJson(['progress' => 50]);
        $sub = TaskSubmission::firstOrFail();
        Storage::disk('local')->assertExists($sub->file);
        $this->get("/dashboard/submissions/{$sub->id}/file")->assertOk();

        $this->postJson("/dashboard/courses/{$slug}/steps/l{$c['file']->id}", ['done' => true])->assertOk();
        $this->postJson("/dashboard/courses/{$slug}/tasks/{$c['loose']->id}", ['body' => 'خلصت'])->assertOk()->assertJson(['progress' => 100]);
        $this->assertNotNull($e->fresh()->completed_at);
        $this->assertSame(100, $e->fresh()->progress);

        // الأدمن بيشوف التسليم وبيصحّحه، والطالب بيشوف علامته
        $admin = Admin::create(['name' => 'مدير', 'email' => 'a@example.com', 'password' => 'Admin-Pass-2026']);
        $this->actingAs($admin, 'admin')->postJson("/admin/api/submissions/{$sub->id}/grade", ['grade' => 25])->assertStatus(422);
        $this->actingAs($admin, 'admin')->postJson("/admin/api/submissions/{$sub->id}/grade", ['grade' => 18, 'feedback' => 'شغل ممتاز'])->assertOk()
            ->assertJsonPath("curriculum.{$slug}.tasks.0.sub", 1);
        $this->get("/admin/submissions/{$sub->id}/file")->assertOk();

        $this->actingAs($this->student)->postJson("/dashboard/courses/{$slug}/tasks/{$c['task']->id}", ['body' => 'تعديل'])->assertStatus(422); // انصححت
        $this->get('/dashboard')->assertOk()->assertSee('18/20')->assertSee('شغل ممتاز')->assertSee('نزلت علامة');
        $this->get("/dashboard/courses/{$slug}")->assertOk()->assertSee('علامتك');
    }

    public function test_other_students_cannot_reach_a_course_or_files(): void
    {
        Storage::fake('local');
        $c = $this->buildCurriculum();
        $this->enroll();
        $this->actingAs($this->student)->post("/dashboard/courses/{$this->course->slug}/tasks/{$c['task']->id}", ['file' => UploadedFile::fake()->create('a.pdf', 5)], ['Accept' => 'application/json'])->assertOk();
        $sub = TaskSubmission::firstOrFail();

        $other = User::factory()->create();
        $this->actingAs($other)->get("/dashboard/courses/{$this->course->slug}")->assertRedirect('/dashboard');
        $this->postJson("/dashboard/courses/{$this->course->slug}/steps/l{$c['video']->id}", ['done' => true])->assertForbidden();
        $this->get("/dashboard/submissions/{$sub->id}/file")->assertNotFound();
    }

    public function test_adding_a_step_updates_progress(): void
    {
        $c = $this->buildCurriculum();
        $e = $this->enroll();
        $this->actingAs($this->student)->postJson("/dashboard/courses/{$this->course->slug}/steps/l{$c['video']->id}", ['done' => true])->assertJson(['progress' => 25]);

        $this->actingAs(Admin::create(['name' => 'مدير', 'email' => 'a@example.com', 'password' => 'Admin-Pass-2026']), 'admin')
            ->post("/admin/api/modules/{$c['m']->id}/lessons", ['t' => 'درس جديد', 'ty' => 'text', 'd' => 'نص الدرس'], ['Accept' => 'application/json'])->assertOk();
        $this->assertSame(20, $e->fresh()->progress);
    }

    public function test_support_profile_and_password(): void
    {
        $this->actingAs($this->student);
        $this->postJson('/dashboard/support', ['topic' => 'سؤال عن درس', 'body' => 'قصير'])->assertJsonValidationErrors('body');
        $this->postJson('/dashboard/support', ['topic' => 'سؤال عن درس', 'course' => 'BLS', 'body' => 'متى بتنزل دروس الوحدة الثانية؟'])->assertOk();
        $msg = ContactMessage::firstOrFail();
        $this->assertSame($this->student->id, $msg->user_id);
        $this->assertSame('طالب', $msg->source);
        $msg->update(['reply' => 'الأسبوع الجاي', 'replied_at' => now()]);
        $this->get('/dashboard')->assertSee('الأسبوع الجاي')->assertSee('ردّينا على رسالتك');

        $other = User::factory()->create(['email' => 'taken@example.com']);
        $this->putJson('/dashboard/profile', ['name' => 'سلمى ناصر', 'email' => $other->email, 'phone' => '0599000000'])->assertJsonValidationErrors('email');
        $this->putJson('/dashboard/profile', ['name' => 'سلمى أحمد ناصر', 'email' => 'salma2@example.com', 'phone' => '0599000000', 'country' => 'فلسطين'])->assertOk();
        $this->assertSame('salma2@example.com', $this->student->fresh()->email);

        $this->putJson('/dashboard/password', ['current' => 'wrong', 'password' => 'New-Pass-2027', 'password_confirmation' => 'New-Pass-2027'])->assertJsonValidationErrors('current');
        $this->putJson('/dashboard/password', ['current' => 'Test-Pass-2026', 'password' => 'New-Pass-2027', 'password_confirmation' => 'New-Pass-2027'])->assertOk();
        $this->assertTrue(\Hash::check('New-Pass-2027', $this->student->fresh()->password));

        $this->postJson('/dashboard/notifications/seen')->assertOk();
        $this->assertNotNull($this->student->fresh()->notes_seen_at);
    }

    public function test_certificate_page_is_only_for_its_owner_once_issued(): void
    {
        $e = $this->enroll('graduated');
        $cert = Certificate::create(['enrollment_id' => $e->id, 'course_id' => $this->course->id, 'student_name' => 'سلمى ناصر']);
        $this->actingAs($this->student)->get("/dashboard/certificates/{$cert->id}")->assertNotFound();
        $this->get('/dashboard')->assertSee('قيد الإصدار');

        $cert->issue();
        $this->get("/dashboard/certificates/{$cert->id}")->assertOk()->assertSee('سلمى ناصر')->assertSee($cert->fresh()->number);
        $this->actingAs(User::factory()->create())->get("/dashboard/certificates/{$cert->id}")->assertNotFound();
    }

    public function test_inner_pages_have_no_banner_but_home_keeps_its_hero(): void
    {
        foreach (['/courses', '/courses/'.$this->course->slug, '/enroll', '/contact', '/terms', '/privacy'] as $url) {
            $this->get($url)->assertOk()->assertSee('ph-plain', false)->assertDontSee('ph-wave', false);
        }
        $this->get('/enroll')->assertSee('ارفع صورة إشعار الدفع');
        $this->get('/')->assertOk()->assertDontSee('ph-plain', false);
    }

    public function test_guest_enrollment_creates_an_account_that_must_set_a_password(): void
    {
        Storage::fake('local');
        $form = ['course' => $this->course->slug, 'name' => 'رامي حسن', 'phone' => '+970 599000111', 'receipt' => $this->receipt()];
        $this->post('/enroll', $form, ['Accept' => 'application/json'])->assertJsonValidationErrors('email');
        // بريد إله حساب: لازم يسجّل دخول
        $this->post('/enroll', $form + ['email' => 'salma@example.com'], ['Accept' => 'application/json'])->assertJsonValidationErrors('email');
        $this->assertGuest();

        $this->post('/enroll', $form + ['email' => 'rami@example.com'], ['Accept' => 'application/json'])
            ->assertOk()->assertJson(['redirect' => route('dashboard'), 'account' => true]);
        $rami = User::firstWhere('email', 'rami@example.com');
        $this->assertTrue($rami->must_set_password);
        $this->assertAuthenticatedAs($rami);
        $this->assertSame('pending', $rami->enrollments()->first()->status);

        $this->get('/dashboard')->assertOk()->assertSee('id="pwSet"', false)->assertSee('طلبك قيد المراجعة');
        $this->postJson('/dashboard/password/set', ['password' => 'short', 'password_confirmation' => 'short'])->assertJsonValidationErrors('password');
        $this->postJson('/dashboard/password/set', ['password' => 'Rami-Pass-2026', 'password_confirmation' => 'Rami-Pass-2026'])->assertOk();
        $this->assertFalse($rami->fresh()->must_set_password);
        $this->get('/dashboard')->assertDontSee('id="pwSet"', false);
        $this->postJson('/dashboard/password/set', ['password' => 'Rami-Pass-2027', 'password_confirmation' => 'Rami-Pass-2027'])->assertForbidden();

        $this->post('/logout');
        $this->postJson('/login', ['email' => 'rami@example.com', 'password' => 'Rami-Pass-2026'])->assertOk();
    }

    public function test_register_page_has_the_welcome_modal(): void
    {
        $this->get('/register')->assertOk()->assertSee('id="rmdl"', false)->assertSee('ادخل لوحتك');
    }
}
