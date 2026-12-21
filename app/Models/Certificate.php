<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** شهادة. issued_at فاضي = جاهزة للإصدار */
class Certificate extends Model
{
    protected $fillable = ['number', 'enrollment_id', 'course_id', 'student_name', 'issued_at'];

    protected function casts(): array
    {
        return ['issued_at' => 'date'];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function issue(): void
    {
        $this->issued_at = now();
        $this->save();
        if (! $this->number) {
            $this->forceFill(['number' => sprintf('HT-C-%s-%04d', now()->year, $this->id)])->save();
        }
    }
}
