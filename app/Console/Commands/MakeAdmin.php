<?php

namespace App\Console\Commands;

use App\Models\Admin;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

/** إنشاء حساب إدارة أو تغيير كلمة سره: php artisan academy:admin */
class MakeAdmin extends Command
{
    protected $signature = 'academy:admin {email? : البريد الإلكتروني} {--name= : الاسم}';

    protected $description = 'إنشاء حساب للوحة الإدارة (أو تغيير كلمة سر حساب موجود)';

    public function handle(): int
    {
        $email = $this->argument('email') ?: $this->ask('البريد الإلكتروني للمشرف');
        $admin = Admin::firstWhere('email', $email);
        $name = $this->option('name') ?: ($admin?->name ?? $this->ask('الاسم', 'مدير الأكاديمية'));
        $password = $this->secret('كلمة السر (8 خانات على الأقل)');

        $v = Validator::make(compact('email', 'password'), ['email' => 'required|email', 'password' => 'required|min:8']);
        if ($v->fails()) {
            $this->error($v->errors()->first());

            return self::FAILURE;
        }

        Admin::updateOrCreate(['email' => $email], ['name' => $name, 'password' => $password, 'role' => $admin->role ?? 'مدير عام']);
        $this->info($admin ? 'تغيّرت كلمة السر.' : 'انعمل الحساب. ادخل من /admin/login');

        return self::SUCCESS;
    }
}
