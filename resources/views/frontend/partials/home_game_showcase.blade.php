{{-- Partial โซนมินิเกม FujiMAC Interactive Challenge ในหน้าแรก พร้อมปุ่มทางลัดลอยมุมขวาล่าง (ซ่อนได้และจำไว้ใน sessionStorage) --}}
<style>
  .drd-home-games-sec {
    background: #F8FAF9;
    border-top: 1px solid #E2E8E4;
    border-bottom: 1px solid #E2E8E4;
    padding: 3rem 0;
  }
  .drd-home-games-head {
    text-align: center;
    max-width: 720px;
    margin: 0 auto 2rem;
  }
  .drd-home-games-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    background: #DCFCE7;
    color: #005F2E;
    border: 1px solid #BBF7D0;
    border-radius: 999px;
    font-size: 0.8rem;
    font-weight: 700;
    padding: 0.28rem 0.85rem;
    margin-bottom: 0.75rem;
  }
  .drd-home-games-head h2 {
    font-size: 1.65rem;
    font-weight: 700;
    color: #111C15;
    margin-bottom: 0.45rem;
  }
  .drd-home-games-head p {
    font-size: 0.96rem;
    color: #475569;
    margin: 0;
  }
  .drd-game-pick-card {
    background: #FFFFFF;
    border: 1px solid #D9E2DA;
    border-radius: 14px;
    padding: 1.5rem;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 1rem;
    transition: border-color 0.18s ease, box-shadow 0.18s ease;
  }
  .drd-game-pick-card:hover {
    border-color: #005F2E;
    box-shadow: 0 8px 24px rgba(0, 95, 46, 0.08);
  }
  .drd-game-pick-top {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
  }
  .drd-game-pick-icon {
    width: 56px;
    height: 56px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .drd-game-pick-icon.is-airflow {
    background: #E0F5FF;
    border: 1px solid #BAE6FD;
  }
  .drd-game-pick-icon.is-match {
    background: #0F172A;
    border: 1px solid #334155;
  }
  .drd-game-pick-title {
    font-size: 1.15rem;
    font-weight: 700;
    color: #111C15;
    margin: 0 0 0.3rem;
  }
  .drd-game-pick-desc {
    font-size: 0.9rem;
    color: #475569;
    margin: 0;
    line-height: 1.55;
  }
  .drd-game-pick-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 0.45rem;
    font-size: 0.78rem;
    font-weight: 600;
  }
  .drd-game-pick-meta span {
    background: #F1F4F2;
    color: #2F3F34;
    padding: 0.2rem 0.6rem;
    border-radius: 6px;
  }
  .drd-game-pick-cta {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    width: 100%;
    padding: 0.72rem 1.2rem;
    border-radius: 8px;
    font-weight: 700;
    font-size: 0.95rem;
    color: #FFFFFF !important;
    text-decoration: none !important;
    transition: background-color 0.15s ease;
  }
  .drd-game-pick-cta.is-orange {
    background: #E8611A;
  }
  .drd-game-pick-cta.is-orange:hover {
    background: #C84F10;
  }
  .drd-game-pick-cta.is-emerald {
    background: #005F2E;
  }
  .drd-game-pick-cta.is-emerald:hover {
    background: #004520;
  }

  /* Floating Quick-Play Chip */
  .drd-floating-game-chip {
    position: fixed;
    right: 20px;
    bottom: 24px;
    z-index: 1040;
    display: inline-flex;
    align-items: center;
    gap: 0.55rem;
    background: #005F2E;
    color: #FFFFFF;
    border: 2px solid #FFFFFF;
    border-radius: 999px;
    padding: 0.55rem 0.85rem 0.55rem 1rem;
    box-shadow: 0 8px 24px rgba(0, 45, 22, 0.26);
    font-size: 0.86rem;
    font-weight: 700;
  }
  .drd-floating-game-chip a {
    color: #FFFFFF !important;
    text-decoration: none !important;
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
  }
  .drd-floating-game-chip-close {
    background: rgba(255, 255, 255, 0.2);
    border: none;
    color: #FFFFFF;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    font-size: 0.85rem;
    line-height: 1;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }
  .drd-floating-game-chip-close:hover {
    background: rgba(255, 255, 255, 0.35);
  }
  @media (max-width: 575.98px) {
    .drd-floating-game-chip {
      right: 12px;
      bottom: 14px;
      font-size: 0.8rem;
    }
  }
</style>

<section id="fujimac-game-challenge" class="drd-home-games-sec">
  <div class="container">
    <div class="drd-home-games-head">
      <div class="drd-home-games-badge">
        <i class="fa fa-gamepad"></i>
        <span>ทดลองเล่นเกมจำลองระบบเติมอากาศ FujiMAC ฟรี</span>
      </div>
      <h2>ท้าทายฝีมือกับ FujiMAC Interactive Challenge</h2>
      <p>
        ทดลองเล่นเกมต่อสายลมและระบบเติมอากาศ FujiMAC ได้ทันทีไม่ต้องเข้าสู่ระบบ สนุกได้ทั้งบนคอมพิวเตอร์และมือถือ
      </p>
    </div>

    <div class="row">
      <div class="col-md-6 mb-4 mb-md-0">
        <div class="drd-game-pick-card">
          <div>
            <div class="drd-game-pick-top">
              <div class="drd-game-pick-icon is-airflow" aria-hidden="true">
                <svg width="32" height="32" viewBox="0 0 36 36" fill="none">
                  <rect x="4" y="10" width="12" height="16" rx="3" fill="#005F2E"/>
                  <circle cx="10" cy="18" r="3" fill="#E0F5FF"/>
                  <path d="M16 18H22C24.2 18 26 19.8 26 22V24H31" stroke="#0077B6" stroke-width="3" stroke-linecap="round"/>
                  <circle cx="31" cy="24" r="3" fill="#00A8E8"/>
                </svg>
              </div>
              <div>
                <h3 class="drd-game-pick-title">FujiMAC Air Flow</h3>
                <p class="drd-game-pick-desc">
                  เกม 2D Puzzle ต่อสายยางเติมอากาศจากปั๊มลม FujiMAC ไปยังถังและบ่อบำบัดแบบเรียลไทม์ ห้ามมีปลายสายรั่ว
                </p>
              </div>
            </div>
            <div class="drd-game-pick-meta mt-3">
              <span>5 ด่านท้าทาย</span>
              <span>จำลองแรงดันลมจริง</span>
              <span>เสียงเอฟเฟกต์ Web Audio</span>
            </div>
          </div>
          <a href="{{ url('/games/fujimac-air-flow') }}"
             class="drd-game-pick-cta is-orange"
             data-drd-track="game_cta"
             data-drd-track-channel="home_air_flow">
            <i class="fa fa-play-circle"></i>
            <span>เริ่มเล่น FujiMAC Air Flow</span>
          </a>
        </div>
      </div>

      <div class="col-md-6">
        <div class="drd-game-pick-card">
          <div>
            <div class="drd-game-pick-top">
              <div class="drd-game-pick-icon is-match" aria-hidden="true">
                <svg width="32" height="32" viewBox="0 0 36 36" fill="none">
                  <polygon points="18,4 30,14 18,32 6,14" fill="#38BDF8" stroke="#FFFFFF" stroke-width="1.5"/>
                  <polygon points="18,4 24,14 18,32 12,14" fill="#0284C7"/>
                  <circle cx="28" cy="8" r="3" fill="#F59E0B"/>
                </svg>
              </div>
              <div>
                <h3 class="drd-game-pick-title">FujiMAC Match &amp; Pull</h3>
                <p class="drd-game-pick-desc">
                  เกมสลับเพชรเรียงสีเพื่อสะสมพลังเทอร์โบและลากสายลม FujiMAC เข้าสู่บ่อบำบัดก่อนจำนวนตาจะหมด
                </p>
              </div>
            </div>
            <div class="drd-game-pick-meta mt-3">
              <span>หลายด่านท้าทาย</span>
              <span>โหมดเทอร์โบเร่งแรงดัน</span>
              <span>รองรับมือถือ &amp; เดสก์ท็อป</span>
            </div>
          </div>
          <a href="{{ url('/games/fujimac-match-pull') }}"
             class="drd-game-pick-cta is-emerald"
             data-drd-track="game_cta"
             data-drd-track-channel="home_match_pull">
            <i class="fa fa-diamond"></i>
            <span>เริ่มเล่น FujiMAC Match &amp; Pull</span>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<div id="drdFloatingGameChip" class="drd-floating-game-chip" role="region" aria-label="ทางลัดทดลองเล่นเกม">
  <a href="#fujimac-game-challenge" id="drdFloatingGameLink">
    <i class="fa fa-gamepad"></i>
    <span>ทดลองเล่นเกม FujiMAC</span>
  </a>
  <button type="button" id="drdFloatingGameClose" class="drd-floating-game-chip-close" aria-label="ซ่อนปุ่มเกม">&times;</button>
</div>

<script>
  (function() {
    var chip = document.getElementById('drdFloatingGameChip');
    var closeBtn = document.getElementById('drdFloatingGameClose');
    var link = document.getElementById('drdFloatingGameLink');
    if (!chip) return;
    try {
      if (sessionStorage.getItem('drd_hide_game_chip') === '1') {
        chip.style.display = 'none';
      }
    } catch (e) {}
    if (closeBtn) {
      closeBtn.addEventListener('click', function() {
        chip.style.display = 'none';
        try { sessionStorage.setItem('drd_hide_game_chip', '1'); } catch (e) {}
      });
    }
    if (link) {
      link.addEventListener('click', function(e) {
        var target = document.getElementById('fujimac-game-challenge');
        if (target) {
          e.preventDefault();
          target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      });
    }
  })();
</script>
