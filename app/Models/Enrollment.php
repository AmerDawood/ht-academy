<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Http\UploadedFile;

/** تسجيل طالب بدورة. pending = طلب جديد، active = طالب نشط ... */
class Enrollment extends Model
{
    protected $fillable = ['user_id', 'course_id', 'name', 'phone', 'email', 'note', 'receipt', 'receipt_name', 'status', 'progress', 'approved_at', 'completed_at', 'last_step'];

    /** الحالات اللي بيقدر فيها الطالب يفتح محتوى الدورة */
    public const OPEN = ['active', 'graduated'];

    protected function casts(): array
    {
        return ['approved_at' => 'datetime', 'completed_at' => 'datetime'];
    }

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

    public function lessonProgress(): HasMany
    {
        return $this->hasMany(LessonProgress::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(TaskSubmission::class);
    }

    public function certificate(): HasOne
    {
        return $this->hasOne(Certificate::class);
    }

    public function isOpen(): bool
    {
        return in_array($this->status, self::OPEN, true);
    }

    /** قاعدة رفع إشعار الدفع: صورة أو PDF حتى 10 ميغا */
    public const RECEIPT_RULE = 'required|file|mimes:jpg,jpeg,png,webp,heic,pdf|max:10240';

    public const RECEIPT_MESSAGES = ['receipt.required' => 'ارفع صورة إشعار الدفع', 'receipt.mimes' => 'الإشعار لازم يكون صورة أو PDF', 'receipt.max' => 'حجم الملف أكبر من 10 ميغا', 'receipt.*' => 'ارفع صورة إشعار الدفع'];

    /** بيخزّن إشعار الدفع على القرص الخاص */
    public static function storeReceipt(UploadedFile $file): array
    {
        return ['receipt' => $file->store('receipts', 'local'), 'receipt_name' => $file->getClientOriginalName()];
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
