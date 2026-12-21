{{-- Partial แบนเนอร์ริบบิ้นชวนติดตามเพจ Facebook DuckRiders (มีแอนิเมชันคลี่ออกเมื่อเลื่อนมาเห็น ใช้ 1 จุดต่อหน้า) --}}
{{-- Facebook Ribbon Ad: Sphere-to-Fabric Unfolding Motion (1 spot per page) --}}
<style>
  .dr-fb-ribbon-wrap {
    padding: 18px 0 24px;
    overflow: hidden;
  }

  .container .dr-fb-ribbon-wrap>.container {
    padding-left: 0;
    padding-right: 0;
  }

  .dr-fb-ribbon {
    --dr-ad-ink: #0f172a;
    --dr-ad-muted: #475569;
    --dr-ad-surface: #ffffff;
    --dr-ad-fb: #1877f2;
    --dr-ad-fb-deep: #0c5dc7;
    --dr-ad-brand: #0d9444;

    position: relative;
    display: flex;
    align-items: center;
    min-height: 76px;
    width: 100%;
    text-decoration: none !important;
    color: var(--dr-ad-ink);
    border-radius: 999px;
    outline: none;
    cursor: pointer;
  }

  .dr-fb-ribbon:focus-visible .dr-fb-ribbon__track {
    outline: 2px solid var(--dr-ad-fb);
    outline-offset: 3px;
  }

  /* 1. The Sphere / Orb anchor on the left */
  .dr-fb-ribbon__orb {
    position: relative;
    z-index: 3;
    width: 64px;
    height: 64px;
    flex-shrink: 0;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    background:
      radial-gradient(circle at 30% 26%, rgba(255, 255, 255, 0.55) 0%, rgba(255, 255, 255, 0) 42%),
      radial-gradient(circle at 70% 78%, var(--dr-ad-fb-deep) 0%, var(--dr-ad-fb) 58%, #4ea0ff 100%);
    box-shadow:
      0 10px 24px rgba(24, 119, 242, 0.34),
      inset 0 -4px 8px rgba(8, 55, 128, 0.35);
    transform: scale(0.86);
    transition: transform 0.65s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s ease;
  }

  .dr-fb-ribbon__orb::after {
    content: "";
    position: absolute;
    inset: -5px;
    border-radius: 50%;
    border: 1.5px solid rgba(24, 119, 242, 0.32);
    opacity: 0.9;
    transform: scale(0.95);
    animation: drOrbPulse 2.4s ease-in-out infinite;
  }

  .dr-fb-ribbon.is-unfolded .dr-fb-ribbon__orb {
    transform: scale(1) rotate(360deg);
  }

  .dr-fb-ribbon.is-unfolded .dr-fb-ribbon__orb::after {
    animation: none;
    opacity: 0;
    transform: scale(1.18);
    transition: opacity 0.4s ease, transform 0.4s ease;
  }

  .dr-fb-ribbon__orb svg {
    width: 28px;
    height: 28px;
    filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.18));
  }

  /* 2. The Unfolding Horizontal Fabric Track */
  .dr-fb-ribbon__track {
    position: relative;
    z-index: 2;
    flex: 1 1 auto;
    min-width: 0;
    margin-left: -32px;
    padding: 14px 22px 14px 48px;
    border-radius: 14px 999px 999px 14px;
    background: linear-gradient(100deg, #f8fbff 0%, var(--dr-ad-surface) 48%, #f4faf6 100%);
    border: 1.5px solid rgba(24, 119, 242, 0.24);
    box-shadow: 0 8px 26px rgba(15, 23, 42, 0.06);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    overflow: hidden;

    /* Default visible state so text never appears blank during scroll */
    clip-path: inset(0 0 0 0 round 999px);
    opacity: 1;
    transform: scaleX(1);
    transform-origin: left center;
    transition:
      border-color 0.25s ease,
      box-shadow 0.25s ease;
  }

  /* Subtle fabric sheen sweeping across as it unrolls */
  .dr-fb-ribbon__track::before {
    content: "";
    position: absolute;
    top: 0;
    left: -40%;
    width: 35%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.75), transparent);
    transform: skewX(-18deg);
    pointer-events: none;
    opacity: 0;
  }

  /* Green + Blue thin accent bar along top edge of fabric */
  .dr-fb-ribbon__track::after {
    content: "";
    position: absolute;
    top: 0;
    left: 32px;
    right: 28px;
    height: 2px;
    background: linear-gradient(90deg, var(--dr-ad-fb) 0%, var(--dr-ad-brand) 100%);
    opacity: 0.7;
  }

  .dr-fb-ribbon.is-unfolded .dr-fb-ribbon__track {
    clip-path: inset(0 0 0 0 round 999px);
    opacity: 1;
    transform: scaleX(1);
  }

  .dr-fb-ribbon.is-unfolded .dr-fb-ribbon__track::before {
    animation: drFabricSheen 1.1s 0.25s ease-out forwards;
  }

  .dr-fb-ribbon:hover .dr-fb-ribbon__track {
    border-color: var(--dr-ad-fb);
    box-shadow: 0 12px 32px rgba(24, 119, 242, 0.14);
  }

  .dr-fb-ribbon:hover .dr-fb-ribbon__orb {
    transform: scale(1.04) rotate(360deg);
    box-shadow:
      0 12px 28px rgba(24, 119, 242, 0.42),
      inset 0 -4px 8px rgba(8, 55, 128, 0.35);
  }

  /* Copy inside the unfolded fabric */
  .dr-fb-ribbon__copy {
    display: flex;
    flex-direction: column;
    min-width: 0;
    opacity: 1;
    transform: translateX(0);
  }

  .dr-fb-ribbon.is-unfolded .dr-fb-ribbon__copy {
    opacity: 1;
    transform: translateX(0);
  }

  .dr-fb-ribbon__title {
    font-size: 16px;
    font-weight: 600;
    color: var(--dr-ad-ink) !important;
    line-height: 1.35;
    margin: 0;
  }

  .dr-fb-ribbon__sub {
    font-size: 13px;
    font-weight: 400;
    color: var(--dr-ad-muted) !important;
    line-height: 1.4;
    margin: 2px 0 0;
  }

  .dr-fb-ribbon__sub strong {
    color: var(--dr-ad-fb);
    font-weight: 600;
  }

  /* CTA Pill */
  .dr-fb-ribbon__cta {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
    padding: 9px 18px;
    border-radius: 999px;
    background-color: var(--dr-ad-fb);
    color: #ffffff;
    font-size: 13.5px;
    font-weight: 600;
    white-space: nowrap;
    box-shadow: 0 4px 12px rgba(24, 119, 242, 0.25);
    opacity: 1;
    transform: translateX(0);
    transition: background-color 0.2s ease;
  }

  .dr-fb-ribbon.is-unfolded .dr-fb-ribbon__cta {
    opacity: 1;
    transform: translateX(0);
  }

  .dr-fb-ribbon:hover .dr-fb-ribbon__cta {
    background-color: var(--dr-ad-fb-deep);
  }

  @keyframes drOrbPulse {

    0%,
    100% {
      transform: scale(0.95);
      opacity: 0.75;
    }

    50% {
      transform: scale(1.12);
      opacity: 0.25;
    }
  }

  @keyframes drFabricSheen {
    0% {
      left: -35%;
      opacity: 0.85;
    }

    100% {
      left: 120%;
      opacity: 0;
    }
  }

  @media (max-width: 767.98px) {
    .dr-fb-ribbon {
      align-items: flex-start;
      border-radius: 20px;
    }

    .dr-fb-ribbon__orb {
      width: 52px;
      height: 52px;
      margin-top: 10px;
    }

    .dr-fb-ribbon__orb svg {
      width: 22px;
      height: 22px;
    }

    .dr-fb-ribbon__track {
      margin-left: -24px;
      padding: 14px 16px 14px 36px;
      border-radius: 18px;
      flex-direction: column;
      align-items: flex-start;
      gap: 10px;
      clip-path: inset(0 100% 0 0 round 18px);
    }

    .dr-fb-ribbon.is-unfolded .dr-fb-ribbon__track {
      clip-path: inset(0 0 0 0 round 18px);
    }

    .dr-fb-ribbon__title {
      font-size: 14.5px;
    }

    .dr-fb-ribbon__sub {
      font-size: 12.5px;
    }

    .dr-fb-ribbon__cta {
      padding: 8px 14px;
      font-size: 12.5px;
    }
  }

  @media (prefers-reduced-motion: reduce) {

    .dr-fb-ribbon__orb,
    .dr-fb-ribbon__orb::after,
    .dr-fb-ribbon__track,
    .dr-fb-ribbon__track::before,
    .dr-fb-ribbon__copy,
    .dr-fb-ribbon__cta {
      animation: none !important;
      transition: none !important;
    }

    .dr-fb-ribbon__orb {
      transform: none;
    }

    .dr-fb-ribbon__track {
      clip-path: none;
      opacity: 1;
      transform: none;
    }

    .dr-fb-ribbon__copy,
    .dr-fb-ribbon__cta {
      opacity: 1;
      transform: none;
    }
  }
</style>

<section class="dr-fb-ribbon-wrap" aria-label="{{ __('pages.fb_ribbon.heading') }}">
  <div class="container">
    <a href="https://www.facebook.com/DuckRiders" target="_blank" rel="noopener noreferrer"
      class="dr-fb-ribbon js-dr-fb-ribbon"
      aria-label="{{ __('pages.fb_ribbon.btn') }}">
      <span class="dr-fb-ribbon__orb" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
          <path
            d="M22.675 0H1.325C.593 0 0 .593 0 1.325v21.351C0 23.407.593 24 1.325 24H12.82v-9.294H9.692v-3.622h3.128V8.413c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12V24h6.116c.73 0 1.323-.593 1.323-1.325V1.325C24 .593 23.407 0 22.675 0z" />
        </svg>
      </span>
      <span class="dr-fb-ribbon__track">
        <span class="dr-fb-ribbon__copy">
          <span class="dr-fb-ribbon__title">{{ __('pages.fb_ribbon.heading') }}</span>
          <span class="dr-fb-ribbon__sub">{{ __('pages.fb_ribbon.sub') }}</span>
        </span>
        <span class="dr-fb-ribbon__cta">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path
              d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" />
          </svg>
          <span>{{ __('pages.fb_ribbon.btn') }}</span>
        </span>
      </span>
    </a>
  </div>
</section>

<script>
  (function () {
    var ribbons = document.querySelectorAll('.js-dr-fb-ribbon');
    if (!ribbons.length) return;

    var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reducedMotion || !('IntersectionObserver' in window)) {
      ribbons.forEach(function (el) { el.classList.add('is-unfolded'); });
      return;
    }

    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          setTimeout(function () {
            entry.target.classList.add('is-unfolded');
          }, 120);
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.2 });

    ribbons.forEach(function (el) {
      observer.observe(el);
    });
  })();
</script>