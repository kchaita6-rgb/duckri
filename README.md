# Duckriders Web Application (Laravel)

ระบบเว็บไซต์หลักและหลังบ้านบริหารจัดการของ **Duck Riders Development Co., Ltd. (DRD)** พัฒนาด้วย **Laravel** (รองรับ PHP 7.4 บนเครื่อง Local)

---

## ความสามารถหลักของระบบ

1. **เว็บไซต์หน้าบ้าน (Frontend — รองรับภาษาไทย/อังกฤษ)**
   - หน้าแรก, เกี่ยวกับเรา, บริการ, โซลูชัน/ผลงาน (`solutions`), บทความเทคนิค (`blogs`)
   - แคตตาล็อกสินค้า แยกตามหมวดหมู่/ประเภท/แบรนด์ (`products`)
   - ระบบตะกร้าสินค้า, ขอใบเสนอราคา (`request_quote`), ประวัติคำสั่งซื้อ และโปรไฟล์สมาชิก
   - มินิเกมโปรโมตปั๊มลม FujiMAC พร้อมระบบรับของขวัญ/รางวัล (`games`)
   - รองรับ UI แยกเฉพาะมือถือแนวตั้ง (Stitch Mobile Portrait CSS)

2. **ระบบหลังบ้าน (Backend Admin)**
   - แดชบอร์ดภาพรวม, จัดการพนักงานและสิทธิ์ตามบทบาท (RBAC)
   - จัดการสินค้า หมวดหมู่ ประเภทสินค้า แบรนด์ และสไตล์ Sidebar
   - จัดการใบเสนอราคา (Quotation Builder) และใบสั่งซื้อ (Purchase Order) พร้อมแจ้งเตือนอีเมล
   - จัดการเครื่องจักร/ตารางผลิต และของรางวัลจากมินิเกม
   - ระบบจัดการโครงการภายใน **DRD Project Management** (Projects, Tasks, Stock, BOM, KPI)
   - ระบบผู้ช่วย AI (**TyphoonService**) และระบบป้องกันสแปม/บอท (**AntiBotService**)

---

## โครงสร้างโฟลเดอร์สำคัญ

```text
duckriders/
├── app/               # Logic หลัก (Controllers, Middleware, Models, Services, Mail, Support)
├── bootstrap/         # จุดประกอบแอปพลิเคชัน Laravel (app.php)
├── config/            # ไฟล์ตั้งค่าระบบและค่าคงที่ (globalconfig.php, services.php ฯลฯ)
├── database/          # Migrations, Seeders และ Factories
├── db/                # ไฟล์ SQL Dump และ Script เพิ่มข้อมูลสินค้า/บทความ
├── public/            # Web root (index.php, CSS/JS, รูปภาพ, assets)
├── resources/         # Views (Blade templates), ไฟล์แปลภาษา TH/EN, JS/Sass ต้นฉบับ
├── routes/            # แผนที่ URL ของเว็บ (web.php, api.php, console.php, channels.php)
├── tests/             # ชุดทดสอบอัตโนมัติ (PHPUnit Feature & Unit Tests)
├── server.php         # จำลอง mod_rewrite สำหรับคำสั่ง php artisan serve
└── webpack.mix.js     # ตั้งค่า Build assets ด้วย Laravel Mix
```

แต่ละโฟลเดอร์หลักมีไฟล์ `README.md` อธิบายรายละเอียดไว้ภายในแล้ว

---

## การรันและตรวจสอบระบบ

### เปิดเซิร์ฟเวอร์พัฒนา (Local Dev)
```powershell
# แนะนำ: รันสคริปต์ ..\run_web.bat จากโฟลเดอร์บน หรือรันเองในโฟลเดอร์นี้:
C:\php74\php.exe artisan serve --port=8000
```

### รันชุดทดสอบ (PHPUnit)
```powershell
vendor\bin\phpunit
```

### Build ไฟล์ JS/CSS จาก `resources/`
```powershell
npm run dev    # สำหรับพัฒนา
npm run prod   # สำหรับ production
```

---

## ข้อควรระวังสำหรับ Dev. คนใหม่

- **ห้ามแก้ไฟล์ใน `vendor/`, `public/vendor/`, `public/backend/plugins/` และ `public/phpMyAdmin/`** เพราะเป็นไลบรารีภายนอก
- **ความเข้ากันได้ของ PHP:** เครื่องรันจริง/Local ใช้ PHP 7.4 หลีกเลี่ยง syntax เฉพาะ PHP 8+ (เช่น named arguments, `match`, union types)
- **การแก้สไตล์หน้าบ้าน:** ควรแก้ที่ `public/frontend/css/responsive-overrides.css` หรือ `mobile-portrait-stitch.css` แทนการแก้ `style.css` (ซึ่งเป็น Bootstrap ที่คอมไพล์แล้ว)
- **ความปลอดภัย:** อย่า commit ไฟล์ `.env` หรือ API key จริงขึ้น Git
