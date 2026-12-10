<?php 
return [
    'order_status_text' => [
        ["text"=>'ออเดอร์ใหม่', 'color'=>'info' ], /* 0 */
        ["text"=>'ชำระเงินเสร็จสิ้น', 'color'=>'warning' ], /* 1 */
        ["text"=>'เตรียมสินค้าเสร็จสิ้น', 'color'=>'primary' ], /* 2 */
        ["text"=>'เสร็จสิ้น/จัดส่งแล้ว', 'color'=>'success' ], /* 3 */
        ["text"=>'ยกเลิก', 'color'=>'danger' ], /* 4 */
    ],
    'quote_mail' => [
        'production_to' => array_values(array_filter(array_map('trim', explode(',', env('QUOTE_MAIL_TO', 'Center@duckriders.co.th,kchaita6@gmail.com'))))),
        'product_production_extra_to' => array_values(array_filter(array_map('trim', explode(',', env('QUOTE_MAIL_PRODUCT_TO', 'lirawan@duckriders.co.th'))))),
        'test_to' => array_values(array_filter(array_map('trim', explode(',', env('QUOTE_MAIL_TEST_TO', 'kchaita6@gmail.com'))))),
    ],
];








