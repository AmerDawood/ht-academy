# أكاديمية حسن الطهراوي: موقع Laravel

واجهات موقع أكاديمية حسن الطهراوي للتدريب والتأهيل الطبي (النسخة الثانية من التصميم) داخل مشروع Laravel.
الموقع شغّال على **قاعدة بيانات**: الطلاب بيسجّلوا وبيدخلوا فعليًا، طلبات التسجيل بالدورات ورسائل التواصل بتنحفظ، ولوحة الإدارة (`/admin`) بتتحكم بالدورات ومحتوى الصفحة الرئيسية والطلاب والمدفوعات، وكل إشي بتغيّره بيظهر بالموقع.

## التشغيل

المتطلبات: PHP 8.3+، Composer، Node.js 20+.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed       # الجداول + التخصصات والدورات ومحتوى الصفحة الرئيسية
php artisan storage:link         # عشان تظهر الصور والملفات اللي بتنرفع من لوحة الإدارة
php artisan academy:admin        # إنشاء حساب إدارة (بيسألك عن البريد والاسم وكلمة السر)
npm install
npm run build        # أو: npm run dev أثناء التطوير
php artisan serve
```

بعدها افتح http://127.0.0.1:8000 ، ولوحة الإدارة على http://127.0.0.1:8000/admin

- **بيانات تجريبية (اختياري):** `php artisan db:seed --class=DemoSeeder` بيضيف طلاب ومدفوعات وطلبات ورسائل وهمية عشان تجرّب اللوحة. لا تشغّله على الموقع الحقيقي.
- **حساب الإدارة من ملف `.env` (اختياري):** لو حطيت `ADMIN_EMAIL` و`ADMIN_PASSWORD` (و`ADMIN_NAME`) بيتعمل الحساب مع `php artisan migrate --seed`.
- **الاختبارات:** `php artisan test`

> **ملفات البناء موجودة بالريبو** (`public/build`) لأن الاستضافة ما فيها npm. أي تعديل على CSS أو JavaScript: شغّل `npm run build` وارفع `public/build` مع التعديل، وعلى السيرفر يكفي `git pull`.

> ملاحظة: لازم `npm run build` (أو `npm run dev` شغّال) قبل فتح الموقع، لأن الستايل والـ JavaScript بينبنوا عبر Vite.

## الصفحات

| الرابط | الصفحة | الملف |
| --- | --- | --- |
| `/` | الرئيسية | `resources/views/pages/home.blade.php` |
| `/courses` | كل الدورات | `resources/views/pages/courses/index.blade.php` |
| `/courses/{id}` | تفاصيل الدورة | `resources/views/pages/courses/show.blade.php` |
| `/enroll/{id?}` | التسجيل في دورة | `resources/views/pages/enroll.blade.php` |
| `/contact` | تواصل معنا | `resources/views/pages/contact.blade.php` |
| `/login` | تسجيل الدخول | `resources/views/pages/auth/login.blade.php` |
| `/register` | إنشاء حساب | `resources/views/pages/auth/register.blade.php` |
| `/terms` | الشروط والأحكام | `resources/views/pages/legal/terms.blade.php` |
| `/privacy` | سياسة الخصوصية | `resources/views/pages/legal/privacy.blade.php` |
| `/dashboard` | لوحة الطالب (أقسامها: `#courses`، `#schedule`...) | `resources/views/pages/student/dashboard.blade.php` |
| `/admin` | لوحة الإدارة (أقسامها: `#courses`، `#content`، `#students`، `#payments`، `#reports`... وإدارة دورة: `#course-bls`) | `resources/views/pages/admin/dashboard.blade.php` |
| `/admin/login` | تسجيل دخول الإدارة (حساب منفصل عن حسابات الطلاب) | `resources/views/pages/admin/login.blade.php` |

## ترتيب الملفات

```
config/
  academy.php            اسم الأكاديمية، القوائم، بيانات التواصل
  courses.php            الدورات والتخصصات والأسئلة الشائعة (بيانات تجريبية)
app/
  Http/Controllers/      PageController و CourseController
  Support/Courses.php    قراءة الدورات من الإعدادات (بيتبدل بـ Model لاحقًا)
resources/views/
  components/
    layouts/             base (الهيكل) · app (هيدر وفوتر) · auth (الدخول والتسجيل)
    site/                header · footer · brand · floating-contact
    form/                field · phone-input · password-input · email-input · select · agree
    dashboard/           stats · next-session (نموذج لوحة الطالب)
    auth/showcase        الشرائح في صفحات الدخول
    legal/document       صفحة نص قانوني مع فهرس
    icon · icon-sprite   الأيقونات: <x-icon name="search" />
    button               <x-button variant="o" :href="..." arrow>نص</x-button>
    section-head · page-hero · breadcrumbs · certificate · success-message
    journey-step · panel-block · contact-card
  sections/home/         أقسام الرئيسية: hero, trending, courses, dashboard, journey, why, faq, cta
  sections/course/       أجزاء صفحة الدورة: sidebar, reviews
  sections/student/      أقسام لوحة الطالب: overview, courses, schedule, materials, exams, attendance, certificates, payments, support, settings
  components/student/    sidebar · topbar للوحة الطالب، وقالبها components/layouts/dashboard
  sections/admin/        أقسام لوحة الإدارة: overview, courses, course (دروس/مهام/ملفات), categories, content (محتوى الموقع), trainers, students, requests, certificates, payments, reports, messages, settings
  components/admin/      sidebar · topbar · overlays (النوافذ المنبثقة) للوحة الإدارة، وقالبها components/layouts/admin
  pages/                 الصفحات نفسها
  partials/frontend-data البيانات والروابط اللي بيقرأها الـ JavaScript
resources/css/
  app.css                بيستورد باقي الملفات بالترتيب (الترتيب مهم)
  dashboard.css          ستايل لوحة الطالب (منفصل)
  admin.css              ستايل لوحة الإدارة (بيستورد dashboard.css ويزيد عليه)
  base/ layout/ components/ sections/ pages/ utilities/ overrides/
resources/js/
  app.js                 نقطة الدخول، بتشغّل كود الصفحة حسب data-page
  core/                  dom (أدوات مشتركة) · data (الدورات والروابط من Laravel)
  components/            header, reveal, faq, forms, slides, toc, course-card
  pages/                 home, courses, course, enroll, contact, login, register
  dashboard.js + dashboard/   لوحة الطالب: data.js (بيانات تجريبية) · app.js (التنقل والرسوم)
  admin.js + admin/      لوحة الإدارة: data.js (بيانات تجريبية) · app.js (التنقل، الشارتات، محرر المحتوى، الدروس والمهام والملفات)
public/assets/img/       الشعارات والصور
```

## كيف بتشتغل البيانات

- **الحسابات:** الطلاب بجدول `users` (الاسم، البريد، الهاتف، الدولة، الجنس). الإدارة بجدول `admins` وبتدخل من `/admin/login` بحارس (guard) منفصل اسمه `admin`، فحساب الطالب ما بيفتح اللوحة.
- **الدورات:** جداول `categories`، `trainers`، `courses`، `course_modules`، `lessons`، `course_tasks`، `course_files`. الموقع بيقرأ منها عبر `App\Support\Courses` (وإذا الجداول مش موجودة بيرجع لـ `config/courses.php`).
- **الطلاب والتسجيل:** `enrollments` (حالة الطلب: بانتظار، فعّال، موقوف، متخرّج، مرفوض)، `payments`، `certificates`. لما تقبل طلب من اللوحة بتنعمل دفعة مستحقة بسعر الدورة.
- **محتوى الصفحة الرئيسية:** بجدول `site_settings` كمسودة ونسخة منشورة (`App\Support\SiteContent`). التعديل بيتحفظ كمسودة، وما بيظهر بالموقع إلا بعد "نشر".
- **بيانات الأكاديمية (تواصل، سوشال):** من الإعدادات باللوحة، وإذا فاضية من `config/academy.php`.
- **رفع الملفات والصور:** على قرص `public` (`storage/app/public/uploads`)، لهيك لازم `php artisan storage:link`.
- **مسارات اللوحة:** كل التعديلات بتمر على `/admin/api/*` (`App\Http\Controllers\Admin\ApiController`)، وكل رد بيرجع بيانات اللوحة كاملة (`App\Support\AdminData`).

## تعديل المحتوى

- **الدورات ونصوص الصفحة الرئيسية وبيانات التواصل:** من لوحة الإدارة (`/admin`).
- **البيانات الأولية** اللي بتنزل مع `migrate --seed`: `config/courses.php` و`config/academy.php`.
- **الألوان والخطوط:** `resources/css/base/base.css` (المتغيرات في `:root`)

## الخطوات الجاية

- استعادة كلمة السر للطلاب (بدها إعداد بريد)
- إرسال رد الرسائل بالبريد (حاليًا الرد بينحفظ باللوحة بس)
- ملفات PDF للشهادات والفواتير
- ربط محتوى لوحة الطالب (الدروس والتقدّم والمواعيد) بقاعدة البيانات
