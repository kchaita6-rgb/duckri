# โฟลเดอร์ `db/` — คลังไฟล์ SQL Dump และ Script จัดการข้อมูล

โฟลเดอร์นี้รวมไฟล์ `.sql` ทั้งหมด **38 ไฟล์** สำหรับสำรองฐานข้อมูล กู้คืนเฉพาะตาราง เพิ่มสินค้า/บทความ และแก้ข้อมูล (patch) ผ่าน phpMyAdmin หรือ MySQL CLI

> **คำเตือนสำคัญก่อนรันไฟล์ใด ๆ บน Production**
> 1. สำรองฐานข้อมูลปัจจุบันก่อนเสมอ
> 2. ตรวจสอบให้แน่ใจว่า Migration ใน `database/migrations/` ถูกรันครบแล้ว โดยเฉพาะ `2026_12_09_000001` (`*_en`) และ `2026_12_15_000002` (`sidebar_style`)
> 3. **ห้าม** import ไฟล์ Full Dump เก่าทับฐานข้อมูล Production ที่ใช้งานอยู่จริง

---

## 1. Full Dump / Backup (สำรองทั้งฐานข้อมูล)

| ไฟล์ | วันที่ในไฟล์ | จำนวนตาราง | หมายเหตุ |
| :--- | :--- | :---: | :--- |
| `duckri_db_Dec02_2026.sql` | 2 ธ.ค. 2026 | 21 | **ล่าสุดและครบสุด** (รวม `inventory_stocks`, `machine_schedules`, `production_queues`) — หลัง restore แนะนำรัน `php artisan migrate` ต่อ |
| `duckri_db_Jan14_2024.sql` | 14 ม.ค. 2024 | 18 | Backup รุ่นกลางเดือน ม.ค. 2024 (เก็บไว้อ้างอิง) |
| `duckri_db.sql` | 1 ม.ค. 2024 | 18 | Backup ช่วงเปลี่ยนจาก `article` มาเป็น `blog` |
| `duckri_db05_Dec10_2023.sql` | 10 ธ.ค. 2023 | 19 | Backup เก่าสุด (ยังใช้ตาราง `article` / `article_picture` แทน `blog`) |

### ข้อควรระวัง: ไฟล์ที่ชื่อคล้าย Full Dump แต่มีแค่ตารางเดียว (Partial Dump)
| ไฟล์ | วันที่ในไฟล์ | ตารางที่มีจริง | หมายเหตุ |
| :--- | :--- | :---: | :--- |
| `duckri_db_Oct18_2026.sql` | 19 ต.ค. 2026 | `users` (1 ตาราง) | **ไม่ใช่ Full Dump** เป็นเพียงการ backup เฉพาะตาราง `users` |

---

## 2. Schema + Data Dump แยกตามตาราง (13 ไฟล์)

ใช้สำหรับกู้คืนหรือตรวจสอบโครงสร้างและข้อมูล **เฉพาะตาราง** ในช่วง ธ.ค. 2023 – ม.ค. 2024 (ไม่ใช่ schema ปัจจุบันทั้งหมด)

| ไฟล์ | ตาราง | วันที่ Dump |
| :--- | :--- | :--- |
| `address.sql` | `address` | 13 ม.ค. 2024 |
| `blog.sql` | `blog` | 12 ธ.ค. 2023 |
| `contacts.sql` | `contacts` | 13 ม.ค. 2024 |
| `link_program.sql` | `link_program` | 13 ม.ค. 2024 |
| `product.sql` | `product` | 13 ม.ค. 2024 |
| `product_brand.sql` | `product_brand` | 10 ธ.ค. 2023 |
| `product_category.sql` | `product_category` | 10 ธ.ค. 2023 |
| `product_type.sql` | `product_type` | 10 ธ.ค. 2023 |
| `purchase_order.sql` | `purchase_order` | 13 ม.ค. 2024 |
| `relate_order_product.sql` | `relate_order_product` | 13 ม.ค. 2024 |
| `solution.sql` | `solution` | 16 ธ.ค. 2023 |
| `solution_picture.sql` | `solution_picture` | 16 ธ.ค. 2023 |
| `users.sql` | `users` | 2 ธ.ค. 2023 |

---

## 3. Script เพิ่มสินค้า (4 ไฟล์)

| ไฟล์ | รายละเอียด | ข้อกำหนดก่อนรัน |
| :--- | :--- | :--- |
| `add_fujimac_products.sql` | เพิ่ม `product_type` (17), `product_brand` (60) และปั๊มลม FujiMAC 40RII–300RII | — |
| `add_fujimac_specs.sql` | เพิ่มรูปตารางสเปก (`product_picture`, `type=2`) ของ FujiMAC 60RII–300RII | รันหลัง `add_fujimac_products.sql` |
| `add_toyo_robotics_products.sql` | เพิ่ม `product_type` (18), `product_brand` (61) และสินค้า Electric Actuator ของ TOYO Robotics | — |
| `add_shirota_products.sql` | เพิ่ม `product_type` (19: SHIROTA พร้อม `sidebar_style`) และบล็อกลม/ด้ามฟรีลม 5 รุ่น | ต้องมีคอลัมน์ `name_en` และ `sidebar_style` |

---

## 4. Script เพิ่มบทความ (`blog` — 11 ไฟล์)

| ไฟล์ | บทความ | ข้อกำหนดก่อนรัน |
| :--- | :--- | :--- |
| `add_fujimac_blog.sql` | ID 9: เครื่องเติมอากาศ FUJIMAC (Made in Japan) | — |
| `add_body_marking_machine_ep1_blog.sql` | ID 10: BODY MARKING MACHINE – EP.1 | — |
| `add_body_marking_machine_ep2_blog.sql` | ID 16: BODY MARKING MACHINE – EP.2 | — |
| `add_iq_r_plc_training_kit_blog.sql` | ชุดฝึกเขียนโปรแกรม PLC รุ่น MELSEC iQ-R Series | — |
| `add_overhaul_leak_test_ep1_blog.sql` | OVERHAUL LEAK TEST MACHINE – EP.1 | — |
| `add_overhaul_leak_test_ep2_blog.sql` | ID 17: OVERHAUL ACCUMULATOR LEAK TEST MACHINE – EP.2 (TH/EN) | ต้องมีคอลัมน์ `*_en` |
| `add_q_lock_mobile_cobot_blog.sql` | Q-Lock Element Pin กับไอเดีย Mobile Cobot Automation | — |
| `add_return_tank_blog.sql` | RETURN TANK – ระบบหมุนเวียนน้ำหล่อเย็นเครื่อง CNC | — |
| `add_toyo_robotics_blog.sql` | ID 15: คู่มือเลือก Electric Actuator TOYO Robotics | — |
| `add_traceability_system_ep1_blog.sql` | ID 18: DRD TRACEABILITY SYSTEM – EP.1 (TH/EN) | ต้องมีคอลัมน์ `*_en` |
| `add_shirota_blog.sql` | ID 19: คู่มือบล็อกลมและด้ามฟรีลม SHIROTA (TH/EN) | ต้องมีคอลัมน์ `*_en` |

---

## 5. Script Patch / แก้ไขข้อมูล / เติมคำแปล (5 ไฟล์)

| ไฟล์ | หน้าที่ | รันซ้ำได้ไหม (Idempotent)? | ข้อควรระวัง |
| :--- | :--- | :---: | :--- |
| `add_english_catalog_translations.sql` | เติมคำแปล `*_en` ให้หมวดหมู่ แบรนด์ โซลูชัน สินค้า และบทความ (เหมือน `EnglishCatalogTranslationSeeder`) | ได้ | ต้องรัน migration `2026_12_09_000001` ก่อน |
| `fix_content_typos.sql` | แก้คำสะกดผิดไทย/อังกฤษ และล้างข้อความทดสอบในตาราง `solution` | ได้ | — |
| `fix_solutions_1_to_5.sql` | ปรับ `solution.price` เป็น `varchar(256)` (รองรับ `xxx,xxx`) และอัปเดตข้อมูล TH/EN ของ ID 1–5 | ได้ | ต้องมีคอลัมน์ `*_en` |
| `fix_duplicate_product_40.sql` | ลบแถวรูปภาพที่ซ้ำกันใน `product_picture` (เก็บ ID แรก) แล้ว SELECT เช็ก `product_id = 40` | ได้ | คำสั่ง `DELETE` ลบแถวซ้ำ **ทั้งตาราง** ไม่ใช่เฉพาะสินค้า 40 |
| `remove_test_product.sql` | ลบรูปและแถวสินค้าทดสอบ ID `10` ออกจาก `product_picture` และ `product` | ได้ | เป็น `DELETE` ถาวร เช็กข้อมูลจริงก่อนรัน |
