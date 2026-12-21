<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lesson extends Model
{
    protected $fillable = ['course_module_id', 'title', 'type', 'duration', 'starts_at', 'location', 'video_url', 'description', 'attachment', 'is_free', 'sort'];

    protected function casts(): array
    {
        return ['is_free' => 'boolean', 'starts_at' => 'datetime'];
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(CourseModule::class, 'course_module_id');
    }
}
