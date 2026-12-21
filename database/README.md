# โฟลเดอร์ `database/` — Factories, Migrations และ Seeds

โฟลเดอร์นี้จัดการโครงสร้างฐานข้อมูลและการเติมข้อมูลเริ่มต้น/ข้อมูลทดสอบผ่าน Artisan ของ Laravel

## โครงสร้างภายใน

- `factories/UserFactory.php` — Factory สร้างข้อมูลผู้ใช้จำลองด้วย Faker สำหรับการทดสอบ
- `migrations/` — ประวัติการสร้างและปรับแก้โครงสร้างตาราง (16 ไฟล์)
- `seeds/` — คลาสเติมข้อมูลตัวอย่าง/ข้อมูลเริ่มต้น (4 ไฟล์)

## สรุป Migrations (`database/migrations/`)

| ไฟล์ | สิ่งที่ทำ | หมายเหตุ |
| :--- | :--- | :--- |
| `2014_10_12_000000_create_users_table.php` | สร้างตาราง `users` พื้นฐาน | เช็ก `hasTable` ก่อนสร้าง |
| `2019_08_19_000000_create_failed_jobs_table.php` | สร้างตาราง `failed_jobs` | เช็ก `hasTable` ก่อนสร้าง |
| `2019_12_01_000000_ensure_legacy_tables_exist.php` | สร้างตารางเดิมทั้งหมด (`product*`, `solution*`, `blog`, `purchase_order`, `quatation`, `address`, `contacts` ฯลฯ) และเพิ่มคอลัมน์เสริมใน `users` | `down()` ปล่อยว่างเพื่อกันลบข้อมูลจริง; รองรับทั้ง SQLite เทสต์และ MySQL เดิม |
| `2023_09_18_150646_create_contacts_table.php` | สร้างตาราง `contacts` | เช็ก `hasTable` ก่อนสร้าง |
| `2026_12_01_000001_create_new_backend_operations_tables.php` | สร้าง `production_queues`, `inventory_stocks`, `machine_schedules` | ระบบปฏิบัติการหลังบ้าน |
| `2026_12_01_000002_add_product_quote_fields_to_quatation_table.php` | เพิ่ม `phone`, `company`, `quote_type`, `items_json` ใน `quatation` | ชื่อตารางสะกด `quatation` ตามระบบเดิม |
| `2026_12_01_000003_create_audit_logs_table.php` | สร้างตาราง `audit_logs` | เก็บประวัติการใช้งานหลังบ้าน |
| `2026_12_07_000001_add_erp_fields_to_drd_tables.php` | เพิ่มฟิลด์เชื่อมโยง ERP ใน `drd_stock_items` และ `drd_projects` | ข้ามอย่างปลอดภัยถ้ายังไม่มีตาราง `drd_*` |
| `2026_12_08_000001_add_tracking_and_reference_fields.php` | เพิ่ม `tracking_number`, `quote_number`, `admin_note` ใน `purchase_order` / `quatation` | — |
| `2026_12_08_000002_add_bom_and_spare_part_orders_tables.php` | ขยาย `drd_stock_items`/`drd_projects` และสร้าง `drd_bom_items`, `drd_stock_reservations`, `drd_spare_part_orders`, `drd_spare_part_order_items` | ตารางใหม่ใช้ UUID `char(36)` |
| `2026_12_09_000001_add_english_columns_to_catalog_tables.php` | เพิ่มคอลัมน์ภาษาอังกฤษ `*_en` ให้ `product`, `solution`, `blog`, `product_type`, `product_category`, `product_brand`, `link_program` | ต้องรันก่อนสคริปต์แปลภาษาและบทความสองภาษา |
| `2026_12_09_000002_add_canvas_columns_to_blog_table.php` | เพิ่ม `enable_en`, `canvas_json`, `canvas_json_en` และขยาย `content`/`content_en` เป็น `LONGTEXT` (เฉพาะ MySQL) | รองรับ Blog Canvas Builder |
| `2026_12_11_000001_add_quotation_canvas_and_notifications.php` | เพิ่ม `canvas_json`, `pdf_path`, `total_amount`, `sent_at` ใน `quatation` และสร้าง `customer_notifications` | รองรับ Quotation Builder และแจ้งเตือนลูกค้า |
| `2026_12_14_000001_create_game_gifts_tables.php` | สร้าง `game_gifts` (พร้อมของรางวัลเริ่มต้น 2 รายการ) และ `game_gift_claims` | `onDelete('restrict')` ป้องกันลบของรางวัลที่มีคนเคลมแล้ว |
| `2026_12_15_000001_add_backend_staff_fields_to_users_table.php` | เพิ่ม `backend_role`, `position`, `department_name` ใน `users` | ใช้ร่วมกับ `/backend/staff` |
| `2026_12_15_000002_add_sidebar_style_to_product_type_table.php` | เพิ่ม `sidebar_style` ใน `product_type` | ใช้แต่งสีแถบเมนูซ้ายหน้า `/products` |

## สรุป Seeds (`database/seeds/`)

| ไฟล์ | หน้าที่ | ใช้บน Production ได้ไหม? |
| :--- | :--- | :--- |
| `DatabaseSeeder.php` | ตัวเรียกหลัก (`OperationalSeeder` → `LocalDrdSeeder` → `EnglishCatalogTranslationSeeder`) | **ไม่แนะนำ** เพราะเรียก `LocalDrdSeeder` ด้วย |
| `OperationalSeeder.php` | เติมข้อมูลสาธิต `production_queues`, `inventory_stocks`, `machine_schedules` (idempotent) | **ไม่ควร** (ข้อมูลตัวอย่าง) |
| `LocalDrdSeeder.php` | สร้าง/รีเซ็ตรหัสผ่านบัญชี `admin@duckriders.local`, เติมเลข PO/QT ตัวอย่าง และข้อมูลจำลอง DRD | **ห้ามรันบน Production เด็ดขาด** |
| `EnglishCatalogTranslationSeeder.php` | เติมคำแปลภาษาอังกฤษเฉพาะฟิลด์ `*_en` ที่ยังว่าง (idempotent) | **ได้** (ต้องรัน migration `2026_12_09_000001` ก่อน) |

## คำสั่งใช้งานบ่อย
```bash
php artisan migrate
php artisan migrate:status
# รันเฉพาะเติมคำแปลภาษาอังกฤษบน Production (ปลอดภัย):
php artisan db:seed --class=EnglishCatalogTranslationSeeder
```
