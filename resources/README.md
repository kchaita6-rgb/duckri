# โครงสร้างโฟลเดอร์ `resources/`

โฟลเดอร์นี้เก็บทรัพยากรสำหรับส่วนแสดงผลของโปรเจกต์ DuckRiders ทั้ง Blade templates (`views/`), ไฟล์แปลภาษา (`lang/`), JavaScript (`js/`) และ Sass (`sass/`)

```text
resources/
├── README.md          # เอกสารอธิบายโครงสร้างโฟลเดอร์ resources/
├── js/                # JavaScript entry point สำหรับ Laravel Mix
├── sass/              # SCSS entry point สำหรับ Laravel Mix
├── lang/              # ข้อความแปลภาษาไทย (th/) และอังกฤษ (en/)
└── views/             # Blade templates แบ่งตามฝั่งการใช้งาน
```

---

## 1. `views/` — Blade Templates

แบ่งเป็น 3 กลุ่มหลักตามส่วนของระบบ:

| โฟลเดอร์ / ไฟล์ | รายละเอียด |
| --- | --- |
| `views/backend/` | หน้าจอระบบหลังบ้าน (DRD Industrial Console) แยกเป็นโมดูลย่อย:<br>• `dashboard/` — DRD SPA Dashboard (โครงการ, งาน, BOM, KPI)<br>• `drd/` — หน้าจอเฉพาะของระบบ DRD<br>• `goods/` — จัดการสินค้า ประเภท หมวดหมู่ และแบรนด์<br>• `layouts/` — Layout/Sidebar/Header กลางของหลังบ้าน<br>• `login/` — หน้าเข้าสู่ระบบ `/backend-login`<br>• `machines/` — จัดการเครื่องจักร & โซลูชัน<br>• `mail/`, `mail_template/` — หน้าส่งอีเมลและเทมเพลตอีเมล<br>• `purchaseorder/` — คำสั่งซื้อและใบเสนอราคา<br>• `system/` — บทความ, พนักงาน, สมาชิก, Audit Logs, คู่มือ, Sandbox, AI Assistant |
| `views/frontend/` | หน้าเว็บไซต์หลักฝั่งลูกค้า ประกอบด้วย:<br>• โฟลเดอร์ย่อย: `layouts/`, `partials/`, `contacts/`, `games/`<br>• หน้าหลัก: `home`, `about`, `service`, `solutions`, `solution`, `products`, `product`, `blogs`, `blog`, `contact`, `downloads`, `request_quote`, `cart`, `checkout`, `profile`, `purchase_history`, `order_detail`, `terms`, `privacy`, `security`, `404` |
| `views/emails/` | เทมเพลตอีเมลฝั่งระบบ (เช่น `request_quote.blade.php` สำหรับแจ้งเตือนคำขอใบเสนอราคา) |
| `views/welcome.blade.php` | หน้า welcome เริ่มต้นของ Laravel |

---

## 2. `lang/` — ไฟล์แปลภาษา (ไทย / อังกฤษ)

ระบบหน้าบ้านรองรับ 2 ภาษา (`th` เป็นค่าเริ่มต้น และ `en`) โดยแยกเก็บเป็นโฟลเดอร์ย่อย `lang/th/` (17 ไฟล์) และ `lang/en/` (20 ไฟล์):

### ไฟล์แปลภาษาที่ใช้ร่วมกันทั้ง `th/` และ `en/`

| ไฟล์ | หน้า / ส่วนที่เก็บข้อความ |
| --- | --- |
| `frontend.php` | โครงสร้างส่วนกลางของหน้าเว็บ (SEO meta, topbar, เมนูหลัก, เมนูมือถือ, quick quote, footer) |
| `home.php` | หน้าแรก (แบนเนอร์, บทนำ, โซลูชันแนะนำ, สินค้าขายดี, บทความล่าสุด) |
| `pages.php` | หน้าติดต่อเรา (`contact`), รายการ/อ่านบทความ (`blogs`, `blog_detail`), หน้า 404, `terms`, `privacy` |
| `catalog.php` | หน้ารายการสินค้าและรายละเอียดสินค้า (`products`, `product_detail`) |
| `commerce.php` | ตะกร้า (`cart`), ชำระเงิน (`checkout`), ขอใบเสนอราคา (`quote`), พอร์ทัลลูกค้า (`portal`), รายละเอียดออเดอร์ (`order_detail`), ติดตามสถานะ (`tracking`) และข้อความแจ้งเตือน (`messages`) |
| `blog_ui.php` | ป้ายกำกับและ UI ของหน้ารวมบทความและหน้าอ่านบทความ |
| `solutions_service.php` | หน้า `about`, `service`, `solutions`, ไทม์ไลน์, `project_showcases` และ `capability_pillars` |
| `solutions_panels.php` | แท็บรายละเอียดบริการครบวงจร 6 ด้าน (`p1`–`p6`) และปุ่ม CTA |
| `toyo.php` | ข้อมูลสเปกสินค้า TOYO Robotics (CGTH, CHG2, ETB, ETH, GTH, Rod Type) |
| `validation.php` | ข้อความแจ้งเตือนเมื่อ validate ฟอร์มไม่ผ่าน |
| `blog_9.php` | บทความคู่มือ ID 9: ปั๊มลมไดอะแฟรม FUJIMAC |
| `blog_10.php` | บทความกรณีศึกษา ID 10: BODY MARKING MACHINE – EP.1 |
| `blog_11.php` | บทความกรณีศึกษา ID 11: ชุดฝึกเขียนโปรแกรม PLC รุ่น MELSEC iQ-R Series |
| `blog_12.php` | บทความกรณีศึกษา ID 12: RETURN TANK ระบบหมุนเวียนน้ำหล่อเย็นเครื่อง CNC |
| `blog_13.php` | บทความกรณีศึกษา ID 13: OVERHAUL LEAK TEST MACHINE – EP.1 |
| `blog_14.php` | บทความกรณีศึกษา ID 14: Q-Lock Element Pin & Mobile Cobot Automation |
| `blog_15.php` | บทความคู่มือ ID 15: การเลือก TOYO Robotics Electric Actuator |

### ไฟล์มาตรฐาน Laravel ที่มีเฉพาะใน `en/`

| ไฟล์ | หน้าที่ |
| --- | --- |
| `en/auth.php` | ข้อความล็อกอินไม่สำเร็จและ throttle ของ Laravel Auth |
| `en/passwords.php` | ข้อความสถานะการรีเซ็ตรหัสผ่านของ Laravel |
| `en/pagination.php` | ข้อความปุ่มแบ่งหน้า (`previous`, `next`) |

> **ข้อควรระวัง:** ใน `resources/lang/en/` มีไฟล์ `laravel.log` อยู่ ซึ่ง **ไม่ใช่ไฟล์แปลภาษา** ห้ามแก้ไขหรือโหลดเป็น array แปลภาษา

---

## 3. `js/` — JavaScript (Laravel Mix)

| ไฟล์ | หน้าที่ |
| --- | --- |
| [`js/app.js`](js/app.js) | ไฟล์ entry point หลักที่โหลด `bootstrap.js` เพื่อนำไปคอมไพล์ด้วย Laravel Mix |
| [`js/bootstrap.js`](js/bootstrap.js) | ตั้งค่าไลบรารีส่วนกลาง (`lodash`, `axios` พร้อม header `X-Requested-With` และจุดเปิดใช้งาน Laravel Echo/Pusher ที่ปิดคอมเมนต์ไว้) |

---

## 4. `sass/` — Stylesheets (Laravel Mix)

| ไฟล์ | หน้าที่ |
| --- | --- |
| [`sass/app.scss`](sass/app.scss) | ไฟล์ entry point หลักสำหรับ SCSS (ปัจจุบันเป็นไฟล์เปล่า พร้อมเพิ่มสไตล์กลางหรือ import เพิ่มเติมได้) |
