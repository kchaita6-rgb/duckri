-- =====================================================================
-- ประเภทไฟล์: Script Patch แก้ไขคำผิดและข้อความทดสอบ
-- วัตถุประสงค์: แก้คำสะกดผิดภาษาไทย/อังกฤษ และล้างข้อความทดสอบในตาราง solution (รันซ้ำได้)
-- =====================================================================
-- Fix typos and test/placeholder content in production database
-- Safe to run multiple times (idempotent)

-- 1. Fix Thai & English spelling errors in `solution` table
UPDATE `solution`
SET
    `name` = REPLACE(REPLACE(REPLACE(`name`, 'BRAZZING', 'BRAZING'), 'Brazzing', 'Brazing'), 'Aotumatic', 'Automatic'),
    `about` = REPLACE(REPLACE(REPLACE(REPLACE(`about`, 'สามรถ', 'สามารถ'), 'ไนโตรเจร', 'ไนโตรเจน'), 'BRAZZING', 'BRAZING'), 'Aotumatic', 'Automatic'),
    `description` = REPLACE(REPLACE(REPLACE(REPLACE(`description`, 'สามรถ', 'สามารถ'), 'ไนโตรเจร', 'ไนโตรเจน'), 'BRAZZING', 'BRAZING'), 'Aotumatic', 'Automatic');

-- 2. Clean up test gibberish on solution ID 2 (MINI MODULE SYSTEM TRAINING KIT)
UPDATE `solution`
SET `description` = '<p>ชุดฝึกจำลองระบบการผลิตอัตโนมัติในอุตสาหกรรม สำหรับฝึกเขียนโปรแกรม PLC เพื่อควบคุมการทำงานของกระบอกสูบ มอเตอร์ไฟฟ้ากระแสตรง หลอดสัญญาณ (Lamp) เสียงสัญญาณเตือน (Buzzer) และอุปกรณ์อินพุต/เอาต์พุตต่าง ๆ</p>'
WHERE `id` = 2
  AND (`description` LIKE '%้เ่าสวา่%' OR `description` LIKE '%ดกหฟหกด%' OR `description` LIKE '%&lt;img%');

-- 3. Clean up raw Keyence URL on solution ID 5 (AUTO BRAZING 3 WAY)
UPDATE `solution`
SET
    `name` = 'AUTO BRAZING 3 WAY',
    `description` = '<p>เครื่องเชื่อมอัตโนมัติ 3 ช่องทาง (Auto Brazing 3 Way) ออกแบบมาเพื่อเพิ่มประสิทธิภาพและคุณภาพในสายการผลิต สามารถควบคุมอัตราการจ่ายแก๊ส ออกซิเจน และไนโตรเจนผ่านหน้าจอ HMI ได้อย่างแม่นยำ</p>'
WHERE `id` = 5
  AND (`description` LIKE '%keyence%' OR `description` LIKE '%http://%' OR `description` LIKE '%https://%' OR TRIM(`description`) = '-' OR TRIM(`description`) = '');

-- 4. Fix spelling errors in `blog` table if any
UPDATE `blog`
SET
    `title` = REPLACE(REPLACE(REPLACE(`title`, 'สามรถ', 'สามารถ'), 'ไนโตรเจร', 'ไนโตรเจน'), 'Aotumatic', 'Automatic'),
    `description` = REPLACE(REPLACE(REPLACE(`description`, 'สามรถ', 'สามารถ'), 'ไนโตรเจร', 'ไนโตรเจน'), 'Aotumatic', 'Automatic'),
    `content` = REPLACE(REPLACE(REPLACE(`content`, 'สามรถ', 'สามารถ'), 'ไนโตรเจร', 'ไนโตรเจน'), 'Aotumatic', 'Automatic');
