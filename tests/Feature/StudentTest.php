<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Certificate;
use App\Models\ContactMessage;
use App\Models\Course;
use App\Models\CourseTask;
use App\Models\Enrollment;
use App\Models\TaskSubmission;
use App\Models\User;
use App\Support\AdminData;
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
        $loose = $this->course->tasks()->create(['title' => 'مهمة نهائية', 'max_grade' => 10, 'submission_type' => 'text']);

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

        // بطاقة «طلبات التسجيل» انشالت، والإشعار بيظهر بقسم المدفوعات مع حالته
        $this->get('/dashboard')->assertOk()->assertSee('طلبك قيد المراجعة')->assertDontSee('class="card reqs"', false)
            ->assertSee('id="v-payments"', false)->assertSee('إشعارات الدفع اللي بعتها')->assertSee('قيد المراجعة')
            ->assertSee(route('dashboard.receipt', $e), false)->assertSee('data-cancel="'.$e->id.'"', false);
        Storage::disk('local')->assertExists($e->receipt);
        $this->get(route('dashboard.receipt', $e))->assertOk();
        // طالب ثاني ما بيشوف إشعار غيره
        $this->actingAs(User::factory()->create())->get(route('dashboard.receipt', $e))->assertNotFound();
        $this->actingAs($this->student);
        // ما بيقدر يفتح الدورة قبل الموافقة
        $this->get('/dashboard/courses/'.$this->course->slug)->assertRedirect('/dashboard');

        $this->postJson("/dashboard/requests/{$e->id}/cancel")->assertOk();
        $this->assertModelMissing($e);
        Storage::disk('local')->assertMissing($e->receipt);
    }

    public function test_rejected_receipt_shows_as_rejected_in_payments(): void
    {
        Storage::fake('local');
        $this->actingAs($this->student)->post('/dashboard/apply', ['course' => $this->course->slug, 'receipt' => $this->receipt()], ['Accept' => 'application/json'])->assertOk();
        $e = Enrollment::firstWhere('user_id', $this->student->id);
        $this->actingAs(Admin::create(['name' => 'مدير', 'email' => 'a@example.com', 'password' => 'Admin-Pass-2026']), 'admin')
            ->postJson("/admin/api/requests/{$e->id}/reject")->assertOk();

        $this->actingAs($this->student)->get('/dashboard')->assertOk()->assertSee('مرفوض')->assertSee('ما انقبل الطلب')->assertDontSee('data-cancel="'.$e->id.'"', false);
    }

    public function test_validation_messages_are_arabic_and_arabic_digits_are_accepted(): void
    {
        $this->actingAs($this->student);
        $r = $this->putJson('/dashboard/profile', ['name' => 'سلمى ناصر', 'email' => 'salma@example.com', 'phone' => '٠٥٩٩١٢٣٤٥٦', 'country' => 'فلسطين'])->assertOk();
        $this->assertSame('0599123456', $this->student->fresh()->phone);

        $admin = Admin::create(['name' => 'مدير', 'email' => 'a@example.com', 'password' => 'Admin-Pass-2026']);
        $res = $this->actingAs($admin, 'admin')->postJson('/admin/api/courses', ['t' => '', 'price' => 'abc'])->assertStatus(422);
        $this->assertSame('عبّي العنوان.', $res->json('errors.t.0'));
        $this->assertSame('السعر لازم يكون رقم صحيح.', $res->json('errors.price.0'));
        $this->assertStringNotContainsString('more', $res->json('message'));
        // السعر بالأرقام العربية بينقبل
        $this->postJson('/admin/api/courses', ['t' => 'دورة بالأرقام العربية', 'price' => '٣٥٠'])->assertOk();
        $this->assertSame(350, Course::where('title', 'دورة بالأرقام العربية')->value('price'));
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
            ->assertSee('مدفوعة')
            ->assertSee('تأكّد الدفع');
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

    public function test_quiz_is_built_in_admin_taken_inside_and_auto_graded(): void
    {
        $c = $this->buildCurriculum();
        $admin = Admin::create(['name' => 'مدير', 'email' => 'a@example.com', 'password' => 'Admin-Pass-2026']);
        $slug = $this->course->slug;
        $h = ['Accept' => 'application/json'];
        $qs = [
            ['type' => 'single', 'text' => 'كم ضغطة بالدقيقة؟', 'options' => ['60', '100 إلى 120', '200'], 'correct' => [1], 'points' => 2],
            ['type' => 'multi', 'text' => 'شو من هدول من سلسلة البقاء؟', 'options' => ['الاتصال بالإسعاف', 'الإنعاش المبكر', 'النوم'], 'correct' => [0, 1], 'points' => 3],
            ['type' => 'tf', 'text' => 'جهاز AED بيستخدمه أي حدا', 'correct' => [0], 'points' => 1],
        ];

        // سؤال بدون إجابة صحيحة مرفوض، وما بينضاف إشي
        $bad = [['type' => 'single', 'text' => 'سؤال', 'options' => ['أ', 'ب'], 'correct' => []]];
        $this->actingAs($admin, 'admin')->post("/admin/api/courses/{$slug}/tasks", ['t' => 'اختبار', 'how' => 'quiz', 'pos' => 'l'.$c['video']->id, 'qs' => json_encode($bad)], $h)
            ->assertStatus(422)->assertJsonValidationErrors('qs');
        $this->assertSame(0, CourseTask::where('title', 'اختبار')->count());

        // اختبار بعد درس الفيديو مباشرة، بوقت 10 دقائق
        $this->actingAs($admin, 'admin')->post("/admin/api/courses/{$slug}/tasks", ['t' => 'اختبار الإنعاش', 'how' => 'quiz', 'tl' => 10, 'sa' => '1', 'pos' => 'l'.$c['video']->id, 'qs' => json_encode($qs)], $h)->assertOk();
        $quiz = CourseTask::firstWhere('title', 'اختبار الإنعاش');
        $this->assertSame([6, $c['video']->id, $c['m']->id, 3, 10], [$quiz->max_grade, $quiz->lesson_id, $quiz->course_module_id, $quiz->questions()->count(), $quiz->time_limit]);
        $order = collect(Learning::outline($this->course->fresh())[0]['steps'])->pluck('key')->all();
        $this->assertSame(['l'.$c['video']->id, 't'.$quiz->id], array_slice($order, 0, 2));

        $e = $this->enroll();
        $this->actingAs($this->student);
        $this->get("/dashboard/courses/{$slug}")->assertOk()->assertSee('ابدأ الاختبار')->assertDontSee('100 إلى 120'); // الأسئلة بتظهر بعد البداية
        $this->postJson("/dashboard/courses/{$slug}/tasks/{$quiz->id}", ['a' => []])->assertStatus(422); // لازم يبدأ أول
        $this->postJson("/dashboard/courses/{$slug}/tasks/{$quiz->id}/start")->assertOk();
        $this->get("/dashboard/courses/{$slug}")->assertSee('100 إلى 120')->assertSee('data-deadline', false);

        [$q1, $q2, $q3] = $quiz->questions;
        $this->postJson("/dashboard/courses/{$slug}/tasks/{$quiz->id}", ['a' => [$q1->id => '1', $q2->id => ['0'], $q3->id => '0']])
            ->assertOk()->assertJson(['score' => 3, 'max' => 6, 'manual' => false]);
        $sub = TaskSubmission::where('course_task_id', $quiz->id)->first();
        $this->assertSame([3, 3], [$sub->grade, $sub->auto_score]);
        $this->assertNotNull($sub->graded_at);
        $this->postJson("/dashboard/courses/{$slug}/tasks/{$quiz->id}", ['a' => []])->assertStatus(422); // مرة وحدة
        $this->get("/dashboard/courses/{$slug}")->assertSee('علامتك: <span class="en">3</span>', false)->assertSee('الصح:');

        // إجابة قصيرة: بتستنى تصحيح المدرّب، وهو بيشوف الإجابات
        $this->actingAs($admin, 'admin')->post("/admin/api/tasks/{$quiz->id}", ['t' => 'اختبار الإنعاش', 'how' => 'quiz', 'pos' => 'l'.$c['video']->id,
            'qs' => json_encode([...array_map(fn ($q, $x) => $x + ['id' => $q->id], $quiz->questions->all(), $qs), ['type' => 'short', 'text' => 'اشرح وضعية الإفاقة', 'correct' => ['على الجنب'], 'points' => 4]])], $h)->assertOk();
        $this->assertSame(10, $quiz->fresh()->max_grade);
        $this->assertSame($q1->id, $quiz->fresh()->questions->first()->id); // نفس الأسئلة القديمة
        $sub->delete();
        $this->actingAs($this->student)->postJson("/dashboard/courses/{$slug}/tasks/{$quiz->id}/start")->assertOk();
        $q4 = $quiz->fresh()->questions->last();
        $this->postJson("/dashboard/courses/{$slug}/tasks/{$quiz->id}", ['a' => [$q1->id => '1', $q2->id => ['0', '1'], $q3->id => '1', $q4->id => 'على جنبه']])
            ->assertOk()->assertJson(['score' => 5, 'manual' => true]);
        $sub = TaskSubmission::where('course_task_id', $quiz->id)->first();
        $this->assertNull($sub->graded_at);
        $boot = AdminData::boot();
        $row = collect($boot['curriculum'][$slug]['tasks'])->firstWhere('id', $quiz->id);
        $qa = $row['subs'][0]['qa'];
        $this->assertSame([true, true, false, null], array_column($qa, 'ok'));
        $this->assertSame('على جنبه', $qa[3]['given']);
        $this->actingAs($admin, 'admin')->postJson("/admin/api/submissions/{$sub->id}/grade", ['grade' => 8])->assertOk();
        $this->assertSame(8, $sub->fresh()->grade);
    }

    public function test_task_kinds_need_the_right_submission(): void
    {
        $c = $this->buildCurriculum();
        $slug = $this->course->slug;
        $video = $this->course->tasks()->create(['title' => 'صوّر الضغطات', 'submission_type' => 'video', 'course_module_id' => $c['m']->id, 'sort' => 9]);
        $link = $this->course->tasks()->create(['title' => 'شارك العرض', 'submission_type' => 'link', 'course_module_id' => $c['m']->id, 'sort' => 10]);
        $text = $this->course->tasks()->create(['title' => 'اكتب تقرير', 'submission_type' => 'text', 'course_module_id' => $c['m']->id, 'sort' => 11]);
        $this->enroll();
        $this->actingAs($this->student);
        $h = ['Accept' => 'application/json'];
        $this->postJson("/dashboard/courses/{$slug}/tasks/{$video->id}", ['body' => 'شوف'])->assertStatus(422)->assertJsonValidationErrors('file');
        $this->post("/dashboard/courses/{$slug}/tasks/{$video->id}", ['file' => UploadedFile::fake()->create('a.pdf', 5, 'application/pdf')], $h)->assertStatus(422);
        $this->postJson("/dashboard/courses/{$slug}/tasks/{$video->id}", ['link' => 'https://youtu.be/dQw4w9WgXcQ'])->assertOk();
        $this->post("/dashboard/courses/{$slug}/tasks/{$c['task']->id}", ['file' => UploadedFile::fake()->create('clip.mp4', 100, 'video/mp4')], $h)->assertOk();
        $this->postJson("/dashboard/courses/{$slug}/tasks/{$link->id}", ['link' => 'مش رابط'])->assertStatus(422);
        $this->postJson("/dashboard/courses/{$slug}/tasks/{$link->id}", ['link' => 'https://drive.google.com/x'])->assertOk();
        $this->postJson("/dashboard/courses/{$slug}/tasks/{$text->id}", ['link' => 'https://x.com'])->assertStatus(422)->assertJsonValidationErrors('body');
        $this->postJson("/dashboard/courses/{$slug}/tasks/{$text->id}", ['body' => 'التقرير'])->assertOk();
        $this->assertSame('https://drive.google.com/x', TaskSubmission::firstWhere('course_task_id', $link->id)->link);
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
        $this->get('/enroll')->assertSee('صورة إشعار الدفع');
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

    public function test_site_marks_courses_the_student_already_applied_to(): void
    {
        $this->enroll('pending');
        $slug = $this->course->slug;

        $this->actingAs($this->student)->get('/courses/'.$slug)->assertOk()->assertSee('mine: {"'.$slug.'":"pending"}', false);
        $this->get('/dashboard')->assertSee('تم التقديم · بانتظار الموافقة');

        // التقديم مرة ثانية على نفس الدورة ممنوع، من الموقع ومن اللوحة
        $this->postJson('/enroll', ['course' => $slug, 'name' => 'سلمى ناصر', 'phone' => '+970 599123456', 'receipt' => $this->receipt()])->assertStatus(422);
        $this->postJson('/dashboard/apply', ['course' => $slug, 'receipt' => $this->receipt()])->assertStatus(422);
        $this->assertSame(1, Enrollment::where('user_id', $this->student->id)->where('course_id', $this->course->id)->count());
    }

    public function test_guest_has_no_applied_courses(): void
    {
        $this->get('/courses/'.$this->course->slug)->assertOk()->assertSee('mine: {}', false);
    }

    public function test_dashboard_has_a_back_to_home_button(): void
    {
        $this->enroll('pending');
        $this->actingAs($this->student)->get('/dashboard')->assertOk()
            ->assertSee('id="vback" href="#overview"', false)->assertSee('رجوع للرئيسية');
    }
}
