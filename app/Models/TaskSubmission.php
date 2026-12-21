<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** تسليم الطالب لمهمة: نص و/أو ملف (على القرص الخاص)، والعلامة وملاحظات المدرّب */
class TaskSubmission extends Model
{
    protected $fillable = ['enrollment_id', 'course_task_id', 'body', 'file', 'file_name', 'grade', 'feedback', 'submitted_at', 'graded_at'];

    protected function casts(): array
    {
        return ['submitted_at' => 'datetime', 'graded_at' => 'datetime'];
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function task(): BelongsTo
    {
        return $this->belongsTo(CourseTask::class, 'course_task_id');
    }

    public function isGraded(): bool
    {
        return $this->graded_at !== null;
    }
}
