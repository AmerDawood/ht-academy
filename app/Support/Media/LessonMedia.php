<?php

namespace App\Support\Media;

/**
 * مكان حفظ ملفات الدروس (فيديو ومرفقات). اليوم على قرص السيرفر (PublicDiskMedia)،
 * ولما نربط مزوّد فيديو خارجي بنعمل كلاس ثاني بنفس الدوال ونحطه بـ config/uploads.php (lesson_media).
 */
interface LessonMedia
{
    /** بياخد ملف جاهز على السيرفر (مسار كامل) وبيرجع المرجع اللي بينحفظ بعمود lessons.attachment */
    public function put(string $path, string $extension): string;

    /** رابط الملف للعرض أو التحميل */
    public function url(string $ref): string;

    public function delete(string $ref): void;
}
