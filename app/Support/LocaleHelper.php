<?php
/**
 * Support Helper: LocaleHelper
 * รวมฟังก์ชัน global helper สำหรับจัดการ 2 ภาษา (th/en), SEO hreflang URL และการเลือกไฟล์ภาพ WebP
 *
 * แก้ปัญหาอะไร:
 * - ลดโค้ดซ้ำใน Blade views เวลาเช็กภาษา, ดึงคอลัมน์ *_en แบบมี fallback กลับเป็นภาษาไทย,
 *   และสลับใช้ไฟล์ .webp อัตโนมัติถ้ามีไฟล์อยู่จริงใน public/
 *
 * ข้อควรระวัง:
 * - ทุกฟังก์ชันครอบด้วย `if (!function_exists(...))` เพื่อไม่ให้ชนกันหากไฟล์ถูกโหลดซ้ำ
 * - dr_t_field() จะคืนค่าภาษาไทยเสมอเมื่อฟิลด์ `*_en` ว่างหรือไม่มีอยู่จริง
 */

if (!function_exists('dr_supported_locales')) {
    /**
     * คืนรายการภาษาที่ระบบรองรับจาก config('app.supported_locales') ค่าเริ่มต้นคือ ['th', 'en']
     */
    function dr_supported_locales(): array
    {
        return config('app.supported_locales', ['th', 'en']);
    }
}

if (!function_exists('dr_locale')) {
    /**
     * คืนภาษาปัจจุบันของระบบ หากไม่อยู่ในรายการที่รองรับจะ fallback เป็น 'th'
     */
    function dr_locale(): string
    {
        $locale = app()->getLocale();
        return in_array($locale, dr_supported_locales(), true) ? $locale : 'th';
    }
}

if (!function_exists('dr_is_en')) {
    /**
     * เช็กอย่างเร็วว่าภาษาปัจจุบันเป็นภาษาอังกฤษ ('en') หรือไม่
     */
    function dr_is_en(): bool
    {
        return dr_locale() === 'en';
    }
}

if (!function_exists('dr_t_field')) {
    /**
     * ดึงข้อความตามภาษาปัจจุบันจาก Eloquent model, stdClass หรือ array
     * ถ้าเป็นภาษาอังกฤษจะลองอ่านคอลัมน์ `{$field}_en` ก่อน หากว่างหรือไม่มีจะ fallback กลับเป็นฟิลด์ภาษาไทยหลัก
     *
     * @param mixed $item
     */
    function dr_t_field($item, string $field, string $fallback = ''): string
    {
        if (empty($item)) {
            return $fallback;
        }

        $readProp = function ($source, string $key) {
            if (is_array($source)) {
                return $source[$key] ?? null;
            }
            if (is_object($source)) {
                return isset($source->{$key}) ? $source->{$key} : null;
            }
            return null;
        };

        if (dr_is_en()) {
            $enVal = $readProp($item, $field . '_en');
            if (is_string($enVal) && trim($enVal) !== '') {
                return $enVal;
            }
        }

        $thVal = $readProp($item, $field);
        if (is_string($thVal) && trim($thVal) !== '') {
            return $thVal;
        }

        return $fallback;
    }
}

if (!function_exists('dr_hreflang_url')) {
    /**
     * สร้าง URL พร้อม query parameter `?lang=` สำหรับแท็ก SEO `<link rel="alternate" hreflang="...">`
     * โดยคง query parameter เดิมอื่นๆ ของ request ไว้ทั้งหมด
     */
    function dr_hreflang_url(string $locale, ?string $baseUrl = null): string
    {
        $url = $baseUrl ?: url()->current();
        $query = request()->query();
        unset($query['lang']);
        $query['lang'] = $locale;
        return $url . '?' . http_build_query($query);
    }
}

if (!function_exists('dr_webp_url')) {
    /**
     * คืน URL ของไฟล์ `.webp` ที่อยู่คู่กันใน public/ หากมีไฟล์อยู่จริง
     * หากไม่มีจะคืน path ต้นฉบับกลับไปเป็น fallback เพื่อไม่ให้รูปเสีย
     */
    function dr_webp_url(string $relativePath): string
    {
        $clean = ltrim($relativePath, '/');
        $dotPos = strrpos($clean, '.');
        if ($dotPos === false) {
            return $relativePath;
        }
        $webpRel = substr($clean, 0, $dotPos) . '.webp';
        if (is_file(public_path($webpRel))) {
            return '/' . $webpRel;
        }
        return $relativePath;
    }
}
