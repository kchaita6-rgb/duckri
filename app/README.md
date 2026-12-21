# โครงสร้างโฟลเดอร์ `app/` — ระบบ DuckRiders (Laravel)

โฟลเดอร์นี้เก็บโค้ดฝั่งเซิร์ฟเวอร์ทั้งหมดของแอปพลิเคชัน DuckRiders โดยแบ่งความรับผิดชอบออกเป็นโมดูลย่อยดังนี้:

## ภาพรวมโฟลเดอร์

| โฟลเดอร์ / ไฟล์ | หน้าที่หลัก |
| --- | --- |
| `User.php` | โมเดลผู้ใช้มาตรฐานของ Laravel (`Authenticatable`) ส่วนใหญ่ของระบบจริงใช้ `App\Models\users` |
| `Console/Kernel.php` | ศูนย์กลางจัดการ Artisan Command และงานตั้งเวลา (Cron Scheduler) |
| `Exceptions/Handler.php` | จัดการ Exception ส่วนกลาง กำหนดว่าจะ report อะไรลง Log และแปลงเป็น HTTP Response อย่างไร |
| `Http/Kernel.php` | กำหนดชุด Middleware ทั้ง Global, กลุ่ม (`web`/`api`) และชื่อย่อสำหรับ route (`CheckMaster`, `backend.access`, `antibot`) |
| `Http/Middleware/` | ตัวกรอง Request ก่อนเข้า Controller (ล็อกอิน, สิทธิ์ Role หลังบ้าน, ภาษา th/en, ป้องกันบอท, CSRF ฯลฯ) |
| `Http/Controllers/` | ตัวควบคุมหลักของฝั่งหน้าบ้าน (`/`) และหลังบ้าน (`/backend`) ดูรายละเอียดใน [`Http/Controllers/README.md`](./Http/Controllers/README.md) |
| `Providers/` | Service Providers ที่ bootstrap ระบบ (เช่น โหลด `LocaleHelper.php`, บังคับ HTTPS บน production, ผูก routes/events) |
| `Models/` | Eloquent Models ทั้งหมดที่เชื่อมกับตารางในฐานข้อมูล *(นอกขอบเขตที่แก้ในรอบนี้)* |
| `Mail/` | คลาส Mailable สำหรับส่งอีเมลแจ้งเตือนและใบเสนอราคา *(นอกขอบเขตที่แก้ในรอบนี้)* |
| `Services/` | Business Logic ที่แยกออกมาเป็นบริการ เช่น `AntiBotService`, `AuditLogger`, `OrderTrackingService`, `TyphoonService`, `UploadHardeningService` และสะพานเชื่อม `Services/Drd/` *(นอกขอบเขตที่แก้ในรอบนี้)* |
| `Support/` | คลาส/ฟังก์ชันช่วยเหลือกลาง เช่น `BackendRole` (RBAC) และ `LocaleHelper` (สองภาษา th/en) *(นอกขอบเขตที่แก้ในรอบนี้)* |

## Middleware สำคัญที่เพิ่มเองสำหรับโปรเจกต์

- **`CheckMaster`** (`app/Http/Middleware/CheckMaster.php`): ตรวจสอบ session ของแอดมิน/พนักงานหลังบ้าน (`user_type` 4 หรือ 8 และ `status = 1`), ตรวจซ้ำฝั่ง `drd_users.isActive` และซิงก์ Role ล่าสุดลง session ทุก request
- **`CheckBackendAccess`** (`app/Http/Middleware/CheckBackendAccess.php`): ควบคุมสิทธิ์เข้าถึงแต่ละโมดูลใน `/backend` ผ่าน `backend.access:<module>` โดยอิงจาก `BackendRole::canAccess()`
- **`SetFrontendLocale`** (`app/Http/Middleware/SetFrontendLocale.php`): จัดการภาษาฝั่งหน้าบ้าน (`th` / `en`) ตามลำดับ `?lang=` → `session('locale')` → `cookie('dr_locale')` → ค่าเริ่มต้น `'th'` และข้าม `/backend*`
- **`VerifyAntiBot`** (`app/Http/Middleware/VerifyAntiBot.php`): ป้องกันบอทส่งฟอร์มสาธารณะ 3 ชั้น (Honeypot → Timestamp Token → Cloudflare Turnstile)

## ข้อสังเกตสำคัญสำหรับนักพัฒนา

- **การแยกบัญชีผู้ใช้**: `users.user_type = 1` คือสมาชิกหน้าบ้าน ส่วน `user_type` เป็น `4` หรือ `8` คือพนักงาน/แอดมินหลังบ้าน
- **การเข้ารหัสรหัสผ่าน**: ระบบล็อกอินทั้งหน้าบ้านและหลังบ้านรองรับรหัสผ่าน Bcrypt และจะอัปเกรดรหัสผ่านเก่าที่เป็น SHA-256 ให้เป็น Bcrypt อัตโนมัติทันทีที่ผู้ใช้ล็อกอินสำเร็จ
- **ความเข้ากันได้ของภาษา**: รองรับทั้ง PHP 7.4 และ PHP 8.x และควรเช็ก syntax ด้วย `php -l` หลังแก้ไขทุกครั้ง
- **การซิงก์สถานะ**: การเปลี่ยนแปลงใน `/backend` (PO/QT) เชื่อมโยงกับหน้าลูกค้า `/purchase_history` ผ่าน `OrderTrackingService` และตรวจสอบได้จาก `/backend/tracking-sync`
