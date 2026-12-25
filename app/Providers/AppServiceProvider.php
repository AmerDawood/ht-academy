<?php

namespace App\Providers;

use App\Support\Media\LessonMedia;
use App\Support\Media\PublicDiskMedia;
use Illuminate\Foundation\Events\LocaleUpdated;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // مكان ملفات الدروس (قرص السيرفر اليوم، مزوّد فيديو خارجي بعدين): config/uploads.php
        $this->app->bind(LessonMedia::class, fn ($app) => $app->make(config('uploads.lesson_media', PublicDiskMedia::class)));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // النصوص مكتوبة بالعربي والمفتاح بـ lang/en.json هو النص العربي نفسه.
        // بالعربي ما بدنا نرجع للإنجليزي لما نص ما إله ترجمة عربية، فالاحتياطي للعربي هو العربي.
        $sync = function (string $locale) {
            $this->app['translator']->setFallback($locale === 'ar' ? 'ar' : config('app.fallback_locale', 'en'));
            Carbon::setLocale($locale);
        };
        $sync($this->app->getLocale());
        Event::listen(LocaleUpdated::class, fn (LocaleUpdated $e) => $sync($e->locale));
    }
}
