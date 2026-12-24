{{-- แถบด้านบนสุด (Top Bar) — ลิงก์โซเชียลมีเดีย ปุ่มสลับภาษา TH/EN ปุ่มเข้าสู่ระบบ และระบบกระดิ่งแจ้งเตือนสมาชิก (AJAX/sendBeacon) --}}
<style>

@media (min-width:1200px) and (max-width:1399px){
	.top-bar {
    	font-size: .8em;
	}
}
.top-bar {
    width: 100%;
    position: relative;
    z-index: 1055;
    overflow: visible;
    margin-left: 0;
    left: 0;
    background-color: #f9f9f9;
    font-size: 0.875em;
    line-height: 2.714em;
    font-weight: 300;
}
.top-bar .col-full{ 
	display: flex;
    justify-content: center;
    font-family: 'Prompt', sans-serif;
    font-size: 14px;
    font-weight: 400;

	padding-left: 4.6875% !important;
    padding-right: 4.6875% !important;
    width: 100%;
    box-sizing: border-box;
}

.top-bar .top-bar-social {
    display: inline-flex;
    align-items: center;
    flex-wrap: nowrap;
    white-space: nowrap;
}

.top-bar .top-bar-social-label {
    font-size: 15px;
    white-space: nowrap;
    margin-right: 4px;
}

.top-bar .top-bar-social a {
    display: inline-flex;
    align-items: center;
    padding: 0 5px;
    flex-shrink: 0;
}

.top-bar .menu-top-bar-right {
    justify-content: flex-end;
    flex-wrap: nowrap;
    white-space: nowrap;
}

@media (max-width: 575.98px) {
    .top-bar .col-full {
        padding-left: 10px !important;
        padding-right: 10px !important;
    }
    .top-bar .top-bar-social-label {
        font-size: 12px;
        margin-right: 2px;
    }
    .top-bar .top-bar-social a {
        padding: 0 3px;
    }
    .top-bar .menu-top-bar-right .top-bar-auth-text {
        font-size: 12px !important;
    }
}
.f_logout{
	color: #bb0f0f;
}
.facebook{
	border-radius: 3px;
    background: #015fc4;
    padding: 3px 4px;
    color: white;
}
.dr-lang-pill {
	display: inline-flex;
	align-items: center;
	background: #f1f5f9;
	border: 1px solid #cbd5e1;
	border-radius: 999px;
	padding: 2px;
	gap: 2px;
	margin-right: 12px;
}
.dr-lang-pill a {
	display: inline-flex;
	align-items: center;
	justify-content: center;
	padding: 2px 9px !important;
	border-radius: 999px;
	font-size: 12px !important;
	font-weight: 700 !important;
	line-height: 1.4 !important;
	color: #475569 !important;
	text-decoration: none !important;
	transition: background-color 150ms ease, color 150ms ease;
}
.dr-lang-pill a.is-active {
	background: #0d9444;
	color: #ffffff !important;
}
.dr-lang-pill a:not(.is-active):hover {
	color: #0d9444 !important;
}
</style>
<div class="top-bar top-bar-v10">
	<div class="col-full">
		<div class="row no-gutters align-items-center w-100 mx-0">
			<div class="col-8 col-sm-7 col-md-6 p-0">
				<div class="top-bar-social">
					<span class="top-bar-social-label">{{ __('frontend.topbar.follow_us') }}</span>

					<a title="facebook" target="_blank" rel="noopener noreferrer" href="https://web.facebook.com/DuckRiders">
						<img src="/frontend/img/facebook.png" width="16" height="16" alt="Facebook" data-src="/frontend/img/facebook.png" class="lazy loaded" data-was-processed="true">
					</a>
					<!-- @duckriders (090-908-9678) -->
					<a title="Line: @duckriders (090-908-9678)" target="_blank" rel="noopener noreferrer" href="https://lin.ee/K5zaQxBb">
						<img src="/frontend/img/line.png" width="16" height="16" alt="Line" data-src="/frontend/img/line.png" class="lazy loaded" data-was-processed="true">
					</a>
					<a title="youtube" target="_blank" rel="noopener noreferrer" href="https://www.youtube.com/@DUCKRIDERSOFFICIAL">
						<img src="/frontend/img/youtube.png" width="16" height="16" alt="YouTube" data-src="/frontend/img/youtube.png" class="lazy loaded" data-was-processed="true">
					</a>
					<!-- @duckridersofficial -->
					<a title="tik-tok" target="_blank" rel="noopener noreferrer" href="https://www.tiktok.com/@duckridersofficial"> 
						<img src="/frontend/img/tik-tok.png" width="16" height="16" alt="TikTok" data-src="/frontend/img/tik-tok.png" class="lazy loaded" data-was-processed="true">
					</a>
				</div>
			</div>
			<div class="col-4 col-sm-5 col-md-6 p-0">
				<ul id="menu-top-bar-right" class="nav menu-top-bar-right">
					<li class="menu-item d-flex align-items-center">
						<div class="dr-lang-pill" role="group" aria-label="{{ __('frontend.lang.switch_label') }}">
							<a href="{{ route('frontend.lang.switch', ['locale' => 'th']) }}" class="{{ dr_locale() === 'th' ? 'is-active' : '' }}" hreflang="th" lang="th">{{ __('frontend.lang.th') }}</a>
							<a href="{{ route('frontend.lang.switch', ['locale' => 'en']) }}" class="{{ dr_locale() === 'en' ? 'is-active' : '' }}" hreflang="en" lang="en">{{ __('frontend.lang.en') }}</a>
						</div>
					</li>
					@if(false == $isLogin)
					<li class="menu-item"><button type="button" data-toggle="modal" data-target="#loginModal" class="f1_color bg-transparent border-0 p-0" style="cursor:pointer;display:inline-flex;align-items:center;gap:4px;"><span class="icon icon-user" aria-hidden="true"></span> <span class="top-bar-auth-text" style="font-size: 15px;line-height: 1.1;font-weight: 600;letter-spacing: 0.04em;">{{ __('frontend.topbar.login') }}</span></button></li>
					@else
					<li class="menu-item mr-2" id="drMemberNotifWrap" style="position:relative;">
						<button type="button" id="drMemberNotifBtn" aria-haspopup="true" aria-expanded="false" title="การแจ้งเตือน" style="position:relative;background:transparent;border:none;color:#0f172a;padding:4px 8px;cursor:pointer;line-height:1;display:inline-flex;align-items:center;">
							<i class="fa-solid fa-bell" style="font-size:16px;"></i>
							@if(!empty($unreadNotificationCount) && $unreadNotificationCount > 0)
							<span class="badge badge-danger" id="drMemberNotifBadge" style="position:absolute;top:-2px;right:0;font-size:10px;border-radius:999px;padding:2px 5px;line-height:1;">{{ $unreadNotificationCount }}</span>
							@endif
						</button>
						<div class="dropdown-menu dropdown-menu-right shadow p-0" id="drMemberNotifMenu" aria-labelledby="drMemberNotifBtn" style="display:none;position:absolute;top:100%;right:0;min-width:300px;max-width:340px;white-space:normal;border-radius:10px;overflow:hidden;z-index:2060;margin-top:4px;border:1px solid #cbd5e1;background:#ffffff;">
							<div class="d-flex justify-content-between align-items-center px-3 py-2 bg-light border-bottom">
								<strong style="font-size:13px;color:#005f2e;">การแจ้งเตือนสมาชิก</strong>
								@if(!empty($unreadNotificationCount) && $unreadNotificationCount > 0)
								<button type="button" class="btn btn-link btn-sm p-0" id="drMarkAllReadBtn" style="font-size:11.5px;">อ่านทั้งหมด</button>
								@endif
							</div>
							<div style="max-height:260px;overflow-y:auto;">
								@if(!empty($customerNotifications) && count($customerNotifications) > 0)
									@foreach($customerNotifications as $notif)
									<a href="{{ $notif->link ?: '/purchase_history' }}" class="dropdown-item py-2 px-3 border-bottom dr-notif-item {{ $notif->is_read ? '' : 'bg-light font-weight-bold' }}" data-notif-id="{{ $notif->id }}" style="white-space:normal;line-height:1.4;">
										<div style="font-size:12.5px;color:#0f172a;">{{ $notif->title }}</div>
										<div style="font-size:11.5px;color:#475569;font-weight:400;">{{ $notif->message }}</div>
									</a>
									@endforeach
								@else
									<div class="px-3 py-3 text-center text-muted" style="font-size:12px;">ยังไม่มีการแจ้งเตือนใหม่</div>
								@endif
							</div>
						</div>
					</li>
					<li class="menu-item"><a href="/logout" class="f_logout">
					 <span class="top-bar-auth-text" style="font-size: 15px;line-height: 1.1;font-weight: 600;letter-spacing: 0.04em;">{{ __('frontend.topbar.logout') }}</span></a></li>
					@endif
				</ul>
			</div>
		</div>
	</div>
</div>
@if(!empty($isLogin))
<script>
document.addEventListener('DOMContentLoaded', function () {
	var csrfToken = (document.querySelector('meta[name="csrf-token"]') || {}).content || '{{ csrf_token() }}';
	var notifBtn = document.getElementById('drMemberNotifBtn');
	var notifMenu = document.getElementById('drMemberNotifMenu');
	var notifWrap = document.getElementById('drMemberNotifWrap');

	if (notifBtn && notifMenu) {
		notifBtn.addEventListener('click', function (e) {
			e.preventDefault();
			e.stopPropagation();
			var isOpen = notifMenu.style.display === 'block';
			notifMenu.style.display = isOpen ? 'none' : 'block';
			notifMenu.classList.toggle('show', !isOpen);
			notifBtn.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
		});

		document.addEventListener('click', function (e) {
			if (notifWrap && !notifWrap.contains(e.target)) {
				notifMenu.style.display = 'none';
				notifMenu.classList.remove('show');
				notifBtn.setAttribute('aria-expanded', 'false');
			}
		});

		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape') {
				notifMenu.style.display = 'none';
				notifMenu.classList.remove('show');
				notifBtn.setAttribute('aria-expanded', 'false');
			}
		});
	}

	document.querySelectorAll('.dr-notif-item').forEach(function (el) {
		el.addEventListener('click', function () {
			var id = el.getAttribute('data-notif-id');
			if (id && navigator.sendBeacon) {
				var fd = new FormData();
				fd.append('_token', csrfToken);
				navigator.sendBeacon('/notifications/read/' + id, fd);
			} else if (id) {
				fetch('/notifications/read/' + id, {
					method: 'POST',
					headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
				}).catch(function () {});
			}
		});
	});
	var markAllBtn = document.getElementById('drMarkAllReadBtn');
	if (markAllBtn) {
		markAllBtn.addEventListener('click', function (e) {
			e.preventDefault();
			e.stopPropagation();
			fetch('/notifications/read/all', {
				method: 'POST',
				headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
			}).then(function () {
				var badge = document.getElementById('drMemberNotifBadge');
				if (badge) badge.style.display = 'none';
				document.querySelectorAll('.dr-notif-item').forEach(function (item) {
					item.classList.remove('bg-light', 'font-weight-bold');
				});
				markAllBtn.style.display = 'none';
			}).catch(function () {});
		});
	}
});
</script>
@endif