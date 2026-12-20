<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** تسجيل طالب بدورة. pending = طلب جديد، active = طالب نشط ... */
class Enrollment extends Model
{
    protected $fillable = ['user_id', 'course_id', 'name', 'phone', 'email', 'note', 'status', 'progress'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /** رقم الطالب الظاهر (HT-24017) */
    public function code(): string
    {
        return 'HT-'.(24000 + $this->id);
    }

    /** حالة الدفع: متأخر لو في دفعة متأخرة، مستحق لو في مستحقة، وإلا مدفوع */
    public function paymentStatus(): string
    {
        $statuses = $this->relationLoaded('payments') ? $this->payments->pluck('status') : $this->payments()->pluck('status');

        return $statuses->contains('late') ? 'late' : ($statuses->contains('due') ? 'due' : 'paid');
    }
}
