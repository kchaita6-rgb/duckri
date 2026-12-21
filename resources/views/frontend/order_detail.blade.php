{{-- หน้ารายละเอียดคำสั่งซื้อ (Order Detail) — แสดงรายการสินค้า ที่อยู่ สถานะออเดอร์ (0=ใหม่ ถึง 4=ยกเลิก) และฟอร์มอัปโหลดสลิปโอนเงิน พร้อม Modal ดูรูป --}}
@extends('frontend.layouts.default') 
@section('content')

<style>
	.order-list td{
		padding-top: 0px !important;
    	padding-bottom: 0px !important;
	}
	

	
/*Icon progressbar*/
#progressbar {
    margin-bottom: 30px;
    overflow: hidden;
    color: #455A64;
    padding-left: 0px;
    margin-top: 30px;
} 

#progressbar li {
    list-style-type: none;
    font-size: 13px;
    width: 33.33%;
    float: left;
    position: relative;
    font-weight: 400;
}

#progressbar .step0:before {
    font-family: FontAwesome;
    content: "\f10c";
    color: #fff;
}

#progressbar li:before {
    width: 40px;
    height: 40px;
    line-height: 45px;
    display: block;
    font-size: 20px;
    background: #C5CAE9;
    border-radius: 50%;
    margin: auto;
    padding: 0px;
}

/*ProgressBar connectors*/
#progressbar li:after {
    content: '';
    width: 100%;
    height: 12px;
    background: #C5CAE9;
    position: absolute;
    left: 0;
    top: 16px;
    z-index: -1;
}

#progressbar li:last-child:after {
    border-top-right-radius: 10px;
    border-bottom-right-radius: 10px;
    position: absolute;
    left: -50%;
}

#progressbar li:nth-child(2):after, #progressbar li:nth-child(3):after {
    left: -50%;
}

#progressbar li:first-child:after {
    border-top-left-radius: 10px;
    border-bottom-left-radius: 10px;
    position: absolute;
    left: 50%;
}

#progressbar li:last-child:after {
    border-top-right-radius: 10px;
    border-bottom-right-radius: 10px;
}

#progressbar li:first-child:after {
    border-top-left-radius: 10px;
    border-bottom-left-radius: 10px;
}

/*Color number of the step and the connector before it*/
#progressbar li.active:before, #progressbar li.active:after {
    background: #26b466;
}

#progressbar li.active:before {
    font-family: FontAwesome;
    content: "\f00c";
}

.icon {
    width: 60px;
    height: 60px;
    margin-right: 15px;
}

.icon-content { 
    padding-bottom: 20px;
}

@media screen and (max-width: 992px) {
    .icon-content {
        width: 50%;
    }
}

.ftco-animate img{
	width: 46px;
	height: auto;
}
.ftco-animate p{
	font-size: 0.8em;
}
.btn-save{
	padding: 4px 25px !important;
}
.bg-hl{
	border-radius: 5px;
    background: #d1d1d154;
}
</style>
<div class="hero-wrap hero-bread" style="background-image: url('/frontend/img/bg_title.webp');">
      <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center">
          <div class="col-md-9 ftco-animate text-center">
          	<p class="breadcrumbs"><span class="mr-2">{{ __('commerce.order_detail.breadcrumb_order') }}</span> <span>ORDER #{{ $purchase_order->id }}</span></p>
            <h1 class="mb-0 bread">{{ __('commerce.order_detail.hero_title') }}</h1>
          </div>
        </div>
      </div>
    </div>

    <section class="ftco-section ftco-cart pt-4">
			<div class="container">
			<nav aria-label="breadcrumb">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="/">{{ __('frontend.common.home') }}</a></li>
				<li class="breadcrumb-item"><a href="/purchase_history">{{ __('commerce.portal.tab_history') }}</a></li>
				<li class="breadcrumb-item active" aria-current="page">{{ __('commerce.order_detail.breadcrumb_order') }}</li>
			</ol>
		</nav>

		
		<div class="row d-flex justify-content-between px-3 top">
            <div class="d-flex flex-column">
                <h5>{{ __('commerce.order_detail.order_number') }} <span class="text-primary font-weight-bold">{{ $purchase_order->order_number ?: ('PO-' . str_pad((string)$purchase_order->id, 5, '0', STR_PAD_LEFT)) }}</span></h5>
                @if(!empty($purchase_order->tracking_number))
                    <p class="mb-1"><strong>{{ __('commerce.order_detail.tracking_number') }}</strong> <span class="text-success font-weight-bold">{{ $purchase_order->tracking_number }}</span></p>
                @endif
                @if(!empty($purchase_order->admin_note))
                    <p class="mb-1"><strong>{{ __('commerce.order_detail.admin_note') }}</strong> {{ $purchase_order->admin_note }}</p>
                @endif
                @if(!empty($linked_project))
                    <p class="mb-1"><strong>{{ __('commerce.order_detail.linked_project') }}</strong> {{ $linked_project['name'] }} — <span class="badge badge-success">{{ $linked_project['status_label'] }} ({{ $linked_project['progress'] }}%)</span></p>
                @endif
            </div>
        </div>

		<div class="row justify-content-center">
		<div class="col-12">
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
				</div>
    			<div class="col col-lg-5 col-md-6 mt-5 cart-wrap ftco-animate">
				

    				<div class="cart-total mb-3">
    					<h3>{{ __('commerce.checkout.cart_total') }}</h3>
    					<p class="d-flex">
    						<span>{{ __('commerce.checkout.subtotal') }}</span>
    						<span>{{ number_format($purchase_order->sub_total,2)  }}</span>
    					</p>
    					<!-- <p class="d-flex">
    						<span>Delivery</span>
    						<span>$0.00</span>
    					</p> -->
    					<!-- <p class="d-flex">
    						<span>Discount</span>
    						<span>$3.00</span>
    					</p> -->
    					<hr>
						<p class="d-flex">
    						<span>{{ __('commerce.checkout.vat') }}</span>
    						<span>{{ number_format($purchase_order->vat,2)  }}</span>
    					</p>
						<hr>
    					<p class="d-flex total-price">
    						<span>{{ __('commerce.checkout.total') }}</span>
    						<span>{{ number_format($purchase_order->total_cost,2)  }}</span>
    					</p>
    				</div>
    			</div>
    		</div>

		<h4 class="pt-4">{{ __('commerce.order_detail.upload_slip_heading') }}</h4>
		<div class="row p-3 bg-hl">
			<div class=" col-sm-12 col-md-6 text-center p-1">
				<img class="p-3" style="width:100%; max-width:300px;" src="/frontend/img/qrcode.png" alt="Payment QR Code">
				<p class="m-0 f1_color">{{ __('commerce.order_detail.bank_account_name') }} xxxxxxxxxxxxxx </p>
				<p  class="m-0 f1_color">{{ __('commerce.order_detail.bank_account_no') }}  xxxxxxxxxxxxxx </p>
				<p  class="f1_color">{{ __('commerce.order_detail.bank_name') }}  xxxxxxxxxxxxxx </p>
				

			</div>

			<div class="col-sm-12 col-md-6 text-center p-1">
				<img class="p-3" style="width:100%; max-width:300px;" data-toggle="modal" data-target="#image_model_1" src="/imgs/pay_slip/{{ $purchase_order->img_pay_slip }}" alt="Payment Slip">
				@if($purchase_order->status != 4)
				<!-- upload_pay_slip -->
					<form action="/upload_pay_slip" class="biling-form" method="post" enctype="multipart/form-data">
					@csrf
					<input class="form-control" type="file" name="file" required>
					<input class="form-control" type="hidden" value="{{ $purchase_order->id }}" name="id">
					<button type="submit" class="btn btn-primary btn-save mt-2">{{ __('frontend.common.save') }}</button>
					</form>
				@endif
			</div>
		</div>

		<div class="modal fade" id="image_model_1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <!-- <h4 class="modal-title">ROBOT/COBOT STAND </h4> -->
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <img id="modal_img" src="/imgs/pay_slip/{{ $purchase_order->img_pay_slip }}" class="img-fluid  product-image" >
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
                <!-- ./col -->
            </div>
            <div class="modal-footer justify-content-between text-right">
                <div></div>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

		
		<h4 class="pt-4">{{ __('commerce.order_detail.shipping_address') }}</h4>
		<div class="row p-3 bg-hl">

                  <div class="col-md-6 col-12">
                    <!-- address -->
                
                    <p>
						{{ $purchase_order->first_name }} {{ $purchase_order->last_name }} <br>
						{{ $purchase_order->address1 }} <br>
						{{ $purchase_order->address2 }} <br>
						{{ $purchase_order->address3 }} {{ $purchase_order->postcode }} <br>
                    </p>
                    <!-- <p class="mb-0">Phone: 12309876534</p>
					<p class="mb-0">Email: customer@email.com</p> -->
                  </div>
                  <div class="col-md-6 col-12">
				  <p class="mb-0">{{ __('commerce.checkout.phone') }}: {{ $purchase_order->phone }}</p>
					<p class="mb-0">{{ __('commerce.checkout.email') }}: {{ $purchase_order->email }}</p>
                    <!-- <h4 class="mb-3">Payment Method</h4>
                    <img src="../../../assets/images/creditcard/visa.svg" alt="" class="mb-2">
                    <p class="mb-0 text-dark">
                      Ending with 1243
                    </p>
                    <p class="mb-0">Expires 21/23</p> -->
                  </div>
                </div>


		<h4 class="pt-4">{{ __('commerce.order_detail.shipping_status') }} <span></span></h4>
        <div class="row d-flex justify-content-center bg-hl">
            <div class="col-12">
			@if($purchase_order->status == 4)
			<h2 class="text-center p-3 text-danger">{{ __('commerce.order_detail.cancelled') }}</h2>
			@endif
            <ul id="progressbar" class="text-center">
				<!-- (0=ออเดอร์ใหม่,1=ชำระเงินเสร็จสิ้น,2=เตรียมสินค้า,3=จัดส่งแล้ว,4=ยกเลิก) -->
	
				<li class="{{ ($purchase_order->status >= 1 && $purchase_order->status < 4 ) ? 'active':'' }} step0"></li>
				<li class="{{ ($purchase_order->status >= 2 && $purchase_order->status < 4) ? 'active':'' }} step0"></li>
				<li class="{{ ($purchase_order->status >= 3 && $purchase_order->status < 4) ? 'active':'' }} step0"></li>
            </ul>
            </div>
			<div class="col-12">
			<div class="row justify-content-between top px-1">
				
				<div class="col-4  col-md-4 ftco-animate text-center">
					<img class="icon m-0" src="/frontend/img/step1.png">
					<div class="d-flex flex-column">
						<p class="font-weight-bold">{{ __('commerce.order_detail.step1_title') }}<br>{{ __('commerce.order_detail.step1_sub') }}</p>
					</div>
				</div>

				<div class="col-4  col-md-4 ftco-animate text-center">
					<img class="icon  m-0" src="/frontend/img/step2.png">
					<div class="d-flex flex-column">
						<p class="font-weight-bold">{{ __('commerce.order_detail.step2_title') }}<br>{{ __('commerce.order_detail.step2_sub') }}</p>
					</div>
				</div>

				<div class=" col-4 col-md-4 ftco-animate text-center">
					<img class="icon  m-0" src="/frontend/img/step3.png">
					<div class="d-flex flex-column">
						<p class="font-weight-bold">{{ __('commerce.order_detail.step3_title') }}<br>{{ __('commerce.order_detail.step3_sub') }}</p>
					</div>
				</div>

			</div>
			</div>
        </div>

		<h4 class="pt-4">{{ __('commerce.order_detail.shipping_order') }}</h4>
				<div class="row">
    			<div class="col-md-12 ftco-animate">
    				<div class="cart-list">
	    				<table class="table">
						    <thead class="thead-primary">
						      <tr class="text-center">
						        <th>img</th>
						        <th>{{ __('commerce.cart.th_product') }}</th>
						        <th>{{ __('commerce.cart.th_price') }}</th>
						        <th>{{ __('commerce.cart.th_qty') }}</th>
						        <th>{{ __('commerce.cart.th_total') }}</th>
						      </tr>
						    </thead>
						    <tbody>
							@foreach($product as $item)
								<tr class="text-center">
									<td class="image-prod"><div class="img" style="background-image:url(/backend/img/products/product_{{ $item->id }}/product_image_{{ $item->id }}/{{ $item->img }});"></div></td>
									<td class="product-name">
										<h3>{{ dr_t_field($item, 'name') }}</h3>
										<p>{{ dr_t_field($item, 'about') }}</p>
									</td>
									<td class="price" name="price">{{ number_format($item->sale_price,2) }}</td>
									<td class="quantity">
										<div class="input-group mb-3">
										<input type="text" class="quantity form-control input-number" value="{{ $cart[$item->id]['amount'] }}" min="1" max="100" disabled>
									</div>
								</td>
			
									<td class="total" id="total_{{ $item->id }}">{{ number_format($item->sale_price * $cart[$item->id]['amount'],2) }}</td>
								</tr>
							@endforeach

						    </tbody>
						  </table>
					  </div>
    			</div>
    		</div>
    	
			</div>
		</section>

@endsection

@section('mp_custom_header')
	@include('frontend.partials.mobile_portrait_portal_header')
@endsection

@section('mobile_portrait_content')
	@if(!empty($purchase_order))
		@php
			$odSt = (int) ($purchase_order->status ?? 0);
			$odStep = $odSt === 4 ? 1 : min(4, $odSt + 1);
			$odStatusLabel = __('commerce.tracking.order_status.' . $odSt . '.short');
			$mpOdSteps = __('commerce.order_detail.mp_steps');
		@endphp
		<div class="dr-mp-subbar">
			<a href="/purchase_history" class="dr-mp-icon-btn" aria-label="{{ __('commerce.order_detail.mp_back_tracking') }}">
				<span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">arrow_back</span>
			</a>
			<div style="flex: 1; min-width: 0;">
				<span class="dr-mp-mono" style="font-size: 11px; font-weight: 700; color: #005f2e;">ORDER #{{ $purchase_order->id }}</span>
				<h2 style="margin: 0; font-size: 15px; font-weight: 700; color: #191c1c;">{{ __('commerce.order_detail.hero_title') }}</h2>
			</div>
			<span style="padding: 3px 10px; border-radius: 9999px; background: #dae6d8; color: #005f2e; font-size: 11px; font-weight: 700;">{{ $odStatusLabel }}</span>
		</div>

		<section class="dr-mp-card" style="padding: 14px; display: flex; flex-direction: column; gap: 10px;">
			<div style="display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 4px;">
				@foreach($mpOdSteps as $sNum => $sLabel)
					@php $isDone = ($sNum + 1) <= $odStep; @endphp
					<div style="display: flex; flex-direction: column; gap: 4px;">
						<div style="height: 6px; border-radius: 9999px; background: {{ $isDone ? '#005f2e' : '#eceeed' }};"></div>
						<span style="font-size: 10.5px; font-weight: 600; color: {{ $isDone ? '#005f2e' : '#3f493f' }};">{{ $sLabel }}</span>
					</div>
				@endforeach
			</div>

			@if(!empty($product) && count($product) > 0)
				<div class="dr-mp-card-low" style="border-radius: 10px; padding: 10px; display: flex; flex-direction: column; gap: 8px;">
					@foreach($product as $item)
						@php $qty = (int) ($cart[$item->id]['amount'] ?? 1); @endphp
						<div style="display: flex; align-items: center; justify-content: space-between; gap: 8px; border-bottom: 1px dashed #becabc; padding-bottom: 6px;">
							<div style="min-width: 0;">
								<div style="font-size: 13px; font-weight: 600; color: #191c1c;">{{ dr_t_field($item, 'name') }}</div>
								<div class="dr-mp-mono dr-mp-tabular" style="font-size: 11px; color: #3f493f;">{{ number_format((float) $item->sale_price, 2) }} x {{ $qty }}</div>
							</div>
							<span class="dr-mp-tabular" style="font-size: 13px; font-weight: 700; color: #a43d00; flex-shrink: 0;">{{ number_format((float) $item->sale_price * $qty, 2) }} {{ __('frontend.common.thb') }}</span>
						</div>
					@endforeach
				</div>
			@endif

			<div style="display: flex; align-items: center; justify-content: space-between; font-size: 14px; font-weight: 700;">
				<span>{{ __('commerce.order_detail.mp_net_total') }}</span>
				<span class="dr-mp-tabular" style="color: #005f2e;">{{ number_format((float) $purchase_order->total_cost, 2) }} {{ __('frontend.common.thb') }}</span>
			</div>
		</section>
	@else
		<div class="dr-mp-card" style="text-align: center; padding: 20px;">
			<p style="margin: 0 0 10px; font-size: 13.5px; color: #3f493f;">{{ __('commerce.order_detail.mp_not_found') }}</p>
			<a href="/purchase_history" class="dr-mp-btn-emerald">{{ __('commerce.order_detail.mp_back_tracking') }}</a>
		</div>
	@endif
@endsection