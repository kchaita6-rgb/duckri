-- =====================================================================
-- ประเภทไฟล์: Script เพิ่มบทความ (blog id=18: DRD TRACEABILITY SYSTEM – EP.1)
-- วัตถุประสงค์: เพิ่มบทความระบบติดตามสถานะเครื่องจักรและผลผลิตในโรงงานทั้งไทยและอังกฤษ
-- ข้อควรระวัง: ใช้คอลัมน์ *_en ต้องรัน migration 2026_12_09_000001 ให้ผ่านก่อน
-- =====================================================================
-- Full SQL for Blog #18: DRD TRACEABILITY SYSTEM – EP.1
SET NAMES utf8mb4;

INSERT INTO `blog` (`id`, `title`, `description`, `content`, `status`, `created_at`, `updated_at`, `img`, `title_en`, `description_en`, `content_en`, `enable_en`, `canvas_json`, `canvas_json_en`)
VALUES (
  18,
  'DRD TRACEABILITY SYSTEM – EP.1: มองเห็นการผลิต ติดตามสถานะเครื่องจักรและผลผลิตได้ง่ายขึ้น',
  'ทำความรู้จักระบบ DRD Traceability System – EP.1 ที่ช่วยให้โรงงานอุตสาหกรรมมองเห็นภาพรวมการผลิต ติดตามสถานะเครื่องจักร (Production Line Monitoring), เปรียบเทียบผลผลิตกับเป้าหมาย (Production Dashboard) และตรวจสอบข้อมูลย้อนหลังระดับ Serial No. (Production Detail) ได้ในระบบเดียว',
  '<div class="blog-knowledge-article">\n  <p>\n    เคยไหม? ต้องเดินตรวจสอบเครื่องจักรทีละเครื่อง กว่าจะรู้ว่าผลิตได้ตามเป้าหมายหรือไม่ หรือมีเครื่องจักรตัวไหนกำลังหยุดทำงาน เมื่อข้อมูลการผลิตมองเห็นได้ชัดเจน การตัดสินใจก็ทำได้ง่ายขึ้น!\n  </p>\n  <p>\n    <strong>บริษัท ดั๊ค ไรเดอร์ส ดีเวลอปเมนท์ จำกัด (DRD)</strong> ขอแนะนำระบบ <strong>DRD Traceability System</strong> ที่ช่วยให้โรงงานติดตามสถานะเครื่องจักรและตรวจสอบข้อมูลการผลิตผ่านระบบเดียว\n  </p>\n\n  <h3 class="mt-4 mb-3">3 ฟังก์ชันสำคัญที่ช่วยให้การผลิตมองเห็นได้ชัดขึ้น</h3>\n  <ul>\n    <li><strong>1. Production Line Monitoring:</strong> ติดตามสถานะเครื่องจักรและไลน์ผลิต เช่น <code>Auto Run</code>, <code>Idle</code>, <code>Setup</code>, <code>Breakdown</code>, <code>Full</code> และ <code>Offline</code> เพื่อช่วยให้ผู้เกี่ยวข้องทราบสถานะและสังเกตจุดที่ควรตรวจสอบได้สะดวกขึ้น</li>\n    <li><strong>2. Production Dashboard:</strong> เห็นภาพรวมผลผลิตของแต่ละไลน์ ทั้ง <code>Target</code>, <code>Actual</code>, ผลต่างของจำนวนผลิต (<code>Diff</code>), เวลาเดินเครื่อง (<code>Running</code>), เวลา <code>Downtime</code> รวมถึงจำนวนงาน <code>OK</code> และ <code>NG</code> พร้อมตัวชี้วัด <strong>OEE</strong> (Availability, Performance, Quality) ช่วยให้หัวหน้างานติดตามผลผลิตเทียบกับเป้าหมายได้ง่ายขึ้น</li>\n    <li><strong>3. Production Detail:</strong> ตรวจสอบรายละเอียดการผลิตย้อนหลังตามวันที่ เวลา ไลน์ และกะการผลิต พร้อมดูข้อมูลลำดับการผลิต งาน <code>Rework</code> งาน <code>NG</code> และ <code>Serial No.</code> เพื่อช่วยค้นหาข้อมูลที่เกี่ยวข้องกับปัญหาได้สะดวกขึ้น</li>\n  </ul>\n\n  <h3 class="mt-4 mb-3">ประโยชน์ที่โรงงานได้รับ</h3>\n  <ul>\n    <li>ลดเวลาในการตรวจสอบและรวบรวมข้อมูลจากหน้างาน</li>\n    <li>มองเห็นความแตกต่างระหว่างเป้าหมายกับผลผลิตจริงได้ทันที</li>\n    <li>เพิ่มความสะดวกในการค้นหาข้อมูลการผลิตย้อนหลัง (Traceability)</li>\n    <li>สนับสนุนการแก้ไขปัญหาและปรับปรุงประสิทธิภาพจากข้อมูลหน้างานจริง</li>\n  </ul>\n\n  <p>\n    เพราะการเพิ่มประสิทธิภาพการผลิต เริ่มต้นจากการรู้ว่าเกิดอะไรขึ้นในไลน์ผลิตของเรา — <strong>DRD – Engineering Solutions for Your Production</strong>\n  </p>\n\n  <hr class="my-4">\n  <p class="text-muted">\n    <em>อ้างอิงเนื้อหาจาก: <a href="https://www.facebook.com/share/p/1Cxa2po6Ac/" target="_blank" rel="noopener noreferrer">โพสต์ DRD TRACEABILITY SYSTEM – EP.1 บนเพจ Automation Machine (DuckRiders)</a></em>\n  </p>\n</div>',
  1,
  '2026-12-12 08:00:00',
  '2026-12-14 11:18:00',
  '01_traceability_hero_monitoring.jpg',
  'DRD TRACEABILITY SYSTEM – EP.1: Real-Time Production Visibility, Machine Status Monitoring & Traceability',
  'Discover DRD Traceability System – EP.1: an integrated factory monitoring and traceability platform featuring Production Line Monitoring, Production Dashboard with Target/Actual/OEE metrics, and Serial No. level Production Detail logs.',
  '<div class="blog-knowledge-article">\n  <p>\n    Ever had to walk from machine to machine just to find out whether production is on target or which unit has stopped? When production data is clearly visible, decision-making becomes faster and easier.\n  </p>\n  <p>\n    <strong>Duck Riders Development Co., Ltd. (DRD)</strong> introduces the <strong>DRD Traceability System</strong>—helping factories monitor machine status and inspect production data from a single unified platform.\n  </p>\n\n  <h3 class="mt-4 mb-3">3 Core Functions for Clearer Production Visibility</h3>\n  <ul>\n    <li><strong>1. Production Line Monitoring:</strong> Track real-time machine and line states including <code>Auto Run</code>, <code>Idle</code>, <code>Setup</code>, <code>Breakdown</code>, <code>Full</code>, and <code>Offline</code> so teams can spot bottlenecks and areas needing attention immediately.</li>\n    <li><strong>2. Production Dashboard:</strong> View line-by-line output including <code>Target</code>, <code>Actual</code>, <code>Diff</code>, machine running time, <code>Downtime</code>, <code>OK</code> and <code>NG</code> counts, alongside <strong>OEE</strong> indicators (Availability, Performance, Quality) to track output against targets effortlessly.</li>\n    <li><strong>3. Production Detail:</strong> Search historical production records by date, time, line, and shift—complete with production sequence, <code>Rework</code>, <code>NG</code> records, and <code>Serial No.</code> tracking for fast root-cause investigation.</li>\n  </ul>\n\n  <h3 class="mt-4 mb-3">Key Benefits for Your Factory</h3>\n  <ul>\n    <li>Reduce time spent walking the floor to collect and verify data</li>\n    <li>Immediately visualize gaps between production targets and actual output</li>\n    <li>Simplify historical production search and part-level traceability</li>\n    <li>Support faster problem-solving backed by real shop-floor data</li>\n  </ul>\n\n  <p>\n    Improving production efficiency starts with knowing exactly what is happening on your line — <strong>DRD – Engineering Solutions for Your Production</strong>.\n  </p>\n\n  <hr class="my-4">\n  <p class="text-muted">\n    <em>Source reference: <a href="https://www.facebook.com/share/p/1Cxa2po6Ac/" target="_blank" rel="noopener noreferrer">DRD TRACEABILITY SYSTEM – EP.1 on Automation Machine (DuckRiders) Facebook Page</a></em>\n  </p>\n</div>',
  1,
  NULL,
  NULL
)
ON DUPLICATE KEY UPDATE
  `title` = VALUES(`title`),
  `description` = VALUES(`description`),
  `content` = VALUES(`content`),
  `status` = VALUES(`status`),
  `created_at` = VALUES(`created_at`),
  `updated_at` = VALUES(`updated_at`),
  `img` = VALUES(`img`),
  `title_en` = VALUES(`title_en`),
  `description_en` = VALUES(`description_en`),
  `content_en` = VALUES(`content_en`),
  `enable_en` = VALUES(`enable_en`),
  `canvas_json` = VALUES(`canvas_json`),
  `canvas_json_en` = VALUES(`canvas_json_en`);
