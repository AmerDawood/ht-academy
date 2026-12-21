<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseModule extends Model
{
    protected $fillable = ['course_id', 'title', 'sort'];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->orderBy('sort');
    }

    /** المهام اللي انحطت داخل الوحدة (بتترتب مع الدروس) */
    public function tasks(): HasMany
    {
        return $this->hasMany(CourseTask::class)->orderBy('sort');
    }

    /** الترتيب الجاي لخطوة جديدة (الدروس والمهام بيتشاركوا نفس الترتيب) */
    public function nextSort(): int
    {
        return max((int) $this->lessons()->max('sort'), (int) $this->tasks()->max('sort')) + 1;
    }
}
