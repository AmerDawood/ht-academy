<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** مهمة أو واجب داخل دورة */
class CourseTask extends Model
{
    protected $fillable = ['course_id', 'title', 'instructions', 'due_date', 'max_grade', 'submission_type', 'allow_late', 'attachment'];

    protected function casts(): array
    {
        return ['due_date' => 'date', 'allow_late' => 'boolean'];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
