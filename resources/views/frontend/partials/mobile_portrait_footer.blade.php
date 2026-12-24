{{-- Partial Footer เฉพาะมุมมอง Mobile Portrait — แสดงชื่อบริษัท ที่อยู่ ลิงก์ติดต่อ และลิงก์ข้อกำหนด/นโยบายความเป็นส่วนตัว --}}
<footer id="drMpContactFooter" class="dr-mp-footer-card">
  <span class="dr-mp-display" style="font-size: 13.5px; font-weight: 700; color: #191c1c;">{{ __('frontend.mobile_footer.company') }}</span>
  <p style="margin: 0; font-size: 12px; color: #3f493f; line-height: 1.45;">
    {{ __('frontend.mobile_footer.address') }}
  </p>
  <div class="dr-mp-footer-links dr-mp-tabular">
    <a href="tel:+6621034404">{{ __('frontend.mobile_footer.tel') }}</a>
    <a href="tel:+66909089678">{{ __('frontend.mobile_footer.sales_tel') }}</a>
    <a href="mailto:center@duckriders.co.th">center@duckriders.co.th</a>
    <a href="https://lin.ee/K5zaQxBb" target="_blank" rel="noopener noreferrer">LINE @duckriders (090-908-9678)</a>
    <a href="https://web.facebook.com/DuckRiders" target="_blank" rel="noopener noreferrer">Facebook</a>
  </div>
  <div style="display: flex; gap: 12px; padding-top: 4px; font-size: 11px; color: #6f7a6f;">
    <a href="/terms" style="color: #6f7a6f; text-decoration: none;">{{ __('frontend.mobile_footer.terms') }}</a>
    <span>•</span>
    <a href="/privacy" style="color: #6f7a6f; text-decoration: none;">{{ __('frontend.mobile_footer.privacy') }}</a>
  </div>
</footer>
