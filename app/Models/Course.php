<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Support\Facades\Storage;

class Course extends Model
{
    protected $fillable = [
        'slug', 'title', 'title_en', 'category_id', 'trainer_id', 'level', 'mode', 'hours', 'weeks', 'price',
        'image', 'description', 'learn', 'audience', 'requirements', 'status', 'featured_rank', 'sort',
    ];

    protected function casts(): array
    {
        return ['learn' => 'array', 'audience' => 'array'];
    }

    /** الدورات الظاهرة بالموقع (منشورة أو التسجيل فيها مغلق) */
    public function scopeVisible(Builder $query): void
    {
        $query->whereIn('status', ['published', 'closed']);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function trainer(): BelongsTo
    {
        return $this->belongsTo(Trainer::class);
    }

    public function modules(): HasMany
    {
        return $this->hasMany(CourseModule::class)->orderBy('sort');
    }

    public function lessons(): HasManyThrough
    {
        return $this->hasManyThrough(Lesson::class, CourseModule::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(CourseTask::class)->latest('id');
    }

    public function files(): HasMany
    {
        return $this->hasMany(CourseFile::class)->latest('id');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /** رابط الصورة: رقم صورة جاهزة (01..10) أو صورة مرفوعة */
    public function imageUrl(bool $small = true): string
    {
        return static::photoUrl($this->image, $small);
    }

    public static function photoUrl(?string $image, bool $small = true): string
    {
        if ($image && str_contains($image, '/')) {
            return Storage::disk('public')->url($image);
        }

        return asset('assets/img/photos/'.($image ?: '04').($small ? '-s' : '').'.webp');
    }
}
