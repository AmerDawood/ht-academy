<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = ['invoice_no', 'enrollment_id', 'course_id', 'payer_name', 'amount', 'method', 'status', 'due_date', 'paid_at', 'note'];

    protected function casts(): array
    {
        return ['due_date' => 'date', 'paid_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        // رقم فاتورة تلقائي بعد الحفظ: INV-1001 ...
        static::created(function (Payment $payment) {
            if (! $payment->invoice_no) {
                $payment->forceFill(['invoice_no' => 'INV-'.(1000 + $payment->id)])->saveQuietly();
            }
        });
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
