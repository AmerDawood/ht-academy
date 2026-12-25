<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Course;
use App\Models\CourseFile;
use App\Models\CourseTask;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Payment;
use App\Models\TaskSubmission;
use App\Models\Trainer;
use App\Models\User;
use Database\Seeders\AcademySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** لوحة المدرّب: بيدير محتوى دوراته هو وبيصحّح تسليمات طلابه، وما بيوصل لدورات غيره ولا للوحة الإدارة أو الطالب */
class TrainerDashboardTest extends TestCase
{
    use RefreshDatabase;

    private Trainer $me;

    private Trainer $other;

    private Course $mine;

    private Course $theirs;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(AcademySeeder::class);
        $this->me = Trainer::create(['name' => 'أ. ليلى', 'email' => 'laila@example.com']);
        $this->me->forceFill(['password' => 'Trainer-Pass-2026', 'joined_at' => now()])->save();
        $this->other = Trainer::create(['name' => 'أ. سامر', 'email' => 'samer@example.com']);
        [$a, $b] = Course::orderBy('id')->take(2)->get()->all();
        $a->update(['trainer_id' => $this->me->id]);
        $b->update(['trainer_id' => $this->other->id]);
        $this->mine = $a->fresh();
        $this->theirs = $b->fresh();
    }

    private function asTrainer(): static
    {
        return $this->actingAs($this->me, 'trainer');
    }

    private function tj(string $method, string $uri, array $data = [])
    {
        return $this->asTrainer()->json($method, $uri, $data);
    }

    public function test_dashboard_shows_only_own_courses_and_no_admin_sections(): void
    {
        $r = $this->asTrainer()->get('/trainer')->assertOk()
            ->assertSee('data-role="trainer"', false)
            ->assertSee('id="v-course"', false)->assertSee('id="v-grading"', false)->assertSee('id="v-students"', false)
            ->assertDontSee('id="v-payments"', false)->assertDontSee('id="v-content"', false)->assertDontSee('id="v-settings"', false);

        $boot = $r->viewData('boot');
        $this->assertSame('trainer', $boot['role']);
        $this->assertSame([$this->mine->slug], array_column($boot['courses'], 'id'));
        $this->assertSame([$this->mine->slug], array_keys($boot['curriculum']));
        $this->assertSame([], $boot['payments']);
        $this->assertStringEndsWith('/trainer/api', $boot['api']);
    }

    public function test_trainer_builds_course_content(): void
    {
        Storage::fake('public');
        $slug = $this->mine->slug;

        $this->tj('POST', "/trainer/api/courses/{$slug}/modules", ['t' => 'وحدة المدرّب'])->assertOk();
        $module = $this->mine->modules()->where('title', 'وحدة المدرّب')->firstOrFail();

        $this->asTrainer()->post("/trainer/api/modules/{$module->id}/lessons", ['t' => 'فيديو الدرس', 'ty' => 'video', 'url' => 'https://youtu.be/dQw4w9WgXcQ', 'du' => '08:00'], ['Accept' => 'application/json'])->assertOk();
        $this->asTrainer()->post("/trainer/api/modules/{$module->id}/lessons", ['t' => 'ملف', 'ty' => 'file', 'file' => UploadedFile::fake()->create('شرح.pdf', 50)], ['Accept' => 'application/json'])->assertOk();
        $lesson = $module->lessons()->where('title', 'فيديو الدرس')->firstOrFail();
        $this->assertSame('https://youtu.be/dQw4w9WgXcQ', $lesson->video_url);

        $this->asTrainer()->post("/trainer/api/lessons/{$lesson->id}", ['t' => 'فيديو معدّل', 'ty' => 'video', 'url' => 'https://youtu.be/dQw4w9WgXcQ'], ['Accept' => 'application/json'])->assertOk();
        $this->assertSame('فيديو معدّل', $lesson->fresh()->title);

        // اختبار جوّا المنصة بعد الدرس
        $qs = json_encode([['type' => 'single', 'text' => 'كم ضغطة بالدقيقة؟', 'options' => ['60', '110'], 'correct' => [1], 'points' => 2]]);
        $j = $this->asTrainer()->post("/trainer/api/courses/{$slug}/tasks", ['t' => 'اختبار قصير', 'how' => 'quiz', 'pos' => 'l'.$lesson->id, 'qs' => $qs], ['Accept' => 'application/json'])->assertOk()->json();
        $task = CourseTask::where('title', 'اختبار قصير')->firstOrFail();
        $this->assertSame($lesson->id, $task->lesson_id);
        $this->assertSame(2, $task->max_grade);
        $this->assertSame('trainer', $j['role']);

        $this->asTrainer()->post("/trainer/api/courses/{$slug}/files", ['files' => [UploadedFile::fake()->create('دليل.pdf', 80)]], ['Accept' => 'application/json'])->assertOk();
        $file = $this->mine->files()->firstOrFail();

        $this->tj('POST', "/trainer/api/modules/{$module->id}/lessons/order", ['ids' => ['t'.$task->id, 'l'.$lesson->id]])->assertOk();
        $this->assertLessThan($lesson->fresh()->sort, $task->fresh()->sort);

        $this->tj('DELETE', "/trainer/api/files/{$file->id}")->assertOk();
        $this->tj('DELETE', "/trainer/api/tasks/{$task->id}")->assertOk();
        $this->tj('DELETE', "/trainer/api/lessons/{$lesson->id}")->assertOk();
        $this->tj('DELETE', "/trainer/api/modules/{$module->id}")->assertOk();
        $this->assertDatabaseMissing('course_modules', ['id' => $module->id]);
    }

    public function test_trainer_edits_description_but_not_admin_settings(): void
    {
        $before = $this->mine->only(['title', 'price', 'status', 'trainer_id', 'featured_rank', 'hours']);
        $this->tj('PUT', "/trainer/api/courses/{$this->mine->slug}", [
            'd' => 'وصف من المدرّب', 'learn' => "أولًا\nثانيًا", 'who' => 'الممرضين', 'req' => 'لا شيء',
            't' => 'اسم ثاني', 'price' => 1, 'st' => 'draft', 'tr' => 't'.$this->other->id, 'hot' => true, 'hours' => 99,
        ])->assertOk();

        $c = $this->mine->fresh();
        $this->assertSame('وصف من المدرّب', $c->description);
        $this->assertSame(['أولًا', 'ثانيًا'], $c->learn);
        $this->assertSame(['الممرضين'], $c->audience);
        $this->assertSame($before, $c->only(array_keys($before)));
    }

    public function test_trainer_grades_own_students_and_sees_them_without_payments(): void
    {
        $e = Enrollment::create(['name' => 'طالب المدرّب', 'phone' => '0599000000', 'course_id' => $this->mine->id, 'status' => 'active']);
        Payment::create(['enrollment_id' => $e->id, 'course_id' => $this->mine->id, 'payer_name' => $e->name, 'amount' => 100, 'status' => 'late']);
        $task = $this->mine->tasks()->create(['title' => 'واجب', 'max_grade' => 10, 'submission_type' => 'text']);
        $sub = TaskSubmission::create(['enrollment_id' => $e->id, 'course_task_id' => $task->id, 'body' => 'إجابتي', 'submitted_at' => now()]);

        $boot = $this->asTrainer()->get('/trainer')->assertOk()->viewData('boot');
        $row = collect($boot['students'])->firstWhere('eid', $e->id);
        $this->assertSame('طالب المدرّب', $row['n']);
        $this->assertNull($row['pay']);
        $this->assertSame(1, $row['wait']);
        $this->assertSame(1, $boot['stats']['toGrade']);
        $this->assertSame('grading', $boot['notes'][0][3]);

        $this->tj('POST', "/trainer/api/submissions/{$sub->id}/grade", ['grade' => 8, 'feedback' => 'ممتاز'])->assertOk();
        $this->assertSame(8, $sub->fresh()->grade);
        $this->assertNotNull($sub->fresh()->graded_at);

        $this->tj('POST', "/trainer/api/submissions/{$sub->id}/grade", ['grade' => 11])->assertStatus(422);
    }

    public function test_trainer_cannot_touch_other_trainers_courses(): void
    {
        Storage::fake('public');
        $c = $this->theirs;
        $module = $c->modules()->create(['title' => 'وحدة غيري', 'sort' => 1]);
        $lesson = $module->lessons()->create(['title' => 'درس غيري', 'type' => 'text', 'description' => 'نص', 'sort' => 1]);
        $task = $c->tasks()->create(['title' => 'مهمة غيري', 'max_grade' => 10, 'submission_type' => 'text']);
        $file = CourseFile::create(['course_id' => $c->id, 'name' => 'ملف', 'path' => 'uploads/files/x.pdf', 'ext' => 'pdf', 'size' => 10]);
        $e = Enrollment::create(['name' => 'طالب غيري', 'phone' => '0599111111', 'course_id' => $c->id, 'status' => 'active']);
        $sub = TaskSubmission::create(['enrollment_id' => $e->id, 'course_task_id' => $task->id, 'body' => 'x', 'file' => 'subs/x.pdf', 'submitted_at' => now()]);

        $calls = [
            ['PUT', "/trainer/api/courses/{$c->slug}", ['d' => 'تخريب']],
            ['POST', "/trainer/api/courses/{$c->slug}/modules", ['t' => 'وحدة']],
            ['POST', "/trainer/api/courses/{$c->slug}/modules/order", ['ids' => [$module->id]]],
            ['POST', "/trainer/api/courses/{$c->slug}/tasks", ['t' => 'مهمة']],
            ['POST', "/trainer/api/courses/{$c->slug}/files", ['files' => [UploadedFile::fake()->create('a.pdf', 1)]]],
            ['PUT', "/trainer/api/modules/{$module->id}", ['t' => 'تخريب']],
            ['DELETE', "/trainer/api/modules/{$module->id}"],
            ['POST', "/trainer/api/modules/{$module->id}/lessons", ['t' => 'درس', 'ty' => 'text', 'd' => 'نص']],
            ['POST', "/trainer/api/modules/{$module->id}/lessons/order", ['ids' => ['l'.$lesson->id]]],
            ['POST', "/trainer/api/lessons/{$lesson->id}", ['t' => 'تخريب', 'ty' => 'text', 'd' => 'نص']],
            ['DELETE', "/trainer/api/lessons/{$lesson->id}"],
            ['POST', "/trainer/api/tasks/{$task->id}", ['t' => 'تخريب']],
            ['DELETE', "/trainer/api/tasks/{$task->id}"],
            ['DELETE', "/trainer/api/files/{$file->id}"],
            ['POST', "/trainer/api/submissions/{$sub->id}/grade", ['grade' => 5]],
            ['GET', "/trainer/submissions/{$sub->id}/file"],
        ];
        foreach ($calls as $call) {
            $this->tj($call[0], $call[1], $call[2] ?? [])->assertNotFound();
        }

        $this->assertSame('وحدة غيري', $module->fresh()->title);
        $this->assertSame('درس غيري', $lesson->fresh()->title);
        $this->assertNotNull($task->fresh());
        $this->assertNotNull($file->fresh());
        $this->assertNull($sub->fresh()->grade);
        $this->assertNotSame('تخريب', $c->fresh()->description);
        // ولا خيار ينقل درس لوحدة دورة ثانية
        $myModule = $this->mine->modules()->create(['title' => 'وحدتي', 'sort' => 9]);
        $myLesson = $myModule->lessons()->create(['title' => 'درسي', 'type' => 'text', 'description' => 'نص', 'sort' => 1]);
        $this->tj('POST', "/trainer/api/lessons/{$myLesson->id}", ['t' => 'درسي', 'ty' => 'text', 'd' => 'نص', 'm' => $module->id])->assertOk();
        $this->assertSame($myModule->id, $myLesson->fresh()->course_module_id);
    }

    public function test_trainer_cannot_reach_admin_or_student_areas(): void
    {
        // دخول حقيقي من صفحة دخول المدرّب (مش actingAs) عشان نفحص الحراسة زي ما بتصير بالمتصفح
        $this->postJson('/trainer/login', ['email' => 'laila@example.com', 'password' => 'Trainer-Pass-2026'])->assertOk();
        $this->assertAuthenticatedAs($this->me, 'trainer');
        $this->get('/trainer')->assertOk();
        // بالسيرفر كل طلب بيبدأ بالحارس الافتراضي (web). بالاختبار التطبيق واحد، فبنرجّعه بعد طلب /trainer
        $this->app['auth']->shouldUse('web');

        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->postJson('/admin/api/courses', ['t' => 'دورة'])->assertUnauthorized();
        $this->putJson("/admin/api/courses/{$this->mine->slug}", ['price' => 1])->assertUnauthorized();
        $this->postJson('/admin/api/requests/1/approve')->assertUnauthorized();
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->assertSame(Course::count(), Course::where('price', '!=', 1)->count());
        $this->postJson('/trainer/logout');

        // والعكس: الطالب والإدارة ما بيدخلوا لوحة المدرّب بحساباتهم
        $user = User::create(['name' => 'طالب', 'email' => 'st@example.com', 'phone' => '0599222222', 'password' => 'Student-Pass-2026']);
        $this->actingAs($user, 'web')->get('/trainer')->assertRedirect(route('trainer.login'));
        $this->putJson("/trainer/api/courses/{$this->mine->slug}", ['d' => 'x'])->assertUnauthorized();
        $admin = Admin::create(['name' => 'مدير', 'email' => 'admin@example.com', 'password' => 'Admin-Pass-2026']);
        $this->actingAs($admin, 'admin');
        $this->app['auth']->shouldUse('web');
        $this->get('/trainer')->assertRedirect(route('trainer.login'));
        $this->assertNotSame('x', $this->mine->fresh()->description);
    }

    public function test_content_added_by_trainer_shows_for_admin_who_keeps_full_control(): void
    {
        $slug = $this->mine->slug;
        $this->tj('POST', "/trainer/api/courses/{$slug}/modules", ['t' => 'وحدة من المدرّب'])->assertOk();
        $module = $this->mine->modules()->where('title', 'وحدة من المدرّب')->firstOrFail();
        $this->asTrainer()->post("/trainer/api/modules/{$module->id}/lessons", ['t' => 'فيديو من المدرّب', 'ty' => 'video', 'url' => 'https://youtu.be/dQw4w9WgXcQ'], ['Accept' => 'application/json'])->assertOk();
        $this->asTrainer()->post("/trainer/api/courses/{$slug}/tasks", ['t' => 'مهمة من المدرّب', 'how' => 'text', 'pos' => 'm'.$module->id], ['Accept' => 'application/json'])->assertOk();
        $this->tj('PUT', "/trainer/api/courses/{$slug}", ['d' => 'وصف من المدرّب'])->assertOk();

        // الإدارة بتشوف نفس المحتوى بشاشة «إدارة الدورة»
        $admin = Admin::create(['name' => 'مدير', 'email' => 'admin@example.com', 'password' => 'Admin-Pass-2026']);
        $this->app['auth']->shouldUse('web');
        $boot = $this->actingAs($admin, 'admin')->get('/admin')->assertOk()->viewData('boot');
        $curr = collect($boot['curriculum'][$slug]['curr'])->firstWhere('t', 'وحدة من المدرّب');
        $this->assertNotNull($curr);
        $this->assertSame(['فيديو من المدرّب', 'مهمة من المدرّب'], array_column($curr['les'], 0));
        $this->assertContains('مهمة من المدرّب', array_column($boot['curriculum'][$slug]['tasks'], 't'));
        $this->assertSame('وصف من المدرّب', collect($boot['courses'])->firstWhere('id', $slug)['d']);

        // والإدارة بتقدر تعدّل وتحذف اللي أضافه المدرّب
        $lesson = $module->lessons()->firstOrFail();
        $this->post("/admin/api/lessons/{$lesson->id}", ['t' => 'عدّلته الإدارة', 'ty' => 'video', 'url' => 'https://youtu.be/dQw4w9WgXcQ'], ['Accept' => 'application/json'])->assertOk();
        $this->assertSame('عدّلته الإدارة', $lesson->fresh()->title);
        $this->deleteJson('/admin/api/tasks/'.CourseTask::where('title', 'مهمة من المدرّب')->value('id'))->assertOk();
        $this->assertDatabaseMissing('course_tasks', ['title' => 'مهمة من المدرّب']);

        // والمدرّب بيشوف تعديل الإدارة
        $this->app['auth']->shouldUse('web');
        $tboot = $this->asTrainer()->get('/trainer')->assertOk()->viewData('boot');
        $this->assertContains('عدّلته الإدارة', collect($tboot['curriculum'][$slug]['curr'])->flatMap(fn ($m) => array_column($m['les'], 0))->all());
    }

    public function test_admin_screens_still_work_after_shared_refactor(): void
    {
        $admin = Admin::create(['name' => 'مدير', 'email' => 'admin@example.com', 'password' => 'Admin-Pass-2026']);
        $task = $this->theirs->tasks()->create(['title' => 'مهمة', 'max_grade' => 10, 'submission_type' => 'text']);
        $e = Enrollment::create(['name' => 'طالب', 'phone' => '0599333333', 'course_id' => $this->theirs->id, 'status' => 'active']);
        $sub = TaskSubmission::create(['enrollment_id' => $e->id, 'course_task_id' => $task->id, 'body' => 'x', 'file' => 'subs/x.pdf', 'submitted_at' => now()]);

        $boot = $this->actingAs($admin, 'admin')->get('/admin')->assertOk()->viewData('boot');
        $this->assertCount(Course::count(), $boot['courses']);
        $s = $boot['curriculum'][$this->theirs->slug]['tasks'][0]['subs'][0];
        $this->assertSame(route('admin.submission', $sub), $s['f']);
        $this->assertArrayNotHasKey('role', $boot);
        $this->assertSame(Lesson::count() > 0, collect($boot['curriculum'])->flatMap(fn ($c) => $c['curr'])->isNotEmpty());
    }
}
