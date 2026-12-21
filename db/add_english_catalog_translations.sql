-- =====================================================================
-- ประเภทไฟล์: Script เพิ่มข้อมูลคำแปลภาษาอังกฤษ (เหมือน EnglishCatalogTranslationSeeder)
-- วัตถุประสงค์: เติมค่า *_en ให้ตาราง product_category, product_brand, solution, product และ blog
-- ข้อควรระวัง: ต้องรัน migration 2026_12_09_000001 ก่อน — ทำงานแบบ Idempotent (เติมเฉพาะช่องที่ยังว่าง)
-- =====================================================================
-- phpMyAdmin SQL Script: EnglishCatalogTranslationSeeder
-- Populate initial English translations (*_en) for existing Thai catalog, solution, and blog rows.
-- Prerequisite: Ensure the *_en columns from migration 2026_12_09_000001 exist first (ALTER TABLE).
-- Safe / Idempotent: Only updates fields that are currently NULL or empty string.

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
/*!40101 SET NAMES utf8mb4 */;

-- --------------------------------------------------------
-- Table: `product_category`
-- --------------------------------------------------------
UPDATE `product_category` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'Pneumatics', `name_en`) WHERE `id` = 19;
UPDATE `product_category` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'CNC Accessories', `name_en`) WHERE `id` = 20;
UPDATE `product_category` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'Tool Grinders', `name_en`) WHERE `id` = 21;
UPDATE `product_category` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'Measuring Instruments', `name_en`) WHERE `id` = 22;
UPDATE `product_category` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'Machining Tools', `name_en`) WHERE `id` = 23;
UPDATE `product_category` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'Others', `name_en`) WHERE `id` = 29;
UPDATE `product_category` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'Drill Bits', `name_en`) WHERE `id` = 37;
UPDATE `product_category` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'Turning Tool Holders', `name_en`) WHERE `id` = 38;
UPDATE `product_category` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'Carbide Inserts', `name_en`) WHERE `id` = 39;
UPDATE `product_category` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'Milling Tool Holders', `name_en`) WHERE `id` = 40;
UPDATE `product_category` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'End Mills', `name_en`) WHERE `id` = 41;
UPDATE `product_category` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'Taps', `name_en`) WHERE `id` = 42;
UPDATE `product_category` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'Face Mills & Cutters', `name_en`) WHERE `id` = 43;
UPDATE `product_category` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'Grooving / Cut-off / Threading', `name_en`) WHERE `id` = 44;
UPDATE `product_category` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'Reamers', `name_en`) WHERE `id` = 45;
UPDATE `product_category` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'Chamfering & Boring Tools', `name_en`) WHERE `id` = 46;
UPDATE `product_category` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'Center Drills', `name_en`) WHERE `id` = 47;
UPDATE `product_category` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'Saw Blades', `name_en`) WHERE `id` = 48;
UPDATE `product_category` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'Grinding Wheels', `name_en`) WHERE `id` = 49;
UPDATE `product_category` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'Others', `name_en`) WHERE `id` = 80;
UPDATE `product_category` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'Others', `name_en`) WHERE `id` = 84;

-- --------------------------------------------------------
-- Table: `product_brand`
-- --------------------------------------------------------
UPDATE `product_brand` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'Others', `name_en`) WHERE `id` = 50;

-- --------------------------------------------------------
-- Table: `solution`
-- --------------------------------------------------------
UPDATE `solution` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'AUTO BRAZING', `name_en`), `about_en` = IF(TRIM(COALESCE(`about_en`, '')) = '', 'Automated brazing machine with precision Oxygen/Nitrogen gas mixing via HMI, Servo Motor positioning control, and temperature monitoring for automated filler-wire feeding.', `about_en`) WHERE `id` = 1;
UPDATE `solution` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'MINI MODULE SYSTEM TRAINING KIT', `name_en`), `about_en` = IF(TRIM(COALESCE(`about_en`, '')) = '', 'Industrial automation training kit for practicing PLC programming to control pneumatic cylinders, DC motors, indicator lamps, buzzers, and industrial I/O.', `about_en`) WHERE `id` = 2;
UPDATE `solution` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'SMART MODULE SYSTEM TRAINING KIT', `name_en`), `about_en` = IF(TRIM(COALESCE(`about_en`, '')) = '', 'Smart automation and remote-control training kit for practicing PLC programming with pneumatic cylinders, DC motors, indicator lamps, buzzers, and IoT remote operation.', `about_en`) WHERE `id` = 3;
UPDATE `solution` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'ROBOT / COBOT STAND', `name_en`), `about_en` = IF(TRIM(COALESCE(`about_en`, '')) = '', 'Heavy-duty industrial Robot & Cobot stand with height and multi-angle adjustment, stable steel base, and lockable smooth-rolling casters—ready to deploy.', `about_en`) WHERE `id` = 4;
UPDATE `solution` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'AUTO BRAZING 3 WAY', `name_en`), `about_en` = IF(TRIM(COALESCE(`about_en`, '')) = '', '3-way simultaneous automated brazing machine with precision Oxygen/Nitrogen gas control via HMI and Servo Motor positioning.', `about_en`) WHERE `id` = 5;

-- --------------------------------------------------------
-- Table: `product`
-- --------------------------------------------------------
UPDATE `product` SET `about_en` = IF(TRIM(COALESCE(`about_en`, '')) = '', 'Industrial factory tools and high-power ignition equipment', `about_en`) WHERE `id` = 3;
UPDATE `product` SET `about_en` = IF(TRIM(COALESCE(`about_en`, '')) = '', 'Professional industrial crimping hand tool engineered for precision wire termination.', `about_en`) WHERE `id` = 5;
UPDATE `product` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'FujiMAC 40RⅡ', `name_en`), `about_en` = IF(TRIM(COALESCE(`about_en`, '')) = '', 'High-efficiency Made-in-Japan diaphragm air pump designed for continuous operation. Ultra-quiet 32 dB, energy-saving 27W, 40 L/min airflow.', `about_en`) WHERE `id` = 40;
UPDATE `product` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'FujiMAC 60RⅡ', `name_en`), `about_en` = IF(TRIM(COALESCE(`about_en`, '')) = '', 'Made-in-Japan FujiMAC MAC60RII diaphragm air pump with 60 L/min airflow, 15 kPa rated pressure, 35 W power consumption, and 35 dB quiet operation.', `about_en`) WHERE `id` = 41;
UPDATE `product` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'FujiMAC 80RⅡ', `name_en`), `about_en` = IF(TRIM(COALESCE(`about_en`, '')) = '', 'Made-in-Japan FujiMAC MAC80RII diaphragm air pump with 80 L/min airflow, 15 kPa rated pressure, 49 W power consumption, and 36 dB quiet operation.', `about_en`) WHERE `id` = 42;
UPDATE `product` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'FujiMAC 100RⅡ', `name_en`), `about_en` = IF(TRIM(COALESCE(`about_en`, '')) = '', 'Made-in-Japan FujiMAC MAC100RII diaphragm air pump with 100 L/min airflow, 18 kPa rated pressure, 68 W power consumption, and 39 dB quiet operation.', `about_en`) WHERE `id` = 43;
UPDATE `product` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'FujiMAC 120RⅡ', `name_en`), `about_en` = IF(TRIM(COALESCE(`about_en`, '')) = '', 'Made-in-Japan FujiMAC MAC120RII diaphragm air pump with 120 L/min airflow, 18 kPa rated pressure, 86 W power consumption, and 39 dB quiet operation.', `about_en`) WHERE `id` = 44;
UPDATE `product` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'FujiMAC 150RⅡ', `name_en`), `about_en` = IF(TRIM(COALESCE(`about_en`, '')) = '', 'Made-in-Japan FujiMAC MAC150RII diaphragm air pump with 150 L/min airflow, 20 kPa rated pressure, 100 W power consumption, and 41 dB quiet operation.', `about_en`) WHERE `id` = 45;
UPDATE `product` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'FujiMAC 200RⅡ', `name_en`), `about_en` = IF(TRIM(COALESCE(`about_en`, '')) = '', 'Made-in-Japan FujiMAC MAC200RII diaphragm air pump with 200 L/min airflow, 20 kPa rated pressure, 140 W power consumption, and 43 dB quiet operation.', `about_en`) WHERE `id` = 46;
UPDATE `product` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'FujiMAC 250RⅡ', `name_en`), `about_en` = IF(TRIM(COALESCE(`about_en`, '')) = '', 'Made-in-Japan FujiMAC MAC250RII diaphragm air pump with 250 L/min airflow, 20 kPa rated pressure, 186 W power consumption, and 48 dB operation.', `about_en`) WHERE `id` = 47;
UPDATE `product` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'FujiMAC 300RⅡ', `name_en`), `about_en` = IF(TRIM(COALESCE(`about_en`, '')) = '', 'Made-in-Japan FujiMAC MAC300RII diaphragm air pump with 300 L/min airflow, 20 kPa rated pressure, 250 W power consumption, and 50 dB operation.', `about_en`) WHERE `id` = 48;
UPDATE `product` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'GTH Series Ball Screw Actuator', `name_en`), `about_en` = IF(TRIM(COALESCE(`about_en`, '')) = '', 'Industrial TOYO GTH Series ball screw linear actuator with ±0.005 mm high repeatability and rigid heavy-duty frame.', `about_en`) WHERE `id` = 49;
UPDATE `product` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'ETH Series Ball Screw Actuator', `name_en`), `about_en` = IF(TRIM(COALESCE(`about_en`, '')) = '', 'Standard TOYO ETH Series ball screw actuator engineered for reliable assembly and pick-and-place positioning.', `about_en`) WHERE `id` = 50;
UPDATE `product` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'Rod Type Actuator (Electric Piston Actuator)', `name_en`), `about_en` = IF(TRIM(COALESCE(`about_en`, '')) = '', 'Electric piston rod-type linear actuator with 50–600 mm stroke and up to 40 kg load capacity.', `about_en`) WHERE `id` = 51;
UPDATE `product` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'ETB Series Belt Drive Actuators', `name_en`), `about_en` = IF(TRIM(COALESCE(`about_en`, '')) = '', 'High-speed, long-stroke TOYO ETB Series belt-driven actuator reaching speeds up to 5,000 mm/s.', `about_en`) WHERE `id` = 52;
UPDATE `product` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'CGTH Series Motor Integrated Actuators', `name_en`), `about_en` = IF(TRIM(COALESCE(`about_en`, '')) = '', 'Compact TOYO CGTH Series motor-and-driver integrated actuator with closed-loop micron-level positioning.', `about_en`) WHERE `id` = 53;
UPDATE `product` SET `name_en` = IF(TRIM(COALESCE(`name_en`, '')) = '', 'CHG2 Series Electric Gripper', `name_en`), `about_en` = IF(TRIM(COALESCE(`about_en`, '')) = '', 'High-speed TOYO CHG2 Series electric gripper with programmable gripping force, compact body, and ±0.05 mm repeatability.', `about_en`) WHERE `id` = 54;

-- --------------------------------------------------------
-- Table: `blog`
-- --------------------------------------------------------
UPDATE `blog` SET `title_en` = IF(TRIM(COALESCE(`title_en`, '')) = '', 'ELECTRICAL CONTROL & PROGRAMMING', `title_en`), `description_en` = IF(TRIM(COALESCE(`description_en`, '')) = '', 'Professional industrial machine control design and programming across PLC, Servo Motor, Microcontroller, PC Control, HMI, Robotics, and Hard-wired relay circuits.', `description_en`) WHERE `id` = 1;
UPDATE `blog` SET `title_en` = IF(TRIM(COALESCE(`title_en`, '')) = '', 'Battery-Powered Electric Towing Car', `title_en`), `description_en` = IF(TRIM(COALESCE(`description_en`, '')) = '', 'Custom battery-driven electric towing cart engineered by Duck Riders Development Co., Ltd. alongside industrial automation machines, PLC/Servo/Inverter control cabinets, IoT panels, and factory electrical wiring.', `description_en`) WHERE `id` = 2;
UPDATE `blog` SET `title_en` = IF(TRIM(COALESCE(`title_en`, '')) = '', 'Inside FUJIMAC Air Pumps (Made in Japan): Working Principle, Benefits & Maintenance', `title_en`), `description_en` = IF(TRIM(COALESCE(`description_en`, '')) = '', 'Complete engineering guide to FUJIMAC Electromagnetic Linear Diaphragm Air Pumps—working principle, energy efficiency, model sizing for aquaculture & wastewater, and basic maintenance by DRD engineers.', `description_en`) WHERE `id` = 9;
UPDATE `blog` SET `title_en` = IF(TRIM(COALESCE(`title_en`, '')) = '', 'BODY MARKING MACHINE – EP.1: Dot Matrix Marking with Vision Inspection & Data Logging', `title_en`), `description_en` = IF(TRIM(COALESCE(`description_en`, '')) = '', 'Engineering case study on designing a custom Body Marking Machine for 5-field metal dot-matrix marking integrated with Vision Inspection and Data Logging for full product traceability.', `description_en`) WHERE `id` = 10;
UPDATE `blog` SET `title_en` = IF(TRIM(COALESCE(`title_en`, '')) = '', 'MELSEC iQ-R Series PLC Training Kit for Basic, Advanced Analog I/O & Sink/Source', `title_en`), `description_en` = IF(TRIM(COALESCE(`description_en`, '')) = '', 'Custom MELSEC iQ-R Series PLC Training Kit built by DRD engineers for Mitsubishi FA training—covering Ladder Basics through Advanced Analog I/O and Sink/Source Digital I/O.', `description_en`) WHERE `id` = 11;
UPDATE `blog` SET `title_en` = IF(TRIM(COALESCE(`title_en`, '')) = '', 'RETURN TANK – CNC Coolant Circulation System with PLC Control Panel', `title_en`), `description_en` = IF(TRIM(COALESCE(`description_en`, '')) = '', 'Machine assembly, electrical panel wiring, and PLC programming for a dual 750W alternating coolant Return Tank system with level sensors for large CNC machines.', `description_en`) WHERE `id` = 12;
UPDATE `blog` SET `title_en` = IF(TRIM(COALESCE(`title_en`, '')) = '', 'OVERHAUL LEAK TEST MACHINE – EP.1', `title_en`), `description_en` = IF(TRIM(COALESCE(`description_en`, '')) = '', 'Overhaul project for a 0–35 Bar pneumatic underwater leak-test machine featuring 6 newly engineered interchangeable workpiece jigs supporting 2 product models.', `description_en`) WHERE `id` = 13;
UPDATE `blog` SET `title_en` = IF(TRIM(COALESCE(`title_en`, '')) = '', 'Q-Lock Element Pin & Mobile Cobot Automation Concept', `title_en`), `description_en` = IF(TRIM(COALESCE(`description_en`, '')) = '', 'Applying Pneumatic Single-Action Q-Lock Element Pins with Mobile Cobot Bases for rapid relocation, repeatable positioning, and safe locking in modern factories.', `description_en`) WHERE `id` = 14;
UPDATE `blog` SET `title_en` = IF(TRIM(COALESCE(`title_en`, '')) = '', 'TOYO Robotics Electric Actuator Selection Guide: GTH vs ETH vs Rod Type vs ETB', `title_en`), `description_en` = IF(TRIM(COALESCE(`description_en`, '')) = '', 'Side-by-side comparison and selection guide for TOYO Robotics Electric Actuators—GTH, ETH, ETB, Rod Type, CGTH, and CHG2 Electric Gripper—with specs and DRD engineering tips.', `description_en`) WHERE `id` = 15;
UPDATE `blog` SET `title_en` = IF(TRIM(COALESCE(`title_en`, '')) = '', 'BODY MARKING MACHINE – EP.2: Frame Assembly & Control Panel Wiring', `title_en`), `description_en` = IF(TRIM(COALESCE(`description_en`, '')) = '', 'Build progress on Body Marking Machine EP.2—moving from 3D CAD into structural frame assembly and Control Panel electrical wiring prior to commissioning.', `description_en`), `content_en` = IF(TRIM(COALESCE(`content_en`, '')) = '', '<div class="blog-knowledge-article">
  <p>
    Continuing from <a href="/blog/10"><strong>BODY MARKING MACHINE &ndash; EP.1</strong></a>, where the engineering team at <strong>Duck Riders Development Co., Ltd. (DRD)</strong> presented the customer&rsquo;s requirements for a custom <strong>Dot Matrix Marking</strong> machine for metal workpieces&mdash;complete with a <strong>Vision Inspection</strong> camera system and database logging for future <strong>Product Traceability</strong>.
  </p>
  <p>
    In <strong>EP.2</strong>, the DRD team has moved into hands-on fabrication and assembly in the workshop, focusing on two key milestones:
  </p>

  <h3 class="mt-4 mb-3">1. Machine Frame Assembly</h3>
  <p>
    Our engineers have begun assembling the main machine structure according to the approved engineering drawings&mdash;including the aluminum extrusion profile frame, protective panels, and safety doors&mdash;while preparing mounting positions for key components and the operator control bezel (cutouts for the HMI touchscreen and pushbuttons) to suit the machine&rsquo;s operating sequence and shop-floor ergonomics.
  </p>

  <h3 class="mt-4 mb-3">2. Electrical &amp; Control Panel Wiring</h3>
  <p>
    Another critical part of this stage is assembling and systematically wiring the <strong>Control Panel</strong>. This prepares the power distribution and control signal connections for all devices inside the machine, ensuring stable operation and compliance with industrial safety standards.
  </p>

  <h3 class="mt-4 mb-3">3. Next Steps: Component Installation &amp; Integration Testing</h3>
  <p>
    From 3D CAD models on screen, the <strong>BODY MARKING MACHINE</strong> is now taking physical shape. In the next phase, our engineering team will install the primary hardware, run functional tests, and fine-tune the marking head, vision inspection camera, and control system so they operate together seamlessly to meet the customer&rsquo;s requirements.
  </p>

  <h3 class="mt-4 mb-3">4. DRD Industrial Automation &amp; Engineering Services</h3>
  <ul>
    <li>Custom industrial automation machine design and manufacturing for factories</li>
    <li>Control system architecture, control cabinet design, and industrial wiring</li>
    <li>Precision mechanical assembly to engineering drawings</li>
    <li>SCADA and IoT monitoring panel design and fabrication</li>
    <li>PLC, Servo, and Inverter control panel design and manufacturing</li>
    <li>On-site machine electrical installation and power cabinet setup</li>
  </ul>

  <hr class="my-4">

  <p>
    <strong>Interested in learning more or consulting on custom automation machine design?</strong><br>
    Duck Riders Development Co., Ltd. (DRD)<br>
    Tel. 02-103-4404 or 082-554-1269 (Khun Apichai)<br>
    Line: @duckriders<br>
    E-mail: <a href="mailto:center@duckriders.co.th">center@duckriders.co.th</a><br>
    Website: <a href="https://www.duckriders.co.th" target="_blank" rel="noopener noreferrer">www.duckriders.co.th</a><br>
    Facebook: <a href="https://www.facebook.com/DuckRiders" target="_blank" rel="noopener noreferrer">facebook.com/DuckRiders</a> |
    <a href="https://www.facebook.com/PLCTrainingKit" target="_blank" rel="noopener noreferrer">facebook.com/PLCTrainingKit</a>
  </p>
  <p class="text-muted">
    <em>Content and photos adapted from: <a href="https://www.facebook.com/share/p/1CZZwJzrtE/" target="_blank" rel="noopener noreferrer">BODY MARKING MACHINE &ndash; EP.2 post on Automation Machine (DuckRiders)</a></em>
  </p>
</div>', `content_en`) WHERE `id` = 16;

COMMIT;
