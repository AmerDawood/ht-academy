<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// جداول الأكاديمية: التصنيفات، المدرّبون، الدورات ومحتواها، التسجيلات، المدفوعات، الشهادات، الرسائل، إعدادات الموقع
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('description')->nullable();
            $table->string('icon', 30)->default('grid');
            $table->string('color', 20)->default('#038d99');
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('trainers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('title')->nullable();
            $table->text('bio')->nullable();
            $table->string('photo')->nullable();
            $table->timestamps();
        });

        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('title_en')->nullable();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('trainer_id')->nullable()->constrained()->nullOnDelete();
            $table->string('level', 20)->default('مبتدئ');
            $table->string('mode', 20)->default('حضوري');
            $table->unsignedInteger('hours')->default(0);
            $table->unsignedInteger('weeks')->default(1);
            $table->unsignedInteger('price')->default(0);
            $table->string('image')->default('04'); // رقم صورة من public/assets/img/photos أو مسار صورة مرفوعة
            $table->text('description')->nullable();
            $table->json('learn')->nullable();
            $table->json('audience')->nullable();
            $table->text('requirements')->nullable();
            $table->string('status', 20)->default('draft'); // published | draft | closed
            $table->unsignedTinyInteger('featured_rank')->nullable(); // ترتيبها بـ«الأكثر طلبًا»
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('course_modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_module_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('type', 10)->default('video'); // video | text | live | quiz
            $table->string('duration', 40)->nullable();
            $table->string('video_url')->nullable();
            $table->text('description')->nullable();
            $table->string('attachment')->nullable();
            $table->boolean('is_free')->default(false);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('course_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('instructions')->nullable();
            $table->date('due_date')->nullable();
            $table->unsignedInteger('max_grade')->default(10);
            $table->string('submission_type', 20)->default('رفع ملف');
            $table->boolean('allow_late')->default(false);
            $table->string('attachment')->nullable();
            $table->timestamps();
        });

        Schema::create('course_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('path');
            $table->string('ext', 10);
            $table->unsignedBigInteger('size')->default(0);
            $table->timestamps();
        });

        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('course_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();
            $table->text('note')->nullable();
            $table->string('status', 20)->default('pending'); // pending | active | suspended | graduated | rejected
            $table->unsignedTinyInteger('progress')->default(0);
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_no')->unique()->nullable();
            $table->foreignId('enrollment_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('course_id')->nullable()->constrained()->nullOnDelete();
            $table->string('payer_name');
            $table->unsignedInteger('amount');
            $table->string('method', 30)->nullable();
            $table->string('status', 10)->default('due'); // paid | due | late
            $table->date('due_date')->nullable();
            $table->dateTime('paid_at')->nullable();
            $table->string('note')->nullable();
            $table->timestamps();
        });

        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->string('number')->unique()->nullable();
            $table->foreignId('enrollment_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('course_id')->nullable()->constrained()->nullOnDelete();
            $table->string('student_name');
            $table->date('issued_at')->nullable(); // فاضي = جاهزة وما انصدرت
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('subject')->nullable();
            $table->text('body');
            $table->string('source', 30)->default('نموذج تواصل معنا');
            $table->text('reply')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamp('replied_at')->nullable();
            $table->timestamps();
        });

        Schema::create('site_settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->json('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['site_settings', 'contact_messages', 'certificates', 'payments', 'enrollments', 'course_files', 'course_tasks', 'lessons', 'course_modules', 'courses', 'trainers', 'categories'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
