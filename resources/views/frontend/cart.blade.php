{{-- หน้าตะกร้าสินค้า (Shopping Cart) — แสดงรายการสินค้าในตะกร้า ปรับจำนวน ลบรายการ และส่งไปขั้นตอนขอใบเสนอราคา/สั่งซื้อ (รองรับ Desktop และ Mobile Portrait) --}}
@extends('frontend.layouts.default') 
@section('content')

{{-- ส่วน Hero Banner และ Breadcrumb --}}
<div class="hero-wrap hero-bread" style="background-image: url('/frontend/img/bg_title.webp');">
      <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center">
          <div class="col-md-9 ftco-animate text-center">
          	<p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/') }}">{{ __('frontend.nav.home') }}</a></span> <span>{{ __('commerce.cart.breadcrumb_current') }}</span></p>
            <h1 class="mb-0 bread">{{ __('commerce.cart.hero_title') }}</h1>
          </div>
        </div>
      </div>
    </div>

    {{-- ส่วนตารางตะกร้าสินค้าและการปรับจำนวน/ส่งฟอร์ม (Desktop) --}}
    <section class="ftco-section ftco-cart pt-4">
			<div class="container">
			<nav aria-label="breadcrumb">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="{{ url('/') }}">{{ __('frontend.nav.home') }}</a></li>
				<li class="breadcrumb-item active" aria-current="page">{{ __('commerce.cart.breadcrumb_current') }}</li>
			</ol>
		</nav>
		<?php $subtotal = 0; $hasNoPrice = false; $hasPriced = false; ?>
		@if(isset($product) && count($product) > 0)
				<div class="row">
    			<div class="col-md-12 ftco-animate">
    				<div class="cart-list">
	    				<table class="table dr-cart-table">
						    <thead class="thead-primary">
						      <tr class="text-center">
						        <th>&nbsp;</th>
						        <th>&nbsp;</th>
						        <th>{{ __('commerce.cart.th_product') }}</th>
						        <th>{{ __('commerce.cart.th_price') }}</th>
						        <th>{{ __('commerce.cart.th_qty') }}</th>
						        <th>{{ __('commerce.cart.th_total') }}</th>
						      </tr>
						    </thead>
						    <tbody>
								<form action="/processCart" method="post" id="processCart">
									@csrf
									@foreach($product as $item)
										<?php $isNoPriceItem = !isset($item->sale_price) || $item->sale_price <= 0; ?>
										@if($isNoPriceItem)
											<?php $hasNoPrice = true; ?>
										@else
											<?php $hasPriced = true; ?>
										@endif
										<tr class="text-center">
											<td class="product-remove">
												<a href="/removeToCart/{{ $item->id }}"><span class="ion-ios-close"></span></a>
											</td>
											<td class="image-prod"><div class="img" style="background-image:url(/backend/img/products/product_{{ $item->id }}/product_image_{{ $item->id }}/{{ $item->img }});"></div></td>
											<td class="product-name">
												<h3><a href="/product/{{ $item->id }}">{{ dr_t_field($item, 'name') }}</a></h3>
												<p>{{ dr_t_field($item, 'about') }}</p>
											</td>
											<td class="price" name="price" data-price="{{ $isNoPriceItem ? 0 : $item->sale_price }}">
												@if($isNoPriceItem)
													<span class="badge px-2 py-1" style="background-color:#fff3e0; color:#c2410c; border:1px solid #fed7aa; font-weight:600;">{{ __('commerce.cart.quote_price_badge') }}</span>
												@else
													{{ number_format($item->sale_price,2) }}
												@endif
											</td>
											<td class="quantity">
												<div class="input-group mb-3">
												<input type="hidden" name="id[]" value="{{ $item->id }}">
												<input type="number" name="amount[]" onkeyup="updatePrice('{{ $item->id }}','{{ $isNoPriceItem ? 0 : $item->sale_price }}',this.value)" onchange="updatePrice('{{ $item->id }}','{{ $isNoPriceItem ? 0 : $item->sale_price }}',this.value)" class="quantity form-control input-number" value="{{ $cart[$item->id]['amount'] ?? 1 }}" min="1" max="100">
											</div>
										</td>
											<td class="total" id="total_{{ $item->id }}">
												@if($isNoPriceItem)
													<span class="text-muted">{{ __('commerce.cart.pending_quote') }}</span>
												@else
													{{ number_format($item->sale_price * ($cart[$item->id]['amount'] ?? 1),2) }}
												@endif
											</td>
											<?php if(!$isNoPriceItem) { $subtotal += $item->sale_price * ($cart[$item->id]['amount'] ?? 1); } ?>
										</tr>
									@endforeach
								</form>
						    </tbody>
						  </table>
					  </div>
    			</div>
    		</div>
    		<div class="row justify-content-center">
    			<div class="col col-lg-5 col-md-6 mt-5 cart-wrap ftco-animate">
    				<div class="cart-total mb-3">
    					<h3>{{ __('commerce.cart.totals_heading') }}</h3>
    					@if($hasPriced)
    					<p class="d-flex">
    						<span>{{ __('commerce.cart.subtotal') }}</span>
    						<span id="subtotal">{{  number_format($subtotal,2)  }}</span>
    					</p>
    					<hr>
						<p class="d-flex">
    						<span>{{ __('commerce.cart.vat') }}</span>
    						<span id="vat">{{  number_format($subtotal * 0.07,2)  }}</span>
    					</p>
						<hr>
    					<p class="d-flex total-price">
    						<span>{{ __('commerce.cart.total') }}</span>
    						<span id="total">{{  number_format($subtotal * 1.07,2)  }}</span>
    					</p>
    					@endif
    					@if($hasNoPrice)
    					<p class="mb-0 text-muted" style="font-size: 0.92rem;">
    						<i class="ion-ios-information-circle-outline mr-1"></i>
    						{{ __('commerce.cart.has_noprint_note') }}
    					</p>
    					@endif
    				</div>
    				@if($hasNoPrice)
    					<p class="text-center mb-2">
    						<a href="/request-quote" class="btn py-3 px-4 w-100" style="background-color:#ffa45c; color:#fff; font-weight:600; border-radius:4px;">
    							<i class="ion-ios-paper mr-2"></i>{{ __('commerce.cart.request_quote_btn') }}
    						</a>
    					</p>
    				@endif
    				@if($hasPriced)
    					<p class="text-center"><a href="javascript:;" onclick="submit()" class="btn btn-primary py-3 px-4 w-100">{{ __('commerce.cart.checkout_btn') }}</a></p>
    				@endif
    			</div>
    		</div>
		@else
			<div class="row">
				<div class="col-md-12 text-center py-5">
					<span class="ion-ios-cart" style="font-size: 70px; color: #ced4da;"></span>
					<h3 class="mt-3 font-weight-bold">{{ __('commerce.cart.empty_title') }}</h3>
					<p class="text-muted">{{ __('commerce.cart.empty_desc') }}</p>
					<p class="mt-4"><a href="/products" class="btn btn-primary py-3 px-5">{{ __('commerce.cart.shop_btn') }}</a></p>
				</div>
			</div>
		@endif
			</div>
		</section>
{{-- สคริปต์คำนวณยอดและอัปเดตจำนวนสินค้าในตะกร้า (Desktop) --}}
<script>
	const options = {
		style: 'decimal',  // Other options: 'currency', 'percent', etc.
		minimumFractionDigits: 2,
		maximumFractionDigits: 2,
	};

	function submit(){
		$("#processCart").submit();
	}
	 function updatePrice(id, price, amount){
		if(Number(price) > 0 && amount > 0){
			let number = price*amount;
			$("#total_"+id).html(number.toLocaleString('en-US', options));
		}
		let subtotal = 0;
		var value_price = $("[name='price']");
		var value_amount = $("[name='amount[]']");
		for (let i = 0; i < value_price.length; i++) {
			let p = Number($(value_price[i]).attr('data-price')) || 0;
			let a = Number($(value_amount[i]).val()) || 0;
			subtotal += p * a;
		}
		
		$("#subtotal").html(subtotal.toLocaleString('en-US', options));
		$("#vat").html((subtotal * 0.07).toLocaleString('en-US', options));
		$("#total").html((subtotal * 1.07).toLocaleString('en-US', options));
		
    }
 </script>
@endsection

{{-- เลย์เอาต์เฉพาะมุมมอง Mobile Portrait (ตะกร้าสินค้า) --}}
@section('mobile_portrait_content')
	@php
		$mpCartProducts = $product ?? collect();
		$mpSubtotal = 0;
		$mpHasNoPrice = false;
		$mpHasPriced = false;
	@endphp

	<section class="dr-mp-navy-card" style="display: flex; flex-direction: column; gap: 6px;">
		<div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
			<span class="dr-mp-badge-emerald">{{ __('commerce.cart.mp_kicker') }}</span>
			<span class="dr-mp-tabular" style="font-size: 11.5px; color: #7bda93; font-weight: 600;">{{ __('commerce.cart.mp_items_count', ['count' => count($mpCartProducts)]) }}</span>
		</div>
		<h1 style="margin: 0; font-size: 21px; font-weight: 700; color: #ffffff;">{{ __('commerce.cart.hero_title') }}</h1>
		<p style="margin: 0; font-size: 12px; color: #eff1f0;">{{ __('commerce.cart.mp_subtitle') }}</p>
	</section>

	@if(count($mpCartProducts) > 0)
		<form action="/processCart" method="post" id="drMpCartForm" style="display: flex; flex-direction: column; gap: 10px;">
			@csrf
			@foreach($mpCartProducts as $cItem)
				@php
					$cName = dr_t_field($cItem, 'name');
					$cQty = max(1, (int) ($cart[$cItem->id]['amount'] ?? 1));
					$cNoPrice = !isset($cItem->sale_price) || $cItem->sale_price <= 0;
					if ($cNoPrice) {
						$mpHasNoPrice = true;
					} else {
						$mpHasPriced = true;
						$mpSubtotal += $cItem->sale_price * $cQty;
					}
				@endphp
				<article class="dr-mp-card" style="padding: 12px; display: flex; flex-direction: column; gap: 10px;">
					<div style="display: flex; align-items: flex-start; gap: 10px;">
						<img src="/backend/img/products/product_{{ $cItem->id }}/product_image_{{ $cItem->id }}/{{ $cItem->img }}" alt="{{ $cName }}" onerror="this.onerror=null; this.src='/frontend/img/p12.png';" style="width: 64px; height: 56px; border-radius: 8px; object-fit: contain; background: #f2f4f3; padding: 4px; flex-shrink: 0;">
						<div style="flex: 1; min-width: 0; display: flex; flex-direction: column; gap: 2px;">
							<a href="/product/{{ $cItem->id }}" style="font-size: 14px; font-weight: 700; color: #191c1c; text-decoration: none; line-height: 1.3;">{{ $cName }}</a>
							<span style="font-size: 11.5px; color: #3f493f;">
								@if($cNoPrice)
									{{ __('commerce.cart.quote_price_badge') }}
								@else
									{{ __('commerce.cart.mp_per_unit', ['price' => number_format($cItem->sale_price, 2)]) }}
								@endif
							</span>
						</div>
						<a href="/removeToCart/{{ $cItem->id }}" aria-label="{{ __('commerce.cart.mp_remove_aria', ['name' => $cName]) }}" style="width: 32px; height: 32px; border-radius: 9999px; background: #f2f4f3; color: #ba1a1a; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; flex-shrink: 0;">
							<span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">delete</span>
						</a>
					</div>

					<div style="display: flex; align-items: center; justify-content: space-between; border-top: 1px solid #eceeed; padding-top: 8px;">
						<div class="dr-mp-qty-stepper">
							<input type="hidden" name="id[]" value="{{ $cItem->id }}">
							<button type="button" class="dr-mp-qty-btn" onclick="drMpStepCartRow(this, -1)">-</button>
							<input type="number" name="amount[]" value="{{ $cQty }}" min="1" max="100" data-price="{{ $cNoPrice ? 0 : $cItem->sale_price }}" class="dr-mp-cart-qty-input dr-mp-tabular" oninput="drMpRecalcCart()" style="width: 48px; height: 32px; text-align: center; border: 1px solid #becabc; border-radius: 8px; font-size: 13.5px; font-weight: 700;">
							<button type="button" class="dr-mp-qty-btn" onclick="drMpStepCartRow(this, 1)">+</button>
						</div>
						<span class="dr-mp-cart-row-total dr-mp-tabular" style="font-size: 14px; font-weight: 700; color: #005f2e;">
							{{ $cNoPrice ? __('commerce.cart.pending_quote') : number_format($cItem->sale_price * $cQty, 2) . ' ' . __('frontend.common.thb') }}
						</span>
					</div>
				</article>
			@endforeach

			<section class="dr-mp-card" style="display: flex; flex-direction: column; gap: 8px;">
				<h2 style="margin: 0; font-size: 16px; font-weight: 700; color: #191c1c;">{{ __('commerce.cart.totals_heading') }}</h2>
				@if($mpHasPriced)
					<div class="dr-mp-kv-list">
						<div>
							<span style="color: #3f493f;">{{ __('commerce.cart.subtotal') }}</span>
							<span id="drMpCartSubtotal" class="dr-mp-tabular" style="font-weight: 600;">{{ number_format($mpSubtotal, 2) }} {{ __('frontend.common.thb') }}</span>
						</div>
						<div>
							<span style="color: #3f493f;">{{ __('commerce.cart.vat') }}</span>
							<span id="drMpCartVat" class="dr-mp-tabular" style="font-weight: 600;">{{ number_format($mpSubtotal * 0.07, 2) }} {{ __('frontend.common.thb') }}</span>
						</div>
						<div>
							<span style="font-weight: 700; color: #191c1c;">{{ __('commerce.cart.total') }}</span>
							<span id="drMpCartTotal" class="dr-mp-tabular" style="font-size: 16px; font-weight: 700; color: #005f2e;">{{ number_format($mpSubtotal * 1.07, 2) }} {{ __('frontend.common.thb') }}</span>
						</div>
					</div>
				@endif
				@if($mpHasNoPrice)
					<p style="margin: 0; font-size: 12px; color: #3f493f;">{{ __('commerce.cart.has_noprint_note') }}</p>
					<a href="/request-quote" class="dr-mp-btn-orange" style="width: 100%; padding: 11px; font-size: 14px;">
						<span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">request_quote</span>
						<span>{{ __('commerce.cart.request_quote_btn') }}</span>
					</a>
				@endif
				@if($mpHasPriced)
					<button type="submit" class="dr-mp-btn-emerald" style="width: 100%; padding: 11px; font-size: 14px;">
						<span>{{ __('commerce.cart.checkout_btn') }}</span>
						<span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">arrow_forward</span>
					</button>
				@endif
			</section>
		</form>

		<script>
			var drCartThb = @json(__('frontend.common.thb'));
			function drMpStepCartRow(btn, delta) {
				var input = btn.parentElement.querySelector('.dr-mp-cart-qty-input');
				if (!input) return;
				var next = Math.max(1, (parseInt(input.value, 10) || 1) + delta);
				input.value = next;
				drMpRecalcCart();
			}
			function drMpRecalcCart() {
				var inputs = document.querySelectorAll('.dr-mp-cart-qty-input');
				var sub = 0;
				inputs.forEach(function (inp) {
					var p = parseFloat(inp.getAttribute('data-price')) || 0;
					var a = Math.max(1, parseInt(inp.value, 10) || 1);
					var rowEl = inp.closest('article').querySelector('.dr-mp-cart-row-total');
					if (p > 0) {
						var line = p * a;
						sub += line;
						if (rowEl) rowEl.textContent = line.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' ' + drCartThb;
					}
				});
				var fmt = function (n) { return n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' ' + drCartThb; };
				var sEl = document.getElementById('drMpCartSubtotal');
				var vEl = document.getElementById('drMpCartVat');
				var tEl = document.getElementById('drMpCartTotal');
				if (sEl) sEl.textContent = fmt(sub);
				if (vEl) vEl.textContent = fmt(sub * 0.07);
				if (tEl) tEl.textContent = fmt(sub * 1.07);
			}
		</script>
	@else
		<div class="dr-mp-card" style="text-align: center; padding: 28px 16px; display: flex; flex-direction: column; align-items: center; gap: 10px;">
			<span class="material-symbols-outlined" style="font-size: 48px; color: #becabc;" aria-hidden="true">shopping_cart</span>
			<h2 style="margin: 0; font-size: 16px; font-weight: 700; color: #191c1c;">{{ __('commerce.cart.empty_title') }}</h2>
			<p style="margin: 0; font-size: 12.5px; color: #3f493f;">{{ __('commerce.cart.empty_mp_desc') }}</p>
			<a href="/products" class="dr-mp-btn-orange" style="padding: 10px 20px;">{{ __('commerce.cart.shop_btn') }}</a>
		</div>
	@endif
@endsection