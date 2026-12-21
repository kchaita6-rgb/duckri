{{-- Partial Header แบบมีปุ่มย้อนกลับสำหรับหน้า Portal สมาชิกในมุมมอง Mobile Portrait --}}
{{-- Mobile Portrait Sticky Contextual Header for Customer B2B Portal --}}
<header class="dr-mp-only dr-mp-ctx-header">
	<div style="display: flex; align-items: center; gap: 8px; min-width: 0;">
		<a href="/" class="dr-mp-icon-btn" aria-label="{{ __('frontend.portal_header.back_aria') }}" style="width: 36px; height: 36px; flex-shrink: 0;">
			<span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">arrow_back</span>
		</a>
		<div style="display: flex; flex-direction: column; min-width: 0;">
			<span style="font-size: 10.5px; font-weight: 700; color: #005f2e; line-height: 1.2; letter-spacing: 0.02em;">{{ __('frontend.portal_header.kicker') }}</span>
			<h1 style="margin: 0; font-size: 15px; font-weight: 700; color: #191c1c; line-height: 1.25; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ __('frontend.portal_header.title') }}</h1>
		</div>
	</div>
	<div style="display: flex; align-items: center; gap: 6px; flex-shrink: 0;">
		<div class="dr-mp-pill-btn" role="group" aria-label="{{ __('frontend.lang.switch_label') }}" style="padding: 2px; gap: 2px; height: 32px;">
			<a href="{{ route('frontend.lang.switch', ['locale' => 'th']) }}" hreflang="th" lang="th" style="padding: 3px 6px; border-radius: 999px; font-size: 10.5px; font-weight: 700; text-decoration: none; {{ dr_locale() === 'th' ? 'background:#005f2e;color:#ffffff;' : 'color:#3f493f;' }}">{{ __('frontend.lang.th') }}</a>
			<a href="{{ route('frontend.lang.switch', ['locale' => 'en']) }}" hreflang="en" lang="en" style="padding: 3px 6px; border-radius: 999px; font-size: 10.5px; font-weight: 700; text-decoration: none; {{ dr_locale() === 'en' ? 'background:#005f2e;color:#ffffff;' : 'color:#3f493f;' }}">{{ __('frontend.lang.en') }}</a>
		</div>
		<a href="/contact" class="dr-mp-pill-btn" style="height: 36px; color: #005f2e !important; flex-shrink: 0;">
			<span class="material-symbols-outlined" style="font-size: 16px; color: #005f2e;" aria-hidden="true">support_agent</span>
			<span>{{ __('frontend.portal_header.help') }}</span>
		</a>
	</div>
</header>
