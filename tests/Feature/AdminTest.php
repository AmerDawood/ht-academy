<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\ContactMessage;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Support\SiteContent;
use Database\Seeders\AcademySeeder;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(AcademySeeder::class);
        $this->actingAs(Admin::create(['name' => 'حسن الطهراوي', 'email' => 'admin@example.com', 'password' => 'Admin-Pass-2026']), 'admin');
    }

    public function test_dashboard_has_all_sections_and_data(): void
    {
        $this->seed(DemoSeeder::class);
        $response = $this->get('/admin')->assertOk();
        foreach (['overview', 'courses', 'course', 'categories', 'content', 'trainers', 'students', 'requests', 'certificates', 'payments', 'reports', 'messages', 'settings'] as $section) {
            $response->assertSee('id="v-'.$section.'"', false);
        }
        $response->assertSee('window.ADMIN', false)->assertSee('حسن الطهراوي');
    }

    public function test_course_lifecycle(): void
    {
        $slug = $this->postJson('/admin/api/courses', ['t' => 'دورة جديدة', 'en' => 'New Course', 'cat' => 'nursing', 'price' => 99, 'hours' => 10])
            ->assertOk()->json('created');
        $this->assertSame('new-course', $slug);
        $this->get('/courses/new-course')->assertNotFound(); // مسودة

        $this->putJson("/admin/api/courses/{$slug}", ['st' => 'published', 'learn' => "أولًا\nثانيًا", 'hot' => true])->assertOk();
        $course = Course::firstWhere('slug', $slug);
        $this->assertSame(['أولًا', 'ثانيًا'], $course->learn);
        $this->assertNotNull($course->featured_rank);
        $this->get('/courses/new-course')->assertOk()->assertSee('دورة جديدة');

        $this->postJson("/admin/api/courses/{$slug}/modules", ['t' => 'الوحدة الأولى'])->assertOk();
        $module = $course->modules()->first();
        $this->post("/admin/api/modules/{$module->id}/lessons", ['t' => 'درس 1', 'ty' => 'video', 'du' => '10:00', 'free' => '1'], ['Accept' => 'application/json'])->assertOk();
        $this->assertTrue($module->lessons()->first()->is_free);

        Storage::fake('public');
        $this->post("/admin/api/courses/{$slug}/files", ['files' => [UploadedFile::fake()->create('دليل.pdf', 120)]], ['Accept' => 'application/json'])->assertOk();
        $file = $course->files()->first();
        Storage::disk('public')->assertExists($file->path);
        $this->post("/admin/api/courses/{$slug}/tasks", ['t' => 'واجب', 'due' => '2027-01-10', 'grade' => 20], ['Accept' => 'application/json'])->assertOk();
        $this->assertSame(20, $course->tasks()->first()->max_grade);

        $this->postJson("/admin/api/courses/{$slug}/duplicate")->assertOk();
        $this->assertSame(2, Course::where('slug', 'like', 'new-course%')->count());

        $this->deleteJson("/admin/api/courses/{$slug}")->assertOk();
        Storage::disk('public')->assertMissing($file->path);
    }

    public function test_enrollment_request_flow_and_payments(): void
    {
        Storage::fake('local');
        $form = ['course' => 'bls', 'name' => 'مريم أبو عيدة', 'phone' => '+970 599302118', 'email' => 'mariam@example.com'];
        // إشعار الدفع إلزامي
        $this->postJson('/enroll', $form)->assertJsonValidationErrors('receipt');
        $this->post('/enroll', $form + ['receipt' => UploadedFile::fake()->create('إشعار.pdf', 300, 'application/pdf')], ['Accept' => 'application/json'])->assertOk();
        $e = Enrollment::firstWhere('name', 'مريم أبو عيدة');
        $this->assertSame('pending', $e->status);
        Storage::disk('local')->assertExists($e->receipt);
        $this->getJson('/admin')->assertOk();
        $this->postJson("/admin/api/requests/{$e->id}/approve")->assertOk()->assertJsonPath('stats.collected', 150);
        $this->get("/admin/enrollments/{$e->id}/receipt")->assertOk();

        $this->assertSame('active', $e->fresh()->status);
        $payment = Payment::firstWhere('enrollment_id', $e->id);
        $this->assertSame('paid', $payment->status); // رفع إشعار: الرسوم مدفوعة بالتحويل
        $this->assertSame(150, $payment->amount);

        // طلب بدون إشعار (مضاف قديمًا) بينسجل عليه دفعة مستحقة
        $old = Enrollment::create(['name' => 'طالب قديم', 'course_id' => $e->course_id, 'status' => 'pending']);
        $this->postJson("/admin/api/requests/{$old->id}/approve")->assertOk();
        $due = Payment::firstWhere('enrollment_id', $old->id);
        $this->assertSame('due', $due->status);
        $this->postJson("/admin/api/payments/{$due->id}/paid", ['m' => 'نقدًا'])->assertOk()->assertJsonPath('stats.collected', 300);
        $this->putJson("/admin/api/students/{$e->id}", ['status' => 'graduated'])->assertOk()->assertJsonCount(1, 'certs');
    }

    public function test_content_draft_publish_and_revert(): void
    {
        $sections = SiteContent::draft();
        $hero = collect($sections)->search(fn ($s) => $s['id'] === 'hero');
        $sections[$hero]['f'][1][3] = 'عنوان جديد من اللوحة';
        $about = collect($sections)->search(fn ($s) => $s['id'] === 'about');
        $sections[$about]['on'] = 0;

        $this->putJson('/admin/api/content', ['sections' => $sections])->assertOk()->assertJson(['contentDirty' => true]);
        $this->get('/')->assertDontSee('عنوان جديد من اللوحة'); // لسا مش منشور

        $this->postJson('/admin/api/content/publish')->assertOk()->assertJson(['contentDirty' => false]);
        $this->get('/')->assertSee('عنوان جديد من اللوحة')->assertDontSee('id="about"', false);

        $sections[$hero]['f'][1][3] = 'مسودة ثانية';
        $this->putJson('/admin/api/content', ['sections' => $sections]);
        $this->postJson('/admin/api/content/revert')->assertOk()->assertJson(['contentDirty' => false]);
        $this->get('/')->assertSee('عنوان جديد من اللوحة');
    }

    public function test_settings_categories_messages_and_admins(): void
    {
        $this->putJson('/admin/api/settings', ['phone' => '+970 59 111 2222', 'email' => 'hello@academy.test'])->assertOk();
        $this->get('/contact')->assertSee('+970 59 111 2222')->assertSee('hello@academy.test');

        $this->postJson('/admin/api/categories', ['t' => 'تصنيف تجريبي', 'ic' => 'book', 'c' => '#038d99'])->assertOk()->assertJsonFragment(['t' => 'تصنيف تجريبي']);

        $this->postJson('/contact', ['name' => 'أبو محمد', 'phone' => '0599000000', 'body' => 'استفسار عن الدورات للمؤسسات'])->assertOk();
        $msg = ContactMessage::first();
        $this->postJson("/admin/api/messages/{$msg->id}/reply", ['r' => 'أهلًا، منتواصل معك'])->assertOk();
        $this->assertNotNull($msg->fresh()->read_at);

        $this->postJson('/admin/api/admins', ['n' => 'منسّق', 'e' => 'staff@example.com', 'r' => 'القبول والتسجيل', 'password' => 'Staff-Pass-2026'])->assertOk();
        $this->assertDatabaseHas('admins', ['email' => 'staff@example.com']);
    }
}
