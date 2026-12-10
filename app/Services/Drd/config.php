<?php
declare(strict_types=1);

date_default_timezone_set('Asia/Bangkok');

// Database credentials (reads from Laravel config/env when available, falls back to production MySQL)
if (!defined('DRD_DB_HOST')) {
    $host = function_exists('config') ? config('database.connections.mysql.host') : null;
    define('DRD_DB_HOST', (string) ($host ?: (function_exists('env') ? env('DB_HOST', 'localhost') : 'localhost')));
}
if (!defined('DRD_DB_PORT')) {
    $port = function_exists('config') ? config('database.connections.mysql.port') : null;
    define('DRD_DB_PORT', (string) ($port ?: (function_exists('env') ? env('DB_PORT', '3306') : '3306')));
}
if (!defined('DRD_DB_NAME')) {
    $db = function_exists('config') ? config('database.connections.mysql.database') : null;
    define('DRD_DB_NAME', (string) ($db ?: (function_exists('env') ? env('DB_DATABASE', 'duckri_db') : 'duckri_db')));
}
if (!defined('DRD_DB_USER')) {
    $user = function_exists('config') ? config('database.connections.mysql.username') : null;
    define('DRD_DB_USER', (string) ($user !== null ? $user : (function_exists('env') ? env('DB_USERNAME', 'duckri_duckri') : 'duckri_duckri')));
}
if (!defined('DRD_DB_PASS')) {
    $pass = function_exists('config') ? config('database.connections.mysql.password') : null;
    define('DRD_DB_PASS', (string) ($pass !== null ? $pass : (function_exists('env') ? env('DB_PASSWORD', 'ueQJ2V0WcT') : 'ueQJ2V0WcT')));
}

// Fallback active admin email when no session/header user is provided
if (!defined('DRD_DEFAULT_ADMIN_EMAIL')) {
    define('DRD_DEFAULT_ADMIN_EMAIL', 'admin@duckriders.local');
}

const DRD_CONFIG = [
    'APP_NAME' => 'DRD Project Management',
    'TIMEZONE' => 'Asia/Bangkok',
    'VERSION'  => '0.2.0-erp',
    'POSITIONS' => [
        'โฟร์แมน / หัวหน้าช่าง',
        'ช่างเทคนิค',
        'วิศวกรเครื่องกล',
        'วิศวกรไฟฟ้า',
        'โปรแกรมเมอร์ PLC / HMI',
        'ประกอบและเดินสาย',
        'QC / Testing',
        'เจ้าหน้าที่คลังชิ้นงาน/Product',
        'ผู้ประสานงานโครงการ',
        'อื่น ๆ',
    ],
    'ROLES' => ['ADMIN', 'PROJECT_MANAGER', 'TEAM_LEADER', 'STAFF', 'STORE'],
    'PROJECT_STATUS' => ['PLANNING', 'ACTIVE', 'ON_HOLD', 'DELIVERED', 'COMPLETED', 'CANCELLED'],
    'TASK_STATUS' => [
        'NOT_STARTED',
        'IN_PROGRESS',
        'WAITING_INFORMATION',
        'WAITING_MATERIAL',
        'WAITING_APPROVAL',
        'BLOCKED',
        'UNDER_REVIEW',
        'REWORK',
        'COMPLETED',
        'CANCELLED',
    ],
    'PRIORITIES' => ['LOW', 'MEDIUM', 'HIGH', 'CRITICAL'],
    'STOCK_TRANSACTION_TYPES' => [
        'RECEIVE',
        'ISSUE_PROJECT',
        'ISSUE_INTERNAL',
        'ISSUE_CUSTOMER',
        'SALE',
        'RETURN',
        'ADJUSTMENT',
    ],
    'STOCK_GROUPS' => [
        'FINISHED_PRODUCT',
        'SPARE_PART',
        'RAW_MATERIAL',
        'CONSUMABLE',
    ],
    'STOCK_CATEGORIES' => [
        'FINISHED_PRODUCT' => ['เครื่องจักร/โซลูชัน (Solutions)', 'สินค้าพร้อมขาย (Products)', 'อุปกรณ์สำเร็จรูป'],
        'SPARE_PART'       => ['PLC / HMI / Controller', 'Sensor & Switch', 'Motor / Servo / Drive', 'Pneumatic & Valve', 'Mechanical / Bearing / Belt', 'Electrical & Wiring'],
        'RAW_MATERIAL'     => ['เหล็ก / อะลูมิเนียม / โครงสร้าง', 'แผ่นอะคริลิก / พลาสติกวิศวกรรม'],
        'CONSUMABLE'       => ['น็อต / สกรู / Fasteners', 'อุปกรณ์สิ้นเปลือง / เครื่องมือ'],
    ],
    'BOM_STATUS' => ['NONE', 'PENDING', 'PARTIAL_RESERVED', 'RESERVED', 'PARTIAL_ISSUED', 'ISSUED'],
    'SPARE_PART_ORDER_STATUS' => ['DRAFT', 'REQUESTED', 'ORDERED', 'PARTIAL_RECEIVED', 'RECEIVED', 'CANCELLED'],
    'SPARE_PART_ORDER_TYPES' => ['REQUISITION', 'SUPPLIER_PO'],
];

const DRD_LABELS = [
    'PROJECT_STATUS' => [
        'PLANNING'  => 'วางแผน',
        'ACTIVE'    => 'กำลังดำเนินการ',
        'ON_HOLD'   => 'พักโครงการ',
        'DELIVERED' => 'ส่งงานให้ลูกค้าแล้ว',
        'COMPLETED' => 'เสร็จสิ้น',
        'CANCELLED' => 'ยกเลิก',
    ],
    'TASK_STATUS' => [
        'NOT_STARTED'         => 'ยังไม่เริ่ม',
        'IN_PROGRESS'         => 'กำลังดำเนินการ',
        'WAITING_INFORMATION' => 'รอข้อมูล',
        'WAITING_MATERIAL'    => 'รอวัสดุ',
        'WAITING_APPROVAL'    => 'รออนุมัติ',
        'BLOCKED'             => 'ติดปัญหา',
        'UNDER_REVIEW'        => 'รอตรวจรับ',
        'REWORK'              => 'แก้ไขงาน',
        'COMPLETED'           => 'เสร็จสิ้น',
        'CANCELLED'           => 'ยกเลิก',
    ],
    'STOCK_TRANSACTION_TYPES' => [
        'RECEIVE'        => 'รับเข้า',
        'ISSUE_PROJECT'  => 'เบิกใช้กับโครงการ',
        'ISSUE_INTERNAL' => 'เบิกใช้งานภายใน',
        'ISSUE_CUSTOMER' => 'ส่งลูกค้า',
        'SALE'           => 'จำหน่าย',
        'RETURN'         => 'คืนสต็อก',
        'ADJUSTMENT'     => 'ปรับยอด',
    ],
    'STOCK_GROUPS' => [
        'FINISHED_PRODUCT' => 'สินค้าสำเร็จรูป / เครื่องจักร',
        'SPARE_PART'       => 'อะไหล่ / ชิ้นส่วนโรงงาน',
        'RAW_MATERIAL'     => 'วัตถุดิบ / โครงสร้าง',
        'CONSUMABLE'       => 'วัสดุสิ้นเปลือง / เครื่องมือ',
    ],
    'QUOTATION_STATUS' => [
        0 => 'รอดำเนินการ',
        1 => 'เสร็จสิ้น',
        2 => 'ยกเลิก',
    ],
    'ORDER_STATUS' => [
        0 => 'ออเดอร์ใหม่',
        1 => 'ชำระเงินแล้ว',
        2 => 'เตรียมสินค้า',
        3 => 'จัดส่งแล้ว',
        4 => 'ยกเลิก',
    ],
    'BOM_STATUS' => [
        'NONE'             => 'ยังไม่ผูก BOM',
        'PENDING'          => 'รอจัดสรรอะไหล่',
        'PARTIAL_RESERVED' => 'จองบางส่วน (มีอะไหล่ขาด)',
        'RESERVED'         => 'จองอะไหล่ครบแล้ว',
        'PARTIAL_ISSUED'   => 'เบิกบางส่วน (รอเติมสต๊อก)',
        'ISSUED'           => 'เบิกหักสต๊อกครบแล้ว',
    ],
    'RESERVATION_STATUS' => [
        'PENDING'   => 'รอของในคลัง',
        'PARTIAL'   => 'จองได้บางส่วน',
        'RESERVED'  => 'จองครบแล้ว',
        'ISSUED'    => 'เบิกหักสต๊อกแล้ว',
        'CANCELLED' => 'ยกเลิกการจอง',
    ],
    'SPARE_PART_ORDER_STATUS' => [
        'DRAFT'            => 'ร่าง',
        'REQUESTED'        => 'รออนุมัติ / ขอสั่งซื้อ',
        'ORDERED'          => 'สั่งซื้อแล้ว (รอรับของ)',
        'PARTIAL_RECEIVED' => 'รับเข้าบางส่วน',
        'RECEIVED'         => 'รับเข้าคลังครบแล้ว',
        'CANCELLED'        => 'ยกเลิก',
    ],
    'SPARE_PART_ORDER_TYPES' => [
        'REQUISITION' => 'ใบขอเบิก / ขอซื้อ (PR)',
        'SUPPLIER_PO' => 'ใบสั่งซื้อซัพพลายเออร์ (PO)',
    ],
];
