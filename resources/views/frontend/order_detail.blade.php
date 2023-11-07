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
          	<p class="breadcrumbs"><span class="mr-2">รายการสั่งซื้อ</span> <span>ORDER #00001</span></p>
            <h1 class="mb-0 bread">My Cart</h1>
          </div>
        </div>
      </div>
    </div>

    <section class="ftco-section ftco-cart pt-4">
			<div class="container">
			<nav aria-label="breadcrumb">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="/">หน้าแรก</a></li>
				<li class="breadcrumb-item"><a href="/purchase_history">ประวัติการสั่งซื้อ</a></li>
				<li class="breadcrumb-item active" aria-current="page">รายการสั่งซื้อ</li>
			</ol>
		</nav>

		
		<div class="row d-flex justify-content-between px-3 top">
            <div class="d-flex">
                <h5>เลขใบสั่งซื้อ <span class="text-primary font-weight-bold">#00001</span></h5>
            </div>
        </div>

		<div class="row justify-content-center">
    			<div class="col col-lg-5 col-md-6 mt-5 cart-wrap ftco-animate">
    				<div class="cart-total mb-3">
    					<h3>Cart Totals</h3>
    					<p class="d-flex">
    						<span>Subtotal</span>
    						<span>240.00 บาท</span>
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
    						<span>16.8 บาท</span>
    					</p>
						<hr>
    					<p class="d-flex total-price">
    						<span>Total</span>
    						<span>256.80 บาท</span>
    					</p>
    				</div>
    			</div>
    		</div>

		<h4 class="pt-4">Upload หลักฐานการจ่ายเงิน</h4>
		<div class="row p-3 bg-hl">
			<div class="col-md-6 col-12 p-1">
				<img class="p-3" style="width:100%; max-width:300px;" src="/frontend/img/qrcode.png" alt="Product Image">
				<p class="m-0 f1_color">ชื่อ บัญชี xxxxxxxxxxxxxx </p>
				<p  class="m-0 f1_color">เลขที่บัญชี  xxxxxxxxxxxxxx </p>
				<p  class="f1_color">ธนาคาร  xxxxxxxxxxxxxx </p>
			</div>
			<input class="form-control" type="file" id="formFile">
			<a href="/save" class="btn btn-primary btn-save mt-2">บันทึก</a>
		</div>

		
		<h4 class="pt-4">Shipping Address / ที่อยู่การจัดส่ง</h4>
		<div class="row p-3 bg-hl">

                  <div class="col-md-6 col-12">
                    <!-- address -->
                
                    <p>
                      3812 Orchard Street<br>

                      Bloomington, <br>

                      Minnesota - 55431, <br>

                      United States

                    </p>
                    <!-- <p class="mb-0">Phone: 12309876534</p>
					<p class="mb-0">Email: customer@email.com</p> -->
                  </div>
                  <div class="col-md-6 col-12">
				  <p class="mb-0">Phone: 12309876534</p>
					<p class="mb-0">Email: customer@email.com</p>
                    <!-- <h4 class="mb-3">Payment Method</h4>
                    <img src="../../../assets/images/creditcard/visa.svg" alt="" class="mb-2">
                    <p class="mb-0 text-dark">
                      Ending with 1243
                    </p>
                    <p class="mb-0">Expires 21/23</p> -->
                  </div>
                </div>


		<h4 class="pt-4">Shipping Status / สถานะสินค้า <span></span></h4>
        <div class="row d-flex justify-content-center bg-hl">
            <div class="col-12">
            <ul id="progressbar" class="text-center">
                <li class="active step0"></li>
                <li class="active step0"></li>
                <li class=" step0"></li>
                <!-- <li class="step0"></li> -->
            </ul>
            </div>
			<div class="col-12">
			<div class="row justify-content-between top px-1">
				<div class="col-4  col-md-4 ftco-animate text-center">
					<img class="icon m-0" src="/frontend/img/step1.png">
					<div class="d-flex flex-column">
						<p class="font-weight-bold">Order Confirmed<br>ชำระเงินเสร็จสิ้น</p>
					</div>
				</div>
				<div class="col-4  col-md-4 ftco-animate text-center">
				<img class="icon  m-0" src="/frontend/img/step2.png">
					<div class="d-flex flex-column">
						<p class="font-weight-bold">Order Processed<br>เตรียมสินค้าเสร็จสิ้น</p>
					</div>
				</div>
				<div class=" col-4 col-md-4 ftco-animate text-center">
				<img class="icon  m-0" src="/frontend/img/step3.png">
					<div class="d-flex flex-column">
						<p class="font-weight-bold">Order Shipped<br>จัดส่งสินค้าแล้ว </p>
					</div>
				</div>
				<!-- <div class="col-3  col-md-3 ftco-animate text-center">
				<img class="icon  m-0" src="/frontend/img/step4.png">
					<div class="d-flex flex-column">
						<p class="font-weight-bold">Order<br>En Route</p>
					</div>
				</div> -->
			</div>
			</div>
        </div>

		

		
		<h4 class="pt-4">Shipping Order / รายการสั่งซื้อ</h4>
				<div class="row">



				
    			<div class="col-md-12 ftco-animate">
    				<div class="cart-list">
	    				<table class="table">
						    <thead class="thead-primary">
						      <tr class="text-center">
						        <th>img</th>
						        <th>Product</th>
						        <th>Price</th>
						        <th>Quantity</th>
						        <th>Total</th>
						      </tr>
						    </thead>
						    <tbody>
						      <tr class="text-center order-list">
						        <td class="image-prod"><div class="img" style="background-image:url(/frontend/img/pj4.png);"></div></td>
						        
						        <td class="product-name">
						        	<h3>ROBOT/COBOT STAND</h3>
						        	<p>xxxxx</p>
						        </td>
						        
						        <td class="price">120.00</td>
						        
						        <td class="quantity">
						        	<div class="input-group mb-3">
					             	<input type="text" name="quantity" class="quantity form-control input-number" value="1" min="1" max="100" disabled>
					          	</div>
					          </td>
						        
						        <td class="total">120.00</td>
						      </tr><!-- END TR-->

							  <tr class="text-center">
						        
						        <td class="image-prod"><div class="img" style="background-image:url(/frontend/img/pj4.png);"></div></td>
						        
						        <td class="product-name">
						        	<h3>ROBOT/COBOT STAND v2</h3>
						        	<p>xxxxx</p>
						        </td>
						        
						        <td class="price">120.00</td>
						        
						        <td class="quantity">
						        	<div class="input-group mb-3">
					             	<input type="text" name="quantity" class="quantity form-control input-number" value="1" min="1" max="100" disabled>
					          	</div>
					          </td>
						        
						        <td class="total">120.00</td>
						      </tr><!-- END TR-->

						    </tbody>
						  </table>
					  </div>
    			</div>
    		</div>
    	
			</div>
		</section>

@endsection