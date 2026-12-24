<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// حساب دخول للمدرّب: الإدارة بتضيفه بإيميله، وبيوصله رابط يعيّن منه كلمة السر
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trainers', function (Blueprint $table) {
            $table->string('email')->nullable()->unique()->after('name');
            $table->string('password')->nullable()->after('email');
            $table->rememberToken();
            $table->timestamp('invited_at')->nullable();   // آخر مرة انبعتت الدعوة
            $table->timestamp('joined_at')->nullable();    // أول مرة عيّن كلمة السر
        });

        // روابط تعيين كلمة السر للمدرّبين (منفصلة عن روابط الطلاب)
        Schema::create('trainer_password_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trainer_password_tokens');
        Schema::table('trainers', fn (Blueprint $table) => $table->dropColumn(['email', 'password', 'remember_token', 'invited_at', 'joined_at']));
    }
};
