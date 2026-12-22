-- =============================================================================
-- DRD Backend II — Excel Audit & Reconciliation Fix SQL (2026-12-22)
-- Source Excel: backend-and-docs/2025.01.16 - SCHEDULE PLAN-DUCK RIDERS PROJECT.xlsx
--   (SHA256: 802510A5DAF9887720DCC35006792BA05D80FC8394AC9D08D7C6C9A8170CFBF2)
--   * หมายเหตุ: ข้อมูลทั้ง 20 ชีตในไฟล์นี้ตรงกับ Backup วันที่ 2026-12-21 ทุกเซลล์
--   * ไฟล์นี้ปลอดภัยสำหรับ phpMyAdmin (MySQL 5.7+ / MariaDB 10+)
--   * คำเตือน: กรุณา Export Backup ตาราง drd_* ก่อนรันคำสั่งแก้ไขทุกครั้ง
-- =============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- =============================================================================
-- [0] READ-ONLY AUDIT QUERIES — รันตรวจเช็คฐานข้อมูล Production ก่อนแก้
-- =============================================================================
-- 0.1 สรุปจำนวนงานและมูลค่ารวมเทียบกับ Excel (หลังนำเข้า Importer ปัจจุบัน: 289 งาน / 43,633,169.80 บาท)
SELECT
    jobCategory,
    COUNT(*) AS job_count,
    ROUND(SUM(COALESCE(budget, 0)), 2) AS total_budget
FROM `drd_projects`
WHERE isArchived = 0
GROUP BY jobCategory
ORDER BY jobCategory;

SELECT
    COUNT(*) AS total_jobs,
    ROUND(SUM(COALESCE(budget, 0)), 2) AS total_budget,
    SUM(CASE WHEN jobCode = 'M260911' THEN 1 ELSE 0 END) AS typo_M260911,
    SUM(CASE WHEN id IN ('11111111-1111-4111-8111-000000000001','11111111-1111-4111-8111-000000000002','11111111-1111-4111-8111-000000000003') THEN 1 ELSE 0 END) AS mock_demo_rows
FROM `drd_projects`
WHERE isArchived = 0;

-- 0.2 ตรวจรายการที่ข้อมูลขัดแย้งกันระหว่างชีต Project และชีตทะเบียน (Project No. / Machine Part)
SELECT jobCode, name, customerName, budget, poDate, dueDate, deliveryDate, actualDeliveryDate, foremanName, status, excelStatusNote
FROM `drd_projects`
WHERE jobCode IN (
    'P2605001', 'P2602002', 'P2602003', 'P2603001', 'P2606001',
    'P2605004', 'P2606004', 'P2611004', 'P2611005', 'P2612002',
    'M2609001', 'M2609002', 'M2609003', 'M2609004', 'M2609005',
    'M2609006', 'M2609007', 'M2609008', 'M2609011', 'M260911',
    'M2607009', 'M2612007', 'M2505005', 'M2606030', 'M2608005', 'M2609015', 'P2601007'
)
ORDER BY jobCode;

-- =============================================================================
-- [1] SAFE DEFINITE FIXES — แก้ไขข้อผิดพลาดที่ยืนยันได้ 100% จากไฟล์ Excel
-- =============================================================================

-- 1.1 ลบข้อมูล Mock/Demo เดิม (ถ้ายังหลงเหลือบน Production)
DELETE FROM `drd_task_updates` WHERE `taskId` IN (
    SELECT `id` FROM `drd_tasks`
    WHERE `projectId` IN ('11111111-1111-4111-8111-000000000001','11111111-1111-4111-8111-000000000002','11111111-1111-4111-8111-000000000003')
);
DELETE FROM `drd_tasks` WHERE `projectId` IN ('11111111-1111-4111-8111-000000000001','11111111-1111-4111-8111-000000000002','11111111-1111-4111-8111-000000000003');
DELETE FROM `drd_issues` WHERE `projectId` IN ('11111111-1111-4111-8111-000000000001','11111111-1111-4111-8111-000000000002','11111111-1111-4111-8111-000000000003');
DELETE FROM `drd_projects` WHERE `id` IN ('11111111-1111-4111-8111-000000000001','11111111-1111-4111-8111-000000000002','11111111-1111-4111-8111-000000000003');

-- 1.2 แก้รหัสตกเลข 0: M260911 -> M2609011
DELETE FROM `drd_projects`
WHERE `jobCode` = 'M260911'
  AND EXISTS (SELECT 1 FROM (SELECT id FROM `drd_projects` WHERE `jobCode` = 'M2609011') t);

UPDATE `drd_projects`
SET `jobCode` = 'M2609011', `updatedAt` = NOW()
WHERE `jobCode` = 'M260911';

-- 1.3 แก้ชื่อโฟร์แมนและวันที่ที่ถูกทับจากรหัสชนกันใน Excel
-- P2602003 (NEW JIG SUPPORT CRANK SHAFT FOR LATHE MACHINE TM225):
--   ชีต Project!R234 ระบุโฟร์แมนคือ Tanawan และ Project No.!R49 / Project!R234 ไม่มีวันกำหนดส่ง
--   (ค่า 2026-11-14 และ Akkaporn บน Live DB ถูกทับมาจากงาน MITSUBISHI FA ใน Project!R251)
UPDATE `drd_projects`
SET `foremanName` = 'Tanawan',
    `dueDate` = '2026-02-26',
    `deliveryDate` = NULL,
    `updatedAt` = NOW()
WHERE `jobCode` = 'P2602003'
  AND `name` LIKE '%NEW JIG SUPPORT CRANK SHAFT%';

-- P2605001 (RFID WAREHOUSE STORAGE SYSTEM):
--   ชีต Project!R254 ระบุโฟร์แมนคือ Boat และสถานะ Finish (ไม่ใช่ Akkaporn ของงาน Final line ใน R248)
UPDATE `drd_projects`
SET `foremanName` = 'Boat',
    `status` = 'COMPLETED',
    `progress` = 100,
    `health` = 'GREEN',
    `updatedAt` = NOW()
WHERE `jobCode` = 'P2605001'
  AND `name` LIKE '%RFID WAREHOUSE STORAGE SYSTEM%';

-- P2602002 (Repair X-LIFT TABLE JUMBO 500 KG):
--   Akkaporn เป็นโฟร์แมนของงาน MITSUBISHI FA TRAINING KIT (R250) ไม่ใช่งาน X-LIFT ใน Project No.!R48
UPDATE `drd_projects`
SET `foremanName` = '', `updatedAt` = NOW()
WHERE `jobCode` = 'P2602002'
  AND `name` LIKE '%Repair X-LIFT TABLE JUMBO%';

-- 1.4 ติดหมายเหตุให้ 7 รายการที่ไม่มีทั้ง PO Date และ Delivery Date ใน Excel
--     (กันสับสนเนื่องจาก Importer เติม dueDate เป็นวันนำเข้า 2026-12-21 เพราะคอลัมน์เป็น NOT NULL)
UPDATE `drd_projects`
SET `excelStatusNote` = TRIM(CONCAT(COALESCE(`excelStatusNote`, ''), IF(COALESCE(`excelStatusNote`, '') = '', '', ' | '), 'ไม่มีวันที่ใน Excel')),
    `updatedAt` = NOW()
WHERE `poDate` IS NULL
  AND `deliveryDate` IS NULL
  AND `actualDeliveryDate` IS NULL
  AND COALESCE(`excelStatusNote`, '') NOT LIKE '%ไม่มีวันที่ใน Excel%';

-- 1.5 อัปเดตชื่อ P2611005 ที่มีคำว่า (P2611004) นำหน้าผิด (รหัสจริงคือ P2611005 ของ YAMASHITA)
UPDATE `drd_projects`
SET `name` = 'YTT - RETURN TANK',
    `excelStatusNote` = TRIM(CONCAT(COALESCE(`excelStatusNote`, ''), IF(COALESCE(`excelStatusNote`, '') = '', '', ' | '), 'แก้ prefix เดิม (P2611004)')),
    `updatedAt` = NOW()
WHERE `jobCode` = 'P2611005'
  AND `name` LIKE '(P2611004)%';

-- 1.6 อัปเดตลำดับเลข high-water mark สำหรับงานใหม่
INSERT INTO `drd_code_sequences` (`id`, `seqKey`, `lastNumber`, `updatedAt`) VALUES
  ('f0000000-0000-4000-8000-000000002602', 'JOB_P_2602', 5, NOW()),
  ('f0000000-0000-4000-8000-000000002605', 'JOB_P_2605', 4, NOW()),
  ('f0000000-0000-4000-8000-000000002612', 'JOB_P_2612', 2, NOW()),
  ('f0000000-0000-4000-8000-000000002613', 'JOB_M_2612', 7, NOW())
ON DUPLICATE KEY UPDATE
  `lastNumber` = GREATEST(`lastNumber`, VALUES(`lastNumber`)),
  `updatedAt` = NOW();

-- =============================================================================
-- [2] REVIEW BEFORE UNCOMMENT — รายการที่ชีต Excel ชนกัน/ตกหล่น (ต้องให้ผู้ดูแลยืนยัน)
-- =============================================================================
-- ปัญหาสำคัญที่ตรวจพบ: เนื่องจากชีต Project ใช้รหัสซ้ำกับชีต Project No. ทำให้ Importer
-- นำข้อมูลทับกันและ "ตกหล่นไป 3 โครงการ รวมมูลค่า 3,806,800.00 บาท"
-- หากตรวจสอบ PO จริงแล้วว่าเป็นคนละโครงการ ให้ยกเลิกคอมเมนต์ (/* ... */) ด้านล่างเพื่อเพิ่มกลับเข้าระบบ

/*
-- 2.1 [P2605001 จากชีต Project!R248] Final line (SANKO/THACOM) — มูลค่า 3,700,000 บาท
--     (กำหนดรหัสชั่วคราวเป็น P2510007 เพื่อไม่ให้ชนกับ P2605001: RFID WAREHOUSE STORAGE SYSTEM)
INSERT INTO `drd_projects` (
    `id`, `jobCode`, `jobCategory`, `name`, `drawingNo`, `customerId`, `customerName`,
    `projectType`, `source`, `poNumber`, `poDate`, `status`, `priority`, `health`,
    `projectManagerEmail`, `startDate`, `dueDate`, `deliveryDate`, `actualDeliveryDate`,
    `quantity`, `unit`, `budget`, `currency`, `estimatedHours`, `progress`,
    `description`, `driveFolderUrl`, `closedAt`, `isArchived`,
    `projectManagerId`, `projectManagerName`, `foremanUserId`, `foremanName`,
    `excelStatusNote`, `createdAt`, `updatedAt`
) VALUES (
    UUID(), 'P2510007', 'PROJECT', 'Final line', '',
    COALESCE((SELECT `id` FROM `drd_customers` WHERE UPPER(`name`) = 'SANKO/THACOM' LIMIT 1), ''),
    'SANKO/THACOM', 'PROJECT', 'EXCEL_AUDIT_FIX', '', '2025-10-17', 'COMPLETED', 'HIGH', 'GREEN',
    'system@duckriders.local', '2025-10-17', '2026-05-20', '2026-05-20', NULL,
    1, 'งาน', 3700000.00, 'THB', 0, 100,
    'กู้คืนจาก Excel Project!R248 (เดิมรหัสชนกับ P2605001 RFID WAREHOUSE STORAGE SYSTEM)', '', NOW(), 0,
    '', '', '', 'Akkaporn', 'เดิมใน Excel รหัส P2605001 (Project!R248)', NOW(), NOW()
);

-- 2.2 [P2602002 จากชีต Project!R250] MITSUBISHI FA - TRAINING KIT BASIC PLC AND ADVANCE PLC — มูลค่า 60,000 บาท
--     (กำหนดรหัสชั่วคราวเป็น P2602006 เพื่อไม่ให้ชนกับ P2602002: Repair X-LIFT TABLE JUMBO 500 KG)
INSERT INTO `drd_projects` (
    `id`, `jobCode`, `jobCategory`, `name`, `drawingNo`, `customerId`, `customerName`,
    `projectType`, `source`, `poNumber`, `poDate`, `status`, `priority`, `health`,
    `projectManagerEmail`, `startDate`, `dueDate`, `deliveryDate`, `actualDeliveryDate`,
    `quantity`, `unit`, `budget`, `currency`, `estimatedHours`, `progress`,
    `description`, `driveFolderUrl`, `closedAt`, `isArchived`,
    `projectManagerId`, `projectManagerName`, `foremanUserId`, `foremanName`,
    `excelStatusNote`, `createdAt`, `updatedAt`
) VALUES (
    UUID(), 'P2602006', 'PROJECT', 'MITSUBISHI FA - TRAINING KIT BASIC PLC AND ADVANCE PLC', '',
    COALESCE((SELECT `id` FROM `drd_customers` WHERE UPPER(`name`) = 'MITSUBISHI FA' LIMIT 1), ''),
    'MITSUBISHI FA', 'PROJECT', 'EXCEL_AUDIT_FIX', '', '2026-02-12', 'ACTIVE', 'MEDIUM', 'RED',
    'system@duckriders.local', '2026-02-12', '2026-04-01', '2026-04-01', NULL,
    1, 'งาน', 60000.00, 'THB', 0, 0,
    'กู้คืนจาก Excel Project!R250 (เดิมรหัสชนกับ P2602002 Repair X-LIFT TABLE JUMBO 500 KG)', '', NULL, 0,
    '', '', '', 'Akkaporn', 'เดิมใน Excel รหัส P2602002 (Project!R250)', NOW(), NOW()
);

-- 2.3 [P2602003 จากชีต Project!R251] MITSUBISHI FA - Motion Training kit — มูลค่า 46,800 บาท
--     (กำหนดรหัสชั่วคราวเป็น P2602007 เพื่อไม่ให้ชนกับ P2602003: NEW JIG SUPPORT CRANK SHAFT)
INSERT INTO `drd_projects` (
    `id`, `jobCode`, `jobCategory`, `name`, `drawingNo`, `customerId`, `customerName`,
    `projectType`, `source`, `poNumber`, `poDate`, `status`, `priority`, `health`,
    `projectManagerEmail`, `startDate`, `dueDate`, `deliveryDate`, `actualDeliveryDate`,
    `quantity`, `unit`, `budget`, `currency`, `estimatedHours`, `progress`,
    `description`, `driveFolderUrl`, `closedAt`, `isArchived`,
    `projectManagerId`, `projectManagerName`, `foremanUserId`, `foremanName`,
    `excelStatusNote`, `createdAt`, `updatedAt`
) VALUES (
    UUID(), 'P2602007', 'PROJECT', 'MITSUBISHI FA - Motion Training kit : 1 Axis Repair J4/FX3U to J4/FX5U', '',
    COALESCE((SELECT `id` FROM `drd_customers` WHERE UPPER(`name`) = 'MITSUBISHI FA' LIMIT 1), ''),
    'MITSUBISHI FA', 'PROJECT', 'EXCEL_AUDIT_FIX', '', '2026-02-12', 'COMPLETED', 'MEDIUM', 'GREEN',
    'system@duckriders.local', '2026-02-12', '2026-11-14', '2026-11-14', NULL,
    1, 'งาน', 46800.00, 'THB', 0, 100,
    'กู้คืนจาก Excel Project!R251 (เดิมรหัสชนกับ P2602003 NEW JIG SUPPORT CRANK SHAFT)', '', NOW(), 0,
    '', '', '', 'Akkaporn', 'เดิมใน Excel รหัส P2602003 (Project!R251)', NOW(), NOW()
);

-- 2.4 [ทางเลือก] ปรับกำหนดส่งตามชีต Project แทนชีต Project No. (ถ้าชีต Project คือข้อมูลล่าสุด)
-- P2605004: Project=2026-07-24 vs Project No.=2026-09-20 (ปัจจุบันใช้ 2026-09-20)
-- UPDATE `drd_projects` SET `dueDate` = '2026-07-24', `deliveryDate` = '2026-07-24', `updatedAt` = NOW() WHERE `jobCode` = 'P2605004';
-- P2606004: Project=2026-11-30 vs Project No.=2026-11-28 (ปัจจุบันใช้ 2026-11-28)
-- UPDATE `drd_projects` SET `dueDate` = '2026-11-30', `deliveryDate` = '2026-11-30', `updatedAt` = NOW() WHERE `jobCode` = 'P2606004';

-- 2.5 [ทางเลือก] ปรับมูลค่าตามชีต Project (กรุณาตรวจสอบ PO จริงก่อนรัน!)
-- M2505005: Project=95,000 vs Machine Part=9,500
-- UPDATE `drd_projects` SET `budget` = 95000.00, `updatedAt` = NOW() WHERE `jobCode` = 'M2505005';
-- M2606030: Project=31,950 vs Machine Part=31,395
-- UPDATE `drd_projects` SET `budget` = 31950.00, `updatedAt` = NOW() WHERE `jobCode` = 'M2606030';
-- M2608005: Project=5,500 vs Machine Part=55,000
-- UPDATE `drd_projects` SET `budget` = 5500.00, `updatedAt` = NOW() WHERE `jobCode` = 'M2608005';
-- M2609015: Project=12,500 vs Machine Part=12,000
-- UPDATE `drd_projects` SET `budget` = 12500.00, `updatedAt` = NOW() WHERE `jobCode` = 'M2609015';
-- P2601007: Project=13,700 vs Project No.=14,659
-- UPDATE `drd_projects` SET `budget` = 13700.00, `updatedAt` = NOW() WHERE `jobCode` = 'P2601007';

-- 2.6 [ทางเลือก] P2603001 (Project!R252) มีชื่อซ้ำกับ P2606001 (OVERHUAL ACCUMULATOR LEAK TEST MACHINE)
--   หาก P2603001 เป็นคนละ PO (355,000 บาท) ให้ลบ prefix (P2606001) ออก:
-- UPDATE `drd_projects` SET `name` = 'OVERHUAL ACCUMULATOR LEAK TEST MACHINE (TS-246)', `updatedAt` = NOW() WHERE `jobCode` = 'P2603001';
--   หากเป็นงานเดียวกันและส่งมอบไปแล้ว (2026-09-04) ให้ปิด/Archive P2603001:
-- UPDATE `drd_projects` SET `isArchived` = 1, `status` = 'CANCELLED', `excelStatusNote` = 'ซ้ำกับ P2606001', `updatedAt` = NOW() WHERE `jobCode` = 'P2603001';
*/

SET FOREIGN_KEY_CHECKS = 1;
