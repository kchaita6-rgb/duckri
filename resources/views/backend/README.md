# คู่มือโครงสร้าง Views ระบบหลังบ้าน (`/backend`)

โฟลเดอร์นี้เก็บ Blade templates ทั้งหมดของ **DuckRiders Industrial Console (`/backend`)** จำนวน **77 ไฟล์** (`.blade.php` ทั้งหมด)

> **แนวทางการใส่ Comment:** ทุกไฟล์ใช้ `{{-- ... --}}` (Blade comment) เท่านั้น เพื่อไม่ให้ comment รั่วออกไปใน HTML ฝั่งผู้ใช้

---

## สรุปโครงสร้างโฟลเดอร์ย่อย

| โฟลเดอร์ | จำนวนไฟล์ | หน้าที่หลัก | Route สำคัญ |
|---|---:|---|---|
| [`dashboard/`](./dashboard) | 9 | หน้า Dashboard แบบเดิม (AdminLTE + Chart.js), หน้าจัดการสมาชิก/ลูกค้า, โปรไฟล์พนักงาน และหน้า Error 403/404 | `/backend/member*`, `/backend/staff_profile` |
| [`drd/`](./drd) | 3 | ระบบ SPA ปฏิบัติการหลัก DRD (Executive & Operations): ภาพรวม, โปรเจกต์ Kanban, งาน Gantt, สต๊อก/BOM, ยอดขาย, KPI และสิทธิ์ DRD | `/backend/dashboard` (`?view=...`), `/backend/api` |
| [`goods/`](./goods) | 13 | จัดการสินค้าพร้อมส่ง, รูปสินค้า/สเปค (Dropzone), ประเภทสินค้า + ตัวแต่งพื้นหลัง Sidebar (`/products`), หมวดหมู่ และแบรนด์ | `/backend/listproduct`, `/backend/newproduct`, `/backend/manage_*` |
| [`layouts/`](./layouts) | 15 | Master layouts (`dashboard`, `login`, `error404`) และ partials กลางใน `_global/` (ธีม CSS, Sidebar, Navbar, Footer, DataTables/Dropzone/DatePicker, Typhoon AI Drawer) | — |
| [`login/`](./login) | 1 | หน้าเข้าสู่ระบบผู้ดูแลระบบหลังบ้านแบบ Split-screen พร้อม AJAX Login และแอนิเมชัน | `POST /backend-login` |
| [`machines/`](./machines) | 5 | จัดการเครื่องจักร/โซลูชัน (รายการ, เพิ่ม, แก้ไข, ดูรายละเอียด, อัปโหลดรูป Dropzone) | `/backend/listmachine`, `/backend/newmachine`, `/backend/editmachine/{id}` |
| [`mail/`](./mail) | 1 | หน้าเขียนและส่งอีเมลติดต่อลูกค้า พร้อม Live Preview สลับโหมดสว่าง/มืด | `POST /backend/sendmail` |
| [`mail_template/`](./mail_template) | 4 | เทมเพลตอีเมล HTML สำหรับส่งใบเสนอราคา, รีเซ็ตรหัสผ่าน, ยืนยันอีเมลสมาชิก และอีเมลบริการมาตรฐาน (รองรับ Dark Mode) | — |
| [`purchaseorder/`](./purchaseorder) | 7 | จัดการคำสั่งซื้อ (PO), คำขอใบเสนอราคา (QT), Quotation Builder แบบ Canvas A4 (Export PDF/DOCX + ส่งอีเมล) และหน้าซิงก์สถานะ `/purchase_history` | `/backend/list_purchaseorder`, `/backend/list_quotation`, `/backend/quotation-builder/{id}`, `/backend/tracking-sync` |
| [`system/`](./system) | 19 | จัดการบทความ (Canvas Editor 2 ภาษา), ข้อความติดต่อ B2B, ลิงก์โปรแกรม, ของแถมเกม FujiMAC, บัญชีพนักงานหลังบ้าน, Audit Logs, คู่มือ, Sandbox และศูนย์ผู้ช่วย Typhoon AI | `/backend/list_article`, `/backend/contacts*`, `/backend/link_program`, `/backend/game-gifts`, `/backend/staff*`, `/backend/audit-logs`, `/backend/manual`, `/backend/sandbox-guide`, `/backend/ai-assistant` |

---

## แผนที่หาไฟล์แก้ไขแบบเร็ว (Quick Lookup)

### 1. โครงหน้าเว็บและเมนูหลังบ้าน (`layouts/`)
- `layouts/dashboard.blade.php` — Master Layout หลัก (Sidebar + Navbar + Content + Footer + Typhoon AI Drawer + Ctrl+K Search)
- `layouts/login.blade.php` / `layouts/error404.blade.php` — Layout หน้า Login และหน้า 404
- `layouts/_global/industrial_theme.blade.php` — Design Tokens (`--dr-*`) และสไตล์ธีม Industrial Console ทั้งระบบ
- `layouts/_global/sidebar.blade.php` — เมนูด้านซ้าย (Operations / E-Commerce / System) เช็กสิทธิ์ผ่าน `BackendRole::canAccess()` และแสดง Badge แจ้งเตือน
- `layouts/_global/navbar.blade.php` — Topbar (ค้นหาด่วน, ปุ่ม AI, คู่มือ, กระดิ่งแจ้งเตือน, โปรไฟล์ และปุ่ม Logout)
- `layouts/_global/typhoon_drawer.blade.php` — ปุ่มลอยและ Drawer ช่วยร่างข้อความด้วย Typhoon AI (ฝังอัตโนมัติใน `textarea` ที่ไม่มี class `.dr-no-ai`)
- `layouts/_global/{css,js}_{table,dropzone,form_and_date}.blade.php` — Partial โหลดปลั๊กอิน DataTables, Dropzone, Select2/DateRangePicker
- `layouts/_global/footer.blade.php`, `layouts/_global/controlsidebar.blade.php` — Footer และแถบด้านขวาสำรองของ AdminLTE

### 2. ระบบปฏิบัติการหลัก DRD SPA (`drd/`)
- `drd/dashboard.blade.php` — หน้าโฮสต์ SPA ที่โหลด `styles.blade.php` และ `scripts.blade.php`
- `drd/styles.blade.php` — CSS ทั้งหมดของ DRD SPA (Kanban, Gantt, Stock, KPI, Modals)
- `drd/scripts.blade.php` — โค้ด JS SPA ทั้งหมด (`POST /backend/api?action=...`) ประกอบด้วย `renderDashboard`, `renderProjects`, `renderTasks`, `renderStock`, `renderSales`, `renderKpi`, `renderAdmin`

### 3. แดชบอร์ด สมาชิก โปรไฟล์ และ Error (`dashboard/`)
- `dashboard/index.blade.php` — หน้า Dashboard แบบเดิม (KPI Cards, กราฟ Chart.js, สินค้าขายดี, ออเดอร์ล่าสุด)
- `dashboard/list_member.blade.php` — รายชื่อลูกค้า (`user_type = 1`) + KPI + Modal ดูรายละเอียด
- `dashboard/member_add.blade.php` / `member_edit.blade.php` / `member_address.blade.php` / `member_reset_password.blade.php` — ฟอร์มจัดการข้อมูลสมาชิก ที่อยู่ และรีเซ็ตรหัสผ่าน
- `dashboard/staff_profile.blade.php` — โปรไฟล์พนักงานหลังบ้านและฟอร์มเปลี่ยนรหัสผ่านของตนเอง
- `dashboard/403.blade.php` / `404.blade.php` — หน้าแจ้งไม่มีสิทธิ์และไม่พบหน้า

### 4. สินค้า เครื่องจักร และหมวดหมู่ (`goods/`, `machines/`)
- `goods/_tabs.blade.php` — แถบแท็บย่อยร่วมของหมวดสินค้า/เครื่องจักร/ประเภท/หมวดหมู่/แบรนด์
- `goods/list_product.blade.php` / `add_product.blade.php` / `edit_product.blade.php` / `view_product.blade.php` / `filedrop_product2.blade.php` — จัดการสินค้าและอัปโหลดรูปสินค้า/สเปค
- `goods/manage_type_product.blade.php` / `edit_type_product.blade.php` / `_type_style_editor.blade.php` — จัดการประเภทสินค้า + Visual Studio แต่งพื้นหลัง Sidebar หน้า `/products`
- `goods/manage_category_product.blade.php` / `edit_category_product.blade.php` — จัดการหมวดหมู่สินค้า (ผูกกับ `product_type_id`)
- `goods/manage_brand_product.blade.php` / `edit_brand_product.blade.php` — จัดการแบรนด์สินค้า
- `machines/{list,add,edit,view,filedrop}_machine.blade.php` — จัดการเครื่องจักร/โซลูชันและอัปโหลดรูปภาพ

### 5. คำสั่งซื้อ ใบเสนอราคา และซิงก์สถานะ (`purchaseorder/`)
- `purchaseorder/_tabs.blade.php` — แถบแท็บย่อยพร้อม Badge นับ PO/QT/รอเลขพัสดุ
- `purchaseorder/list_purchaseorder.blade.php` / `purchaseorder_view.blade.php` — รายการและรายละเอียดคำสั่งซื้อ ตรวจสลิป อัปเดตสถานะ 0–4 เลขพัสดุ และหมายเหตุถึงลูกค้า
- `purchaseorder/list_quatation.blade.php` / `view_quatation.blade.php` — รายการและรายละเอียดคำขอใบเสนอราคา อัปเดตสถานะ 0–2
- `purchaseorder/quotation_builder.blade.php` — เครื่องมือออกใบเสนอราคาแบบ Canvas A4 (Export PDF/DOCX + ส่งอีเมลลูกค้า)
- `purchaseorder/tracking_sync.blade.php` — หน้าซิงก์สถานะ PO/OR/QT และจำลองผลลัพธ์บน `/purchase_history`

### 6. อีเมลและเทมเพลต (`mail/`, `mail_template/`)
- `mail/mailtest.blade.php` — ฟอร์มส่งอีเมลพร้อม Live Preview (Light/Dark)
- `mail_template/sendmail.blade.php` — เทมเพลตอีเมลมาตรฐาน (ธีม Industrial Console รองรับ Dark Mode)
- `mail_template/quotation_sent.blade.php` — เทมเพลตอีเมลส่งใบเสนอราคาพร้อมไฟล์แนบ PDF
- `mail_template/send_register_mail.blade.php` / `send_forgetpassword_mail.blade.php` — เทมเพลตยืนยันอีเมลสมาชิกและแจ้งรหัสผ่านใหม่

### 7. ตั้งค่าระบบ เนื้อหา คู่มือ และ AI (`system/`)
- `system/_tabs.blade.php` — แถบแท็บย่อยร่วม (ตรวจสิทธิ์ผ่าน `BackendRole::canAccess()`)
- `system/list_article.blade.php` / `add_article.blade.php` / `edit_article.blade.php` / `filedrop_article.blade.php` / `_canvas_editor.blade.php` — จัดการบทความและตัวออกแบบ Canvas 2 ภาษา (TH/EN)
- `system/contacts.blade.php` / `contacts_create.blade.php` / `contacts_edit.blade.php` — จัดการข้อความและรายชื่อติดต่อ B2B
- `system/link_program.blade.php` / `add_link_program.blade.php` / `edit_link_program.blade.php` — จัดการลิงก์โปรแกรมภายใน
- `system/game_gifts.blade.php` — จัดการสต๊อกของแถมและรหัส `DRD-GIFT-XXXXXX` แคมเปญเกม FujiMAC
- `system/staff_index.blade.php` / `staff_form.blade.php` — จัดการบัญชีผู้ใช้งานหลังบ้าน ระดับสิทธิ์ (Role Matrix) และเปิด/ปิดบัญชี
- `system/audit_logs.blade.php` — ตรวจสอบประวัติการใช้งานและความปลอดภัย (Audit Trail)
- `system/manual.blade.php` — คู่มือการใช้งานระบบหลังบ้านฉบับละเอียด 11 หมวด (ค้นหา/กรองตาม Role/ดาวน์โหลด PDF)
- `system/sandbox_guide.blade.php` — โหมดจำลองการใช้งานทีละขั้นตอน (Sandbox 5 Tracks / 17 ขั้นตอน + Auto-Demo)
- `system/ai_assistant.blade.php` — ศูนย์ผู้ช่วย Typhoon AI & Automation เต็มหน้าจอ

---

## หมายเหตุทางเทคนิคที่พบระหว่างจัดทำเอกสาร
- `layouts/_global/css_dropzone.blade.php` ใช้แท็ก `<script src="...dropzone.min.css">` แทน `<link rel="stylesheet">` (คงไว้ตามต้นฉบับ ยังไม่ได้แก้ไข logic/HTML)
- `dashboard/member_reset_password.blade.php` ปุ่ม Cancel และ `system/filedrop_article.blade.php` ปุ่มเสร็จสิ้น มีการฮาร์ดโค้ด ID เป็น `1` (`/backend/member_edit/1`, `/backend/edit_article/1`)
- `system/add_link_program.blade.php` และ `system/edit_link_program.blade.php` มีสคริปต์ `inputFilter` ผูกกับ `#phone`/`#postcode` ซึ่งไม่มีในฟอร์มดังกล่าว
- หลายไฟล์เดิมมี `@enderror` แทน `@endif` ในบล็อก `session()->get('red_status')` (ควรตรวจสอบเมื่อมีแผนปรับปรุงโค้ด)
