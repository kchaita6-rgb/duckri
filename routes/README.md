# โฟลเดอร์ `routes/` — เส้นทาง URL ของระบบ DuckRiders

โฟลเดอร์นี้กำหนดเส้นทาง HTTP, API, Broadcast Channel และคำสั่ง Artisan แบบ Closure

## สรุปไฟล์ในโฟลเดอร์

| ไฟล์ | หน้าที่ |
| :--- | :--- |
| `web.php` | เส้นทางหลักทั้งหมดของเว็บไซต์ (หน้าบ้านลูกค้า, เกม FujiMAC, ระบบสมาชิก, หลังบ้าน และ DRD API) |
| `api.php` | เส้นทาง prefix `/api` (ปัจจุบันมีเพียงตัวอย่าง `/api/user` ของ Laravel; ส่วน API ภายใน DRD อยู่ที่ `POST /backend/api` ใน `web.php`) |
| `channels.php` | กำหนดสิทธิ์ Private Channel สำหรับ Broadcasting (ค่าเริ่มต้น ยังไม่เปิดใช้งานจริง) |
| `console.php` | คำสั่ง Artisan แบบสั้น (ปัจจุบันมีเพียงตัวอย่าง `inspire`) |

## แผนผังกลุ่ม Route ใน `routes/web.php`

### 1. ฝั่งลูกค้า / หน้าบ้าน (Frontend)
| กลุ่ม | ตัวอย่าง URL | Controller / Middleware |
| :--- | :--- | :--- |
| สลับภาษา | `GET /lang/{locale}` (`th` / `en`) | บันทึก session + cookie `dr_locale` |
| หน้าข้อมูลหลัก & แคตตาล็อก | `/`, `/home`, `/products`, `/product/{id}`, `/solutions`, `/solution/{id}`, `/service`, `/blogs`, `/blog/{id}`, `/about`, `/downloads`, `/contact` | `fn_page_control` (มี 301 redirect `/fujimac`, `/services`, `/blog/9` เพื่อรักษา SEO) |
| มินิเกม FujiMAC | `/games/fujimac-air-flow`, `/games/fujimac-match-pull`, `/games/embed/*`, `/games/session`, `/games/gifts`, `/games/claim-gift` | `fn_page_control`, `GameRewardController` (`throttle`) |
| ตะกร้า & ขอใบเสนอราคา | `/cart`, `/checkout`, `/request-quote`, `/request_solution`, `/addToCart`, `/processCart`, `/removeToCart/{id}`, `/confirm_order`, `/cancel_order/{id}` | `fn_page_control` (ฟอร์มขอราคา/โซลูชันมี `throttle:5,1` + `antibot`) |
| สมาชิกลูกค้า & ยืนยันตัวตน | `/login`, `/register`, `/forget_password`, `/logout`, `/profile`, `/security`, `/save_profile`, `/update_password`, `/purchase_history`, `/order_detail/{id}`, `/upload_pay_slip`, `/quotation/download/{id}`, `/notifications/read/{id}` | `fn_page_control` |
| กฎหมาย & PDPA | `/terms`, `/privacy` | `fn_page_control` |

### 2. ฝั่งหลังบ้าน (Backend)
- **การเข้าสู่ระบบ/ออกระบบทีมงาน:** `GET/POST /backend-login` (`throttle:5,1`), `GET/POST /verify_email`, `GET/POST /backend-logout`
- **พื้นที่ป้องกันด้วย `CheckMaster` + `backend.access:<module>`:**

| Module (`backend.access:*`) | เส้นทางหลัก | Controller | สิทธิ์โดยย่อ |
| :--- | :--- | :--- | :--- |
| `dashboard` | `/backend/dashboard`, `POST /backend/api` (DRD API), `/backend/global-search` | `DrdBackendController`, `b_dashboardController` | กรองสิทธิ์ตาม role ภายใน Controller |
| `profile` | `/backend/staff_profile*`, `/backend/staff_update_password` | `b_staffController` | พนักงานหลังบ้านทุก role |
| `staff` | `/backend/staff*` | `b_staffController` | `ADMIN` / `PROGRAMMER` |
| `members` | `/backend/member*` | `b_dashboardController` | `ADMIN` / `PROGRAMMER` |
| `products` | `/backend/listproduct*`, `/backend/*_type_*`, `category`, `brand`, `/backend/*machine*` | `b_goodsController`, `b_machinesController` | `ADMIN` / `PROGRAMMER` / `PROJECT_MANAGER` / `STORE` |
| `orders` | `/backend/list_purchaseorder*`, `/backend/tracking-sync`, `/backend/*quotation*` | `b_purchaseorderController` | `ADMIN` / `PROGRAMMER` / `PROJECT_MANAGER` / `STORE` |
| `gifts` | `/backend/game-gifts*` | `b_gameGiftController` | `ADMIN` / `PROGRAMMER` / `STORE` |
| `content` | `/backend/link_program*`, `/backend/*article*`, `/backend/mail`, `/backend/sendmail`, `/backend/contacts` | `b_systemSettingController`, `b_mailController`, `ContactController` | `ADMIN` / `PROGRAMMER` |
| `audit` | `/backend/audit-logs` | `b_systemSettingController` | `ADMIN` / `PROGRAMMER` |
| `manual` / `sandbox` | `/backend/manual`, `/backend/sandbox-guide` | `b_systemSettingController` | พนักงานหลังบ้านทุก role |
| `ai` | `/backend/ai-assistant*` (`throttle:30,1`) | `b_typhoonController` | `ADMIN` / `PROGRAMMER` / `PROJECT_MANAGER` |

### 3. Fallback 404
- หาก path ขึ้นต้นด้วย `backend*` จะแสดง `backend/dashboard/404`
- กรณีอื่น ๆ จะแสดง `frontend/404`

## ข้อควรระวัง
- ห้ามเพิ่ม route หลังบ้านไว้นอกกลุ่ม `CheckMaster` และอย่าลืมระบุ `backend.access:<module>` ทุกครั้ง
- หากต้องการตรวจสอบรายการ route ทั้งหมดบนเครื่อง ให้รัน `php artisan route:list`
- หลังแก้ไฟล์ route บนเซิร์ฟเวอร์ที่มีการ cache ให้รัน `php artisan route:clear`
