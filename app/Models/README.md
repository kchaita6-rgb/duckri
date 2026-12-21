# คู่มือ Models (`app/Models`)

เอกสารนี้สรุปภาพรวมของ Eloquent Model ทั้ง **22 ไฟล์** ในระบบ DuckRiders เพื่อให้ทีมพัฒนาเข้าใจทันทีว่าแต่ละ Model แมปกับตารางใด เก็บข้อมูลอะไร และผูกความสัมพันธ์กันอย่างไร

> **ข้อสังเกตสำคัญสำหรับ Dev. ที่เข้ามาแก้โค้ด**
> - Model รุ่นเก่า (ชื่อคลาสเป็น `snake_case` เช่น `product`, `purchase_order`, `quatation`) มัก **ไม่ประกาศเมธอดความสัมพันธ์แบบ Eloquent** (`hasMany`/`belongsTo`) แต่จะเชื่อมตารางผ่าน Query Builder / `leftJoin` ใน Controller หรือ Service
> - คงชื่อคลาสและชื่อตารางเดิมไว้เสมอ (รวมถึง `quatation` ที่สะกดแบบนี้ใน DB จริง) ห้ามเปลี่ยนชื่อเพราะกระทบโค้ดเดิมทั่วระบบ
> - Model กลุ่มใหม่ของระบบปฏิบัติการ (`ProductionQueue`, `InventoryStock`, `MachineSchedule`) และระบบเกม/แจ้งเตือน (`GameGift`, `GameGiftClaim`, `CustomerNotification`, `AuditLog`) ใช้รูปแบบ `PascalCase`

---

## 1. กลุ่มผู้ใช้งาน ความปลอดภัย และการแจ้งเตือน

| Model | ตาราง | Timestamps | หน้าที่หลัก | ความสัมพันธ์หลัก |
| :--- | :--- | :---: | :--- | :--- |
| `users` | `users` | ใช่ | เก็บบัญชีสมาชิกหน้าเว็บ (`user_type=1`) และพนักงานหลังบ้าน (`4`=Staff/Admin, `8`=Programmer) ซ่อน `password`, `remember_token` | ถูกอ้างอิงโดย `address`, `purchase_order`, `quatation`, `customer_notifications`, `audit_logs` และซิงก์ไป `drd_users` (ผ่าน `BackendStaffService`) |
| `address` | `address` | ใช่ | เก็บที่อยู่จัดส่ง/ติดต่อของสมาชิก | `user_id` → `users` |
| `CustomerNotification` | `customer_notifications` | ใช่ | แจ้งเตือนฝั่งลูกค้า (มี scope `forUser()`, `unread()`) | `user_id` → `users` |
| `AuditLog` | `audit_logs` | ใช่ | บันทึกประวัติการทำงานสำคัญของผู้ดูแลระบบ (`details` cast เป็น `array`) | `user_id` → `users` (แนะนำให้บันทึกผ่าน `AuditLogger::log()`) |

## 2. กลุ่มสินค้าและโซลูชัน (Catalog)

| Model | ตาราง | Timestamps | หน้าที่หลัก | ความสัมพันธ์หลัก |
| :--- | :--- | :---: | :--- | :--- |
| `product_type` | `product_type` | ไม่ | ประเภท/กลุ่มสินค้าหลัก + ตัวกรอง CSS `sidebar_style` กัน XSS (`sanitizeSidebarStyle()`, `effectiveSidebarStyle()`) | ถูกอ้างอิงโดย `product_category`, `product` |
| `product_category` | `product_category` | ไม่ | หมวดหมู่สินค้าย่อย | `product_type_id` → `product_type` / ถูกอ้างอิงโดย `product` |
| `product_brand` | `product_brand` | ไม่ | แบรนด์สินค้า | ถูกอ้างอิงโดย `product` |
| `product` | `product` | ใช่ | รายการสินค้าหลักบนหน้าเว็บ ราคา และจำนวนสต๊อกหน้าเว็บ | `product_type_id`, `product_category_id`, `product_brand_id` / ถูกอ้างอิงโดย `product_picture`, `relate_order_product`, `production_queues`, `inventory_stocks`, `drd_stock_items.webProductId` |
| `product_picture` | `product_picture` | ไม่ | รูปภาพประกอบสินค้า | `product_id` → `product` |
| `solution` | `solution` | ใช่ | รายการโซลูชัน/เครื่องจักรสั่งทำ | ถูกอ้างอิงโดย `solution_picture`, `quatation`, `machine_schedules`, `drd_stock_items.webSolutionId` |
| `solution_picture` | `solution_picture` | ไม่ | รูปภาพประกอบโซลูชัน | `solution_id` → `solution` |

## 3. กลุ่มคำสั่งซื้อและใบเสนอราคา (Commerce)

| Model | ตาราง | Timestamps | หน้าที่หลัก | ความสัมพันธ์หลัก |
| :--- | :--- | :---: | :--- | :--- |
| `purchase_order` | `purchase_order` | ใช่ | คำสั่งซื้อสินค้าจากหน้าเว็บ ยอดเงิน สลิป และสถานะ `0..4` | `user_id` / `staff_id` → `users` / ถูกอ้างอิงโดย `relate_order_product`, `production_queues`, `drd_projects` (`sourceType='PURCHASE_ORDER'`) |
| `relate_order_product` | `relate_order_product` | ไม่ | รายการสินค้าย่อยในแต่ละคำสั่งซื้อ (จำนวน + ราคาต่อหน่วย) | `purchase_order_id` → `purchase_order`, `product_id` → `product` |
| `quatation` | `quatation` | ใช่ | คำขอใบเสนอราคาและรายละเอียดใบเสนอราคา สถานะ `0..2` | `user_id` → `users` (`0`=Guest), `solution_id` → `solution` / ถูกอ้างอิงโดย `drd_projects` (`sourceType='QUOTATION'`) |

## 4. กลุ่มปฏิบัติการหลังบ้าน (Operations)

| Model | ตาราง | Timestamps | หน้าที่หลัก | ความสัมพันธ์หลัก |
| :--- | :--- | :---: | :--- | :--- |
| `ProductionQueue` | `production_queues` | ใช่ | คิวงานผลิตในระบบหลังบ้าน | `product_id` → `product`, `order_id` → `purchase_order` |
| `InventoryStock` | `inventory_stocks` | ใช่ | สต๊อกสินค้า/วัตถุดิบฝั่ง Laravel operations | `product_id` → `product` *(คนละตารางกับ `drd_stock_items` ของระบบ DRD)* |
| `MachineSchedule` | `machine_schedules` | ใช่ | ตารางใช้งานและซ่อมบำรุงเครื่องจักร | `solution_id` → `solution` |

## 5. กลุ่มคอนเทนต์ ระบบดาวน์โหลด และการติดต่อ

| Model | ตาราง | Timestamps | หน้าที่หลัก | ความสัมพันธ์หลัก |
| :--- | :--- | :---: | :--- | :--- |
| `blog` | `blog` | ใช่ | บทความ ข่าวสาร และคอนเทนต์หน้าเว็บ | ไม่มี FK โดยตรง |
| `link_program` | `link_program` | ใช่ | ลิงก์ดาวน์โหลดโปรแกรม/เครื่องมือตามระดับสิทธิ์ | ไม่มี FK โดยตรง |
| `contact` | `contacts` | ใช่ | ข้อมูลผู้ติดต่อทั่วไปจากฟอร์มหน้าเว็บ | ไม่มี FK โดยตรง |

## 6. กลุ่มมินิเกมและของรางวัล (Game Gifts — มี Eloquent Relations)

| Model | ตาราง | Timestamps | หน้าที่หลัก | ความสัมพันธ์หลัก (Eloquent) |
| :--- | :--- | :---: | :--- | :--- |
| `GameGift` | `game_gifts` | ใช่ | รายการของรางวัล/ของแถมและจำนวนสต๊อก | `claims()` → `hasMany(GameGiftClaim::class, 'gift_id')` |
| `GameGiftClaim` | `game_gift_claims` | ใช่ | สิทธิ์และประวัติการกดรับรางวัล (เก็บหลักฐานยินยอม PDPA) | `gift()` → `belongsTo(GameGift::class, 'gift_id')` |

---

## แผนภาพความสัมพันธ์หลัก (ระดับข้อมูล)

```mermaid
flowchart LR
    users --> address
    users --> purchase_order
    users --> quatation
    users --> CustomerNotification
    users --> AuditLog
    users -. "sync ด้วย email" .-> drd_users["drd_users (DRD)"]

    product_type --> product_category
    product_type --> product
    product_category --> product
    product_brand --> product
    product --> product_picture

    solution --> solution_picture
    solution --> quatation
    solution --> MachineSchedule

    purchase_order --> relate_order_product
    product --> relate_order_product
    purchase_order --> ProductionQueue
    product --> ProductionQueue
    product --> InventoryStock

    GameGift --> GameGiftClaim
```
