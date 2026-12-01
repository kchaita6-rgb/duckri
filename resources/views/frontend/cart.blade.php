@extends('frontend.layouts.default') 
@section('content')

<div class="hero-wrap hero-bread" style="background-image: url('/frontend/img/bg_title.webp');">
      <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center">
          <div class="col-md-9 ftco-animate text-center">
          	<p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/') }}">Home</a></span> <span>Cart</span></p>
            <h1 class="mb-0 bread">My Cart</h1>
          </div>
        </div>
      </div>
    </div>

    <section class="ftco-section ftco-cart pt-4">
			<div class="container">
			<nav aria-label="breadcrumb">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="{{ url('/') }}">หน้าแรก</a></li>
				<li class="breadcrumb-item active" aria-current="page">MY CART</li>
			</ol>
		</nav>
		<?php $subtotal = 0; ?>
		@if(isset($product) && count($product) > 0)
				<div class="row">
    			<div class="col-md-12 ftco-animate">
    				<div class="cart-list">
	    				<table class="table">
						    <thead class="thead-primary">
						      <tr class="text-center">
						        <th>&nbsp;</th>
						        <th>&nbsp;</th>
						        <th>Product</th>
						        <th>Price</th>
						        <th>Quantity</th>
						        <th>Total</th>
						      </tr>
						    </thead>
						    <tbody>
								<form action="/processCart" method="post" id="processCart">
									@csrf
									@foreach($product as $item)
										<tr class="text-center">
											<td class="product-remove">
												<a href="/removeToCart/{{ $item->id }}"><span class="ion-ios-close"></span></a>
											</td>
											<td class="image-prod"><div class="img" style="background-image:url(/backend/img/products/product_{{ $item->id }}/product_image_{{ $item->id }}/{{ $item->img }});"></div></td>
											<td class="product-name">
												<h3>{{ $item->name }}</h3>
												<p>{{ $item->about }}</p>
											</td>
											<td class="price" name="price">{{ number_format($item->sale_price,2) }}</td>
											<td class="quantity">
												<div class="input-group mb-3">
												<input type="hidden" name="id[]" value="{{ $item->id }}">
												<input type="number" name="amount[]" onkeyup="updatePrice('{{ $item->id }}','{{ $item->sale_price }}',this.value)" onchange="updatePrice('{{ $item->id }}','{{ $item->sale_price }}',this.value)" class="quantity form-control input-number" value="{{ $cart[$item->id]['amount'] ?? 1 }}" min="1" max="100">
											</div>
										</td>
											<td class="total" id="total_{{ $item->id }}">{{ number_format($item->sale_price * ($cart[$item->id]['amount'] ?? 1),2) }}</td>
											<?php $subtotal +=  $item->sale_price * ($cart[$item->id]['amount'] ?? 1); ?>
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
    					<h3>Cart Totals</h3>
    					<p class="d-flex">
    						<span>Subtotal</span>
    						<span id="subtotal">{{  number_format($subtotal,2)  }}</span>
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
    						<span>Vat</span>
    						<span id="vat">{{  number_format($subtotal * 0.07,2)  }}</span>
    					</p>
						<hr>
    					<p class="d-flex total-price">
    						<span>Total</span>
    						<span id="total">{{  number_format($subtotal * 1.07,2)  }}</span>
    					</p>
    				</div>
    				<p class="text-center"><a href="javascript:;" onclick="submit()"  class="btn btn-primary py-3 px-4">Proceed to Checkout</a></p>
    			</div>
    		</div>
		@else
			<div class="row">
				<div class="col-md-12 text-center py-5">
					<span class="ion-ios-cart" style="font-size: 70px; color: #ced4da;"></span>
					<h3 class="mt-3 font-weight-bold">ไม่มีสินค้าในตะกร้า</h3>
					<p class="text-muted">คุณยังไม่มีรายการสินค้าในตะกร้า สามารถเลือกดูสินค้าของเราได้ทันที</p>
					<p class="mt-4"><a href="/products" class="btn btn-primary py-3 px-5">เลือกซื้อสินค้า</a></p>
				</div>
			</div>
		@endif
			</div>
		</section>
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
		if(amount > 0){
			let number = price*amount;
			$("#total_"+id).html(number.toLocaleString('en-US', options));
		}
		let subtotal = 0;
		var value_price = $("[name='price']");
		var value_amount = $("[name='amount[]']");
		for (let i = 0; i < value_price.length; i++) {
			let p = Number($(value_price[i]).text().replace(/,/g, '')) || 0;
			let a = Number($(value_amount[i]).val()) || 0;
			subtotal += p * a;
		}
		
		$("#subtotal").html(subtotal.toLocaleString('en-US', options));
		$("#vat").html((subtotal * 0.07).toLocaleString('en-US', options));
		$("#total").html((subtotal * 1.07).toLocaleString('en-US', options));
		
    }
 </script>
@endsection