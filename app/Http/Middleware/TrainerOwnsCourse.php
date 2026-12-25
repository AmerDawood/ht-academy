<?php

namespace App\Http\Middleware;

use App\Models\Course;
use App\Models\CourseFile;
use App\Models\CourseModule;
use App\Models\CourseTask;
use App\Models\Lesson;
use App\Models\TaskSubmission;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * لوحة المدرّب: أي وحدة أو درس أو مهمة أو ملف أو تسليم بالرابط لازم يكون من دورة المدرّب الداخل.
 * غير هيك 404 (ما بنكشف إنه موجود).
 */
class TrainerOwnsCourse
{
    public function handle(Request $request, Closure $next): Response
    {
        $trainer = $request->user('trainer');
        abort_unless($trainer, 401);

        foreach ($request->route()?->parameters() ?? [] as $param) {
            $courseId = match (true) {
                $param instanceof CourseModule, $param instanceof CourseTask, $param instanceof CourseFile => $param->course_id,
                $param instanceof Lesson => $param->module?->course_id,
                $param instanceof TaskSubmission => $param->task?->course_id,
                default => false,
            };
            if ($courseId === false) {
                continue;
            }
            abort_unless($courseId && Course::whereKey($courseId)->where('trainer_id', $trainer->id)->exists(), 404);
        }

        return $next($request);
    }
}
