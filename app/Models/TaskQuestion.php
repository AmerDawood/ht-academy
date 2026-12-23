<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * سؤال باختبار. type: single (خيار واحد)، multi (أكثر من خيار)، tf (صح أو خطأ)، short (إجابة قصيرة بيصححها المدرّب).
 * options: نصوص الخيارات، correct: أرقام الخيارات الصحيحة (للـ short: إجابة نموذجية اختيارية للمدرّب).
 */
class TaskQuestion extends Model
{
    public const TYPES = ['single' => 'خيار واحد', 'multi' => 'أكثر من خيار', 'tf' => 'صح أو خطأ', 'short' => 'إجابة قصيرة'];

    protected $fillable = ['course_task_id', 'sort', 'type', 'text', 'options', 'correct', 'points'];

    protected function casts(): array
    {
        return ['options' => 'array', 'correct' => 'array'];
    }

    public function task(): BelongsTo
    {
        return $this->belongsTo(CourseTask::class, 'course_task_id');
    }

    /** الخيارات زي ما بتظهر للطالب (صح أو خطأ إلها خيارين ثابتين) */
    public function choices(): array
    {
        return $this->type === 'tf' ? [__('صح'), __('خطأ')] : array_values($this->options ?? []);
    }

    /** null = بدها تصحيح المدرّب، true/false = صح أو غلط */
    public function check(mixed $answer): ?bool
    {
        if ($this->type === 'short') {
            return null;
        }
        $given = collect((array) $answer)->filter(fn ($v) => $v !== null && $v !== '')->map(fn ($v) => (int) $v)->unique()->sort()->values()->all();
        $right = collect($this->correct ?? [])->map(fn ($v) => (int) $v)->unique()->sort()->values()->all();

        return $given !== [] && $given === $right;
    }
}
