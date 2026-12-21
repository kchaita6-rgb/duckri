-- =====================================================================
-- ประเภทไฟล์: Script เพิ่มข้อมูลรูปสเปกสินค้า (FujiMAC 60RII - 300RII)
-- วัตถุประสงค์: เพิ่มแถวรูปตารางสเปก (type=2) ในตาราง product_picture ให้สินค้า FujiMAC
-- =====================================================================
-- phpMyAdmin SQL Dump
-- Database: `duckri_db`
-- Add FujiMAC Specification Pictures (60RII - 300RII)

START TRANSACTION;

INSERT INTO `product_picture` (`id`, `product_id`, `type`, `name`) VALUES
(84, 41, 2, 'Spec_FujiMAC 60R II.png'),
(86, 42, 2, 'Spec_FujiMAC 80R II.png'),
(88, 43, 2, 'Spec_FujiMAC 100R II.png'),
(90, 44, 2, 'Spec_FujiMAC 120R II.png'),
(92, 45, 2, 'Spec_FujiMAC 150R II.png.png'),
(94, 46, 2, 'Spec_FujiMAC 200R II.png.png'),
(96, 47, 2, 'Spec_FujiMAC 250R II.png.png'),
(98, 48, 2, 'Spec_FujiMAC 300R II.png')
ON DUPLICATE KEY UPDATE
  `product_id` = VALUES(`product_id`),
  `type` = VALUES(`type`),
  `name` = VALUES(`name`);

COMMIT;
