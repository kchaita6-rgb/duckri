{{-- Partial กลางสำหรับหน้า Portal สมาชิกในมุมมอง Mobile Portrait (รองรับโหมด tracking / profile / downloads / security) --}}
{{-- Shared Mobile Portrait B2B Customer Portal & Quote/Order Tracking (Strictly visible only in Mobile Portrait) --}}
@php
	$mpPortalMode = $portalMode ?? 'tracking';
	$mpIsLoggedIn = !empty($isLogin) || !empty(session()->get('logined'));
	$mpUserName = trim((string) session()->get('first_name', '') . ' ' . (string) session()->get('last_name', ''));
	$mpUserEmail = $email ?? session()->get('email', '');
	$mpOrders = isset($purchase_history) ? $purchase_history : collect([]);
	$mpOrderItems = isset($purchase_history_items) ? $purchase_history_items : [];
	$mpQuoteItems = isset($quotation_history_items) ? $quotation_history_items : [];
	$mpSearchCode = trim((string) ($searchCode ?? ''));
	$mpHasSearched = !empty($hasSearched);
	$mpLookupResults = isset($lookupResults) ? $lookupResults : [];
	$mpDefaultTab = ($mpPortalMode === 'tracking' || $mpHasSearched) ? 'tracking' : 'signin';
@endphp

	{{-- Mode Switcher (ติดตามใบเสนอราคา / เข้าสู่ระบบสมาชิก) --}}
	<div role="tablist" aria-label="{{ __('commerce.portal.mp_switch_aria') }}" style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 4px; padding: 4px; border-radius: 9999px; background: #eceeed; border: 1px solid #becabc;">
		<button id="drMpPortalTabTracking" type="button" role="tab" aria-selected="{{ $mpDefaultTab === 'tracking' ? 'true' : 'false' }}" style="padding: 8px 10px; border-radius: 9999px; border: 0; font-size: 13px; font-weight: 600; cursor: pointer; {{ $mpDefaultTab === 'tracking' ? 'background: #005f2e; color: #ffffff;' : 'background: transparent; color: #3f493f;' }}">
			{{ __('commerce.portal.mp_tab_tracking') }}
		</button>
		<button id="drMpPortalTabSignin" type="button" role="tab" aria-selected="{{ $mpDefaultTab !== 'tracking' ? 'true' : 'false' }}" style="padding: 8px 10px; border-radius: 9999px; border: 0; font-size: 13px; font-weight: 600; cursor: pointer; {{ $mpDefaultTab !== 'tracking' ? 'background: #005f2e; color: #ffffff;' : 'background: transparent; color: #3f493f;' }}">
			{{ $mpIsLoggedIn ? __('commerce.portal.mp_tab_account') : __('commerce.portal.mp_tab_signin') }}
		</button>
	</div>

	{{-- Flash alerts from Laravel form posts --}}
	@if(!empty(session()->get('error')))
		<div class="dr-mp-card" style="padding: 10px 12px; border-color: #ba1a1a; background: #ffdad6; color: #93000a; font-size: 12.5px; font-weight: 600;">
			{!! session()->get('error') !!}
		</div>
	@endif
	@if(!empty(session()->get('success')))
		<div class="dr-mp-card" style="padding: 10px 12px; border-color: #005f2e; background: #dae6d8; color: #005f2e; font-size: 12.5px; font-weight: 600;">
			{!! session()->get('success') !!}
		</div>
	@endif

	{{-- PANEL 1: Quote & Order Tracking --}}
	<section id="drMpPortalPanelTracking" @if($mpDefaultTab !== 'tracking') hidden @endif aria-label="{{ __('commerce.portal.mp_tab_tracking') }}" style="display: flex; flex-direction: column; gap: 12px;">
		{{-- Quick Lookup Box --}}
		<div class="dr-mp-card" style="padding: 12px; display: flex; flex-direction: column; gap: 8px;">
			<label for="drMpTrackCodeInput" style="margin: 0; font-size: 11.5px; font-weight: 600; color: #191c1c;">{{ __('commerce.portal.mp_lookup_label') }}</label>
			<form id="drMpTrackSearchForm" method="GET" action="/purchase_history" style="display: flex; align-items: center; gap: 6px;">
				<input id="drMpTrackCodeInput" name="code" type="text" value="{{ $mpSearchCode }}" placeholder="{{ __('commerce.portal.mp_lookup_placeholder') }}" class="dr-mp-mono" style="flex: 1; min-width: 0; border-radius: 9999px; border: 1px solid #becabc; background: #f8faf9; padding: 8px 12px; font-size: 12px; color: #191c1c; outline: none;">
				<button type="submit" class="dr-mp-btn-emerald" style="flex-shrink: 0; padding: 8px 14px; font-size: 12px;">{{ __('commerce.portal.lookup_btn') }}</button>
			</form>
			@if($mpHasSearched)
				<div style="display: flex; align-items: center; justify-content: space-between; font-size: 11.5px; color: #3f493f;">
					<span>{{ __('commerce.portal.search_results_title', ['code' => $mpSearchCode]) }} ({{ __('commerce.portal.search_found', ['count' => count($mpLookupResults)]) }})</span>
					<a href="/purchase_history" style="color: #005f2e; font-weight: 600; text-decoration: none;">{{ __('commerce.portal.mp_clear_search') }}</a>
				</div>
			@endif
		</div>

		@if($mpHasSearched)
			@if(count($mpLookupResults) > 0)
				@foreach($mpLookupResults as $res)
					@include('frontend.partials.tracking_status_card', ['item' => $res])
				@endforeach
			@else
				<article class="dr-mp-card" style="padding: 14px; display: flex; flex-direction: column; gap: 8px;">
					<h2 style="margin: 0; font-size: 14.5px; font-weight: 700; color: #93000a;">{{ __('commerce.portal.not_found_title', ['code' => $mpSearchCode]) }}</h2>
					<p style="margin: 0; font-size: 12px; color: #3f493f;">{{ __('commerce.portal.not_found_desc') }} <a href="https://lin.ee/K5zaQxBb" target="_blank" rel="noopener noreferrer" style="color: #005f2e; font-weight: 600;">LINE @duckriders (090-908-9678)</a></p>
					<a href="https://lin.ee/K5zaQxBb" target="_blank" rel="noopener noreferrer" class="dr-mp-btn-outline-emerald" style="padding: 7px 12px; font-size: 12px; width: fit-content;">
						<span class="material-symbols-outlined" style="font-size: 15px;" aria-hidden="true">chat</span>
						<span>{{ __('commerce.quote.mp_line_btn') }}</span>
					</a>
				</article>
			@endif
		@elseif($mpIsLoggedIn && (count($mpOrderItems) > 0 || count($mpQuoteItems) > 0))
			@foreach($mpOrderItems as $ord)
				@include('frontend.partials.tracking_status_card', ['item' => $ord])
			@endforeach
			@foreach($mpQuoteItems as $qt)
				@include('frontend.partials.tracking_status_card', ['item' => $qt])
			@endforeach
		@else
			<article class="dr-mp-card" style="padding: 14px; display: flex; flex-direction: column; gap: 10px;">
				<div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 8px;">
					<div>
						<span class="dr-mp-mono" style="font-size: 11.5px; color: #005f2e; font-weight: 700;">LIVE STATUS TRACKING</span>
						<h2 style="margin: 2px 0 0; font-size: 15px; font-weight: 700; color: #191c1c;">{{ __('commerce.portal.mp_live_title') }}</h2>
						<p style="margin: 4px 0 0; font-size: 12px; color: #3f493f; line-height: 1.5;">
							{{ __('commerce.portal.mp_live_desc') }}
						</p>
					</div>
				</div>
				<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
					<a href="/request-quote" class="dr-mp-btn-emerald" style="padding: 7px 10px; font-size: 12px;">
						<span class="material-symbols-outlined" style="font-size: 15px;" aria-hidden="true">request_quote</span>
						<span>{{ __('frontend.common.request_quote') }}</span>
					</a>
					@if(!$mpIsLoggedIn)
						<button type="button" onclick="document.getElementById('drMpPortalTabSignin').click();" class="dr-mp-btn-outline-emerald" style="padding: 7px 10px; font-size: 12px;">{{ __('commerce.portal.mp_tab_signin') }}</button>
					@else
						<a href="/products" class="dr-mp-btn-outline-emerald" style="padding: 7px 10px; font-size: 12px;">{{ __('commerce.portal.mp_browse_products') }}</a>
					@endif
				</div>
			</article>
		@endif
	</section>

	{{-- PANEL 2: B2B Sign In (when guest) OR Logged-in Member Management --}}
	<section id="drMpPortalPanelSignin" @if($mpDefaultTab === 'tracking') hidden @endif aria-label="{{ __('commerce.portal.mp_tab_account') }}" style="display: flex; flex-direction: column; gap: 12px;">
		@if(!$mpIsLoggedIn)
			<div class="dr-mp-card" style="padding: 16px; display: flex; flex-direction: column; gap: 12px;">
				<div>
					<h2 style="margin: 0; font-size: 19px; font-weight: 700; color: #191c1c;">{{ __('commerce.portal.mp_signin_title') }}</h2>
					<p style="margin: 4px 0 0; font-size: 12px; color: #3f493f; line-height: 1.5;">
						{{ __('commerce.portal.mp_signin_desc') }}
					</p>
				</div>

				<form action="/login" method="post" style="display: flex; flex-direction: column; gap: 10px;">
					@csrf
					<div style="display: flex; flex-direction: column; gap: 4px;">
						<label for="drMpPortalLoginEmail" style="margin: 0; font-size: 12px; font-weight: 600; color: #191c1c;">{{ __('commerce.portal.mp_signin_email') }}</label>
						<input id="drMpPortalLoginEmail" name="email" type="email" required placeholder="purchasing@company.co.th" class="dr-mp-input">
					</div>

					<div style="display: flex; flex-direction: column; gap: 4px;">
						<div style="display: flex; align-items: center; justify-content: space-between;">
							<label for="drMpPortalLoginPassword" style="margin: 0; font-size: 12px; font-weight: 600; color: #191c1c;">{{ __('frontend.auth.password_label') }}</label>
							<a href="/contact" style="font-size: 11.5px; font-weight: 600; color: #005f2e; text-decoration: none;">{{ __('frontend.auth.forgot_link') }}</a>
						</div>
						<div style="position: relative; display: flex; align-items: center;">
							<input id="drMpPortalLoginPassword" name="password" type="password" required placeholder="••••••••" class="dr-mp-input" style="width: 100%; padding-right: 40px;">
							<button id="drMpTogglePwdBtn" type="button" aria-label="{{ __('frontend.auth.toggle_pw_show') }}" style="position: absolute; right: 8px; border: 0; background: transparent; color: #3f493f; cursor: pointer; padding: 4px;">
								<span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">visibility</span>
							</button>
						</div>
					</div>

					<button type="submit" class="dr-mp-btn-emerald" style="width: 100%; padding: 10px; font-size: 14px;">
						{{ __('commerce.portal.mp_signin_btn') }}
					</button>
				</form>

				<div style="display: flex; align-items: center; gap: 8px;">
					<div style="flex: 1; height: 1px; background: #becabc;"></div>
					<span style="font-size: 11px; font-weight: 600; color: #3f493f;">{{ __('commerce.portal.mp_or') }}</span>
					<div style="flex: 1; height: 1px; background: #becabc;"></div>
				</div>

				<a href="https://lin.ee/K5zaQxBb" target="_blank" rel="noopener noreferrer" class="dr-mp-btn-outline-emerald" style="width: 100%; padding: 9px; font-size: 13px; border-color: #becabc; color: #191c1c !important; background: #f2f4f3;">
					<span class="material-symbols-outlined" style="font-size: 18px; color: #005f2e;" aria-hidden="true">chat</span>
					<span>{{ __('commerce.portal.mp_line_sales') }}</span>
				</a>
			</div>
		@else
			{{-- Logged-in Sub Navigation Tabs --}}
			<div class="dr-mp-chips-row">
				<a href="/profile" class="dr-mp-chip {{ $mpPortalMode === 'profile' || $mpPortalMode === 'signin' ? 'is-active' : '' }}" style="text-decoration: none;">{{ __('commerce.portal.tab_profile') }}</a>
				<a href="/security" class="dr-mp-chip {{ $mpPortalMode === 'security' ? 'is-active' : '' }}" style="text-decoration: none;">{{ __('commerce.portal.tab_security') }}</a>
				<a href="/purchase_history" class="dr-mp-chip {{ $mpPortalMode === 'tracking' ? 'is-active' : '' }}" style="text-decoration: none;">{{ __('commerce.portal.tab_history') }}</a>
				<a href="/downloads" class="dr-mp-chip {{ $mpPortalMode === 'downloads' ? 'is-active' : '' }}" style="text-decoration: none;">{{ __('commerce.portal.tab_downloads') }}</a>
			</div>

			@if($mpPortalMode === 'security')
				<div class="dr-mp-card" style="padding: 16px; display: flex; flex-direction: column; gap: 10px;">
					<h2 style="margin: 0; font-size: 17px; font-weight: 700; color: #191c1c;">{{ __('commerce.portal.security_mp_heading') }}</h2>
					<form action="/update_password" method="post" style="display: flex; flex-direction: column; gap: 10px;">
						@csrf
						<div style="display: flex; flex-direction: column; gap: 4px;">
							<label style="margin: 0; font-size: 12px; font-weight: 600;">{{ __('commerce.portal.new_password') }}</label>
							<input type="password" name="password" class="dr-mp-input" required>
						</div>
						<div style="display: flex; flex-direction: column; gap: 4px;">
							<label style="margin: 0; font-size: 12px; font-weight: 600;">{{ __('commerce.portal.confirm_password') }}</label>
							<input type="password" name="confirm_password" class="dr-mp-input" required>
						</div>
						<button type="submit" class="dr-mp-btn-emerald" style="width: 100%; padding: 10px;">{{ __('frontend.common.save') }}</button>
					</form>
				</div>
			@elseif($mpPortalMode === 'downloads')
				<div class="dr-mp-card" style="padding: 16px; display: flex; flex-direction: column; gap: 10px;">
					<h2 style="margin: 0; font-size: 17px; font-weight: 700; color: #191c1c;">{{ __('commerce.portal.downloads_hero') }}</h2>
					@if(!empty($link_program) && count($link_program) > 0)
						<div style="display: flex; flex-direction: column; gap: 8px;">
							@foreach($link_program as $k => $prog)
								<div class="dr-mp-card-low" style="padding: 10px 12px; border-radius: 10px; display: flex; align-items: center; justify-content: space-between; gap: 8px;">
									<span style="font-size: 13px; font-weight: 600; color: #191c1c;">{{ $k + 1 }}. {{ dr_t_field($prog, 'program_name') }}</span>
									<a href="{{ $prog->link }}" target="_blank" rel="noopener noreferrer" class="dr-mp-btn-emerald" style="padding: 6px 12px; font-size: 11.5px;">{{ __('commerce.portal.downloads_btn') }}</a>
								</div>
							@endforeach
						</div>
					@else
						<p style="margin: 0; font-size: 12.5px; color: #3f493f;">{{ __('commerce.portal.downloads_empty') }}</p>
					@endif
				</div>
			@else
				<div class="dr-mp-card" style="padding: 16px; display: flex; flex-direction: column; gap: 10px;">
					<div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
						<div>
							<h2 style="margin: 0; font-size: 17px; font-weight: 700; color: #191c1c;">{{ __('commerce.portal.profile_heading') }}</h2>
							@if($mpUserEmail)
								<span class="dr-mp-mono" style="font-size: 11.5px; color: #005f2e;">{{ $mpUserEmail }}</span>
							@endif
						</div>
						<a href="/logout" style="font-size: 12px; font-weight: 700; color: #ba1a1a; text-decoration: none;">{{ __('frontend.topbar.logout') }}</a>
					</div>
					<form action="/save_profile" method="post" style="display: flex; flex-direction: column; gap: 8px;">
						@csrf
						<div class="dr-mp-grid-2">
							<div style="display: flex; flex-direction: column; gap: 3px;">
								<label style="margin: 0; font-size: 11.5px; font-weight: 600;">{{ __('commerce.checkout.first_name') }} *</label>
								<input type="text" name="first_name" value="{{ $address['first_name'] ?? '' }}" class="dr-mp-input" required>
							</div>
							<div style="display: flex; flex-direction: column; gap: 3px;">
								<label style="margin: 0; font-size: 11.5px; font-weight: 600;">{{ __('commerce.checkout.last_name') }} *</label>
								<input type="text" name="last_name" value="{{ $address['last_name'] ?? '' }}" class="dr-mp-input" required>
							</div>
						</div>
						<div style="display: flex; flex-direction: column; gap: 3px;">
							<label style="margin: 0; font-size: 11.5px; font-weight: 600;">{{ __('commerce.checkout.street_address') }} *</label>
							<input type="text" name="address1" value="{{ $address['address1'] ?? '' }}" class="dr-mp-input" required>
						</div>
						<div class="dr-mp-grid-2">
							<div style="display: flex; flex-direction: column; gap: 3px;">
								<label style="margin: 0; font-size: 11.5px; font-weight: 600;">{{ __('commerce.checkout.town_city') }} *</label>
								<input type="text" name="address2" value="{{ $address['address2'] ?? '' }}" class="dr-mp-input" required>
							</div>
							<div style="display: flex; flex-direction: column; gap: 3px;">
								<label style="margin: 0; font-size: 11.5px; font-weight: 600;">{{ __('commerce.checkout.postcode') }} *</label>
								<input type="text" name="postcode" value="{{ $address['postcode'] ?? '' }}" class="dr-mp-input" required>
							</div>
						</div>
						<div class="dr-mp-grid-2">
							<div style="display: flex; flex-direction: column; gap: 3px;">
								<label style="margin: 0; font-size: 11.5px; font-weight: 600;">{{ __('commerce.portal.country_province') }} *</label>
								<input type="text" name="address3" value="{{ $address['address3'] ?? '' }}" class="dr-mp-input" required>
							</div>
							<div style="display: flex; flex-direction: column; gap: 3px;">
								<label style="margin: 0; font-size: 11.5px; font-weight: 600;">{{ __('commerce.checkout.phone') }} *</label>
								<input type="text" name="phone" value="{{ $address['phone'] ?? '' }}" class="dr-mp-input" required>
							</div>
						</div>
						<button type="submit" class="dr-mp-btn-emerald" style="width: 100%; padding: 10px; margin-top: 4px;">{{ __('frontend.common.save') }}</button>
					</form>
				</div>
			@endif
		@endif
	</section>

<script>
	(function () {
		var tabTrack = document.getElementById('drMpPortalTabTracking');
		var tabSign = document.getElementById('drMpPortalTabSignin');
		var panelTrack = document.getElementById('drMpPortalPanelTracking');
		var panelSign = document.getElementById('drMpPortalPanelSignin');

		function setPortalTab(mode) {
			if (!tabTrack || !tabSign || !panelTrack || !panelSign) return;
			var isTrack = mode === 'tracking';
			panelTrack.hidden = !isTrack;
			panelSign.hidden = isTrack;
			tabTrack.setAttribute('aria-selected', isTrack ? 'true' : 'false');
			tabSign.setAttribute('aria-selected', isTrack ? 'false' : 'true');
			tabTrack.style.background = isTrack ? '#005f2e' : 'transparent';
			tabTrack.style.color = isTrack ? '#ffffff' : '#3f493f';
			tabSign.style.background = !isTrack ? '#005f2e' : 'transparent';
			tabSign.style.color = !isTrack ? '#ffffff' : '#3f493f';
		}

		if (tabTrack && tabSign) {
			tabTrack.addEventListener('click', function () { setPortalTab('tracking'); });
			tabSign.addEventListener('click', function () { setPortalTab('signin'); });
		}

		var togglePwd = document.getElementById('drMpTogglePwdBtn');
		var pwdInput = document.getElementById('drMpPortalLoginPassword');
		if (togglePwd && pwdInput) {
			togglePwd.addEventListener('click', function () {
				pwdInput.type = pwdInput.type === 'password' ? 'text' : 'password';
			});
		}

		var trackForm = document.getElementById('drMpTrackSearchForm');
		var trackInput = document.getElementById('drMpTrackCodeInput');
		if (trackForm && trackInput) {
			trackForm.addEventListener('submit', function (e) {
				var q = (trackInput.value || '').trim();
				if (!q) {
					e.preventDefault();
					if (typeof window.drMpShowToast === 'function') {
						window.drMpShowToast(@json(__('commerce.portal.mp_toast_enter_code')));
					}
				}
			});
		}
	})();
</script>
