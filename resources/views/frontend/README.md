# Frontend Views (`resources/views/frontend/`)

เอกสารสรุปโครงสร้างและหน้าที่ของไฟล์เทมเพลตฝั่งหน้าบ้านทั้งหมด **68 ไฟล์** (`.blade.php` 67 ไฟล์ และ `.php` 1 ไฟล์) รองรับทั้งมุมมอง **Desktop** และ **Mobile Portrait**

> **หมายเหตุสำหรับนักพัฒนา:** ไฟล์ `.blade.php` ใช้ comment แบบ `{{-- ... --}}` เท่านั้นเพื่อไม่ให้ comment ติดออกไปใน HTML ฝั่งผู้ใช้ ส่วนไฟล์ `layouts/_global/banner.php` ซึ่งเป็น PHP ธรรมดาใช้ comment แบบ `/* ... */` ภายใน `<?php ... ?>`

---

## 1. หน้าเว็บหลัก (Top-level Pages — 21 ไฟล์)

| ไฟล์ | คำอธิบาย |
| :--- | :--- |
| `home.blade.php` | หน้าแรกของเว็บไซต์ — แนะนำบริษัท 4 เสาหลัก, โซลูชัน, โซนมินิเกม FujiMAC, สินค้าขายดี, บทความล่าสุด, ไฮไลต์อุตสาหกรรม, ตัวเลขความเชื่อมั่น และช่องทางโซเชียล (รองรับ Mobile Portrait) |
| `products.blade.php` | หน้ารวมสินค้าและแคตตาล็อก — SEO Meta/Schema, ตัวกรองหมวดหมู่/แบรนด์, ค้นหา, การ์ดข้อมูล FujiMAC และ TOYO Robotics, แบ่งหน้า (รองรับ Mobile Portrait 2 คอลัมน์) |
| `product.blade.php` | หน้ารายละเอียดสินค้า — SEO Meta & JSON-LD (Product/Breadcrumb/FAQ), แกลเลอรีรูป, ปุ่มสั่งซื้อ/ขอใบเสนอราคา, ดาวน์โหลดสเปก PDF และรวมแท็บเฉพาะรุ่น TOYO Robotics |
| `solutions.blade.php` | หน้ารวมโซลูชันและบริการทางวิศวกรรม — แท็บ 6 เสาหลักบริการ (DRD Company Profile 2025), ผลงานตัวอย่างพร้อม Modal, เครื่องจักรและกำลังการผลิต |
| `solution.blade.php` | หน้ารายละเอียดโซลูชัน — ข้อมูลโซลูชันที่เลือกและฟอร์มติดต่อขอข้อมูล (พร้อม `anti_bot_fields`) |
| `service.blade.php` | หน้าบริการของเรา — 4 บริการหลัก, 8 ความสามารถทางวิศวกรรม, ความไว้วางใจจากลูกค้า และผลงานเด่น |
| `about.blade.php` | หน้าเกี่ยวกับบริษัท — ข้อมูลบริษัท, ค่านิยม D-U-C-K, วิสัยทัศน์, ศักยภาพทีมงาน, มาตรฐานความปลอดภัย และรายชื่อลูกค้า |
| `blogs.blade.php` | หน้ารวมบทความทั้งหมด — ค้นหาบทความ, จัดเรียงล่าสุดก่อน และปฏิทินกรองตามวันที่ |
| `blog.blade.php` | หน้ารายละเอียดบทความ — SEO Meta & JSON-LD Article Schema; หาก `blogId` ตรงกับ `9–15, 17–19` จะ `include` ไฟล์ออกแบบพิเศษจาก `partials/blog_*.blade.php` มิฉะนั้นแสดงเนื้อหาจากฐานข้อมูล |
| `contact.blade.php` | หน้าติดต่อเรา — ข้อมูลบริษัท, ที่อยู่, แผนที่โรงงาน และช่องทางติดต่อทั้งหมด |
| `cart.blade.php` | หน้าตะกร้าสินค้า — แสดงรายการ ปรับจำนวน ลบสินค้า และดำเนินการต่อ |
| `checkout.blade.php` | หน้าชำระเงินและยืนยันคำสั่งซื้อ — กรอกที่อยู่จัดส่ง/ใบกำกับภาษีและส่งไป `confirm_order` |
| `request_quote.blade.php` | หน้าขอใบเสนอราคา (RFQ) — จัดการรายการสินค้า/โซลูชัน เพิ่มสินค้าไม่มีราคาเพิ่มได้ พร้อมฟอร์มติดต่อและ `anti_bot_fields` |
| `order_detail.blade.php` | หน้ารายละเอียดคำสั่งซื้อ — รายการสินค้า ที่อยู่ สถานะออเดอร์ (0–4) และฟอร์มอัปโหลดสลิปโอนเงิน |
| `purchase_history.blade.php` | หน้าประวัติการสั่งซื้อและติดตามสถานะใบเสนอราคา (QT) / ใบสั่งซื้อ (PO) |
| `profile.blade.php` | หน้าโปรไฟล์สมาชิกที่เข้าสู่ระบบ |
| `downloads.blade.php` | หน้าศูนย์ดาวน์โหลดเอกสารสำหรับสมาชิก |
| `security.blade.php` | หน้าตั้งค่าความปลอดภัยบัญชีสมาชิก |
| `privacy.blade.php` | หน้านโยบายความเป็นส่วนตัว (Privacy Policy / PDPA) |
| `terms.blade.php` | หน้าข้อกำหนดและเงื่อนไขการใช้งานเว็บไซต์ (Terms & Conditions) |
| `404.blade.php` | หน้าแจ้งไม่พบหน้าเว็บ (HTTP 404 Error) |

---

## 2. Layouts (`layouts/` — 7 ไฟล์)

| ไฟล์ | คำอธิบาย |
| :--- | :--- |
| `layouts/default.blade.php` | Layout หลักของหน้าบ้าน — โครงสร้าง `<head>`, tracking, เมนู Desktop/Mobile Portrait, แบนเนอร์หน้าแรก, Modal สมาชิก (Login/Register/Forgot Password), JS หลัก และ footer |
| `layouts/_global/banner.php` | *(Plain PHP)* แบนเนอร์สไลด์หลักหน้าแรก (Hero Carousel) ดึงข้อมูลจากไฟล์ภาษา `home.banner_slides` |
| `layouts/_global/navbar_top.blade.php` | แถบด้านบนสุด — ลิงก์โซเชียล, ปุ่มสลับภาษา TH/EN, ล็อกอิน และกระดิ่งแจ้งเตือนสมาชิก |
| `layouts/_global/navbar.blade.php` | แถบเมนูนำทางหลัก — โลโก้, เมนูหน้าเว็บ, ตะกร้าสินค้า และปุ่มลัดบนมือถือ |
| `layouts/_global/footer.blade.php` | Footer หลักของเว็บไซต์ (Desktop) |
| `layouts/_global/sidebar.blade.php` | *(Legacy)* ตัวอย่าง Sidebar จากเทมเพลต AdminLTE 3 |
| `layouts/_global/controlsidebar.blade.php` | *(Legacy)* Control Sidebar จากเทมเพลต AdminLTE |

---

## 3. Partials (`partials/` — 33 ไฟล์)

### 3.1 บทความออกแบบพิเศษ (`blog_*.blade.php` — 10 ไฟล์)

> ชื่อบทความอ้างอิงจาก `resources/lang/th/blog_*.php` และเนื้อหาจริงในไฟล์ view (ไม่มี `blog_16.blade.php`)

| ไฟล์ | ชื่อหัวข้อบทความ |
| :--- | :--- |
| `partials/blog_9.blade.php` | **ปั๊มลม FUJIMAC (Made in Japan)** — หลักการทำงาน Electromagnetic Linear Diaphragm จุดเด่นเชิงวิศวกรรม วิธีดูแล/เปลี่ยนไดอะแฟรม 10 ขั้นตอน ตารางเทียบสเปก อะไหล่ แกลเลอรี และ FAQ |
| `partials/blog_10.blade.php` | **BODY MARKING MACHINE – EP.1** — เครื่องพิมพ์รหัส Dot Matrix พร้อม Vision Inspection และระบบ Data Logging เพื่อการตรวจสอบย้อนกลับ |
| `partials/blog_11.blade.php` | **ชุดฝึกเขียนโปรแกรม PLC รุ่น MELSEC iQ-R Series** — ชุดฝึกสำหรับ MITSUBISHI FA Training (Basic Ladder, Analog I/O และ Digital I/O แบบ Sink/Source) |
| `partials/blog_12.blade.php` | **RETURN TANK – ระบบหมุนเวียนน้ำหล่อเย็นสำหรับเครื่อง CNC** — ประกอบเครื่อง เดินสายไฟฟ้า และเขียนโปรแกรม PLC ควบคุมปั๊มคู่ 750W |
| `partials/blog_13.blade.php` | **OVERHAUL LEAK TEST MACHINE – EP.1** — ปรับปรุงเครื่องทดสอบการรั่วซึมแรงดันลม 0–35 Bar แบบจุ่มน้ำ พร้อมออกแบบ Jig 6 ชุดสำหรับชิ้นงาน 2 รุ่น |
| `partials/blog_14.blade.php` | **Q-Lock Element Pin กับไอเดีย Mobile Cobot Automation** — ประยุกต์ใช้หมุดล็อกลมเพื่อเคลื่อนย้าย กำหนดตำแหน่งแม่นยำ และยึดล็อกฐานหุ่นยนต์ Cobot |
| `partials/blog_15.blade.php` | **คู่มือเลือก Electric Actuator แบรนด์ TOYO Robotics: GTH vs ETH vs Rod Type vs ETB** — เปรียบเทียบความแตกต่างและแนวทางการเลือกใช้งาน |
| `partials/blog_17.blade.php` | **OVERHAUL ACCUMULATOR LEAK TEST MACHINE – EP.2** — ออกแบบ Concept Design 3D, ตู้คอนโทรล Mitsubishi FX5U + HMI GOT2000 และระบบลมแรงดันสูง 0–35 Bar |
| `partials/blog_18.blade.php` | **DRD TRACEABILITY SYSTEM – EP.1** — มองเห็นการผลิต ติดตามสถานะเครื่องจักรแบบเรียลไทม์, Production Dashboard พร้อม OEE และตรวจสอบย้อนหลังระดับ Serial No. |
| `partials/blog_19.blade.php` | **เจาะลึกบล็อกลมและด้ามฟรีลม SHIROTA (Made in Japan 100%)** — เปรียบเทียบสเปก 5 รุ่น (TSW-416P, TSW-418P, TSW-624P, TSR-320, TSR-480) วิธีดูแลรักษา และศูนย์รวมอะไหล่แท้ |

### 3.2 แท็บข้อมูลทางเทคนิค TOYO Robotics (`toyo_*_tabs.blade.php` — 6 ไฟล์)

| ไฟล์ | คำอธิบาย |
| :--- | :--- |
| `partials/toyo_cgth_tabs.blade.php` | แท็บภาพรวมและสเปกทางวิศวกรรมของซีรีส์ **CGTH** |
| `partials/toyo_chg2_tabs.blade.php` | แท็บภาพรวมและสเปกทางวิศวกรรมของซีรีส์ **CHG2** |
| `partials/toyo_etb_tabs.blade.php` | แท็บภาพรวมและสเปกทางวิศวกรรมของซีรีส์ **ETB** |
| `partials/toyo_eth_tabs.blade.php` | แท็บภาพรวมและสเปกทางวิศวกรรมของซีรีส์ **ETH** |
| `partials/toyo_gth_tabs.blade.php` | แท็บภาพรวม สเปก และวิดีโอของซีรีส์ **GTH** |
| `partials/toyo_rod_tabs.blade.php` | แท็บสเปกของ **Rod Type Actuator** แบ่งตามรุ่นย่อย Y43/Y43D/Y43L, Y50/Y50D/Y50L, Y62/Y62D/Y62L, Y65/Y65D/Y65L |

### 3.3 ส่วนประกอบทั่วไป, บทความ, Mobile Portrait และ Tracking (17 ไฟล์)

| ไฟล์ | คำอธิบาย |
| :--- | :--- |
| `partials/anti_bot_fields.blade.php` | ฟิลด์ป้องกันบอท (Honeypot, Timestamp Token และ Cloudflare Turnstile) |
| `partials/blog_styles.blade.php` | ชุดสไตล์ CSS กลางของหน้าบทความทั้งหมด |
| `partials/blog_scripts.blade.php` | สคริปต์และ Modal Lightbox สำหรับขยายดูรูปภาพในบทความ |
| `partials/blog_cta.blade.php` | แบนเนอร์ CTA ท้ายบทความพร้อมลิงก์ติดต่อและตัวติดตาม GA4 Event (`internal_cta_click` / `contact_click`) |
| `partials/facebook_ribbon_ad.blade.php` | แบนเนอร์ริบบิ้นชวนติดตามเพจ Facebook DuckRiders (มีแอนิเมชันคลี่ออก) |
| `partials/fujimac_game_banner.blade.php` | การ์ดแบนเนอร์แนะนำมินิเกม FujiMAC ทั้ง 2 เกม (สำหรับแทรกในบทความ) |
| `partials/home_game_showcase.blade.php` | โซนมินิเกม FujiMAC Interactive Challenge ในหน้าแรก พร้อมปุ่มทางลัดลอยมุมขวาล่าง |
| `partials/game_gift_claim_modal.blade.php` | Modal เลือกรับรหัสของแถมฟรีเมื่อผ่านด่านสุดท้ายของมินิเกม (ยินยอม PDPA) |
| `partials/section_timeline.blade.php` | เส้นไทม์ไลน์นำทางแนวตั้งด้านซ้าย (Scroll-Spy) สำหรับหน้าที่มีหลายหัวข้อ |
| `partials/mobile_portrait_header.blade.php` | Header แบบ Sticky เฉพาะมุมมอง Mobile Portrait |
| `partials/mobile_portrait_footer.blade.php` | Footer เฉพาะมุมมอง Mobile Portrait |
| `partials/mobile_portrait_shell.blade.php` | Bottom Tab Bar, เมนู Drawer, Modal ขอราคาด่วน และ Toast เฉพาะ Mobile Portrait |
| `partials/mobile_portrait_portal.blade.php` | Portal สมาชิกสำหรับ Mobile Portrait (รองรับโหมด `tracking`, `profile`, `downloads`, `security`) |
| `partials/mobile_portrait_portal_header.blade.php` | Header พร้อมปุ่มย้อนกลับสำหรับหน้า Portal ในมุมมอง Mobile Portrait |
| `partials/tracking_head.blade.php` | โหลดสคริปต์ Tracking (GTM, GA4, Google Ads, Meta Pixel) ใน `<head>` |
| `partials/tracking_scripts.blade.php` | สคริปต์ติดตาม GA4 Event (`internal_cta_click`, `contact_click`, `game_cta_click`, `file_download`, `select_content`) และเก็บ External UTM/gclid/fbclid ลง `sessionStorage` โดยไม่เติม UTM ลงลิงก์ภายใน |
| `partials/tracking_status_card.blade.php` | การ์ดแสดงสถานะใบเสนอราคา (QT) / ใบสั่งซื้อ (PO) พร้อมสีตามโทนสถานะ |

---

## 4. Contacts CRUD (`contacts/` — 4 ไฟล์)

| ไฟล์ | คำอธิบาย |
| :--- | :--- |
| `contacts/index.blade.php` | ตารางแสดงรายชื่อผู้ติดต่อทั้งหมด พร้อมปุ่มสร้าง แก้ไข ลบ และแบ่งหน้า |
| `contacts/create.blade.php` | ฟอร์มเพิ่มผู้ติดต่อใหม่ (`ContactController@store`) |
| `contacts/edit.blade.php` | ฟอร์มแก้ไขผู้ติดต่อ (`ContactController@update`) |
| `contacts/show.blade.php` | หน้าแสดงรายละเอียดผู้ติดต่อรายบุคคล |

---

## 5. มินิเกม FujiMAC (`games/` — 3 ไฟล์)

| ไฟล์ | คำอธิบาย |
| :--- | :--- |
| `games/wrapper.blade.php` | หน้าครอบเกมในเลย์เอาต์หลักของเว็บไซต์ พร้อม Breadcrumb, ปุ่มสลับเกม และ `<iframe>` |
| `games/fujimac_air_flow.blade.php` | เกม **FujiMAC Air Flow** (HTML เต็มในตัว) — 2D Puzzle ต่อสายยางเติมอากาศจำลองแรงดันลม เสียง Web Audio และ 5 ด่านท้าทาย |
| `games/fujimac_match_pull.blade.php` | เกม **FujiMAC Match & Pull** (HTML เต็มในตัว) — 2D Puzzle สลับเพชรเรียงสีสะสมพลังเทอร์โบลากสายลมเข้าบ่อบำบัด |
