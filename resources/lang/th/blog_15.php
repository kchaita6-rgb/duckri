<?php
/**
 * ไฟล์ภาษาไทย (TH) สำหรับบทความคู่มือ ID 15: การเลือก TOYO Robotics Electric Actuator
 * เปรียบเทียบคุณสมบัติระหว่างซีรีส์ GTH, ETH, Rod Type และ ETB เพื่อช่วยวิศวกรเลือกใช้งาน
 */

return [
    'title' => 'คู่มือเลือก Electric Actuator แบรนด์ TOYO Robotics: GTH vs ETH vs Rod Type vs ETB',
    'subtitle' => 'เจาะลึกความแตกต่างของลิเนียร์แอคชูเอเตอร์ไฟฟ้า TOYO Robotics ทุกรุ่น พร้อมแนวทางการเลือกใช้งานให้เหมาะกับเครื่องจักรอัตโนมัติในโรงงาน',
    'date' => '4 ธันวาคม 2026',
    'hero_alt' => 'TOYO Robotics Electric Actuator GTH Series',
    'lead' => 'ในสายการผลิตอัตโนมัติยุคใหม่ หลายโรงงานเริ่มเปลี่ยนจากกระบอกลมนิวเมติกส์ (Pneumatic Cylinder) มาใช้ <strong>Electric Actuator (กระบอกสูบไฟฟ้า / ลิเนียร์แอคชูเอเตอร์)</strong> แบรนด์ <strong>TOYO Robotics</strong> เพราะสามารถควบคุมตำแหน่ง ความเร็ว และแรงกดได้อย่างแม่นยำระดับไมครอน ประหยัดพลังงานลม และลดต้นทุนระยะยาว บทความนี้โดยทีมวิศวกร <strong>Duck Riders Development (DRD)</strong> จะสรุปวิธีเลือกรุ่นที่เหมาะกับงานของคุณที่สุด',
    'sec1_title' => '1. ทำไมโรงงานจึงเปลี่ยนมาใช้ Electric Actuator แทนกระบอกลม?',
    'sec1_items' => [
        '<strong>กำหนดจุดหยุดได้หลายตำแหน่ง (Multi-Positioning):</strong> กระบอกลมหยุดได้แค่สุดซ้าย-สุดขวา แต่ Electric Actuator สั่งหยุดได้ทุกตำแหน่งอย่างแม่นยำ',
        '<strong>ความแม่นยำซ้ำสูง (High Repeatability):</strong> รุ่น Ball Screw ของ TOYO ทำความแม่นยำซ้ำได้ถึง ±0.005 มม.',
        '<strong>ควบคุมความเร็วและแรงกดได้:</strong> ปรับโปรไฟล์ความเร็ว (Accel/Decel) ลดแรงกระแทกของชิ้นงานที่บอบบาง',
        '<strong>ประหยัดพลังงานกว่าในระยะยาว:</strong> ไม่ต้องเดินปั๊มลมตลอดเวลา ไม่มีปัญหาลมรั่วตามข้อต่อ',
    ],
    'sec2_title' => '2. เปรียบเทียบ TOYO Robotics Actuator แต่ละ Series',
    'sec2_desc' => 'TOYO Robotics แบ่งซีรีส์หลักตามกลไกขับเคลื่อนและลักษณะโครงสร้าง เพื่อให้รองรับงานอุตสาหกรรมตั้งแต่ Pick & Place ไปจนถึงงานประกอบความเร็วสูง:',
    'th_series' => 'รุ่น / Series',
    'th_drive' => 'ระบบขับเคลื่อน',
    'th_acc' => 'ความแม่นยำซ้ำ',
    'th_feat' => 'จุดเด่นหลัก',
    'th_use' => 'เหมาะสำหรับงาน',
    'th_view' => 'ดูสินค้า',
    'btn_spec' => 'ดูสเปก',
    'compare' => [
        ['id' => 49, 'series' => 'GTH Series', 'drive' => 'Ball Screw (Clean/Rigid)', 'acc' => '±0.005 mm', 'feature' => 'โครงสร้างแข็งแกร่งพิเศษ รับโมเมนต์และโหลดหนักได้ดี', 'use' => 'งานประกอบหนัก, กดอัด, ย้ายชิ้นงานความแม่นยำสูง'],
        ['id' => 50, 'series' => 'ETH Series', 'drive' => 'Ball Screw (Standard)', 'acc' => '±0.01 mm', 'feature' => 'รุ่นมาตรฐาน คุ้มค่า ประกอบและบำรุงรักษาง่าย', 'use' => 'งานวางตำแหน่งทั่วไป, Pick & Place, งานลำเลียง'],
        ['id' => 51, 'series' => 'Rod Type Actuator', 'drive' => 'Ball Screw (Electric Piston)', 'acc' => '±0.02 mm', 'feature' => 'ทรงกระบอกสูบไฟฟ้า ระยะชัก 50–600 มม. รับโหลดสูงสุด 40 กก.', 'use' => 'ใช้แทนกระบอกลมเดิม, งานดัน, งานกดชิ้นงาน'],
        ['id' => 52, 'series' => 'ETB Series', 'drive' => 'Belt Drive (สายพาน)', 'acc' => '±0.04 mm', 'feature' => 'ความเร็วสูงสุด 5,000 มม./วินาที ระยะชักยาวพิเศษ', 'use' => 'งานย้ายชิ้นงานระยะไกลที่ต้องการ Cycle Time ไว'],
        ['id' => 53, 'series' => 'CGTH Series', 'drive' => 'Ball Screw + Motor Built-in', 'acc' => '±0.005 mm', 'feature' => 'มอเตอร์และไดร์ฟเวอร์ในตัว ประหยัดพื้นที่ติดตั้ง', 'use' => 'เครื่องจักรพื้นที่จำกัด, Cleanroom, งานอิเล็กทรอนิกส์'],
        ['id' => 54, 'series' => 'CHG2 Series', 'drive' => 'Electric Gripper (มือจับไฟฟ้า)', 'acc' => '±0.05 mm', 'feature' => 'ควบคุมแรงจับและความเร็วได้ น้ำหนักเบา กะทัดรัด', 'use' => 'จับชิ้นงานหลายขนาดในสถานีเดียว (Flexible Gripper)'],
    ],
    'sec3_title' => '3. วิธีเลือกรุ่น TOYO Actuator ให้จบใน 4 ขั้นตอน',
    'sec3_items' => [
        '<strong>กำหนดน้ำหนักชิ้นงานและทิศทางติดตั้ง (Payload &amp; Mounting):</strong> ติดตั้งแนวนอนหรือแนวตั้ง (Vertical) เพื่อคำนวณแรงบิดและเลือกเบรก (Brake) ให้ปลอดภัย',
        '<strong>กำหนดระยะชักและความเร็ว (Stroke &amp; Speed):</strong> หากต้องการระยะชักยาวและความเร็วสูงมาก เลือก <a href="/product/52"><strong>ETB Series (Belt Drive)</strong></a> แต่ถ้าเน้นความแม่นยำสูง เลือก <a href="/product/49"><strong>GTH Series</strong></a> หรือ <a href="/product/50"><strong>ETH Series</strong></a>',
        '<strong>พื้นที่ติดตั้งและความสวยงามของสายไฟ:</strong> หากพื้นที่จำกัดและต้องการลดการเดินสาย เลือก <a href="/product/53"><strong>CGTH Series</strong></a> ที่มีมอเตอร์ในตัว',
        '<strong>ต้องการทดแทนกระบอกลมเดิม:</strong> เลือก <a href="/product/51"><strong>Rod Type Actuator</strong></a> ที่ติดตั้งแทนกระบอกลมได้ทันที พร้อมควบคุมแรงกดและตำแหน่งได้',
    ],
    'sec4_title' => '4. บริการให้คำปรึกษา คำนวณไซส์ และจำหน่าย TOYO Robotics โดย DRD',
    'sec4_sub' => 'DRD พร้อมทีมวิศวกรช่วยคำนวณ Sizing (Payload, Speed, Lead, Motor) ให้ตรงกับเครื่องจักรของคุณมากที่สุด',
    'sec4_items' => [
        'จำหน่ายสินค้า TOYO Robotics ของแท้ พร้อมเอกสาร Catalog / CAD',
        'ช่วยคำนวณเลือกขนาด Ball Screw, Belt Drive และ Gripper',
        'รองรับการประกอบร่วมกับ Servo Motor หลายแบรนด์',
        'รับออกแบบและสร้างเครื่องจักรอัตโนมัติครบวงจร',
    ],
    'flow_aria' => 'ขั้นตอนบริการ TOYO Robotics โดย DRD',
    'cta_label' => 'ดูสินค้า TOYO Robotics ทั้งหมด / ขอใบเสนอราคา',
    'timeline' => [
        ['id' => 'sec-1', 'label' => '1. ข้อดี Electric Actuator'],
        ['id' => 'sec-2', 'label' => '2. เทียบสเปกทุกรุ่น'],
        ['id' => 'sec-3', 'label' => '3. วิธีเลือก 4 ขั้นตอน'],
        ['id' => 'sec-4', 'label' => '4. บริการ DRD'],
    ],
];
