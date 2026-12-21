{{-- Partial ฟิลด์ป้องกันบอทสำหรับฟอร์ม (Honeypot, Timestamp Token และ Cloudflare Turnstile ถ้าเปิดใช้งาน) --}}
@php
  $antiBotService = app(\App\Services\AntiBotService::class);
  $antiBotTimestampToken = $antiBotService->generateTimestampToken();
  $turnstileSiteKey = trim((string) config('services.turnstile.site_key', ''));
  $turnstileEnabled = $antiBotService->isTurnstileEnabled();
@endphp
<div style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden;opacity:0;" aria-hidden="true">
  <label for="dr_website_url_{{ uniqid() }}">Website</label>
  <input type="text" name="{{ \App\Services\AntiBotService::HONEYPOT_FIELD }}" value="" tabindex="-1" autocomplete="off">
</div>
<input type="hidden" name="{{ \App\Services\AntiBotService::TIMESTAMP_FIELD }}" value="{{ $antiBotTimestampToken }}">

@if($turnstileEnabled && $turnstileSiteKey !== '')
  <div class="dr-turnstile-wrap" style="margin: 8px 0;">
    <div class="cf-turnstile" data-sitekey="{{ $turnstileSiteKey }}" data-action="{{ $turnstileAction ?? 'request_quote' }}"></div>
  </div>
  @if(!request()->attributes->get('dr_turnstile_script_loaded'))
    @php request()->attributes->set('dr_turnstile_script_loaded', true); @endphp
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    <script>
      window.drResetTurnstileWidgets = function () {
        if (window.turnstile && typeof window.turnstile.reset === 'function') {
          document.querySelectorAll('.cf-turnstile').forEach(function (el) {
            try { window.turnstile.reset(el); } catch (e) {}
          });
        }
      };
    </script>
  @endif
@endif

@if($errors->has('anti_bot'))
  <div class="alert alert-danger py-2 px-3 mb-2" style="font-size: 0.875rem; border-radius: 6px;">
    {{ $errors->first('anti_bot') }}
  </div>
@endif
