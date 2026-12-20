<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Course;
use App\Models\SiteSetting;
use App\Support\SiteContent;
use Illuminate\Database\Seeder;

/** بينقل الدورات والتصنيفات من config/courses.php لقاعدة البيانات، وبيجهّز محتوى الموقع. بيشتغل أكثر من مرة بدون تكرار. */
class AcademySeeder extends Seeder
{
    private const LOOK = [
        'emergency' => ['heart', '#d64545', 'الإسعاف الأولي والإنعاش والتعامل مع الطوارئ'],
        'nursing' => ['steth', '#038d99', 'المهارات السريرية والعناية بالمرضى'],
        'lab' => ['flask', '#6a4ce2', 'سحب العينات وأساسيات العمل في المختبر'],
        'public' => ['shield', '#1d8a52', 'التعقيم ومكافحة العدوى والسلامة'],
        'special' => ['star', '#c77a0a', 'تخطيط القلب ورعاية الأم والطفل'],
        'care' => ['users', '#2f6f8a', 'رعاية المسنين والإسعاف النفسي'],
    ];

    public function run(): void
    {
        foreach (config('courses.categories', []) as $i => $cat) {
            [$icon, $color, $desc] = self::LOOK[$cat['id']] ?? ['grid', '#038d99', null];
            Category::firstOrCreate(['slug' => $cat['id']], ['name' => $cat['t'], 'icon' => $icon, 'color' => $color, 'description' => $desc, 'sort' => $i]);
        }

        $cats = Category::pluck('id', 'slug');
        foreach (config('courses.courses', []) as $i => $c) {
            if (Course::where('slug', $c['id'])->exists()) {
                continue;
            }
            $course = Course::create([
                'slug' => $c['id'], 'title' => $c['t'], 'title_en' => $c['en'] ?? null, 'category_id' => $cats[$c['cat']] ?? null,
                'level' => $c['lvl'], 'mode' => $c['mode'], 'hours' => $c['hours'], 'weeks' => $c['weeks'] ?? 1, 'price' => $c['price'],
                'image' => $c['img'], 'description' => $c['d'] ?? null, 'learn' => $c['learn'] ?? [], 'audience' => $c['who'] ?? [],
                'requirements' => $c['req'] ?? null, 'status' => 'published', 'featured_rank' => $c['hot'] ?? null, 'sort' => $i,
            ]);
            foreach ($c['mods'] ?? [] as $m => [$title, $lessons]) {
                $module = $course->modules()->create(['title' => $title, 'sort' => $m]);
                foreach ($lessons as $l => $lesson) {
                    $module->lessons()->create(['title' => $lesson, 'type' => 'video', 'sort' => $l, 'is_free' => $m === 0 && $l === 0]);
                }
            }
        }

        if (! SiteSetting::find('content.published')) {
            SiteSetting::put('content.published', SiteContent::defaults());
            SiteSetting::put('content.draft', SiteContent::defaults());
        }
    }
}
