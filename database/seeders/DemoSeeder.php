<?php

namespace Database\Seeders;

use App\Models\Certificate;
use App\Models\ContactMessage;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\Trainer;
use Illuminate\Database\Seeder;

/**
 * بيانات تجريبية للوحة الإدارة (مدرّبين، طلاب، طلبات، مدفوعات، شهادات، رسائل) عشان تشوف اللوحة مليانة.
 * كل الأسماء والأرقام وهمية. التشغيل: php artisan db:seed --class=DemoSeeder
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(AcademySeeder::class);

        $trainers = collect([
            ['أ. سامي النجار', 'مدرّب إسعاف وطوارئ', ['first-aid', 'bls']],
            ['أ. ريم العطار', 'ممرضة سريرية', ['clinical-nursing', 'infection', 'medication', 'wound-care']],
            ['د. محمود حسونة', 'طبيب قلب', ['ecg', 'maternal']],
            ['أ. هبة الشريف', 'أخصائية مختبرات', ['phlebotomy', 'lab-basics']],
            ['أ. نور عاشور', 'أخصائية صحة نفسية', ['pfa', 'elderly-care']],
        ])->each(function ($t) {
            $trainer = Trainer::firstOrCreate(['name' => $t[0]], ['title' => $t[1]]);
            Course::whereIn('slug', $t[2])->whereNull('trainer_id')->update(['trainer_id' => $trainer->id]);
        });

        if (Enrollment::exists()) {
            return;
        }

        $c = Course::pluck('id', 'slug');
        $students = [
            ['أحمد خالد', '0599123456', 'bls', 82, 'active', 'paid'], ['سارة محمود', '0592441908', 'clinical-nursing', 61, 'active', 'due'],
            ['محمد أبو شعبان', '0597220114', 'ecg', 34, 'active', 'late'], ['لينا حمدان', '0598774302', 'first-aid', 100, 'graduated', 'paid'],
            ['يوسف الكرد', '0599610287', 'phlebotomy', 47, 'active', 'paid'], ['آية عوض', '0594015663', 'infection', 12, 'active', 'due'],
            ['خالد سلامة', '0592908551', 'bls', 0, 'suspended', 'late'], ['رهف الأغا', '0597332019', 'medication', 100, 'graduated', 'paid'],
            ['عمر جودة', '0598120744', 'first-aid', 100, 'graduated', 'paid'], ['نور الهدى قديح', '0599458230', 'pfa', 55, 'active', 'paid'],
            ['إسلام بركة', '0595671902', 'ecg', 20, 'active', 'due'], ['دعاء الحلو', '0592384117', 'elderly-care', 38, 'active', 'paid'],
        ];
        $methods = ['بطاقة', 'تحويل بنكي', 'نقدًا', 'محفظة إلكترونية'];
        foreach ($students as $i => [$name, $phone, $slug, $progress, $status, $pay]) {
            $course = Course::find($c[$slug]);
            $when = now()->subDays(70 - $i * 5);
            $e = Enrollment::create(['name' => $name, 'phone' => $phone, 'course_id' => $course->id, 'status' => $status, 'progress' => $progress]);
            $e->forceFill(['created_at' => $when])->save();
            $p = Payment::create([
                'enrollment_id' => $e->id, 'course_id' => $course->id, 'payer_name' => $name, 'amount' => $course->price,
                'method' => $pay === 'paid' ? $methods[$i % 4] : null, 'status' => $pay, 'due_date' => $when->copy()->addDays(14),
                'paid_at' => $pay === 'paid' ? $when->copy()->addDays(2) : null,
            ]);
            if ($status === 'graduated') {
                Certificate::create(['enrollment_id' => $e->id, 'course_id' => $course->id, 'student_name' => $name])->issue();
            }
        }

        // دفعات قديمة عشان شارت الإيرادات يكون فيه شهور
        foreach (range(11, 1) as $m) {
            foreach (range(1, 3 + (12 - $m) % 4) as $k) {
                $course = Course::visible()->inRandomOrder()->first();
                $p = Payment::create(['course_id' => $course->id, 'payer_name' => 'متدرّب سابق', 'amount' => $course->price, 'method' => $methods[$k % 4], 'status' => 'paid', 'paid_at' => now()->subMonths($m)->subDays($k * 3)]);
                $p->forceFill(['created_at' => $p->paid_at])->save();
            }
        }

        foreach ([['مريم أبو عيدة', '0599302118', 'bls', 'طالبة تمريض سنة ثالثة'], ['حسام الدلو', '0597551420', 'ecg', 'ممرض في قسم الطوارئ'], ['شهد النخالة', '0592090336', 'first-aid', 'معلمة مدرسة'], ['أنس المصري', '0598667205', 'phlebotomy', 'خريج مختبرات'], ['رنا شحادة', '0594712840', 'clinical-nursing', 'تحتاج تقسيط الرسوم']] as [$name, $phone, $slug, $note]) {
            Enrollment::create(['name' => $name, 'phone' => $phone, 'course_id' => $c[$slug], 'note' => $note, 'status' => 'pending']);
        }

        Certificate::create(['course_id' => $c['bls'], 'student_name' => 'أحمد خالد']);

        foreach ([['أبو محمد', 'استفسار عن دورة BLS للمؤسسات', 'عنا فريق من 15 موظف بدنا نسجلهم بدورة إنعاش، هل في خصم للمجموعات؟', 'نموذج تواصل معنا'], ['سارة محمود', 'تأجيل الدفعة الثانية', 'ممكن أأجل الدفعة لنهاية الشهر؟', 'طالبة'], ['م. علا', 'شراكة مع مستشفى', 'نرغب بالتعاون في تدريب طواقم التمريض الجدد.', 'نموذج تواصل معنا']] as [$name, $subject, $body, $source]) {
            ContactMessage::create(compact('name', 'subject', 'body', 'source'));
        }
    }
}
