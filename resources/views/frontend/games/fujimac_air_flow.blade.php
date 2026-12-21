{{-- มินิเกม FujiMAC Air Flow (หน้า HTML เต็มในตัวสำหรับฝัง iframe) — เกม 2D Puzzle ต่อสายยางเติมอากาศจากปั๊มลม FujiMAC พร้อมจำลองแรงดันลม เสียง Web Audio และ 5 ด่านท้าทาย --}}
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
  <title>FujiMAC Air Flow — เกมต่อสายยางเติมอากาศ | Duck Riders</title>
  <meta name="description" content="เกม 2D Puzzle ต่อสายยางเติมอากาศจากปั๊มลม FujiMAC พร้อมระบบจำลองแรงดันลมแบบเรียลไทม์ เสียงเอฟเฟกต์ และ 5 ด่านท้าทาย" />
  <link rel="canonical" href="https://www.duckriders.co.th/games/fujimac-air-flow" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;500;600;700&display=swap" rel="stylesheet" />
  {{-- ชุดสไตล์ CSS ของเกม FujiMAC Air Flow --}}
  <style>
    :root {
      --bg-workshop: #eef3f8;
      --panel-bg: #ffffff;
      --slate-900: #0f172a;
      --slate-700: #334155;
      --slate-500: #64748b;
      --slate-200: #e2e8f0;
      --cyan-main: #00a8e8;
      --cyan-light: #e0f5ff;
      --cyan-dark: #0077b6;
      --red-accent: #e63946;
      --red-light: #ffe5e7;
      --green-ok: #10b981;
      --green-light: #d1fae5;
      --shadow-sm: 0 2px 8px rgba(15, 23, 42, 0.06);
      --shadow-md: 0 8px 24px rgba(15, 23, 42, 0.1);
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      -webkit-tap-highlight-color: transparent;
      user-select: none;
    }

    html, body {
      width: 100%;
      height: 100%;
      overflow: hidden;
      font-family: 'Kanit', -apple-system, BlinkMacSystemFont, sans-serif;
      background: radial-gradient(circle at top, #f8fbff 0%, #e6eef6 100%);
      color: var(--slate-900);
    }

    .app-shell {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: space-between;
      width: 100%;
      height: 100dvh;
      max-width: 960px;
      margin: 0 auto;
      padding: 10px 14px 12px;
      gap: 8px;
    }

    /* Top Header */
    .header {
      width: 100%;
      background: var(--panel-bg);
      border: 1px solid var(--slate-200);
      border-radius: 16px;
      padding: 8px 14px;
      box-shadow: var(--shadow-sm);
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .brand-badge {
      width: 34px;
      height: 34px;
      border-radius: 10px;
      background: linear-gradient(135deg, #ffffff 0%, #e0f5ff 100%);
      border: 2px solid var(--cyan-main);
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      flex-shrink: 0;
    }

    .brand-badge::after {
      content: '';
      width: 14px;
      height: 14px;
      border-radius: 50%;
      border: 2.5px solid var(--cyan-main);
      box-shadow: 0 0 0 2px rgba(0, 168, 232, 0.25);
    }

    .brand-title {
      font-size: 1.15rem;
      font-weight: 700;
      letter-spacing: -0.01em;
      line-height: 1.1;
    }

    .brand-title .fuji {
      color: var(--red-accent);
    }

    .brand-title .flow {
      color: var(--cyan-dark);
    }

    .brand-sub {
      font-size: 0.72rem;
      color: var(--slate-500);
      font-weight: 400;
    }

    .level-pills {
      display: flex;
      align-items: center;
      gap: 5px;
      flex-wrap: wrap;
    }

    .pill-btn {
      border: 1.5px solid var(--slate-200);
      background: #f8fafc;
      color: var(--slate-700);
      font-family: inherit;
      font-size: 0.8rem;
      font-weight: 600;
      padding: 5px 10px;
      border-radius: 999px;
      cursor: pointer;
      transition: all 0.18s ease;
    }

    .pill-btn:hover {
      border-color: var(--cyan-main);
      color: var(--cyan-dark);
    }

    .pill-btn.active {
      background: linear-gradient(135deg, var(--cyan-main), var(--cyan-dark));
      border-color: var(--cyan-dark);
      color: #ffffff;
      box-shadow: 0 3px 10px rgba(0, 168, 232, 0.35);
    }

    .pill-btn.cleared:not(.active) {
      background: var(--green-light);
      border-color: #6ee7b7;
      color: #065f46;
    }

    .header-actions {
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .action-btn {
      border: 1.5px solid var(--slate-200);
      background: #ffffff;
      color: var(--slate-700);
      font-family: inherit;
      font-size: 0.8rem;
      font-weight: 600;
      padding: 6px 11px;
      border-radius: 10px;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      transition: all 0.15s ease;
      box-shadow: 0 2px 4px rgba(15, 23, 42, 0.04);
    }

    .action-btn:hover {
      background: #f1f5f9;
      border-color: #cbd5e1;
      transform: translateY(-1px);
    }

    .action-btn:active {
      transform: translateY(0);
    }

    /* Status Bar */
    .status-bar {
      width: 100%;
      background: var(--panel-bg);
      border: 1px solid var(--slate-200);
      border-radius: 14px;
      padding: 8px 14px;
      box-shadow: var(--shadow-sm);
      display: grid;
      grid-template-columns: auto 1fr auto;
      align-items: center;
      gap: 12px;
    }

    .stat-chip {
      display: flex;
      align-items: center;
      gap: 6px;
      font-size: 0.86rem;
      font-weight: 500;
      color: var(--slate-700);
      white-space: nowrap;
    }

    .stat-chip strong {
      color: var(--slate-900);
      font-weight: 700;
    }

    .pressure-wrap {
      display: flex;
      flex-direction: column;
      gap: 4px;
      min-width: 130px;
    }

    .pressure-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      font-size: 0.78rem;
      font-weight: 600;
    }

    .status-badge {
      padding: 2px 8px;
      border-radius: 999px;
      font-size: 0.72rem;
      font-weight: 600;
      white-space: nowrap;
      transition: all 0.2s ease;
    }

    .badge-idle {
      background: #f1f5f9;
      color: var(--slate-500);
    }

    .badge-leak {
      background: var(--red-light);
      color: var(--red-accent);
      animation: pulseBadge 1s infinite;
    }

    .badge-ok {
      background: var(--green-light);
      color: #047857;
    }

    @keyframes pulseBadge {
      0%, 100% { opacity: 1; }
      50% { opacity: 0.65; }
    }

    .meter-track {
      width: 100%;
      height: 8px;
      background: #e2e8f0;
      border-radius: 999px;
      overflow: hidden;
    }

    .meter-fill {
      height: 100%;
      width: 0%;
      border-radius: 999px;
      background: linear-gradient(90deg, var(--cyan-main), #38bdf8);
      transition: width 0.25s ease, background 0.25s ease;
    }

    .meter-fill.leak {
      background: linear-gradient(90deg, #f97316, var(--red-accent));
    }

    .meter-fill.full {
      background: linear-gradient(90deg, #00a8e8, #10b981);
    }

    /* Main Board Container */
    .board-stage {
      flex: 1;
      width: 100%;
      min-height: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
    }

    .canvas-frame {
      background: #ffffff;
      border: 2px solid #cbd5e1;
      border-radius: 20px;
      padding: 8px;
      box-shadow: var(--shadow-md);
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
    }

    canvas#gameCanvas {
      display: block;
      border-radius: 13px;
      cursor: pointer;
      touch-action: manipulation;
    }

    /* Footer Instruction */
    .footer-hint {
      width: 100%;
      text-align: center;
      font-size: 0.82rem;
      color: var(--slate-700);
      background: rgba(255, 255, 255, 0.78);
      border: 1px solid var(--slate-200);
      border-radius: 12px;
      padding: 7px 12px;
      line-height: 1.3;
    }

    .footer-hint strong {
      color: var(--cyan-dark);
    }

    /* Level Clear Modal */
    .modal-backdrop {
      position: fixed;
      inset: 0;
      background: rgba(15, 23, 42, 0.52);
      backdrop-filter: blur(5px);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 16px;
      z-index: 50;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.25s ease;
    }

    .modal-backdrop.open {
      opacity: 1;
      pointer-events: auto;
    }

    .modal-card {
      background: #ffffff;
      border-radius: 22px;
      padding: 24px 22px;
      width: 100%;
      max-width: 400px;
      text-align: center;
      box-shadow: 0 20px 50px rgba(15, 23, 42, 0.25);
      border: 2px solid var(--cyan-light);
      transform: scale(0.92);
      transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .modal-backdrop.open .modal-card {
      transform: scale(1);
    }

    .modal-badge {
      display: inline-block;
      background: var(--cyan-light);
      color: var(--cyan-dark);
      font-size: 0.78rem;
      font-weight: 700;
      padding: 4px 12px;
      border-radius: 999px;
      margin-bottom: 8px;
    }

    .modal-title {
      font-size: 1.45rem;
      font-weight: 700;
      color: var(--slate-900);
      margin-bottom: 6px;
    }

    .stars-row {
      font-size: 2rem;
      letter-spacing: 6px;
      margin: 8px 0 10px;
    }

    .star-on {
      color: #f59e0b;
      text-shadow: 0 2px 10px rgba(245, 158, 11, 0.4);
    }

    .star-off {
      color: #cbd5e1;
    }

    .modal-stats {
      font-size: 0.9rem;
      color: var(--slate-700);
      margin-bottom: 12px;
    }

    .fun-fact {
      background: #f0f9ff;
      border-left: 4px solid var(--cyan-main);
      border-radius: 10px;
      padding: 10px 12px;
      text-align: left;
      font-size: 0.82rem;
      color: var(--slate-700);
      line-height: 1.45;
      margin-bottom: 18px;
    }

    .fun-fact strong {
      color: var(--cyan-dark);
      display: block;
      margin-bottom: 2px;
    }

    .modal-actions {
      display: flex;
      gap: 10px;
      justify-content: center;
    }

    .btn-primary {
      flex: 1;
      background: linear-gradient(135deg, var(--cyan-main), var(--cyan-dark));
      color: #ffffff;
      border: none;
      border-radius: 12px;
      padding: 11px 16px;
      font-family: inherit;
      font-size: 0.95rem;
      font-weight: 600;
      cursor: pointer;
      box-shadow: 0 6px 16px rgba(0, 168, 232, 0.35);
      transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .btn-primary:hover {
      transform: translateY(-1px);
      box-shadow: 0 8px 20px rgba(0, 168, 232, 0.45);
    }

    .btn-secondary {
      background: #f1f5f9;
      color: var(--slate-700);
      border: 1.5px solid #cbd5e1;
      border-radius: 12px;
      padding: 11px 16px;
      font-family: inherit;
      font-size: 0.92rem;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.15s ease;
    }

    .btn-secondary:hover {
      background: #e2e8f0;
    }

    @media (max-width: 640px) {
      .app-shell {
        padding: 8px 10px 10px;
        gap: 6px;
      }
      .header {
        padding: 7px 10px;
      }
      .brand-title {
        font-size: 1rem;
      }
      .brand-sub {
        display: none;
      }
      .pill-btn {
        font-size: 0.74rem;
        padding: 4px 8px;
      }
      .action-btn {
        font-size: 0.74rem;
        padding: 5px 8px;
      }
      .status-bar {
        grid-template-columns: 1fr 1fr;
        gap: 6px 10px;
        padding: 7px 10px;
      }
      .pressure-wrap {
        grid-column: 1 / -1;
        order: -1;
      }
      .stat-chip {
        font-size: 0.78rem;
      }
      .footer-hint {
        font-size: 0.74rem;
        padding: 6px 8px;
      }
    }
  </style>
</head>
<body>
  <div class="app-shell">
    <!-- Top Header -->
    {{-- แถบหัวเกม: ชื่อเกม ปุ่มเลือกด่าน สถานะแรงดัน และปุ่มควบคุม --}}
    <header class="header">
      <div class="brand">
        <div class="brand-badge" aria-hidden="true"></div>
        <div>
          <div class="brand-title"><span class="fuji">FujiMAC</span> <span class="flow">Air Flow</span></div>
          <div class="brand-sub" id="levelSubtitle">ด่าน 1: ทดสอบในเวิร์กชอป</div>
        </div>
      </div>

      <nav class="level-pills" id="levelPills" aria-label="เลือกด่าน"></nav>

      <div class="header-actions">
        <button class="action-btn" id="resetBtn" type="button">🔄 เริ่มใหม่</button>
        <button class="action-btn" id="soundBtn" type="button">🔊 เสียง</button>
      </div>
    </header>

    <!-- Status Bar -->
    <section class="status-bar" aria-label="สถานะระบบลม">
      <div class="stat-chip">
        <span>หมุนไป:</span>
        <strong id="movesCount">0</strong>
        <span>ครั้ง</span>
      </div>

      <div class="pressure-wrap">
        <div class="pressure-top">
          <span>แรงดันลม: <strong id="pressureText">0%</strong></span>
          <span class="status-badge badge-idle" id="statusBadge">ยังไม่เชื่อมต่อ</span>
        </div>
        <div class="meter-track">
          <div class="meter-fill" id="pressureFill"></div>
        </div>
      </div>

      <div class="stat-chip" style="justify-content: flex-end;">
        <span>บ่อที่ได้รับลม:</span>
        <strong id="targetsCount">0/1</strong>
      </div>
    </section>

    <!-- Game Canvas Stage -->
    {{-- พื้นที่กระดานเกม Canvas หลักสำหรับต่อสายยาง --}}
    <main class="board-stage" id="boardStage">
      <div class="canvas-frame">
        <canvas id="gameCanvas"></canvas>
      </div>
    </main>

    <!-- Footer Instruction -->
    <footer class="footer-hint">
      คลิกที่สายยางเพื่อหมุนต่อจาก <strong>ปั๊มลม FujiMAC</strong> ไปยังถังน้ำ/บ่อบำบัด โดยห้ามมีปลายสายรั่ว
    </footer>
  </div>

  <!-- Level Clear Modal -->
  {{-- Modal แจ้งผลเมื่อผ่านด่านพร้อมสถิติและปุ่มเล่นด่านถัดไป --}}
  <div class="modal-backdrop" id="winModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <div class="modal-card">
      <div class="modal-badge" id="modalLevelBadge">ผ่านด่านที่ 1</div>
      <h2 class="modal-title" id="modalTitle">เติมอากาศสมบูรณ์!</h2>
      <div class="stars-row" id="modalStars"></div>
      <div class="modal-stats" id="modalStats"></div>
      <div class="fun-fact">
        <strong>💡 เกร็ดความรู้ระบบเติมอากาศ</strong>
        <span id="modalFact"></span>
      </div>
      <div class="modal-actions">
        <button class="btn-secondary" id="replayBtn" type="button">เล่นอีกครั้ง</button>
        <button class="btn-primary" id="nextLevelBtn" type="button">ด่านถัดไป ➜</button>
      </div>
      <div style="margin-top: 12px; text-align: center;">
        <a href="{{ url('/products?type=fujimac') }}" target="_top" style="font-size: 0.85rem; color: var(--cyan-dark); text-decoration: none; font-weight: 600;">ดูรายละเอียดปั๊มลม FujiMAC ทุกรุ่น ↗</a>
      </div>
    </div>
  </div>

  {{-- ลอจิกเกมหลัก: นิยามท่อ ข้อมูลด่าน ระบบจำลองแรงดันลม เสียง Web Audio และการวาด Canvas --}}
  <script>
    /**
     * FujiMAC Air Flow — 2D Aeration Pipe Puzzle Game
     * Single-file HTML5 Canvas + Web Audio API implementation.
     */
    (function () {
      'use strict';

      // =========================================================================
      // 1. CONSTANTS & DIRECTION HELPERS
      // =========================================================================
      // Directions: 0 = Top, 1 = Right, 2 = Bottom, 3 = Left
      const DR = [-1, 0, 1, 0];
      const DC = [0, 1, 0, -1];

      // Base ports for each tile type at rotation 0
      const BASE_PORTS = {
        empty: [],
        obstacle: [],
        pump: [1],             // Rot 0 points Right; rot 1=Down, 2=Left, 3=Top (Wait: standard CW from 1 -> 1+r)
        bucket: [0, 1, 2, 3],  // Accepts air from any side
        pond: [0, 1, 2, 3],    // Accepts air from any side
        straight: [1, 3],      // Rot 0: Horizontal (R, L), Rot 1: Vertical (B, T)
        elbow: [1, 2],         // Rot 0: R-B, Rot 1: B-L, Rot 2: L-T, Rot 3: T-R
        tee: [0, 1, 2],        // Rot 0: T-R-B, Rot 1: R-B-L, Rot 2: B-L-T, Rot 3: L-T-R
        cross: [0, 1, 2, 3]    // All 4 sides
      };

      const ROTATABLE_TYPES = new Set(['straight', 'elbow', 'tee', 'cross']);

      function getPorts(type, rot) {
        const base = BASE_PORTS[type] || [];
        if (type === 'pump') {
          // For pump, rot directly specifies outlet direction: 0=Top, 1=Right, 2=Bottom, 3=Left
          return [rot % 4];
        }
        return base.map(d => (d + rot) % 4);
      }

      // =========================================================================
      // 2. HAND-CRAFTED VERIFIED LEVELS (SOLVED CONFIGURATIONS)
      // =========================================================================
      // Each level defines its exact SOLVED layout so solvability is 100% guaranteed.
      const LEVELS = [
        {
          id: 1,
          name: 'ทดสอบในเวิร์กชอป',
          size: 4,
          parMoves: 10,
          fact: 'ปั๊มลมไดอะแฟรมแบบห้องคู่ (Twin-Chamber) ของ FujiMAC ช่วยจ่ายลมได้สม่ำเสมอ เสียงเงียบ และประหยัดไฟ เหมาะสำหรับทดสอบระบบเติมอากาศและใช้งานต่อเนื่อง 24 ชั่วโมง',
          tiles: [
            { r: 0, c: 0, type: 'pump', rot: 1 },
            { r: 0, c: 1, type: 'straight', rot: 0 },
            { r: 0, c: 2, type: 'elbow', rot: 1 },
            { r: 1, c: 2, type: 'straight', rot: 1 },
            { r: 2, c: 2, type: 'elbow', rot: 3 },
            { r: 2, c: 3, type: 'elbow', rot: 1 },
            { r: 3, c: 3, type: 'bucket', rot: 0 },
            { r: 1, c: 0, type: 'obstacle', variant: 0 },
            { r: 3, c: 1, type: 'obstacle', variant: 1 }
          ]
        },
        {
          id: 2,
          name: 'แยกสายสู่บ่อคู่',
          size: 5,
          parMoves: 14,
          fact: 'การใช้ข้อต่อสามทาง (T-Splitter) ช่วยกระจายอากาศจากปั๊มลมตัวเดียวไปยังบ่อบำบัดหลายบ่อได้ แต่ต้องตรวจสอบให้แน่ใจว่าไม่มีจุดรั่วซึมเพื่อให้แรงดันลมคงที่',
          tiles: [
            { r: 2, c: 0, type: 'pump', rot: 1 },
            { r: 2, c: 1, type: 'straight', rot: 0 },
            { r: 2, c: 2, type: 'tee', rot: 2 },
            { r: 1, c: 2, type: 'elbow', rot: 0 },
            { r: 1, c: 3, type: 'straight', rot: 0 },
            { r: 1, c: 4, type: 'pond', rot: 0 },
            { r: 3, c: 2, type: 'elbow', rot: 3 },
            { r: 3, c: 3, type: 'straight', rot: 0 },
            { r: 3, c: 4, type: 'pond', rot: 0 },
            { r: 0, c: 2, type: 'obstacle', variant: 2 },
            { r: 4, c: 2, type: 'obstacle', variant: 0 },
            { r: 2, c: 3, type: 'obstacle', variant: 1 }
          ]
        },
        {
          id: 3,
          name: 'หลบสิ่งกีดขวางโรงงาน',
          size: 5,
          parMoves: 18,
          fact: 'ในระบบบำบัดน้ำเสีย การเติมออกซิเจน (Aeration) ช่วยให้จุลินทรีย์แบบใช้อากาศสามารถย่อยสลายสารอินทรีย์ได้อย่างรวดเร็ว ลดกลิ่นเหม็น และทำให้น้ำใสสะอาดขึ้น',
          tiles: [
            { r: 0, c: 0, type: 'pump', rot: 2 },
            { r: 1, c: 0, type: 'elbow', rot: 3 },
            { r: 1, c: 1, type: 'tee', rot: 1 },
            { r: 1, c: 2, type: 'elbow', rot: 2 },
            { r: 0, c: 2, type: 'elbow', rot: 0 },
            { r: 0, c: 3, type: 'straight', rot: 0 },
            { r: 0, c: 4, type: 'pond', rot: 0 },
            { r: 2, c: 1, type: 'straight', rot: 1 },
            { r: 3, c: 1, type: 'elbow', rot: 3 },
            { r: 3, c: 2, type: 'straight', rot: 0 },
            { r: 3, c: 3, type: 'elbow', rot: 1 },
            { r: 4, c: 3, type: 'elbow', rot: 3 },
            { r: 4, c: 4, type: 'pond', rot: 0 },
            { r: 2, c: 2, type: 'obstacle', variant: 0 },
            { r: 2, c: 3, type: 'obstacle', variant: 1 },
            { r: 1, c: 3, type: 'obstacle', variant: 2 },
            { r: 4, c: 1, type: 'obstacle', variant: 0 }
          ]
        },
        {
          id: 4,
          name: 'ระบบบำบัด 3 บ่อ',
          size: 6,
          parMoves: 24,
          fact: 'หากท่อลมมีรอยรั่วเพียงจุดเดียว แรงดันลมที่ส่งไปยังหัวจ่ายอากาศ (Air Diffuser) ก้นบ่อจะลดลงอย่างมาก ทำให้ปริมาณฟองอากาศไม่เพียงพอต่อการบำบัดน้ำเสีย',
          tiles: [
            { r: 0, c: 2, type: 'pump', rot: 2 },
            { r: 1, c: 2, type: 'tee', rot: 3 },
            // Left branch -> Pond 1
            { r: 1, c: 1, type: 'elbow', rot: 0 },
            { r: 2, c: 1, type: 'straight', rot: 1 },
            { r: 3, c: 1, type: 'elbow', rot: 2 },
            { r: 3, c: 0, type: 'pond', rot: 0 },
            // Right branch -> Pond 2 & Pond 3
            { r: 1, c: 3, type: 'straight', rot: 0 },
            { r: 1, c: 4, type: 'tee', rot: 1 },
            { r: 1, c: 5, type: 'elbow', rot: 1 },
            { r: 2, c: 5, type: 'pond', rot: 0 },
            { r: 2, c: 4, type: 'straight', rot: 1 },
            { r: 3, c: 4, type: 'elbow', rot: 2 },
            { r: 3, c: 3, type: 'elbow', rot: 0 },
            { r: 4, c: 3, type: 'straight', rot: 1 },
            { r: 5, c: 3, type: 'pond', rot: 0 },
            // Obstacles
            { r: 2, c: 2, type: 'obstacle', variant: 1 },
            { r: 3, c: 2, type: 'obstacle', variant: 0 },
            { r: 4, c: 1, type: 'obstacle', variant: 2 },
            { r: 4, c: 4, type: 'obstacle', variant: 0 },
            { r: 0, c: 4, type: 'obstacle', variant: 1 }
          ]
        },
        {
          id: 5,
          name: 'วิศวกรระบบเติมอากาศ',
          size: 6,
          parMoves: 28,
          fact: 'การวางโครงข่ายท่อลมที่ดีจะช่วยลดการสูญเสียแรงดัน (Pressure Drop) ทำให้ปั๊มลมทำงานไม่หนักเกินไป ยืดอายุการใช้งานของแผ่นไดอะแฟรมได้ยาวนานยิ่งขึ้น',
          tiles: [
            { r: 3, c: 0, type: 'pump', rot: 1 },
            { r: 3, c: 1, type: 'straight', rot: 0 },
            { r: 3, c: 2, type: 'cross', rot: 0 },
            // Top branch -> Pond 1
            { r: 2, c: 2, type: 'elbow', rot: 0 },
            { r: 2, c: 3, type: 'elbow', rot: 2 },
            { r: 1, c: 3, type: 'elbow', rot: 1 },
            { r: 1, c: 2, type: 'straight', rot: 0 },
            { r: 1, c: 1, type: 'elbow', rot: 3 },
            { r: 0, c: 1, type: 'pond', rot: 0 },
            // Right branch -> Pond 2
            { r: 3, c: 3, type: 'straight', rot: 0 },
            { r: 3, c: 4, type: 'elbow', rot: 2 },
            { r: 2, c: 4, type: 'elbow', rot: 0 },
            { r: 2, c: 5, type: 'pond', rot: 0 },
            // Bottom branch -> Pond 3
            { r: 4, c: 2, type: 'elbow', rot: 3 },
            { r: 4, c: 3, type: 'straight', rot: 0 },
            { r: 4, c: 4, type: 'elbow', rot: 1 },
            { r: 5, c: 4, type: 'elbow', rot: 3 },
            { r: 5, c: 5, type: 'pond', rot: 0 },
            // Obstacles
            { r: 2, c: 1, type: 'obstacle', variant: 0 },
            { r: 4, c: 1, type: 'obstacle', variant: 2 },
            { r: 0, c: 3, type: 'obstacle', variant: 1 },
            { r: 1, c: 4, type: 'obstacle', variant: 0 },
            { r: 4, c: 5, type: 'obstacle', variant: 1 },
            { r: 5, c: 2, type: 'obstacle', variant: 2 }
          ]
        }
      ];

      // =========================================================================
      // 3. WEB AUDIO API SYNTHESIZER (NO EXTERNAL FILES)
      // =========================================================================
      class SoundFX {
        constructor() {
          this.ctx = null;
          this.muted = false;
        }

        init() {
          if (!this.ctx) {
            const AudioCtx = window.AudioContext || window.webkitAudioContext;
            if (AudioCtx) {
              this.ctx = new AudioCtx();
            }
          }
          if (this.ctx && this.ctx.state === 'suspended') {
            this.ctx.resume();
          }
        }

        playClick() {
          if (this.muted) return;
          this.init();
          if (!this.ctx) return;
          const now = this.ctx.currentTime;
          const osc = this.ctx.createOscillator();
          const gain = this.ctx.createGain();
          osc.type = 'triangle';
          osc.frequency.setValueAtTime(520, now);
          osc.frequency.exponentialRampToValueAtTime(180, now + 0.055);
          gain.gain.setValueAtTime(0.14, now);
          gain.gain.exponentialRampToValueAtTime(0.001, now + 0.06);
          osc.connect(gain);
          gain.connect(this.ctx.destination);
          osc.start(now);
          osc.stop(now + 0.065);
        }

        playHiss() {
          if (this.muted) return;
          this.init();
          if (!this.ctx) return;
          const now = this.ctx.currentTime;
          const bufferSize = Math.floor(this.ctx.sampleRate * 0.14);
          const buffer = this.ctx.createBuffer(1, bufferSize, this.ctx.sampleRate);
          const data = buffer.getChannelData(0);
          for (let i = 0; i < bufferSize; i++) {
            data[i] = (Math.random() * 2 - 1) * (1 - i / bufferSize);
          }
          const noise = this.ctx.createBufferSource();
          noise.buffer = buffer;

          const filter = this.ctx.createBiquadFilter();
          filter.type = 'highpass';
          filter.frequency.setValueAtTime(2400, now);

          const gain = this.ctx.createGain();
          gain.gain.setValueAtTime(0.05, now);
          gain.gain.exponentialRampToValueAtTime(0.001, now + 0.14);

          noise.connect(filter);
          filter.connect(gain);
          gain.connect(this.ctx.destination);
          noise.start(now);
        }

        playBubble() {
          if (this.muted) return;
          this.init();
          if (!this.ctx) return;
          const now = this.ctx.currentTime;
          const osc = this.ctx.createOscillator();
          const gain = this.ctx.createGain();
          osc.type = 'sine';
          osc.frequency.setValueAtTime(280, now);
          osc.frequency.exponentialRampToValueAtTime(640, now + 0.12);
          gain.gain.setValueAtTime(0.1, now);
          gain.gain.exponentialRampToValueAtTime(0.001, now + 0.13);
          osc.connect(gain);
          gain.connect(this.ctx.destination);
          osc.start(now);
          osc.stop(now + 0.14);
        }

        playWin() {
          if (this.muted) return;
          this.init();
          if (!this.ctx) return;
          const notes = [523.25, 659.25, 783.99, 1046.5]; // C5, E5, G5, C6
          notes.forEach((freq, idx) => {
            const now = this.ctx.currentTime + idx * 0.09;
            const osc = this.ctx.createOscillator();
            const gain = this.ctx.createGain();
            osc.type = 'sine';
            osc.frequency.setValueAtTime(freq, now);
            gain.gain.setValueAtTime(0.001, now);
            gain.gain.linearRampToValueAtTime(0.14, now + 0.02);
            gain.gain.exponentialRampToValueAtTime(0.001, now + 0.42);
            osc.connect(gain);
            gain.connect(this.ctx.destination);
            osc.start(now);
            osc.stop(now + 0.45);
          });
        }
      }

      const soundFX = new SoundFX();

      // =========================================================================
      // 4. GAME STATE & DOM REFERENCES
      // =========================================================================
      const canvas = document.getElementById('gameCanvas');
      const ctx = canvas.getContext('2d');
      const boardStage = document.getElementById('boardStage');
      const levelPillsEl = document.getElementById('levelPills');
      const levelSubtitleEl = document.getElementById('levelSubtitle');
      const movesCountEl = document.getElementById('movesCount');
      const pressureTextEl = document.getElementById('pressureText');
      const pressureFillEl = document.getElementById('pressureFill');
      const statusBadgeEl = document.getElementById('statusBadge');
      const targetsCountEl = document.getElementById('targetsCount');
      const resetBtn = document.getElementById('resetBtn');
      const soundBtn = document.getElementById('soundBtn');

      const winModal = document.getElementById('winModal');
      const modalLevelBadge = document.getElementById('modalLevelBadge');
      const modalStars = document.getElementById('modalStars');
      const modalStats = document.getElementById('modalStats');
      const modalFact = document.getElementById('modalFact');
      const replayBtn = document.getElementById('replayBtn');
      const nextLevelBtn = document.getElementById('nextLevelBtn');

      const state = {
        levelIndex: 0,
        clearedLevels: new Set(),
        gridSize: 4,
        grid: [],
        moves: 0,
        pressure: 0,
        leaks: [],           // { r, c, dir }
        connectedTargets: 0,
        totalTargets: 0,
        levelWon: false,
        winTimer: null,
        boardPx: 400,
        cellPx: 100,
        hoverCell: null,
        leakParticles: [],
        waterBubbles: [],
        lastTime: 0
      };

      // =========================================================================
      // 5. LEVEL LOADING & SCRAMBLING
      // =========================================================================
      function buildLevelPills() {
        levelPillsEl.innerHTML = '';
        LEVELS.forEach((lvl, idx) => {
          const btn = document.createElement('button');
          btn.type = 'button';
          btn.className = 'pill-btn';
          if (idx === state.levelIndex) btn.classList.add('active');
          if (state.clearedLevels.has(lvl.id)) btn.classList.add('cleared');
          btn.textContent = `ด่าน ${lvl.id}`;
          btn.addEventListener('click', () => loadLevel(idx));
          levelPillsEl.appendChild(btn);
        });
      }

      function loadLevel(index) {
        if (state.winTimer) {
          clearTimeout(state.winTimer);
          state.winTimer = null;
        }
        winModal.classList.remove('open');

        state.levelIndex = index;
        const lvl = LEVELS[index];
        state.gridSize = lvl.size;
        state.moves = 0;
        state.levelWon = false;
        state.leakParticles = [];
        state.waterBubbles = [];

        // Create empty grid
        const grid = [];
        for (let r = 0; r < lvl.size; r++) {
          const row = [];
          for (let c = 0; c < lvl.size; c++) {
            row.push({
              r, c,
              type: 'empty',
              rot: 0,
              solvedRot: 0,
              visualAngle: 0,
              animStartAngle: 0,
              animTargetAngle: 0,
              animProgress: 1,
              variant: 0,
              pressurized: false,
              dist: 99,
              connected: false,
              oxygenLevel: 0 // 0 = murky/dark, 1 = sparkling cyan
            });
          }
          grid.push(row);
        }

        // Populate level tiles
        let targetCount = 0;
        for (const t of lvl.tiles) {
          const cell = grid[t.r][t.c];
          cell.type = t.type;
          cell.rot = t.rot || 0;
          cell.solvedRot = t.rot || 0;
          cell.variant = t.variant || 0;
          if (t.type === 'bucket' || t.type === 'pond') {
            targetCount++;
          }
        }

        // Scramble rotatable tiles (1 to 3 random clockwise turns)
        // Ensure at least one tile is not in its solved orientation
        let scrambledAny = false;
        for (let r = 0; r < lvl.size; r++) {
          for (let c = 0; c < lvl.size; c++) {
            const cell = grid[r][c];
            if (ROTATABLE_TYPES.has(cell.type) && cell.type !== 'cross') {
              const turns = cell.type === 'straight'
                ? (Math.random() < 0.7 ? 1 : 0)
                : (1 + Math.floor(Math.random() * 3));
              cell.rot = (cell.solvedRot + turns) % 4;
              if (turns > 0) scrambledAny = true;
            }
            cell.visualAngle = cell.rot * (Math.PI / 2);
            cell.animTargetAngle = cell.visualAngle;
            cell.animProgress = 1;
          }
        }

        // Guarantee not already solved on start
        if (!scrambledAny) {
          for (let r = 0; r < lvl.size; r++) {
            for (let c = 0; c < lvl.size; c++) {
              const cell = grid[r][c];
              if (cell.type === 'elbow' || cell.type === 'tee' || cell.type === 'straight') {
                cell.rot = (cell.rot + 1) % 4;
                cell.visualAngle = cell.rot * (Math.PI / 2);
                cell.animTargetAngle = cell.visualAngle;
                break;
              }
            }
          }
        }

        state.grid = grid;
        state.totalTargets = targetCount;

        levelSubtitleEl.textContent = `ด่าน ${lvl.id}: ${lvl.name}`;
        buildLevelPills();
        resizeCanvas();
        evaluateAirflow(false);
      }

      // =========================================================================
      // 6. REAL-TIME BFS AIRFLOW & LEAK SIMULATION
      // =========================================================================
      function evaluateAirflow(playAudioFeedback = true) {
        const N = state.gridSize;
        const prevTargets = state.connectedTargets;
        const prevLeaks = state.leaks.length;

        // Reset flags
        let pumpCell = null;
        for (let r = 0; r < N; r++) {
          for (let c = 0; c < N; c++) {
            const cell = state.grid[r][c];
            cell.pressurized = false;
            cell.dist = 99;
            cell.connected = false;
            if (cell.type === 'pump') pumpCell = cell;
          }
        }

        const leaks = [];
        const queue = [];

        if (pumpCell) {
          pumpCell.pressurized = true;
          pumpCell.dist = 0;
          const outDir = pumpCell.rot % 4;
          const nr = pumpCell.r + DR[outDir];
          const nc = pumpCell.c + DC[outDir];

          if (nr < 0 || nr >= N || nc < 0 || nc >= N) {
            leaks.push({ r: pumpCell.r, c: pumpCell.c, dir: outDir });
          } else {
            const nextCell = state.grid[nr][nc];
            const oppDir = (outDir + 2) % 4;
            if (nextCell.type === 'bucket' || nextCell.type === 'pond') {
              nextCell.connected = true;
              nextCell.pressurized = true;
              nextCell.dist = 1;
            } else if (ROTATABLE_TYPES.has(nextCell.type) && getPorts(nextCell.type, nextCell.rot).includes(oppDir)) {
              nextCell.pressurized = true;
              nextCell.dist = 1;
              queue.push(nextCell);
            } else {
              leaks.push({ r: pumpCell.r, c: pumpCell.c, dir: outDir });
            }
          }
        }

        // BFS through connected hose network
        while (queue.length > 0) {
          const cur = queue.shift();
          const ports = getPorts(cur.type, cur.rot);

          for (const dir of ports) {
            const nr = cur.r + DR[dir];
            const nc = cur.c + DC[dir];
            const oppDir = (dir + 2) % 4;

            if (nr < 0 || nr >= N || nc < 0 || nc >= N) {
              leaks.push({ r: cur.r, c: cur.c, dir });
              continue;
            }

            const nb = state.grid[nr][nc];
            if (nb.type === 'pump') {
              // Connected back to pump outlet?
              if ((nb.rot % 4) !== oppDir) {
                leaks.push({ r: cur.r, c: cur.c, dir });
              }
            } else if (nb.type === 'bucket' || nb.type === 'pond') {
              nb.connected = true;
              nb.pressurized = true;
              nb.dist = Math.min(nb.dist, cur.dist + 1);
            } else if (ROTATABLE_TYPES.has(nb.type)) {
              const nbPorts = getPorts(nb.type, nb.rot);
              if (nbPorts.includes(oppDir)) {
                if (!nb.pressurized) {
                  nb.pressurized = true;
                  nb.dist = cur.dist + 1;
                  queue.push(nb);
                }
              } else {
                leaks.push({ r: cur.r, c: cur.c, dir });
              }
            } else {
              // Empty or obstacle -> open hose end!
              leaks.push({ r: cur.r, c: cur.c, dir });
            }
          }
        }

        // Count connected targets
        let connectedTargets = 0;
        for (let r = 0; r < N; r++) {
          for (let c = 0; c < N; c++) {
            const cell = state.grid[r][c];
            if ((cell.type === 'bucket' || cell.type === 'pond') && cell.connected) {
              connectedTargets++;
            }
          }
        }

        state.leaks = leaks;
        state.connectedTargets = connectedTargets;

        // Calculate pressure & status
        const isAllConnected = connectedTargets === state.totalTargets && state.totalTargets > 0;
        const hasLeaks = leaks.length > 0;

        if (isAllConnected && !hasLeaks) {
          state.pressure = 100;
        } else if (hasLeaks) {
          state.pressure = Math.max(15, Math.round(72 / (1 + leaks.length * 0.65)));
        } else if (connectedTargets > 0) {
          state.pressure = Math.round((connectedTargets / state.totalTargets) * 85);
        } else {
          state.pressure = 0;
        }

        // Audio feedback on state change
        if (playAudioFeedback) {
          if (connectedTargets > prevTargets) {
            soundFX.playBubble();
          } else if (leaks.length > prevLeaks) {
            soundFX.playHiss();
          }
        }

        updateUI();

        // Check Win Condition
        if (isAllConnected && !hasLeaks && !state.levelWon) {
          state.levelWon = true;
          state.clearedLevels.add(LEVELS[state.levelIndex].id);
          buildLevelPills();
          soundFX.playWin();
          state.winTimer = setTimeout(showWinModal, 950);
        }
      }

      function updateUI() {
        movesCountEl.textContent = state.moves;
        pressureTextEl.textContent = `${state.pressure}%`;
        pressureFillEl.style.width = `${state.pressure}%`;
        targetsCountEl.textContent = `${state.connectedTargets}/${state.totalTargets}`;

        pressureFillEl.classList.remove('leak', 'full');
        statusBadgeEl.classList.remove('badge-idle', 'badge-leak', 'badge-ok');

        if (state.pressure === 100 && state.leaks.length === 0) {
          pressureFillEl.classList.add('full');
          statusBadgeEl.classList.add('badge-ok');
          statusBadgeEl.textContent = 'เติมอากาศสมบูรณ์!';
        } else if (state.leaks.length > 0) {
          pressureFillEl.classList.add('leak');
          statusBadgeEl.classList.add('badge-leak');
          statusBadgeEl.textContent = 'ลมรั่ว! ปิดปลายท่อ';
        } else {
          statusBadgeEl.classList.add('badge-idle');
          statusBadgeEl.textContent = 'ยังไม่เชื่อมต่อ';
        }
      }

      function showWinModal() {
        const lvl = LEVELS[state.levelIndex];
        let stars = 1;
        if (state.moves <= lvl.parMoves) stars = 3;
        else if (state.moves <= lvl.parMoves + 6) stars = 2;

        modalLevelBadge.textContent = `ผ่านด่านที่ ${lvl.id}: ${lvl.name}`;
        modalStars.innerHTML = '';
        for (let i = 1; i <= 3; i++) {
          const span = document.createElement('span');
          span.textContent = '★';
          span.className = i <= stars ? 'star-on' : 'star-off';
          modalStars.appendChild(span);
        }
        modalStats.textContent = `คุณหมุนสายยางทั้งหมด ${state.moves} ครั้ง (เกณฑ์ 3 ดาว: ≤ ${lvl.parMoves} ครั้ง)`;
        modalFact.textContent = lvl.fact;

        if (state.levelIndex >= LEVELS.length - 1) {
          nextLevelBtn.textContent = 'เล่นใหม่ตั้งแต่ด่าน 1 ↻';
        } else {
          nextLevelBtn.textContent = 'ด่านถัดไป ➜';
        }
        winModal.classList.add('open');
      }

      // =========================================================================
      // 7. INPUT HANDLING (MOUSE & TOUCH)
      // =========================================================================
      function getCellFromPointer(clientX, clientY) {
        const rect = canvas.getBoundingClientRect();
        const x = clientX - rect.left;
        const y = clientY - rect.top;
        const c = Math.floor(x / (rect.width / state.gridSize));
        const r = Math.floor(y / (rect.height / state.gridSize));
        if (r >= 0 && r < state.gridSize && c >= 0 && c < state.gridSize) {
          return { r, c };
        }
        return null;
      }

      function handleTileClick(r, c) {
        if (state.levelWon) return;
        const cell = state.grid[r][c];
        if (!ROTATABLE_TYPES.has(cell.type)) return;

        cell.rot = (cell.rot + 1) % 4;
        cell.animStartAngle = cell.visualAngle;
        cell.animTargetAngle = cell.animTargetAngle + Math.PI / 2;
        cell.animProgress = 0;

        state.moves++;
        soundFX.playClick();
        evaluateAirflow(true);
      }

      canvas.addEventListener('pointerdown', (e) => {
        const hit = getCellFromPointer(e.clientX, e.clientY);
        if (hit) handleTileClick(hit.r, hit.c);
      });

      canvas.addEventListener('pointermove', (e) => {
        state.hoverCell = getCellFromPointer(e.clientX, e.clientY);
      });

      canvas.addEventListener('pointerleave', () => {
        state.hoverCell = null;
      });

      resetBtn.addEventListener('click', () => {
        soundFX.playClick();
        loadLevel(state.levelIndex);
      });

      soundBtn.addEventListener('click', () => {
        soundFX.muted = !soundFX.muted;
        soundBtn.textContent = soundFX.muted ? '🔇 ปิดเสียง' : '🔊 เสียง';
      });

      replayBtn.addEventListener('click', () => {
        soundFX.playClick();
        loadLevel(state.levelIndex);
      });

      nextLevelBtn.addEventListener('click', () => {
        soundFX.playClick();
        const nextIdx = (state.levelIndex + 1) % LEVELS.length;
        loadLevel(nextIdx);
      });

      // =========================================================================
      // 8. RESPONSIVE CANVAS SIZING
      // =========================================================================
      function resizeCanvas() {
        const rect = boardStage.getBoundingClientRect();
        const maxSide = Math.floor(Math.min(rect.width - 20, rect.height - 20, 560));
        const size = Math.max(240, maxSide);
        const dpr = Math.min(window.devicePixelRatio || 1, 2);

        state.boardPx = size;
        state.cellPx = size / state.gridSize;

        canvas.style.width = `${size}px`;
        canvas.style.height = `${size}px`;
        canvas.width = Math.round(size * dpr);
        canvas.height = Math.round(size * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      }

      window.addEventListener('resize', resizeCanvas);

      // =========================================================================
      // 9. CUSTOM CANVAS ARTWORK & RENDERING
      // =========================================================================
      function drawRoundedRect(x, y, w, h, r) {
        ctx.beginPath();
        ctx.roundRect(x, y, w, h, r);
      }

      function drawWorkshopGrid() {
        const N = state.gridSize;
        const S = state.cellPx;

        // Clean industrial floor background
        ctx.fillStyle = '#f1f5f9';
        ctx.fillRect(0, 0, state.boardPx, state.boardPx);

        for (let r = 0; r < N; r++) {
          for (let c = 0; c < N; c++) {
            const x = c * S;
            const y = r * S;
            const cell = state.grid[r][c];
            const isHovered = state.hoverCell && state.hoverCell.r === r && state.hoverCell.c === c && ROTATABLE_TYPES.has(cell.type) && !state.levelWon;

            // Tile pad
            ctx.fillStyle = isHovered ? '#e0f2fe' : ((r + c) % 2 === 0 ? '#f8fafc' : '#f1f5f9');
            drawRoundedRect(x + 2, y + 2, S - 4, S - 4, Math.max(6, S * 0.1));
            ctx.fill();

            ctx.strokeStyle = isHovered ? '#38bdf8' : '#e2e8f0';
            ctx.lineWidth = isHovered ? 2 : 1;
            ctx.stroke();
          }
        }
      }

      /**
       * Custom-drawn FujiMAC Twin-Chamber Diaphragm Air Pump (2.5D top-front angle)
       */
      function drawFujiMACPump(cell, time) {
        const S = state.cellPx;
        const cx = cell.c * S + S / 2;
        const cy = cell.r * S + S / 2;
        const outDir = cell.rot % 4;

        // Gentle operating vibration
        const vibX = Math.sin(time * 0.055) * 0.9;
        const vibY = Math.cos(time * 0.068) * 0.7;

        ctx.save();
        ctx.translate(cx, cy);

        // Outlet nozzle pointing in exit direction
        ctx.save();
        ctx.rotate((outDir - 1) * (Math.PI / 2));
        ctx.fillStyle = '#cbd5e1';
        ctx.strokeStyle = '#64748b';
        ctx.lineWidth = 1.5;
        drawRoundedRect(S * 0.24, -S * 0.11, S * 0.27, S * 0.22, 4);
        ctx.fill();
        ctx.stroke();

        // Nozzle tip ring
        ctx.fillStyle = '#e2e8f0';
        ctx.fillRect(S * 0.44, -S * 0.13, S * 0.06, S * 0.26);
        ctx.restore();

        // Pump body (vibrate slightly)
        ctx.translate(vibX, vibY);

        // Drop shadow
        ctx.fillStyle = 'rgba(15, 23, 42, 0.16)';
        drawRoundedRect(-S * 0.37, -S * 0.27, S * 0.74, S * 0.62, S * 0.12);
        ctx.fill();

        // Base flange (white with black gasket line)
        ctx.fillStyle = '#ffffff';
        ctx.strokeStyle = '#334155';
        ctx.lineWidth = 2;
        drawRoundedRect(-S * 0.38, -S * 0.30, S * 0.76, S * 0.60, S * 0.11);
        ctx.fill();
        ctx.stroke();

        // Corner screws
        const screws = [
          [-S * 0.31, -S * 0.23],
          [S * 0.31, -S * 0.23],
          [-S * 0.31, S * 0.23],
          [S * 0.31, S * 0.23]
        ];
        ctx.fillStyle = '#94a3b8';
        for (const [sx, sy] of screws) {
          ctx.beginPath();
          ctx.arc(sx, sy, Math.max(1.8, S * 0.028), 0, Math.PI * 2);
          ctx.fill();
        }

        // Twin round white top caps (left & right domes)
        const domeOffsets = [-S * 0.16, S * 0.16];
        for (const dx of domeOffsets) {
          const grad = ctx.createRadialGradient(dx - S * 0.04, -S * 0.14, S * 0.02, dx, -S * 0.08, S * 0.18);
          grad.addColorStop(0, '#ffffff');
          grad.addColorStop(0.75, '#f1f5f9');
          grad.addColorStop(1, '#cbd5e1');
          ctx.fillStyle = grad;
          ctx.beginPath();
          ctx.ellipse(dx, -S * 0.09, S * 0.16, S * 0.14, 0, 0, Math.PI * 2);
          ctx.fill();
          ctx.strokeStyle = '#cbd5e1';
          ctx.lineWidth = 1.2;
          ctx.stroke();
        }

        // Cyan circular ripple icon on front-center
        ctx.strokeStyle = '#00a8e8';
        ctx.lineWidth = Math.max(1.5, S * 0.022);
        ctx.beginPath();
        ctx.arc(0, S * 0.11, S * 0.11, 0, Math.PI * 2);
        ctx.stroke();
        ctx.beginPath();
        ctx.arc(0, S * 0.11, S * 0.075, 0, Math.PI * 2);
        ctx.stroke();

        // Red "FUJIMAC" label
        ctx.fillStyle = '#e63946';
        ctx.font = `700 ${Math.max(8, Math.round(S * 0.125))}px Kanit, sans-serif`;
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText('FUJIMAC', 0, S * 0.115);

        ctx.restore();
      }

      /**
       * Custom-drawn Translucent White/Icy-Blue Air Hose Tile
       */
      function drawHoseTile(cell, time) {
        const S = state.cellPx;
        const cx = cell.c * S + S / 2;
        const cy = cell.r * S + S / 2;
        const half = S / 2;
        const tubeW = S * 0.28;

        ctx.save();
        ctx.translate(cx, cy);
        ctx.rotate(cell.visualAngle);

        // Helper to trace the hose path in base (rot=0) orientation
        const tracePath = () => {
          ctx.beginPath();
          if (cell.type === 'straight') {
            ctx.moveTo(-half, 0);
            ctx.lineTo(half, 0);
          } else if (cell.type === 'elbow') {
            ctx.moveTo(half, 0);
            ctx.quadraticCurveTo(0, 0, 0, half);
          } else if (cell.type === 'tee') {
            ctx.moveTo(0, -half);
            ctx.lineTo(0, half);
            ctx.moveTo(0, 0);
            ctx.lineTo(half, 0);
          } else if (cell.type === 'cross') {
            ctx.moveTo(-half, 0);
            ctx.lineTo(half, 0);
            ctx.moveTo(0, -half);
            ctx.lineTo(0, half);
          }
        };

        ctx.lineCap = 'butt';
        ctx.lineJoin = 'round';

        // 1. Soft drop shadow
        ctx.save();
        ctx.translate(0, S * 0.04);
        tracePath();
        ctx.strokeStyle = 'rgba(15, 23, 42, 0.12)';
        ctx.lineWidth = tubeW + 3;
        ctx.stroke();
        ctx.restore();

        // 2. Outer translucent hose wall
        tracePath();
        ctx.strokeStyle = cell.pressurized ? '#7dd3fc' : '#cbd5e1';
        ctx.lineWidth = tubeW + 3;
        ctx.stroke();

        // 3. Frosted white/icy-blue body
        tracePath();
        ctx.strokeStyle = cell.pressurized ? '#e0f7ff' : '#f1f5f9';
        ctx.lineWidth = tubeW - 2;
        ctx.stroke();

        // 4. Inner pressurized cyan glow + animated air bubbles
        if (cell.pressurized) {
          tracePath();
          ctx.strokeStyle = state.leaks.length > 0
            ? 'rgba(56, 189, 248, 0.45)'
            : 'rgba(0, 168, 232, 0.72)';
          ctx.lineWidth = tubeW * 0.54;
          ctx.stroke();

          // Animated pulsing airflow dashes
          ctx.save();
          tracePath();
          ctx.strokeStyle = '#ffffff';
          ctx.lineWidth = tubeW * 0.24;
          ctx.setLineDash([S * 0.11, S * 0.16]);
          ctx.lineDashOffset = -(time * 0.045) + cell.dist * 10;
          ctx.stroke();
          ctx.restore();
        }

        // 5. Glossy specular highlight along tube
        ctx.save();
        ctx.translate(-tubeW * 0.14, -tubeW * 0.14);
        tracePath();
        ctx.strokeStyle = 'rgba(255, 255, 255, 0.75)';
        ctx.lineWidth = Math.max(2, tubeW * 0.16);
        ctx.stroke();
        ctx.restore();

        // 6. Center joint cap for T and Cross
        if (cell.type === 'tee' || cell.type === 'cross') {
          ctx.fillStyle = cell.pressurized ? '#bae6fd' : '#e2e8f0';
          ctx.strokeStyle = cell.pressurized ? '#0284c7' : '#94a3b8';
          ctx.lineWidth = 1.5;
          ctx.beginPath();
          ctx.arc(0, 0, tubeW * 0.56, 0, Math.PI * 2);
          ctx.fill();
          ctx.stroke();
        }

        // 7. Coupling collars at each base port
        const basePorts = BASE_PORTS[cell.type];
        for (const d of basePorts) {
          ctx.save();
          ctx.rotate((d - 1) * (Math.PI / 2));
          ctx.fillStyle = cell.pressurized ? '#e0f2fe' : '#e2e8f0';
          ctx.strokeStyle = cell.pressurized ? '#00a8e8' : '#94a3b8';
          ctx.lineWidth = 1.3;
          drawRoundedRect(half - S * 0.08, -tubeW * 0.62, S * 0.08, tubeW * 1.24, 2);
          ctx.fill();
          ctx.stroke();
          ctx.restore();
        }

        ctx.restore();
      }

      /**
       * Level 1 Target: Black Round Workshop Test Water Bucket (ถังน้ำทดสอบ)
       */
      function drawTestBucket(cell, time) {
        const S = state.cellPx;
        const cx = cell.c * S + S / 2;
        const cy = cell.r * S + S / 2;
        const R = S * 0.39;

        ctx.save();
        ctx.translate(cx, cy);

        // Shadow
        ctx.fillStyle = 'rgba(15, 23, 42, 0.22)';
        ctx.beginPath();
        ctx.arc(0, S * 0.04, R + 2, 0, Math.PI * 2);
        ctx.fill();

        // Black outer rim
        ctx.fillStyle = '#1e293b';
        ctx.beginPath();
        ctx.arc(0, 0, R, 0, Math.PI * 2);
        ctx.fill();

        // Bucket rim specular ring
        ctx.strokeStyle = '#475569';
        ctx.lineWidth = 2.5;
        ctx.beginPath();
        ctx.arc(0, 0, R - 2, 0, Math.PI * 2);
        ctx.stroke();

        // Water inside bucket (transitions from dark gray to vibrant frothy cyan)
        const ox = cell.oxygenLevel;
        const rCol = Math.round(51 * (1 - ox) + 14 * ox);
        const gCol = Math.round(65 * (1 - ox) + 165 * ox);
        const bCol = Math.round(85 * (1 - ox) + 233 * ox);

        ctx.fillStyle = `rgb(${rCol}, ${gCol}, ${bCol})`;
        ctx.beginPath();
        ctx.arc(0, 0, R * 0.82, 0, Math.PI * 2);
        ctx.fill();

        // Vigorous frothy bubbles when connected
        if (cell.connected) {
          const intensity = state.leaks.length === 0 ? 1 : 0.45;
          const bubbleCount = state.leaks.length === 0 ? 11 : 5;
          for (let i = 0; i < bubbleCount; i++) {
            const angle = i * 2.1 + time * 0.004;
            const dist = ((time * 0.022 + i * 17) % (R * 0.62));
            const bx = Math.cos(angle) * dist;
            const by = Math.sin(angle) * dist;
            const br = (2.2 + (i % 3) * 1.4) * intensity;

            ctx.fillStyle = `rgba(255, 255, 255, ${0.45 + 0.45 * intensity})`;
            ctx.beginPath();
            ctx.arc(bx, by, br, 0, Math.PI * 2);
            ctx.fill();
          }

          // Expanding ripple ring
          const rip = ((time * 0.03) % (R * 0.72));
          ctx.strokeStyle = `rgba(255, 255, 255, ${Math.max(0, 0.7 - rip / (R * 0.72))})`;
          ctx.lineWidth = 1.6;
          ctx.beginPath();
          ctx.arc(0, 0, rip, 0, Math.PI * 2);
          ctx.stroke();
        }

        // Small label
        ctx.fillStyle = 'rgba(255,255,255,0.92)';
        ctx.font = `600 ${Math.max(8, Math.round(S * 0.12))}px Kanit, sans-serif`;
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText('ถังน้ำ', 0, R * 0.02);

        ctx.restore();
      }

      /**
       * Levels 2–5 Target: Industrial Wastewater Treatment Pond (บ่อบำบัดน้ำเสีย)
       */
      function drawWastewaterPond(cell, time) {
        const S = state.cellPx;
        const x = cell.c * S;
        const y = cell.r * S;
        const pad = S * 0.08;
        const w = S - pad * 2;
        const h = S - pad * 2;

        ctx.save();

        // Concrete outer basin edge
        ctx.fillStyle = '#94a3b8';
        ctx.strokeStyle = '#64748b';
        ctx.lineWidth = 2;
        drawRoundedRect(x + pad, y + pad, w, h, S * 0.14);
        ctx.fill();
        ctx.stroke();

        // Inner water basin (smoothly clears from murky dark olive/brown to sparkling cyan)
        const ox = cell.oxygenLevel;
        const rCol = Math.round(74 * (1 - ox) + 0 * ox);
        const gCol = Math.round(78 * (1 - ox) + 180 * ox);
        const bCol = Math.round(52 * (1 - ox) + 216 * ox);

        const inPad = pad + S * 0.08;
        const iw = S - inPad * 2;
        const ih = S - inPad * 2;

        const waterGrad = ctx.createLinearGradient(x + inPad, y + inPad, x + inPad, y + inPad + ih);
        waterGrad.addColorStop(0, `rgb(${Math.min(255, rCol + 25)}, ${Math.min(255, gCol + 30)}, ${Math.min(255, bCol + 25)})`);
        waterGrad.addColorStop(1, `rgb(${rCol}, ${gCol}, ${bCol})`);

        ctx.fillStyle = waterGrad;
        drawRoundedRect(x + inPad, y + inPad, iw, ih, S * 0.09);
        ctx.fill();

        // Rising oxygen bubbles when connected
        if (cell.connected) {
          const full = state.leaks.length === 0;
          const count = full ? 10 : 4;
          for (let i = 0; i < count; i++) {
            const phase = ((time * (full ? 0.0018 : 0.0009) + i * 0.27) % 1);
            const bx = x + inPad + iw * (0.18 + ((i * 37) % 64) / 100);
            const by = y + inPad + ih * (0.85 - phase * 0.7);
            const br = (full ? 2.5 : 1.7) + (i % 3) * 0.9;

            ctx.fillStyle = `rgba(255, 255, 255, ${(1 - phase) * (full ? 0.85 : 0.45)})`;
            ctx.beginPath();
            ctx.arc(bx, by, br, 0, Math.PI * 2);
            ctx.fill();
          }
        }

        // Subtle label
        ctx.fillStyle = 'rgba(255,255,255,0.92)';
        ctx.font = `600 ${Math.max(8, Math.round(S * 0.12))}px Kanit, sans-serif`;
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText(cell.connected && state.leaks.length === 0 ? 'ใสสะอาด' : 'บ่อบำบัด', x + S / 2, y + S / 2);

        ctx.restore();
      }

      /**
       * Custom-drawn Industrial Obstacles (Concrete block / PVC Box / Floor Grate)
       */
      function drawObstacle(cell) {
        const S = state.cellPx;
        const x = cell.c * S;
        const y = cell.r * S;
        const pad = S * 0.12;
        const w = S - pad * 2;
        const h = S - pad * 2;

        ctx.save();
        if (cell.variant === 0) {
          // Concrete block with caution stripes
          ctx.fillStyle = '#94a3b8';
          ctx.strokeStyle = '#64748b';
          ctx.lineWidth = 2;
          drawRoundedRect(x + pad, y + pad, w, h, S * 0.1);
          ctx.fill();
          ctx.stroke();

          ctx.fillStyle = '#cbd5e1';
          drawRoundedRect(x + pad + 4, y + pad + 4, w - 8, h * 0.42, 4);
          ctx.fill();

          // Diagonal hazard bar
          ctx.fillStyle = '#475569';
          ctx.fillRect(x + pad + 6, y + S * 0.62, w - 12, S * 0.08);
        } else if (cell.variant === 1) {
          // Gray PVC Equipment Box
          ctx.fillStyle = '#64748b';
          ctx.strokeStyle = '#334155';
          ctx.lineWidth = 2;
          drawRoundedRect(x + pad, y + pad, w, h, S * 0.12);
          ctx.fill();
          ctx.stroke();

          // Status LED
          ctx.fillStyle = '#f59e0b';
          ctx.beginPath();
          ctx.arc(x + S * 0.32, y + S * 0.34, S * 0.05, 0, Math.PI * 2);
          ctx.fill();

          // Vent slots
          ctx.strokeStyle = '#334155';
          ctx.lineWidth = 2;
          for (let i = 0; i < 3; i++) {
            const ly = y + S * (0.5 + i * 0.11);
            ctx.beginPath();
            ctx.moveTo(x + S * 0.28, ly);
            ctx.lineTo(x + S * 0.72, ly);
            ctx.stroke();
          }
        } else {
          // Bolted Metal Floor Grate
          ctx.fillStyle = '#cbd5e1';
          ctx.strokeStyle = '#64748b';
          ctx.lineWidth = 2;
          drawRoundedRect(x + pad, y + pad, w, h, S * 0.08);
          ctx.fill();
          ctx.stroke();

          ctx.strokeStyle = '#94a3b8';
          ctx.lineWidth = 2;
          for (let i = 1; i <= 3; i++) {
            const gx = x + pad + (w / 4) * i;
            ctx.beginPath();
            ctx.moveTo(gx, y + pad + 4);
            ctx.lineTo(gx, y + pad + h - 4);
            ctx.stroke();
          }
        }
        ctx.restore();
      }

      /**
       * Leak VFX: Red warning pulse + hissing white air-puff particles
       */
      function updateAndDrawLeaks(dt, time) {
        const S = state.cellPx;

        // Spawn particles at each leak port
        for (const leak of state.leaks) {
          const px = leak.c * S + S / 2 + DC[leak.dir] * (S * 0.48);
          const py = leak.r * S + S / 2 + DR[leak.dir] * (S * 0.48);

          // Red warning pulse ring
          const pulse = 0.5 + 0.5 * Math.sin(time * 0.012);
          ctx.save();
          ctx.strokeStyle = `rgba(230, 57, 70, ${0.35 + pulse * 0.55})`;
          ctx.lineWidth = 2.5;
          ctx.beginPath();
          ctx.arc(px, py, S * (0.09 + pulse * 0.06), 0, Math.PI * 2);
          ctx.stroke();
          ctx.restore();

          // Spawn white air-puff particle
          if (Math.random() < 0.42) {
            const spread = (Math.random() - 0.5) * 0.9;
            const speed = S * (0.7 + Math.random() * 0.6);
            state.leakParticles.push({
              x: px,
              y: py,
              vx: (DC[leak.dir] + (DR[leak.dir] !== 0 ? spread : 0)) * speed,
              vy: (DR[leak.dir] + (DC[leak.dir] !== 0 ? spread : 0)) * speed,
              r: S * 0.04,
              life: 1.0
            });
          }
        }

        // Update & draw particles
        for (let i = state.leakParticles.length - 1; i >= 0; i--) {
          const p = state.leakParticles[i];
          p.x += p.vx * dt;
          p.y += p.vy * dt;
          p.r += S * 0.14 * dt;
          p.life -= dt * 2.4;

          if (p.life <= 0) {
            state.leakParticles.splice(i, 1);
            continue;
          }

          ctx.fillStyle = `rgba(255, 255, 255, ${p.life * 0.85})`;
          ctx.strokeStyle = `rgba(186, 230, 253, ${p.life * 0.7})`;
          ctx.lineWidth = 1;
          ctx.beginPath();
          ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
          ctx.fill();
          ctx.stroke();
        }
      }

      // =========================================================================
      // 10. MAIN ANIMATION LOOP
      // =========================================================================
      function animate(time) {
        const dt = Math.min(0.05, (time - (state.lastTime || time)) / 1000);
        state.lastTime = time;

        const N = state.gridSize;

        // Smooth 150ms rotation animation & water oxygenation interpolation
        for (let r = 0; r < N; r++) {
          for (let c = 0; c < N; c++) {
            const cell = state.grid[r][c];
            if (cell.animProgress < 1) {
              cell.animProgress = Math.min(1, cell.animProgress + dt / 0.15);
              // Ease-out cubic
              const t = 1 - Math.pow(1 - cell.animProgress, 3);
              cell.visualAngle = cell.animStartAngle + (cell.animTargetAngle - cell.animStartAngle) * t;
            }
            if (cell.type === 'bucket' || cell.type === 'pond') {
              const targetOx = cell.connected ? (state.leaks.length === 0 ? 1 : 0.4) : 0;
              cell.oxygenLevel += (targetOx - cell.oxygenLevel) * Math.min(1, dt * 3.5);
            }
          }
        }

        // Render scene
        drawWorkshopGrid();

        for (let r = 0; r < N; r++) {
          for (let c = 0; c < N; c++) {
            const cell = state.grid[r][c];
            if (cell.type === 'obstacle') drawObstacle(cell);
            else if (ROTATABLE_TYPES.has(cell.type)) drawHoseTile(cell, time);
            else if (cell.type === 'bucket') drawTestBucket(cell, time);
            else if (cell.type === 'pond') drawWastewaterPond(cell, time);
            else if (cell.type === 'pump') drawFujiMACPump(cell, time);
          }
        }

        updateAndDrawLeaks(dt, time);

        requestAnimationFrame(animate);
      }

      // Start game on window load
      window.onload = function () {
        loadLevel(0);
        requestAnimationFrame(animate);
      };
    })();
  </script>
</body>
</html>