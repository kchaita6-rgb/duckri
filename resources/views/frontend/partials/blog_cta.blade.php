{{-- Partial แบนเนอร์ Call-to-Action (CTA) ท้ายบทความ — แสดงโลโก้ ช่องทางติดต่อ และปุ่มขอใบเสนอราคา/ติดต่อเราพร้อมตัวติดตาม GA4 Event (ไม่ใช้ Internal UTM) --}}
<!-- Bottom Dark-Navy CTA Banner -->
<div class="drd-cta-banner">
  <div class="row align-items-center">
    <div class="col-lg-4 mb-3 mb-lg-0">
      <div class="drd-cta-brand">
        <img src="/frontend/img/Logo%202-03.png" alt="DuckRiders" class="drd-cta-logo">
        <span class="drd-cta-brand-accent"></span>
      </div>
      <p class="drd-cta-headline">
        {{ __('blog_ui.article.cta_headline') }}
      </p>
    </div>

    <div class="col-lg-5 mb-3 mb-lg-0">
      <div class="drd-cta-contacts">
        <span><i class="fa fa-phone"></i> Office: <a href="tel:+6621034404" data-drd-track="contact_click" data-drd-track-channel="phone" data-drd-track-location="blog_bottom_cta">02-103-4404</a> / Sales: <a href="tel:+66909089678" data-drd-track="contact_click" data-drd-track-channel="phone" data-drd-track-location="blog_bottom_cta">090-908-9678</a></span>
        <span><i class="fa fa-commenting"></i> <a href="https://lin.ee/K5zaQxBb" target="_blank" rel="noopener noreferrer" data-drd-track="contact_click" data-drd-track-channel="line" data-drd-track-location="blog_bottom_cta">Line: @duckriders (090-908-9678)</a></span>
        <span><i class="fa fa-envelope"></i> <a href="mailto:center@duckriders.co.th" data-drd-track="contact_click" data-drd-track-channel="email" data-drd-track-location="blog_bottom_cta">center@duckriders.co.th</a></span>
        <span><i class="fa fa-globe"></i> <a href="https://www.duckriders.co.th" target="_blank" rel="noopener noreferrer">www.duckriders.co.th</a></span>
        <span><i class="fa fa-facebook-square"></i> <a href="https://www.facebook.com/DuckRiders" target="_blank" rel="noopener noreferrer" data-drd-track="contact_click" data-drd-track-channel="facebook" data-drd-track-location="blog_bottom_cta">DuckRiders</a></span>
      </div>
    </div>

    <div class="col-lg-3 text-lg-right">
      <a href="{{ $ctaUrl ?? '/contact' }}" class="drd-cta-btn" data-drd-track="internal_cta" data-drd-track-channel="blog_bottom_quote_btn" data-drd-track-location="blog_bottom_cta">
        {{ $ctaLabel ?? __('blog_ui.article.cta_default_btn') }} <i class="fa fa-arrow-right"></i>
      </a>
    </div>
  </div>
</div>
