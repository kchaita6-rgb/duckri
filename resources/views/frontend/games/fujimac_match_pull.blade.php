{{-- มินิเกม FujiMAC Match & Pull (หน้า HTML เต็มในตัวสำหรับฝัง iframe) — เกม 2D Puzzle สลับเพชรเรียงสีสะสมพลังเทอร์โบเพื่อลากสายลม FujiMAC เข้าบ่อบำบัด --}}
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
  <title>FujiMAC Match & Pull — เกมสลับเพชรลากสายลมฟูจิแมค | Duck Riders</title>
  <meta name="description" content="เกม 2D Puzzle สลับเพชรลากสายลมเติมอากาศจากปั๊มลม FujiMAC พร้อมโหมดเทอร์โบ เสียงเอฟเฟกต์ และหลายด่านท้าทาย" />
  <link rel="canonical" href="https://www.duckriders.co.th/games/fujimac-match-pull" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  {{-- ชุดสไตล์ CSS ของเกม FujiMAC Match & Pull --}}
  <style>
    :root {
      --bg-dark: #0f172a;
      --bg-panel: #1e293b;
      --bg-light: #f1f5f9;
      --cyan: #00a8e8;
      --cyan-bright: #38bdf8;
      --red: #e63946;
      --amber: #f59e0b;
      --emerald: #10b981;
      --slate-700: #334155;
      --slate-400: #94a3b8;
      --white: #ffffff;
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
      font-family: 'Prompt', -apple-system, BlinkMacSystemFont, sans-serif;
      background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
      color: var(--white);
    }

    .game-shell {
      display: flex;
      flex-direction: column;
      width: 100%;
      height: 100dvh;
      max-width: 780px;
      margin: 0 auto;
      padding: 8px 10px;
      gap: 6px;
    }

    /* 1. TOP HUD BAR */
    .hud-bar {
      background: rgba(30, 41, 59, 0.95);
      border: 1.5px solid rgba(148, 163, 184, 0.25);
      border-radius: 14px;
      padding: 6px 10px;
      display: flex;
      flex-direction: column;
      gap: 5px;
      flex-shrink: 0;
      box-shadow: 0 4px 14px rgba(0, 0, 0, 0.28);
    }

    .hud-row-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 6px;
      flex-wrap: wrap;
    }

    .brand-group {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .level-select {
      background: linear-gradient(135deg, var(--cyan), #0284c7);
      color: #fff;
      border: none;
      border-radius: 999px;
      padding: 3px 10px;
      font-family: inherit;
      font-size: 0.78rem;
      font-weight: 700;
      cursor: pointer;
      outline: none;
    }

    .level-select option {
      background: #1e293b;
      color: #fff;
    }

    .level-name {
      font-size: 0.85rem;
      font-weight: 600;
      color: #e2e8f0;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      max-width: 190px;
    }

    .hud-controls {
      display: flex;
      align-items: center;
      gap: 5px;
    }

    .icon-btn {
      background: rgba(255, 255, 255, 0.08);
      border: 1px solid rgba(255, 255, 255, 0.16);
      color: #f8fafc;
      border-radius: 9px;
      padding: 4px 8px;
      font-family: inherit;
      font-size: 0.74rem;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.15s ease, transform 0.1s ease;
    }

    .icon-btn:hover {
      background: rgba(255, 255, 255, 0.16);
    }

    .icon-btn:active {
      transform: scale(0.95);
    }

    .hud-row-stats {
      display: grid;
      grid-template-columns: auto 1fr auto auto;
      align-items: center;
      gap: 8px;
    }

    .moves-pill {
      background: #0f172a;
      border: 1.5px solid #38bdf8;
      border-radius: 10px;
      padding: 3px 9px;
      display: flex;
      align-items: center;
      gap: 5px;
      font-size: 0.78rem;
      font-weight: 600;
    }

    .moves-pill strong {
      font-size: 1rem;
      color: #38bdf8;
      min-width: 22px;
      text-align: center;
    }

    .moves-pill.danger {
      border-color: var(--red);
      background: rgba(230, 57, 70, 0.18);
      animation: pulseWarn 0.85s infinite;
    }

    .moves-pill.danger strong {
      color: #ff6b78;
    }

    @keyframes pulseWarn {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.05); }
    }

    .bars-stack {
      display: flex;
      flex-direction: column;
      gap: 4px;
      min-width: 0;
    }

    .bar-line {
      display: flex;
      align-items: center;
      gap: 6px;
      font-size: 0.7rem;
      color: #cbd5e1;
    }

    .bar-track {
      flex: 1;
      height: 8px;
      background: #0f172a;
      border-radius: 999px;
      overflow: hidden;
      border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .bar-fill-dist {
      height: 100%;
      width: 0%;
      background: linear-gradient(90deg, #00a8e8, #38bdf8, #34d399);
      border-radius: 999px;
      transition: width 0.25s ease;
    }

    .bar-fill-turbo {
      height: 100%;
      width: 0%;
      background: linear-gradient(90deg, #10b981, #a3e635);
      border-radius: 999px;
      transition: width 0.25s ease;
    }

    .score-pill {
      background: rgba(15, 23, 42, 0.8);
      border: 1px solid rgba(148, 163, 184, 0.25);
      border-radius: 10px;
      padding: 3px 9px;
      text-align: right;
      font-size: 0.72rem;
      color: #94a3b8;
    }

    .score-pill strong {
      display: block;
      font-size: 0.9rem;
      color: #fbbf24;
      line-height: 1.1;
    }

    /* 2. TOP ANIMATED ACTION STAGE */
    .stage-wrap {
      width: 100%;
      height: 30%;
      min-height: 140px;
      max-height: 225px;
      background: #e2e8f0;
      border-radius: 16px;
      border: 2px solid #334155;
      overflow: hidden;
      position: relative;
      flex-shrink: 0;
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.3);
    }

    canvas#stageCanvas {
      width: 100%;
      height: 100%;
      display: block;
    }

    /* 3. BOTTOM MATCH-3 PUZZLE BOARD */
    .board-zone {
      flex: 1;
      min-height: 0;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 6px;
      position: relative;
    }

    .board-frame {
      background: linear-gradient(145deg, #1e293b, #0f172a);
      border: 2.5px solid #334155;
      border-radius: 18px;
      padding: 7px;
      box-shadow: 0 10px 28px rgba(0, 0, 0, 0.45), inset 0 1px 0 rgba(255, 255, 255, 0.1);
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
    }

    canvas#boardCanvas {
      display: block;
      border-radius: 12px;
      touch-action: none;
      cursor: pointer;
    }

    /* Toast banner for Auto-Shuffle / Turbo */
    .toast-banner {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%) scale(0.85);
      background: rgba(15, 23, 42, 0.92);
      border: 2px solid #38bdf8;
      color: #fff;
      padding: 8px 18px;
      border-radius: 999px;
      font-size: 0.95rem;
      font-weight: 700;
      pointer-events: none;
      opacity: 0;
      transition: all 0.25s ease;
      z-index: 20;
      white-space: nowrap;
      box-shadow: 0 8px 24px rgba(0, 168, 232, 0.4);
    }

    .toast-banner.show {
      opacity: 1;
      transform: translate(-50%, -50%) scale(1);
    }

    /* 4. COMPACT LEGEND STRIP */
    .legend-strip {
      width: 100%;
      background: rgba(30, 41, 59, 0.88);
      border: 1px solid rgba(148, 163, 184, 0.22);
      border-radius: 12px;
      padding: 5px 10px;
      display: flex;
      align-items: center;
      justify-content: space-around;
      flex-wrap: wrap;
      gap: 6px;
      font-size: 0.72rem;
      color: #cbd5e1;
      flex-shrink: 0;
    }

    .legend-item {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      white-space: nowrap;
    }

    .dot {
      width: 10px;
      height: 10px;
      border-radius: 50%;
      display: inline-block;
    }

    /* MODALS */
    .modal-backdrop {
      position: fixed;
      inset: 0;
      background: rgba(15, 23, 42, 0.72);
      backdrop-filter: blur(5px);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 16px;
      z-index: 100;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.22s ease;
    }

    .modal-backdrop.open {
      opacity: 1;
      pointer-events: auto;
    }

    .modal-card {
      background: #1e293b;
      border: 2px solid #38bdf8;
      border-radius: 22px;
      padding: 22px 20px;
      width: 100%;
      max-width: 410px;
      text-align: center;
      box-shadow: 0 20px 50px rgba(0, 0, 0, 0.55);
      transform: scale(0.92);
      transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .modal-backdrop.open .modal-card {
      transform: scale(1);
    }

    .modal-title {
      font-size: 1.35rem;
      font-weight: 700;
      color: #fff;
      margin-bottom: 6px;
    }

    .modal-sub {
      font-size: 0.85rem;
      color: #94a3b8;
      margin-bottom: 12px;
    }

    .stars-row {
      font-size: 2.1rem;
      letter-spacing: 6px;
      margin: 6px 0 10px;
    }

    .star-on { color: #fbbf24; text-shadow: 0 0 12px rgba(251, 191, 36, 0.5); }
    .star-off { color: #475569; }

    .modal-stats-box {
      background: #0f172a;
      border-radius: 12px;
      padding: 10px 14px;
      margin-bottom: 16px;
      display: flex;
      justify-content: space-around;
      font-size: 0.82rem;
      color: #cbd5e1;
    }

    .modal-stats-box strong {
      display: block;
      font-size: 1.05rem;
      color: #38bdf8;
    }

    .help-list {
      text-align: left;
      font-size: 0.8rem;
      color: #e2e8f0;
      line-height: 1.5;
      background: #0f172a;
      border-radius: 12px;
      padding: 12px 14px;
      margin-bottom: 16px;
      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    .modal-actions {
      display: flex;
      gap: 10px;
      justify-content: center;
    }

    .btn-primary {
      flex: 1;
      background: linear-gradient(135deg, #00a8e8, #0284c7);
      color: #fff;
      border: none;
      border-radius: 12px;
      padding: 10px 16px;
      font-family: inherit;
      font-size: 0.92rem;
      font-weight: 700;
      cursor: pointer;
      box-shadow: 0 6px 16px rgba(0, 168, 232, 0.35);
    }

    .btn-secondary {
      background: #334155;
      color: #f8fafc;
      border: 1px solid #475569;
      border-radius: 12px;
      padding: 10px 16px;
      font-family: inherit;
      font-size: 0.9rem;
      font-weight: 600;
      cursor: pointer;
    }

    @media (max-width: 520px) {
      .game-shell { padding: 5px 6px; gap: 5px; }
      .hud-bar { padding: 5px 8px; }
      .level-name { max-width: 125px; font-size: 0.76rem; }
      .stage-wrap { height: 28%; min-height: 125px; }
      .legend-strip { font-size: 0.66rem; padding: 4px 6px; }
    }
  </style>
</head>
<body>
  <div class="game-shell">
    <!-- TOP HUD BAR -->
    {{-- แถบ HUD แสดงคะแนน จำนวนตา พลังเทอร์โบ ระยะสายลม และปุ่มควบคุม --}}
    <header class="hud-bar">
      <div class="hud-row-top">
        <div class="brand-group">
          <select id="levelSelect" class="level-select" aria-label="เลือกด่าน"></select>
          <span class="level-name" id="levelName">ทดสอบถังหน้าโรงงาน</span>
        </div>
        <div class="hud-controls">
          <button class="icon-btn" id="helpBtn" type="button">❓ วิธีเล่น</button>
          <button class="icon-btn" id="restartBtn" type="button">🔄 เริ่มใหม่</button>
          <button class="icon-btn" id="soundBtn" type="button">🔊</button>
        </div>
      </div>

      <div class="hud-row-stats">
        <div class="moves-pill" id="movesPill">
          <span>ตา:</span>
          <strong id="movesText">18</strong>
        </div>

        <div class="bars-stack">
          <div class="bar-line">
            <span style="min-width:68px;">ระยะสายลม</span>
            <div class="bar-track"><div class="bar-fill-dist" id="distFill"></div></div>
            <strong id="distText" style="min-width:66px;text-align:right;color:#38bdf8;">0.0/18m</strong>
          </div>
          <div class="bar-line">
            <span style="min-width:68px;">⚡ เทอร์โบ</span>
            <div class="bar-track"><div class="bar-fill-turbo" id="turboFill"></div></div>
            <strong id="turboText" style="min-width:66px;text-align:right;color:#34d399;">0%</strong>
          </div>
        </div>

        <div class="score-pill">
          คะแนน
          <strong id="scoreText">0</strong>
        </div>
      </div>
    </header>

    <!-- TOP ANIMATED ACTION STAGE -->
    <section class="stage-wrap" id="stageWrap">
      <canvas id="stageCanvas"></canvas>
    </section>

    <!-- BOTTOM MATCH-3 PUZZLE BOARD -->
    {{-- พื้นที่เวทีฉากปั๊มลมด้านบนและกระดานจับคู่เพชร --}}
    <main class="board-zone" id="boardZone">
      <div class="board-frame">
        <canvas id="boardCanvas"></canvas>
        <div class="toast-banner" id="toastBanner">สลับกระดานอัตโนมัติ!</div>
      </div>
    </main>

    <!-- COMPACT LEGEND STRIP -->
    <footer class="legend-strip">
      <span class="legend-item"><span class="dot" style="background:#e2e8f0;border:1px solid #94a3b8;"></span> สายยาง = ลากไกล +30%</span>
      <span class="legend-item"><span class="dot" style="background:#f59e0b;"></span> ประแจ = ทำลายสิ่งกีดขวาง</span>
      <span class="legend-item"><span class="dot" style="background:#10b981;"></span> ใบไม้ = ชาร์จเทอร์โบ</span>
      <span class="legend-item"><span class="dot" style="background:#38bdf8;"></span> เรียง 4-5 = ไอเทมพิเศษ</span>
    </footer>
  </div>

  <!-- WIN MODAL -->
  {{-- Modal แจ้งผลเมื่อผ่านด่าน (เติมอากาศสำเร็จ) --}}
  <div class="modal-backdrop" id="winModal">
    <div class="modal-card">
      <div class="modal-title">🎉 เติมอากาศสำเร็จ!</div>
      <div class="modal-sub" id="winSub">น้ำเสียใสสะอาดแล้ว!</div>
      <div class="stars-row" id="winStars"></div>
      <div class="modal-stats-box">
        <div>ระยะที่ลาก<strong id="winDist">18m</strong></div>
        <div>คะแนนรวม<strong id="winScore">1,250</strong></div>
        <div>ตาที่เหลือ<strong id="winMoves">6</strong></div>
      </div>
      <div class="modal-actions">
        <button class="btn-secondary" id="winReplayBtn" type="button">เล่นซ้ำ</button>
        <button class="btn-primary" id="winNextBtn" type="button">ด่านถัดไป ➜</button>
      </div>
      <div style="margin-top: 12px; text-align: center;">
        <a href="{{ url('/products?type=fujimac') }}" target="_top" style="font-size: 0.85rem; color: var(--cyan-bright); text-decoration: none; font-weight: 600;">ดูรายละเอียดปั๊มลม FujiMAC ทุกรุ่น ↗</a>
      </div>
    </div>
  </div>

  <!-- LOSE MODAL -->
  {{-- Modal แจ้งผลเมื่อตาหมดก่อนถึงบ่อบำบัด --}}
  <div class="modal-backdrop" id="loseModal">
    <div class="modal-card" style="border-color:#e63946;">
      <div class="modal-title">😅 ตาหมดก่อนถึงบ่อ!</div>
      <div class="modal-sub">อีกนิดเดียวสายลมก็จะถึงบ่อบำบัดแล้ว ลองใหม่อีกครั้งนะ!</div>
      <div class="modal-stats-box">
        <div>ระยะที่ลากได้<strong id="loseDist">14.2m</strong></div>
        <div>คะแนน<strong id="loseScore">850</strong></div>
      </div>
      <div class="modal-actions">
        <button class="btn-primary" id="loseRetryBtn" type="button">ลองอีกครั้ง ↻</button>
      </div>
    </div>
  </div>

  <!-- HOW TO PLAY MODAL -->
  {{-- Modal แสดงวิธีเล่นเกม --}}
  <div class="modal-backdrop" id="helpModal">
    <div class="modal-card">
      <div class="modal-title">📖 วิธีเล่น FujiMAC Match & Pull</div>
      <div class="help-list">
        <div>• <strong>คลิกหรือลากสลับเพชร</strong> ที่อยู่ติดกันให้เรียงสีเดียวกัน 3 ชิ้นขึ้นไป เพื่อให้ช่างลากสายยางจากปั๊มลม FujiMAC ไปยังบ่อน้ำเสีย</div>
        <div>• <strong>ขดสายยาง (สีเงิน)</strong>: ช่วยลากสายไปข้างหน้าได้ไกลขึ้น +30%</div>
        <div>• <strong>ประแจ (สีส้ม)</strong>: ใช้ทำลายสิ่งกีดขวางบนทางเดิน (ลังไม้, ท่อพันกัน, วาล์วโคลน)</div>
        <div>• <strong>ใบไม้อีโค (สีเขียว)</strong>: ชาร์จเกจ <strong>เทอร์โบ</strong> เมื่อเต็ม 100% จะปล่อยลม FujiMAC Air Blast (+3m และทำลายสิ่งกีดขวาง!)</div>
        <div>• <strong>เรียง 4 ชิ้น</strong> = ท่อลมพุ่ง (เคลียร์ทั้งแถว/คอลัมน์) | <strong>รูปตัว L/T</strong> = ระเบิดฟองลม (3x3) | <strong>เรียง 5 ชิ้น</strong> = แกนปั๊มเทอร์โบ (สลับกับสีไหนทำลายสีนั้นทั้งกระดาน!)</div>
      </div>
      <div class="modal-actions">
        <button class="btn-primary" id="helpCloseBtn" type="button">เข้าใจแล้ว ลุยเลย!</button>
      </div>
    </div>
  </div>

  {{-- ลอจิกเกมหลัก: ระบบ Match-3, โหมดเทอร์โบ, แรงโน้มถ่วง, การดึงสายลม และการวาด Canvas --}}
  <script>
    (function () {
      'use strict';

      // =========================================================================
      // 1. LEVEL DEFINITIONS
      // =========================================================================
      const LEVELS = [
        {
          id: 1,
          name: 'ทดสอบถังหน้าโรงงาน',
          targetDist: 18,
          moves: 18,
          targetType: 'bucket',
          obstacles: []
        },
        {
          id: 2,
          name: 'บ่อบำบัดจุดที่ 1',
          targetDist: 24,
          moves: 20,
          targetType: 'pond',
          obstacles: [
            { posRatio: 0.50, hp: 1, maxHp: 1, kind: 'crate' }
          ]
        },
        {
          id: 3,
          name: 'ลานวางท่อโรงงาน',
          targetDist: 30,
          moves: 22,
          targetType: 'pond',
          obstacles: [
            { posRatio: 0.35, hp: 1, maxHp: 1, kind: 'crate' },
            { posRatio: 0.70, hp: 2, maxHp: 2, kind: 'pipes' }
          ]
        },
        {
          id: 4,
          name: 'บ่อบำบัดน้ำเสียหลัก',
          targetDist: 36,
          moves: 24,
          targetType: 'pond',
          obstacles: [
            { posRatio: 0.40, hp: 2, maxHp: 2, kind: 'sludge' },
            { posRatio: 0.75, hp: 2, maxHp: 2, kind: 'pipes' }
          ]
        },
        {
          id: 5,
          name: 'โรงบำบัดครบวงจร',
          targetDist: 42,
          moves: 25,
          targetType: 'pond',
          obstacles: [
            { posRatio: 0.30, hp: 1, maxHp: 1, kind: 'crate' },
            { posRatio: 0.60, hp: 2, maxHp: 2, kind: 'sludge' },
            { posRatio: 0.85, hp: 2, maxHp: 2, kind: 'pipes' }
          ]
        }
      ];

      // 5 Gem Types: 0=Bubble, 1=Hose, 2=Wrench, 3=WaterDrop, 4=EcoLeaf
      const GEM_COLORS = ['#00b4d8', '#cbd5e1', '#f59e0b', '#2563eb', '#10b981'];
      const GRID_SIZE = 7;

      // =========================================================================
      // 2. WEB AUDIO API SYNTHESIZER
      // =========================================================================
      class SoundEngine {
        constructor() {
          this.ctx = null;
          this.muted = false;
        }
        init() {
          if (!this.ctx) {
            const AC = window.AudioContext || window.webkitAudioContext;
            if (AC) this.ctx = new AC();
          }
          if (this.ctx && this.ctx.state === 'suspended') this.ctx.resume();
        }
        playSwap() {
          if (this.muted) return;
          this.init();
          if (!this.ctx) return;
          const now = this.ctx.currentTime;
          const osc = this.ctx.createOscillator();
          const gain = this.ctx.createGain();
          osc.type = 'sine';
          osc.frequency.setValueAtTime(260, now);
          osc.frequency.exponentialRampToValueAtTime(420, now + 0.08);
          gain.gain.setValueAtTime(0.09, now);
          gain.gain.exponentialRampToValueAtTime(0.001, now + 0.09);
          osc.connect(gain);
          gain.connect(this.ctx.destination);
          osc.start(now);
          osc.stop(now + 0.095);
        }
        playPop(combo = 1) {
          if (this.muted) return;
          this.init();
          if (!this.ctx) return;
          const now = this.ctx.currentTime;
          const baseFreq = 340 * Math.pow(1.12, Math.min(combo - 1, 8));
          const osc = this.ctx.createOscillator();
          const gain = this.ctx.createGain();
          osc.type = 'triangle';
          osc.frequency.setValueAtTime(baseFreq, now);
          osc.frequency.exponentialRampToValueAtTime(baseFreq * 1.45, now + 0.09);
          gain.gain.setValueAtTime(0.13, now);
          gain.gain.exponentialRampToValueAtTime(0.001, now + 0.11);
          osc.connect(gain);
          gain.connect(this.ctx.destination);
          osc.start(now);
          osc.stop(now + 0.12);
        }
        playClang() {
          if (this.muted) return;
          this.init();
          if (!this.ctx) return;
          const now = this.ctx.currentTime;
          const osc = this.ctx.createOscillator();
          const gain = this.ctx.createGain();
          osc.type = 'square';
          osc.frequency.setValueAtTime(680, now);
          osc.frequency.exponentialRampToValueAtTime(220, now + 0.14);
          gain.gain.setValueAtTime(0.11, now);
          gain.gain.exponentialRampToValueAtTime(0.001, now + 0.15);
          osc.connect(gain);
          gain.connect(this.ctx.destination);
          osc.start(now);
          osc.stop(now + 0.16);
        }
        playBlast() {
          if (this.muted) return;
          this.init();
          if (!this.ctx) return;
          const now = this.ctx.currentTime;
          const bufLen = Math.floor(this.ctx.sampleRate * 0.24);
          const buf = this.ctx.createBuffer(1, bufLen, this.ctx.sampleRate);
          const data = buf.getChannelData(0);
          for (let i = 0; i < bufLen; i++) {
            data[i] = (Math.random() * 2 - 1) * (1 - i / bufLen);
          }
          const src = this.ctx.createBufferSource();
          src.buffer = buf;
          const filter = this.ctx.createBiquadFilter();
          filter.type = 'bandpass';
          filter.frequency.setValueAtTime(1200, now);
          filter.frequency.exponentialRampToValueAtTime(300, now + 0.24);
          const gain = this.ctx.createGain();
          gain.gain.setValueAtTime(0.18, now);
          gain.gain.exponentialRampToValueAtTime(0.001, now + 0.24);
          src.connect(filter);
          filter.connect(gain);
          gain.connect(this.ctx.destination);
          src.start(now);
        }
        playWin() {
          if (this.muted) return;
          this.init();
          if (!this.ctx) return;
          const notes = [523.25, 659.25, 783.99, 1046.5, 1318.5];
          notes.forEach((f, idx) => {
            const now = this.ctx.currentTime + idx * 0.085;
            const osc = this.ctx.createOscillator();
            const gain = this.ctx.createGain();
            osc.type = 'sine';
            osc.frequency.setValueAtTime(f, now);
            gain.gain.setValueAtTime(0.001, now);
            gain.gain.linearRampToValueAtTime(0.14, now + 0.02);
            gain.gain.exponentialRampToValueAtTime(0.001, now + 0.36);
            osc.connect(gain);
            gain.connect(this.ctx.destination);
            osc.start(now);
            osc.stop(now + 0.38);
          });
        }
        playLose() {
          if (this.muted) return;
          this.init();
          if (!this.ctx) return;
          const notes = [392, 349.23, 311.13, 261.63];
          notes.forEach((f, idx) => {
            const now = this.ctx.currentTime + idx * 0.14;
            const osc = this.ctx.createOscillator();
            const gain = this.ctx.createGain();
            osc.type = 'triangle';
            osc.frequency.setValueAtTime(f, now);
            gain.gain.setValueAtTime(0.12, now);
            gain.gain.exponentialRampToValueAtTime(0.001, now + 0.28);
            osc.connect(gain);
            gain.connect(this.ctx.destination);
            osc.start(now);
            osc.stop(now + 0.3);
          });
        }
      }
      const sfx = new SoundEngine();

      // =========================================================================
      // 3. DOM REFERENCES & GAME STATE
      // =========================================================================
      const stageCanvas = document.getElementById('stageCanvas');
      const sCtx = stageCanvas.getContext('2d');
      const boardCanvas = document.getElementById('boardCanvas');
      const bCtx = boardCanvas.getContext('2d');

      const levelSelect = document.getElementById('levelSelect');
      const levelNameEl = document.getElementById('levelName');
      const movesPill = document.getElementById('movesPill');
      const movesText = document.getElementById('movesText');
      const distFill = document.getElementById('distFill');
      const distText = document.getElementById('distText');
      const turboFill = document.getElementById('turboFill');
      const turboText = document.getElementById('turboText');
      const scoreText = document.getElementById('scoreText');
      const toastBanner = document.getElementById('toastBanner');

      const winModal = document.getElementById('winModal');
      const loseModal = document.getElementById('loseModal');
      const helpModal = document.getElementById('helpModal');

      const state = {
        levelIdx: 0,
        phase: 'IDLE', // IDLE, SWAPPING, REVERTING, CLEARING, FALLING, WINNING, LOST
        grid: [],      // 7x7 array of tile objects
        selected: null,
        dragStart: null,
        swapAnim: null,
        clearTimer: 0,
        combo: 0,
        movesLeft: 18,
        score: 0,
        targetDist: 18,
        dist: 0,
        visualDist: 0,
        turbo: 0,
        obstacles: [],
        pumpPulse: 0,
        waterClarity: 0, // 0 = murky, 1 = sparkling clear
        hosePulses: [],  // 0..1 progress along hose
        stageFloats: [],
        boardFloats: [],
        boardParticles: [],
        beams: [],
        idleTime: 0,
        hintPair: null,
        boardPx: 350,
        cellPx: 50,
        stageW: 600,
        stageH: 180,
        lastTime: 0
      };

      // =========================================================================
      // 4. INITIALIZATION & LEVEL SETUP
      // =========================================================================
      function populateLevelSelect() {
        levelSelect.innerHTML = '';
        LEVELS.forEach((lvl, i) => {
          const opt = document.createElement('option');
          opt.value = i;
          opt.textContent = `ด่าน ${lvl.id}/5`;
          levelSelect.appendChild(opt);
        });
      }

      function showToast(msg) {
        toastBanner.textContent = msg;
        toastBanner.classList.add('show');
        clearTimeout(state.toastTimer);
        state.toastTimer = setTimeout(() => toastBanner.classList.remove('show'), 1400);
      }

      function loadLevel(idx) {
        state.levelIdx = idx;
        const lvl = LEVELS[idx];
        levelSelect.value = idx;
        levelNameEl.textContent = lvl.name;

        state.phase = 'IDLE';
        state.selected = null;
        state.dragStart = null;
        state.swapAnim = null;
        state.combo = 0;
        state.movesLeft = lvl.moves;
        state.score = 0;
        state.targetDist = lvl.targetDist;
        state.dist = 0;
        state.visualDist = 0;
        state.turbo = 0;
        state.pumpPulse = 0;
        state.waterClarity = 0;
        state.hosePulses = [];
        state.stageFloats = [];
        state.boardFloats = [];
        state.boardParticles = [];
        state.beams = [];
        state.idleTime = 0;
        state.hintPair = null;

        state.obstacles = lvl.obstacles.map(o => ({
          ...o,
          distPos: o.posRatio * lvl.targetDist,
          hitFlash: 0
        }));

        winModal.classList.remove('open');
        loseModal.classList.remove('open');

        generateInitialBoard();
        updateHUD();
        resizeAll();
      }

      function createTile(r, c, type, special = null) {
        return {
          r, c,
          type,        // 0..4
          special,     // null | 'row' | 'col' | 'bomb' | 'turbo'
          x: c,
          y: r,
          scale: 1,
          clearing: false
        };
      }

      function generateInitialBoard() {
        let attempts = 0;
        do {
          state.grid = [];
          for (let r = 0; r < GRID_SIZE; r++) {
            const row = [];
            for (let c = 0; c < GRID_SIZE; c++) {
              let type;
              do {
                type = Math.floor(Math.random() * 5);
              } while (
                (c >= 2 && row[c - 1].type === type && row[c - 2].type === type) ||
                (r >= 2 && state.grid[r - 1][c].type === type && state.grid[r - 2][c].type === type)
              );
              row.push(createTile(r, c, type));
            }
            state.grid.push(row);
          }
          attempts++;
        } while (!findValidMove() && attempts < 30);
      }

      function updateHUD() {
        movesText.textContent = state.movesLeft;
        movesPill.classList.toggle('danger', state.movesLeft <= 5);
        const pct = Math.min(100, (state.dist / state.targetDist) * 100);
        distFill.style.width = `${pct}%`;
        distText.textContent = `${state.dist.toFixed(1)}/${state.targetDist}m`;
        turboFill.style.width = `${Math.min(100, state.turbo)}%`;
        turboText.textContent = `${Math.round(Math.min(100, state.turbo))}%`;
        scoreText.textContent = state.score.toLocaleString();
      }

      // =========================================================================
      // 5. MATCH-3 LOGIC, SPECIALS & VALID MOVE FINDER
      // =========================================================================
      function findMatches() {
        const horiz = [];
        const vert = [];

        // Horizontal runs
        for (let r = 0; r < GRID_SIZE; r++) {
          let c = 0;
          while (c < GRID_SIZE) {
            const t = state.grid[r][c];
            if (!t || t.special === 'turbo') { c++; continue; }
            let end = c + 1;
            while (end < GRID_SIZE && state.grid[r][end] && state.grid[r][end].special !== 'turbo' && state.grid[r][end].type === t.type) {
              end++;
            }
            if (end - c >= 3) {
              const cells = [];
              for (let k = c; k < end; k++) cells.push({ r, c: k });
              horiz.push({ type: t.type, cells, dir: 'h' });
            }
            c = end;
          }
        }

        // Vertical runs
        for (let c = 0; c < GRID_SIZE; c++) {
          let r = 0;
          while (r < GRID_SIZE) {
            const t = state.grid[r][c];
            if (!t || t.special === 'turbo') { r++; continue; }
            let end = r + 1;
            while (end < GRID_SIZE && state.grid[end][c] && state.grid[end][c].special !== 'turbo' && state.grid[end][c].type === t.type) {
              end++;
            }
            if (end - r >= 3) {
              const cells = [];
              for (let k = r; k < end; k++) cells.push({ r: k, c });
              vert.push({ type: t.type, cells, dir: 'v' });
            }
            r = end;
          }
        }

        const matchedSet = new Set();
        const spawns = []; // { r, c, type, special }

        // Check L / T intersections first
        const usedH = new Set();
        const usedV = new Set();
        horiz.forEach((h, hi) => {
          vert.forEach((v, vi) => {
            if (h.type !== v.type) return;
            const inter = h.cells.find(hc => v.cells.some(vc => vc.r === hc.r && vc.c === hc.c));
            if (inter) {
              usedH.add(hi);
              usedV.add(vi);
              h.cells.forEach(p => matchedSet.add(`${p.r},${p.c}`));
              v.cells.forEach(p => matchedSet.add(`${p.r},${p.c}`));
              spawns.push({ r: inter.r, c: inter.c, type: h.type, special: 'bomb' });
            }
          });
        });

        // Remaining horizontal runs
        horiz.forEach((h, hi) => {
          h.cells.forEach(p => matchedSet.add(`${p.r},${p.c}`));
          if (!usedH.has(hi)) {
            const mid = h.cells[Math.floor(h.cells.length / 2)];
            if (h.cells.length >= 5) {
              spawns.push({ r: mid.r, c: mid.c, type: h.type, special: 'turbo' });
            } else if (h.cells.length === 4) {
              spawns.push({ r: mid.r, c: mid.c, type: h.type, special: 'row' });
            }
          }
        });

        // Remaining vertical runs
        vert.forEach((v, vi) => {
          v.cells.forEach(p => matchedSet.add(`${p.r},${p.c}`));
          if (!usedV.has(vi)) {
            const mid = v.cells[Math.floor(v.cells.length / 2)];
            if (v.cells.length >= 5) {
              spawns.push({ r: mid.r, c: mid.c, type: v.type, special: 'turbo' });
            } else if (v.cells.length === 4) {
              spawns.push({ r: mid.r, c: mid.c, type: v.type, special: 'col' });
            }
          }
        });

        return { matchedSet, spawns };
      }

      function findValidMove() {
        for (let r = 0; r < GRID_SIZE; r++) {
          for (let c = 0; c < GRID_SIZE; c++) {
            const t = state.grid[r][c];
            if (!t) continue;
            // Check right & down swaps
            const dirs = [[0, 1], [1, 0]];
            for (const [dr, dc] of dirs) {
              const nr = r + dr, nc = c + dc;
              if (nr >= GRID_SIZE || nc >= GRID_SIZE) continue;
              const nb = state.grid[nr][nc];
              if (!nb) continue;
              if (t.special === 'turbo' || nb.special === 'turbo') {
                return [{ r, c }, { r: nr, c: nc }];
              }
              // Temporarily swap
              state.grid[r][c] = nb;
              state.grid[nr][nc] = t;
              const { matchedSet } = findMatches();
              state.grid[r][c] = t;
              state.grid[nr][nc] = nb;
              if (matchedSet.size > 0) {
                return [{ r, c }, { r: nr, c: nc }];
              }
            }
          }
        }
        return null;
      }

      function shuffleBoard() {
        showToast('🔄 สลับกระดานอัตโนมัติ!');
        let tries = 0;
        do {
          const types = [];
          for (let r = 0; r < GRID_SIZE; r++) {
            for (let c = 0; c < GRID_SIZE; c++) {
              if (!state.grid[r][c].special) types.push(state.grid[r][c].type);
            }
          }
          // Fisher-Yates
          for (let i = types.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [types[i], types[j]] = [types[j], types[i]];
          }
          let k = 0;
          for (let r = 0; r < GRID_SIZE; r++) {
            for (let c = 0; c < GRID_SIZE; c++) {
              if (!state.grid[r][c].special) state.grid[r][c].type = types[k++];
            }
          }
          tries++;
        } while ((findMatches().matchedSet.size > 0 || !findValidMove()) && tries < 25);
        if (!findValidMove()) generateInitialBoard();
      }

      // =========================================================================
      // 6. SWAP, RESOLUTION, OBSTACLES & TURBO ENGINE
      // =========================================================================
      function trySwap(r1, c1, r2, c2) {
        if (state.phase !== 'IDLE') return;
        if (Math.abs(r1 - r2) + Math.abs(c1 - c2) !== 1) return;

        state.selected = null;
        state.idleTime = 0;
        state.hintPair = null;
        state.phase = 'SWAPPING';
        sfx.playSwap();

        state.swapAnim = {
          r1, c1, r2, c2,
          t: 0,
          dur: 0.16,
          reverting: false
        };
      }

      function finishSwap() {
        const { r1, c1, r2, c2, reverting } = state.swapAnim;
        const a = state.grid[r1][c1];
        const b = state.grid[r2][c2];

        if (reverting) {
          a.x = c1; a.y = r1;
          b.x = c2; b.y = r2;
          state.swapAnim = null;
          state.phase = 'IDLE';
          return;
        }

        // Perform swap in grid
        state.grid[r1][c1] = b; b.r = r1; b.c = c1; b.x = c1; b.y = r1;
        state.grid[r2][c2] = a; a.r = r2; a.c = c2; a.x = c2; a.y = r2;
        state.swapAnim = null;

        // Special case: Turbo Core swapped with any gem
        if (a.special === 'turbo' || b.special === 'turbo') {
          state.movesLeft = Math.max(0, state.movesLeft - 1);
          state.combo = 1;
          const targetType = a.special === 'turbo' ? b.type : a.type;
          const clearSet = new Set([`${r1},${c1}`, `${r2},${c2}`]);
          for (let r = 0; r < GRID_SIZE; r++) {
            for (let c = 0; c < GRID_SIZE; c++) {
              if (state.grid[r][c] && state.grid[r][c].type === targetType) {
                clearSet.add(`${r},${c}`);
              }
            }
          }
          addBoardFloat(c2 * state.cellPx + state.cellPx / 2, r2 * state.cellPx, 'FUJIMAC TURBO!', '#38bdf8');
          sfx.playBlast();
          executeClear(clearSet, [], true);
          return;
        }

        const { matchedSet, spawns } = findMatches();
        if (matchedSet.size === 0) {
          // Revert swap
          state.grid[r1][c1] = a; a.r = r1; a.c = c1;
          state.grid[r2][c2] = b; b.r = r2; b.c = c2;
          state.phase = 'REVERTING';
          state.swapAnim = { r1, c1, r2, c2, t: 0, dur: 0.15, reverting: true };
          return;
        }

        state.movesLeft = Math.max(0, state.movesLeft - 1);
        state.combo = 1;
        executeClear(matchedSet, spawns, false);
      }

      function executeClear(initialSet, spawns, triggeredSpecial) {
        // Expand any specials inside initialSet
        const finalSet = new Set(initialSet);
        const queue = Array.from(initialSet);
        let anySpecial = triggeredSpecial;

        while (queue.length > 0) {
          const key = queue.shift();
          const [r, c] = key.split(',').map(Number);
          const tile = state.grid[r][c];
          if (!tile || !tile.special) continue;
          anySpecial = true;

          if (tile.special === 'row') {
            sfx.playBlast();
            state.beams.push({ kind: 'row', idx: r, life: 1 });
            addBoardFloat(state.boardPx / 2, (r + 0.5) * state.cellPx, 'JET BLAST!', '#38bdf8');
            for (let k = 0; k < GRID_SIZE; k++) {
              const nk = `${r},${k}`;
              if (!finalSet.has(nk)) { finalSet.add(nk); queue.push(nk); }
            }
          } else if (tile.special === 'col') {
            sfx.playBlast();
            state.beams.push({ kind: 'col', idx: c, life: 1 });
            addBoardFloat((c + 0.5) * state.cellPx, state.boardPx / 2, 'JET BLAST!', '#38bdf8');
            for (let k = 0; k < GRID_SIZE; k++) {
              const nk = `${k},${c}`;
              if (!finalSet.has(nk)) { finalSet.add(nk); queue.push(nk); }
            }
          } else if (tile.special === 'bomb') {
            sfx.playBlast();
            addBoardFloat((c + 0.5) * state.cellPx, (r + 0.5) * state.cellPx, 'BUBBLE BOMB!', '#38bdf8');
            for (let dr = -1; dr <= 1; dr++) {
              for (let dc = -1; dc <= 1; dc++) {
                const nr = r + dr, nc = c + dc;
                if (nr >= 0 && nr < GRID_SIZE && nc >= 0 && nc < GRID_SIZE) {
                  const nk = `${nr},${nc}`;
                  if (!finalSet.has(nk)) { finalSet.add(nk); queue.push(nk); }
                }
              }
            }
          }
        }

        // Count gem types cleared
        const counts = [0, 0, 0, 0, 0];
        let sumX = 0, sumY = 0, n = 0;
        finalSet.forEach(key => {
          const [r, c] = key.split(',').map(Number);
          const tile = state.grid[r][c];
          if (tile) {
            counts[tile.type]++;
            tile.clearing = true;
            spawnBoardParticles((c + 0.5) * state.cellPx, (r + 0.5) * state.cellPx, GEM_COLORS[tile.type]);
            sumX += (c + 0.5) * state.cellPx;
            sumY += (r + 0.5) * state.cellPx;
            n++;
          }
        });

        sfx.playPop(state.combo);
        if (state.combo >= 2 && n > 0) {
          addBoardFloat(sumX / n, sumY / n, `COMBO x${state.combo}!`, '#fbbf24');
        }

        // Apply gameplay effects (Score, Pull, Obstacle Damage, Turbo)
        applyMatchRewards(counts, finalSet.size, anySpecial);

        // Save spawns to place after clear anim
        state.pendingSpawns = spawns;
        state.pendingClearSet = finalSet;
        state.clearTimer = 0.19;
        state.phase = 'CLEARING';
        updateHUD();
      }

      function applyMatchRewards(counts, totalCleared, anySpecial) {
        const comboMult = 1 + (state.combo - 1) * 0.28;
        // Score (Water drop gives bonus)
        const pts = Math.round((totalCleared * 30 + counts[3] * 25) * comboMult);
        state.score += pts;

        // Pump energy pulse & hose air pulse
        state.pumpPulse = 1;
        state.hosePulses.push(0);

        // Check active blocking obstacle
        const activeObs = state.obstacles.find(o => o.hp > 0);
        const isBlocked = activeObs && state.dist >= activeObs.distPos - 0.8;

        // Damage obstacle if Wrenches matched OR Special triggered
        if (activeObs && (counts[2] > 0 || anySpecial)) {
          const dmg = (counts[2] >= 3 ? 1 : 0) + (anySpecial ? 1 : 0);
          if (dmg > 0) {
            activeObs.hp = Math.max(0, activeObs.hp - dmg);
            activeObs.hitFlash = 1;
            sfx.playClang();
            if (activeObs.hp === 0) {
              addStageFloat(getDistX(activeObs.distPos), state.stageH * 0.32, 'ทำลายสิ่งกีดขวาง!', '#fbbf24');
            } else {
              addStageFloat(getDistX(activeObs.distPos), state.stageH * 0.32, `-${dmg} HP!`, '#f97316');
            }
          }
        }

        // Calculate Pull Distance
        // Bubble(0)=0.45m, Hose(1)=0.585m (+30%), Wrench(2)=0.35m, Water(3)=0.38m, Leaf(4)=0.40m
        let pull = (
          counts[0] * 0.45 +
          counts[1] * 0.585 +
          counts[2] * 0.35 +
          counts[3] * 0.38 +
          counts[4] * 0.40
        ) * (1 + (state.combo - 1) * 0.18);

        if (anySpecial) pull += 1.2;

        // Clamp pull if blocked by an unbroken obstacle
        const blockingNow = state.obstacles.find(o => o.hp > 0);
        let maxAllowed = state.targetDist;
        if (blockingNow) {
          maxAllowed = Math.max(state.dist, blockingNow.distPos - 0.6);
        }

        const prevDist = state.dist;
        state.dist = Math.min(maxAllowed, state.dist + pull);
        const actualGain = state.dist - prevDist;

        if (actualGain >= 0.1) {
          addStageFloat(getDistX(state.dist), state.stageH * 0.25, `+${actualGain.toFixed(1)}m!`, '#0284c7');
        } else if (isBlocked && blockingNow && blockingNow.hp > 0) {
          addStageFloat(getDistX(state.dist), state.stageH * 0.25, 'จับคู่ประแจ!', '#f59e0b');
        }

        // Eco Leaf charges Turbo Pump
        if (counts[4] > 0) {
          state.turbo += counts[4] * 14;
          if (state.turbo >= 100) {
            state.turbo = 0;
            triggerTurboBlast();
          }
        }
      }

      function triggerTurboBlast() {
        sfx.playBlast();
        showToast('⚡ FUJIMAC AIR BLAST! +3.0m');
        state.pumpPulse = 1.4;
        state.hosePulses.push(0, 0.12);

        // Damage first remaining obstacle
        const obs = state.obstacles.find(o => o.hp > 0);
        if (obs) {
          obs.hp = Math.max(0, obs.hp - 1);
          obs.hitFlash = 1;
        }

        const blockingNow = state.obstacles.find(o => o.hp > 0);
        const cap = blockingNow ? Math.max(state.dist, blockingNow.distPos - 0.6) : state.targetDist;
        state.dist = Math.min(cap, state.dist + 3.0);
        addStageFloat(getDistX(state.dist), state.stageH * 0.2, '⚡ TURBO +3.0m!', '#10b981');
      }

      function applyGravityAndRefill() {
        // Remove cleared tiles
        state.pendingClearSet.forEach(key => {
          const [r, c] = key.split(',').map(Number);
          state.grid[r][c] = null;
        });

        // Place special spawns
        for (const sp of state.pendingSpawns) {
          state.grid[sp.r][sp.c] = createTile(sp.r, sp.c, sp.type, sp.special);
        }

        // Drop existing tiles & spawn new ones from top
        for (let c = 0; c < GRID_SIZE; c++) {
          let writeRow = GRID_SIZE - 1;
          for (let r = GRID_SIZE - 1; r >= 0; r--) {
            if (state.grid[r][c]) {
              const t = state.grid[r][c];
              state.grid[r][c] = null;
              state.grid[writeRow][c] = t;
              t.r = writeRow;
              t.c = c;
              writeRow--;
            }
          }
          let spawnOffset = 1;
          for (let r = writeRow; r >= 0; r--) {
            const nt = createTile(r, c, Math.floor(Math.random() * 5));
            nt.y = -spawnOffset;
            spawnOffset++;
            state.grid[r][c] = nt;
          }
        }
        state.phase = 'FALLING';
      }

      function afterFallComplete() {
        const { matchedSet, spawns } = findMatches();
        if (matchedSet.size > 0) {
          state.combo++;
          executeClear(matchedSet, spawns, false);
          return;
        }

        // Check Win Condition
        if (state.dist >= state.targetDist - 0.05) {
          state.dist = state.targetDist;
          state.phase = 'WINNING';
          updateHUD();
          sfx.playWin();
          setTimeout(openWinModal, 1450);
          return;
        }

        // Check Lose Condition
        if (state.movesLeft <= 0) {
          state.phase = 'LOST';
          sfx.playLose();
          setTimeout(openLoseModal, 450);
          return;
        }

        // Check valid moves
        if (!findValidMove()) {
          shuffleBoard();
        }
        state.phase = 'IDLE';
      }

      function openWinModal() {
        const lvl = LEVELS[state.levelIdx];
        const stars = state.movesLeft >= 7 ? 3 : (state.movesLeft >= 3 ? 2 : 1);
        document.getElementById('winSub').textContent = `ด่าน ${lvl.id}: ${lvl.name} — น้ำเสียใสสะอาดแล้ว!`;
        const starsEl = document.getElementById('winStars');
        starsEl.innerHTML = '';
        for (let i = 1; i <= 3; i++) {
          const sp = document.createElement('span');
          sp.textContent = '★';
          sp.className = i <= stars ? 'star-on' : 'star-off';
          starsEl.appendChild(sp);
        }
        document.getElementById('winDist').textContent = `${state.targetDist}m`;
        document.getElementById('winScore').textContent = state.score.toLocaleString();
        document.getElementById('winMoves').textContent = state.movesLeft;
        document.getElementById('winNextBtn').textContent = state.levelIdx >= LEVELS.length - 1 ? 'เล่นใหม่ตั้งแต่ด่าน 1 ↻' : 'ด่านถัดไป ➜';
        winModal.classList.add('open');
      }

      function openLoseModal() {
        document.getElementById('loseDist').textContent = `${state.dist.toFixed(1)}/${state.targetDist}m`;
        document.getElementById('loseScore').textContent = state.score.toLocaleString();
        loseModal.classList.add('open');
      }

      // =========================================================================
      // 7. INPUT HANDLING (CLICK & DRAG/SWIPE)
      // =========================================================================
      function getBoardCell(clientX, clientY) {
        const rect = boardCanvas.getBoundingClientRect();
        const c = Math.floor((clientX - rect.left) / (rect.width / GRID_SIZE));
        const r = Math.floor((clientY - rect.top) / (rect.height / GRID_SIZE));
        if (r >= 0 && r < GRID_SIZE && c >= 0 && c < GRID_SIZE) return { r, c };
        return null;
      }

      boardCanvas.addEventListener('pointerdown', (e) => {
        if (state.phase !== 'IDLE') return;
        const cell = getBoardCell(e.clientX, e.clientY);
        if (!cell) return;
        state.dragStart = { r: cell.r, c: cell.c, x: e.clientX, y: e.clientY };

        if (state.selected) {
          const dist = Math.abs(state.selected.r - cell.r) + Math.abs(state.selected.c - cell.c);
          if (dist === 1) {
            trySwap(state.selected.r, state.selected.c, cell.r, cell.c);
            state.dragStart = null;
          } else if (dist === 0) {
            state.selected = null;
          } else {
            state.selected = cell;
          }
        } else {
          state.selected = cell;
        }
      });

      boardCanvas.addEventListener('pointermove', (e) => {
        if (!state.dragStart || state.phase !== 'IDLE') return;
        const dx = e.clientX - state.dragStart.x;
        const dy = e.clientY - state.dragStart.y;
        const thresh = state.cellPx * 0.35;
        if (Math.hypot(dx, dy) >= thresh) {
          let nr = state.dragStart.r;
          let nc = state.dragStart.c;
          if (Math.abs(dx) > Math.abs(dy)) nc += dx > 0 ? 1 : -1;
          else nr += dy > 0 ? 1 : -1;
          if (nr >= 0 && nr < GRID_SIZE && nc >= 0 && nc < GRID_SIZE) {
            trySwap(state.dragStart.r, state.dragStart.c, nr, nc);
          }
          state.dragStart = null;
        }
      });

      window.addEventListener('pointerup', () => { state.dragStart = null; });

      // Buttons
      levelSelect.addEventListener('change', (e) => loadLevel(Number(e.target.value)));
      document.getElementById('restartBtn').addEventListener('click', () => loadLevel(state.levelIdx));
      document.getElementById('soundBtn').addEventListener('click', (e) => {
        sfx.muted = !sfx.muted;
        e.target.textContent = sfx.muted ? '🔇' : '🔊';
      });
      document.getElementById('helpBtn').addEventListener('click', () => helpModal.classList.add('open'));
      document.getElementById('helpCloseBtn').addEventListener('click', () => helpModal.classList.remove('open'));
      document.getElementById('winReplayBtn').addEventListener('click', () => loadLevel(state.levelIdx));
      document.getElementById('winNextBtn').addEventListener('click', () => loadLevel((state.levelIdx + 1) % LEVELS.length));
      document.getElementById('loseRetryBtn').addEventListener('click', () => loadLevel(state.levelIdx));

      // =========================================================================
      // 8. VFX HELPERS & RESPONSIVE SIZING
      // =========================================================================
      function addStageFloat(x, y, text, color) {
        state.stageFloats.push({ x, y, text, color, life: 1 });
      }
      function addBoardFloat(x, y, text, color) {
        state.boardFloats.push({ x, y, text, color, life: 1 });
      }
      function spawnBoardParticles(x, y, color) {
        for (let i = 0; i < 7; i++) {
          const ang = Math.random() * Math.PI * 2;
          const spd = 40 + Math.random() * 90;
          state.boardParticles.push({
            x, y,
            vx: Math.cos(ang) * spd,
            vy: Math.sin(ang) * spd,
            r: 3 + Math.random() * 3.5,
            color,
            life: 1
          });
        }
      }

      function getDistX(d) {
        const startX = state.stageW * 0.22;
        const endX = state.stageW * 0.78;
        return startX + (Math.min(d, state.targetDist) / state.targetDist) * (endX - startX);
      }

      function resizeAll() {
        const dpr = Math.min(window.devicePixelRatio || 1, 2);

        // Stage Canvas
        const sw = document.getElementById('stageWrap').getBoundingClientRect();
        state.stageW = Math.max(280, Math.floor(sw.width));
        state.stageH = Math.max(120, Math.floor(sw.height));
        stageCanvas.width = Math.round(state.stageW * dpr);
        stageCanvas.height = Math.round(state.stageH * dpr);
        sCtx.setTransform(dpr, 0, 0, dpr, 0, 0);

        // Board Canvas
        const bz = document.getElementById('boardZone').getBoundingClientRect();
        const side = Math.max(220, Math.floor(Math.min(bz.width - 18, bz.height - 16, 440)));
        state.boardPx = side;
        state.cellPx = side / GRID_SIZE;
        boardCanvas.style.width = `${side}px`;
        boardCanvas.style.height = `${side}px`;
        boardCanvas.width = Math.round(side * dpr);
        boardCanvas.height = Math.round(side * dpr);
        bCtx.setTransform(dpr, 0, 0, dpr, 0, 0);
      }
      window.addEventListener('resize', resizeAll);

      // =========================================================================
      // 9. TOP ACTION STAGE RENDERING
      // =========================================================================
      function drawStage(time) {
        const W = state.stageW, H = state.stageH;
        const floorY = H * 0.74;

        // Sky / Workshop backdrop
        const bg = sCtx.createLinearGradient(0, 0, 0, floorY);
        bg.addColorStop(0, '#dbeafe');
        bg.addColorStop(1, '#f8fafc');
        sCtx.fillStyle = bg;
        sCtx.fillRect(0, 0, W, floorY);

        // Subtle industrial wall panels
        sCtx.strokeStyle = 'rgba(148, 163, 184, 0.25)';
        sCtx.lineWidth = 1;
        for (let x = 0; x < W; x += 64) {
          sCtx.beginPath();
          sCtx.moveTo(x, 0);
          sCtx.lineTo(x, floorY);
          sCtx.stroke();
        }

        // Floor walkway
        sCtx.fillStyle = '#cbd5e1';
        sCtx.fillRect(0, floorY, W, H - floorY);
        sCtx.fillStyle = '#94a3b8';
        sCtx.fillRect(0, floorY, W, 3);

        // Distance markers along walkway
        const startX = W * 0.22;
        const endX = W * 0.78;
        sCtx.fillStyle = '#475569';
        sCtx.font = '600 10px Prompt, sans-serif';
        sCtx.textAlign = 'center';
        for (let i = 0; i <= 4; i++) {
          const mx = startX + (i / 4) * (endX - startX);
          sCtx.fillRect(mx - 1, floorY + 3, 2, 6);
          const label = `${Math.round((i / 4) * state.targetDist)}m`;
          sCtx.fillText(label, mx, floorY + 19);
        }

        // 1. Draw FujiMAC Air Pump (Left)
        const pumpX = W * 0.10;
        const pumpY = floorY;
        const nozzleX = drawStageFujiMAC(pumpX, pumpY, time);

        // 2. Draw Target Bucket / Wastewater Pond (Right)
        const targetX = W * 0.88;
        drawStageTarget(targetX, floorY, time);

        // 3. Draw Obstacles along path
        for (const obs of state.obstacles) {
          if (obs.hp > 0) {
            drawStageObstacle(getDistX(obs.distPos), floorY, obs);
          }
        }

        // 4. Draw Flexible Translucent Air Hose from Pump Nozzle to Technician's Hand
        const techX = getDistX(state.visualDist);
        const handX = techX - 8;
        const handY = floorY - 22;
        const nozzleY = floorY - 14;
        const slack = Math.max(6, 26 - (state.visualDist / state.targetDist) * 18);
        const midX = (nozzleX + handX) / 2;
        const midY = Math.max(nozzleY, handY) + slack;

        // Hose shadow
        sCtx.beginPath();
        sCtx.moveTo(nozzleX, nozzleY + 4);
        sCtx.quadraticCurveTo(midX, midY + 4, handX, handY + 4);
        sCtx.strokeStyle = 'rgba(15, 23, 42, 0.14)';
        sCtx.lineWidth = 8;
        sCtx.lineCap = 'round';
        sCtx.stroke();

        // Hose outer wall
        sCtx.beginPath();
        sCtx.moveTo(nozzleX, nozzleY);
        sCtx.quadraticCurveTo(midX, midY, handX, handY);
        sCtx.strokeStyle = '#94a3b8';
        sCtx.lineWidth = 8;
        sCtx.stroke();

        // Hose translucent body
        sCtx.beginPath();
        sCtx.moveTo(nozzleX, nozzleY);
        sCtx.quadraticCurveTo(midX, midY, handX, handY);
        sCtx.strokeStyle = state.phase === 'WINNING' ? '#bae6fd' : '#f1f5f9';
        sCtx.lineWidth = 5.5;
        sCtx.stroke();

        // Specular highlight
        sCtx.beginPath();
        sCtx.moveTo(nozzleX, nozzleY - 1.5);
        sCtx.quadraticCurveTo(midX, midY - 1.5, handX, handY - 1.5);
        sCtx.strokeStyle = 'rgba(255,255,255,0.85)';
        sCtx.lineWidth = 1.8;
        sCtx.stroke();

        // Traveling air pulses along hose
        for (const p of state.hosePulses) {
          const inv = 1 - p;
          const px = inv * inv * nozzleX + 2 * inv * p * midX + p * p * handX;
          const py = inv * inv * nozzleY + 2 * inv * p * midY + p * p * handY;
          sCtx.fillStyle = '#00a8e8';
          sCtx.beginPath();
          sCtx.arc(px, py, 4, 0, Math.PI * 2);
          sCtx.fill();
        }

        // 5. Draw Technician Character
        const activeObs = state.obstacles.find(o => o.hp > 0);
        const blocked = activeObs && state.visualDist >= activeObs.distPos - 0.9;
        const walking = Math.abs(state.dist - state.visualDist) > 0.08;
        drawTechnician(techX, floorY, time, walking, blocked);

        // 6. Floating Stage Feedback Text
        for (const f of state.stageFloats) {
          sCtx.save();
          sCtx.globalAlpha = Math.max(0, f.life);
          sCtx.font = '700 13px Prompt, sans-serif';
          sCtx.textAlign = 'center';
          sCtx.strokeStyle = '#ffffff';
          sCtx.lineWidth = 3;
          sCtx.strokeText(f.text, f.x, f.y);
          sCtx.fillStyle = f.color;
          sCtx.fillText(f.text, f.x, f.y);
          sCtx.restore();
        }
      }

      function drawStageFujiMAC(cx, floorY, time) {
        const vib = (state.pumpPulse > 0 || state.phase === 'WINNING')
          ? Math.sin(time * 0.08) * (1.2 + state.pumpPulse * 1.5)
          : Math.sin(time * 0.04) * 0.4;

        sCtx.save();
        sCtx.translate(cx + vib, floorY);

        // Mounting feet
        sCtx.fillStyle = '#cbd5e1';
        sCtx.fillRect(-26, -6, 8, 6);
        sCtx.fillRect(18, -6, 8, 6);

        // Outlet nozzle on right
        sCtx.fillStyle = '#e2e8f0';
        sCtx.strokeStyle = '#64748b';
        sCtx.lineWidth = 1.5;
        sCtx.fillRect(28, -19, 14, 10);
        sCtx.strokeRect(28, -19, 14, 10);

        // Main white body
        sCtx.fillStyle = '#ffffff';
        sCtx.strokeStyle = '#334155';
        sCtx.lineWidth = 1.8;
        sCtx.beginPath();
        sCtx.roundRect(-30, -40, 60, 34, 8);
        sCtx.fill();
        sCtx.stroke();

        // Black gasket line
        sCtx.fillStyle = '#1e293b';
        sCtx.fillRect(-31, -13, 62, 3);

        // Twin round white top caps
        for (const dx of [-13, 13]) {
          sCtx.fillStyle = '#f8fafc';
          sCtx.strokeStyle = '#cbd5e1';
          sCtx.lineWidth = 1.5;
          sCtx.beginPath();
          sCtx.ellipse(dx, -40, 14, 7, 0, 0, Math.PI * 2);
          sCtx.fill();
          sCtx.stroke();
        }

        // Signature blue concentric circles + red FujiMAC logo
        sCtx.strokeStyle = '#00a8e8';
        sCtx.lineWidth = 1.5;
        sCtx.beginPath();
        sCtx.arc(0, -25, 9, 0, Math.PI * 2);
        sCtx.stroke();
        sCtx.beginPath();
        sCtx.arc(0, -25, 6, 0, Math.PI * 2);
        sCtx.stroke();

        sCtx.fillStyle = '#e63946';
        sCtx.font = '800 9px Prompt, sans-serif';
        sCtx.textAlign = 'center';
        sCtx.textBaseline = 'middle';
        sCtx.fillText('FujiMAC', 0, -25);

        sCtx.restore();
        return cx + 42;
      }

      function drawTechnician(x, floorY, time, walking, blocked) {
        sCtx.save();
        sCtx.translate(x, floorY);

        const step = walking ? Math.sin(time * 0.022) * 5 : 0;
        const bob = walking ? Math.abs(Math.sin(time * 0.022)) * 2.5 : 0;

        // Legs (dark pants)
        sCtx.strokeStyle = '#1e293b';
        sCtx.lineWidth = 5.5;
        sCtx.lineCap = 'round';
        sCtx.beginPath();
        sCtx.moveTo(-3, -16 - bob);
        sCtx.lineTo(-5 + step, -2);
        sCtx.moveTo(3, -16 - bob);
        sCtx.lineTo(5 - step, -2);
        sCtx.stroke();

        // Torso (Black polo with green trim)
        sCtx.fillStyle = '#1e293b';
        sCtx.beginPath();
        sCtx.roundRect(-9, -36 - bob, 18, 22, 5);
        sCtx.fill();

        // Green collar & sleeve trim
        sCtx.fillStyle = '#22c55e';
        sCtx.fillRect(-5, -36 - bob, 10, 3);
        sCtx.fillRect(-10, -27 - bob, 4, 2.5);

        // Arm holding hose
        sCtx.strokeStyle = '#f1c27d';
        sCtx.lineWidth = 4;
        sCtx.beginPath();
        sCtx.moveTo(-4, -30 - bob);
        sCtx.lineTo(-9, -22 - bob);
        sCtx.stroke();

        // Head
        sCtx.fillStyle = '#f1c27d';
        sCtx.beginPath();
        sCtx.arc(0, -45 - bob, 9.5, 0, Math.PI * 2);
        sCtx.fill();

        // Hair
        sCtx.fillStyle = '#0f172a';
        sCtx.beginPath();
        sCtx.arc(0, -47 - bob, 9.5, Math.PI, Math.PI * 2);
        sCtx.fill();

        // Eye
        sCtx.fillStyle = '#0f172a';
        sCtx.beginPath();
        sCtx.arc(4, -45 - bob, 1.4, 0, Math.PI * 2);
        sCtx.fill();

        // Sweat / blocked icon
        if (blocked && state.phase !== 'WINNING') {
          const floatY = -62 + Math.sin(time * 0.01) * 3;
          sCtx.fillStyle = '#fef3c7';
          sCtx.strokeStyle = '#f59e0b';
          sCtx.lineWidth = 1.5;
          sCtx.beginPath();
          sCtx.arc(10, floatY, 9, 0, Math.PI * 2);
          sCtx.fill();
          sCtx.stroke();
          sCtx.fillStyle = '#d97706';
          sCtx.font = '700 10px Prompt, sans-serif';
          sCtx.textAlign = 'center';
          sCtx.textBaseline = 'middle';
          sCtx.fillText('🔧', 10, floatY);
        }

        sCtx.restore();
      }

      function drawStageObstacle(x, floorY, obs) {
        sCtx.save();
        sCtx.translate(x, floorY);

        if (obs.kind === 'crate') {
          sCtx.fillStyle = obs.hitFlash > 0 ? '#fde68a' : '#b45309';
          sCtx.strokeStyle = '#78350f';
          sCtx.lineWidth = 2;
          sCtx.beginPath();
          sCtx.roundRect(-14, -28, 28, 28, 4);
          sCtx.fill();
          sCtx.stroke();
          sCtx.beginPath();
          sCtx.moveTo(-12, -26); sCtx.lineTo(12, -2);
          sCtx.moveTo(12, -26); sCtx.lineTo(-12, -2);
          sCtx.stroke();
        } else if (obs.kind === 'pipes') {
          sCtx.fillStyle = obs.hitFlash > 0 ? '#e2e8f0' : '#64748b';
          sCtx.strokeStyle = '#334155';
          sCtx.lineWidth = 2;
          for (const [px, py] of [[-8, -8], [8, -8], [0, -20]]) {
            sCtx.beginPath();
            sCtx.arc(px, py, 8, 0, Math.PI * 2);
            sCtx.fill();
            sCtx.stroke();
          }
        } else {
          // Sludge valve barrier
          sCtx.fillStyle = obs.hitFlash > 0 ? '#a3e635' : '#4d5d2b';
          sCtx.beginPath();
          sCtx.ellipse(0, -8, 18, 10, 0, 0, Math.PI * 2);
          sCtx.fill();
          sCtx.fillStyle = '#ef4444';
          sCtx.beginPath();
          sCtx.arc(0, -22, 8, 0, Math.PI * 2);
          sCtx.fill();
        }

        // HP Badge
        sCtx.fillStyle = '#e63946';
        sCtx.beginPath();
        sCtx.arc(12, -32, 9, 0, Math.PI * 2);
        sCtx.fill();
        sCtx.fillStyle = '#ffffff';
        sCtx.font = '700 10px Prompt, sans-serif';
        sCtx.textAlign = 'center';
        sCtx.textBaseline = 'middle';
        sCtx.fillText(obs.hp, 12, -32);

        sCtx.restore();
      }

      function drawStageTarget(x, floorY, time) {
        const lvl = LEVELS[state.levelIdx];
        const cl = state.waterClarity;
        const r = Math.round(78 * (1 - cl) + 14 * cl);
        const g = Math.round(86 * (1 - cl) + 185 * cl);
        const b = Math.round(54 * (1 - cl) + 235 * cl);

        sCtx.save();
        sCtx.translate(x, floorY);

        if (lvl.targetType === 'bucket') {
          // Black workshop test bucket
          sCtx.fillStyle = '#1e293b';
          sCtx.beginPath();
          sCtx.moveTo(-24, -36);
          sCtx.lineTo(24, -36);
          sCtx.lineTo(19, 0);
          sCtx.lineTo(-19, 0);
          sCtx.closePath();
          sCtx.fill();

          // Water top surface
          sCtx.fillStyle = `rgb(${r},${g},${b})`;
          sCtx.beginPath();
          sCtx.ellipse(0, -35, 22, 7, 0, 0, Math.PI * 2);
          sCtx.fill();
        } else {
          // Industrial wastewater pond
          sCtx.fillStyle = '#64748b';
          sCtx.beginPath();
          sCtx.roundRect(-34, -28, 68, 28, 6);
          sCtx.fill();

          sCtx.fillStyle = `rgb(${r},${g},${b})`;
          sCtx.beginPath();
          sCtx.roundRect(-29, -24, 58, 18, 4);
          sCtx.fill();
        }

        // Odor waves when murky, sparkling bubbles when clear
        if (cl < 0.5) {
          sCtx.strokeStyle = 'rgba(101, 163, 13, 0.55)';
          sCtx.lineWidth = 1.8;
          for (const dx of [-10, 0, 10]) {
            const off = (time * 0.02 + dx) % 18;
            sCtx.beginPath();
            sCtx.moveTo(dx, -38 - off);
            sCtx.quadraticCurveTo(dx + 4, -44 - off, dx, -50 - off);
            sCtx.stroke();
          }
        } else {
          for (let i = 0; i < 8; i++) {
            const ph = (time * 0.003 + i * 0.19) % 1;
            const bx = -18 + (i * 5.2);
            const by = -24 - ph * 28;
            sCtx.fillStyle = `rgba(255,255,255,${1 - ph})`;
            sCtx.beginPath();
            sCtx.arc(bx, by, 2.5 + (i % 2) * 1.5, 0, Math.PI * 2);
            sCtx.fill();
          }
        }

        sCtx.restore();
      }

      // =========================================================================
      // 10. MATCH-3 BOARD RENDERING
      // =========================================================================
      function drawBoard(time) {
        const S = state.cellPx;

        // Board background grid
        bCtx.fillStyle = '#0f172a';
        bCtx.fillRect(0, 0, state.boardPx, state.boardPx);

        for (let r = 0; r < GRID_SIZE; r++) {
          for (let c = 0; c < GRID_SIZE; c++) {
            bCtx.fillStyle = (r + c) % 2 === 0 ? '#1e293b' : '#172234';
            bCtx.beginPath();
            bCtx.roundRect(c * S + 2, r * S + 2, S - 4, S - 4, 8);
            bCtx.fill();
          }
        }

        // Hint highlight
        if (state.hintPair && state.phase === 'IDLE') {
          const pulse = 0.4 + 0.5 * Math.sin(time * 0.008);
          bCtx.strokeStyle = `rgba(251, 191, 36, ${pulse})`;
          bCtx.lineWidth = 3;
          for (const p of state.hintPair) {
            bCtx.beginPath();
            bCtx.roundRect(p.c * S + 3, p.r * S + 3, S - 6, S - 6, 8);
            bCtx.stroke();
          }
        }

        // Selected cell highlight
        if (state.selected && state.phase === 'IDLE') {
          bCtx.strokeStyle = '#38bdf8';
          bCtx.lineWidth = 3;
          bCtx.beginPath();
          bCtx.roundRect(state.selected.c * S + 3, state.selected.r * S + 3, S - 6, S - 6, 8);
          bCtx.stroke();
        }

        // Draw all tiles
        for (let r = 0; r < GRID_SIZE; r++) {
          for (let c = 0; c < GRID_SIZE; c++) {
            const t = state.grid[r][c];
            if (t) drawGem(t, time);
          }
        }

        // Jet beams
        for (const bm of state.beams) {
          bCtx.save();
          bCtx.globalAlpha = bm.life * 0.75;
          bCtx.fillStyle = '#38bdf8';
          if (bm.kind === 'row') {
            bCtx.fillRect(0, bm.idx * S + S * 0.25, state.boardPx, S * 0.5);
          } else {
            bCtx.fillRect(bm.idx * S + S * 0.25, 0, S * 0.5, state.boardPx);
          }
          bCtx.restore();
        }

        // Particles
        for (const p of state.boardParticles) {
          bCtx.save();
          bCtx.globalAlpha = Math.max(0, p.life);
          bCtx.fillStyle = p.color;
          bCtx.beginPath();
          bCtx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
          bCtx.fill();
          bCtx.restore();
        }

        // Floating board text
        for (const f of state.boardFloats) {
          bCtx.save();
          bCtx.globalAlpha = Math.max(0, f.life);
          bCtx.font = '800 15px Prompt, sans-serif';
          bCtx.textAlign = 'center';
          bCtx.strokeStyle = '#0f172a';
          bCtx.lineWidth = 4;
          bCtx.strokeText(f.text, f.x, f.y);
          bCtx.fillStyle = f.color;
          bCtx.fillText(f.text, f.x, f.y);
          bCtx.restore();
        }
      }

      function drawGem(tile, time) {
        const S = state.cellPx;
        const cx = (tile.x + 0.5) * S;
        const cy = (tile.y + 0.5) * S;
        const R = S * 0.37 * tile.scale;
        if (R <= 1) return;

        bCtx.save();
        bCtx.translate(cx, cy);

        // Special Turbo Core overrides normal gem look
        if (tile.special === 'turbo') {
          const glow = 0.7 + 0.3 * Math.sin(time * 0.01);
          bCtx.fillStyle = '#ffffff';
          bCtx.strokeStyle = `rgba(56, 189, 248, ${glow})`;
          bCtx.lineWidth = 3;
          bCtx.beginPath();
          bCtx.arc(0, 0, R * 1.05, 0, Math.PI * 2);
          bCtx.fill();
          bCtx.stroke();

          bCtx.strokeStyle = '#00a8e8';
          bCtx.lineWidth = 2;
          bCtx.beginPath();
          bCtx.arc(0, 0, R * 0.65, 0, Math.PI * 2);
          bCtx.stroke();

          bCtx.fillStyle = '#e63946';
          bCtx.font = `800 ${Math.max(8, Math.round(S * 0.17))}px Prompt, sans-serif`;
          bCtx.textAlign = 'center';
          bCtx.textBaseline = 'middle';
          bCtx.fillText('MAC', 0, 1);
          bCtx.restore();
          return;
        }

        // Draw 5 distinct silhouettes
        if (tile.type === 0) {
          // 0: Air Bubble (Glossy Cyan Circle)
          const g = bCtx.createRadialGradient(-R * 0.3, -R * 0.3, R * 0.1, 0, 0, R);
          g.addColorStop(0, '#bae6fd');
          g.addColorStop(0.55, '#00b4d8');
          g.addColorStop(1, '#0284c7');
          bCtx.fillStyle = g;
          bCtx.beginPath();
          bCtx.arc(0, 0, R, 0, Math.PI * 2);
          bCtx.fill();
          bCtx.fillStyle = 'rgba(255,255,255,0.75)';
          bCtx.beginPath();
          bCtx.ellipse(-R * 0.32, -R * 0.32, R * 0.25, R * 0.14, -0.6, 0, Math.PI * 2);
          bCtx.fill();
        } else if (tile.type === 1) {
          // 1: Air Hose Coil (Silver/White Concentric Coil)
          bCtx.fillStyle = '#e2e8f0';
          bCtx.strokeStyle = '#94a3b8';
          bCtx.lineWidth = 2;
          bCtx.beginPath();
          bCtx.roundRect(-R * 0.95, -R * 0.95, R * 1.9, R * 1.9, R * 0.45);
          bCtx.fill();
          bCtx.stroke();
          bCtx.strokeStyle = '#ffffff';
          bCtx.lineWidth = R * 0.24;
          bCtx.beginPath();
          bCtx.arc(0, 0, R * 0.52, 0, Math.PI * 2);
          bCtx.stroke();
          bCtx.strokeStyle = '#38bdf8';
          bCtx.lineWidth = 1.5;
          bCtx.beginPath();
          bCtx.arc(0, 0, R * 0.52, 0, Math.PI * 2);
          bCtx.stroke();
        } else if (tile.type === 2) {
          // 2: Wrench (Amber Hexagon + Wrench silhouette)
          bCtx.fillStyle = '#f59e0b';
          bCtx.strokeStyle = '#b45309';
          bCtx.lineWidth = 2;
          bCtx.beginPath();
          for (let i = 0; i < 6; i++) {
            const a = (i * Math.PI) / 3 - Math.PI / 6;
            const px = Math.cos(a) * R, py = Math.sin(a) * R;
            if (i === 0) bCtx.moveTo(px, py); else bCtx.lineTo(px, py);
          }
          bCtx.closePath();
          bCtx.fill();
          bCtx.stroke();
          // Wrench icon
          bCtx.strokeStyle = '#fffbeb';
          bCtx.lineWidth = R * 0.28;
          bCtx.lineCap = 'round';
          bCtx.beginPath();
          bCtx.moveTo(-R * 0.38, R * 0.38);
          bCtx.lineTo(R * 0.25, -R * 0.25);
          bCtx.stroke();
          bCtx.fillStyle = '#fffbeb';
          bCtx.beginPath();
          bCtx.arc(R * 0.3, -R * 0.3, R * 0.28, 0, Math.PI * 2);
          bCtx.fill();
          bCtx.fillStyle = '#f59e0b';
          bCtx.beginPath();
          bCtx.arc(R * 0.42, -R * 0.42, R * 0.14, 0, Math.PI * 2);
          bCtx.fill();
        } else if (tile.type === 3) {
          // 3: Water Drop (Deep Blue Teardrop)
          bCtx.fillStyle = '#2563eb';
          bCtx.strokeStyle = '#93c5fd';
          bCtx.lineWidth = 1.8;
          bCtx.beginPath();
          bCtx.moveTo(0, -R * 1.05);
          bCtx.bezierCurveTo(R * 0.95, -R * 0.1, R * 0.95, R * 0.95, 0, R * 0.95);
          bCtx.bezierCurveTo(-R * 0.95, R * 0.95, -R * 0.95, -R * 0.1, 0, -R * 1.05);
          bCtx.fill();
          bCtx.stroke();
          bCtx.fillStyle = 'rgba(255,255,255,0.6)';
          bCtx.beginPath();
          bCtx.ellipse(-R * 0.25, R * 0.18, R * 0.14, R * 0.28, 0.3, 0, Math.PI * 2);
          bCtx.fill();
        } else {
          // 4: Eco Leaf (Emerald Green Leaf)
          bCtx.fillStyle = '#10b981';
          bCtx.strokeStyle = '#6ee7b7';
          bCtx.lineWidth = 1.8;
          bCtx.beginPath();
          bCtx.moveTo(0, -R);
          bCtx.quadraticCurveTo(R * 1.05, -R * 0.2, 0, R);
          bCtx.quadraticCurveTo(-R * 1.05, -R * 0.2, 0, -R);
          bCtx.fill();
          bCtx.stroke();
          bCtx.strokeStyle = '#ecfdf5';
          bCtx.lineWidth = 1.6;
          bCtx.beginPath();
          bCtx.moveTo(0, -R * 0.65);
          bCtx.lineTo(0, R * 0.7);
          bCtx.stroke();
        }

        // Special Power-up overlays
        if (tile.special === 'row' || tile.special === 'col') {
          bCtx.strokeStyle = '#ffffff';
          bCtx.lineWidth = 2.5;
          bCtx.beginPath();
          if (tile.special === 'row') {
            bCtx.moveTo(-R * 0.75, 0); bCtx.lineTo(R * 0.75, 0);
          } else {
            bCtx.moveTo(0, -R * 0.75); bCtx.lineTo(0, R * 0.75);
          }
          bCtx.stroke();
        } else if (tile.special === 'bomb') {
          bCtx.strokeStyle = '#ffffff';
          bCtx.lineWidth = 2.5;
          bCtx.setLineDash([4, 3]);
          bCtx.beginPath();
          bCtx.arc(0, 0, R * 1.08, 0, Math.PI * 2);
          bCtx.stroke();
          bCtx.setLineDash([]);
        }

        bCtx.restore();
      }

      // =========================================================================
      // 11. MAIN 60FPS UPDATE & RENDER LOOP
      // =========================================================================
      function update(dt) {
        // Smooth technician walking toward dist
        state.visualDist += (state.dist - state.visualDist) * Math.min(1, dt * 6);
        if (state.pumpPulse > 0) state.pumpPulse = Math.max(0, state.pumpPulse - dt * 2.5);

        // Win water transition
        if (state.phase === 'WINNING') {
          state.waterClarity = Math.min(1, state.waterClarity + dt * 0.9);
          if (Math.random() < 0.25) state.hosePulses.push(0);
        }

        // Hose air pulses
        for (let i = state.hosePulses.length - 1; i >= 0; i--) {
          state.hosePulses[i] += dt * 1.6;
          if (state.hosePulses[i] >= 1) state.hosePulses.splice(i, 1);
        }

        // Obstacles hit flash
        for (const o of state.obstacles) {
          if (o.hitFlash > 0) o.hitFlash = Math.max(0, o.hitFlash - dt * 4);
        }

        // Floating texts & particles
        for (let i = state.stageFloats.length - 1; i >= 0; i--) {
          state.stageFloats[i].y -= dt * 28;
          state.stageFloats[i].life -= dt * 0.95;
          if (state.stageFloats[i].life <= 0) state.stageFloats.splice(i, 1);
        }
        for (let i = state.boardFloats.length - 1; i >= 0; i--) {
          state.boardFloats[i].y -= dt * 36;
          state.boardFloats[i].life -= dt * 1.1;
          if (state.boardFloats[i].life <= 0) state.boardFloats.splice(i, 1);
        }
        for (let i = state.boardParticles.length - 1; i >= 0; i--) {
          const p = state.boardParticles[i];
          p.x += p.vx * dt; p.y += p.vy * dt;
          p.life -= dt * 2.2;
          if (p.life <= 0) state.boardParticles.splice(i, 1);
        }
        for (let i = state.beams.length - 1; i >= 0; i--) {
          state.beams[i].life -= dt * 3.5;
          if (state.beams[i].life <= 0) state.beams.splice(i, 1);
        }

        // Auto-hint after 5s idle
        if (state.phase === 'IDLE') {
          state.idleTime += dt;
          if (state.idleTime >= 5 && !state.hintPair) {
            state.hintPair = findValidMove();
          }
        }

        // Board State Machine
        if ((state.phase === 'SWAPPING' || state.phase === 'REVERTING') && state.swapAnim) {
          const sa = state.swapAnim;
          sa.t = Math.min(1, sa.t + dt / sa.dur);
          const ease = 1 - Math.pow(1 - sa.t, 3);
          const a = state.grid[sa.r1][sa.c1];
          const b = state.grid[sa.r2][sa.c2];
          if (sa.reverting) {
            a.x = sa.c2 + (sa.c1 - sa.c2) * ease;
            a.y = sa.r2 + (sa.r1 - sa.r2) * ease;
            b.x = sa.c1 + (sa.c2 - sa.c1) * ease;
            b.y = sa.r1 + (sa.r2 - sa.r1) * ease;
          } else {
            a.x = sa.c1 + (sa.c2 - sa.c1) * ease;
            a.y = sa.r1 + (sa.r2 - sa.r1) * ease;
            b.x = sa.c2 + (sa.c1 - sa.c2) * ease;
            b.y = sa.r2 + (sa.r1 - sa.r2) * ease;
          }
          if (sa.t >= 1) finishSwap();
        } else if (state.phase === 'CLEARING') {
          state.clearTimer -= dt;
          for (let r = 0; r < GRID_SIZE; r++) {
            for (let c = 0; c < GRID_SIZE; c++) {
              const t = state.grid[r][c];
              if (t && t.clearing) t.scale = Math.max(0, state.clearTimer / 0.19);
            }
          }
          if (state.clearTimer <= 0) applyGravityAndRefill();
        } else if (state.phase === 'FALLING') {
          let moving = false;
          for (let r = 0; r < GRID_SIZE; r++) {
            for (let c = 0; c < GRID_SIZE; c++) {
              const t = state.grid[r][c];
              if (t && t.y < t.r) {
                t.y = Math.min(t.r, t.y + dt * 13);
                if (t.y < t.r) moving = true;
              }
            }
          }
          if (!moving) afterFallComplete();
        }
      }

      function loop(time) {
        const dt = Math.min(0.05, (time - (state.lastTime || time)) / 1000);
        state.lastTime = time;
        update(dt);
        drawStage(time);
        drawBoard(time);
        requestAnimationFrame(loop);
      }

      window.onload = function () {
        populateLevelSelect();
        loadLevel(0);
        requestAnimationFrame(loop);
      };
    })();
  </script>
</body>
</html>