# คู่มือชุดทดสอบอัตโนมัติ (`tests/`)

โฟลเดอร์นี้เก็บชุดทดสอบ PHPUnit ของโปรเจกต์ DuckRiders ทั้งระดับ **Unit** และ **Feature** โดยกำหนดค่าสภาพแวดล้อมไว้ใน [`phpunit.xml`](../phpunit.xml) ให้ทำงานกับฐานข้อมูล SQLite ในหน่วยความจำ (`:memory:`) และแยกโฟลเดอร์ `public_path` ชั่วคราวใน [`TestCase.php`](TestCase.php) เพื่อไม่ให้การรันเทสต์ไปกระทบฐานข้อมูลจริงหรือไฟล์อัปโหลดจริง

---

## วิธีรันเทสต์

รันจากโฟลเดอร์ `duckriders/` (root ของโปรเจกต์ Laravel):

```bash
# รันเทสต์ทั้งหมด (Unit + Feature)
php vendor/bin/phpunit

# หรือใช้ Artisan test runner
php artisan test

# รันเฉพาะ Feature Tests หรือ Unit Tests
php vendor/bin/phpunit --testsuite Feature
php vendor/bin/phpunit --testsuite Unit

# รันเฉพาะไฟล์ที่ต้องการ
php vendor/bin/phpunit tests/Feature/BackendStaffAuthAndPermissionsTest.php

# รันเฉพาะ method ที่ตรงกับชื่อที่กรอง
php vendor/bin/phpunit --filter test_bom_auto_reserve
```

> **หมายเหตุสำคัญ**
> - Feature Tests ส่วนใหญ่ใช้ `RefreshDatabase` บน SQLite `:memory:`
> - `TestCase::setUp()` จะสร้างโฟลเดอร์ชั่วคราวใน `sys_get_temp_dir()` แล้วผูกเป็น `path.public` และลบทิ้งอัตโนมัติใน `tearDown()`
> - เทสต์ที่เชื่อมกับตาราง `drd_*` (เช่น BOM, Project Progress, Staff Sync) จะสร้างตารางจำลองใน SQLite ผ่าน helper ภายในไฟล์เทสต์เอง
> - เทสต์ที่เรียก Typhoon AI หรือ Turnstile จะ mock HTTP/service ไว้ทั้งหมด ไม่มีการเรียก API จริงหรือใช้เงินจริง

---

## โครงสร้างไฟล์ฐาน

| ไฟล์ | หน้าที่ |
| --- | --- |
| [`CreatesApplication.php`](CreatesApplication.php) | Trait สำหรับบูต Laravel application ในแต่ละเทสต์เคส |
| [`TestCase.php`](TestCase.php) | คลาสพื้นฐานของ Feature Tests ทำหน้าที่แยก `public_path` ชั่วคราวและเก็บกวาดไฟล์หลังเทสต์จบ |

---

## สรุป Test Classes ทั้งหมด

### Unit Tests (`tests/Unit/`)

| Class | สิ่งที่ทดสอบ |
| --- | --- |
| [`ExampleTest`](Unit/ExampleTest.php) | Sanity check พื้นฐาน (`assertTrue(true)`) เพื่อยืนยันว่า PHPUnit ทำงานปกติ |

### Feature Tests (`tests/Feature/`)

| Class | ฟีเจอร์ / สิทธิ์ / Edge Case ที่ครอบคลุม |
| --- | --- |
| [`ExampleTest`](Feature/ExampleTest.php) | Smoke test พื้นฐานว่าหน้าแรก (`/`) ตอบกลับ HTTP 200 |
| [`BackendArticleCanvasTest`](Feature/BackendArticleCanvasTest.php) | ระบบบทความ Canvas Studio หลังบ้าน: อัปโหลดรูป/วิดีโอและกันไฟล์อันตราย (422), ปิด/เปิดภาษาอังกฤษ (ล้าง `*_en` เมื่อปิด, validate เมื่อเปิด), แสดงผลสองภาษาหน้าบ้าน, แปลงบทความเก่า Summernote และคง HTML ดิบในโหมด HTML |
| [`BackendIndustrialUiTest`](Feature/BackendIndustrialUiTest.php) | หน้าตาและ route ของ Industrial Console (`/backend`): split login, บังคับ auth ทุกหน้าใหม่, เรนเดอร์ทุกหน้าหลัก (รวม Manual/Sandbox/Game Gifts/Tracking Sync), Global Search, ความทนทานของ Audit Logs (JSON/วันที่พัง, ตารางหาย, schema เก่า) และการเรียง QT พร้อม red badge บน subtab |
| [`BackendMailTest`](Feature/BackendMailTest.php) | ฟอร์มส่งเมลหลังบ้าน (`/backend/mail`, `/backend/sendmail`): บังคับ POST, validation ฟิลด์บังคับ, เรนเดอร์เทมเพลต DRD ที่รองรับ Light/Dark mode และ fallback `title` ไปใช้ `subject` |
| [`BackendStaffAuthAndPermissionsTest`](Feature/BackendStaffAuthAndPermissionsTest.php) | การล็อกอินหลังบ้าน (Username/Email, กันลูกค้าและบัญชีถูกปิดใช้งาน, บันทึก AuditLog), CRUD พนักงานและซิงก์ `users` ↔ `drd_users`, RBAC (STAFF/STORE/PROJECT_MANAGER) ทั้ง Sidebar และ 403, กันแก้ `backend_role` ตัวเอง และ `CheckMaster` ตัด session เมื่อบัญชีถูกปิด |
| [`BackendTyphoonAiTest`](Feature/BackendTyphoonAiTest.php) | ผู้ช่วย Typhoon AI หลังบ้าน: บังคับ auth, ไม่ปล่อย API key หลุดใน HTML/error, ปิดบังข้อมูล PII ตาม PDPA ก่อนยิง API, บันทึก AuditLog, Daily Briefing, Draft Note, Copywriter, แชต และการคืน 502 เมื่อ upstream error |
| [`DrdBomAndProcurementTest`](Feature/DrdBomAndProcurementTest.php) | สูตรอะไหล่ (BOM) และจัดซื้ออัตโนมัติใน DRD API: จองตอน `PLANNING`, คืนยอดจองตอน `CANCELLED`, ตัดสต๊อกตอน `ACTIVE`, แปลง PO เป็นโครงการ, เบิกทั้งชุดตาม BOM, สร้างใบขอซื้ออัตโนมัติเมื่อสต๊อกต่ำกว่าจุดสั่งซื้อ (กันสร้างซ้ำ) และรับของเข้าสต๊อก |
| [`DrdProjectProgressAndAiTest`](Feature/DrdProjectProgressAndAiTest.php) | ความคืบหน้าโครงการ DRD: อัปเดตความคืบหน้าโดยตรง (กันตั้ง `DELIVERED` ถ้าน้อยกว่า 100%), สร้าง Task แบบ batch, ไทม์ไลน์ประวัติ, AI `project-assist` (3 โหมด + fallback เมื่อ API ล่ม), การส่งต่อโครงการ (handover) ที่มีผลต่อ KPI และการเรนเดอร์ hook ใน Dashboard |
| [`FrontendLocalizationTest`](Feature/FrontendLocalizationTest.php) | ระบบสองภาษาหน้าบ้าน (TH/EN): ค่าเริ่มต้นเป็นไทยพร้อม SEO `hreflang`, route `/lang/{locale}` (กันภาษาผิด 404 + ตั้ง cookie `dr_locale`), query `?lang=en`, fallback จาก `*_en` กลับไทย, แปลสถานะใน `OrderTrackingService` และ smoke test 200 ทุก route หลักทั้ง 2 ภาษา |
| [`FrontendSolutionsPageTest`](Feature/FrontendSolutionsPageTest.php) | หน้า `/solutions`, `/solution/{id}` และฟอร์มขอใบเสนอราคา: SEO canonical/JSON-LD, ผู้รับอีเมลแยกตาม environment (`production` vs non-prod, แยก solution/product), ยังบันทึกข้อมูลได้แม้ SMTP ล่ม, กันบอท (honeypot, timestamp, Turnstile, rate limit 429), ราคาแบบ masked (`1xx,xxx`) และกรณีไม่พบ/ปิดใช้งาน |
| [`PostQuotationProjectAutofillTest`](Feature/PostQuotationProjectAutofillTest.php) | ขั้นตอนหลังส่งใบเสนอราคา Canvas: แสดง prompt/ลิงก์ไปสร้างโครงการใหม่ และ AI endpoint `/backend/ai-assistant/autofill-project` ที่เติมฟิลด์โครงการอัตโนมัติพร้อม fallback เมื่อ AI error |
| [`ProductTypeSidebarStyleTest`](Feature/ProductTypeSidebarStyleTest.php) | ตัวแก้ไขสไตล์ `sidebar_style` ของประเภทสินค้า (gradient/สีทึบ + preview), การแสดงผลจริงบน `/products`, การทับค่าเริ่มต้นของ FujiMAC และ `sanitizeSidebarStyle()` กัน XSS/CSS อันตราย |
| [`PurchaseHistoryBackendSyncTest`](Feature/PurchaseHistoryBackendSyncTest.php) | การซิงก์สถานะ QT/PO จากหลังบ้านมาที่ `/purchase_history`: ค้นหาไม่สนตัวพิมพ์เล็ก/ใหญ่, ปิดบัง PII สำหรับ guest, รองรับ alias `#OR-/#PO-`, แสดงผลกรณีไม่พบ และแสดงรายการพร้อมความคืบหน้าโครงการ `drd_projects` ที่ผูกกันสำหรับสมาชิก |
| [`QuotationCanvasAndNotificationTest`](Feature/QuotationCanvasAndNotificationTest.php) | ระบบสร้างใบเสนอราคา Canvas: ลิงก์แก้ไข/สร้าง, บันทึก draft, คำนวณยอดฝั่ง server (ส่วนลดบาท/% ป้องกันติดลบ/เกิน 100%, VAT 7%, กันค่าปลอมจาก client), ส่ง PDF ทางเมล, แจ้งเตือนเฉพาะสมาชิกที่สมัครไว้ (guest ไม่แจ้ง), กันโหลด PDF ข้ามบัญชี (403) และการสร้าง/ใช้ซ้ำ `QT-PO-*` จากหน้าคำสั่งซื้อ |

---

## การตรวจสอบ syntax หลังแก้ไขไฟล์

```bash
find tests -name '*.php' -exec php -l {} \;
```
(บน Windows PowerShell ใช้ `Get-ChildItem tests -Recurse -Filter '*.php' | ForEach-Object { php -l $_.FullName }`)
