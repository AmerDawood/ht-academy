<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// الجلسة الحضورية بدها موعد ومكان. باقي أنواع الدروس ما بتستخدمهم
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lessons', function (Blueprint $table) {
            $table->dateTime('starts_at')->nullable()->after('duration');
            $table->string('location', 190)->nullable()->after('starts_at');
        });
    }

    public function down(): void
    {
        Schema::table('lessons', fn (Blueprint $table) => $table->dropColumn(['starts_at', 'location']));
    }
};
