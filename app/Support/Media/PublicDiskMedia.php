<?php

namespace App\Support\Media;

use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** ملفات الدروس على قرص public (storage/app/public/uploads/lessons، بتظهر تحت /storage) */
class PublicDiskMedia implements LessonMedia
{
    private function disk()
    {
        return Storage::disk(config('uploads.lesson_disk', 'public'));
    }

    public function put(string $path, string $extension): string
    {
        $ref = trim(config('uploads.lesson_dir', 'uploads/lessons'), '/').'/'.Str::random(40).'.'.$extension;
        $disk = $this->disk();
        // على قرص محلي بننقل الملف نقل (سريع حتى لو جيجا)، غير هيك بنبعثه stream
        if (config('filesystems.disks.'.config('uploads.lesson_disk', 'public').'.driver') === 'local') {
            $target = $disk->path($ref);
            @mkdir(dirname($target), 0755, true);
            if (@rename($path, $target) || (@copy($path, $target) && (@unlink($path) || true))) {
                @chmod($target, 0644);

                return $ref;
            }
        }
        $disk->putFileAs(dirname($ref), new File($path), basename($ref));
        @unlink($path);

        return $ref;
    }

    public function url(string $ref): string
    {
        return $this->disk()->url($ref);
    }

    public function delete(string $ref): void
    {
        $this->disk()->delete($ref);
    }
}
