<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * تعلّم الطالب داخل الدورة:
 * - المهام صارت تنحط داخل وحدة وبتترتب مع الدروس (خطوات الدورة)
 * - تقدّم الطالب بالدروس، وتسليمات المهام وعلاماتها
 * - تواريخ قبول التسجيل وإكماله، وآخر خطوة وقف عندها الطالب
 * - رسائل الدعم مربوطة بحساب الطالب، ووقت آخر قراءة للإشعارات
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('course_tasks', function (Blueprint $table) {
            $table->foreignId('course_module_id')->nullable()->after('course_id')->constrained()->nullOnDelete();
            $table->unsignedInteger('sort')->default(0)->after('course_module_id');
        });

        Schema::table('enrollments', function (Blueprint $table) {
            $table->timestamp('approved_at')->nullable()->after('progress');
            $table->timestamp('completed_at')->nullable()->after('approved_at');
            $table->string('last_step', 20)->nullable()->after('completed_at'); // l12 = درس، t3 = مهمة
        });

        Schema::create('lesson_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lesson_id')->constrained()->cascadeOnDelete();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->unique(['enrollment_id', 'lesson_id']);
        });

        Schema::create('task_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_task_id')->constrained()->cascadeOnDelete();
            $table->text('body')->nullable();
            $table->string('file')->nullable(); // على القرص الخاص (local)، مش public
            $table->string('file_name')->nullable();
            $table->unsignedSmallInteger('grade')->nullable();
            $table->text('feedback')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('graded_at')->nullable();
            $table->timestamps();
            $table->unique(['enrollment_id', 'course_task_id']);
        });

        Schema::table('contact_messages', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->nullOnDelete();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('notes_seen_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('task_submissions');
        Schema::dropIfExists('lesson_progress');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('notes_seen_at'));
        Schema::table('contact_messages', fn (Blueprint $table) => $table->dropConstrainedForeignId('user_id'));
        Schema::table('enrollments', fn (Blueprint $table) => $table->dropColumn(['approved_at', 'completed_at', 'last_step']));
        Schema::table('course_tasks', function (Blueprint $table) {
            $table->dropConstrainedForeignId('course_module_id');
            $table->dropColumn('sort');
        });
    }
};
