-- =====================================================================
-- ประเภทไฟล์: Script เพิ่มบทความ (blog id=19: คู่มือบล็อกลมและด้ามฟรีลม SHIROTA)
-- วัตถุประสงค์: เพิ่มบทความเปรียบเทียบสเปก วิธีดูแลรักษา และอะไหล่แท้ SHIROTA ทั้งไทยและอังกฤษ
-- ข้อควรระวัง: ใช้คอลัมน์ *_en ต้องรัน migration 2026_12_09_000001 ให้ผ่านก่อน
-- =====================================================================
-- Full SQL for Blog #19: SHIROTA Made in Japan 100% Air Impact Wrenches & Pneumatic Ratchets Guide
SET NAMES utf8mb4;

INSERT INTO `blog` (`id`, `title`, `description`, `content`, `status`, `created_at`, `updated_at`, `img`, `title_en`, `description_en`, `content_en`, `enable_en`, `canvas_json`, `canvas_json_en`)
VALUES (
  19,
  'เจาะลึกบล็อกลมและด้ามฟรีลม SHIROTA (Made in Japan 100%): เปรียบเทียบสเปก วิธีดูแลรักษา และศูนย์รวมอะไหล่แท้',
  'คู่มือเลือกใช้บล็อกลมและด้ามฟรีลม SHIROTA (TSW-416P, TSW-418P, TSW-624P, TSR-320, TSR-480) ครบทั้งสเปกระบบ Twin Hammer ขนาดช่องลม ปริมาณลม วิธีดูแลรักษา และภาพประกอบพร้อมแหล่งอ้างอิงจากเพจ Shirota Thailand',
  '<div class="blog-knowledge-article">
  <p>
    แบรนด์ <strong>SHIROTA (ชิโรต้า) Made in Japan 100%</strong> เป็นเครื่องมือลมคุณภาพสูงจากประเทศญี่ปุ่นที่ได้รับความไว้วางใจจากอู่ซ่อมบำรุงและโรงงานอุตสาหกรรม ด้วยจุดเด่นด้านความทนทาน น้ำหนักเบา ระบบเก็บเสียง แรงบิดสูง และระบบค้อนคู่ (Twin Hammer) ที่ให้แรงสะบัดต่อผู้ใช้งานต่ำ
  </p>

  <h3 class="mt-4 mb-3">1. จุดเด่นของเครื่องมือลม SHIROTA (อ้างอิงจากเพจ Facebook: Shirota Thailand)</h3>
  <ul>
    <li><strong>ทนทาน ระบบค้อนคู่ Twin Hammer:</strong> น้ำหนักเบา เสียงเบา ใช้งานง่าย และแรงสะบัดต่ำ (<a href="https://www.facebook.com/ShirotaThailand/posts/pfbid0MceT2tYaSjfhgrmf11sBdcyxYPqPpo617aPU51FCJM42FFa7v9nvkmoDJvp1wrDcl" target="_blank" rel="noopener noreferrer">อ้างอิง: โพสต์เพจ Shirota Thailand</a>)</li>
    <li><strong>เสียงตอบรับจากผู้ใช้งานจริง:</strong> ในคอมเมนต์บน <a href="https://www.facebook.com/reel/2062479091144918/" target="_blank" rel="noopener noreferrer">Reels เพจ Shirota Thailand (4 มิ.ย.)</a> มีผู้ใช้ยืนยันว่า <em>"ใช้ดีจริงแบรนด์นี้ที่ร้านใช้มา 5 ตัวแล้วค่ะ"</em></li>
    <li><strong>บริการหลังการขายและอะไหล่แท้ 100%:</strong> มีบริการตรวจซ่อมรวดเร็ว พร้อมผังอะไหล่แยกชิ้นรองรับทุกรุ่น (<a href="https://www.facebook.com/photo.php?fbid=122130959252187803&set=pb.61555634094477.-2207520000&type=3" target="_blank" rel="noopener noreferrer">ผังอะไหล่ TSW-418P</a> และ <a href="https://www.facebook.com/ShirotaThailand/posts/pfbid02eXnk7fpmKppptH5XC1RVafnki9cjFvtaXotd4x6iMYkJS8DeNTH5YyR4RfabtSoyl" target="_blank" rel="noopener noreferrer">โพสต์งานบำรุงรักษา</a>)</li>
  </ul>

  <h3 class="mt-4 mb-3">2. เปรียบเทียบสเปก SHIROTA 5 รุ่นยอดนิยมที่มีจำหน่าย</h3>
  <ul>
    <li><strong>TSW-416P (บล็อกลม 4 หุน 1/2"):</strong> Twin Hammer, แรงบิด 450 N-m, น็อต M18, ความเร็วรอบ 8,000/8,500 rpm, ช่องลม NPT 1/4, สายลม 3/8" (9.5 mm), น้ำหนัก 1.1 kg</li>
    <li><strong>TSW-418P (บล็อกลม 4 หุน 1/2" Best Seller):</strong> Twin Hammer, แรงบิด 850 N-m, น็อต M20, ความเร็วรอบ 8,000/8,500 rpm, ช่องลม NPT 1/4, สายลม 3/8" (9.5 mm), น้ำหนัก 1.8 kg</li>
    <li><strong>TSW-624P (บล็อกลม 6 หุน 3/4" Best Seller):</strong> Twin Hammer, แรงบิด 1,650 N-m, น็อต M24, ความเร็วรอบ 6,000/6,500 rpm, ช่องลม NPT 1/4, สายลม 1/2" (12.7 mm), น้ำหนัก 3.3 kg</li>
    <li><strong>TSR-320 (ด้ามฟรีลม 3 หุน 3/8"):</strong> แรงบิด 0–25 N-m, ยาว 165 mm, 250 rpm, ช่องลม 1/4 PT, สายลม 3/8", ปริมาณลม 0.35 m³/min, น้ำหนัก 0.50 kg</li>
    <li><strong>TSR-480 (ด้ามฟรีลม 4 หุน 1/2"):</strong> แรงบิด 0–85 N-m, ยาว 263 mm, 160 rpm, ช่องลม 1/4 PT, สายลม 3/8", ปริมาณลม 0.45 m³/min, น้ำหนัก 1.16 kg</li>
  </ul>

  <h3 class="mt-4 mb-3">3. วิธีดูแลรักษาและแก้ปัญหาบล็อกลมไม่มีแรง</h3>
  <ul>
    <li>หยอดน้ำมันไฮดรอลิก เบอร์ 10 หรือ เบอร์ 32 ครั้งละ 2–3 หยด วันละ 2 ครั้ง (เช้า/เย็น) และเดรนน้ำทิ้งที่ปั๊มลมวันละ 1–2 ครั้ง</li>
    <li>ใช้แรงดันลมตามมาตรฐาน (4 หุน = 90 PSI, 6 หุน = 100 PSI) และไม่ควรยิงแช่เกิน 10 วินาที</li>
    <li>ดูแนวทางแก้ปัญหาบล็อกลมแรงตกเพิ่มเติมได้จาก <a href="https://www.facebook.com/reel/969633518802791/" target="_blank" rel="noopener noreferrer">Reels: ปัญหาบล็อกลมไม่มีแรง แก้ยังไง? (Shirota Thailand)</a></li>
  </ul>

  <hr class="my-4">
  <p class="text-muted">
    <em>แหล่งอ้างอิง: <a href="https://www.facebook.com/ShirotaThailand/" target="_blank" rel="noopener noreferrer">เพจ Facebook Official Shirota Thailand</a>, ข้อมูลผู้นำเข้า <a href="https://www.thaiseng.co.th" target="_blank" rel="noopener noreferrer">thaiseng.co.th</a> และเอกสารอบรม SHIROTA</em>
  </p>
</div>',
  1,
  '2026-12-15 16:45:00',
  '2026-12-15 16:45:00',
  '01_shirota_cover.jpg',
  'SHIROTA Made in Japan 100% Air Impact Wrenches & Pneumatic Ratchets: Specs, Maintenance & Genuine Parts Guide',
  'Complete buyer and maintenance guide to SHIROTA pneumatic tools (TSW-416P, TSW-418P, TSW-624P, TSR-320, TSR-480)—comparing Twin Hammer torque, air inlet & consumption specs, maintenance tips, and genuine spare parts.',
  '<div class="blog-knowledge-article">
  <p>
    <strong>SHIROTA (Made in Japan 100%)</strong> pneumatic tools are trusted across automotive service centers and industrial factories for high durability, lightweight ergonomics, noise-reducing muffler design, and low-kickback Twin Hammer torque.
  </p>

  <h3 class="mt-4 mb-3">1. Why Workshops Choose SHIROTA (Source: Shirota Thailand Facebook Page)</h3>
  <ul>
    <li><strong>Twin Hammer Power &amp; Durability:</strong> Lightweight, quiet, easy to handle, and low kickback (<a href="https://www.facebook.com/ShirotaThailand/posts/pfbid0MceT2tYaSjfhgrmf11sBdcyxYPqPpo617aPU51FCJM42FFa7v9nvkmoDJvp1wrDcl" target="_blank" rel="noopener noreferrer">Source: Shirota Thailand Post</a>).</li>
    <li><strong>Verified Field Feedback:</strong> Customer comment on <a href="https://www.facebook.com/reel/2062479091144918/" target="_blank" rel="noopener noreferrer">Shirota Thailand Reel</a> confirmed owning 5 units in active workshop service.</li>
    <li><strong>Genuine Spare Parts Support:</strong> Full exploded parts coverage and fast repair service (<a href="https://www.facebook.com/photo.php?fbid=122130959252187803&set=pb.61555634094477.-2207520000&type=3" target="_blank" rel="noopener noreferrer">TSW-418P Parts List</a> &amp; <a href="https://www.facebook.com/ShirotaThailand/posts/pfbid02eXnk7fpmKppptH5XC1RVafnki9cjFvtaXotd4x6iMYkJS8DeNTH5YyR4RfabtSoyl" target="_blank" rel="noopener noreferrer">Maintenance Post</a>).</li>
  </ul>

  <h3 class="mt-4 mb-3">2. Specifications of 5 Popular SHIROTA Models at DRD</h3>
  <ul>
    <li><strong>TSW-416P (1/2" Air Impact Wrench):</strong> Twin Hammer, 450 N-m, M18, CW 8,000 / CCW 8,500 rpm, NPT 1/4 inlet, 3/8" hose, 1.1 kg</li>
    <li><strong>TSW-418P (1/2" Air Impact Wrench, Best Seller):</strong> Twin Hammer, 850 N-m, M20, CW 8,000 / CCW 8,500 rpm, NPT 1/4 inlet, 3/8" hose, 1.8 kg</li>
    <li><strong>TSW-624P (3/4" Air Impact Wrench, Best Seller):</strong> Twin Hammer, 1,650 N-m, M24, CW 6,000 / CCW 6,500 rpm, NPT 1/4 inlet, 1/2" hose, 3.3 kg</li>
    <li><strong>TSR-320 (3/8" Air Ratchet Wrench):</strong> 0–25 N-m, 165 mm, 250 rpm, 1/4 PT inlet, 3/8" hose, 0.35 m³/min, 0.50 kg</li>
    <li><strong>TSR-480 (1/2" Air Ratchet Wrench):</strong> 0–85 N-m, 263 mm, 160 rpm, 1/4 PT inlet, 3/8" hose, 0.45 m³/min, 1.16 kg</li>
  </ul>

  <h3 class="mt-4 mb-3">3. Maintenance &amp; Low-Power Troubleshooting</h3>
  <ul>
    <li>Apply 2–3 drops of ISO VG 10 or VG 32 hydraulic oil twice daily and drain compressor moisture traps 1–2 times daily.</li>
    <li>Maintain standard air pressure (90 PSI for 1/2", 100 PSI for 3/4") and avoid hammering continuously past 10 seconds.</li>
    <li>Watch <a href="https://www.facebook.com/reel/969633518802791/" target="_blank" rel="noopener noreferrer">Shirota Thailand Troubleshooting Reel</a> for low-power inspection tips.</li>
  </ul>

  <hr class="my-4">
  <p class="text-muted">
    <em>References: <a href="https://www.facebook.com/ShirotaThailand/" target="_blank" rel="noopener noreferrer">Shirota Thailand Official Facebook Page</a>, <a href="https://www.thaiseng.co.th" target="_blank" rel="noopener noreferrer">thaiseng.co.th</a> technical specs, and SHIROTA Training Catalog.</em>
  </p>
</div>',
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
