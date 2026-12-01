-- ลบแถวรูปภาพที่ซ้ำกันทั้งหมดในตาราง product_picture โดยเก็บเฉพาะ ID แรกไว้
DELETE p1 FROM `product_picture` p1
INNER JOIN `product_picture` p2 
WHERE p1.id > p2.id 
  AND p1.product_id = p2.product_id 
  AND p1.type = p2.type 
  AND p1.name = p2.name;

-- ตรวจสอบผลลัพธ์ของ Product 40
SELECT * FROM `product_picture` WHERE `product_id` = 40;
