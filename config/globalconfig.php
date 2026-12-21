<?php 
/*
|--------------------------------------------------------------------------
| ค่าตั้งค่าเฉพาะของระบบ DuckRiders (Global Config)
|--------------------------------------------------------------------------
| ไฟล์นี้เก็บค่ากลางที่ถูกเรียกใช้งานในหลายหน้าของระบบ เช่น สถานะออเดอร์
| และรายชื่ออีเมลผู้รับเมื่อลูกค้าส่งคำขอใบเสนอราคา (Request Quote)
| ข้อควรระวัง:
| - ลำดับ array ใน order_status_text ใช้ index 0-4 อ้างอิงตรงกับคอลัมน์ status
|   ในตาราง purchase_order ห้ามสลับลำดับโดยไม่แก้โค้ดที่อ้างอิงเลขสถานะ
| - ค่าอีเมลรองรับการคั่นด้วยเครื่องหมายจุลภาค (,) ผ่านไฟล์ .env
|   (QUOTE_MAIL_TO, QUOTE_MAIL_PRODUCT_TO, QUOTE_MAIL_TEST_TO)
*/
return [
    // ข้อความและสีป้าย (Bootstrap badge color) ของสถานะคำสั่งซื้อตามเลข index 0-4
    'order_status_text' => [
        ["text"=>'ออเดอร์ใหม่', 'color'=>'info' ], /* 0 */
        ["text"=>'ชำระเงินเสร็จสิ้น', 'color'=>'warning' ], /* 1 */
        ["text"=>'เตรียมสินค้าเสร็จสิ้น', 'color'=>'primary' ], /* 2 */
        ["text"=>'เสร็จสิ้น/จัดส่งแล้ว', 'color'=>'success' ], /* 3 */
        ["text"=>'ยกเลิก', 'color'=>'danger' ], /* 4 */
    ],
    // รายชื่ออีเมลผู้รับแจ้งเตือนคำขอใบเสนอราคา (แยกค่าได้ผ่าน .env)
    'quote_mail' => [
        'production_to' => array_values(array_filter(array_map('trim', explode(',', env('QUOTE_MAIL_TO', 'Center@duckriders.co.th,kchaita6@gmail.com'))))),
        'product_production_extra_to' => array_values(array_filter(array_map('trim', explode(',', env('QUOTE_MAIL_PRODUCT_TO', 'lirawan@duckriders.co.th'))))),
        'test_to' => array_values(array_filter(array_map('trim', explode(',', env('QUOTE_MAIL_TEST_TO', 'kchaita6@gmail.com'))))),
    ],
];








