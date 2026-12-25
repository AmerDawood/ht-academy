<?php

namespace App\Support\Media;

use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use Symfony\Component\Mime\MimeTypes;

/**
 * رفع ملف كبير على قطع. المتصفح بيبعث القطع بالترتيب (offset = اللي وصل لهلأ)، والسيرفر بيلزقها بملف واحد.
 * لو انقطع النت بيرجع يكمّل من آخر قطعة وصلت (رد 409 فيه received). لما يكمل الملف بيرجع token
 * بينبعت مع فورم الدرس بدل الملف نفسه. كل رفع مربوط بالحساب اللي بلّشه.
 */
class ChunkedUpload
{
    private const ID = '/^[A-Za-z0-9_-]{16,64}$/';

    /** صيغ الفيديو اللي المتصفح بيشغّلها */
    public const VIDEO_EXT = ['mp4', 'm4v', 'mov', 'webm', 'ogv', 'ogg'];

    private const UNSAFE_EXT = ['php', 'php3', 'php4', 'php5', 'php7', 'php8', 'phtml', 'phar', 'pht', 'phps', 'htaccess', 'htm', 'html', 'shtml', 'xhtml', 'svg', 'svgz', 'js', 'mjs', 'cgi', 'pl', 'py', 'sh', 'asp', 'aspx', 'jsp', 'exe', 'bat'];

    public static function dir(): string
    {
        return storage_path('app/private/chunks');
    }

    /** حجم القطعة اللي بيبعثها المتصفح (بايت): أصغر من حدود PHP بالسيرفر بشوي، وبحد أقصى 8 ميغا */
    public static function chunkBytes(): int
    {
        if ($mb = config('uploads.chunk_mb')) {
            return max(256 * 1024, (int) ($mb * 1048576));
        }
        $limits = array_filter([self::iniBytes('upload_max_filesize'), self::iniBytes('post_max_size')]);
        $max = $limits ? min($limits) : 2 * 1048576;

        return (int) max(256 * 1024, min(8 * 1048576, $max - 128 * 1024));
    }

    public static function iniBytes(string $key): int
    {
        $v = trim((string) ini_get($key));
        if ($v === '' || $v === '0' || $v === '-1') {
            return 0;
        }
        $n = (float) $v;

        return (int) match (strtolower(substr($v, -1))) {
            'g' => $n * 1073741824, 'm' => $n * 1048576, 'k' => $n * 1024, default => $n,
        };
    }

    /** اللي بتحتاجه الواجهة: حجم القطعة (بايت) وحد الفيديو والملف (ميغا) */
    public static function client(): array
    {
        return ['chunk' => self::chunkBytes(), 'video' => (int) config('uploads.lesson_video_mb'), 'file' => (int) config('uploads.lesson_file_mb'), 'ext' => self::VIDEO_EXT];
    }

    public static function maxBytes(): int
    {
        return max(config('uploads.lesson_video_mb'), config('uploads.lesson_file_mb')) * 1048576;
    }

    /** بيستقبل قطعة. بيرجع ['received' => n] أو ['done' => true, 'token' => id] لما يكمل الملف */
    public static function receive(array $d, UploadedFile $chunk, string $owner): array
    {
        $id = $d['id'];
        $dir = self::dir();
        @mkdir($dir, 0700, true);
        $part = "$dir/$id.part";
        $metaFile = "$dir/$id.json";
        $offset = (int) $d['offset'];
        $size = (int) $d['size'];

        if ($offset === 0) {
            self::sweep();
            $old = self::meta($id);
            if ($old && $old['owner'] !== $owner) {
                abort(409);
            }
            file_put_contents($metaFile, json_encode(['owner' => $owner, 'name' => $d['name'], 'size' => $size, 'at' => time()]));
            file_put_contents($part, '');
        }
        $meta = self::meta($id);
        abort_unless($meta && $meta['owner'] === $owner && (int) $meta['size'] === $size, 404);

        clearstatcache(true, $part);
        $have = is_file($part) ? filesize($part) : 0;
        if ($have !== $offset) {
            return ['received' => $have, 'mismatch' => true];
        }
        if ($offset + $chunk->getSize() > $size) {
            self::forget($id);
            throw ValidationException::withMessages(['file' => __('الملف وصل ناقص أو زيادة، جرّب ترفعه مرة ثانية.')]);
        }

        $in = fopen($chunk->getRealPath(), 'rb');
        $out = fopen($part, 'ab');
        stream_copy_to_stream($in, $out);
        fclose($in);
        fclose($out);
        clearstatcache(true, $part);
        $have = filesize($part);

        return $have >= $size ? ['received' => $have, 'done' => true, 'token' => $id] : ['received' => $have];
    }

    /** الملف المكتمل اللي رجع رقمه للمتصفح: ['path', 'name', 'size', 'mime'] أو null */
    public static function complete(?string $token, string $owner): ?array
    {
        if (! $token || ! preg_match(self::ID, $token)) {
            return null;
        }
        $meta = self::meta($token);
        $part = self::dir()."/$token.part";
        if (! $meta || $meta['owner'] !== $owner || ! is_file($part)) {
            return null;
        }
        clearstatcache(true, $part);
        if (filesize($part) !== (int) $meta['size']) {
            return null;
        }
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($part) ?: 'application/octet-stream';

        return ['path' => $part, 'name' => (string) $meta['name'], 'size' => (int) $meta['size'], 'mime' => $mime, 'token' => $token];
    }

    /** امتداد آمن للملف: الفيديو لازم امتداده من VIDEO_EXT، الباقي حسب نوعه الحقيقي */
    public static function extension(string $name, string $mime, bool $video): ?string
    {
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        if ($video) {
            if (in_array($ext, self::VIDEO_EXT, true)) {
                return $ext;
            }
            $guess = str_starts_with($mime, 'video/') ? (MimeTypes::getDefault()->getExtensions($mime)[0] ?? null) : null;

            return $guess && in_array($guess, self::VIDEO_EXT, true) ? $guess : null;
        }
        $guess = MimeTypes::getDefault()->getExtensions($mime)[0] ?? null;
        if ($guess && ! in_array($guess, self::UNSAFE_EXT, true) && $mime !== 'application/octet-stream') {
            return $guess;
        }

        return preg_match('/^[a-z0-9]{1,8}$/', $ext) && ! in_array($ext, self::UNSAFE_EXT, true) ? $ext : 'bin';
    }

    public static function forget(string $id): void
    {
        @unlink(self::dir()."/$id.part");
        @unlink(self::dir()."/$id.json");
    }

    private static function meta(string $id): ?array
    {
        $f = self::dir()."/$id.json";

        return is_file($f) ? (json_decode((string) file_get_contents($f), true) ?: null) : null;
    }

    /** بيمسح الرفعات اللي ما كملت من زمان */
    private static function sweep(): void
    {
        $limit = time() - config('uploads.stale_hours', 24) * 3600;
        foreach (glob(self::dir().'/*') ?: [] as $f) {
            if (preg_match('/\.(part|json)$/', $f) && @filemtime($f) < $limit) {
                @unlink($f);
            }
        }
    }

    public static function idRule(): string
    {
        return 'regex:'.self::ID;
    }
}
