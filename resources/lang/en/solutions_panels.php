<?php
/**
 * ไฟล์ภาษาอังกฤษ (EN) สำหรับแท็บรายละเอียดบริการครบวงจร 6 ด้านบนหน้าโซลูชัน/บริการ
 * เก็บหัวข้อแท็บ (tabs) และเนื้อหาแต่ละด้าน (p1–p6) พร้อมข้อความปุ่มกระตุ้นการติดต่อ (CTA)
 */

return [
    'subtitle_line2' => '6 Complete Engineering Pillars — from 3D CAD concept to turnkey production machines, electrical control systems, and precision machined components tailored to your factory.',
    'tabs' => [
        ['id' => 'srv1', 'num' => '01', 'title' => 'Custom Automation Machines', 'en' => 'Automation Machine Design & Manufacturing'],
        ['id' => 'srv2', 'num' => '02', 'title' => 'Automation Training Kits', 'en' => 'Automation Training Kits & Demo Systems'],
        ['id' => 'srv3', 'num' => '03', 'title' => 'Electrical, MCC & SCADA Systems', 'en' => 'Electrical Systems, MCC & SCADA Center'],
        ['id' => 'srv4', 'num' => '04', 'title' => 'Build-to-Print Machine Assembly', 'en' => 'Precision Machine Assembly (2D/3D)'],
        ['id' => 'srv5', 'num' => '05', 'title' => 'Precision CNC Parts Manufacturing', 'en' => 'Precision Parts Manufacturing (2D/3D)'],
        ['id' => 'srv6', 'num' => '06', 'title' => 'Specialized CNC Tooling', 'en' => 'Specialized CNC Tooling (DRD Puller)'],
    ],
    'p1' => [
        'head_span' => '1. Design & Build',
        'head_rest' => ' Custom Automation Machines',
        'head_desc' => 'Engineered to boost throughput, eliminate operator hazards, and deliver consistent industrial precision across your production line.',
        'industries' => [
            'Air Conditioning Manufacturing',
            'Automotive Components',
            'Wire & Cable Industry',
            'Battery Manufacturing',
            'Stainless Steel Pipes & Fittings',
            'Machinery & Robotics Distributors',
            'Universities & Technical Institutes',
        ],
        'op_videos' => 'Actual Operation Videos',
        'machines' => [
            'm1' => [
                'th' => 'CNC Pipe Bender Machine',
                'en' => 'Servo Tube Bending System',
                'specs' => [
                    '<strong>Servo Drive System:</strong> Multi-axis servo motors bend steel, aluminum, and copper pipes accurately to custom profiles.',
                    '<strong>Intuitive HMI:</strong> Enter target angles and feed lengths directly—no manual trigonometric conversion needed.',
                    '<strong>Left & Right Models:</strong> Available in both left-hand and right-hand bending configurations.',
                    '<strong>Factory Safety & Yield:</strong> Built to international safety standards to reduce setup scrap and cycle time.',
                ],
            ],
            'm2' => [
                'th' => 'Auto Gas Brazing Machine',
                'en' => 'Digital Mass Flow Brazing',
                'specs' => [
                    '<strong>Precision Gas Control:</strong> Automated Digital Mass Flow mixing with built-in leak protection and flame stability.',
                    '<strong>4-Gas Compatibility:</strong> Supports LPG, Ethylene, Oxygen, and Nitrogen manifolds.',
                    '<strong>Supported Materials:</strong> Consistent automated brazing for copper and steel assemblies.',
                    '<strong>Tailored Workflow:</strong> Custom rotary indexing and torch fixtures engineered for your part geometry.',
                ],
                'cta' => 'View Standard Specs (AUTO BRAZING) & Request Quote',
                'v1_cap' => 'Auto Gas Brazing Machine — Rotary Indexing Table',
                'v2_cap' => 'Auto Gas Brazing Machine — Automated Torch Sequence',
            ],
            'm3' => [
                'th' => 'Auto 3-Channel Gas Brazing',
                'en' => 'High-Throughput Rotary Table',
                'specs' => [
                    '<strong>Higher Output:</strong> Three simultaneous brazing channels on an automated rotary indexing table.',
                    '<strong>PLC & HMI Control:</strong> Independently tunable cycle timing and thermal profiles per station.',
                    '<strong>Safety Enclosures:</strong> Equipped with protective shielding, exhaust hood, and emergency gas shut-off.',
                ],
                'cta' => 'View Standard Specs (AUTO BRAZING 3 WAY) & Request Quote',
            ],
            'm4' => [
                'th' => 'Auto L-Bending Machine',
                'en' => 'Automated Coil Forming',
                'specs' => [
                    '<strong>Servo Bending Drive:</strong> High-torque servo motion ensures consistent coil bend angles.',
                    '<strong>Motorized Quick Changeover:</strong> Automatically adjusts coil size presets to minimize manual retooling.',
                    '<strong>Repeatable Quality:</strong> Industrial perimeter guarding reduces waste and boosts operator safety.',
                ],
            ],
            'm5' => [
                'th' => 'Auto Carton Forming Machine',
                'en' => 'Automated Case Erector',
                'specs' => [
                    '<strong>Automated Carton Erection:</strong> Vacuum pick and corrugated box folding for end-of-line packaging.',
                    '<strong>Lower Labor Intensity:</strong> Continuous steady cycle output reduces manual packing errors.',
                    '<strong>Full Safety Interlocks:</strong> Safety area sensors and interlocked access doors around the machine.',
                ],
            ],
            'm6' => [
                'th' => 'Free Flow Conveyor',
                'en' => 'Chain Pallet Transfer Line',
                'specs' => [
                    '<strong>Hybrid Line Integration:</strong> Moves workpieces smoothly across automated stations and manual assembly cells.',
                    '<strong>Full Traceability:</strong> Integrated barcode/RFID pallet tracking logs every production step.',
                    '<strong>Custom Floor Layout:</strong> Modular conveyor dimensions and lift stations tailored to your plant layout.',
                ],
            ],
            'm7' => [
                'th' => 'Body Transfer Line',
                'en' => 'Automated Conveyance & Assembly',
                'specs' => [
                    '<strong>Precision Pick & Place:</strong> Automated clamping and servo-driven transfer between assembly stages.',
                    '<strong>Production Data Logging:</strong> Captures cycle quality metrics for traceable batch records.',
                    '<strong>24/7 Line Reliability:</strong> Heavy-duty frame engineered for continuous shift operation.',
                ],
                'v1_cap' => 'Body Transfer Line — Clamping & Assembly Station',
                'v2_cap' => 'Body Transfer Line — Continuous Transfer Conveyor',
            ],
            'm8' => [
                'th' => 'Pressure Leak Test Machine',
                'en' => 'Automated Submersion Testing',
                'specs' => [
                    '<strong>Automated Tank Immersion:</strong> Eliminates missed micro-leaks during underwater pressurization tests.',
                    '<strong>Fine Pressure Control:</strong> Programmable test pressure from 0–54 bar, decay thresholds, and bath temperature.',
                    '<strong>Zero Operator Guesswork:</strong> Replaces manual inspection fatigue with repeatable pass/fail logging.',
                ],
            ],
            'm9' => [
                'th' => 'Auto Tapping Machine',
                'en' => 'Parts Feeder + Automated Tapping',
                'specs' => [
                    '<strong>Continuous Bowl Feeding:</strong> Integrated parts feeder orients workpieces directly into the tapping head.',
                    '<strong>Touchscreen HMI Control:</strong> Adjust cycle counts and monitor output status from the operator panel.',
                    '<strong>Consistent Thread Quality:</strong> Cuts cycle time and eliminates repetitive manual strain.',
                ],
            ],
            'm10' => [
                'th' => 'Auto Pipe Feeder Machine',
                'en' => 'Servo Length & Angle Feeding',
                'specs' => [
                    '<strong>Servo Positioning:</strong> Controls linear pipe feed length and rotational index angle with high accuracy.',
                    '<strong>Line Synchronization:</strong> Connects seamlessly upstream of pipe benders and end-forming machines.',
                    '<strong>Higher Throughput:</strong> Safe, unattended feeding cuts cycle time and material waste.',
                ],
            ],
        ],
    ],
    'p2' => [
        'head_span' => '2. Design & Build',
        'head_rest' => ' Automation Training Kits',
        'head_desc' => 'Custom-built OEM educational training benches for universities and portable industrial demonstration kits.',
        'k1_title' => 'PLC Programming Training Kit',
        'k1_specs' => [
            'Supports both foundational and advanced industrial PLC programming curricula',
            'Complete Digital Input / Digital Output / Analog Input / Analog Output I/O panels',
            'Compact, rugged, portable chassis with built-in electrical safety protection',
        ],
        'k2_title' => '2-Axis / 3-Axis Servo Training Kit',
        'k2_specs' => [
            'Pairs seamlessly with PLC trainers for multi-axis motion control and interpolation practice',
            'Portable, reinforced enclosure built for classroom instruction and field sales demos',
            'Ideal interactive demonstrator for industrial automation hardware and controllers',
        ],
        'k3_title' => 'Industrial Production & Warehouse Training Kit',
        'k3_specs' => [
            'Simulates complete factory workflows: Production, Air Washing, Camera Inspection, Sorting, and Warehouse storage',
            'Integrates PLC logic, multi-axis servo motion, robotic pick-and-place, and conveyor control',
        ],
        'k3_video' => 'Demonstration Video: Automated Production & Warehouse Training System',
        'k4_title' => 'Automated Hydroponic Farm',
        'k4_specs' => [
            'End-to-end agritech automation featuring a robotic seedling transplant cell (Robot Pick & Place)',
            'Automated growing-channel conveyor, wash station, and harvest handling system',
        ],
        'kit_banner' => '<strong class="text-dark">Standard Training Kits Ready to Order:</strong> View technical specs and request an academic or corporate quote.',
    ],
    'p3' => [
        'head_span' => '3. Design & Build',
        'head_rest' => ' Electrical Systems, MCC & SCADA',
        'head_desc' => 'Industrial power distribution cabinets, neat IEC-compliant panel layout, and centralized factory SCADA supervision.',
        'mcc_title' => 'Motor Control Center (MCC)',
        'mcc_specs' => [
            'Complete electrical schematic design, inner cabinet layout, and wire-ferrule numbering diagrams',
            'Fabrication and site commissioning of large-scale motor control panels for plants and utilities',
        ],
        'scada_title' => 'SCADA Center System',
        'scada_specs' => [
            'Real-time SCADA & HMI operator dashboards for centralized line supervision and OEE tracking',
            'Multi-PLC industrial networking with automated alarm notifications and historical SQL data logging',
        ],
    ],
    'p4' => [
        'head_span' => '4. Machine Assembly',
        'head_rest' => ' to 2D & 3D Drawings',
        'head_desc' => 'Precision mechanical sub-assembly and full-machine integration following your engineering blueprints.',
        'title' => 'Precision Mechanical Assembly to Customer Specifications',
        'specs' => [
            'Contract assembly of custom machinery and precision mechanisms from your 2D drawings and 3D CAD models',
            'Strict parallelism, squareness, and runout alignment verified with dial gauges and calibrated metrology tools',
            'Multi-stage QC inspection by experienced technicians ensuring reliable, on-time commissioning',
        ],
    ],
    'p5' => [
        'head_span' => '5. Precision Parts',
        'head_rest' => ' Manufacturing (2D / 3D)',
        'head_desc' => 'In-house CNC milling and turning of machine components, shafts, jigs, and fixtures to tight tolerances.',
        'title' => 'Custom CNC Part Fabrication from 2D & 3D Drawings',
        'specs' => [
            'CNC milling and turning of replacement parts, precision shafts, lead-screw blocks, and custom fixtures',
            'Supports both rapid low-volume prototypes / spare parts and recurring batch production',
            'Strict dimensional tolerance and surface-finish inspection matched to your engineering prints',
        ],
    ],
    'p6' => [
        'head_span' => '6. Specialized Tooling',
        'head_rest' => ' for CNC Lathes',
        'head_desc' => 'Industrial CNC accessories and automated bar pullers engineered for lights-out machining efficiency.',
        'title' => 'Specialized CNC Lathe Tooling (DRD Puller)',
        'specs' => [
            'Automatic Bar Puller for CNC Turning Centers (DRD Puller)—designed and manufactured in Thailand',
            'Increases CNC automation continuity and reduces manual bar-feeding downtime between cycles',
            'Heavy-duty construction with engineering consultation for turret and chuck compatibility',
        ],
    ],
    'srv_cta_text' => '<strong>Planning a custom automation machine or 2D/3D build-to-print project?</strong> Consult DRD engineers today.',
    'srv_cta_btn1' => 'Request Quote / Send 2D-3D Files',
    'srv_cta_btn2' => 'Chat on Facebook',
    'machinery' => [
        'sub' => 'In-house high-precision CNC machining capacity for custom machine frames, jigs, and replacement parts',
        'filter_all' => 'All (5)',
        'm1_desc' => 'Heavy-duty vertical CNC machining center built for rigid milling of large industrial machine bases and precision plates.',
        'm1_s1' => '• Supports medium-to-large steel & aluminum workpieces',
        'm1_s2' => '• High structural rigidity & tight flatness tolerances',
        'm2_desc' => 'Pair of high-efficiency vertical CNC machining centers dedicated to serial production of standard components and 2D/3D assemblies.',
        'm2_s1' => '• Continuous dual-spindle production capacity',
        'm2_s2' => '• High batch-to-batch dimensional repeatability',
        'm3_desc' => 'Japanese precision CNC turning center engineered for high-concentricity shafts, bushings, rollers, and cylindrical parts.',
        'm3_s1' => '• Tight-tolerance turning for shafts & bearing housings',
        'm3_s2' => '• Machines carbon steel, stainless steel, brass & aluminum',
        'm4_desc' => 'High-speed CNC lathe equipped with an automated NC-BAR feeder for uninterrupted high-volume cylindrical part runs.',
        'm4_s1' => '• Automated bar feeding minimizes cycle idle time',
        'm4_s2' => '• Ideal for repeatable batch and mass production',
        'm5_desc' => 'Versatile Mazatrol-controlled CNC lathe optimized for complex multi-step turning profiles and rapid program changeover.',
        'm5_s1' => '• Fast conversational setup for urgent jobs & prototypes',
        'm5_s2' => '• Smooth surface finish meeting industrial specs',
        'cta_title' => 'Need 2D/3D Custom Part Machining?',
        'cta_desc' => 'Send your CAD drawings to DRD engineers for rapid manufacturing quotation and lead-time estimation.',
        'cta_btn' => 'Inquire / Request Quote',
    ],
];
