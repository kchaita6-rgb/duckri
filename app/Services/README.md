# คู่มือ Services (`app/Services`)

เอกสารนี้สรุปภาพรวม Service หลักทั้งหมดใน `app/Services` และโมดูล ERP ภายใน `app/Services/Drd` เพื่อให้ทีมพัฒนาเห็นหน้าที่ จุดที่เรียกใช้ และข้อควรระวังก่อนลงมือแก้ไข

---

## 1. Laravel Application Services (`app/Services/*.php`)

| Service | แก้ปัญหาอะไร / หน้าที่หลัก | เมธอดสำคัญ | ข้อควรระวังสำคัญ |
| :--- | :--- | :--- | :--- |
| **`AntiBotService`** | ป้องกันบอทและสแปมบนฟอร์มสาธารณะ 3 ชั้น: Signed Timestamp (`_form_ts`), Honeypot (`website_url`) และ Cloudflare Turnstile (`cf-turnstile-response`) | `generateTimestampToken()`, `verifyTimestampToken()`, `isHoneypotTriggered()`, `isTurnstileEnabled()`, `verifyTurnstile()` | หากไม่ได้ตั้งค่า Turnstile keys จะคืน `true` (ข้ามการเช็ก) แต่ถ้าเปิดใช้แล้ว API ล่มจะคืน `false` (fail-closed) |
| **`AuditLogger`** | บันทึกประวัติการใช้งานสำคัญของผู้ดูแลระบบลงตาราง `audit_logs` พร้อมตัด/ปิดบังข้อมูลลับและ PII (`[REDACTED]`) แบบ recursive | `ensureTable()`, `log()`, `redactSensitive()` | จะจับ exception และ log warning แทนการ throw เพื่อไม่ให้ flow หลักพังใน DB ที่จำกัดสิทธิ์ DDL |
| **`BackendStaffService`** | จัดการบัญชีพนักงานหลังบ้าน (`user_type` 4 และ 8) และซิงก์ข้อมูลให้ตรงกันระหว่างตาราง `users` กับ `drd_users` | `validateUsername()`, `resolveUniqueEmail()`, `saveStaff()`, `toggleStatus()`, `resetPassword()`, `updateOwnProfile()`, `syncToDrdUsers()` | ห้ามแก้สิทธิ์/สร้างพนักงานโดยข้าม service นี้ เพื่อกันข้อมูลสองตารางหลุดซิงก์ และกันแอดมินปิด/ลดสิทธิ์บัญชีตัวเอง |
| **`OrderTrackingService`** | ค้นหาและจัดรูปแบบสถานะคำสั่งซื้อ (`PO`/`OR`) และใบเสนอราคา (`QT`) พร้อมเชื่อมความคืบหน้าโครงการจริงจาก `drd_projects` / `drd_tasks` | `formatOrderCode()`, `formatQuotationCode()`, `searchByCode()`, `getMemberHistory()`, `getLinkedProjectForRecord()` | ปิดบังชื่อ บริษัท และอีเมลอัตโนมัติ (masking) เมื่อผู้ค้นหาไม่ใช่เจ้าของรายการ เพื่อความปลอดภัยตาม PDPA |
| **`TyphoonService`** | เชื่อมต่อ AI Assistant หลังบ้านกับ OpenTyphoon API (OpenAI-compatible `/chat/completions`) และเตรียมบริบทแบบไม่ส่ง PII | `isConfigured()`, `defaultModel()`, `resolveModel()`, `chat()`, `buildOperationalSnapshot()`, `buildMaskedDocumentContext()`, `recentLists()` | ต้องตั้งค่า `TYPHOON_API_KEY` ใน `.env`; มี fallback หา CA bundle บน Windows/XAMPP เพื่อเปิด TLS verify เสมอ |
| **`UploadHardeningService`** | ป้องกันช่องโหว่ File Upload และ Path Traversal: ตรวจนามสกุลซ้อน, allowlist นามสกุล/MIME, สแกนเนื้อหาทั้งไฟล์แบบ chunked, ตรวจ `finfo`, `getimagesize()` / `%PDF-`, ตั้งชื่อสุ่ม UUID | `storeUploadedFile()`, `deletePublicFile()` | ไม่อนุญาต SVG โดยเจตนา (กัน Stored XSS) และ `deletePublicFile()` ลบได้เฉพาะไฟล์ภายใต้ `public/backend/img` |

---

## 2. โมดูล DRD Project Management & ERP (`app/Services/Drd/*.php`)

โมดูลนี้เขียนแบบ procedural PHP พร้อม `declare(strict_types=1);` เพื่อใช้งานได้ทั้งผ่าน **Laravel Bridge** (`DRD_LARAVEL_BRIDGE`) และแบบ standalone JSON API

| ไฟล์ | หน้าที่หลัก | ส่วน/ฟังก์ชันสำคัญ | ข้อควรระวังสำคัญ |
| :--- | :--- | :--- | :--- |
| **`config.php`** | กำหนด timezone (`Asia/Bangkok`), ค่าเชื่อมต่อ DB, ค่าคงที่ตัวเลือก (`DRD_CONFIG`) และป้ายภาษาไทย (`DRD_LABELS`) | `DRD_CONFIG`, `DRD_LABELS`, ค่าคงที่ `DRD_DB_*` | มี fallback DB credential ในโค้ดสำหรับการรันนอก Laravel — ใน production ควรกำหนดผ่าน `.env` / Laravel config เสมอ |
| **`db.php`** | Helper พื้นฐานของ DRD: การเชื่อมต่อ PDO, UUIDv4, ทำความสะอาด input, ดึงผู้ใช้ปัจจุบัน/ตรวจสิทธิ์, Activity Log และ Notifications | `getDb()`, `getCurrentUser()`, `requireRole()`, `canManageProject()`, `logActivity()`, `notifyUser()`, `forUpdateClause()` | `getCurrentUser()` ดึงจาก Laravel backend session เป็นหลัก และ auto-sync จาก `users` ไป `drd_users` หากยังไม่มีแถว; `forUpdateClause()` ใส่ `FOR UPDATE` เฉพาะบน MySQL เพื่อให้รันเทสต์บน SQLite ได้ |
| **`bom_procurement.php`** | ระบบสูตรอะไหล่ (BOM), การจอง/เบิกหักสต๊อกตามโครงการ และการจัดการใบขอเบิก/สั่งซื้ออะไหล่เติมสต๊อกอัตโนมัติ (PR/PO) | `ensureBomAndProcurementSchema()`, `saveBomItemRecord()`, `syncProjectBomAllocation()` (`RESERVE`/`ISSUE`/`RELEASE`), `checkAndAutoCreateReplenishmentOrder()`, `generateLowStockPurchaseOrders()`, `saveManualSparePartOrder()`, `receiveSparePartOrderRecord()`, `topUpWaitingReservationsForStockItem()` | ต้องเรียกฟังก์ชันตัด/จอง/รับสต๊อกภายใต้ DB transaction เสมอ; เมื่อรับอะไหล่เข้าคลัง ระบบจะจัดสรรยอดว่างให้โครงการที่รอค้างแบบ FIFO อัตโนมัติ |
| **`api.php`** | Router หลักของ DRD API (`switch ($action)`) ครอบคลุม 30+ actions ด้านโครงการ งาน สต๊อก BOM จัดซื้อ KPI และประวัติการอัปเดต | `ensureErpSchema()`, `getDashboardData()`, `refreshProjectProgress()`, และ actions เช่น `getBootstrapData`, `createProject`, `updateProject`, `recordStockTransaction`, `getKpiReport`, `convertToProject`, `reserveProjectBom`, `issueProjectBom`, `receiveSparePartOrder` | หากเกิด exception ระหว่าง transaction จะ rollback ทั้งก้อนและคืน `{ "error": "..." }` (HTTP 400); ฟังก์ชันช่วยถูกครอบด้วย `if (!function_exists('sanitizeUser'))` กัน redeclare |

---

## ข้อสังเกตเรื่องการแยกตารางสต๊อก
ระบบมีตารางสต๊อก **2 ชุด** ที่ใช้งานคนละบริบท:
1. **`inventory_stocks`** (Laravel `App\Models\InventoryStock`) — สต๊อกสินค้า/วัตถุดิบฝั่งหน้าจัดการ Operations แบบง่าย
2. **`drd_stock_items`** (จัดการผ่าน `app/Services/Drd/*`) — สต๊อกอะไหล่/เครื่องจักร/วัตถุดิบเต็มรูปแบบ รองรับยอดจอง (`reservedQuantity`), BOM และใบขอสั่งซื้ออัตโนมัติ (`drd_spare_part_orders`)

ก่อนเพิ่มฟีเจอร์หรือแก้สูตรคำนวณสต๊อก ควรตรวจสอบให้ชัดว่าหน้านั้นเชื่อมกับตารางชุดใด
