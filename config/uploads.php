<?php

use App\Support\Media\PublicDiskMedia;

/*
 * حدود رفع ملفات الدروس. الفيديو بينرفع على قطع صغيرة (ChunkedUpload) عشان يمشي حتى لو السيرفر حاطط
 * upload_max_filesize أو post_max_size صغار، فالحد الحقيقي هون مش بـ php.ini.
 *
 * لما ننتقل لمزوّد فيديو خارجي: بنعمل كلاس جديد بيطبّق App\Support\Media\LessonMedia ونحط اسمه بـ LESSON_MEDIA_DRIVER.
 */
return [
    // أكبر حجم لفيديو الدرس (ميغا)
    'lesson_video_mb' => (int) env('LESSON_VIDEO_MAX_MB', 1024),

    // أكبر حجم لمرفق الدرس من باقي الأنواع (PDF، عرض…)
    'lesson_file_mb' => (int) env('LESSON_FILE_MAX_MB', 200),

    // حجم القطعة الواحدة (ميغا). فاضي = تلقائي حسب حدود PHP بالسيرفر، وبحد أقصى 8 ميغا
    'chunk_mb' => env('UPLOAD_CHUNK_MB') ? (float) env('UPLOAD_CHUNK_MB') : null,

    // الرفع اللي ما كمل بينمسح بعد هالمدة (ساعات)
    'stale_hours' => 24,

    // وين بتنحفظ ملفات الدروس
    'lesson_media' => env('LESSON_MEDIA_DRIVER', PublicDiskMedia::class),
    'lesson_disk' => env('LESSON_MEDIA_DISK', 'public'),
    'lesson_dir' => 'uploads/lessons',
];
