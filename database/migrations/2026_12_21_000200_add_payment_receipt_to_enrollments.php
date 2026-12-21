<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// إشعار الدفع اللي بيرفعه الطالب مع طلب التسجيل (على القرص الخاص، بيشوفه الأدمن قبل القبول)
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            $table->string('receipt')->nullable()->after('note');
            $table->string('receipt_name')->nullable()->after('receipt');
        });
    }

    public function down(): void
    {
        Schema::table('enrollments', fn (Blueprint $table) => $table->dropColumn(['receipt', 'receipt_name']));
    }
};
