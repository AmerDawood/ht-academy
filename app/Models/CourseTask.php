<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** مهمة أو واجب داخل دورة. لو إلها وحدة (course_module_id) بتظهر كخطوة بين دروس الوحدة حسب sort */
class CourseTask extends Model
{
    protected $fillable = ['course_id', 'course_module_id', 'sort', 'title', 'instructions', 'due_date', 'max_grade', 'submission_type', 'allow_late', 'attachment'];

    protected function casts(): array
    {
        return ['due_date' => 'date', 'allow_late' => 'boolean'];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(CourseModule::class, 'course_module_id');
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(TaskSubmission::class);
    }
}
