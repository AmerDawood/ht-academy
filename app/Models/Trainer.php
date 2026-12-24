<?php

namespace App\Models;

use App\Notifications\TrainerInvite;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Password;

/** مدرّب: بيظهر بصفحات الدورات، وإله حساب دخول (guard: trainer) لما الإدارة تضيف إيميله */
class Trainer extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'title', 'bio', 'photo'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed', 'invited_at' => 'datetime', 'joined_at' => 'datetime'];
    }

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }

    /** حالة الحساب: none بدون إيميل، pending الدعوة انبعتت وما عيّن كلمة سر، active */
    public function accountStatus(): string
    {
        return ! $this->email ? 'none' : ($this->joined_at ? 'active' : 'pending');
    }

    /** بيبعت إيميل فيه رابط تعيين كلمة السر (دعوة أو نسيان). بيرجع false لو الإيميل ما انبعت */
    public function sendSetPasswordLink(bool $invite = true): bool
    {
        if (! $this->email) {
            return false;
        }
        $token = Password::broker('trainers')->createToken($this);
        try {
            $this->notify(new TrainerInvite($token, $invite));
        } catch (\Throwable $e) {
            report($e);

            return false;
        }
        if ($invite) {
            $this->forceFill(['invited_at' => now()])->save();
        }

        return true;
    }

    /** «نسيت كلمة السر» من صفحة دخول المدرّب */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new TrainerInvite($token, false));
    }
}
