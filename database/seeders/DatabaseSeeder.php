<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * محتوى الموقع الأساسي: التصنيفات والدورات (من config/courses.php) ومحتوى الصفحة الرئيسية.
     * بيانات تجريبية للوحة (طلاب ومدفوعات...): php artisan db:seed --class=DemoSeeder
     * حساب الإدارة: php artisan academy:admin  (أو ADMIN_EMAIL و ADMIN_PASSWORD بملف .env قبل الـ seed)
     */
    public function run(): void
    {
        $this->call(AcademySeeder::class);

        if (env('ADMIN_EMAIL') && env('ADMIN_PASSWORD')) {
            Admin::updateOrCreate(['email' => env('ADMIN_EMAIL')], [
                'name' => env('ADMIN_NAME', 'مدير الأكاديمية'),
                'password' => env('ADMIN_PASSWORD'),
                'role' => 'مدير عام',
            ]);
        }
    }
}
