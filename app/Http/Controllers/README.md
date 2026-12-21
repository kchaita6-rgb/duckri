# คู่มือ Controller — `app/Http/Controllers/`

โฟลเดอร์นี้รวม Controller ทั้งหมดของทั้งฝั่งหน้าเว็บไซต์ลูกค้า (Frontend) และฝั่งผู้ดูแล/พนักงานหลังบ้าน (Backend) โดยสามารถแบ่งกลุ่มตามหน้าที่ได้ดังนี้

## 1. Base Controller & ตัวเชื่อมระบบเดิม

| ไฟล์ | หน้าที่หลัก |
| --- | --- |
| `Controller.php` | Base Controller มาตรฐานของ Laravel ที่รวม trait `AuthorizesRequests`, `DispatchesJobs`, `ValidatesRequests` |
| `DrdBackendController.php` | Bridge Controller แสดงหน้า `/backend/dashboard` และส่งต่อคำขอ API ไปยังไฟล์ procedural เดิมที่ `app/Services/Drd/api.php` ผ่าน `ob_start()` และ `$GLOBALS` |

## 2. ฝั่งหน้าบ้าน (Frontend)

| ไฟล์ | หน้าที่หลัก |
| --- | --- |
| `fn_page_control.php` | Controller หลักของหน้าเว็บไซต์ลูกค้า: หน้าแรก, สินค้า, โซลูชัน, บริการ, บทความ, เกม FujiMAC, สมัคร/ล็อกอิน/ลืมรหัสผ่าน/โปรไฟล์, ตะกร้าสินค้า/สั่งซื้อ/อัปโหลดสลิป, ขอใบเสนอราคาหลายรายการ และติดตามสถานะคำสั่งซื้อ |
| `GameRewardController.php` | API สำหรับมินิเกม FujiMAC: เริ่มรอบเกมและออก HMAC session token, แสดงของแถมที่ยังมีสต๊อก และรับคำขอแลกของแถม (จำกัด 1 สิทธิ์ต่อคน, ใช้ transaction + `lockForUpdate` ป้องกันสต๊อกติดลบ) |
| `ContactController.php` | จัดการข้อมูลผู้ติดต่อ (CRUD) ใช้ร่วมกันทั้งฝั่งหน้าบ้าน (`frontend.contacts.*`) และหลังบ้าน (`backend.system.contacts*`) โดยแยกด้วย `request()->is('backend*')` |

## 3. ฝั่งหลังบ้าน (Backend `/backend`)

| ไฟล์ | หน้าที่หลัก |
| --- | --- |
| `b_dashboardController.php` | หน้าแดชบอร์ดภาพรวม E-Commerce (KPI, สินค้าขายดี, กราฟเปรียบเทียบยอดออเดอร์/รายได้), `global_search` ตามสิทธิ์ Role, ระบบล็อกอิน/ออกหลังบ้าน (`/backend-login`), ยืนยันอีเมลสมาชิก และจัดการบัญชีสมาชิก (CRUD) |
| `b_goodsController.php` | จัดการสินค้า รูปภาพ (`type = 1`) สเปค (`type = 2`) และข้อมูลหลัก Type / Category / Brand (ป้องกันการลบหากยังมีสินค้าใช้งานอยู่) รวมถึง AJAX `get_category` |
| `b_machinesController.php` | จัดการข้อมูลเครื่องจักร/โซลูชัน (`solution`) และรูปภาพประกอบ (`solution_picture`) |
| `b_purchaseorderController.php` | จัดการคำสั่งซื้อ (PO), ใบขอเสนอราคา (QT), ตัวสร้างใบเสนอราคาแบบ Canvas (`Quotation Builder` คำนวณยอดรวมและ VAT 7% ฝั่งเซิร์ฟเวอร์), ส่ง PDF ทางอีเมลพร้อมแจ้งเตือนสมาชิก และหน้า `/backend/tracking-sync` |
| `b_staffController.php` | จัดการบัญชีพนักงาน/แอดมิน (`user_type` 4, 8): ค้นหา, เพิ่ม/แก้ไข, รีเซ็ตรหัสผ่าน, เปิด/ระงับสิทธิ์ และหน้าโปรไฟล์ส่วนตัวของพนักงาน |
| `b_systemSettingController.php` | จัดการลิงก์ดาวน์โหลดโปรแกรม (`link_program`), บทความ 2 ภาษา (โหมด Canvas/HTML พร้อมอัปโหลดรูปและวิดีโอแบบตรวจ magic bytes), หน้า `audit-logs`, คู่มือ `manual` และ `sandbox-guide` |
| `b_gameGiftController.php` | จัดการสต๊อกของแถมจากมินิเกม FujiMAC และอัปเดตสถานะรหัสรับสิทธิ์ (`issued`, `attached_to_order`, `fulfilled`, `expired`) |
| `b_mailController.php` | หน้าทดสอบส่งอีเมลฝั่งหลังบ้าน (มี sanitize กัน Header Injection) และ static helper สำหรับส่งอีเมลสมัครสมาชิก/ลืมรหัสผ่าน |
| `b_typhoonController.php` | ผู้ช่วย AI (Typhoon Ops Copilot): สรุปสถานการณ์ประจำวัน, ร่างหมายเหตุ, สร้างเนื้อหา 2 ภาษา, แชตถาม-ตอบคู่มือระบบ และช่วยกรอกโปรเจกต์/แตก Task จากใบเสนอราคา (มี fallback แบบ rule-based กรณี AI ไม่ตอบ) |

## แนวทางการพัฒนาและดูแลรักษา

1. **ระวังไฟล์ฐานข้อมูลเก่า**: ใน `b_purchaseorderController` และ `b_systemSettingController` มี helper ตรวจสอบคอลัมน์จริงใน DB ก่อน select/save (`Schema::getColumnListing`) เพื่อไม่ให้ระบบล่มเมื่อ schema ยังไม่ครบทุก migration
2. **ห้ามเชื่อราคาหรือยอดรวมจากฝั่ง Client**: ทั้ง `fn_page_control::confirm_order()` และ `b_purchaseorderController::computeCanvasTotalAmount()` จะคำนวณยอดเงินใหม่ฝั่งเซิร์ฟเวอร์เสมอ
3. **การแยกสิทธิ์ชัดเจน**: อย่าแก้ไขเงื่อนไขตรวจ `user_id` ใน `staff_update_password`, `updateOwnPassword`, `cancel_order` หรือ `download_quotation_pdf` เพราะเป็นตัวกัน IDOR
4. **ตรวจ Syntax ทุกครั้งหลังแก้**: รัน `php -l <file>` ก่อนส่งมอบเสมอ
