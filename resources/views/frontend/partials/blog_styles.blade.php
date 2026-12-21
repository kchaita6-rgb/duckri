{{-- Partial ชุดสไตล์ CSS กลางสำหรับหน้าบทความทุกเรื่อง (โครงสร้าง Hero, เนื้อหา, ตาราง, การ์ด, แกลเลอรี และ Lightbox) --}}
<style>
  .drd-article-page {
    --drd-navy: #0D2240;
    --drd-navy-deep: #09182E;
    --drd-green: #65B32E;
    --drd-green-dark: #065F2C;
    --drd-surface: #F4F7FA;
    --drd-border: #E2E8F0;
    --drd-ink: #1E293B;
    --drd-muted: #475569;
    color: var(--drd-ink);
    background-color: #FFFFFF;
  }

  /* Hero Banner */
  .drd-hero {
    position: relative;
    background: linear-gradient(135deg, #EEF3F8 0%, #F7FAFC 55%, #E8F1F8 100%);
    border-bottom: 1px solid var(--drd-border);
    padding: 2.5rem 0 2.25rem;
    overflow: hidden;
  }

  .drd-hero::before {
    content: "";
    position: absolute;
    inset: 0;
    background-image: url('/frontend/img/bg_title_carousel.webp');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    opacity: 0.6;
    pointer-events: none;
  }

  .drd-hero::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(90deg, rgba(244, 247, 250, 0.78) 0%, rgba(244, 247, 250, 0.55) 55%, rgba(244, 247, 250, 0.28) 100%);
    pointer-events: none;
  }

  .drd-hero .container {
    position: relative;
    z-index: 2;
  }

  .drd-breadcrumb {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.45rem;
    font-size: 0.85rem;
    color: var(--drd-muted);
    margin-bottom: 0.85rem;
  }

  .drd-breadcrumb a {
    color: var(--drd-muted);
    text-decoration: none;
    transition: color 0.15s ease;
  }

  .drd-breadcrumb a:hover {
    color: var(--drd-navy);
  }

  .drd-breadcrumb-tag {
    color: var(--drd-green-dark);
    font-weight: 600;
    letter-spacing: 0.03em;
  }

  .drd-hero-title {
    font-size: clamp(1.65rem, 3vw, 2.35rem);
    font-weight: 800;
    color: var(--drd-navy);
    line-height: 1.24;
    margin-bottom: 0.65rem;
    letter-spacing: -0.01em;
  }

  .drd-hero-subtitle {
    font-size: clamp(0.98rem, 1.35vw, 1.15rem);
    font-weight: 500;
    color: #2C3E50;
    line-height: 1.55;
    margin-bottom: 1.1rem;
    max-width: 64ch;
  }

  .drd-hero-meta {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.9rem;
    font-size: 0.875rem;
    color: var(--drd-muted);
  }

  .drd-hero-meta-item {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
  }

  .drd-hero-meta-divider {
    color: #CBD5E1;
  }

  .drd-hero-media {
    position: relative;
    background: #FFFFFF;
    border: 1px solid rgba(13, 34, 64, 0.08);
    border-radius: 14px;
    padding: 0.65rem;
    box-shadow: 0 16px 36px -12px rgba(13, 34, 64, 0.16);
    cursor: pointer;
  }

  .drd-hero-media img {
    width: 100%;
    max-height: 310px;
    object-fit: cover;
    border-radius: 10px;
    display: block;
  }

  .drd-hero-badge {
    position: absolute;
    bottom: 1rem;
    left: 1rem;
    background: rgba(13, 34, 64, 0.88);
    color: #FFFFFF;
    font-size: 0.75rem;
    font-weight: 600;
    padding: 0.3rem 0.7rem;
    border-radius: 999px;
    backdrop-filter: blur(4px);
  }

  /* Main Content Area */
  .drd-main-section {
    padding: 2.5rem 0 3.25rem;
  }

  .drd-lead {
    font-size: 1.03rem;
    line-height: 1.78;
    color: #334155;
    margin-bottom: 2rem;
    max-width: 74ch;
  }

  /* Section Headings with Green Vertical Bar */
  .drd-sec-heading {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    margin-bottom: 0.85rem;
    scroll-margin-top: 100px;
  }

  .drd-sec-bar {
    width: 4px;
    min-width: 4px;
    height: 1.55em;
    background-color: var(--drd-green);
    border-radius: 2px;
    margin-top: 0.15em;
  }

  .drd-sec-heading h2 {
    font-size: 1.26rem;
    font-weight: 700;
    color: var(--drd-navy);
    line-height: 1.38;
    margin: 0;
  }

  .drd-sec-body {
    font-size: 0.98rem;
    line-height: 1.75;
    color: #334155;
    margin-bottom: 1.75rem;
    padding-left: 1rem;
  }

  /* Horizontal Feature / Step Strip (4 or 5 cards) */
  .drd-mark-strip {
    background-color: var(--drd-surface);
    border: 1px solid var(--drd-border);
    border-radius: 14px;
    padding: 1.15rem;
    margin-bottom: 2.25rem;
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 0.85rem;
  }

  .drd-mark-strip.cols-4 {
    grid-template-columns: repeat(4, minmax(0, 1fr));
  }

  .drd-mark-strip.cols-2 {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }

  .drd-mark-card {
    position: relative;
    background: #FFFFFF;
    border: 1px solid #E6ECF2;
    border-radius: 10px;
    padding: 1.1rem 0.75rem 0.95rem;
    text-align: center;
    box-shadow: 0 2px 6px rgba(13, 34, 64, 0.04);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-start;
  }

  .drd-mark-num {
    position: absolute;
    top: -10px;
    left: 10px;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background-color: var(--drd-navy);
    color: #FFFFFF;
    font-size: 0.78rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 4px rgba(13, 34, 64, 0.2);
  }

  .drd-mark-icon {
    width: 34px;
    height: 34px;
    color: var(--drd-navy);
    margin: 0.25rem 0 0.55rem;
  }

  .drd-mark-title {
    font-size: 0.88rem;
    font-weight: 700;
    color: var(--drd-navy);
    line-height: 1.3;
    margin-bottom: 0.25rem;
  }

  .drd-mark-sub {
    font-size: 0.78rem;
    color: var(--drd-muted);
    line-height: 1.4;
  }

  /* Visual Cards (Side-by-side showcase) */
  .drd-visual-card {
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid var(--drd-border);
    box-shadow: 0 6px 18px rgba(13, 34, 64, 0.08);
    background: #FFFFFF;
    margin-bottom: 1.15rem;
    cursor: pointer;
  }

  .drd-visual-card:last-child {
    margin-bottom: 0;
  }

  .drd-visual-card img {
    width: 100%;
    height: 210px;
    object-fit: cover;
    display: block;
    transition: transform 0.28s ease;
  }

  .drd-visual-card:hover img {
    transform: scale(1.03);
  }

  .drd-visual-caption {
    background: var(--drd-navy);
    color: #FFFFFF;
    font-size: 0.84rem;
    font-weight: 500;
    padding: 0.65rem 0.95rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
  }

  .drd-visual-caption i {
    color: var(--drd-green);
    font-size: 0.85rem;
  }

  /* Generic Rich Content Styling (for blog/1, blog/2, etc.) */
  .drd-article-rich {
    font-size: 1rem;
    line-height: 1.78;
    color: #334155;
  }

  .drd-article-rich p {
    margin-bottom: 1.1rem;
    line-height: 1.78;
    color: #334155 !important;
  }

  .drd-article-rich h2,
  .drd-article-rich h3 {
    position: relative;
    padding-left: 0.95rem;
    font-size: 1.24rem;
    font-weight: 700;
    color: var(--drd-navy) !important;
    margin-top: 1.75rem;
    margin-bottom: 0.85rem;
    scroll-margin-top: 100px;
  }

  .drd-article-rich h2::before,
  .drd-article-rich h3::before {
    content: "";
    position: absolute;
    left: 0;
    top: 0.15em;
    width: 4px;
    height: 1.25em;
    background-color: var(--drd-green);
    border-radius: 2px;
  }

  .drd-article-rich ul {
    padding-left: 1.25rem;
    margin-bottom: 1.35rem;
  }

  .drd-article-rich li {
    margin-bottom: 0.5rem;
    line-height: 1.7;
    color: #334155 !important;
  }

  .drd-article-rich a {
    color: var(--drd-green-dark) !important;
    font-weight: 600;
    text-decoration: underline;
  }

  .drd-article-rich img {
    max-width: 100%;
    height: auto;
    border-radius: 10px;
    margin: 0.75rem 0;
  }

  /* Sidebar: TOC & Service Card */
  .drd-sidebar-sticky {
    position: sticky;
    top: 96px;
  }

  .drd-toc-card {
    background: #FFFFFF;
    border: 1px solid var(--drd-border);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 8px 24px rgba(13, 34, 64, 0.06);
    margin-bottom: 1.5rem;
  }

  .drd-toc-header {
    background-color: var(--drd-navy);
    color: #FFFFFF;
    padding: 0.9rem 1.2rem;
    font-size: 1rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 0.6rem;
  }

  .drd-toc-list {
    list-style: none;
    margin: 0;
    padding: 0.5rem 0;
  }

  .drd-toc-list li {
    border-bottom: 1px solid #F1F5F9;
  }

  .drd-toc-list li:last-child {
    border-bottom: none;
  }

  .drd-toc-link {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    padding: 0.75rem 1.15rem;
    color: #334155;
    text-decoration: none;
    font-size: 0.9rem;
    line-height: 1.45;
    transition: background-color 0.15s ease, color 0.15s ease;
  }

  .drd-toc-link:hover {
    background-color: #F8FAFC;
    color: var(--drd-navy);
    text-decoration: none;
  }

  .drd-toc-num {
    width: 24px;
    height: 24px;
    min-width: 24px;
    border-radius: 50%;
    background-color: var(--drd-green);
    color: #FFFFFF;
    font-size: 0.78rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-top: 0.05rem;
  }

  .drd-service-card {
    background: var(--drd-surface);
    border: 1px solid var(--drd-border);
    border-radius: 12px;
    padding: 1.35rem 1.2rem;
  }

  .drd-flow-diagram {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.35rem;
    background: #FFFFFF;
    border: 1px solid var(--drd-border);
    border-radius: 10px;
    padding: 0.9rem 0.65rem;
    margin: 1rem 0 1.1rem;
  }

  .drd-flow-step {
    flex: 1;
    text-align: center;
  }

  .drd-flow-circle {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background-color: var(--drd-navy);
    color: #FFFFFF;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 0.35rem;
    font-size: 1.05rem;
  }

  .drd-flow-label {
    font-size: 0.7rem;
    font-weight: 700;
    color: var(--drd-navy);
    line-height: 1.25;
  }

  .drd-flow-arrow {
    color: var(--drd-green);
    font-size: 1rem;
    font-weight: 700;
    flex-shrink: 0;
  }

  .drd-service-list {
    list-style: none;
    padding: 0;
    margin: 0;
  }

  .drd-service-list li {
    position: relative;
    padding-left: 1.35rem;
    font-size: 0.88rem;
    line-height: 1.6;
    color: #334155;
    margin-bottom: 0.45rem;
  }

  .drd-service-list li::before {
    content: "\f00c";
    font-family: "FontAwesome";
    position: absolute;
    left: 0;
    top: 0.05rem;
    color: var(--drd-green-dark);
    font-size: 0.8rem;
  }

  /* Full-Width Gallery */
  .drd-gallery-section {
    margin-top: 2.5rem;
    padding-top: 2rem;
    border-top: 1px solid var(--drd-border);
    scroll-margin-top: 100px;
  }

  .drd-gallery-tabs {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-bottom: 1.25rem;
  }

  .drd-tab-btn {
    border: 1px solid var(--drd-border);
    background: #FFFFFF;
    color: #475569;
    font-size: 0.84rem;
    font-weight: 600;
    padding: 0.45rem 0.95rem;
    border-radius: 999px;
    cursor: pointer;
    transition: all 0.15s ease;
  }

  .drd-tab-btn:hover {
    border-color: var(--drd-navy);
    color: var(--drd-navy);
  }

  .drd-tab-btn.active {
    background-color: var(--drd-navy);
    border-color: var(--drd-navy);
    color: #FFFFFF;
  }

  .drd-gallery-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 1rem;
  }

  .drd-gallery-grid.cols-3 {
    grid-template-columns: repeat(3, minmax(0, 1fr));
  }

  .drd-gallery-item {
    border: 1px solid var(--drd-border);
    border-radius: 10px;
    overflow: hidden;
    background: #FFFFFF;
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(13, 34, 64, 0.04);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }

  .drd-gallery-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(13, 34, 64, 0.1);
  }

  .drd-gallery-thumb {
    position: relative;
    aspect-ratio: 4 / 3;
    overflow: hidden;
    background: #F1F5F9;
  }

  .drd-gallery-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }

  .drd-gallery-cat {
    position: absolute;
    top: 0.55rem;
    left: 0.55rem;
    background: rgba(13, 34, 64, 0.85);
    color: #FFFFFF;
    font-size: 0.7rem;
    font-weight: 600;
    padding: 0.2rem 0.55rem;
    border-radius: 6px;
  }

  .drd-gallery-cap {
    padding: 0.65rem 0.8rem;
    font-size: 0.82rem;
    font-weight: 500;
    color: #334155;
    line-height: 1.4;
  }

  /* Bottom Navy CTA Banner */
  .drd-cta-banner {
    background: linear-gradient(135deg, var(--drd-navy-deep) 0%, var(--drd-navy) 100%);
    color: #FFFFFF;
    border-radius: 14px;
    padding: 1.5rem 1.75rem;
    margin-top: 2.75rem;
    box-shadow: 0 14px 32px rgba(9, 24, 46, 0.2);
  }

  .drd-cta-brand {
    font-size: 1.55rem;
    font-weight: 800;
    letter-spacing: 0.04em;
    color: #FFFFFF;
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
  }

  .drd-cta-logo {
    height: 36px;
    width: auto;
    object-fit: contain;
    background: transparent;
    display: block;
  }

  .drd-cta-brand-accent {
    display: inline-block;
    width: 10px;
    height: 22px;
    background: var(--drd-green);
    transform: skewX(-16deg);
    border-radius: 2px;
  }

  .drd-cta-headline {
    font-size: 0.96rem;
    color: #E2E8F0;
    line-height: 1.5;
    margin: 0.35rem 0 0;
  }

  .drd-cta-contacts {
    display: flex;
    flex-wrap: wrap;
    gap: 0.65rem 1.25rem;
    font-size: 0.85rem;
    color: #CBD5E1;
  }

  .drd-cta-contacts a {
    color: #FFFFFF;
    text-decoration: none;
  }

  .drd-cta-contacts a:hover {
    color: var(--drd-green);
    text-decoration: underline;
  }

  .drd-cta-contacts i {
    color: var(--drd-green);
    margin-right: 0.35rem;
  }

  .drd-cta-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.45rem;
    background-color: var(--drd-green);
    color: #FFFFFF !important;
    font-weight: 700;
    font-size: 0.92rem;
    padding: 0.72rem 1.35rem;
    border-radius: 8px;
    text-decoration: none !important;
    white-space: nowrap;
    transition: background-color 0.15s ease, transform 0.15s ease;
  }

  .drd-cta-btn:hover {
    background-color: #569D24;
    transform: translateY(-1px);
  }

  .drd-source-note {
    margin-top: 1rem;
    font-size: 0.82rem;
    color: var(--drd-muted);
    text-align: right;
  }

  .drd-source-note a {
    color: var(--drd-green-dark);
  }

  /* Lightbox Modal */
  .drd-lightbox {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: rgba(9, 24, 46, 0.92);
    align-items: center;
    justify-content: center;
    padding: 1.5rem;
  }

  .drd-lightbox.open {
    display: flex;
  }

  .drd-lightbox-inner {
    position: relative;
    max-width: 980px;
    width: 100%;
    text-align: center;
  }

  .drd-lightbox-inner img {
    max-width: 100%;
    max-height: 78vh;
    border-radius: 10px;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
  }

  .drd-lightbox-caption {
    color: #F8FAFC;
    margin-top: 0.85rem;
    font-size: 0.95rem;
  }

  .drd-lightbox-close {
    position: absolute;
    top: -2.4rem;
    right: 0;
    background: transparent;
    border: none;
    color: #FFFFFF;
    font-size: 1.75rem;
    cursor: pointer;
    line-height: 1;
  }

  /* Responsive */
  @media (max-width: 991.98px) {
    .drd-mark-strip,
    .drd-mark-strip.cols-4 {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    .drd-sidebar-sticky {
      position: static;
      margin-top: 2rem;
    }
    .drd-gallery-grid,
    .drd-gallery-grid.cols-3 {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  @media (max-width: 767.98px) {
    .drd-mark-strip.cols-2 {
      grid-template-columns: 1fr;
    }
    .drd-cta-banner {
      padding: 1.35rem 1.2rem;
    }
  }

  @media (max-width: 479.98px) {
    .drd-mark-strip,
    .drd-mark-strip.cols-4,
    .drd-gallery-grid,
    .drd-gallery-grid.cols-3 {
      grid-template-columns: 1fr;
    }
  }

  /* Six-Slat Top-Down Turn-In Showcase */
  .drd-article-page .drd-slat-stage {
    position: relative;
    border-radius: 14px;
    border: 1px solid var(--drd-border);
    background: #0F172A;
    overflow: hidden;
    box-shadow: 0 12px 32px rgba(13, 34, 64, 0.08);
  }

  .drd-article-page .drd-slat-screen {
    position: relative;
    width: 100%;
    background: #FFFFFF;
    transition: opacity 0.15s ease;
  }

  .drd-article-page .drd-slat-screen.is-hidden {
    display: none;
  }

  .drd-article-page .drd-slat-screen.is-underlay {
    display: block;
    position: absolute;
    inset: 0;
    z-index: 1;
    pointer-events: none;
  }

  .drd-article-page .drd-slat-screen.is-active {
    display: block;
    position: relative;
    z-index: 2;
  }

  .drd-article-page .drd-slat-grid-wrap {
    padding: 1.25rem;
    background: #F8FAFC;
  }

  .drd-article-page .drd-slat-grid-wrap .drd-gallery-item:focus-visible {
    outline: 3px solid var(--drd-green);
    outline-offset: 2px;
  }

  .drd-article-page .drd-slat-detail {
    display: grid;
    grid-template-columns: 1.15fr 1fr;
    height: 440px;
    background: var(--drd-navy-deep);
    color: #F8FAFC;
  }

  .drd-article-page .drd-slat-detail-media {
    position: relative;
    background: #060F1E;
    height: 100%;
    min-height: 0;
    overflow: hidden;
  }

  .drd-article-page .drd-slat-detail-media img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    display: block;
  }

  .drd-article-page .drd-slat-back {
    position: absolute;
    top: 1rem;
    left: 1rem;
    z-index: 4;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: 1px solid rgba(255, 255, 255, 0.22);
    background: rgba(9, 24, 46, 0.72);
    backdrop-filter: blur(6px);
    color: #FFFFFF;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 1rem;
    transition: background-color 0.18s ease, transform 0.18s ease;
  }

  .drd-article-page .drd-slat-back:hover {
    background: var(--drd-green);
    border-color: var(--drd-green);
    transform: translateX(-2px);
  }

  .drd-article-page .drd-slat-back:focus-visible {
    outline: 3px solid var(--drd-green);
    outline-offset: 2px;
  }

  .drd-article-page .drd-slat-detail-body {
    padding: 2rem 2rem 1.75rem;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    background: linear-gradient(160deg, var(--drd-navy) 0%, var(--drd-navy-deep) 100%);
  }

  .drd-article-page .drd-slat-detail-badge {
    display: inline-block;
    align-self: flex-start;
    padding: 0.25rem 0.7rem;
    border-radius: 999px;
    background: rgba(101, 179, 46, 0.18);
    border: 1px solid rgba(101, 179, 46, 0.45);
    color: #9CE268;
    font-size: 0.74rem;
    font-weight: 700;
    letter-spacing: 0.04em;
    margin-bottom: 0.85rem;
  }

  .drd-article-page .drd-slat-detail-title {
    font-size: 1.35rem;
    font-weight: 700;
    line-height: 1.4;
    color: #FFFFFF;
    margin: 0 0 0.75rem;
  }

  .drd-article-page .drd-slat-detail-desc {
    font-size: 0.94rem;
    line-height: 1.7;
    color: #CBD5E1;
    margin: 0 0 1.5rem;
  }

  .drd-article-page .drd-slat-detail-meta {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.82rem;
    color: #94A3B8;
    margin-bottom: 1.25rem;
  }

  .drd-article-page .drd-slat-detail-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    padding-top: 1rem;
    border-top: 1px solid rgba(255, 255, 255, 0.12);
  }

  .drd-article-page .drd-slat-nav-group {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
  }

  .drd-article-page .drd-slat-nav-btn {
    border: 1px solid rgba(255, 255, 255, 0.22);
    background: rgba(255, 255, 255, 0.07);
    color: #F8FAFC;
    border-radius: 8px;
    padding: 0.45rem 0.8rem;
    font-size: 0.84rem;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease;
  }

  .drd-article-page .drd-slat-nav-btn:hover {
    background: rgba(255, 255, 255, 0.16);
    border-color: rgba(255, 255, 255, 0.4);
  }

  .drd-article-page .drd-slat-cta-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    padding: 0.55rem 1.15rem;
    border-radius: 999px;
    background: linear-gradient(135deg, var(--drd-green) 0%, var(--drd-green-dark) 100%);
    color: #FFFFFF !important;
    font-size: 0.88rem;
    font-weight: 700;
    text-decoration: none !important;
    box-shadow: 0 6px 16px rgba(13, 148, 68, 0.32);
    transition: transform 0.15s ease, filter 0.15s ease;
  }

  .drd-article-page .drd-slat-cta-btn:hover {
    transform: translateY(-1px);
    filter: brightness(1.06);
  }

  .drd-article-page .drd-slat-overlay {
    position: absolute;
    inset: 0;
    z-index: 10;
    pointer-events: none;
    perspective: 1100px;
  }

  .drd-article-page .drd-slat-band {
    position: absolute;
    left: 0;
    width: 100%;
    height: calc(100% / 6 + 0.6px);
    transform-style: preserve-3d;
  }

  .drd-article-page .drd-slat-flipper {
    position: relative;
    width: 100%;
    height: 100%;
    overflow: hidden;
    backface-visibility: hidden;
    transform-origin: 50% 50%;
    transform: rotateX(-92deg);
    animation: drdSlatTurnIn 420ms cubic-bezier(0.22, 1, 0.36, 1) forwards;
    animation-delay: calc(var(--slat-index, 0) * 55ms);
    will-change: transform, opacity;
  }

  .drd-article-page .drd-slat-flipper::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(9, 24, 46, 0.32) 0%, rgba(9, 24, 46, 0.08) 100%);
    pointer-events: none;
    animation: drdSlatShadeFade 420ms cubic-bezier(0.22, 1, 0.36, 1) forwards;
    animation-delay: calc(var(--slat-index, 0) * 55ms);
  }

  .drd-article-page .drd-slat-slice {
    position: absolute;
    left: 0;
    width: 100%;
    height: 600%;
    pointer-events: none;
  }

  @keyframes drdSlatTurnIn {
    0% {
      transform: rotateX(-92deg) scaleY(0.92);
      opacity: 0.25;
    }
    45% {
      opacity: 1;
    }
    100% {
      transform: rotateX(0deg) scaleY(1);
      opacity: 1;
    }
  }

  @keyframes drdSlatShadeFade {
    0% {
      opacity: 1;
    }
    100% {
      opacity: 0;
    }
  }

  @media (prefers-reduced-motion: reduce) {
    .drd-article-page .drd-slat-overlay {
      display: none !important;
    }
  }

  @media (max-width: 767.98px) {
    .drd-article-page .drd-slat-detail {
      grid-template-columns: 1fr;
      height: auto;
    }
    .drd-article-page .drd-slat-detail-media {
      height: 240px;
      min-height: 240px;
    }
    .drd-article-page .drd-slat-detail-body {
      padding: 1.35rem 1.25rem;
    }
  }

  /* =========================================================
     Canvas Article Renderer (Desktop 2D Proportional / Mobile Stack)
     ========================================================= */
  .drd-canvas-render {
    position: relative;
    width: 100%;
    height: calc(var(--drd-canvas-h, 880px) * var(--drd-canvas-scale, 1));
    margin-bottom: 1.5rem;
  }

  .drd-canvas-obj {
    position: absolute;
    left: var(--obj-x, 0%);
    top: calc(var(--obj-y, 0) * 1px * var(--drd-canvas-scale, 1));
    width: var(--obj-w, 100%);
    height: calc(var(--obj-h, 120) * 1px * var(--drd-canvas-scale, 1));
    z-index: var(--obj-z, 1);
    box-sizing: border-box;
    overflow: hidden;
  }

  .drd-canvas-text {
    width: 100%;
    height: 100%;
    overflow-wrap: break-word;
    word-break: break-word;
  }

  .drd-canvas-text h2,
  .drd-canvas-text h3 {
    margin-top: 0;
  }

  .drd-canvas-image {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    overflow: hidden;
  }

  .drd-canvas-image img {
    width: 100%;
    height: 100%;
    flex: 1;
    min-height: 0;
    margin: 0 !important;
    border-radius: 0 !important;
    display: block;
  }

  .drd-canvas-caption {
    font-size: 0.82rem;
    color: #475569;
    background: #F1F5F9;
    padding: 0.4rem 0.75rem;
    text-align: center;
    line-height: 1.4;
  }

  .drd-canvas-video {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    background: #0F172A;
  }

  .drd-canvas-video-frame {
    position: relative;
    flex: 1;
    min-height: 0;
    width: 100%;
    height: 100%;
  }

  .drd-canvas-video-frame iframe,
  .drd-canvas-video-frame video {
    width: 100%;
    height: 100%;
    border: 0;
    display: block;
  }

  .drd-canvas-table-wrap {
    width: 100%;
    height: 100%;
    overflow: auto;
    background: #FFFFFF;
  }

  .drd-canvas-table {
    width: 100%;
    border-collapse: collapse;
  }

  .drd-canvas-table th,
  .drd-canvas-table td {
    border: 1px solid #CBD5E1;
    padding: 0.55rem 0.75rem;
    vertical-align: top;
    line-height: 1.5;
  }

  .drd-canvas-table tr.is-striped:nth-child(even) td {
    background: #F8FAFC;
  }

  @media (max-width: 767.98px) {
    .drd-canvas-render {
      height: auto !important;
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }

    .drd-canvas-obj {
      position: static !important;
      left: auto !important;
      top: auto !important;
      width: 100% !important;
      height: auto !important;
      overflow: visible;
    }

    .drd-canvas-image img {
      height: auto !important;
      max-height: 380px;
    }

    .drd-canvas-video-frame {
      aspect-ratio: 16 / 9;
      height: auto;
    }
  }
</style>
