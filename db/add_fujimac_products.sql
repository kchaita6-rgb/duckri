-- =====================================================================
-- ประเภทไฟล์: Script เพิ่มข้อมูลสินค้า (FujiMAC Air Pump รุ่น 40RII - 300RII)
-- วัตถุประสงค์: เพิ่ม product_type (17), product_brand (60) และรายการสินค้าปั๊มลม FujiMAC พร้อมรายละเอียด
-- =====================================================================
-- phpMyAdmin SQL Dump
-- Database: `duckri_db`
-- Add FujiMAC Air Pump Products (40RII - 300RII)

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
/*!40101 SET NAMES utf8mb4 */;

INSERT INTO `product_type` (`id`, `name`) VALUES
(17, 'FujiMAC')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

INSERT INTO `product_brand` (`id`, `name`) VALUES
(60, 'FujiMAC')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

INSERT INTO `product_category` (`id`, `product_type_id`, `name`) VALUES
(90, 17, 'FujiMAC 40RⅡ'),
(91, 17, 'FujiMAC 60RⅡ'),
(92, 17, 'FujiMAC 80RⅡ'),
(93, 17, 'FujiMAC 100RⅡ'),
(94, 17, 'FujiMAC 120RⅡ'),
(95, 17, 'FujiMAC 150RⅡ'),
(96, 17, 'FujiMAC 200RⅡ'),
(97, 17, 'FujiMAC 250RⅡ'),
(98, 17, 'FujiMAC 300RⅡ')
ON DUPLICATE KEY UPDATE
  `product_type_id` = VALUES(`product_type_id`),
  `name` = VALUES(`name`);

INSERT INTO `product` (`id`, `product_type_id`, `product_category_id`, `product_brand_id`, `name`, `amount_units`, `model_name`, `original_price`, `sale_price`, `about`, `description`, `status`, `created_at`, `updated_at`) VALUES
(40, 17, 90, 60, 'FujiMAC 40RⅡ', 10, 'MAC40RII', 0, 0, 'เครื่องเติมอากาศไดอะแฟรมประสิทธิภาพสูง Made in Japan ออกแบบสำหรับการใช้งานต่อเนื่อง ทนทาน เสียงรบกวนต่ำเพียง 32 dB ประหยัดพลังงาน 27W อัตราการไหลลม 40 L/min', '<div class="fujimac-specification"><h3>FujiMAC 40RⅡ</h3><p>เครื่องเติมอากาศไดอะแฟรมคุณภาพสูง นำเข้าจากประเทศญี่ปุ่น (Made in Japan) ออกแบบมาสำหรับการใช้งานต่อเนื่อง ทนทานเป็นพิเศษ เสียงรบกวนต่ำเพียง 32 dB ประหยัดพลังงาน 27W อัตราการไหลลม 40 L/min แรงดัน 12 kPa</p><table class="table table-bordered table-striped mt-3" style="max-width: 600px;"><tbody><tr><th style="width: 45%; background-color: #f8f9fa;">Model</th><td>MAC40RII</td></tr><tr><th style="background-color: #f8f9fa;">Rate Voltage</th><td>230~240V (50Hz)</td></tr><tr><th style="background-color: #f8f9fa;">Air Flow</th><td>40 L/min</td></tr><tr><th style="background-color: #f8f9fa;">Normal Pressure</th><td>12 kPa</td></tr><tr><th style="background-color: #f8f9fa;">Outlet Pipe</th><td>13 mm (external dia. 18 mm)</td></tr><tr><th style="background-color: #f8f9fa;">Weight</th><td>5.0 kg</td></tr><tr><th style="background-color: #f8f9fa;">Power Consumption</th><td>27 W</td></tr><tr><th style="background-color: #f8f9fa;">Noise Level</th><td>32 dB</td></tr><tr><th style="background-color: #f8f9fa;">Country of Origin</th><td>Made in Japan</td></tr></tbody></table></div>', 1, '2026-10-18 16:33:40', '2026-10-18 16:24:23'),
(41, 17, 91, 60, 'FujiMAC 60RⅡ', 10, 'MAC60RII', 0, 0, 'เครื่องเติมอากาศ MAC60RII Production with high quality materials, Made in JAPAN อัตราลม 60L/min แรงดัน 15 Kpa กำลังไฟฟ้า 35 W ระดับเสียง 35 db', '<div class="fujimac-specification"><h3>เครื่องเติมอากาศ FujiMAC 60RⅡ</h3><p>Production with high quality materials , Made in JAPAN</p><ul><li>The system stops working automatically in the event of a short circuit to prevent damage to the machine</li><li>Made from aluminum able to dissipate heat well the temperature of the unit increases by only 30°C, resulting in a long service life</li><li>With advances in engineering design makes it more energy efficient</li><li>Quiet sound while loading at sound level 43db</li><li>Durable in all weather conditions</li><li>Light weight, compact size and easy to use</li></ul><h5 class="mt-3">ข้อมูลสินค้า</h5><table class="table table-bordered table-striped mt-3" style="max-width: 600px;"><tbody><tr><th style="width: 45%; background-color: #f8f9fa;">แรงดันไฟฟ้า</th><td>220-240 Volt</td></tr><tr><th style="background-color: #f8f9fa;">อัตราลม</th><td>60L/min</td></tr><tr><th style="background-color: #f8f9fa;">แรงดัน</th><td>15 Kpa</td></tr><tr><th style="background-color: #f8f9fa;">ขนาดท่อขาออก</th><td>13mm (ภายนอก18mm)</td></tr><tr><th style="background-color: #f8f9fa;">น้ำหนัก</th><td>5.0 Kg</td></tr><tr><th style="background-color: #f8f9fa;">กำลังไฟฟ้า</th><td>35 W</td></tr><tr><th style="background-color: #f8f9fa;">ระดับเสียง</th><td>35 db</td></tr></tbody></table></div>', 1, '2026-10-26 12:00:00', '2026-10-26 12:00:00'),
(42, 17, 92, 60, 'FujiMAC 80RⅡ', 10, 'MAC80RII', 0, 0, 'เครื่องเติมอากาศ MAC80RII ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง อัตราลม 80L/min แรงดัน 15 Kpa กำลังไฟฟ้า 49 W ระดับเสียง 36 db', '<div class="fujimac-specification"><h3>เครื่องเติมอากาศ FujiMAC 80RⅡ</h3><p>ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง</p><ul><li>ระบบหยุดการทำงานโดยอัตโนมัติ กรณีเกิดไฟฟ้าลัดวงจร เพื่อป้องกันความเสียหายที่จะเกิดกับตัวเครื่อง</li><li>ผลิตจากอะลูมิเนียม สามารถระบายความร้อนได้ดี อุณหภูมิของเครื่องจะเพิ่มขึ้นเพียง 30°C ทำให้มีอายุการใช้งานที่ยาวนาน</li><li>ด้วยความก้าวหน้าในการออกแบบทางวิศวกรรม ทำให้ประหยัดพลังงานได้มากขึ้น</li><li>ทำงานเสียงเงียบ ด้วยความดังเพียง 43db</li><li>มีความแข็งแรง ทนทานในทุกสภาพอากาศ</li><li>น้ำหนักเบา ขนาดกระทัดรัด ใช้งานง่าย</li></ul><h5 class="mt-3">ข้อมูลสินค้า</h5><table class="table table-bordered table-striped mt-3" style="max-width: 600px;"><tbody><tr><th style="width: 45%; background-color: #f8f9fa;">แรงดันไฟฟ้า</th><td>220-240 Volt</td></tr><tr><th style="background-color: #f8f9fa;">อัตราลม</th><td>80L/min</td></tr><tr><th style="background-color: #f8f9fa;">แรงดัน</th><td>15 Kpa</td></tr><tr><th style="background-color: #f8f9fa;">ขนาดท่อขาออก</th><td>13mm (ภายนอก18mm)</td></tr><tr><th style="background-color: #f8f9fa;">น้ำหนัก</th><td>5.0 Kg</td></tr><tr><th style="background-color: #f8f9fa;">กำลังไฟฟ้า</th><td>49 W</td></tr><tr><th style="background-color: #f8f9fa;">ระดับเสียง</th><td>36 db</td></tr></tbody></table></div>', 1, '2026-10-26 12:00:00', '2026-10-26 12:00:00'),
(43, 17, 93, 60, 'FujiMAC 100RⅡ', 10, 'MAC100RII', 0, 0, 'เครื่องเติมอากาศ MAC100RII ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง อัตราลม 100L/min แรงดัน 18 Kpa กำลังไฟฟ้า 68 W ระดับเสียง 39 db', '<div class="fujimac-specification"><h3>เครื่องเติมอากาศ FujiMAC 100RⅡ</h3><p>ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง</p><ul><li>ระบบหยุดการทำงานโดยอัตโนมัติ กรณีเกิดไฟฟ้าลัดวงจร เพื่อป้องกันความเสียหายที่จะเกิดกับตัวเครื่อง</li><li>ผลิตจากอะลูมิเนียม สามารถระบายความร้อนได้ดี อุณหภูมิของเครื่องจะเพิ่มขึ้นเพียง 30°C ทำให้มีอายุการใช้งานที่ยาวนาน</li><li>ด้วยความก้าวหน้าในการออกแบบทางวิศวกรรม ทำให้ประหยัดพลังงานได้มากขึ้น</li><li>ทำงานเสียงเงียบ ด้วยความดังเพียง 43db</li><li>มีความแข็งแรง ทนทานในทุกสภาพอากาศ</li><li>น้ำหนักเบา ขนาดกระทัดรัด ใช้งานง่าย</li></ul><h5 class="mt-3">ข้อมูลสินค้า</h5><table class="table table-bordered table-striped mt-3" style="max-width: 600px;"><tbody><tr><th style="width: 45%; background-color: #f8f9fa;">แรงดันไฟฟ้า</th><td>220-240 Volt</td></tr><tr><th style="background-color: #f8f9fa;">อัตราลม</th><td>100L/min</td></tr><tr><th style="background-color: #f8f9fa;">แรงดัน</th><td>18 Kpa</td></tr><tr><th style="background-color: #f8f9fa;">ขนาดท่อขาออก</th><td>13mm (ภายนอก18mm)</td></tr><tr><th style="background-color: #f8f9fa;">น้ำหนัก</th><td>5.0 Kg</td></tr><tr><th style="background-color: #f8f9fa;">กำลังไฟฟ้า</th><td>68 W</td></tr><tr><th style="background-color: #f8f9fa;">ระดับเสียง</th><td>39 db</td></tr></tbody></table></div>', 1, '2026-10-26 12:00:00', '2026-10-26 12:00:00'),
(44, 17, 94, 60, 'FujiMAC 120RⅡ', 10, 'MAC120RII', 0, 0, 'เครื่องเติมอากาศ MAC120RII ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง อัตราลม 120L/min แรงดัน 18 Kpa กำลังไฟฟ้า 86 W ระดับเสียง 39 db', '<div class="fujimac-specification"><h3>เครื่องเติมอากาศ FujiMAC 120RⅡ</h3><p>ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง</p><ul><li>ระบบหยุดการทำงานโดยอัตโนมัติ กรณีเกิดไฟฟ้าลัดวงจร เพื่อป้องกันความเสียหายที่จะเกิดกับตัวเครื่อง</li><li>ผลิตจากอะลูมิเนียม สามารถระบายความร้อนได้ดี อุณหภูมิของเครื่องจะเพิ่มขึ้นเพียง 30°C ทำให้มีอายุการใช้งานที่ยาวนาน</li><li>ด้วยความก้าวหน้าในการออกแบบทางวิศวกรรม ทำให้ประหยัดพลังงานได้มากขึ้น</li><li>ทำงานเสียงเงียบ ด้วยความดังเพียง 43db</li><li>มีความแข็งแรง ทนทานในทุกสภาพอากาศ</li><li>น้ำหนักเบา ขนาดกระทัดรัด ใช้งานง่าย</li></ul><h5 class="mt-3">ข้อมูลสินค้า</h5><table class="table table-bordered table-striped mt-3" style="max-width: 600px;"><tbody><tr><th style="width: 45%; background-color: #f8f9fa;">แรงดันไฟฟ้า</th><td>220-240 Volt</td></tr><tr><th style="background-color: #f8f9fa;">อัตราลม</th><td>120L/min</td></tr><tr><th style="background-color: #f8f9fa;">แรงดัน</th><td>18 Kpa</td></tr><tr><th style="background-color: #f8f9fa;">ขนาดท่อขาออก</th><td>20mm (ภายนอก26mm)</td></tr><tr><th style="background-color: #f8f9fa;">น้ำหนัก</th><td>9.0 Kg</td></tr><tr><th style="background-color: #f8f9fa;">กำลังไฟฟ้า</th><td>86 W</td></tr><tr><th style="background-color: #f8f9fa;">ระดับเสียง</th><td>39 db</td></tr></tbody></table></div>', 1, '2026-10-26 12:00:00', '2026-10-26 12:00:00'),
(45, 17, 95, 60, 'FujiMAC 150RⅡ', 10, 'MAC150RII', 0, 0, 'เครื่องเติมอากาศ MAC150RII ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง อัตราลม 150L/min แรงดัน 20 kPa กำลังไฟฟ้า 100 W ระดับเสียง 41 db', '<div class="fujimac-specification"><h3>เครื่องเติมอากาศ FujiMAC 150RⅡ</h3><p>ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง</p><ul><li>ระบบหยุดการทำงานโดยอัตโนมัติ กรณีเกิดไฟฟ้าลัดวงจร เพื่อป้องกันความเสียหายที่จะเกิดกับตัวเครื่อง</li><li>ผลิตจากอะลูมิเนียม สามารถระบายความร้อนได้ดี อุณหภูมิของเครื่องจะเพิ่มขึ้นเพียง 30°C ทำให้มีอายุการใช้งานที่ยาวนาน</li><li>ด้วยความก้าวหน้าในการออกแบบทางวิศวกรรม ทำให้ประหยัดพลังงานได้มากขึ้น</li><li>ทำงานเสียงเงียบ ด้วยความดังเพียง 43db</li><li>มีความแข็งแรง ทนทานในทุกสภาพอากาศ</li><li>น้ำหนักเบา ขนาดกระทัดรัด ใช้งานง่าย</li></ul><h5 class="mt-3">ข้อมูลสินค้า</h5><table class="table table-bordered table-striped mt-3" style="max-width: 600px;"><tbody><tr><th style="width: 45%; background-color: #f8f9fa;">แรงดันไฟฟ้า</th><td>220-240 V</td></tr><tr><th style="background-color: #f8f9fa;">อัตราลม</th><td>150L/min</td></tr><tr><th style="background-color: #f8f9fa;">แรงดัน</th><td>20 kPa</td></tr><tr><th style="background-color: #f8f9fa;">ขนาดท่อออก</th><td>20mm (ภายใน 26mm)</td></tr><tr><th style="background-color: #f8f9fa;">น้ำหนัก</th><td>9.0 Kg</td></tr><tr><th style="background-color: #f8f9fa;">กำลังไฟฟ้า</th><td>100 W</td></tr><tr><th style="background-color: #f8f9fa;">ระดับเสียง</th><td>41 db</td></tr></tbody></table></div>', 1, '2026-10-26 12:00:00', '2026-10-26 12:00:00'),
(46, 17, 96, 60, 'FujiMAC 200RⅡ', 10, 'MAC200RII', 0, 0, 'เครื่องเติมอากาศ MAC200RII ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง อัตราลม 200L/min แรงดัน 20 kPa กำลังไฟฟ้า 140 W ระดับเสียง 43 db', '<div class="fujimac-specification"><h3>เครื่องเติมอากาศ FujiMAC 200RⅡ</h3><p>ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง</p><ul><li>ระบบหยุดการทำงานโดยอัตโนมัติ กรณีเกิดไฟฟ้าลัดวงจร เพื่อป้องกันความเสียหายที่จะเกิดกับตัวเครื่อง</li><li>ผลิตจากอะลูมิเนียม สามารถระบายความร้อนได้ดี อุณหภูมิของเครื่องจะเพิ่มขึ้นเพียง 30°C ทำให้มีอายุการใช้งานที่ยาวนาน</li><li>ด้วยความก้าวหน้าในการออกแบบทางวิศวกรรม ทำให้ประหยัดพลังงานได้มากขึ้น</li><li>ทำงานเสียงเงียบ ด้วยความดังเพียง 43db</li><li>มีความแข็งแรง ทนทานในทุกสภาพอากาศ</li><li>น้ำหนักเบา ขนาดกระทัดรัด ใช้งานง่าย</li></ul><h5 class="mt-3">ข้อมูลสินค้า</h5><table class="table table-bordered table-striped mt-3" style="max-width: 600px;"><tbody><tr><th style="width: 45%; background-color: #f8f9fa;">แรงดันไฟฟ้า</th><td>220-240 V</td></tr><tr><th style="background-color: #f8f9fa;">อัตราลม</th><td>200L/min</td></tr><tr><th style="background-color: #f8f9fa;">แรงดัน</th><td>20 kPa</td></tr><tr><th style="background-color: #f8f9fa;">ขนาดท่อออก</th><td>20mm (ภายใน 26mm)</td></tr><tr><th style="background-color: #f8f9fa;">น้ำหนัก</th><td>9.0 Kg</td></tr><tr><th style="background-color: #f8f9fa;">กำลังไฟฟ้า</th><td>140 W</td></tr><tr><th style="background-color: #f8f9fa;">ระดับเสียง</th><td>43 db</td></tr></tbody></table></div>', 1, '2026-10-26 12:00:00', '2026-10-26 12:00:00'),
(47, 17, 97, 60, 'FujiMAC 250RⅡ', 10, 'MAC250RII', 0, 0, 'เครื่องเติมอากาศ MAC250RII ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง อัตราลม 250L/min แรงดัน 20 kPa กำลังไฟฟ้า 186 W ระดับเสียง 48 db', '<div class="fujimac-specification"><h3>เครื่องเติมอากาศ FujiMAC 250RⅡ</h3><p>ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง</p><ul><li>ระบบหยุดการทำงานโดยอัตโนมัติ กรณีเกิดไฟฟ้าลัดวงจร เพื่อป้องกันความเสียหายที่จะเกิดกับตัวเครื่อง</li><li>ผลิตจากอะลูมิเนียม สามารถระบายความร้อนได้ดี อุณหภูมิของเครื่องจะเพิ่มขึ้นเพียง 30°C ทำให้มีอายุการใช้งานที่ยาวนาน</li><li>ด้วยความก้าวหน้าในการออกแบบทางวิศวกรรม ทำให้ประหยัดพลังงานได้มากขึ้น</li><li>ทำงานเสียงเงียบ ด้วยความดังเพียง 43db</li><li>มีความแข็งแรง ทนทานในทุกสภาพอากาศ</li><li>น้ำหนักเบา ขนาดกระทัดรัด ใช้งานง่าย</li></ul><h5 class="mt-3">ข้อมูลสินค้า</h5><table class="table table-bordered table-striped mt-3" style="max-width: 600px;"><tbody><tr><th style="width: 45%; background-color: #f8f9fa;">แรงดันไฟฟ้า</th><td>220-240 V</td></tr><tr><th style="background-color: #f8f9fa;">อัตราลม</th><td>250L/min</td></tr><tr><th style="background-color: #f8f9fa;">แรงดัน</th><td>20 kPa</td></tr><tr><th style="background-color: #f8f9fa;">ขนาดท่อออก</th><td>20mm (external dia. 26mm)</td></tr><tr><th style="background-color: #f8f9fa;">น้ำหนัก</th><td>9.0 Kg</td></tr><tr><th style="background-color: #f8f9fa;">กำลังไฟฟ้า</th><td>186 W</td></tr><tr><th style="background-color: #f8f9fa;">ระดับเสียง</th><td>48 db</td></tr></tbody></table></div>', 1, '2026-10-26 12:00:00', '2026-10-26 12:00:00'),
(48, 17, 98, 60, 'FujiMAC 300RⅡ', 10, 'MAC300RII', 0, 0, 'เครื่องเติมอากาศ MAC300RII ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง อัตราลม 300L/min แรงดัน 20 kPa กำลังไฟฟ้า 250 W ระดับเสียง 50 db', '<div class="fujimac-specification"><h3>เครื่องเติมอากาศ FujiMAC 300RⅡ</h3><p>ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง</p><ul><li>ระบบหยุดการทำงานโดยอัตโนมัติ กรณีเกิดไฟฟ้าลัดวงจร เพื่อป้องกันความเสียหายที่จะเกิดกับตัวเครื่อง</li><li>ผลิตจากอะลูมิเนียม สามารถระบายความร้อนได้ดี อุณหภูมิของเครื่องจะเพิ่มขึ้นเพียง 30°C ทำให้มีอายุการใช้งานที่ยาวนาน</li><li>ด้วยความก้าวหน้าในการออกแบบทางวิศวกรรม ทำให้ประหยัดพลังงานได้มากขึ้น</li><li>ทำงานเสียงเงียบ ด้วยความดังเพียง 43db</li><li>มีความแข็งแรง ทนทานในทุกสภาพอากาศ</li><li>น้ำหนักเบา ขนาดกระทัดรัด ใช้งานง่าย</li></ul><h5 class="mt-3">ข้อมูลสินค้า</h5><table class="table table-bordered table-striped mt-3" style="max-width: 600px;"><tbody><tr><th style="width: 45%; background-color: #f8f9fa;">แรงดันไฟฟ้า</th><td>220-240 V</td></tr><tr><th style="background-color: #f8f9fa;">อัตราลม</th><td>300L/min</td></tr><tr><th style="background-color: #f8f9fa;">แรงดัน</th><td>20 kPa</td></tr><tr><th style="background-color: #f8f9fa;">ขนาดท่อออก</th><td>20mm (external dia. 26mm)</td></tr><tr><th style="background-color: #f8f9fa;">น้ำหนัก</th><td>9.0 Kg</td></tr><tr><th style="background-color: #f8f9fa;">กำลังไฟฟ้า</th><td>250 W</td></tr><tr><th style="background-color: #f8f9fa;">ระดับเสียง</th><td>50 db</td></tr></tbody></table></div>', 1, '2026-10-26 12:00:00', '2026-10-26 12:00:00')
ON DUPLICATE KEY UPDATE
  `product_type_id` = VALUES(`product_type_id`),
  `product_category_id` = VALUES(`product_category_id`),
  `product_brand_id` = VALUES(`product_brand_id`),
  `name` = VALUES(`name`),
  `amount_units` = VALUES(`amount_units`),
  `model_name` = VALUES(`model_name`),
  `original_price` = VALUES(`original_price`),
  `sale_price` = VALUES(`sale_price`),
  `about` = VALUES(`about`),
  `description` = VALUES(`description`),
  `status` = VALUES(`status`),
  `updated_at` = VALUES(`updated_at`);

DELETE FROM `product_picture` WHERE (`product_id` = 40 AND `name` = 'fujimac_40r2_spec2.png');

INSERT INTO `product_picture` (`id`, `product_id`, `type`, `name`) VALUES
(79, 40, 1, 'fujimac_40r2_thumb.png'),
(80, 40, 1, 'fujimac_40r2_main.png'),
(81, 40, 2, 'fujimac_40r2_spec1.png'),
(83, 41, 1, 'MAC60RII.png'),
(84, 41, 2, 'Spec_FujiMAC 60R II.png'),
(85, 42, 1, 'MAC80RII.png'),
(86, 42, 2, 'Spec_FujiMAC 80R II.png'),
(87, 43, 1, 'MAC100RII.png'),
(88, 43, 2, 'Spec_FujiMAC 100R II.png'),
(89, 44, 1, 'MAC120RII.png'),
(90, 44, 2, 'Spec_FujiMAC 120R II.png'),
(91, 45, 1, 'MAC150RII.png'),
(92, 45, 2, 'Spec_FujiMAC 150R II.png.png'),
(93, 46, 1, 'MAC200RII.png'),
(94, 46, 2, 'Spec_FujiMAC 200R II.png.png'),
(95, 47, 1, 'MAC250RII.png'),
(96, 47, 2, 'Spec_FujiMAC 250R II.png.png'),
(97, 48, 1, 'MAC300RII.png'),
(98, 48, 2, 'Spec_FujiMAC 300R II.png')
ON DUPLICATE KEY UPDATE
  `product_id` = VALUES(`product_id`),
  `type` = VALUES(`type`),
  `name` = VALUES(`name`);

COMMIT;
