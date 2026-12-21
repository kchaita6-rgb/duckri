{{-- หน้าชำระเงินและยืนยันคำสั่งซื้อ (Checkout) — กรอกข้อมูลที่อยู่จัดส่ง/ออกใบกำกับภาษี และส่งคำสั่งซื้อไปที่ confirm_order --}}
@extends('frontend.layouts.default')
@section('content')

{{-- ส่วน Hero Banner และ Breadcrumb --}}
<div class="hero-wrap hero-bread" style="background-image: url('/frontend/images//bg_6.jpg');">
	<div class="container">
		<div class="row no-gutters slider-text align-items-center justify-content-center">
			<div class="col-md-9 ftco-animate text-center">
				<p class="breadcrumbs"><span class="mr-2"><a href="#">{{ __('commerce.checkout.breadcrumb') }}</a></span></p>
				<h1 class="mb-0 bread">{{ __('commerce.checkout.hero_title') }}</h1>
			</div>
		</div>
	</div>
</div>

{{-- ฟอร์มข้อมูลที่อยู่จัดส่ง/ออกใบกำกับภาษีและปุ่มยืนยันคำสั่งซื้อ --}}
<section class="ftco-section pt-4">



	<form action="confirm_order" class="billing-form" method="post">
	@csrf
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-xl-8 ftco-animate">
			@if("" != session()->get('error'))
                <div class="alert alert-danger alert-dismissable" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h5 class="alert-heading font-w300 my-2"><i class="fa-solid fa-triangle-exclamation"></i> {{ __('frontend.common.warning') }}</h5>
                    <p class="mb-0">{!! session()->get('error') !!}</p>
                </div>
                @endif
					<h3 class="mb-4 billing-heading">{{ __('commerce.checkout.billing_heading') }}</h3>
					<div class="row align-items-end">
				
						<div class="col-md-6">
                                <div class="form-group">
                                    <label for="firstname">{{ __('commerce.checkout.first_name') }}</label>
                                    <input type="text"  name="first_name" max="64" value="{{ $address['first_name']??'' }}" class="form-control" placeholder="" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="lastname">{{ __('commerce.checkout.last_name') }}</label>
                                    <input type="text"  name="last_name"  max="64" value="{{ $address['last_name']??'' }}" class="form-control" placeholder="" required>
                                </div>
                            </div>
                            <div class="w-100"></div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="streetaddress">{{ __('commerce.checkout.street_address') }}</label>
                                    <input type="text" name="address1"  class="form-control" value="{{ $address['address1']??'' }}" placeholder="{{ __('commerce.checkout.street_placeholder') }}" required>
                                </div>
                            </div>
                            <div class="w-100"></div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="towncity">{{ __('commerce.checkout.town_city') }}</label>
                                    <input type="text" name="address2"  class="form-control" value="{{ $address['address2']??'' }}" placeholder="{{ __('commerce.checkout.town_placeholder') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="postcodezip">{{ __('commerce.checkout.postcode') }}</label>
                                    <input type="text" name="postcode"  class="form-control" value="{{ $address['postcode']??'' }}" placeholder="{{ __('commerce.checkout.postcode') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="streetaddress">{{ __('commerce.checkout.province') }}</label>
                                    <input type="text" name="address3"  class="form-control" value="{{ $address['address3']??'' }}" placeholder="{{ __('commerce.checkout.province') }}" required>
                                </div>
                            </div>
                            <!-- <div class="w-100"></div> -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone">{{ __('commerce.checkout.phone') }}</label>
                                    <input type="text" name="phone"  class="form-control" max="15" value="{{ $address['phone']??'' }}" placeholder="" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="emailaddress">{{ __('commerce.checkout.email') }}</label>
									@if(!$isLogin)
										<input type="text" name="email" value="{{ $email??'' }}" class="form-control" placeholder="" required>
									@else
										@if(!empty($email))
											<input type="text" name="email" value="{{ $email }}" class="form-control" placeholder="" readonly required>
										@else
											<input type="text" name="email" value="" class="form-control" placeholder="" required>
										@endif
									@endif
                                </div>
                            </div>
							@if(!$isLogin)
							<div class="col-md-6">
                                <div class="form-group">
                                    <label for="firstname">{{ __('commerce.checkout.password') }}</label>
                                    <input type="password" name="password" class="form-control" placeholder="" required>
                                </div>
                            </div>
							@endif
						<div class="w-100"></div>
						<div class="col-md-12">
							<div class="form-group mt-4">
								<div class="radio">
									@if(!$isLogin)
										<label class="mr-3"><input type="radio" name="create_new_account" checked> {{ __('commerce.checkout.create_account') }}</label>
									@endif
									<!-- <label><input type="radio" name="optradio"> Ship to different address / ส่งด้วยที่อยู่ที่แตกต่างกัน</label> -->
								</div>
							</div>
						</div>
					</div>
			



				<div class="row mt-5 pt-3 d-flex">
					<div class="col-md-6 d-flex">
						<div class="cart-detail cart-total bg-light p-3 p-md-4">
							<h3 class="billing-heading mb-4">{{ __('commerce.checkout.cart_total') }}</h3>
							<p class="d-flex">
								<span>{{ __('commerce.checkout.subtotal') }}</span>
								<span>{{  number_format($subtotal,2)  }}</span>
							</p>
							<p class="d-flex">
								<span>{{ __('commerce.checkout.delivery') }}</span>
								<span>0.00</span>
							</p>
							<!-- <p class="d-flex">
							<span>Discount</span>
							<span>$3.00</span>
						</p> -->
							<hr>
							<p class="d-flex">
								<span>{{ __('commerce.checkout.vat') }}</span>
								<span>{{  number_format($subtotal * 0.07,2)  }}</span>
							</p>
							<hr>
							<p class="d-flex total-price">
								<span>{{ __('commerce.checkout.total') }}</span>
								<span>{{  number_format($subtotal * 1.07,2)  }}</span>
							</p>
						</div>
					</div>
					<div class="col-md-6">
						<div class="cart-detail bg-light p-3 p-md-4">
							<h3 class="billing-heading mb-4">{{ __('commerce.checkout.payment_method') }}</h3>
							<div class="form-group">
								<div class="col-md-12">
									<div class="radio">
										<label><input type="radio" name="optradio" class="mr-2" checked required> {{ __('commerce.checkout.bank_transfer') }}</label>
									</div>
								</div>
							</div>
							<!-- <div class="form-group">
										<div class="col-md-12">
											<div class="radio">
											   <label><input type="radio" name="optradio" class="mr-2"> Check Payment</label>
											</div>
										</div>
									</div>
									<div class="form-group">
										<div class="col-md-12">
											<div class="radio">
											   <label><input type="radio" name="optradio" class="mr-2"> Paypal</label>
											</div>
										</div>
									</div> -->
							<!-- <div class="form-group">
										<div class="col-md-12">
											<div class="checkbox">
											   <label><input type="checkbox" value="" class="mr-2"> I have read and accept the terms and conditions</label>
											</div>
										</div>
									</div> -->
							<!-- <p><a href="/order_detail" class="btn btn-primary py-3 px-4">ยืนยันการสั่งซื้อ</a></p> -->
							<p><button type="submit" class="btn btn-primary py-3 px-4">{{ __('commerce.checkout.confirm_order') }}</button></p>
						</div>
					</div>
				</div>
			</div> <!-- .col-md-8 -->
		</div>
	</div>
	</form><!-- END -->
</section> <!-- .section -->


@endsection