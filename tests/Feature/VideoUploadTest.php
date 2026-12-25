<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Trainer;
use App\Support\AdminData;
use App\Support\Media\ChunkedUpload;
use Database\Seeders\AcademySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

/** فيديو الدرس لحد 1 جيجا: بينرفع على قطع (بيكمّل لو انقطع)، وبعدين بينربط بالدرس */
class VideoUploadTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;

    private Course $course;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('public');
        $this->seed(AcademySeeder::class);
        $this->admin = Admin::create(['name' => 'حسن', 'email' => 'admin@example.com', 'password' => 'Admin-Pass-2026']);
        $this->course = Course::orderBy('id')->first();
    }

    protected function tearDown(): void
    {
        foreach (glob(ChunkedUpload::dir().'/*') ?: [] as $f) {
            @unlink($f);
        }
        parent::tearDown();
    }

    private function module()
    {
        return $this->course->modules()->create(['title' => 'الوحدة الأولى', 'sort' => 0]);
    }

    /** بيبعث الملف على قطع وبيرجع آخر رد */
    private function sendChunks(string $base, string $bytes, string $name, int $chunk = 1000, ?string $id = null)
    {
        $id ??= Str::random(32);
        $r = null;
        for ($o = 0; $o < strlen($bytes); $o += $chunk) {
            $r = $this->post("$base/uploads", ['id' => $id, 'offset' => $o, 'size' => strlen($bytes), 'name' => $name,
                'chunk' => UploadedFile::fake()->createWithContent('chunk', substr($bytes, $o, $chunk))], ['Accept' => 'application/json'])->assertOk();
        }

        return $r;
    }

    public function test_video_uploaded_in_chunks_is_attached_to_the_lesson(): void
    {
        $this->actingAs($this->admin, 'admin');
        $module = $this->module();
        $bytes = random_bytes(3500);
        $r = $this->sendChunks('/admin/api', $bytes, 'شرح القسطرة.mp4');
        $r->assertJson(['done' => true, 'received' => 3500]);

        $this->post("/admin/api/modules/{$module->id}/lessons", ['t' => 'فيديو طويل', 'ty' => 'video', 'upload' => $r->json('token')], ['Accept' => 'application/json'])->assertOk();
        $lesson = $module->lessons()->first();
        $this->assertStringEndsWith('.mp4', $lesson->attachment);
        Storage::disk('public')->assertExists($lesson->attachment);
        $this->assertSame($bytes, Storage::disk('public')->get($lesson->attachment));
        $this->assertSame([], glob(ChunkedUpload::dir().'/'.$r->json('token').'*'));

        // الطالب والإدارة بيشوفوا رابط الفيديو
        $this->assertStringContainsString('/storage/'.$lesson->attachment, json_encode(AdminData::boot($this->admin), JSON_UNESCAPED_SLASHES));
    }

    public function test_offset_mismatch_returns_what_arrived(): void
    {
        $this->actingAs($this->admin, 'admin');
        $id = Str::random(32);
        $bytes = random_bytes(2500);
        $h = ['Accept' => 'application/json'];
        $send = fn ($o, $len) => $this->post('/admin/api/uploads', ['id' => $id, 'offset' => $o, 'size' => 2500, 'name' => 'a.mp4',
            'chunk' => UploadedFile::fake()->createWithContent('chunk', substr($bytes, $o, $len))], $h);

        $send(0, 1000)->assertOk()->assertJson(['received' => 1000]);
        $send(2000, 500)->assertStatus(409)->assertJson(['received' => 1000]);
        $send(1000, 1000)->assertOk()->assertJson(['received' => 2000]);
        $r = $send(2000, 500)->assertOk()->assertJson(['done' => true]);
        $this->assertSame($bytes, file_get_contents(ChunkedUpload::dir().'/'.$r->json('token').'.part'));
    }

    public function test_limits_one_gigabyte_for_video(): void
    {
        $this->actingAs($this->admin, 'admin');
        $h = ['Accept' => 'application/json'];
        $chunk = fn () => UploadedFile::fake()->createWithContent('chunk', 'x');
        $this->post('/admin/api/uploads', ['id' => Str::random(32), 'offset' => 0, 'size' => 1024 * 1048576, 'name' => 'big.mp4', 'chunk' => $chunk()], $h)->assertOk();
        $this->post('/admin/api/uploads', ['id' => Str::random(32), 'offset' => 0, 'size' => 1024 * 1048576 + 1, 'name' => 'big.mp4', 'chunk' => $chunk()], $h)
            ->assertStatus(422)->assertJsonValidationErrors('size');

        // فيديو أكبر من 200 ميغا مقبول للدرس (الحد القديم)، والمرفق العادي لسا 200
        $this->assertSame(1024, ChunkedUpload::client()['video']);
        $this->assertSame(200, ChunkedUpload::client()['file']);
        $this->assertGreaterThanOrEqual(256 * 1024, ChunkedUpload::client()['chunk']);
        $this->assertLessThanOrEqual(8 * 1048576, ChunkedUpload::client()['chunk']);
    }

    public function test_video_lesson_rejects_other_formats_and_incomplete_uploads(): void
    {
        $this->actingAs($this->admin, 'admin');
        $module = $this->module();
        $url = "/admin/api/modules/{$module->id}/lessons";
        $h = ['Accept' => 'application/json'];

        $token = $this->sendChunks('/admin/api', random_bytes(1500), 'virus.php')->json('token');
        $this->post($url, ['t' => 'x', 'ty' => 'video', 'upload' => $token], $h)->assertStatus(422)->assertJsonValidationErrors('file');

        // رفع ما كمل
        $id = Str::random(32);
        $this->post('/admin/api/uploads', ['id' => $id, 'offset' => 0, 'size' => 3000, 'name' => 'a.mp4', 'chunk' => UploadedFile::fake()->createWithContent('chunk', random_bytes(1000))], $h)->assertOk();
        $this->post($url, ['t' => 'x', 'ty' => 'video', 'upload' => $id], $h)->assertStatus(422)->assertJsonValidationErrors('file');

        // مرفق PHP لدرس مكتوب ما بينحفظ بامتداد PHP
        $token = $this->sendChunks('/admin/api', '<?php echo 1;', 'shell.php')->json('token');
        $this->post($url, ['t' => 'قراءة', 'ty' => 'text', 'd' => 'نص', 'upload' => $token], $h)->assertOk();
        $this->assertStringEndsNotWith('.php', $module->lessons()->firstWhere('title', 'قراءة')->attachment);
        $this->assertSame(0, $module->lessons()->where('title', 'x')->count());
    }

    public function test_upload_belongs_to_whoever_started_it(): void
    {
        $trainer = Trainer::create(['name' => 'أ. ليلى', 'email' => 'laila@example.com']);
        $trainer->forceFill(['password' => 'Trainer-Pass-2026', 'joined_at' => now()])->save();
        $this->course->update(['trainer_id' => $trainer->id]);
        $module = $this->module();

        // المدرّب بيرفع فيديو لدورته من لوحته
        $token = $this->actingAs($trainer, 'trainer')->sendChunks('/trainer/api', random_bytes(1200), 'clip.mov')->json('token');

        // الإدارة ما بتقدر تستعمل رفع غيرها
        $this->actingAs($this->admin, 'admin')->post("/admin/api/modules/{$module->id}/lessons", ['t' => 'x', 'ty' => 'video', 'upload' => $token], ['Accept' => 'application/json'])
            ->assertStatus(422);

        $this->actingAs($trainer, 'trainer')->post("/trainer/api/modules/{$module->id}/lessons", ['t' => 'فيديو المدرّب', 'ty' => 'video', 'upload' => $token], ['Accept' => 'application/json'])->assertOk();
        $this->assertStringEndsWith('.mov', $module->lessons()->first()->attachment);
    }

    public function test_replacing_or_deleting_a_video_frees_the_old_file_unless_a_copy_uses_it(): void
    {
        $this->actingAs($this->admin, 'admin');
        $module = $this->module();
        $h = ['Accept' => 'application/json'];
        $this->post("/admin/api/modules/{$module->id}/lessons", ['t' => 'فيديو', 'ty' => 'video', 'upload' => $this->sendChunks('/admin/api', random_bytes(1100), 'a.mp4')->json('token')], $h)->assertOk();
        $lesson = $module->lessons()->first();
        $first = $lesson->attachment;

        $this->post("/admin/api/lessons/{$lesson->id}", ['t' => 'فيديو', 'ty' => 'video', 'upload' => $this->sendChunks('/admin/api', random_bytes(1300), 'b.mp4')->json('token')], $h)->assertOk();
        Storage::disk('public')->assertMissing($first);
        $second = $lesson->refresh()->attachment;
        Storage::disk('public')->assertExists($second);

        // نسخة الدورة بتشارك نفس الملف: حذف الدرس الأصلي ما بيمسحه
        $this->post("/admin/api/courses/{$this->course->slug}/duplicate", [], $h)->assertOk();
        $this->delete("/admin/api/lessons/{$lesson->id}", [], $h)->assertOk();
        Storage::disk('public')->assertExists($second);
        $this->assertTrue(Lesson::where('attachment', $second)->exists());
    }

    public function test_small_files_still_upload_the_normal_way(): void
    {
        $this->actingAs($this->admin, 'admin');
        $module = $this->module();
        $this->post("/admin/api/modules/{$module->id}/lessons", ['t' => 'فيديو قصير', 'ty' => 'video', 'file' => UploadedFile::fake()->create('clip.mp4', 300, 'video/mp4')], ['Accept' => 'application/json'])->assertOk();
        $this->assertStringEndsWith('.mp4', $module->lessons()->first()->attachment);
        Storage::disk('public')->assertExists($module->lessons()->first()->attachment);
    }
}
