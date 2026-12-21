# โฟลเดอร์ `config/` — การตั้งค่าระบบ DuckRiders (Laravel 7)

โฟลเดอร์นี้รวมไฟล์ตั้งค่าทั้งหมดของแอปพลิเคชัน โดยส่วนใหญ่จะดึงค่าที่เปลี่ยนแปลงตามสภาพแวดล้อม (local / staging / production) มาจากไฟล์ `.env`

## ไฟล์สำคัญที่แก้เฉพาะของ DuckRiders

| ไฟล์ | หน้าที่ | ข้อควรระวัง |
| :--- | :--- | :--- |
| `globalconfig.php` | ค่ากลางเฉพาะของระบบ ได้แก่ สถานะออเดอร์ (`order_status_text` index 0–4) และอีเมลผู้รับคำขอใบเสนอราคา (`quote_mail`) | ลำดับ index 0–4 ผูกตรงกับคอลัมน์ `purchase_order.status` ห้ามสลับลำดับโดยไม่แก้โค้ดที่อ้างอิง |
| `app.php` | ตั้งค่าหลักของ Laravel (`timezone => 'Asia/Bangkok'`, `locale => 'th'`, `supported_locales => ['th', 'en']`) | บน Production ต้องตั้ง `APP_DEBUG=false` และอย่าเปลี่ยน `APP_KEY` หลังใช้งานจริง |
| `database.php` | การเชื่อมต่อฐานข้อมูล (`mysql`, `sqlite`, `pgsql`, `sqlsrv`, `redis`) | `mysql` ตั้ง `strict => false` เพื่อรองรับ query/schema เดิม (legacy) ของระบบ |
| `services.php` | คีย์และ ID บริการภายนอก ได้แก่ **Typhoon AI**, **Tracking** (GTM/GA4/Ads/Meta Pixel) และ **Cloudflare Turnstile** | ห้ามใส่ secret key ตรงในไฟล์นี้ ให้เก็บใน `.env` เท่านั้น |

## ไฟล์มาตรฐาน Laravel อื่น ๆ

| ไฟล์ | หน้าที่สรุป |
| :--- | :--- |
| `auth.php` | Guard (`web` / `api`), User Provider (`App\User`) และอายุ token รีเซ็ตรหัสผ่าน |
| `broadcasting.php` | ตั้งค่า Broadcast Event (ค่าเริ่มต้น `null` ยังไม่เปิดใช้งานจริง) |
| `cache.php` | ตั้งค่า Cache Store (ค่าเริ่มต้น `file` ใน `storage/framework/cache/data`) |
| `cors.php` | กติกา CORS ปัจจุบันเปิดเฉพาะ `api/*` และอนุญาตทุก origin |
| `filesystems.php` | พื้นที่เก็บไฟล์ (`local`, `public`, `s3`) และ mapping ของ `php artisan storage:link` |
| `hashing.php` | ตั้งค่าการ hash รหัสผ่าน (ค่าเริ่มต้น `bcrypt`) |
| `logging.php` | ช่องทางเก็บ log (ค่าเริ่มต้น `stack` → `single` ที่ `storage/logs/laravel.log`) |
| `mail.php` | การตั้งค่า SMTP/ส่งอีเมล (บน Local แนะนำใช้ `MAIL_MAILER=log`) |
| `queue.php` | ตั้งค่าคิวงาน (ค่าเริ่มต้น `sync` ทำงานทันที; เก็บงานล้มเหลวที่ตาราง `failed_jobs`) |
| `session.php` | ตั้งค่า Session/Cookie (อายุเริ่มต้น 120 นาที; บน HTTPS แนะนำ `SESSION_SECURE_COOKIE=true`) |
| `view.php` | ตำแหน่งเก็บ Blade template และไฟล์ที่คอมไพล์แล้ว |

## ทิปสำหรับนักพัฒนา
- หลังแก้ไขไฟล์ใน `config/` หรือ `.env` หากหน้าเว็บยังไม่เปลี่ยนค่า ให้รัน:
  ```bash
  php artisan config:clear
  ```
- ห้าม commit ค่า secret หรือรหัสผ่านจริงลงในไฟล์ config โดยเด็ดขาด
