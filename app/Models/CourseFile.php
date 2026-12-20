<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** ملف مرفوع لدورة (بيتخزن على قرص public) */
class CourseFile extends Model
{
    protected $fillable = ['course_id', 'name', 'path', 'ext', 'size'];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
