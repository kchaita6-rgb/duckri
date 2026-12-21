{{-- Partial การ์ดแบนเนอร์แนะนำมินิเกม FujiMAC ทั้ง 2 เกม (Air Flow และ Match & Pull) สำหรับแทรกในหน้าบทความ --}}
<style>
  .drd-fujimac-game-card {
    background: #FFFFFF;
    border: 1px solid #D9E2DA;
    border-left: 4px solid #005F2E;
    border-radius: 12px;
    padding: 1.35rem 1.5rem;
    margin: 2rem 0 1.5rem;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 1.25rem;
    box-shadow: 0 4px 14px rgba(13, 34, 64, 0.04);
  }
  .drd-fujimac-game-info {
    display: flex;
    align-items: center;
    gap: 1rem;
    flex: 1 1 320px;
    min-width: 0;
  }
  .drd-fujimac-game-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    background: #F0F9FF;
    border: 1px solid #BAE6FD;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .drd-fujimac-game-title {
    font-size: 1.08rem;
    font-weight: 700;
    color: #0D2240;
    margin: 0 0 0.25rem;
    line-height: 1.35;
  }
  .drd-fujimac-game-desc {
    font-size: 0.9rem;
    color: #475569;
    margin: 0;
    line-height: 1.55;
  }
  .drd-fujimac-game-specs {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-top: 0.55rem;
    font-size: 0.78rem;
    color: #065F2C;
    font-weight: 600;
  }
  .drd-fujimac-game-specs span {
    background: #F0FDF4;
    border: 1px solid #BBF7D0;
    padding: 0.16rem 0.55rem;
    border-radius: 999px;
  }
  .drd-fujimac-game-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.65rem;
    flex-shrink: 0;
  }
  .drd-fujimac-game-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    background: #E8611A;
    color: #FFFFFF !important;
    font-weight: 700;
    font-size: 0.9rem;
    padding: 0.65rem 1.15rem;
    border-radius: 8px;
    text-decoration: none !important;
    transition: background-color 0.15s ease, transform 0.15s ease;
  }
  .drd-fujimac-game-btn:hover {
    background: #C84F10;
    color: #FFFFFF !important;
    transform: translateY(-1px);
  }
  .drd-fujimac-game-btn.is-secondary {
    background: #005F2E;
  }
  .drd-fujimac-game-btn.is-secondary:hover {
    background: #004520;
  }
  @media (max-width: 575.98px) {
    .drd-fujimac-game-card {
      padding: 1.1rem;
    }
    .drd-fujimac-game-actions,
    .drd-fujimac-game-btn {
      width: 100%;
      justify-content: center;
    }
  }
</style>

<aside class="drd-fujimac-game-card" aria-label="มินิเกม FujiMAC Interactive">
  <div class="drd-fujimac-game-info">
    <div class="drd-fujimac-game-icon" aria-hidden="true">
      <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
        <rect x="4" y="10" width="12" height="16" rx="3" fill="#005F2E"/>
        <circle cx="10" cy="18" r="3" fill="#E0F5FF"/>
        <path d="M16 18H22C24.2091 18 26 19.7909 26 22V24H31" stroke="#0077B6" stroke-width="3" stroke-linecap="round"/>
        <circle cx="31" cy="24" r="3" fill="#00A8E8"/>
        <path d="M21 12L25 12M23 10L23 14" stroke="#E8611A" stroke-width="2" stroke-linecap="round"/>
      </svg>
    </div>
    <div>
      <h3 class="drd-fujimac-game-title">
        โซนเกมฝึกต่อสายลม FujiMAC (Interactive 2D Games)
      </h3>
      <p class="drd-fujimac-game-desc">
        สนุกกับ 2 เกมจำลองระบบเติมอากาศ FujiMAC: เกมต่อสายยางวัดแรงดันลม <strong>Air Flow</strong> และเกมสลับเพชรลากสายลม <strong>Match &amp; Pull</strong>
      </p>
      <div class="drd-fujimac-game-specs">
        <span><i class="fa fa-gamepad mr-1"></i>เล่นฟรีบนเว็บและมือถือ</span>
        <span><i class="fa fa-tachometer mr-1"></i>จำลองแรงดัน &amp; เทอร์โบ</span>
        <span><i class="fa fa-volume-up mr-1"></i>เสียงเอฟเฟกต์ Web Audio</span>
      </div>
    </div>
  </div>

  <div class="drd-fujimac-game-actions">
    <a href="{{ url('/games/fujimac-air-flow') }}"
       class="drd-fujimac-game-btn"
       data-drd-track="game_cta"
       data-drd-track-channel="fujimac_air_flow">
      <i class="fa fa-play-circle"></i>
      <span>FujiMAC Air Flow</span>
    </a>
    <a href="{{ url('/games/fujimac-match-pull') }}"
       class="drd-fujimac-game-btn is-secondary"
       data-drd-track="game_cta"
       data-drd-track-channel="fujimac_match_pull">
      <i class="fa fa-diamond"></i>
      <span>FujiMAC Match &amp; Pull</span>
    </a>
  </div>
</aside>
