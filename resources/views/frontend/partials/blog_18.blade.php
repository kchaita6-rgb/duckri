{{-- บทความ #18: DRD TRACEABILITY SYSTEM – EP.1 — ระบบติดตามสถานะเครื่องจักรเรียลไทม์, Production Dashboard พร้อม OEE และตรวจสอบย้อนหลังระดับ Serial No. --}}
{{--
  Blog #18 — DRD TRACEABILITY SYSTEM – EP.1
  Hard-coded article view (independent of DB `content` / canvas_json),
  so localhost and production render the same design.
  Images: /public/backend/img/blogs/blog_18/
--}}
@php
  $b18En = app()->getLocale() === 'en';
  $b18Img = '/backend/img/blogs/blog_18/';
  $b18Title = $b18En
    ? 'DRD TRACEABILITY SYSTEM – EP.1: Real-Time Production Visibility, Machine Status Monitoring & Traceability'
    : 'DRD TRACEABILITY SYSTEM – EP.1: มองเห็นการผลิต ติดตามสถานะเครื่องจักรและผลผลิตได้ง่ายขึ้น';
  $b18Sub = $b18En
    ? 'An integrated factory monitoring and traceability platform featuring Production Line Monitoring, Production Dashboard with Target/Actual/OEE metrics, and Serial No. level Production Detail logs.'
    : 'ระบบติดตามสถานะเครื่องจักรและตรวจสอบข้อมูลการผลิตผ่านระบบเดียว ทั้ง Production Line Monitoring, Production Dashboard พร้อมตัวชี้วัด OEE และ Production Detail ย้อนหลังระดับ Serial No.';

  $b18Gallery = [
    ['01_traceability_hero_monitoring.jpg', 'Monitoring',   $b18En ? 'Production Line Monitoring – Live Machine Status Map' : 'Production Line Monitoring – แผนผังสถานะเครื่องจักรแบบเรียลไทม์'],
    ['02_production_dashboard_oee.jpg',     'Dashboard',    $b18En ? 'Production Dashboard – Target vs Actual & OEE Metrics' : 'Production Dashboard – ภาพรวม Target vs Actual และกราฟ OEE'],
    ['03_production_detail_traceability.jpg','Traceability', $b18En ? 'Production Detail – Historical Log & Serial No. Tracking' : 'Production Detail – ประวัติการผลิตและค้นหาย้อนหลังระดับ Serial No.'],
  ];

  $b18Highlights = $b18En
    ? [
        ['fa-desktop',    'Line Monitoring', 'Auto Run, Idle, Setup, Breakdown, Full, Offline'],
        ['fa-bar-chart',  'Dashboard & OEE', 'Target, Actual, Diff, Running, Downtime, OK/NG'],
        ['fa-search',     'Serial Detail',   'Filter by Date, Time, Line, Shift, Rework & NG'],
        ['fa-bolt',       'Fast Decisions',  'Cut manual checks and solve line issues with data'],
      ]
    : [
        ['fa-desktop',    'Line Monitoring', 'Auto Run, Idle, Setup, Breakdown, Full, Offline'],
        ['fa-bar-chart',  'Dashboard & OEE', 'Target, Actual, Diff, Running, Downtime, OK/NG'],
        ['fa-search',     'Production Detail', 'ค้นหาย้อนหลังตามวัน เวลา ไลน์ กะ และ Serial No.'],
        ['fa-bolt',       'ตัดสินใจไวขึ้น',   'ลดเวลาเดินเช็กหน้างาน แก้ปัญหาจากข้อมูลจริง'],
      ];
@endphp

<style>
  /* ภาพในบทความ #18 เป็นสัดส่วน 16:9 (1344x756) ปรับให้เต็มกรอบพอดี ไม่ล้นและไม่ถูกครอป */
  .drd-blog18-page .drd-hero-media img {
    width: 100%;
    height: auto;
    max-height: none;
    object-fit: contain;
    background: #FFFFFF;
  }

  .drd-blog18-page .drd-gallery-thumb {
    aspect-ratio: 16 / 9;
    background: transparent;
  }

  .drd-blog18-page .drd-gallery-thumb img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
  }

  .drd-blog18-page .drd-sec-body .drd-gallery-thumb {
    border: 1px solid var(--drd-border);
    border-radius: 10px;
    box-shadow: 0 6px 18px rgba(13, 34, 64, 0.06);
    background: #FFFFFF;
    cursor: pointer;
  }
</style>

<div class="drd-article-page drd-blog18-page">
  <!-- Hero -->
  <header class="drd-hero">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-7 mb-4 mb-lg-0">
          <nav class="drd-breadcrumb" aria-label="breadcrumb">
            <a href="/"><i class="fa fa-home mr-1"></i>{{ __('blog_ui.article.breadcrumb_home') }}</a>
            <span>&gt;</span>
            <a href="/blogs">{{ __('blog_ui.article.breadcrumb_blog') }}</a>
            <span>&gt;</span>
            <span class="drd-breadcrumb-tag">SCADA / TRACEABILITY</span>
          </nav>
          <h1 class="drd-hero-title">{{ $b18Title }}</h1>
          <p class="drd-hero-subtitle">{{ $b18Sub }}</p>
          <div class="drd-hero-meta">
            <span class="drd-hero-meta-item"><i class="fa fa-calendar-o"></i> {{ $b18En ? '12 Dec 2026' : '12 ธ.ค. 2569' }}</span>
            <span class="drd-hero-meta-divider">|</span>
            <span class="drd-hero-meta-item"><i class="fa fa-user-circle-o"></i> {{ __('blog_ui.article.by_team') }}</span>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="drd-hero-media drd-lightbox-trigger" data-src="{{ $b18Img }}01_traceability_hero_monitoring.jpg" data-caption="{{ $b18Title }}">
            <img src="{{ $b18Img }}01_traceability_hero_monitoring.jpg" alt="{{ $b18Title }}">
            <span class="drd-hero-badge"><i class="fa fa-line-chart mr-1"></i> DRD Traceability</span>
          </div>
        </div>
      </div>
    </div>
  </header>

  <section class="drd-main-section">
    <div class="container">
      <p class="drd-lead">
        @if($b18En)
          Ever had to walk from machine to machine just to find out whether production is on target or which unit has stopped? When production data is clearly visible, decision-making becomes faster and easier. <strong>Duck Riders Development Co., Ltd. (DRD)</strong> introduces the <strong>DRD Traceability System</strong>—helping factories monitor machine status and inspect production data through a single platform.
        @else
          เคยไหม? ต้องเดินตรวจสอบเครื่องจักรทีละเครื่อง กว่าจะรู้ว่าผลิตได้ตามเป้าหมายหรือไม่ หรือมีเครื่องจักรตัวไหนกำลังหยุดทำงาน เมื่อข้อมูลการผลิตมองเห็นได้ชัดเจน การตัดสินใจก็ทำได้ง่ายขึ้น! <strong>บริษัท ดั๊ค ไรเดอร์ส ดีเวลอปเมนท์ จำกัด (DRD)</strong> ขอแนะนำระบบ <strong>DRD Traceability System</strong> ที่ช่วยให้โรงงานติดตามสถานะเครื่องจักรและตรวจสอบข้อมูลการผลิตผ่านระบบเดียว
        @endif
      </p>

      <div class="drd-mark-strip cols-4">
        @foreach($b18Highlights as $i => $h)
          <div class="drd-mark-card">
            <span class="drd-mark-num">{{ $i + 1 }}</span>
            <i class="fa {{ $h[0] }} drd-mark-icon" style="font-size:22px;" aria-hidden="true"></i>
            <div class="drd-mark-title">{{ $h[1] }}</div>
            <div class="drd-mark-sub">{{ $h[2] }}</div>
          </div>
        @endforeach
      </div>

      <!-- 1. Production Line Monitoring -->
      <div id="sec-1" class="drd-sec-heading">
        <span class="drd-sec-bar"></span>
        <h2>{{ $b18En ? '1. Production Line Monitoring' : '1. Production Line Monitoring – ติดตามสถานะเครื่องจักรแบบเรียลไทม์' }}</h2>
      </div>
      <div class="drd-sec-body">
        @if($b18En)
          <p>Track real-time machine and production line states across the factory floor at a glance, using clear color-coded statuses so supervisors and operators know immediately where attention is needed:</p>
          <ul>
            <li><strong>6 Standard Machine States:</strong> <code>Auto Run</code> (active production), <code>Idle</code> (waiting/standby), <code>Setup</code> (changeover or adjustment), <code>Breakdown</code> (fault/stoppage), <code>Full</code> (buffer/conveyor full), and <code>Offline</code> (disconnected/powered down).</li>
            <li><strong>Instant Bottleneck Visibility:</strong> Spot stopped machines or lines needing inspection without walking across the entire shop floor.</li>
          </ul>
        @else
          <p>ติดตามสถานะเครื่องจักรและไลน์ผลิตภายในโรงงานได้ทันทีผ่านหน้าจอเดียว พร้อมแถบสีแยกสถานะชัดเจน ช่วยให้ผู้เกี่ยวข้องทราบสถานการณ์หน้างานและสังเกตจุดที่ควรตรวจสอบได้สะดวกขึ้น:</p>
          <ul>
            <li><strong>ติดตามสถานะเครื่องจักรครบ 6 สถานะหลัก:</strong> <code>Auto Run</code> (กำลังผลิตอัตโนมัติ), <code>Idle</code> (รอการทำงาน), <code>Setup</code> (กำลังตั้งค่า/เปลี่ยนรุ่น), <code>Breakdown</code> (เครื่องจักรขัดข้อง), <code>Full</code> (ชิ้นงานเต็มสายพาน/บัฟเฟอร์) และ <code>Offline</code> (ออฟไลน์/ปิดเครื่อง)</li>
            <li><strong>เห็นจุดติดขัดได้ทันที:</strong> ลดการเดินตรวจเช็กเครื่องจักรทีละจุด ช่วยให้ทีมซ่อมบำรุงและหัวหน้างานเข้าถึงปัญหาได้ตรงจุด</li>
          </ul>
        @endif
        <div class="row">
          <div class="col-md-12 mb-3">
            <div class="drd-gallery-thumb drd-lightbox-trigger" data-src="{{ $b18Img }}01_traceability_hero_monitoring.jpg" data-caption="{{ $b18Gallery[0][2] }}">
              <img src="{{ $b18Img }}01_traceability_hero_monitoring.jpg" alt="{{ $b18Gallery[0][2] }}" loading="lazy">
            </div>
          </div>
        </div>
      </div>

      <!-- 2. Production Dashboard -->
      <div id="sec-2" class="drd-sec-heading">
        <span class="drd-sec-bar"></span>
        <h2>{{ $b18En ? '2. Production Dashboard & OEE Overview' : '2. Production Dashboard – ภาพรวมผลผลิตและตัวชี้วัด OEE' }}</h2>
      </div>
      <div class="drd-sec-body">
        @if($b18En)
          <p>See the production overview of every line in real time so supervisors can compare actual output against targets effortlessly:</p>
          <ul>
            <li><strong>Output &amp; Timing Metrics:</strong> Track <code>Target</code>, <code>Actual</code>, production variance (<code>Diff</code>), <code>Machine Running</code> time, and <code>Machine Downtime</code>.</li>
            <li><strong>Quality Breakdown &amp; OEE:</strong> Monitor <code>OK</code> and <code>NG</code> part counts alongside <strong>OEE (Overall Equipment Effectiveness)</strong>—Availability, Performance Efficiency, and Quality—in clear visual charts.</li>
          </ul>
        @else
          <p>เห็นภาพรวมผลผลิตของแต่ละไลน์ได้อย่างชัดเจน ช่วยให้หัวหน้างานติดตามผลผลิตเทียบกับเป้าหมายได้ง่ายขึ้นในหน้าเดียว:</p>
          <ul>
            <li><strong>ข้อมูลผลผลิตและเวลาเดินเครื่อง:</strong> แสดงค่า <code>Target</code> (เป้าหมาย), <code>Actual</code> (ยอดผลิตจริง), ผลต่าง (<code>Diff</code>), เวลาเดินเครื่อง (<code>Machine Running</code>) และเวลาหยุดเครื่อง (<code>Machine Downtime</code>)</li>
            <li><strong>สรุปคุณภาพงานและ OEE:</strong> ติดตามจำนวนงานดี (<code>OK</code>) และงานเสีย (<code>NG</code>) พร้อมกราฟ <strong>OEE (Overall Equipment Effectiveness)</strong> ทั้ง Availability, Performance และ Quality</li>
          </ul>
        @endif
        <div class="row">
          <div class="col-md-12 mb-3">
            <div class="drd-gallery-thumb drd-lightbox-trigger" data-src="{{ $b18Img }}02_production_dashboard_oee.jpg" data-caption="{{ $b18Gallery[1][2] }}">
              <img src="{{ $b18Img }}02_production_dashboard_oee.jpg" alt="{{ $b18Gallery[1][2] }}" loading="lazy">
            </div>
          </div>
        </div>
      </div>

      <!-- 3. Production Detail -->
      <div id="sec-3" class="drd-sec-heading">
        <span class="drd-sec-bar"></span>
        <h2>{{ $b18En ? '3. Production Detail & Serial No. Traceability' : '3. Production Detail – ตรวจสอบข้อมูลย้อนหลังระดับ Serial No.' }}</h2>
      </div>
      <div class="drd-sec-body">
        @if($b18En)
          <p>Drill down into historical production logs whenever an issue occurs or an audit is required:</p>
          <ul>
            <li><strong>Multi-Criteria Filtering:</strong> Search historical records by <strong>Date</strong>, <strong>Time</strong>, <strong>Production Line</strong>, and <strong>Shift</strong>.</li>
            <li><strong>Part-Level Traceability:</strong> Inspect production sequence, <code>Rework</code> history, <code>NG</code> occurrences, and individual <code>Serial No.</code> records to pinpoint root causes quickly.</li>
          </ul>
        @else
          <p>ตรวจสอบรายละเอียดการผลิตย้อนหลังได้อย่างแม่นยำ เพื่อช่วยค้นหาข้อมูลที่เกี่ยวข้องกับปัญหาหน้างานได้อย่างสะดวก:</p>
          <ul>
            <li><strong>ค้นหาย้อนหลังได้ละเอียด:</strong> กรองข้อมูลตาม<strong>วันที่ เวลา ไลน์การผลิต และกะการทำงาน</strong></li>
            <li><strong>ติดตามได้ถึงระดับชิ้นงาน:</strong> ตรวจสอบลำดับการผลิต ประวัติงาน <code>Rework</code>, งาน <code>NG</code> และเลข <code>Serial No.</code> ของชิ้นงานแต่ละตัวเพื่อวิเคราะห์สาเหตุของปัญหาได้รวดเร็ว</li>
          </ul>
        @endif
        <div class="row">
          <div class="col-md-12 mb-3">
            <div class="drd-gallery-thumb drd-lightbox-trigger" data-src="{{ $b18Img }}03_production_detail_traceability.jpg" data-caption="{{ $b18Gallery[2][2] }}">
              <img src="{{ $b18Img }}03_production_detail_traceability.jpg" alt="{{ $b18Gallery[2][2] }}" loading="lazy">
            </div>
          </div>
        </div>
      </div>

      <!-- 4. Benefits -->
      <div id="sec-4" class="drd-sec-heading">
        <span class="drd-sec-bar"></span>
        <h2>{{ $b18En ? '4. Key Benefits for Your Factory' : '4. ประโยชน์ที่โรงงานได้รับ' }}</h2>
      </div>
      <div class="drd-sec-body">
        @if($b18En)
          <ul>
            <li><strong>Save Time:</strong> Reduce manual floor inspections and spreadsheet data compilation.</li>
            <li><strong>Target Clarity:</strong> Immediately see gaps between planned targets and actual production output.</li>
            <li><strong>Fast Traceability:</strong> Streamline historical production search and Serial No. lookups.</li>
            <li><strong>Data-Driven Problem Solving:</strong> Support continuous improvement using real shop-floor evidence.</li>
          </ul>
          <p>Improving production efficiency starts with knowing what is happening on your production line. Contact the <strong>DRD</strong> engineering team to discuss a traceability solution tailored to your factory.</p>
        @else
          <ul>
            <li><strong>ลดเวลาในการตรวจสอบและรวบรวมข้อมูล:</strong> ไม่ต้องเสียเวลาเดินจดบันทึกหน้าเครื่องจักร</li>
            <li><strong>มองเห็นความแตกต่างระหว่างเป้าหมายกับผลผลิตจริง:</strong> ปรับแผนการผลิตได้ทันท่วงที</li>
            <li><strong>เพิ่มความสะดวกในการค้นหาข้อมูลการผลิตย้อนหลัง:</strong> รองรับการตรวจสอบคุณภาพและงาน Audit</li>
            <li><strong>สนับสนุนการแก้ไขปัญหาจากข้อมูลหน้างาน:</strong> วิเคราะห์จุดสูญเสียและเพิ่มประสิทธิภาพการผลิตอย่างยั่งยืน</li>
          </ul>
          <p>เพราะการเพิ่มประสิทธิภาพการผลิต เริ่มต้นจากการรู้ว่าเกิดอะไรขึ้นในไลน์ผลิตของเรา — สนใจระบบติดตามข้อมูลการผลิตสำหรับโรงงานของคุณ ติดต่อทีมงาน <strong>DRD</strong> เพื่อพูดคุยแนวทางที่เหมาะสมกับหน้างานครับ</p>
        @endif
      </div>

      <!-- Gallery -->
      <div id="sec-gallery" class="drd-gallery-section">
        <div class="drd-sec-heading">
          <span class="drd-sec-bar"></span>
          <h2>{{ __('blog_ui.article.gallery_title') }}</h2>
        </div>
        <div class="drd-gallery-grid cols-3">
          @foreach($b18Gallery as $g)
            <div class="drd-gallery-item drd-lightbox-trigger" data-src="{{ $b18Img . $g[0] }}" data-caption="{{ $g[2] }}">
              <div class="drd-gallery-thumb">
                <img src="{{ $b18Img . $g[0] }}" alt="{{ $g[2] }}" loading="lazy">
                <span class="drd-gallery-cat">{{ $g[1] }}</span>
              </div>
              <div class="drd-gallery-cap">{{ $g[2] }}</div>
            </div>
          @endforeach
        </div>
      </div>

      @include('frontend.partials.blog_cta')

      <p class="drd-source-note">
        {{ $b18En ? 'Source:' : 'อ้างอิงจาก:' }}
        <a href="https://www.facebook.com/share/p/1Cxa2po6Ac/" target="_blank" rel="noopener noreferrer">
          {{ $b18En ? 'DRD TRACEABILITY SYSTEM – EP.1 (Facebook: DuckRiders)' : 'โพสต์ DRD TRACEABILITY SYSTEM – EP.1 เพจ Automation Machine (DuckRiders)' }}
        </a>
      </p>
    </div>
  </section>
</div>

@include('frontend.partials.section_timeline', [
  'sections' => [
    ['id' => 'sec-1', 'label' => 'Line Monitoring'],
    ['id' => 'sec-2', 'label' => 'Dashboard & OEE'],
    ['id' => 'sec-3', 'label' => 'Production Detail'],
    ['id' => 'sec-4', 'label' => $b18En ? 'Benefits' : 'ประโยชน์ที่ได้รับ'],
    ['id' => 'sec-gallery', 'label' => __('blog_ui.article.sec_gallery')],
  ]
])
