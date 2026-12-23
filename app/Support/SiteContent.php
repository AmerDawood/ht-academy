<?php

namespace App\Support;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * محتوى الموقع اللي بتتحكم فيه الإدارة (صفحة «محتوى الموقع» بلوحة الإدارة).
 *
 * كل قسم: id، t (الاسم)، en، on (ظاهر/مخفي)، fx (ثابت: ما بينخفى ولا بيتحرك)، d (وصف)،
 * f: الحقول [المفتاح, العنوان, النوع, القيمة] والنوع text | textarea | link | image | select | number
 * l: عناصر قابلة للترتيب والإخفاء {t, s, tag, img, ic, k, on}، lt عنوانها، la نص زر الإضافة.
 *
 * في نسختين: مسودة (draft) بتتعدل من اللوحة، ومنشورة (published) هي اللي بتظهر بالموقع.
 */
class SiteContent
{
    /** أقسام الصفحة الرئيسية اللي بتترتب (الباقي ثابت: nav, ann, footer) */
    public const HOME = ['hero', 'trending', 'courses', 'journey', 'about', 'faq', 'cta'];

    public static function defaults(): array
    {
        $faq = array_map(fn ($q) => ['t' => $q[0], 's' => $q[1], 'on' => 1], config('courses.faq', []));
        $photos = ['10' => 'تدريب الإنعاش', '02' => 'إجراء سريري', '03' => 'الفريق الطبي', '04' => 'متدرّبو الأكاديمية', '05' => 'المختبر', '06' => 'الأجهزة الطبية', '07' => 'استشارة', '08' => 'فحص سريري', '09' => 'أدوات سريرية', '01' => 'كادر طبي'];

        return [
            ['id' => 'nav', 't' => 'الشريط العلوي', 'en' => 'Navbar', 'on' => 1, 'fx' => 1, 'd' => 'روابط القائمة وزري الدخول والتسجيل',
                'f' => [['login', 'نص زر الدخول', 'text', 'تسجيل الدخول'], ['cta', 'نص زر التسجيل', 'text', 'أنشئ حسابك']],
                'lt' => 'روابط القائمة', 'la' => 'إضافة رابط',
                'l' => [
                    ['t' => 'الرئيسية', 'tag' => '/', 'on' => 1], ['t' => 'الدورات', 'tag' => '/courses', 'on' => 1],
                    ['t' => 'من نحن', 'tag' => '/#about', 'on' => 1], ['t' => 'رحلة التعلّم', 'tag' => '/#journey', 'on' => 1],
                    ['t' => 'تواصل معنا', 'tag' => '/contact', 'on' => 1],
                ]],
            ['id' => 'ann', 't' => 'شريط الإعلان', 'en' => 'Announcement', 'on' => 1, 'd' => 'إعلان التسجيل تحت الدورات الأكثر طلبًا',
                'f' => [['title', 'نص الإعلان', 'text', 'باب التسجيل مفتوح الآن!'], ['deadline', 'الموعد', 'text', 'يُغلق التسجيل خلال هذا الشهر'], ['course', 'الدورة المرتبطة', 'select', 'bls'], ['text', 'السطر الثاني (:course = اسم الدورة)', 'text', 'احجز مقعدك في دورة «:course» قبل ما تكتمل الدفعة.']]],
            ['id' => 'hero', 't' => 'القسم الرئيسي', 'en' => 'Hero', 'on' => 1, 'fx' => 1, 'd' => 'العنوان الكبير والأزرار وصور الخلفية المتحركة',
                'f' => [['badge', 'الشارة الصغيرة', 'text', 'تدريب طبي عملي، نظري وتطبيقي'], ['h1', 'العنوان', 'text', 'مهارتك الطبية'], ['hl', 'الجزء المميّز من العنوان', 'text', 'تبدأ بخطوة'],
                    ['sub', 'الوصف', 'textarea', 'تعلّم، تدرّب، واحصل على شهادتك.'], ['b1', 'الزر الأول', 'text', 'سجّل الآن'], ['b1l', 'رابطه', 'link', '/register'],
                    ['b2', 'الزر الثاني', 'text', 'اكتشف الدورات'], ['b2l', 'رابطه', 'link', '#courses'], ['ph', 'نص خانة البحث', 'text', 'ابحث عن دورة: الإسعافات الأولية، سحب الدم، ECG']],
                'lt' => 'صور الخلفية المتحركة', 'la' => 'إضافة صورة', 'img' => 1,
                'l' => array_map(fn ($k, $t) => ['t' => $t, 'img' => (string) $k, 'on' => 1], array_keys($photos), $photos)],
            ['id' => 'trending', 't' => 'الأكثر طلبًا', 'en' => 'Trending', 'on' => 1, 'd' => 'شريط الدورات المميّزة (بتختارها من صفحة الدورة: «دورة مميّزة»)',
                'f' => [['title', 'عنوان القسم', 'text', 'الأكثر طلبًا الآن']]],
            ['id' => 'courses', 't' => 'قسم الدورات', 'en' => 'Courses', 'on' => 1, 'd' => 'شبكة الدورات مع فلتر التخصصات',
                'f' => [['tag', 'الوسم الصغير', 'text', 'الدورات المتاحة'], ['title', 'العنوان', 'text', 'اختر دورتك وابدأ التدريب.'], ['text', 'الوصف', 'textarea', 'برامج قصيرة ومكثفة بمنهج واضح وتدريب عملي، تؤهلك لسوق العمل الصحي.'],
                    ['btn', 'نص زر كل الدورات', 'text', 'عرض كل الدورات'], ['note', 'ملاحظة صغيرة تحت الدورات (فاضية = بتختفي)', 'text', 'الدورات والأسعار والمدد المعروضة بيانات تجريبية للعرض.']]],
            ['id' => 'journey', 't' => 'رحلة التعلّم', 'en' => 'Journey', 'on' => 1, 'd' => 'خطوات التسجيل حتى الشهادة',
                'f' => [['tag', 'الوسم الصغير', 'text', 'رحلة التعلّم'], ['title', 'العنوان', 'text', 'من التسجيل حتى الشهادة.'], ['text', 'الوصف', 'textarea', 'خمس خطوات واضحة، وكل خطوة بتتابعها من لوحتك.']],
                'lt' => 'الخطوات', 'la' => 'إضافة خطوة',
                'l' => [
                    ['k' => 1, 't' => 'اختر دورتك وسجّل', 's' => 'تصفّح الدورات حسب التخصص والنمط، واختر الدفعة والموعد اللي بناسبك.', 'on' => 1],
                    ['k' => 2, 't' => 'تعلّم الأساس النظري', 's' => 'محاضرات قصيرة ومنظمة، حضورية أو أونلاين، مع مواد ومراجع متاحة دائمًا في لوحتك.', 'on' => 1],
                    ['k' => 3, 't' => 'طبّق في مختبر المهارات', 's' => 'تدريب عملي على دمى ومحاكيات وأدوات حقيقية، بمجموعات صغيرة وإشراف مباشر.', 'on' => 1],
                    ['k' => 4, 't' => 'اجتز التقييم', 's' => 'اختبار نظري قصير وتقييم عملي للمهارة، والنتيجة بتظهر مباشرة في لوحتك. جرّب السؤال.', 'on' => 1],
                    ['k' => 5, 't' => 'استلم شهادتك الموثّقة', 's' => 'شهادة باسمك برقم ورمز QR، يتحقق منها صاحب العمل إلكترونيًا، وبتضل محفوظة في حسابك.', 'on' => 1],
                ]],
            ['id' => 'about', 't' => 'من نحن', 'en' => 'About', 'on' => 1, 'd' => 'تعريف بالأكاديمية مع صورة ومزايا',
                'f' => [['tag', 'الوسم الصغير', 'text', 'من نحن'], ['title', 'العنوان', 'text', 'مؤسسة تدريبية تصنع كوادر صحية جاهزة للميدان.'],
                    ['lead', 'الفقرة الأولى', 'textarea', 'أكاديمية حسن الطهراوي للتدريب والتأهيل الطبي مؤسسة تدريبية مقرّها غزة، تُعِدّ الكوادر الصحية في التمريض والإسعافات الأولية والمجالات الطبية المساندة.'],
                    ['p1', 'الفقرة الثانية', 'textarea', 'نؤمن أن المهارة الطبية لا تُكتسب من الكتاب وحده، لذلك نبني برامجنا على توازن مدروس بين التعلّم النظري والتطبيق العملي، على يد مدرّبين يمارسون المهنة.'],
                    ['p2', 'الفقرة الثالثة', 'textarea', 'هدفنا أن يخرج المتدرّب جاهزًا لسوق العمل الصحي: واثقًا بمهارته، ملتزمًا بأخلاقيات المهنة، وقادرًا على خدمة مجتمعه.'],
                    ['img', 'الصورة', 'image', 'about.webp'], ['badge', 'عنوان الشارة على الصورة', 'text', 'مدرّبون من الميدان'], ['badge_s', 'نص الشارة', 'text', 'تدريب عملي بإشراف مباشر']],
                'lt' => 'المزايا', 'la' => 'إضافة ميزة',
                'l' => [
                    ['t' => 'تدريب عملي', 's' => 'على المهارات السريرية الأساسية', 'ic' => 'steth', 'on' => 1],
                    ['t' => 'حضوري وعن بُعد', 's' => 'ومدمج بمواعيد مرنة', 'ic' => 'layers', 'on' => 1],
                    ['t' => 'شهادة موثّقة', 's' => 'برقم ورمز تحقق إلكتروني', 'ic' => 'qr', 'on' => 1],
                    ['t' => 'محتوى عربي', 's' => 'واضح ويصل لكل متدرّب', 'ic' => 'book', 'on' => 1],
                ]],
            ['id' => 'faq', 't' => 'الأسئلة الشائعة', 'en' => 'FAQ', 'on' => 1, 'd' => 'أسئلة وأجوبة',
                'f' => [['tag', 'الوسم الصغير', 'text', 'الأسئلة الشائعة'], ['title', 'العنوان', 'text', 'عندك سؤال؟'], ['text', 'الوصف', 'textarea', 'إذا ما لقيت جوابك هون، تواصل معنا ومنرد عليك بأسرع وقت.']],
                'lt' => 'الأسئلة', 'la' => 'إضافة سؤال', 'l' => $faq],
            ['id' => 'cta', 't' => 'بانر التسجيل', 'en' => 'CTA', 'on' => 1, 'd' => 'دعوة للتسجيل آخر الصفحة',
                'f' => [['title', 'العنوان', 'text', 'جاهز تبدأ رحلتك الطبية؟'], ['sub', 'الوصف', 'text', 'أنشئ حسابك خلال دقيقة، واختر دورتك الأولى.'],
                    ['b1', 'الزر الأول', 'text', 'أنشئ حسابك'], ['b1l', 'رابطه', 'link', '/register'], ['b2', 'الزر الثاني', 'text', 'تصفّح الدورات'], ['b2l', 'رابطه', 'link', '/courses']]],
            ['id' => 'footer', 't' => 'الفوتر', 'en' => 'Footer', 'on' => 1, 'fx' => 1, 'd' => 'نبذة وحسابات التواصل (أرقام التواصل من الإعدادات)',
                'f' => [['about', 'نبذة قصيرة', 'textarea', config('academy.about')], ['rights', 'نص الحقوق', 'text', 'جميع الحقوق محفوظة.'], ['note', 'ملاحظة تحت بيانات التواصل (فاضية = بتختفي)', 'text', 'بيانات التواصل تجريبية وتُستبدل بالفعلية.']],
                'lt' => 'حسابات التواصل الاجتماعي', 'la' => 'إضافة حساب',
                'l' => array_map(fn ($s) => ['t' => $s['label'], 'tag' => $s['url'], 'ic' => $s['icon'], 'on' => 1], config('academy.social', []))],
        ];
    }

    /** يضيف أي قسم أو حقل جديد من القيم الافتراضية لمحتوى محفوظ قديم */
    public static function normalize(?array $sections): array
    {
        $defaults = collect(static::defaults())->keyBy('id');
        if (! $sections) {
            return $defaults->values()->all();
        }
        $out = [];
        foreach ($sections as $section) {
            $def = $defaults->pull($section['id'] ?? '');
            if (! $def) {
                continue;
            }
            $values = collect($section['f'] ?? [])->mapWithKeys(fn ($f) => [$f[0] => $f[3] ?? '']);
            // صورة انحذفت من لوحة الإدارة بترجع للصورة الأصلية
            $def['f'] = array_map(fn ($f) => [$f[0], $f[1], $f[2], $values->has($f[0]) && ($f[2] !== 'image' || (string) $values[$f[0]] !== '') ? (string) $values[$f[0]] : $f[3]], $def['f']);
            $def['on'] = ! empty($def['fx']) ? 1 : (int) ! empty($section['on']);
            if (isset($def['l'])) {
                $def['l'] = array_values(array_map(fn ($i) => array_merge(['t' => '', 'on' => 1], array_intersect_key((array) $i, array_flip(['t', 's', 'tag', 'img', 'ic', 'k', 'on']))), $section['l'] ?? []));
            }
            $out[] = $def;
        }

        return [...$out, ...$defaults->values()->all()];
    }

    public static function draft(): array
    {
        return static::normalize(static::read('content.draft') ?? static::read('content.published'));
    }

    public static function published(): array
    {
        return static::normalize(static::read('content.published'));
    }

    public static function meta(): array
    {
        return static::read('content.meta') ?? [];
    }

    public static function saveDraft(array $sections): void
    {
        SiteSetting::put('content.draft', static::normalize($sections));
    }

    public static function publish(string $by): void
    {
        SiteSetting::put('content.published', static::draft());
        SiteSetting::put('content.meta', ['at' => now()->toIso8601String(), 'by' => $by]);
    }

    public static function revert(): void
    {
        SiteSetting::put('content.draft', static::normalize(static::read('content.published')));
    }

    public static function isDirty(): bool
    {
        return static::draft() != static::normalize(static::read('content.published'));
    }

    /** قسم منشور جاهز للعرض: on، f (القيم حسب المفتاح)، l (العناصر الظاهرة بس) */
    public static function section(string $id): array
    {
        $s = collect(static::published())->firstWhere('id', $id) ?? [];

        // بالإنجليزي: النصوص بتترجم من القاموس (lang/en.json)، والروابط والصور بتضل زي ما هي
        $f = collect($s['f'] ?? [])->mapWithKeys(fn ($f) => [$f[0] => in_array($f[2], ['link', 'image', 'select'], true) ? $f[3] : Lang::t($f[3])])->all();

        return [
            'on' => (bool) ($s['on'] ?? false),
            'f' => $f,
            'l' => Lang::deep(array_values(array_filter($s['l'] ?? [], fn ($i) => ! empty($i['on'])))),
        ];
    }

    /** أقسام الصفحة الرئيسية الظاهرة بالترتيب */
    public static function homeOrder(): array
    {
        return collect(static::published())->filter(fn ($s) => in_array($s['id'], static::HOME) && $s['on'])->pluck('id')->values()->all();
    }

    /** بيانات الأكاديمية (التواصل) من الإعدادات، وإلا من config/academy.php */
    public static function academy(): array
    {
        $saved = static::read('academy') ?? [];

        return array_merge([
            'full_name' => config('academy.full_name'),
            'phone' => config('academy.contact.phone'),
            'whatsapp' => config('academy.contact.whatsapp'),
            'email' => config('academy.contact.email'),
            'address' => config('academy.contact.address'),
            'hours' => config('academy.contact.hours'),
            'currency' => 'شيكل (₪)',
            'payment' => 'حوّل رسوم الدورة على حساب الأكاديمية، وصوّر إشعار التحويل وارفعه مع طلبك. لتفاصيل الحساب أو أي سؤال عن الدفع تواصل معنا على واتساب.',
        ], array_filter($saved, fn ($v) => $v !== null && $v !== ''));
    }

    /** بيانات الأكاديمية للعرض بالموقع (مترجمة بالإنجليزي). لوحة الإدارة بتاخد academy() زي ما هي */
    public static function academyShown(): array
    {
        return Lang::deep(static::academy(), ['phone', 'whatsapp', 'email']);
    }

    /** رابط من نص: /path أو #anchor أو رابط كامل */
    public static function link(?string $tag): string
    {
        $tag = trim((string) $tag);
        if ($tag === '' || $tag === '/') {
            return route('home');
        }
        if (str_starts_with($tag, '#')) {
            return route('home').$tag;
        }
        if (str_starts_with($tag, '/')) {
            return url($tag);
        }

        return preg_match('#^(https?:|mailto:|tel:)#', $tag) ? $tag : 'https://'.$tag;
    }

    /** رابط صورة: uploads/... (مرفوعة) أو رقم صورة جاهزة أو اسم ملف من public/assets/img */
    public static function image(?string $value, bool $small = true): string
    {
        $value = (string) $value;
        if (preg_match('#^(https?:)?//#', $value)) {
            return $value;
        }
        if (str_starts_with($value, 'uploads/')) {
            return Storage::disk('public')->url($value);
        }
        if (preg_match('/^\d{1,2}$/', $value)) {
            return asset('assets/img/photos/'.str_pad($value, 2, '0', STR_PAD_LEFT).($small ? '-s' : '').'.webp');
        }

        return asset('assets/img/'.($value ?: 'about.webp'));
    }

    private static function read(string $key): ?array
    {
        try {
            return SiteSetting::get($key);
        } catch (Throwable) {
            return null; // قاعدة البيانات مش جاهزة: بنرجع للقيم الافتراضية
        }
    }
}
