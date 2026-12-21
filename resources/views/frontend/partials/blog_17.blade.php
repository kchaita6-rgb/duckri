{{-- บทความ #17: OVERHAUL ACCUMULATOR LEAK TEST MACHINE – EP.2 — ออกแบบ 3D Concept, ตู้คอนโทรล Mitsubishi FX5U + HMI GOT2000 และระบบลมแรงดันสูง 0–35 Bar --}}
{{--
  Blog #17 — OVERHAUL ACCUMULATOR LEAK TEST MACHINE – EP.2
  Hard-coded article view (independent of DB `content` / canvas_json),
  so localhost and production render the same design.
  Images: /public/backend/img/blogs/blog_17/
--}}
@php
  $b17En = app()->getLocale() === 'en';
  $b17Img = '/backend/img/blogs/blog_17/';
  $b17Title = $b17En
    ? 'OVERHAUL ACCUMULATOR LEAK TEST MACHINE – EP.2: 3D Concept Design, Mitsubishi FX5U Control Cabinet & 0–35 Bar High-Pressure System'
    : 'OVERHAUL ACCUMULATOR LEAK TEST MACHINE – EP.2: ออกแบบ 3D, ตู้คอนโทรล Mitsubishi FX5U และระบบลม 0–35 Bar';
  $b17Sub = $b17En
    ? 'Following the 6 workpiece jigs in EP.1 — 3D concept design, Mitsubishi iQ-F FX5U control cabinet with analog pressure sensor input, and a 0–35 Bar high-pressure pneumatic manifold built for tight spaces.'
    : 'ต่อเนื่องจากชุด Jig 6 ชุดใน EP.1 สู่การออกแบบ Concept Design 3D, Wiring ตู้ควบคุม PLC Mitsubishi iQ-F FX5U พร้อม Analog Input จาก Pressure Sensor และระบบลมแรงดันสูง 0–35 Bar สำหรับพื้นที่จำกัด';

  $b17Gallery = [
    ['01_concept_design_3d.jpg',              '3D CAD',        $b17En ? '3D concept – rear/side view' : 'Concept Design 3D มุมด้านข้าง'],
    ['04_fixture_front_3d.jpg',               '3D CAD',        $b17En ? '3D front view – 2 jig stations & 6 gauges' : '3D ด้านหน้า – Jig 2 สถานี และเกจ 6 จุด'],
    ['05_isometric_3d.jpg',                   '3D CAD',        $b17En ? '3D isometric – water test tank' : '3D มุม Isometric – อ่างน้ำทดสอบ'],
    ['02_control_cabinet_wiring_3d.jpg',      '3D CAD',        $b17En ? '3D pneumatic cabinet layout' : '3D ตำแหน่งตู้ระบบลม'],
    ['03_control_cabinet_3d.png',             '3D CAD',        $b17En ? '3D pneumatic cabinet detail' : '3D รายละเอียดตู้ระบบลม'],
    ['07_control_cabinet_hmi_workshop.jpg',   'Control',       $b17En ? 'Control cabinet & GOT2000 HMI door' : 'ตู้คอนโทรลและหน้าตู้ HMI GOT2000'],
    ['08_plc_fx5u_powered_wiring.jpg',        'Control',       $b17En ? 'FX5U PLC powered-on wiring' : 'PLC FX5U ขณะจ่ายไฟ และงาน Wiring'],
    ['06_high_pressure_manifold.jpg',         'High Pressure', $b17En ? 'High-pressure manifold panel' : 'แผง Manifold ระบบลมแรงดันสูง'],
    ['09_high_pressure_manifold_outlet.jpg',  'High Pressure', $b17En ? '4-port outlet manifold' : 'Manifold ขาออก 4 พอร์ต'],
    ['10_high_pressure_manifold_top.jpg',     'High Pressure', $b17En ? 'Top view – 6 sensors, 12 solenoid valves' : 'มุมบน – Sensor 6 ตัว, Solenoid 12 ตัว'],
    ['11_high_pressure_manifold_silencers.jpg','High Pressure', $b17En ? 'Exhaust silencers & stainless tubing' : 'Silencer และท่อสแตนเลส'],
  ];

  $b17Highlights = $b17En
    ? [['fa-cube', '3D Concept', 'Layout fitted to existing frame'], ['fa-microchip', 'FX5U + GOT2000', 'PLC, HMI & analog input'], ['fa-tachometer', '0–35 Bar', 'High-pressure pneumatics'], ['fa-sliders', '6 Sensors / 12 Valves', 'Manifold control panel']]
    : [['fa-cube', 'Concept 3D', 'วางเลย์เอาต์ให้เข้ากับเครื่องเดิม'], ['fa-microchip', 'FX5U + GOT2000', 'PLC, HMI และ Analog Input'], ['fa-tachometer', '0–35 Bar', 'ระบบลมแรงดันสูง'], ['fa-sliders', 'Sensor 6 / Valve 12', 'แผง Manifold ควบคุมแรงดัน']];
@endphp

<div class="drd-article-page">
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
            <span class="drd-breadcrumb-tag">OVERHAUL / CASE STUDY</span>
          </nav>
          <h1 class="drd-hero-title">{{ $b17Title }}</h1>
          <p class="drd-hero-subtitle">{{ $b17Sub }}</p>
          <div class="drd-hero-meta">
            <span class="drd-hero-meta-item"><i class="fa fa-calendar-o"></i> {{ $b17En ? '9 Dec 2026' : '9 ธ.ค. 2569' }}</span>
            <span class="drd-hero-meta-divider">|</span>
            <span class="drd-hero-meta-item"><i class="fa fa-user-circle-o"></i> {{ __('blog_ui.article.by_team') }}</span>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="drd-hero-media drd-lightbox-trigger" data-src="{{ $b17Img }}04_fixture_front_3d.jpg" data-caption="{{ $b17Title }}">
            <img src="{{ $b17Img }}04_fixture_front_3d.jpg" alt="{{ $b17Title }}">
            <span class="drd-hero-badge"><i class="fa fa-wrench mr-1"></i> 0–35 Bar Leak Test</span>
          </div>
        </div>
      </div>
    </div>
  </header>

  <section class="drd-main-section">
    <div class="container">
      <p class="drd-lead">
        @if($b17En)
          Following <a href="/blog/13"><strong>OVERHAUL LEAK TEST MACHINE – EP.1</strong></a>, where <strong>Duck Riders Development Co., Ltd. (DRD)</strong> designed 6 clamping jigs supporting 2 part models, EP.2 covers our 3D design and real workshop progress on the control cabinet and high-pressure pneumatic system.
        @else
          ต่อเนื่องจาก <a href="/blog/13"><strong>OVERHAUL LEAK TEST MACHINE – EP.1</strong></a> ที่ทีมงาน <strong>บริษัท ดั๊ค ไรเดอร์ส ดีเวลอปเมนท์ จำกัด (DRD)</strong> ได้ออกแบบชุดจับยึดชิ้นงาน (Jig) 6 ชุด รองรับชิ้นงาน 2 รุ่นไปแล้ว ใน EP.2 นี้ทีมเป็ดจะพาไปดูทั้งงานออกแบบ 3D และภาพจริงจากหน้างานในการประกอบตู้ควบคุมและแผงระบบลมแรงดันสูง
        @endif
      </p>

      <div class="drd-mark-strip cols-4">
        @foreach($b17Highlights as $i => $h)
          <div class="drd-mark-card">
            <span class="drd-mark-num">{{ $i + 1 }}</span>
            <i class="fa {{ $h[0] }} drd-mark-icon" style="font-size:22px;" aria-hidden="true"></i>
            <div class="drd-mark-title">{{ $h[1] }}</div>
            <div class="drd-mark-sub">{{ $h[2] }}</div>
          </div>
        @endforeach
      </div>

      <!-- 1. 3D -->
      <div id="sec-1" class="drd-sec-heading">
        <span class="drd-sec-bar"></span>
        <h2>{{ $b17En ? '1. 3D Concept Design' : '1. Concept Design 3D' }}</h2>
      </div>
      <div class="drd-sec-body">
        <p>
          @if($b17En)
            The team built a full <strong>3D CAD layout</strong> to position every assembly around the existing frame, the water immersion tank, the 6 top-mounted gauges and the customer's floor space — validating clearances, piping routes and serviceability before fabrication.
          @else
            ทีมงานออกแบบแนวคิดเครื่องจักรด้วย <strong>3D CAD</strong> เพื่อวางตำแหน่งอุปกรณ์ให้สอดคล้องกับโครงสร้างเครื่องเดิม อ่างน้ำทดสอบการรั่ว เกจวัดแรงดัน 6 จุดด้านบน และพื้นที่หน้างานจริงของลูกค้า ช่วยตรวจสอบระยะติดตั้ง แนวเดินท่อ และความสะดวกในการบำรุงรักษาก่อนประกอบจริง
          @endif
        </p>
        <div class="row">
          <div class="col-md-6 mb-3"><div class="drd-gallery-thumb drd-lightbox-trigger" data-src="{{ $b17Img }}01_concept_design_3d.jpg" data-caption="{{ $b17Gallery[0][2] }}"><img src="{{ $b17Img }}01_concept_design_3d.jpg" alt="{{ $b17Gallery[0][2] }}" loading="lazy"></div></div>
          <div class="col-md-6 mb-3"><div class="drd-gallery-thumb drd-lightbox-trigger" data-src="{{ $b17Img }}05_isometric_3d.jpg" data-caption="{{ $b17Gallery[2][2] }}"><img src="{{ $b17Img }}05_isometric_3d.jpg" alt="{{ $b17Gallery[2][2] }}" loading="lazy"></div></div>
        </div>
      </div>

      <!-- 2. Control -->
      <div id="sec-2" class="drd-sec-heading">
        <span class="drd-sec-bar"></span>
        <h2>{{ $b17En ? '2. Electrical & Control Cabinet' : '2. งานระบบไฟฟ้าและตู้ Control' }}</h2>
      </div>
      <div class="drd-sec-body">
        @if($b17En)
          <p>The cabinet is built around a <strong>Mitsubishi iQ-F FX5U PLC</strong> with an expansion module and slim intermediate relays for structured I/O control.</p>
          <ul>
            <li><strong>Analog input from pressure sensors</strong> — live test pressure fed into the PLC sequence.</li>
            <li><strong>Mitsubishi GOT2000 HMI</strong> with POWER ON key, MAN / AUTO, START / STOP / RESET and EMG. STOP.</li>
            <li><strong>Mean Well NDR-75-24</strong> 24V DC supply, breakers, contactor, cooling fan and full ferrule wire markers.</li>
          </ul>
        @else
          <p>ทีมวิศวกร Wiring ตู้ควบคุมโดยใช้ <strong>PLC Mitsubishi iQ-F FX5U</strong> พร้อมโมดูลขยาย และชุด <strong>Slim Relay</strong> สำหรับควบคุมวาล์วและอุปกรณ์ต่าง ๆ อย่างเป็นระบบ</p>
          <ul>
            <li><strong>Analog Input จาก Pressure Sensor</strong> — อ่านค่าความดันขณะทดสอบแบบเรียลไทม์เข้าสู่โปรแกรม PLC</li>
            <li><strong>จอ Mitsubishi GOT2000 HMI</strong> พร้อมสวิตช์กุญแจ POWER ON, MAN / AUTO, ปุ่ม START / STOP / RESET และ EMG. STOP</li>
            <li><strong>แหล่งจ่ายไฟ 24V DC (Mean Well NDR-75-24)</strong> เบรกเกอร์ คอนแทคเตอร์ พัดลมระบายความร้อน และปลอกสาย (Ferrule) ครบทุกจุด</li>
          </ul>
        @endif
        <div class="row">
          <div class="col-md-7 mb-3"><div class="drd-gallery-thumb drd-lightbox-trigger" data-src="{{ $b17Img }}07_control_cabinet_hmi_workshop.jpg" data-caption="{{ $b17Gallery[5][2] }}"><img src="{{ $b17Img }}07_control_cabinet_hmi_workshop.jpg" alt="{{ $b17Gallery[5][2] }}" loading="lazy"></div></div>
          <div class="col-md-5 mb-3"><div class="drd-gallery-thumb drd-lightbox-trigger" data-src="{{ $b17Img }}08_plc_fx5u_powered_wiring.jpg" data-caption="{{ $b17Gallery[6][2] }}"><img src="{{ $b17Img }}08_plc_fx5u_powered_wiring.jpg" alt="{{ $b17Gallery[6][2] }}" loading="lazy"></div></div>
        </div>
      </div>

      <!-- 3. High pressure -->
      <div id="sec-3" class="drd-sec-heading">
        <span class="drd-sec-bar"></span>
        <h2>{{ $b17En ? '3. High-Pressure System (0–35 Bar)' : '3. ระบบลมแรงดันสูง (0–35 Bar)' }}</h2>
      </div>
      <div class="drd-sec-body">
        @if($b17En)
          <p>Testing runs across <strong>0–35 Bar</strong>, so every valve, manifold and fitting is rated for high pressure and long-term reliability.</p>
          <ul>
            <li><strong>6 digital pressure sensors, 6 manual ball valves and 12 solenoid valves</strong> on one manifold panel.</li>
            <li>Custom-bent <strong>stainless-steel tubing</strong> and exhaust <strong>silencers</strong>, routed to fit very tight space.</li>
          </ul>
        @else
          <p>เครื่องทดสอบใช้ช่วงแรงดัน <strong>0–35 Bar</strong> ทีมงานจึงเลือกอุปกรณ์นิวเมติกส์ที่รองรับแรงดันสูงตามข้อกำหนด เพื่อความแข็งแรง ทนทาน และเชื่อถือได้ในระยะยาว</p>
          <ul>
            <li><strong>Digital Pressure Sensor 6 ตัว, Manual Ball Valve 6 ตัว และ Solenoid Valve 12 ตัว</strong> บนแผง Manifold เดียว</li>
            <li>ดัด<strong>ท่อสแตนเลสแรงดันสูง</strong> และติดตั้ง <strong>Silencer</strong> ลดเสียงลมระบาย จัดวางให้เข้ากับพื้นที่ที่จำกัดมาก</li>
          </ul>
        @endif
        <div class="row">
          <div class="col-md-6 mb-3"><div class="drd-gallery-thumb drd-lightbox-trigger" data-src="{{ $b17Img }}06_high_pressure_manifold.jpg" data-caption="{{ $b17Gallery[7][2] }}"><img src="{{ $b17Img }}06_high_pressure_manifold.jpg" alt="{{ $b17Gallery[7][2] }}" loading="lazy"></div></div>
          <div class="col-md-6 mb-3"><div class="drd-gallery-thumb drd-lightbox-trigger" data-src="{{ $b17Img }}10_high_pressure_manifold_top.jpg" data-caption="{{ $b17Gallery[9][2] }}"><img src="{{ $b17Img }}10_high_pressure_manifold_top.jpg" alt="{{ $b17Gallery[9][2] }}" loading="lazy"></div></div>
        </div>
      </div>

      <!-- 4. Philosophy -->
      <div id="sec-4" class="drd-sec-heading">
        <span class="drd-sec-bar"></span>
        <h2>{{ $b17En ? "4. DRD Overhaul Philosophy & What's Next" : '4. แนวคิดงาน Overhaul และก้าวต่อไป' }}</h2>
      </div>
      <div class="drd-sec-body">
        <p>
          @if($b17En)
            An overhaul is more than swapping old parts — the <strong>mechanical, electrical and high-pressure pneumatic systems</strong> must be re-engineered to work as one. Stay tuned for assembly and installation in EP.3!
          @else
            งาน Overhaul ไม่ใช่แค่เปลี่ยนอุปกรณ์เก่าเป็นใหม่ แต่ต้องออกแบบให้<strong>ระบบกลไก ระบบไฟฟ้า และระบบลมแรงดันสูง</strong>ทำงานร่วมกันได้อย่างเหมาะสม ฝากติดตามขั้นตอนประกอบและติดตั้งใน EP. ถัดไปครับ
          @endif
        </p>
      </div>

      <!-- Gallery -->
      <div id="sec-gallery" class="drd-gallery-section">
        <div class="drd-sec-heading">
          <span class="drd-sec-bar"></span>
          <h2>{{ __('blog_ui.article.gallery_title') }}</h2>
        </div>
        <div class="drd-gallery-grid cols-3">
          @foreach($b17Gallery as $g)
            <div class="drd-gallery-item drd-lightbox-trigger" data-src="{{ $b17Img . $g[0] }}" data-caption="{{ $g[2] }}">
              <div class="drd-gallery-thumb">
                <img src="{{ $b17Img . $g[0] }}" alt="{{ $g[2] }}" loading="lazy">
                <span class="drd-gallery-cat">{{ $g[1] }}</span>
              </div>
              <div class="drd-gallery-cap">{{ $g[2] }}</div>
            </div>
          @endforeach
        </div>
      </div>

      @include('frontend.partials.blog_cta')

      <p class="drd-source-note">
        {{ $b17En ? 'Source:' : 'อ้างอิงจาก:' }}
        <a href="https://www.facebook.com/share/p/19R3LdXqyz/" target="_blank" rel="noopener noreferrer">
          {{ $b17En ? 'OVERHAUL ACCUMULATOR LEAK TEST MACHINE – EP.2 (Facebook: DuckRiders)' : 'โพสต์ OVERHAUL ACCUMULATOR LEAK TEST MACHINE – EP.2 เพจ DuckRiders' }}
        </a>
      </p>
    </div>
  </section>
</div>

@include('frontend.partials.section_timeline', [
  'sections' => [
    ['id' => 'sec-1', 'label' => 'Concept 3D'],
    ['id' => 'sec-2', 'label' => $b17En ? 'Control Cabinet' : 'ตู้ Control'],
    ['id' => 'sec-3', 'label' => 'High Pressure'],
    ['id' => 'sec-4', 'label' => 'Overhaul'],
    ['id' => 'sec-gallery', 'label' => __('blog_ui.article.sec_gallery')],
  ]
])
