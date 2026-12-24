<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** إيميل للمدرّب فيه رابط يعيّن منه كلمة السر: دعوة أول مرة، أو «نسيت كلمة السر» */
class TrainerInvite extends Notification
{
    public function __construct(public string $token, public bool $invite = true) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = route('trainer.password', ['token' => $this->token, 'email' => $notifiable->email]);
        $academy = __(config('academy.name'));
        $days = max(1, intdiv((int) config('auth.passwords.trainers.expire'), 1440));

        $mail = (new MailMessage)->greeting(__('أهلاً :name،', ['name' => $notifiable->name]));
        if ($this->invite) {
            return $mail->subject(__('دعوتك كمدرّب في :academy', ['academy' => $academy]))
                ->line(__('انضفت كمدرّب في :academy. عيّن كلمة السر لحسابك عشان تقدر تدخل.', ['academy' => $academy]))
                ->action(__('تعيين كلمة السر'), $url)
                ->line(__('الرابط صالح لمدة :days أيام. بعد ما تعيّن كلمة السر بتدخل ببريدك هذا من صفحة دخول المدرّبين.', ['days' => $days]))
                ->salutation(__('مع التحية،').' '.$academy);
        }

        return $mail->subject(__('تعيين كلمة سر جديدة - :academy', ['academy' => $academy]))
            ->line(__('وصلنا طلب لتعيين كلمة سر جديدة لحسابك كمدرّب.'))
            ->action(__('تعيين كلمة السر'), $url)
            ->line(__('لو ما طلبت هذا، تجاهل الإيميل وكلمة سرك بتضل زي ما هي.'))
            ->salutation(__('مع التحية،').' '.$academy);
    }
}
