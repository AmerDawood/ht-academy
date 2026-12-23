<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * مهمة أو واجب داخل دورة. لو إلها وحدة (course_module_id) بتظهر كخطوة بين دروس الوحدة حسب sort،
 * ولو تابعة لدرس (lesson_id) بتنحط بعده مباشرة. submission_type هو نوع التسليم (KINDS).
 */
class CourseTask extends Model
{
    /** نوع التسليم => [الاسم، الأيقونة] */
    public const KINDS = [
        'file' => ['رفع ملف', 'upload'],
        'video' => ['تسليم فيديو', 'play'],
        'text' => ['إجابة مكتوبة', 'edit'],
        'link' => ['رابط', 'globe'],
        'quiz' => ['اختبار', 'quiz'],
    ];

    protected $fillable = ['course_id', 'course_module_id', 'lesson_id', 'sort', 'title', 'instructions', 'due_date', 'max_grade', 'submission_type', 'allow_late', 'time_limit', 'show_answers', 'attachment'];

    protected function casts(): array
    {
        return ['due_date' => 'date', 'allow_late' => 'boolean', 'show_answers' => 'boolean'];
    }

    public function kind(): string
    {
        return array_key_exists($this->submission_type, self::KINDS) ? $this->submission_type : 'file';
    }

    public function kindLabel(): string
    {
        return __(self::KINDS[$this->kind()][0]);
    }

    public function isQuiz(): bool
    {
        return $this->kind() === 'quiz';
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(TaskQuestion::class)->orderBy('sort')->orderBy('id');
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
