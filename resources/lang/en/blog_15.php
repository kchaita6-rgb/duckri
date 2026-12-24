<?php
/**
 * ไฟล์ภาษาอังกฤษ (EN) สำหรับบทความคู่มือ ID 15: การเลือก TOYO Robotics Electric Actuator
 * เปรียบเทียบคุณสมบัติระหว่างซีรีส์ GTH, ETH, Rod Type และ ETB เพื่อช่วยวิศวกรเลือกใช้งาน
 */

return [
    'title' => 'TOYO Robotics Electric Actuator Selection Guide: GTH vs ETH vs Rod Type vs ETB',
    'subtitle' => 'Deep dive into the differences across TOYO Robotics electric actuator series and how to select the right axis for factory automation machines.',
    'date' => '4 December 2026',
    'hero_alt' => 'TOYO Robotics Electric Actuator GTH Series',
    'lead' => 'Across modern automated production lines, factories are increasingly migrating from pneumatic cylinders to <strong>TOYO Robotics Electric Actuators</strong> because they deliver micron-level positioning, programmable speed and force control, lower compressed air energy waste, and lower lifetime cost. In this engineering guide by <strong>Duck Riders Development (DRD)</strong>, we summarize how to select the right series for your machine.',
    'sec1_title' => '1. Why Factories Upgrade from Pneumatic Cylinders to Electric Actuators',
    'sec1_items' => [
        '<strong>Multi-Point Positioning:</strong> Pneumatic cylinders only stop at two end strokes, whereas electric actuators stop accurately at any programmed intermediate coordinate.',
        '<strong>High Repeatability:</strong> TOYO ball-screw series achieve repeatability as tight as ±0.005 mm.',
        '<strong>Programmable Speed &amp; Force Profiles:</strong> Smooth Accel/Decel profiles prevent impact shock on fragile components.',
        '<strong>Lower Long-Term Energy Cost:</strong> Eliminates continuous compressed-air generation losses and pneumatic seal leaks.',
    ],
    'sec2_title' => '2. TOYO Robotics Actuator Series Comparison',
    'sec2_desc' => 'TOYO Robotics structures its core product families by drive mechanism and chassis rigidity—covering everything from delicate Pick & Place to heavy press-fitting and high-speed gantry transfer:',
    'th_series' => 'Series',
    'th_drive' => 'Drive Mechanism',
    'th_acc' => 'Repeatability',
    'th_feat' => 'Key Advantage',
    'th_use' => 'Best Suited For',
    'th_view' => 'Product',
    'btn_spec' => 'View Specs',
    'compare' => [
        ['id' => 49, 'series' => 'GTH Series', 'drive' => 'Ball Screw (Clean/Rigid)', 'acc' => '±0.005 mm', 'feature' => 'Ultra-rigid chassis handling high moments and heavy payloads', 'use' => 'Heavy assembly, pressing, high-precision positioning'],
        ['id' => 50, 'series' => 'ETH Series', 'drive' => 'Ball Screw (Standard)', 'acc' => '±0.01 mm', 'feature' => 'Cost-effective industrial standard with easy maintenance', 'use' => 'General positioning, Pick & Place, factory transfer'],
        ['id' => 51, 'series' => 'Rod Type Actuator (Electric Piston)', 'drive' => 'Ball Screw (Electric Cylinder)', 'acc' => '±0.01 mm', 'feature' => 'Compact piston rod body (Y43–Y65), 50–700 mm stroke, up to 110 kg horizontal load', 'use' => 'Direct pneumatic cylinder replacement, pushing, pressing'],
        ['id' => 52, 'series' => 'ETB Series', 'drive' => 'Belt Drive', 'acc' => '±0.04 mm', 'feature' => 'Ultra-fast speed up to 5,000 mm/s with extra-long stroke lengths', 'use' => 'Long-travel transfer requiring fast cycle times'],
        ['id' => 53, 'series' => 'CGTH Series', 'drive' => 'Ball Screw + Motor Built-in', 'acc' => '±0.005 mm', 'feature' => 'Integrated motor & driver saves cabinet footprint and wiring', 'use' => 'Space-constrained machines, cleanrooms, electronics assembly'],
        ['id' => 54, 'series' => 'CHG2 Series', 'drive' => 'Electric Gripper', 'acc' => '±0.05 mm', 'feature' => 'Programmable gripping force & speed in a lightweight 0.35 kg body', 'use' => 'Flexible multi-part gripping at a single cobot/robot station'],
    ],
    'sec3_title' => '3. How to Select the Right TOYO Actuator in 4 Steps',
    'sec3_items' => [
        '<strong>Define Payload Weight &amp; Mounting Orientation:</strong> Specify horizontal vs. vertical Z-axis mounting so torque limits and electromagnetic holding brakes are sized safely.',
        '<strong>Determine Stroke Length &amp; Cycle Speed:</strong> For long strokes and ultra-high speeds, choose <a href="/product/52"><strong>ETB Series (Belt Drive)</strong></a>; for high precision and thrust, select <a href="/product/49"><strong>GTH Series</strong></a> or <a href="/product/50"><strong>ETH Series</strong></a>.',
        '<strong>Check Footprint &amp; Wiring Constraints:</strong> Where panel space is tight, pick <a href="/product/53"><strong>CGTH Series</strong></a> with integrated motor &amp; closed-loop driver.',
        '<strong>Retrofit Existing Pneumatic Cylinders:</strong> Choose <a href="/product/51"><strong>Rod Type Actuator</strong></a> for drop-in electric cylinder upgrades with controlled force and stroke.',
    ],
    'sec4_title' => '4. Engineering Sizing, Consulting &amp; Supply by DRD',
    'sec4_sub' => 'DRD engineering teams provide full mechanical &amp; servo sizing (Payload, Speed, Lead, Motor) tailored to your automation machine.',
    'sec4_items' => [
        'Authorized TOYO Robotics supply with official catalogs &amp; 3D CAD files',
        'Engineering sizing for Ball Screw, Belt Drive &amp; Electric Grippers',
        'Motor adapter support for Mitsubishi, Panasonic, Yaskawa, Delta &amp; Omron',
        'Turnkey custom automation machine design &amp; manufacturing',
    ],
    'faq_title' => '5. Frequently Asked Questions About Electric Actuators (FAQ)',
    'faq_sub' => 'Common engineering questions when upgrading from pneumatic cylinders to TOYO Robotics Electric Actuators.',
    'faqs' => [
        [
            'q' => 'What is an Electric Actuator and how does it differ from a pneumatic cylinder?',
            'a' => 'An Electric Actuator converts electric motor rotation into linear motion using a ball screw or belt drive. Unlike pneumatic cylinders that only stop at end strokes and lose energy through air leaks, electric actuators support multi-point positioning (±0.005 to ±0.04 mm repeatability) with programmable speed and force control.',
        ],
        [
            'q' => 'How do I choose between TOYO GTH, ETH, and ETB Series?',
            'a' => 'Choose GTH Series for high rigidity, heavy moment loads, and ±0.005 mm repeatability; ETH Series for cost-effective general Pick & Place automation; and ETB Series (Belt Drive) for long-stroke transfer at speeds up to 5,000 mm/s.',
        ],
        [
            'q' => 'Which TOYO model can directly replace an existing pneumatic air cylinder?',
            'a' => 'The TOYO Rod Type Actuator (Electric Piston Cylinder) Y43, Y50, Y62, and Y65 series offers 50–700 mm strokes, 40–110 kg max horizontal payload, and ±0.01 mm repeatability—ideal for retrofitting pneumatic cylinders with precise force and position control.',
        ],
        [
            'q' => 'Can TOYO Electric Actuators work with third-party servo motors?',
            'a' => 'Yes. Motor flanges support leading brands including Mitsubishi, Panasonic, Yaskawa, Delta, and Omron. For tighter footprints and simpler wiring, CGTH Series comes with an integrated motor and driver.',
        ],
        [
            'q' => 'How can I request catalogs, 3D CAD files, or free sizing from DRD?',
            'a' => 'Share your payload weight, horizontal/vertical mounting orientation, stroke length, and target cycle time with Duck Riders (DRD) via our Quote Request page, phone Office: 02-103-4404 / Sales: 090-908-9678, or Line: @duckriders (090-908-9678) for free engineering sizing and official documentation.',
        ],
    ],
    'flow_aria' => 'DRD TOYO Robotics Engineering Process',
    'cta_label' => 'Browse All TOYO Robotics Products / Request Quote',
    'timeline' => [
        ['id' => 'sec-1', 'label' => '1. Electric Advantages'],
        ['id' => 'sec-2', 'label' => '2. Series Comparison'],
        ['id' => 'sec-3', 'label' => '3. 4-Step Selection'],
        ['id' => 'sec-4', 'label' => '4. DRD Services'],
        ['id' => 'sec-faq', 'label' => '5. FAQ'],
    ],
];
