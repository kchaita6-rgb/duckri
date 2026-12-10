<style>

@media (min-width:1200px) and (max-width:1399px){
	.top-bar {
    	font-size: .8em;
	}
}
.top-bar {
    width: 100%;
    position: relative;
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
					<!-- @duckriders -->
					<a title="Line" target="_blank" rel="noopener noreferrer" href="https://lin.ee/K5zaQxBb">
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
					<li class="menu-item"><a href="javascript:void(0);" data-toggle="modal" data-target="#loginModal" class="f1_color"><span class="icon icon-user"></span> <span class="top-bar-auth-text" style="font-size: 15px;line-height: 1.1;font-weight: 600;letter-spacing: 0.04em;">{{ __('frontend.topbar.login') }}</span></a></li>
					@else
					<li class="menu-item"><a href="/logout" class="f_logout">
					 <span class="top-bar-auth-text" style="font-size: 15px;line-height: 1.1;font-weight: 600;letter-spacing: 0.04em;">{{ __('frontend.topbar.logout') }}</span></a></li>
					@endif
				</ul>
			</div>
		</div>
	</div>
</div>