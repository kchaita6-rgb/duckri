<?php
/**
 * ไฟล์ภาษาไทย (TH) สำหรับข้อความแจ้งเตือนการตรวจสอบฟอร์ม (Validation Rules) ที่แสดงให้ผู้ใช้เห็น
 * ครอบคลุมกฎหลักที่ใช้บ่อย (required, email, string, integer, numeric, min, max) และชื่อฟิลด์ (attributes)
 */

return [
    'required' => 'กรุณากรอกข้อมูล :attribute',
    'email' => 'รูปแบบ :attribute ไม่ถูกต้อง',
    'string' => ':attribute ต้องเป็นข้อความ',
    'integer' => ':attribute ต้องเป็นตัวเลขจำนวนเต็ม',
    'numeric' => ':attribute ต้องเป็นตัวเลข',
    'min' => [
        'numeric' => ':attribute ต้องมีค่าอย่างน้อย :min',
        'string' => ':attribute ต้องมีความยาวอย่างน้อย :min ตัวอักษร',
    ],
    'max' => [
        'numeric' => ':attribute ต้องไม่เกิน :max',
        'string' => ':attribute ต้องไม่เกิน :max ตัวอักษร',
    ],
    'attributes' => [
        'name' => 'ชื่อผู้ติดต่อ',
        'email' => 'อีเมล',
        'phone' => 'เบอร์โทรศัพท์',
        'company' => 'ชื่อบริษัท',
        'detail' => 'รายละเอียดเพิ่มเติม',
    ],
];
