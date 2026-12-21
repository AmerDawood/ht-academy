<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
 * أنواع المهام: رفع ملف، تسليم فيديو، إجابة مكتوبة، رابط، واختبار جوّا المنصة.
 * المهمة ممكن تكون تابعة لدرس (lesson_id)، والاختبار إله أسئلة (task_questions) وإجابات الطالب بتنحفظ بالتسليم.
 */
return new class extends Migration
{
    private const OLD = ['رفع ملف' => 'file', 'نص مكتوب' => 'text', 'رابط' => 'link'];

    public function up(): void
    {
        Schema::table('course_tasks', function (Blueprint $table) {
            $table->foreignId('lesson_id')->nullable()->after('course_module_id')->constrained()->nullOnDelete();
            $table->unsignedSmallInteger('time_limit')->nullable()->after('allow_late'); // دقائق، للاختبار
            $table->boolean('show_answers')->default(true)->after('time_limit');
            $table->string('submission_type', 20)->default('file')->change();
        });
        foreach (self::OLD as $ar => $key) {
            DB::table('course_tasks')->where('submission_type', $ar)->update(['submission_type' => $key]);
        }
        DB::table('course_tasks')->whereNotIn('submission_type', ['file', 'video', 'text', 'link', 'quiz'])->update(['submission_type' => 'file']);

        Schema::create('task_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_task_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('sort')->default(0);
            $table->string('type', 10)->default('single'); // single | multi | tf | short
            $table->text('text');
            $table->json('options')->nullable();
            $table->json('correct')->nullable();
            $table->unsignedSmallInteger('points')->default(1);
            $table->timestamps();
        });

        Schema::table('task_submissions', function (Blueprint $table) {
            $table->string('link', 500)->nullable()->after('file_name');
            $table->json('answers')->nullable()->after('link');
            $table->unsignedSmallInteger('auto_score')->nullable()->after('answers');
            $table->timestamp('started_at')->nullable()->after('feedback');
        });
    }

    public function down(): void
    {
        Schema::table('task_submissions', fn (Blueprint $table) => $table->dropColumn(['link', 'answers', 'auto_score', 'started_at']));
        Schema::dropIfExists('task_questions');
        foreach (self::OLD as $ar => $key) {
            DB::table('course_tasks')->where('submission_type', $key)->update(['submission_type' => $ar]);
        }
        Schema::table('course_tasks', function (Blueprint $table) {
            $table->dropConstrainedForeignId('lesson_id');
            $table->dropColumn(['time_limit', 'show_answers']);
            $table->string('submission_type', 20)->default('رفع ملف')->change();
        });
    }
};
