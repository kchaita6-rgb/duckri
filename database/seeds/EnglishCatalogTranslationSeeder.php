<?php

/*
|--------------------------------------------------------------------------
| Seeder: เติมคำแปลภาษาอังกฤษ (*_en) ให้แคตตาล็อก สินค้า โซลูชัน และบทความ
|--------------------------------------------------------------------------
| ทำงานแบบ Idempotent ผ่าน updateIfEmpty() คือจะเติมเฉพาะฟิลด์ *_en ที่ยังว่าง/เป็น null เท่านั้น
| เพื่อไม่ให้ไปเขียนทับคำแปลที่ทีมงานแก้ไขไว้เองในระบบหลังบ้าน
| หมายเหตุ: ต้องรัน migration 2026_12_09_000001_add_english_columns_to_catalog_tables ก่อน
*/

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class EnglishCatalogTranslationSeeder extends Seeder
{
    /**
     * Populate English translations for existing Thai catalog, solution, and blog rows.
     * Idempotent: only fills empty/null *_en fields so manual backend edits are preserved.
     *
     * @return void
     */
    public function run()
    {
        $this->seedCategories();
        $this->seedBrands();
        $this->seedSolutions();
        $this->seedProducts();
        $this->seedBlogs();
    }

    protected function updateIfEmpty(string $table, $id, array $values): void
    {
        if (!Schema::hasTable($table)) {
            return;
        }
        $row = DB::table($table)->where('id', $id)->first();
        if (!$row) {
            return;
        }
        $updates = [];
        foreach ($values as $col => $val) {
            if (!Schema::hasColumn($table, $col)) {
                continue;
            }
            $current = isset($row->{$col}) ? trim((string) $row->{$col}) : '';
            if ($current === '' && trim((string) $val) !== '') {
                $updates[$col] = $val;
            }
        }
        if (!empty($updates)) {
            DB::table($table)->where('id', $id)->update($updates);
        }
    }

    protected function seedCategories(): void
    {
        $categories = [
            19 => 'Pneumatics',
            20 => 'CNC Accessories',
            21 => 'Tool Grinders',
            22 => 'Measuring Instruments',
            23 => 'Machining Tools',
            29 => 'Others',
            37 => 'Drill Bits',
            38 => 'Turning Tool Holders',
            39 => 'Carbide Inserts',
            40 => 'Milling Tool Holders',
            41 => 'End Mills',
            42 => 'Taps',
            43 => 'Face Mills & Cutters',
            44 => 'Grooving / Cut-off / Threading',
            45 => 'Reamers',
            46 => 'Chamfering & Boring Tools',
            47 => 'Center Drills',
            48 => 'Saw Blades',
            49 => 'Grinding Wheels',
            80 => 'Others',
            84 => 'Others',
        ];

        foreach ($categories as $id => $nameEn) {
            $this->updateIfEmpty('product_category', $id, ['name_en' => $nameEn]);
        }
    }

    protected function seedBrands(): void
    {
        $this->updateIfEmpty('product_brand', 50, ['name_en' => 'Others']);
    }

    protected function seedSolutions(): void
    {
        $solutions = [
            1 => [
                'name_en' => 'AUTO BRAZING',
                'about_en' => 'Automated brazing machine with precision Oxygen/Nitrogen gas mixing via HMI, Servo Motor positioning control, and temperature monitoring for automated filler-wire feeding.',
            ],
            2 => [
                'name_en' => 'MINI MODULE SYSTEM TRAINING KIT',
                'about_en' => 'Industrial automation training kit for practicing PLC programming to control pneumatic cylinders, DC motors, indicator lamps, buzzers, and industrial I/O.',
            ],
            3 => [
                'name_en' => 'SMART MODULE SYSTEM TRAINING KIT',
                'about_en' => 'Smart automation and remote-control training kit for practicing PLC programming with pneumatic cylinders, DC motors, indicator lamps, buzzers, and IoT remote operation.',
            ],
            4 => [
                'name_en' => 'ROBOT / COBOT STAND',
                'about_en' => 'Heavy-duty industrial Robot & Cobot stand with height and multi-angle adjustment, stable steel base, and lockable smooth-rolling casters—ready to deploy.',
            ],
            5 => [
                'name_en' => 'AUTO BRAZING 3 WAY',
                'about_en' => '3-way simultaneous automated brazing machine with precision Oxygen/Nitrogen gas control via HMI and Servo Motor positioning.',
            ],
        ];

        foreach ($solutions as $id => $vals) {
            $this->updateIfEmpty('solution', $id, $vals);
        }
    }

    protected function seedProducts(): void
    {
        $products = [
            3 => [
                'about_en' => 'Industrial factory tools and high-power ignition equipment',
            ],
            5 => [
                'about_en' => 'Professional industrial crimping hand tool engineered for precision wire termination.',
            ],
            40 => [
                'name_en' => 'FujiMAC 40RⅡ',
                'about_en' => 'High-efficiency Made-in-Japan diaphragm air pump designed for continuous operation. Ultra-quiet 32 dB, energy-saving 27W, 40 L/min airflow.',
            ],
            41 => [
                'name_en' => 'FujiMAC 60RⅡ',
                'about_en' => 'Made-in-Japan FujiMAC MAC60RII diaphragm air pump with 60 L/min airflow, 15 kPa rated pressure, 35 W power consumption, and 35 dB quiet operation.',
            ],
            42 => [
                'name_en' => 'FujiMAC 80RⅡ',
                'about_en' => 'Made-in-Japan FujiMAC MAC80RII diaphragm air pump with 80 L/min airflow, 15 kPa rated pressure, 49 W power consumption, and 36 dB quiet operation.',
            ],
            43 => [
                'name_en' => 'FujiMAC 100RⅡ',
                'about_en' => 'Made-in-Japan FujiMAC MAC100RII diaphragm air pump with 100 L/min airflow, 18 kPa rated pressure, 68 W power consumption, and 39 dB quiet operation.',
            ],
            44 => [
                'name_en' => 'FujiMAC 120RⅡ',
                'about_en' => 'Made-in-Japan FujiMAC MAC120RII diaphragm air pump with 120 L/min airflow, 18 kPa rated pressure, 86 W power consumption, and 39 dB quiet operation.',
            ],
            45 => [
                'name_en' => 'FujiMAC 150RⅡ',
                'about_en' => 'Made-in-Japan FujiMAC MAC150RII diaphragm air pump with 150 L/min airflow, 20 kPa rated pressure, 100 W power consumption, and 41 dB quiet operation.',
            ],
            46 => [
                'name_en' => 'FujiMAC 200RⅡ',
                'about_en' => 'Made-in-Japan FujiMAC MAC200RII diaphragm air pump with 200 L/min airflow, 20 kPa rated pressure, 140 W power consumption, and 43 dB quiet operation.',
            ],
            47 => [
                'name_en' => 'FujiMAC 250RⅡ',
                'about_en' => 'Made-in-Japan FujiMAC MAC250RII diaphragm air pump with 250 L/min airflow, 20 kPa rated pressure, 186 W power consumption, and 48 dB operation.',
            ],
            48 => [
                'name_en' => 'FujiMAC 300RⅡ',
                'about_en' => 'Made-in-Japan FujiMAC MAC300RII diaphragm air pump with 300 L/min airflow, 20 kPa rated pressure, 250 W power consumption, and 50 dB operation.',
            ],
            49 => [
                'name_en' => 'GTH Series Ball Screw Actuator',
                'about_en' => 'Industrial TOYO GTH Series ball screw linear actuator with ±0.005 mm high repeatability and rigid heavy-duty frame.',
            ],
            50 => [
                'name_en' => 'ETH Series Ball Screw Actuator',
                'about_en' => 'Standard TOYO ETH Series ball screw actuator engineered for reliable assembly and pick-and-place positioning.',
            ],
            51 => [
                'name_en' => 'Rod Type Actuator (Electric Piston Actuator)',
                'about_en' => 'TOYO Rod Type Actuator (Electric Piston Cylinder) Y43–Y65 series with 50–700 mm stroke, up to 110 kg horizontal load, and ±0.01 mm repeatability.',
            ],
            52 => [
                'name_en' => 'ETB Series Belt Drive Actuators',
                'about_en' => 'High-speed, long-stroke TOYO ETB Series belt-driven actuator reaching speeds up to 5,000 mm/s.',
            ],
            53 => [
                'name_en' => 'CGTH Series Motor Integrated Actuators',
                'about_en' => 'Compact TOYO CGTH Series motor-and-driver integrated actuator with closed-loop micron-level positioning.',
            ],
            54 => [
                'name_en' => 'CHG2 Series Electric Gripper',
                'about_en' => 'High-speed TOYO CHG2 Series electric gripper with programmable gripping force, compact body, and ±0.05 mm repeatability.',
            ],
        ];

        foreach ($products as $id => $vals) {
            $this->updateIfEmpty('product', $id, $vals);
        }
    }

    protected function seedBlogs(): void
    {
        $blogs = [
            1 => [
                'title_en' => 'ELECTRICAL CONTROL & PROGRAMMING',
                'description_en' => 'Professional industrial machine control design and programming across PLC, Servo Motor, Microcontroller, PC Control, HMI, Robotics, and Hard-wired relay circuits.',
            ],
            2 => [
                'title_en' => 'Battery-Powered Electric Towing Car',
                'description_en' => 'Custom battery-driven electric towing cart engineered by Duck Riders Development Co., Ltd. alongside industrial automation machines, PLC/Servo/Inverter control cabinets, IoT panels, and factory electrical wiring.',
            ],
            9 => [
                'title_en' => 'Inside FUJIMAC Air Pumps (Made in Japan): Working Principle, Benefits & Maintenance',
                'description_en' => 'Complete engineering guide to FUJIMAC Electromagnetic Linear Diaphragm Air Pumps—working principle, energy efficiency, model sizing for aquaculture & wastewater, and basic maintenance by DRD engineers.',
            ],
            10 => [
                'title_en' => 'BODY MARKING MACHINE – EP.1: Dot Matrix Marking with Vision Inspection & Data Logging',
                'description_en' => 'Engineering case study on designing a custom Body Marking Machine for 5-field metal dot-matrix marking integrated with Vision Inspection and Data Logging for full product traceability.',
            ],
            11 => [
                'title_en' => 'MELSEC iQ-R Series PLC Training Kit for Basic, Advanced Analog I/O & Sink/Source',
                'description_en' => 'Custom MELSEC iQ-R Series PLC Training Kit built by DRD engineers for Mitsubishi FA training—covering Ladder Basics through Advanced Analog I/O and Sink/Source Digital I/O.',
            ],
            12 => [
                'title_en' => 'RETURN TANK – CNC Coolant Circulation System with PLC Control Panel',
                'description_en' => 'Machine assembly, electrical panel wiring, and PLC programming for a dual 750W alternating coolant Return Tank system with level sensors for large CNC machines.',
            ],
            13 => [
                'title_en' => 'OVERHAUL LEAK TEST MACHINE – EP.1',
                'description_en' => 'Overhaul project for a 0–35 Bar pneumatic underwater leak-test machine featuring 6 newly engineered interchangeable workpiece jigs supporting 2 product models.',
            ],
            14 => [
                'title_en' => 'Q-Lock Element Pin & Mobile Cobot Automation Concept',
                'description_en' => 'Applying Pneumatic Single-Action Q-Lock Element Pins with Mobile Cobot Bases for rapid relocation, repeatable positioning, and safe locking in modern factories.',
            ],
            15 => [
                'title_en' => 'TOYO Robotics Electric Actuator Selection Guide: GTH vs ETH vs Rod Type vs ETB',
                'description_en' => 'Side-by-side comparison and selection guide for TOYO Robotics Electric Actuators—GTH, ETH, ETB, Rod Type, CGTH, and CHG2 Electric Gripper—with specs and DRD engineering tips.',
            ],
            16 => [
                'title_en' => 'BODY MARKING MACHINE – EP.2: Frame Assembly & Control Panel Wiring',
                'description_en' => 'Build progress on Body Marking Machine EP.2—moving from 3D CAD into structural frame assembly and Control Panel electrical wiring prior to commissioning.',
                'content_en' => '<div class="blog-knowledge-article">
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
</div>',
            ],
        ];

        foreach ($blogs as $id => $vals) {
            $this->updateIfEmpty('blog', $id, $vals);
        }
    }
}
