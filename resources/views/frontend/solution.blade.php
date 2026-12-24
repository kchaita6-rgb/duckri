{{-- หน้ารายละเอียดโซลูชัน (Solution Detail) — แสดงรายละเอียดเครื่องจักร/โซลูชันที่เลือก พร้อมฟอร์มติดต่อขอข้อมูลและป้องกันบอท anti_bot_fields --}}
@extends('frontend.layouts.default')
@section('content')

{{-- ส่วน Hero Banner และ Breadcrumb --}}
<div class="hero-wrap hero-bread" style="background-image: url('/frontend/img/bg_title.webp');">
	<div class="container">
		<div class="row no-gutters slider-text align-items-center justify-content-center">
			<div class="col-md-9 ftco-animate text-center">
				<p class="breadcrumbs"><span class="mr-2"><a href="/">{{ __('frontend.nav.solutions') }}</a></span></p>
				<h1 class="mb-0 bread">{{ __('frontend.nav.solutions') }}</h1>
			</div>
		</div>
	</div>
</div>


{{-- ส่วนรายละเอียดโซลูชันและฟอร์มติดต่อขอข้อมูล --}}
<section class="ftco-section ftco-choose ftco-no-pb ftco-no-pt my-4">
	<div class="container pt-5">
		@if("" != session()->get('error'))
		<div class="alert alert-danger alert-dismissable" role="alert">
			<button type="button" class="close" data-dismiss="alert" aria-label="Close">
				<span aria-hidden="true">&times;</span>
			</button>
			<h5 class="alert-heading font-w300 my-2"><i class="fa-solid fa-triangle-exclamation"></i> {{ __('frontend.common.warning') }}</h5>
			<p class="mb-0">{!! session()->get('error') !!}</p>
		</div>
		@endif

		@if("" != session()->get('success'))
		<div class="alert alert-success alert-dismissable" role="alert">
			<button type="button" class="close" data-dismiss="alert" aria-label="Close">
				<span aria-hidden="true">&times;</span>
			</button>
			<h5 class="alert-heading font-w300 my-2"><i class="fa-solid fa-triangle-exclamation"></i> {{ __('frontend.common.success') }}</h5>
			<p class="mb-0">{!! session()->get('success') !!}</p>
		</div>
		@endif
		@if(session('solution_quote_success'))
		@php $sqs = session('solution_quote_success'); @endphp
		<script>
			(function () {
				function fireSolutionLead() {
					if (window.__drdSolutionLeadFired) return;
					if (typeof window.drdTrackEvent !== 'function') return;
					window.__drdSolutionLeadFired = true;
					window.drdTrackEvent('generate_lead', {
						lead_type: 'solution_request',
						quote_ref: @json($sqs['ref'] ?? ''),
						solution_id: @json((int) ($sqs['solution_id'] ?? 0))
					});
				}
				if (document.readyState === 'loading') {
					document.addEventListener('DOMContentLoaded', fireSolutionLead);
				} else {
					fireSolutionLead();
				}
			})();
		</script>
		@endif
	<nav aria-label="breadcrumb">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="/">{{ __('frontend.nav.home') }}</a></li>
				<li class="breadcrumb-item"><a href="/solutions" id='header_type'>{{ __('frontend.nav.solutions') }}</a></li>
			</ol>
		</nav>
		@if(!empty($myContent))
		@php
			$rawSolPrice = trim((string) ($myContent['price'] ?? ''));
			$hasSolPrice = ($rawSolPrice !== '' && (!is_numeric($rawSolPrice) || (float) $rawSolPrice > 0));
			$displaySolPrice = is_numeric($rawSolPrice) ? number_format((float) $rawSolPrice, 0) : $rawSolPrice;
			$solDescTrimmed = trim(strip_tags((string) ($myContent['description'] ?? '')));
			$hasSolDescription = ($solDescTrimmed !== '' && $solDescTrimmed !== '-');
		@endphp
		<div class="row">
			<div class="col-md-12 text-center">
				@if(!empty($myContent['img']))
				<img class="p-3" style="width:100%; max-width:300px;" src="/backend/img/solutions/solution_{{ $myContent['id'] }}/{{ $myContent['img'] }}" alt="{{ $myContent['name'] }}" onerror="this.onerror=null; this.src='/frontend/img/p12.png';">
				@endif
			</div>
			<div class="col-md-12">
				<div class=" py-3 py-md-5">
					<h2 class="mb-4">{{ $myContent['name'] }}</h2>
					@if($hasSolPrice)
					<h2 class="mb-4 text-dark">{{ __('solutions_service.solutions.detail_price_label') }} {{ $displaySolPrice }} {{ __('frontend.common.thb') }}</h2>
					@endif
					<p>{{ $myContent['about'] }}</p>
					@if($hasSolDescription)
					<div><?php echo $myContent['description']; ?></div>
					@endif
				</div>
			</div>
		</div>
		@else
		<div class="row">
			<div class="col-md-12 text-center py-5">
				<h3 class="mb-3">{{ __('solutions_service.solutions.detail_not_found') }}</h3>
				<a href="/solutions" class="btn btn-primary px-4 py-2">{{ __('solutions_service.solutions.detail_back_all') }}</a>
			</div>
		</div>
		@endif
	</div>
</section>

@if(!empty($myContent))
<div class="container" id="section_from">
	<div class="comment-form-wrap pt-5">
	

		<form action="/request_solution" method="post" class="p-5 bg-light"  >
			@csrf
			<h3 class="mb-5">{{ __('solutions_service.solutions.detail_form_title') }}</h3>
			<div class="form-group">
				<label for="name">{{ __('solutions_service.solutions.detail_form_name') }}</label> 
				<input type="text" class="form-control" name="name" id="name" value="{!! session()->get('first_name') !!} {!! session()->get('last_name') !!}" required>
				<input type="hidden" class="form-control" value="{{ $myContent['id'] }}" name="id">
			</div>
			<div class="form-group">
				<label for="email">{{ __('solutions_service.solutions.detail_form_email') }}</label>
				<input type="email" class="form-control"  name="email" value="{!! session()->get('email') !!}" id="email" required>
			</div>
			<div class="form-group">
				<label for="website">{{ __('solutions_service.solutions.detail_form_phone') }}</label>
				<input type="text" class="form-control" name="phone"  id="phone" value="{!! session()->get('phone') !!}" required>
			</div>
			<div class="form-group">
				<label for="website">{{ __('solutions_service.solutions.detail_form_item') }}</label>
				<input type="text" class="form-control" name="solution_name"  id="solution" value="{{ $myContent['name'] }}" required>
			</div>

			<div class="form-group">
				<label for="message">{{ __('solutions_service.solutions.detail_form_detail') }}</label>
				<textarea name="detail" id="message" cols="30" rows="10" class="form-control" placeholder="{{ __('solutions_service.solutions.detail_form_detail_ph') }}" required></textarea>
			</div>
			@include('frontend.partials.anti_bot_fields', ['turnstileAction' => 'request_solution'])
			<div class="form-group">
				<input type="submit" value="{{ __('solutions_service.solutions.detail_form_submit') }}" class="btn py-3 px-4 btn-primary">
			</div>
		</form>
	</div>
</div>
@endif

@endsection

{{-- เลย์เอาต์เฉพาะมุมมอง Mobile Portrait (รายละเอียดโซลูชัน) --}}
@section('mobile_portrait_content')
	<div class="dr-mp-subbar">
		<div style="display: flex; align-items: center; gap: 8px; min-width: 0;">
			<a href="/solutions" class="dr-mp-icon-btn" aria-label="{{ __('solutions_service.solutions.detail_mp_back_aria') }}">
				<span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">arrow_back</span>
			</a>
			<div style="display: flex; flex-direction: column; min-width: 0;">
				<span class="dr-mp-mono" style="font-size: 10.5px; font-weight: 600; color: #005f2e;">SOLUTION • CUSTOM MACHINE</span>
				<span style="font-size: 14px; font-weight: 700; color: #191c1c; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $myContent['name'] ?? __('frontend.nav.solutions') }}</span>
			</div>
		</div>
	</div>

	@if(!empty($myContent))
		<section class="dr-mp-card" style="padding: 0; overflow: hidden;">
			@if(!empty($myContent['img']))
				<div style="background: #f2f4f3; padding: 14px; text-align: center;">
					<img src="/backend/img/solutions/solution_{{ $myContent['id'] }}/{{ $myContent['img'] }}" alt="{{ $myContent['name'] }}" onerror="this.onerror=null; this.src='/frontend/img/p12.png';" style="width: 100%; max-height: 220px; object-fit: contain;">
				</div>
			@endif
			<div style="padding: 14px; display: flex; flex-direction: column; gap: 8px;">
				<h1 style="margin: 0; font-size: 20px; font-weight: 700; color: #191c1c;">{{ $myContent['name'] }}</h1>
				@if($hasSolPrice)
					<span class="dr-mp-tabular" style="font-size: 16px; font-weight: 700; color: #005f2e;">{{ __('solutions_service.solutions.detail_price_label') }} {{ $displaySolPrice }} {{ __('frontend.common.thb') }}</span>
				@endif
				<p style="margin: 0; font-size: 13px; color: #3f493f; line-height: 1.55;">{{ $myContent['about'] }}</p>
				@if($hasSolDescription)
					<div class="dr-mp-article-body">{!! $myContent['description'] !!}</div>
				@endif
			</div>
		</section>

		<section class="dr-mp-card" style="display: flex; flex-direction: column; gap: 10px;">
			<h2 style="margin: 0; font-size: 16px; font-weight: 700; color: #191c1c;">{{ __('solutions_service.solutions.detail_mp_form_title') }}</h2>
			<form action="/request_solution" method="post" style="display: flex; flex-direction: column; gap: 10px;">
				@csrf
				<input type="hidden" name="id" value="{{ $myContent['id'] }}">
				<div style="display: flex; flex-direction: column; gap: 4px;">
					<label style="margin: 0; font-size: 12px; font-weight: 600;">{{ __('solutions_service.solutions.detail_form_name') }}</label>
					<input type="text" name="name" class="dr-mp-input" value="{{ trim((string) session()->get('first_name', '') . ' ' . (string) session()->get('last_name', '')) }}" required>
				</div>
				<div style="display: flex; flex-direction: column; gap: 4px;">
					<label style="margin: 0; font-size: 12px; font-weight: 600;">{{ __('solutions_service.solutions.detail_form_email') }}</label>
					<input type="email" name="email" class="dr-mp-input" value="{{ session()->get('email', '') }}" required>
				</div>
				<div style="display: flex; flex-direction: column; gap: 4px;">
					<label style="margin: 0; font-size: 12px; font-weight: 600;">{{ __('solutions_service.solutions.detail_form_phone') }} *</label>
					<input type="text" name="phone" class="dr-mp-input" value="{{ session()->get('phone', '') }}" required>
				</div>
				<div style="display: flex; flex-direction: column; gap: 4px;">
					<label style="margin: 0; font-size: 12px; font-weight: 600;">{{ __('solutions_service.solutions.detail_form_item') }}</label>
					<input type="text" name="solution_name" class="dr-mp-input" value="{{ $myContent['name'] }}" required>
				</div>
				<div style="display: flex; flex-direction: column; gap: 4px;">
					<label style="margin: 0; font-size: 12px; font-weight: 600;">{{ __('solutions_service.solutions.detail_form_detail') }} *</label>
					<textarea name="detail" rows="3" class="dr-mp-input" required placeholder="{{ __('solutions_service.solutions.detail_form_detail_ph') }}"></textarea>
				</div>
				@include('frontend.partials.anti_bot_fields', ['turnstileAction' => 'request_solution'])
				<button type="submit" class="dr-mp-btn-orange" style="width: 100%; padding: 11px; font-size: 14px;">{{ __('solutions_service.solutions.detail_form_submit') }}</button>
			</form>
		</section>
	@else
		<div class="dr-mp-card" style="text-align: center; padding: 24px;">
			<p style="margin: 0 0 10px; font-size: 14px; font-weight: 600;">{{ __('solutions_service.solutions.detail_mp_not_found') }}</p>
			<a href="/solutions" class="dr-mp-btn-emerald">{{ __('solutions_service.solutions.detail_mp_back') }}</a>
		</div>
	@endif
@endsection