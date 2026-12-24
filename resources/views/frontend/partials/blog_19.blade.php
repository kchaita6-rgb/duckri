{{-- บทความ #19: เจาะลึกบล็อกลมและด้ามฟรีลม SHIROTA (Made in Japan 100%) — เปรียบเทียบสเปก 5 รุ่น (TSW-416P, TSW-418P, TSW-624P, TSR-320, TSR-480) วิธีดูแลรักษา และศูนย์รวมอะไหล่แท้ --}}
{{--
  Blog #19 — SHIROTA Made in Japan Air Impact Wrenches & Pneumatic Ratchet Wrenches Guide
  Images: /public/backend/img/blogs/blog_19/ (sourced from https://www.facebook.com/ShirotaThailand/)
--}}
@php
  $b19En = app()->getLocale() === 'en';
  $b19Img = '/backend/img/blogs/blog_19/';
  $b19Title = $b19En
    ? 'SHIROTA Made in Japan 100% Air Impact Wrenches & Pneumatic Ratchets: Specs, Maintenance & Genuine Parts Guide'
    : 'เจาะลึกบล็อกลมและด้ามฟรีลม SHIROTA (Made in Japan 100%): เปรียบเทียบสเปก วิธีดูแลรักษา และศูนย์รวมอะไหล่แท้';
  $b19Sub = $b19En
    ? 'Complete buyer and maintenance guide to SHIROTA pneumatic tools (TSW-416P, TSW-418P, TSW-624P, TSR-320, TSR-480)—comparing Twin Hammer torque, air inlet & consumption specs, maintenance tips, and genuine spare parts.'
    : 'คู่มือเลือกใช้บล็อกลมและด้ามฟรีลม SHIROTA (TSW-416P, TSW-418P, TSW-624P, TSR-320, TSR-480) ครบทั้งสเปกระบบ Twin Hammer ขนาดช่องลม ปริมาณลม วิธีดูแลรักษา และภาพประกอบจากเพจ Shirota Thailand';

  $b19Highlights = $b19En
    ? [
        ['fa-certificate', 'Made in Japan 100%', 'Authentic Japanese build quality & durability'],
        ['fa-cogs',        'Twin Hammer',        'High torque (450–1,650 Nm) & low kickback'],
        ['fa-volume-down', 'Quiet & Light',      '1.1–3.3 kg compact design with muffler'],
        ['fa-wrench',      '100% Genuine Parts', 'Exploded parts & repair support for all models'],
      ]
    : [
        ['fa-certificate', 'Made in Japan 100%', 'มาตรฐานญี่ปุ่นแท้ ทนทาน อายุการใช้งานยาวนาน'],
        ['fa-cogs',        'ระบบค้อนคู่ Twin Hammer', 'แรงบิดสูง 450–1,650 N-m แรงสะบัดต่ำ'],
        ['fa-volume-down', 'น้ำหนักเบา เสียงเงียบ', '1.1–3.3 kg พร้อมระบบเก็บเสียง ใช้งานคล่องตัว'],
        ['fa-wrench',      'อะไหล่แท้ 100% ทุกรุ่น', 'มีผังอะไหล่แยกชิ้นและบริการตรวจซ่อมครบวงจร'],
      ];

  $b19Products = [
    [
      'id' => 55,
      'model' => 'TSW-416P',
      'cat' => $b19En ? '1/2" Air Impact Wrench' : 'บล็อกลม 4 หุน (1/2")',
      'drive' => '1/2"',
      'mech' => 'Twin Hammer',
      'torque' => '450 N-m',
      'speed' => $b19En ? 'CW 8,000 / CCW 8,500 rpm' : 'ขวา 8,000 / ซ้าย 8,500 rpm',
      'inlet' => 'NPT 1/4 • 3/8" (9.5mm)',
      'extra' => $b19En ? 'Bolt M18 • 90 PSI' : 'น็อต M18 • 90 PSI',
      'weight' => '1.1 kg',
    ],
    [
      'id' => 56,
      'model' => 'TSW-418P (Best Seller)',
      'cat' => $b19En ? '1/2" Air Impact Wrench' : 'บล็อกลม 4 หุน (1/2")',
      'drive' => '1/2"',
      'mech' => 'Twin Hammer',
      'torque' => '850 N-m',
      'speed' => $b19En ? 'CW 8,000 / CCW 8,500 rpm' : 'ขวา 8,000 / ซ้าย 8,500 rpm',
      'inlet' => 'NPT 1/4 • 3/8" (9.5mm)',
      'extra' => $b19En ? 'Bolt M20 • 90 PSI' : 'น็อต M20 • 90 PSI',
      'weight' => '1.8 kg',
    ],
    [
      'id' => 57,
      'model' => 'TSW-624P (Best Seller)',
      'cat' => $b19En ? '3/4" Air Impact Wrench' : 'บล็อกลม 6 หุน (3/4")',
      'drive' => '3/4"',
      'mech' => 'Twin Hammer',
      'torque' => '1,650 N-m',
      'speed' => $b19En ? 'CW 6,000 / CCW 6,500 rpm' : 'ขวา 6,000 / ซ้าย 6,500 rpm',
      'inlet' => 'NPT 1/4 • 1/2" (12.7mm)',
      'extra' => $b19En ? 'Bolt M24 • 100 PSI' : 'น็อต M24 • 100 PSI',
      'weight' => '3.3 kg',
    ],
    [
      'id' => 58,
      'model' => 'TSR-320',
      'cat' => $b19En ? '3/8" Air Ratchet Wrench' : 'ด้ามฟรีลม 3 หุน (3/8")',
      'drive' => '3/8"',
      'mech' => $b19En ? 'Pneumatic Ratchet' : 'ด้ามฟรีลม',
      'torque' => '0–25 N-m',
      'speed' => '250 rpm',
      'inlet' => '1/4 PT • 3/8" (9.5mm)',
      'extra' => $b19En ? 'Length 165 mm • 0.35 m³/min' : 'ยาว 165 mm • 0.35 m³/min',
      'weight' => '0.50 kg',
    ],
    [
      'id' => 59,
      'model' => 'TSR-480',
      'cat' => $b19En ? '1/2" Air Ratchet Wrench' : 'ด้ามฟรีลม 4 หุน (1/2")',
      'drive' => '1/2"',
      'mech' => $b19En ? 'Pneumatic Ratchet' : 'ด้ามฟรีลม',
      'torque' => '0–85 N-m',
      'speed' => '160 rpm',
      'inlet' => '1/4 PT • 3/8" (9.5mm)',
      'extra' => $b19En ? 'Length 263 mm • 0.45 m³/min' : 'ยาว 263 mm • 0.45 m³/min',
      'weight' => '1.16 kg',
    ],
  ];

  $b19Gallery = [
    [
      '01_shirota_cover.jpg',
      'Official Page',
      $b19En ? 'SHIROTA Made in Japan Air Impact Wrenches Cover (Source: Facebook ShirotaThailand)' : 'แบนเนอร์ SHIROTA Official Made in Japan (ภาพจากเพจ Facebook: Shirota Thailand)',
      'https://www.facebook.com/photo/?fbid=122095101938187803&set=a.122095101962187803',
    ],
    [
      '02_shirota_lineup_half.jpg',
      '3/8" & 1/2"',
      $b19En ? 'SHIROTA 3/8" & 1/2" Air Impact Lineup: TSW-310P, TSW-418P, TSW-416P, TSW-414P (Source: Facebook ShirotaThailand)' : 'ตารางสเปกบล็อกลม 3 หุน & 4 หุน: TSW-310P, TSW-418P, TSW-416P, TSW-414P (ภาพจากเพจ Shirota Thailand)',
      'https://www.facebook.com/photo/?fbid=122120399060187803&set=pb.61555634094477.-2207520000',
    ],
    [
      '03_shirota_lineup_ratchet.jpg',
      '3/4" & Ratchet',
      $b19En ? 'SHIROTA 3/4" & Air Ratchet Lineup: TSW-620P, TSW-624P, TSR-320, TSR-480 (Source: Facebook ShirotaThailand)' : 'ตารางสเปกบล็อกลม 6 หุน & ด้ามฟรีลม: TSW-620P, TSW-624P, TSR-320, TSR-480 (ภาพจากเพจ Shirota Thailand)',
      'https://www.facebook.com/photo.php?fbid=122120399048187803&set=pb.61555634094477.-2207520000&type=3',
    ],
    [
      '04_shirota_parts_banner.jpg',
      'Parts Center',
      $b19En ? 'SHIROTA Made in Japan Genuine Spare Parts Center (Source: Facebook ShirotaThailand)' : 'ศูนย์รวมอะไหล่แท้ SHIROTA Made in Japan (ภาพจากเพจ Facebook: Shirota Thailand)',
      'https://www.facebook.com/photo.php?fbid=122110771190187803&set=pb.61555634094477.-2207520000&type=3',
    ],
    [
      '05_shirota_parts_tsw418p.jpg',
      'TSW-418P Parts',
      $b19En ? 'TSW-418P Numbered Exploded Parts Diagram (Source: Facebook ShirotaThailand)' : 'ผังอะไหล่แยกชิ้นรุ่น TSW-418P ครบทุกหมายเลข (ภาพจากเพจ Facebook: Shirota Thailand)',
      'https://www.facebook.com/photo.php?fbid=122130959252187803&set=pb.61555634094477.-2207520000&type=3',
    ],
    [
      '06_shirota_service_teardown.jpg',
      'Maintenance',
      $b19En ? 'Workshop Maintenance & Internal Inspection of Twin Hammer & Rotor Vanes (Source: Facebook ShirotaThailand)' : 'ภาพงานตรวจเช็กและซ่อมบำรุงชุดค้อนคู่ Twin Hammer และใบพัดโรเตอร์ (ภาพจากเพจ Shirota Thailand)',
      'https://www.facebook.com/ShirotaThailand/posts/pfbid02eXnk7fpmKppptH5XC1RVafnki9cjFvtaXotd4x6iMYkJS8DeNTH5YyR4RfabtSoyl',
    ],
    [
      '07_shirota_delivery_boxes.jpg',
      'Delivery',
      $b19En ? 'Genuine SHIROTA Impact Wrench Packaging Ready for Customer Dispatch (Source: Facebook ShirotaThailand)' : 'แพ็กเกจสินค้าแท้ SHIROTA Made in Japan เตรียมจัดส่งถึงลูกค้า (ภาพจากเพจ Shirota Thailand)',
      'https://www.facebook.com/ShirotaThailand/posts/pfbid0V7QsQwnU898ioMudQ4T1s1kLZRfyrm8nGjwt7R2daYmqqxW5hDsyA7p6EK58QRA1l',
    ],
  ];
@endphp

{{-- โครงสร้างบทความ #19: Hero Banner, จุดเด่น SHIROTA, ตารางเทียบสเปก 5 รุ่น, วิธีดูแลรักษา/อะไหล่ และแกลเลอรี --}}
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
            <span class="drd-breadcrumb-tag">SHIROTA JAPAN</span>
          </nav>
          <h1 class="drd-hero-title">{{ $b19Title }}</h1>
          <p class="drd-hero-subtitle">{{ $b19Sub }}</p>
          <div class="drd-hero-meta">
            <span class="drd-hero-meta-item"><i class="fa fa-calendar-o"></i> {{ $b19En ? '15 Dec 2026' : '15 ธ.ค. 2569' }}</span>
            <span class="drd-hero-meta-divider">|</span>
            <span class="drd-hero-meta-item"><i class="fa fa-user-circle-o"></i> {{ __('blog_ui.article.by_team') }}</span>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="drd-hero-media drd-lightbox-trigger" data-src="{{ $b19Img }}01_shirota_cover.jpg" data-caption="{{ $b19Gallery[0][2] }}">
            <img src="{{ $b19Img }}01_shirota_cover.jpg" alt="{{ $b19Title }}">
            <span class="drd-hero-badge"><i class="fa fa-wrench mr-1"></i> SHIROTA Japan</span>
          </div>
          <div class="text-right mt-1" style="font-size: 0.78rem; color: #64748b;">
            {{ $b19En ? 'Image source:' : 'ที่มาภาพ:' }}
            <a href="{{ $b19Gallery[0][3] }}" target="_blank" rel="noopener noreferrer" style="color: #0d9444; text-decoration: underline;">Facebook: Shirota Thailand</a>
          </div>
        </div>
      </div>
    </div>
  </header>

  <section class="drd-main-section">
    <div class="container">
      <p class="drd-lead">
        @if($b19En)
          In automotive workshops, tire service bays, and heavy-duty industrial assembly lines, choosing a reliable air impact wrench or pneumatic ratchet directly impacts fastening speed, operator fatigue, and long-term maintenance costs. <strong>SHIROTA (Made in Japan 100%)</strong>—imported into Thailand by Thai Seng International (Thailand) Co., Ltd. and distributed with engineering consultation by <strong>Duck Riders Development Co., Ltd. (DRD)</strong>—is widely trusted for its lightweight ergonomics, quiet muffler design, high Twin Hammer torque, and complete spare parts availability.
        @else
          ในอู่ซ่อมบำรุงรถยนต์ ศูนย์บริการยางรถบรรทุก และสายการประกอบในโรงงานอุตสาหกรรม การเลือกใช้ <strong>บล็อกลม (Air Impact Wrench)</strong> และ <strong>ด้ามฟรีลม (Pneumatic Ratchet Wrench)</strong> ที่มีคุณภาพส่งผลโดยตรงต่อความเร็วในการขันน็อต ความปลอดภัยของช่าง และต้นทุนซ่อมบำรุงระยะยาว แบรนด์ <strong>SHIROTA (ชิโรต้า) Made in Japan 100%</strong> เป็นหนึ่งในแบรนด์เครื่องมือลมญี่ปุ่นที่ได้รับความไว้วางใจจากช่างมืออาชีพทั่วประเทศ ด้วยจุดเด่นด้านความทนทาน น้ำหนักเบา ระบบเก็บเสียง แรงบิดสูง และมีอะไหล่แท้รองรับทุกรุ่น
        @endif
      </p>

      <div class="drd-mark-strip cols-4">
        @foreach($b19Highlights as $i => $h)
          <div class="drd-mark-card">
            <span class="drd-mark-num">{{ $i + 1 }}</span>
            <i class="fa {{ $h[0] }} drd-mark-icon" style="font-size:22px;" aria-hidden="true"></i>
            <div class="drd-mark-title">{{ $h[1] }}</div>
            <div class="drd-mark-sub">{{ $h[2] }}</div>
          </div>
        @endforeach
      </div>

      <!-- 1. Brand Overview & Highlights from Facebook ShirotaThailand -->
      <div id="sec-1" class="drd-sec-heading">
        <span class="drd-sec-bar"></span>
        <h2>{{ $b19En ? '1. Why Workshops Choose SHIROTA (Made in Japan 100%)' : '1. จุดเด่นของเครื่องมือลม SHIROTA จากข้อมูลทางการและเพจ Shirota Thailand' }}</h2>
      </div>
      <div class="drd-sec-body">
        @if($b19En)
          <p>
            According to the official <a href="https://www.facebook.com/ShirotaThailand/" target="_blank" rel="noopener noreferrer">Shirota Thailand Facebook Page</a> (operated by Thai Seng International (Thailand) Co., Ltd.), SHIROTA pneumatic tools are engineered <strong>100% in Japan</strong> and stand out across six core pillars:
          </p>
          <ul>
            <li><strong>High Durability &amp; Twin Hammer Power:</strong> Built with precision Twin Hammer mechanisms delivering high fastening torque with low operator kickback (<a href="https://www.facebook.com/ShirotaThailand/posts/pfbid0MceT2tYaSjfhgrmf11sBdcyxYPqPpo617aPU51FCJM42FFa7v9nvkmoDJvp1wrDcl" target="_blank" rel="noopener noreferrer">Source: Shirota Thailand Facebook Post</a>).</li>
            <li><strong>Lightweight &amp; Noise-Reducing Design:</strong> Integrated muffler system keeps workshop noise low while compact housings reduce wrist fatigue during continuous work.</li>
            <li><strong>Proven Field Satisfaction:</strong> Real workshop users report long-term fleet adoption—for example, a customer review on <a href="https://www.facebook.com/reel/2062479091144918/" target="_blank" rel="noopener noreferrer">Shirota Thailand Reel (4 June)</a> noted: <em>&ldquo;This brand works really well; our shop already uses 5 units.&rdquo;</em></li>
            <li><strong>Cost-Effective &amp; Backed by Fast After-Sales Service:</strong> Competitive pricing paired with fast nationwide delivery and ready-to-ship genuine spare parts (<a href="https://www.facebook.com/ShirotaThailand/posts/pfbid0V7QsQwnU898ioMudQ4T1s1kLZRfyrm8nGjwt7R2daYmqqxW5hDsyA7p6EK58QRA1l" target="_blank" rel="noopener noreferrer">Source: Shirota Thailand Delivery Post</a>).</li>
          </ul>
        @else
          <p>
            อ้างอิงข้อมูลจากเพจ Facebook ทางการ <a href="https://www.facebook.com/ShirotaThailand/" target="_blank" rel="noopener noreferrer">Shirota Thailand</a> (ภายใต้การนำเข้าของ บริษัท ไทยเส็ง อินเตอร์เนชั่นแนล (ประเทศไทย) จำกัด) เครื่องมือลม SHIROTA ผลิตจากประเทศญี่ปุ่น 100% (<strong>Made in Japan 100%</strong>) และมีจุดเด่นที่ผู้ใช้งานจริงแนะนำต่อ ได้แก่:
          </p>
          <ul>
            <li><strong>ทนทาน คุณภาพดีเยี่ยม ระบบค้อนคู่ (Twin Hammer):</strong> ให้แรงบิดสูง แรงสะบัดผู้ใช้ต่ำ เหมาะทั้งงานเบาและงานหนัก (<a href="https://www.facebook.com/ShirotaThailand/posts/pfbid0MceT2tYaSjfhgrmf11sBdcyxYPqPpo617aPU51FCJM42FFa7v9nvkmoDJvp1wrDcl" target="_blank" rel="noopener noreferrer">อ้างอิง: โพสต์เพจ Shirota Thailand</a>)</li>
            <li><strong>ใช้งานง่าย น้ำหนักเบา พร้อมระบบเก็บเสียง:</strong> ตัวเครื่องดีไซน์ทันสมัย กระชับมือ ลดเสียงรบกวนและลดความเมื่อยล้าเมื่อใช้งานต่อเนื่อง</li>
            <li><strong>เสียงตอบรับจากผู้ใช้งานจริง:</strong> ในคอมเมนต์บน <a href="https://www.facebook.com/reel/2062479091144918/" target="_blank" rel="noopener noreferrer">Reels เพจ Shirota Thailand (4 มิ.ย.)</a> มีร้านซ่อมบำรุงยืนยันการใช้งานจริงว่า <em>&ldquo;ใช้ดีจริงแบรนด์นี้ที่ร้านใช้มา 5 ตัวแล้วค่ะ&rdquo;</em></li>
            <li><strong>คุ้มค่าและมีบริการหลังการขายพร้อมอะไหล่:</strong> ราคาประหยัดเมื่อเทียบกับสเปกญี่ปุ่นแท้ พร้อมจัดส่งรวดเร็วทั่วประเทศ (<a href="https://www.facebook.com/ShirotaThailand/posts/pfbid0V7QsQwnU898ioMudQ4T1s1kLZRfyrm8nGjwt7R2daYmqqxW5hDsyA7p6EK58QRA1l" target="_blank" rel="noopener noreferrer">อ้างอิง: โพสต์จัดส่งสินค้าเพจ Shirota Thailand</a>) และมีอะไหล่พร้อมซัพพอร์ตไม่ต้องรอนาน</li>
          </ul>
        @endif
      </div>

      <!-- 2. Lineup Comparison (5 Models available at DRD) -->
      <div id="sec-2" class="drd-sec-heading">
        <span class="drd-sec-bar"></span>
        <h2>{{ $b19En ? '2. Specification Comparison: 5 Popular SHIROTA Models at DRD' : '2. เปรียบเทียบสเปกบล็อกลมและด้ามฟรีลม SHIROTA ทั้ง 5 รุ่นยอดนิยม' }}</h2>
      </div>
      <div class="drd-sec-body">
        <p>
          @if($b19En)
            Below is the combined technical specification table built from SHIROTA&rsquo;s official training catalog, importer datasheet (<a href="https://www.thaiseng.co.th" target="_blank" rel="noopener noreferrer">thaiseng.co.th</a>), and <a href="https://www.facebook.com/ShirotaThailand/photos" target="_blank" rel="noopener noreferrer">Shirota Thailand Facebook</a> lineup infographics:
          @else
            ตารางด้านล่างรวบรวมสเปกเชิงเทคนิคจากเอกสารอบรม SHIROTA, ข้อมูลผู้นำเข้า (<a href="https://www.thaiseng.co.th" target="_blank" rel="noopener noreferrer">thaiseng.co.th</a>) และตารางแนะนำสินค้าจาก <a href="https://www.facebook.com/ShirotaThailand/photos" target="_blank" rel="noopener noreferrer">เพจ Shirota Thailand</a> เพื่อให้เปรียบเทียบและเลือกรุ่นที่เหมาะกับหน้างานได้ทันที:
          @endif
        </p>

        <div class="table-responsive shadow-sm rounded border bg-white mb-4">
          <table class="table table-hover table-bordered mb-0" style="font-size: 0.9rem;">
            <thead class="thead-light">
              <tr>
                <th>{{ $b19En ? 'Model' : 'รุ่น (Model)' }}</th>
                <th>{{ $b19En ? 'Category' : 'ประเภท' }}</th>
                <th>{{ $b19En ? 'Mechanism' : 'ระบบ' }}</th>
                <th>{{ $b19En ? 'Max Torque' : 'แรงบิดสูงสุด' }}</th>
                <th>{{ $b19En ? 'Free Speed' : 'ความเร็วรอบ' }}</th>
                <th>{{ $b19En ? 'Inlet & Hose' : 'ช่องลม / สายลม' }}</th>
                <th>{{ $b19En ? 'Key Spec' : 'ข้อมูลเสริม' }}</th>
                <th>{{ $b19En ? 'Weight' : 'น้ำหนัก' }}</th>
                <th class="text-center">{{ $b19En ? 'Details' : 'ดูสินค้า' }}</th>
              </tr>
            </thead>
            <tbody>
              @foreach($b19Products as $p)
                <tr>
                  <td><strong>{{ $p['model'] }}</strong></td>
                  <td>{{ $p['cat'] }}</td>
                  <td>{{ $p['mech'] }}</td>
                  <td><strong style="color:#0d9444;">{{ $p['torque'] }}</strong></td>
                  <td>{{ $p['speed'] }}</td>
                  <td>{{ $p['inlet'] }}</td>
                  <td>{{ $p['extra'] }}</td>
                  <td>{{ $p['weight'] }}</td>
                  <td class="text-center">
                    <a href="/product/{{ $p['id'] }}" class="btn btn-sm btn-outline-success">{{ $b19En ? 'View Spec' : 'ดูสเปก' }}</a>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <div class="drd-gallery-thumb drd-lightbox-trigger" data-src="{{ $b19Img }}02_shirota_lineup_half.jpg" data-caption="{{ $b19Gallery[1][2] }}">
              <img src="{{ $b19Img }}02_shirota_lineup_half.jpg" alt="{{ $b19Gallery[1][2] }}" loading="lazy">
            </div>
            <div class="small text-muted mt-2">
              {{ $b19En ? 'SHIROTA 3/8" & 1/2" Impact Wrench Lineup — Source:' : 'สเปกบล็อกลม 3 หุน และ 4 หุน (TSW-416P, TSW-418P) — ที่มาภาพ:' }}
              <a href="{{ $b19Gallery[1][3] }}" target="_blank" rel="noopener noreferrer">Facebook Shirota Thailand (14 ก.พ. 2024)</a>
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <div class="drd-gallery-thumb drd-lightbox-trigger" data-src="{{ $b19Img }}03_shirota_lineup_ratchet.jpg" data-caption="{{ $b19Gallery[2][2] }}">
              <img src="{{ $b19Img }}03_shirota_lineup_ratchet.jpg" alt="{{ $b19Gallery[2][2] }}" loading="lazy">
            </div>
            <div class="small text-muted mt-2">
              {{ $b19En ? 'SHIROTA 3/4" & Air Ratchet Lineup (note: TSR-320 actual torque is 0–25 Nm and TSR-480 is 0–85 Nm) — Source:' : 'สเปกบล็อกลม 6 หุน และด้ามฟรีลม (หมายเหตุ: ค่าทอร์คจริง TSR-320 คือ 0–25 Nm และ TSR-480 คือ 0–85 Nm) — ที่มาภาพ:' }}
              <a href="{{ $b19Gallery[2][3] }}" target="_blank" rel="noopener noreferrer">Facebook Shirota Thailand (14 ก.พ. 2024)</a>
            </div>
          </div>
        </div>
      </div>

      <!-- 3. Maintenance, Troubleshooting & Genuine Spare Parts -->
      <div id="sec-3" class="drd-sec-heading">
        <span class="drd-sec-bar"></span>
        <h2>{{ $b19En ? '3. Proper Maintenance, Low-Power Troubleshooting & Genuine Spare Parts' : '3. วิธีดูแลรักษา แก้ปัญหาบล็อกลมไม่มีแรง และศูนย์รวมอะไหล่แท้' }}</h2>
      </div>
      <div class="drd-sec-body">
        @if($b19En)
          <p>
            To keep your SHIROTA impact wrench or air ratchet delivering peak torque for years, follow the official SHIROTA maintenance checklist alongside the after-sales repair guidelines shared on <a href="https://www.facebook.com/ShirotaThailand/" target="_blank" rel="noopener noreferrer">Shirota Thailand</a>:
          </p>
          <ul>
            <li><strong>Daily Lubrication:</strong> Add <strong>2–3 drops of ISO VG 10 or VG 32 hydraulic oil</strong> into the air inlet twice daily (morning and evening) to protect rotor vanes and hammers.</li>
            <li><strong>Clean, Regulated Air Supply:</strong> Drain air-compressor moisture traps 1–2 times daily and maintain rated pressure (<strong>90 PSI</strong> for 1/2&quot;, <strong>100 PSI</strong> for 3/4&quot;, <strong>120 PSI</strong> for 1&quot;).</li>
            <li><strong>Smart Operation:</strong> Start brand-new tools at power setting 1–2, never hammer continuously for more than 10 seconds, and avoid loose/worn sockets.</li>
            <li><strong>Troubleshooting &amp; Complete Overhaul Parts:</strong> As shown on <a href="https://www.facebook.com/reel/969633518802791/" target="_blank" rel="noopener noreferrer">Shirota Thailand&rsquo;s troubleshooting Reel</a> and <a href="https://www.facebook.com/ShirotaThailand/posts/pfbid02eXnk7fpmKppptH5XC1RVafnki9cjFvtaXotd4x6iMYkJS8DeNTH5YyR4RfabtSoyl" target="_blank" rel="noopener noreferrer">maintenance post</a>, loss of torque is commonly caused by dry/worn rotor vanes, moisture buildup, or worn Twin Hammer jaws—all of which can be serviced quickly using <a href="https://www.facebook.com/photo.php?fbid=122130959252187803&set=pb.61555634094477.-2207520000&type=3" target="_blank" rel="noopener noreferrer">SHIROTA numbered exploded parts diagrams</a>.</li>
          </ul>
        @else
          <p>
            เพื่อให้บล็อกลมและด้ามฟรีลม SHIROTA คงแรงบิดได้เต็มประสิทธิภาพและใช้งานได้ยาวนาน ควรปฏิบัติตามคู่มือการดูแลรักษามาตรฐาน SHIROTA ร่วมกับแนวทางตรวจซ่อมจากเพจ <a href="https://www.facebook.com/ShirotaThailand/" target="_blank" rel="noopener noreferrer">Shirota Thailand</a> ดังนี้:
          </p>
          <ul>
            <li><strong>หยอดน้ำมันหล่อลื่นสม่ำเสมอ:</strong> หยอดน้ำมันไฮดรอลิก <strong>เบอร์ 10 หรือ เบอร์ 32</strong> ทางรูเติมลมครั้งละ <strong>2–3 หยด วันละ 2 ครั้ง (เช้า/เย็น)</strong> เพื่อหล่อลื่นใบพัดโรเตอร์และชุดค้อน</li>
            <li><strong>คุมความชื้นและแรงดันลม:</strong> เดรนน้ำทิ้งที่ตัวดักน้ำของปั๊มลมอย่างน้อยวันละ 1–2 ครั้ง และใช้แรงดันลมไม่เกินมาตรฐาน (<strong>4 หุน = 90 PSI, 6 หุน = 100 PSI, 1 นิ้ว = 120 PSI</strong>)</li>
            <li><strong>ใช้งานอย่างถูกวิธี:</strong> เมื่อแกะกล่องเริ่มใช้งานใหม่ควรตั้งแรงปรับแค่เบอร์ 1–2, ไม่ควรยิงแช่เกิน 10 วินาที, และไม่ใช้ลูกบล็อกที่หลวม</li>
            <li><strong>แก้ปัญหาบล็อกลมไม่มีแรง &amp; อะไหล่แท้ครบทุกเบอร์:</strong> จากคลิปแนะนำหน้างาน (<a href="https://www.facebook.com/reel/969633518802791/" target="_blank" rel="noopener noreferrer">Reels: ปัญหาบล็อกลมไม่มีแรง แก้ยังไง?</a>) และ<a href="https://www.facebook.com/ShirotaThailand/posts/pfbid02eXnk7fpmKppptH5XC1RVafnki9cjFvtaXotd4x6iMYkJS8DeNTH5YyR4RfabtSoyl" target="_blank" rel="noopener noreferrer">โพสต์งานตรวจซ่อมบำรุง</a> อาการแรงตกมักเกิดจากใบพัดโรเตอร์สึก ฝืดจากสนิม/น้ำในลม หรือชุดค้อนคู่สึกหรอ ซึ่งสามารถสั่งเปลี่ยนอะไหล่แท้ 100% ตามเบอร์จาก<a href="https://www.facebook.com/photo.php?fbid=122130959252187803&set=pb.61555634094477.-2207520000&type=3" target="_blank" rel="noopener noreferrer">ผังอะไหล่ SHIROTA Parts List</a> ได้ทุกรุ่น</li>
          </ul>
        @endif

        <div class="row">
          <div class="col-md-6 mb-3">
            <div class="drd-gallery-thumb drd-lightbox-trigger" data-src="{{ $b19Img }}05_shirota_parts_tsw418p.jpg" data-caption="{{ $b19Gallery[4][2] }}">
              <img src="{{ $b19Img }}05_shirota_parts_tsw418p.jpg" alt="{{ $b19Gallery[4][2] }}" loading="lazy">
            </div>
            <div class="small text-muted mt-2">
              {{ $b19En ? 'TSW-418P Exploded Parts List — Source:' : 'ผังอะไหล่แยกชิ้นรุ่น TSW-418P — ที่มาภาพ:' }}
              <a href="{{ $b19Gallery[4][3] }}" target="_blank" rel="noopener noreferrer">Facebook Shirota Thailand (15 มี.ค. 2024)</a>
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <div class="drd-gallery-thumb drd-lightbox-trigger" data-src="{{ $b19Img }}06_shirota_service_teardown.jpg" data-caption="{{ $b19Gallery[5][2] }}">
              <img src="{{ $b19Img }}06_shirota_service_teardown.jpg" alt="{{ $b19Gallery[5][2] }}" loading="lazy" style="max-height: 360px; object-fit: cover;">
            </div>
            <div class="small text-muted mt-2">
              {{ $b19En ? 'Twin Hammer & 6-vane rotor overhaul inspection — Source:' : 'ภาพถอดเช็กชุดค้อนคู่ Twin Hammer และใบพัด 6 แผ่น — ที่มาภาพ:' }}
              <a href="{{ $b19Gallery[5][3] }}" target="_blank" rel="noopener noreferrer">Facebook Shirota Thailand (28 เม.ย.)</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Gallery -->
      <div id="sec-gallery" class="drd-gallery-section">
        <div class="drd-sec-heading">
          <span class="drd-sec-bar"></span>
          <h2>{{ $b19En ? '4. Photo Gallery (From Official Shirota Thailand Facebook)' : '4. ภาพประกอบสินค้า อะไหล่ และงานบริการ (จากเพจ Shirota Thailand)' }}</h2>
        </div>
        <div class="drd-gallery-grid cols-3">
          @foreach($b19Gallery as $g)
            <div class="drd-gallery-item">
              <div class="drd-gallery-thumb drd-lightbox-trigger" data-src="{{ $b19Img . $g[0] }}" data-caption="{{ $g[2] }}">
                <img src="{{ $b19Img . $g[0] }}" alt="{{ $g[2] }}" loading="lazy">
                <span class="drd-gallery-cat">{{ $g[1] }}</span>
              </div>
              <div class="drd-gallery-cap">
                {{ $g[2] }}
                <div class="mt-1"><a href="{{ $g[3] }}" target="_blank" rel="noopener noreferrer" style="font-size: 0.78rem; color: #0d9444;">{{ $b19En ? 'Facebook Source ↗' : 'ลิงก์ต้นฉบับ Facebook ↗' }}</a></div>
              </div>
            </div>
          @endforeach
        </div>
      </div>

      @include('frontend.partials.blog_cta', [
        'ctaUrl' => '/products?type=shirota',
        'ctaLabel' => $b19En ? 'Browse All SHIROTA Air Tools' : 'ดูสินค้า SHIROTA ทั้งหมด',
      ])

      <div id="sec-ref" class="drd-source-note text-left p-3 bg-light rounded border mt-4">
        <strong>{{ $b19En ? 'References & Attribution:' : 'แหล่งอ้างอิงข้อมูลและภาพประกอบ (References):' }}</strong>
        <ul class="mb-0 mt-2 pl-3" style="font-size: 0.88rem; line-height: 1.75;">
          <li>
            <strong>Facebook Official Page:</strong>
            <a href="https://www.facebook.com/ShirotaThailand/" target="_blank" rel="noopener noreferrer">Shirota Thailand (https://www.facebook.com/ShirotaThailand/)</a> —
            {{ $b19En
              ? 'Page intro, brand benefits, customer review comment, delivery & service photos, lineup charts, and spare parts diagrams:'
              : 'ข้อมูลแนะนำแบรนด์ คำยืนยันจากผู้ใช้งานจริง ภาพงานบริการ/จัดส่ง อินโฟกราฟิกสเปก และผังอะไหล่:' }}
            <a href="https://www.facebook.com/ShirotaThailand/posts/pfbid0MceT2tYaSjfhgrmf11sBdcyxYPqPpo617aPU51FCJM42FFa7v9nvkmoDJvp1wrDcl" target="_blank" rel="noopener noreferrer">{{ $b19En ? 'Brand Benefits Post' : 'โพสต์จุดเด่นแบรนด์' }}</a> |
            <a href="https://www.facebook.com/photo/?fbid=122120399060187803&set=pb.61555634094477.-2207520000" target="_blank" rel="noopener noreferrer">Lineup 3/8&quot;&ndash;1/2&quot;</a> |
            <a href="https://www.facebook.com/photo.php?fbid=122120399048187803&set=pb.61555634094477.-2207520000&type=3" target="_blank" rel="noopener noreferrer">Lineup 3/4&quot; &amp; Ratchet</a> |
            <a href="https://www.facebook.com/photo.php?fbid=122110771190187803&set=pb.61555634094477.-2207520000&type=3" target="_blank" rel="noopener noreferrer">{{ $b19En ? 'Spare Parts Center' : 'ศูนย์รวมอะไหล่แท้' }}</a> |
            <a href="https://www.facebook.com/photo.php?fbid=122130959252187803&set=pb.61555634094477.-2207520000&type=3" target="_blank" rel="noopener noreferrer">TSW-418P Parts List</a> |
            <a href="https://www.facebook.com/ShirotaThailand/posts/pfbid02eXnk7fpmKppptH5XC1RVafnki9cjFvtaXotd4x6iMYkJS8DeNTH5YyR4RfabtSoyl" target="_blank" rel="noopener noreferrer">{{ $b19En ? 'Maintenance Post' : 'โพสต์ซ่อมบำรุง' }}</a> |
            <a href="https://www.facebook.com/ShirotaThailand/posts/pfbid0V7QsQwnU898ioMudQ4T1s1kLZRfyrm8nGjwt7R2daYmqqxW5hDsyA7p6EK58QRA1l" target="_blank" rel="noopener noreferrer">{{ $b19En ? 'Delivery Post' : 'โพสต์จัดส่งสินค้า' }}</a> |
            <a href="https://www.facebook.com/reel/1624488258773388/" target="_blank" rel="noopener noreferrer">Reel TSW-416P</a> |
            <a href="https://www.facebook.com/reel/969633518802791/" target="_blank" rel="noopener noreferrer">{{ $b19En ? 'Reel Low Power Fix' : 'Reel แก้ปัญหาบล็อกลมไม่มีแรง' }}</a> |
            <a href="https://www.facebook.com/reel/2062479091144918/" target="_blank" rel="noopener noreferrer">{{ $b19En ? 'Reel Review' : 'Reel รีวิวผู้ใช้' }}</a>
          </li>
          <li>
            <strong>{{ $b19En ? 'Importer Technical Datasheets:' : 'ข้อมูลจำเพาะทางเทคนิคจากผู้นำเข้า:' }}</strong>
            Thai Seng International (Thailand) Co., Ltd. (<a href="https://www.thaiseng.co.th" target="_blank" rel="noopener noreferrer">thaiseng.co.th</a>) — {{ $b19En ? 'Air inlet (NPT 1/4, 1/4 PT), air hose size, and air consumption (0.35 / 0.45 m³/min) specs.' : 'ข้อมูลขนาดช่องลม (NPT 1/4, 1/4 PT) ขนาดสายลม และปริมาณการใช้ลม (0.35 / 0.45 m³/min)' }}
          </li>
          <li>
            <strong>{{ $b19En ? 'SHIROTA Training Catalog:' : 'เอกสารอบรม SHIROTA:' }}</strong>
            {{ $b19En ? 'Recommended air pressure standards (90 / 100 / 120 PSI) and daily hydraulic oil maintenance instructions.' : 'มาตรฐานแรงดันลม (90 / 100 / 120 PSI) และวิธีดูแลรักษาประจำวัน' }}
          </li>
        </ul>
      </div>
    </div>
  </section>
</div>

@include('frontend.partials.section_timeline', [
  'sections' => [
    ['id' => 'sec-1', 'label' => $b19En ? 'Why SHIROTA' : 'จุดเด่น SHIROTA'],
    ['id' => 'sec-2', 'label' => $b19En ? '5 Models Specs' : 'เปรียบเทียบ 5 รุ่น'],
    ['id' => 'sec-3', 'label' => $b19En ? 'Care & Parts' : 'ดูแลรักษา & อะไหล่'],
    ['id' => 'sec-gallery', 'label' => __('blog_ui.article.sec_gallery')],
    ['id' => 'sec-ref', 'label' => $b19En ? 'References' : 'แหล่งอ้างอิง'],
  ]
])
