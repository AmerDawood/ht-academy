<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Admin\ApiController as AdminApi;
use App\Models\Course;
use App\Support\TrainerData;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * تعديلات لوحة المدرّب (/trainer/api/...): نفس عمليات «إدارة الدورة» بلوحة الإدارة (الوحدات، الدروس، المهام، الملفات، التصحيح)
 * بس على دورات المدرّب نفسه. الدورة بالـ slug بتنفحص هون، والعناصر الثانية (وحدة، درس، مهمة، ملف، تسليم) بيفحصها
 * App\Http\Middleware\TrainerOwnsCourse. أي دورة لمدرّب ثاني بترجع 404.
 * كل رد بيرجع بيانات لوحة المدرّب كاملة (TrainerData).
 */
class ApiController extends AdminApi
{
    protected function ok(Request $request, array $extra = []): JsonResponse
    {
        return response()->json(TrainerData::boot($request->user('trainer')) + $extra);
    }

    protected function uploader(Request $request): string
    {
        return 'trainer:'.$request->user('trainer')?->id;
    }

    protected function course(string $slug): Course
    {
        return Course::where('slug', $slug)->where('trainer_id', auth('trainer')->id())->firstOrFail();
    }

    /**
     * المدرّب بيعدّل محتوى صفحة الدورة فقط: الوصف، شو بيتعلّم الطالب، لمين الدورة، المتطلبات.
     * الاسم والتصنيف والسعر والساعات والنشر والصورة وتعيين المدرّب من الإدارة.
     */
    public function courseUpdate(Request $request, string $slug): JsonResponse
    {
        $c = $this->course($slug);
        $d = $request->validate(['d' => 'nullable|string|max:20000', 'learn' => 'nullable|string|max:20000', 'who' => 'nullable|string|max:20000', 'req' => 'nullable|string|max:20000']);
        if (array_key_exists('d', $d)) {
            $c->description = $d['d'];
        }
        if (array_key_exists('req', $d)) {
            $c->requirements = $d['req'];
        }
        if (array_key_exists('learn', $d)) {
            $c->learn = $this->lines($d['learn']);
        }
        if (array_key_exists('who', $d)) {
            $c->audience = $this->lines($d['who']);
        }
        $c->save();

        return $this->ok($request);
    }
}
