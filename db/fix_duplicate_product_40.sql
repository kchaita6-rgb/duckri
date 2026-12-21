-- =====================================================================
-- ประเภทไฟล์: Script Patch ลบข้อมูลรูปภาพซ้ำใน product_picture
-- วัตถุประสงค์: ลบแถวรูปสินค้าที่ซ้ำกันทั้งหมดโดยเก็บเฉพาะ ID แรกไว้ แล้ว SELECT ตรวจสอบสินค้า ID 40
-- ข้อควรระวัง: แม้ชื่อไฟล์จะลงท้ายด้วย 40 แต่คำสั่ง DELETE ลบแถวที่ซ้ำทั้งตาราง product_picture (ไม่ใช่เฉพาะ ID 40)
-- =====================================================================
-- ลบแถวรูปภาพที่ซ้ำกันทั้งหมดในตาราง product_picture โดยเก็บเฉพาะ ID แรกไว้
DELETE p1 FROM `product_picture` p1
INNER JOIN `product_picture` p2 
WHERE p1.id > p2.id 
  AND p1.product_id = p2.product_id 
  AND p1.type = p2.type 
  AND p1.name = p2.name;

-- ตรวจสอบผลลัพธ์ของ Product 40
SELECT * FROM `product_picture` WHERE `product_id` = 40;
