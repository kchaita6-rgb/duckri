-- =====================================================================
-- ประเภทไฟล์: Script Patch กู้คืน/อัปเดตข้อมูลตาราง solution ID 1-5
-- วัตถุประสงค์: ปรับคอลัมน์ price เป็น varchar(256) เพื่อรองรับราคาแบบปิดบัง (เช่น xxx,xxx) และอัปเดตข้อมูลไทย/อังกฤษ
-- ข้อควรระวัง: ต้องมีคอลัมน์ *_en จาก migration 2026_12_09_000001 ก่อน (รันซ้ำได้)
-- =====================================================================
-- Restore missing Solution ID 1 (AUTO BRAZING), mask 5-6 trailing price digits as xxx,xxx,
-- and clean up descriptions/translations for Solutions 1-5.
-- Safe / Idempotent: can be executed multiple times in phpMyAdmin or MySQL CLI.

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET NAMES utf8mb4;

-- Ensure `price` column supports masked string values (e.g. xxx,xxx / 1,xxx,xxx)
ALTER TABLE `solution`
  MODIFY COLUMN `price` varchar(256) COLLATE utf8_unicode_ci NOT NULL DEFAULT '0';

-- 1. Restore / Update Solution ID 1: AUTO BRAZING
INSERT INTO `solution` (`id`, `name`, `name_en`, `price`, `about`, `about_en`, `description`, `description_en`, `status`, `created_at`, `updated_at`)
VALUES (
  1,
  'AUTO BRAZING',
  'AUTO BRAZING',
  '1xx,xxx',
  'เครื่องเชื่อมอัตโนมัติ ที่มีความแม่นยำในการปรับค่า แก๊ส ออกซิเจน ไนโตรเจน ผ่านหน้าจอ HMI และควบคุมตำแหน่งด้วย SERVO MOTOR และยังสามารถตรวจวัดอุณหภูมิเพื่อป้อนลวดได้ในเวลาที่เหมาะสมได้',
  'Automated brazing machine with precision Oxygen/Nitrogen gas mixing via HMI, Servo Motor positioning control, and temperature monitoring for automated filler-wire feeding.',
  '<p><strong>เครื่องเชื่อมแก๊สแบบอัตโนมัติ (AUTO BRAZING)</strong> ออกแบบและผลิตโดยบริษัท ดั๊กไรเดอร์ ดีเวลลอปเม้นท์ จำกัด สำหรับงานเชื่อมชิ้นส่วนเหล็กและทองแดงในสายการผลิตอุตสาหกรรม</p><ul><li><strong>ควบคุมแก๊สแม่นยำ:</strong> ระบบ Digital Mass Flow ควบคุมอัตราส่วนผสมแก๊สอัตโนมัติ พร้อมระบบป้องกันแก๊สรั่วไหล</li><li><strong>รองรับแก๊ส 4 ชนิด:</strong> LPG, Ethylene, Oxygen และ Nitrogen</li><li><strong>ควบคุมด้วย Servo Motor &amp; HMI:</strong> ตั้งค่าตำแหน่งการเชื่อมและตรวจวัดอุณหภูมิเพื่อป้อนลวดเชื่อมในจังหวะที่เหมาะสม</li><li><strong>ออกแบบตามสายการผลิต:</strong> มาตรฐานความปลอดภัยสากล ปรับแต่งชุดจับยึดและโต๊ะหมุน (Rotary Table) ตามชิ้นงานของลูกค้า</li></ul>',
  '<p><strong>Auto Gas Brazing Machine (AUTO BRAZING)</strong> engineered and built by Duck Riders Development Co., Ltd. for automated copper and steel assembly brazing in industrial production lines.</p><ul><li><strong>Precision Gas Control:</strong> Automated Digital Mass Flow mixing with built-in leak protection and stable flame control.</li><li><strong>4-Gas Compatibility:</strong> Supports LPG, Ethylene, Oxygen, and Nitrogen manifolds.</li><li><strong>Servo Motor &amp; HMI Control:</strong> Programmable torch positioning and temperature monitoring for automated filler-wire feeding.</li><li><strong>Tailored Workflow:</strong> Built to international safety standards with custom fixtures and rotary indexing tables for your part geometry.</li></ul>',
  1,
  '2023-12-16 08:44:58',
  NOW()
)
ON DUPLICATE KEY UPDATE
  `name` = VALUES(`name`),
  `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', VALUES(`name_en`), `name_en`),
  `price` = '1xx,xxx',
  `about` = VALUES(`about`),
  `about_en` = IF(TRIM(COALESCE(`about_en`, '')) = '', VALUES(`about_en`), `about_en`),
  `description` = IF(`description` LIKE '%A.I.Technology%' OR TRIM(COALESCE(`description`, '')) IN ('', '-'), VALUES(`description`), `description`),
  `description_en` = IF(TRIM(COALESCE(`description_en`, '')) = '', VALUES(`description_en`), `description_en`),
  `status` = 1,
  `updated_at` = NOW();

-- Ensure Solution ID 1 has its cover image in `solution_picture`
INSERT INTO `solution_picture` (`solution_id`, `name`)
SELECT 1, '231216_152644_657d5f44478a9.png'
FROM DUAL
WHERE NOT EXISTS (
  SELECT 1 FROM `solution_picture` WHERE `solution_id` = 1
);

-- 2. Solution ID 2: MINI MODULE SYSTEM TRAINING KIT
UPDATE `solution`
SET
  `price` = '1,xxx,xxx',
  `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'MINI MODULE SYSTEM TRAINING KIT', `name_en`),
  `about_en` = IF(TRIM(COALESCE(`about_en`, '')) = '', 'Industrial automation training kit for practicing PLC programming to control pneumatic cylinders, DC motors, indicator lamps, buzzers, and industrial I/O.', `about_en`),
  `description` = IF(`description` LIKE '%&lt;img%' OR `description` LIKE '%ibb.co%' OR TRIM(COALESCE(`description`, '')) IN ('', '-'),
    '<p>ชุดฝึกจำลองระบบการผลิตอัตโนมัติในอุตสาหกรรม สำหรับฝึกเขียนโปรแกรม PLC เพื่อควบคุมการทำงานของกระบอกสูบ มอเตอร์ไฟฟ้ากระแสตรง หลอดสัญญาณ (Lamp) เสียงสัญญาณเตือน (Buzzer) และอุปกรณ์อินพุต/เอาต์พุตต่าง ๆ</p>',
    `description`),
  `description_en` = IF(TRIM(COALESCE(`description_en`, '')) = '',
    '<p>Industrial automation training kit for practicing PLC programming to control pneumatic cylinders, DC motors, indicator lamps, buzzers, and industrial I/O devices.</p>',
    `description_en`),
  `status` = 1
WHERE `id` = 2;

-- 3. Solution ID 3: SMART MODULE SYSTEM TRAINING KIT
UPDATE `solution`
SET
  `price` = '2,xxx,xxx',
  `about` = REPLACE(`about`, 'สามรถ', 'สามารถ'),
  `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'SMART MODULE SYSTEM TRAINING KIT', `name_en`),
  `about_en` = IF(TRIM(COALESCE(`about_en`, '')) = '', 'Smart automation and remote-control training kit for practicing PLC programming with pneumatic cylinders, DC motors, indicator lamps, buzzers, and IoT remote operation.', `about_en`),
  `description` = IF(TRIM(COALESCE(`description`, '')) IN ('', '-'),
    '<p>ชุดจำลองการผลิตอัตโนมัติและการควบคุมทางไกล (Smart Module System Training Kit) สำหรับฝึกเขียนโปรแกรม PLC เพื่อสั่งงานกระบอกสูบ มอเตอร์ไฟฟ้ากระแสตรง หลอดสัญญาณ (Lamp) เสียงสัญญาณเตือน (Buzzer) พร้อมรองรับการควบคุมระยะไกล</p>',
    `description`),
  `description_en` = IF(TRIM(COALESCE(`description_en`, '')) = '',
    '<p>Smart automation and remote-control training kit for practicing PLC programming with pneumatic cylinders, DC motors, indicator lamps, buzzers, and IoT remote monitoring and control.</p>',
    `description_en`),
  `status` = 1
WHERE `id` = 3;

-- 4. Solution ID 4: ROBOT/COBOT STAND
UPDATE `solution`
SET
  `price` = '2,xxx,xxx',
  `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'ROBOT / COBOT STAND', `name_en`),
  `about_en` = IF(TRIM(COALESCE(`about_en`, '')) = '', 'Heavy-duty industrial Robot & Cobot stand with height and multi-angle adjustment, stable steel base, and lockable smooth-rolling casters—ready to deploy.', `about_en`),
  `description_en` = IF(TRIM(COALESCE(`description_en`, '')) = '',
    '<p><strong>Robot / Cobot Stand</strong></p><p>Heavy-duty industrial Robot &amp; Cobot stand with height and multi-angle adjustment, stable steel base, and lockable smooth-rolling casters—complete set, ready to deploy.</p>',
    `description_en`),
  `status` = 1
WHERE `id` = 4;

-- 5. Solution ID 5: AUTO BRAZING 3 WAY
UPDATE `solution`
SET
  `name` = 'AUTO BRAZING 3 WAY',
  `price` = '3,xxx,xxx',
  `about` = REPLACE(REPLACE(`about`, 'ไนโตรเจร', 'ไนโตรเจน'), 'เชื่อมพร้อมกัน3ช่องทาง', 'เชื่อมพร้อมกัน 3 ช่องทาง'),
  `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'AUTO BRAZING 3 WAY', `name_en`),
  `about_en` = IF(TRIM(COALESCE(`about_en`, '')) = '', '3-way simultaneous automated brazing machine with precision Oxygen/Nitrogen gas control via HMI and Servo Motor positioning.', `about_en`),
  `description` = IF(`description` LIKE '%keyence%' OR `description` LIKE '%Aotumatic%' OR TRIM(COALESCE(`description`, '')) IN ('', '-'),
    '<p>เครื่องเชื่อมอัตโนมัติ 3 ช่องทาง (Auto Brazing 3 Way) ออกแบบมาเพื่อเพิ่มประสิทธิภาพและคุณภาพในสายการผลิต สามารถควบคุมอัตราการจ่ายแก๊ส ออกซิเจน และไนโตรเจนผ่านหน้าจอ HMI ได้อย่างแม่นยำ</p>',
    `description`),
  `description_en` = IF(TRIM(COALESCE(`description_en`, '')) = '',
    '<p>3-way simultaneous automated brazing machine (Auto Brazing 3 Way) engineered for high-throughput production lines with precision Oxygen and Nitrogen gas control via HMI and Servo Motor positioning.</p>',
    `description_en`),
  `status` = 1
WHERE `id` = 5;

COMMIT;
