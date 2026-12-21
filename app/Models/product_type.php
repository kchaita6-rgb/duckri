<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Model: product_type
 * แมปกับตาราง `product_type` สำหรับเก็บประเภท/กลุ่มสินค้าหลัก (ไม่มี timestamps)
 *
 * ข้อมูลหลักที่เก็บ:
 * - name (และคอลัมน์เสริมจาก migration เช่น name_en, sidebar_style สำหรับตกแต่งหัวข้อเมนูด้านข้างหน้า /products)
 *
 * ความสัมพันธ์ (อ้างอิงผ่าน FK ในระดับ Query ไม่ได้ประกาศเมธอด Eloquent):
 * - ถูกอ้างอิงโดย `product_category.product_type_id` และ `product.product_type_id`
 *
 * หมายเหตุ: มีเมธอดช่วยกรอง CSS (sanitizeSidebarStyle) เพื่อกัน XSS / CSS injection ก่อนนำไปแสดงใน style attribute
 */
class product_type extends Model
{
    //
    protected $guarded = ['id'];
    protected $table = 'product_type';
    public $timestamps = false; // variable for without timestamps.

    public const DEFAULT_FUJIMAC_STYLE = 'background: linear-gradient(90deg, #d8ccff 0%, #d0e4ff 50%, #c4f0fb 100%) !important; color: #1a1a1a;';
    public const DEFAULT_TOYO_STYLE = 'background: linear-gradient(90deg, #ffe0cc 0%, #ffd0b0 50%, #ffc499 100%) !important; color: #1a1a1a;';

    /**
     * กรองและทำความสะอาด CSS declarations ที่ผู้ใช้กรอกเองสำหรับหัวข้อแถบข้างหน้า /products
     * อนุญาตเฉพาะ property ที่ปลอดภัย (allowlist) และตัดค่าที่เสี่ยงต่อ XSS/CSS injection
     * เช่น javascript:, expression(), @import, url(), หรือเครื่องหมาย quote/angle brackets
     */
    public static function sanitizeSidebarStyle(?string $raw): string
    {
        $raw = trim((string) $raw);
        if ($raw === '') {
            return '';
        }

        // Collapse newlines/excess whitespace and fix accidental space before gradient parens
        $normalized = preg_replace('/\s+/', ' ', $raw);
        $normalized = preg_replace('/\b(linear-gradient|radial-gradient|rgb|rgba|hsl|hsla)\s+\(/i', '$1(', $normalized);

        $allowedProps = [
            'background',
            'background-color',
            'background-image',
            'color',
            'border',
            'border-color',
            'box-shadow',
            'cursor',
            'font-weight',
        ];

        $safeDecls = [];
        foreach (explode(';', $normalized) as $decl) {
            $decl = trim($decl);
            if ($decl === '' || strpos($decl, ':') === false) {
                continue;
            }
            [$prop, $val] = explode(':', $decl, 2);
            $prop = strtolower(trim($prop));
            $val = trim($val);

            if (!in_array($prop, $allowedProps, true) || $val === '') {
                continue;
            }
            if (preg_match('/[<>"\']|javascript:|expression\s*\(|@import|url\s*\(|behavior\s*:|-moz-binding/i', $val)) {
                continue;
            }
            if (!preg_match('/^[a-zA-Z0-9#\s,%().!+\-*\/]+$/', $val)) {
                continue;
            }
            $safeDecls[] = $prop . ': ' . $val . ';';
        }

        return implode(' ', $safeDecls);
    }

    /**
     * คืนค่า style แถบข้างที่ใช้งานจริง:
     * ใช้ค่าที่เก็บในฐานข้อมูล (ผ่านการ sanitize แล้ว) เป็นหลัก หากไม่มีจะใช้ค่าสี preset
     * เริ่มต้นสำหรับ FujiMAC หรือ TOYO แทน
     */
    public function effectiveSidebarStyle(): string
    {
        $stored = self::sanitizeSidebarStyle($this->sidebar_style ?? '');
        if ($stored !== '') {
            return $stored;
        }
        $lower = strtolower(trim((string) ($this->name ?? '')));
        if ($lower === 'fujimac') {
            return self::DEFAULT_FUJIMAC_STYLE;
        }
        if (strpos($lower, 'toyo') !== false) {
            return self::DEFAULT_TOYO_STYLE;
        }
        return '';
    }
}
