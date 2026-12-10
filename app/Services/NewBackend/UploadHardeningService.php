<?php

namespace App\Services\NewBackend;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class UploadHardeningService
{
    /**
     * Extension-to-MIME allowlist map.
     *
     * @var array
     */
    protected $mimeMap = [
        'jpg' => ['image/jpeg', 'image/pjpeg'],
        'jpeg' => ['image/jpeg', 'image/pjpeg'],
        'png' => ['image/png'],
        'webp' => ['image/webp'],
        'pdf' => ['application/pdf'],
    ];

    /**
     * MIME types unconditionally rejected even if spoofed.
     *
     * @var array
     */
    protected $blockedMimes = [
        'text/html',
        'text/plain',
        'text/x-php',
        'application/x-httpd-php',
        'application/x-php',
        'image/svg+xml',
        'application/javascript',
        'text/javascript',
        'application/x-executable',
        'application/x-dosexec',
        'application/x-sh',
        'application/x-shellscript',
    ];

    /**
     * Validate and store an uploaded file safely using a randomized UUID filename.
     *
     * @param  UploadedFile $file
     * @param  string       $relativeDir
     * @param  array        $allowedExtensions
     * @param  int          $maxKb
     * @return string
     *
     * @throws ValidationException
     */
    public function storeUploadedFile(
        UploadedFile $file,
        string $relativeDir,
        array $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'],
        int $maxKb = 5120
    ): string {
        if (!$file->isValid()) {
            throw ValidationException::withMessages([
                'file' => ['การอัปโหลดไฟล์ไม่สมบูรณ์ กรุณาลองใหม่อีกครั้ง'],
            ]);
        }

        $size = (int) $file->getSize();
        if ($size <= 0 || $size > ($maxKb * 1024)) {
            throw ValidationException::withMessages([
                'file' => ['ขนาดไฟล์ต้องมากกว่า 0 และไม่เกิน ' . $maxKb . ' KB'],
            ]);
        }

        $originalName = strtolower((string) $file->getClientOriginalName());
        $nameBase = basename(str_replace('\\', '/', $originalName));
        $nameParts = explode('.', $nameBase);
        if (count($nameParts) > 2) {
            $blockedSubExts = [
                'php', 'php3', 'php4', 'php5', 'php7', 'pht', 'phtml', 'phar',
                'html', 'htm', 'svg', 'js', 'exe', 'sh', 'bat', 'cgi', 'pl',
                'asp', 'aspx', 'jsp',
            ];
            for ($i = 1; $i < count($nameParts) - 1; $i++) {
                if (in_array(trim($nameParts[$i]), $blockedSubExts, true)) {
                    throw ValidationException::withMessages([
                        'file' => ['ชื่อไฟล์มีนามสกุลซ้อนที่ไม่ได้รับอนุญาต'],
                    ]);
                }
            }
        }

        $allowedExts = array_map(function ($ext) {
            return strtolower(trim((string) $ext));
        }, $allowedExtensions);

        $ext = strtolower((string) $file->getClientOriginalExtension());
        if ($ext === '' || !in_array($ext, $allowedExts, true) || !isset($this->mimeMap[$ext])) {
            throw ValidationException::withMessages([
                'file' => ['นามสกุลไฟล์ไม่ได้รับอนุญาต (' . implode(', ', $allowedExts) . ')'],
            ]);
        }

        $allowedMimesForExt = $this->mimeMap[$ext];
        $reportedMime = strtolower((string) $file->getMimeType());
        if ($reportedMime === '' || in_array($reportedMime, $this->blockedMimes, true) || !in_array($reportedMime, $allowedMimesForExt, true)) {
            throw ValidationException::withMessages([
                'file' => ['ประเภทไฟล์ (MIME) ไม่ถูกต้องหรือไม่ได้รับอนุญาต'],
            ]);
        }

        $realPath = $file->getRealPath();
        if ($realPath !== false && is_file($realPath) && filesize($realPath) > 0) {
            $head = '';
            $handle = @fopen($realPath, 'rb');
            if ($handle !== false) {
                $carry = '';
                $isFirstChunk = true;
                while (!feof($handle)) {
                    $chunk = fread($handle, 65536);
                    if ($chunk === false || $chunk === '') {
                        break;
                    }
                    if ($isFirstChunk) {
                        $head = substr($chunk, 0, 512);
                        $isFirstChunk = false;
                    }
                    $window = $carry . $chunk;
                    if (preg_match('/<\?php|<\?=|<script|<html|<svg/i', $window) === 1) {
                        @fclose($handle);
                        throw ValidationException::withMessages([
                            'file' => ['ตรวจพบเนื้อหาที่อาจเป็นอันตรายภายในไฟล์'],
                        ]);
                    }
                    $carry = strlen($window) > 16 ? substr($window, -16) : $window;
                }
                @fclose($handle);
            } else {
                $headVal = @file_get_contents($realPath);
                $head = $headVal !== false ? substr($headVal, 0, 512) : '';
                if ($headVal !== false && preg_match('/<\?php|<\?=|<script|<html|<svg/i', $headVal) === 1) {
                    throw ValidationException::withMessages([
                        'file' => ['ตรวจพบเนื้อหาที่อาจเป็นอันตรายภายในไฟล์'],
                    ]);
                }
            }

            if (function_exists('finfo_open')) {
                $finfo = @finfo_open(FILEINFO_MIME_TYPE);
                if ($finfo !== false) {
                    $detectedMime = strtolower((string) @finfo_file($finfo, $realPath));
                    @finfo_close($finfo);
                    if ($detectedMime === '' || in_array($detectedMime, $this->blockedMimes, true) || !in_array($detectedMime, $allowedMimesForExt, true)) {
                        throw ValidationException::withMessages([
                            'file' => ['เนื้อหาไฟล์ไม่ตรงกับประเภทที่อนุญาต'],
                        ]);
                    }
                }
            }

            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                $imgInfo = @getimagesize($realPath);
                if ($imgInfo === false || empty($imgInfo[0]) || empty($imgInfo[1])) {
                    throw ValidationException::withMessages([
                        'file' => ['ไฟล์รูปภาพไม่ถูกต้องหรือเสียหาย'],
                    ]);
                }
            } elseif ($ext === 'pdf') {
                if ($head === false || strpos($head, '%PDF-') === false) {
                    throw ValidationException::withMessages([
                        'file' => ['ไฟล์ PDF ไม่ถูกต้อง'],
                    ]);
                }
            }
        }

        $cleanDir = $this->sanitizeRelativeDir($relativeDir);
        $targetDir = public_path($cleanDir);
        File::ensureDirectoryExists($targetDir, 0755, true);

        $filename = Str::uuid()->toString() . '.' . $ext;
        $file->move($targetDir, $filename);

        return $filename;
    }

    /**
     * Safely delete a file inside public/backend/img while blocking path traversal.
     *
     * @param  string $relativePath
     * @return bool
     */
    public function deletePublicFile(string $relativePath): bool
    {
        $normalized = str_replace('\\', '/', trim($relativePath));
        $normalized = ltrim($normalized, '/');

        if ($normalized === '' || strpos($normalized, "\0") !== false) {
            return false;
        }

        $segments = explode('/', $normalized);
        foreach ($segments as $seg) {
            if ($seg === '..' || $seg === '.') {
                return false;
            }
        }

        $baseDir = realpath(public_path('backend/img'));
        if ($baseDir === false) {
            return false;
        }

        if (strpos($normalized, 'backend/img/') === 0) {
            $candidatePath = public_path($normalized);
        } else {
            $candidatePath = public_path('backend/img/' . $normalized);
        }

        $resolvedFile = realpath($candidatePath);
        if ($resolvedFile === false || !is_file($resolvedFile)) {
            return false;
        }

        $basePrefix = rtrim($baseDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        if (strpos($resolvedFile, $basePrefix) !== 0) {
            return false;
        }

        return @unlink($resolvedFile);
    }

    /**
     * Sanitize a target relative directory under public_path().
     *
     * @param  string $relativeDir
     * @return string
     *
     * @throws ValidationException
     */
    protected function sanitizeRelativeDir(string $relativeDir): string
    {
        $normalized = str_replace('\\', '/', trim($relativeDir));
        $normalized = trim($normalized, '/');

        if ($normalized === '' || strpos($normalized, "\0") !== false) {
            throw ValidationException::withMessages([
                'file' => ['ปลายทางจัดเก็บไฟล์ไม่ถูกต้อง'],
            ]);
        }

        foreach (explode('/', $normalized) as $segment) {
            if ($segment === '' || $segment === '.' || $segment === '..') {
                throw ValidationException::withMessages([
                    'file' => ['ปลายทางจัดเก็บไฟล์ไม่อนุญาต'],
                ]);
            }
        }

        return $normalized;
    }
}
