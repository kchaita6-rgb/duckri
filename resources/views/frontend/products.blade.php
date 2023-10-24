@extends('frontend.layouts.default')
@section('content')
<style>
	.page-title {
		font-size: 1.5em;
		color: #444444;
		margin: 0px;
	}

	.shop-control-bar {
		display: flex;
		/* justify-content: flex-end; */
		align-items: center;
		font-size: 0.938em;
		border-bottom: 1px solid #ebebeb;
		padding-bottom: 0.2em;
		margin-bottom: 10px;
		flex-wrap: wrap;
	}

	.f_2em {
		font-size: 1em;
	}

	.head_menu {
		padding: 11px 0px 0px 0px;
	}

	.head_menu span {
		border-radius: 10px;
		background: #f5f5f5;
		padding: 11px;
		box-shadow: rgba(0, 0, 0, 0.25) 0px 54px 55px, rgba(0, 0, 0, 0.12) 0px -12px 30px, rgba(0, 0, 0, 0.12) 0px 4px 6px, rgba(0, 0, 0, 0.17) 0px 12px 13px, rgba(0, 0, 0, 0.09) 0px -3px 5px;
	}

	.sidebar-box-2 .span_deactive {
		/* background-color: #ffa65fbd; */
	}

	.sidebar-box-2 .active .span_deactive {
		/* background-color: #f5f5f5; */
	}


	.search {
		position: relative;
		box-shadow: 0 0 40px rgba(51, 51, 51, .1);

	}

	.search input {

		height: 60px;
		text-indent: 25px;
		border: 2px solid #d6d4d4;


	}


	.search input:focus {

		box-shadow: none;
		border: 2px solid #d5d5d5;


	}

	.search .fa-search {

		position: absolute;
		top: 20px;
		left: 16px;

	}

	.search button {

		position: absolute;
		top: 5px;
		right: 5px;
		height: 50px;
		width: 110px;
		background: blue;

	}

	.hide{
		display: none;
	}
	
</style>

<?php

	$typeNmae = [];
	$typeNmae[0] = "สินค้าทั้งหมด (All product)";
	$typeNmae[1] = "สินค้าใหม่ (New product)";
	$typeNmae[2] = "แบรนด์ (Brands)";
	$typeNmae[3] = "ระบบอัตโนมัติ (Automation system)";
	$typeNmae[4] = "ระบบเครื่องจักร (Machine system)";
	$typeNmae[5] = "เครื่องมือและอุปกรณ์ในโรงงาน (Maintenance tools)";
	$typeNmae[6] = "Sensor & Vision";

	$data = [];
	$data[0] = [];
	$data[1] = [];
	$data[2] = ["Mitsubishi"	
	,"Keyence"
	,"Omron"	
	,"Allen bradley"
	,"Rockwell automation"
	,"Siemens"
	,"ABB"
	,"Schneider"
	,"Fuji"
	,"Haco"
	,"Azbil"
	,"IDEC"
	,"JJLAP	"
	,"Helukabel	"
	,"NYX Cable"		
	,"Meanwell"		
	,"RS"		];
	$data[3] = ["HMI","PLC" ,"Collaborative Robots" ,"IOT" ,"Servo / Stepping /Invertor" ,"Mobile Robots" ,"Cable"];
	$data[4] = ["นิวเมติกส์ pneumatic" ,"เครื่องมือเสริม CNC" ,"เครื่องลับ tools" ,"อุปกรณ์การวัด" ,"เครื่องมือเครื่องจักร machining tools"];
	$data[5] = ["Circuit breaker","Switch/Lamp","Electronice","Power Supply","Relay","อื่นๆ"];
	$data[6] = ["Photo Sensor" ,"Proximity" ,"Limit switch" ,"Sefety Sensor" ,"Noise filter" ,"Temp sensor" ,"Flow sensor"];
	

?>
<div class="hero-wrap hero-bread" style="background-image: url('/frontend/img/bg_title.webp');">
	<div class="container">
		<div class="row no-gutters slider-text align-items-center justify-content-center">
			<div class="col-md-9 ftco-animate text-center">
				<p class="breadcrumbs"><span class="mr-2"><a href="index.html">Home</a></span> <span>Products</span></p>
				<h1 class="mb-0 bread">Collection Products</h1>
			</div>
		</div>
	</div>
</div>

<section class="ftco-section bg-light pt-4">
	<div class="container">

		<nav aria-label="breadcrumb">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="#">หน้าแรก</a></li>
				<li class="breadcrumb-item"><a href="#" id='header_type'></a></li>
				<li id='header_sub' class="breadcrumb-item active" aria-current="page"></li>
			</ol>
		</nav>

		<div class="row">
			<div class="col-md-4 col-lg-3 sidebar">

			@for($i=0;$i < 7;$i++)
				<div class="sidebar-box-2">
					<h4 id="type_{{ $i }}" class="heading mb-4">
						<div class="row" onclick="type_active({{ $i }})">
							<div class="col-9 col-md-9 pl-2 pr-0">
							{{ $typeNmae[$i] }}
							</div>
							<div class="col-3 col-md-3 text-center head_menu">
								<span id="status_{{ $i }}" class="f_2em span_deactive">แสดง</span>
							</div>

						</div>
					</h4>
					<ul id="sub_{{ $i }}"  class="hide">
						@for($j=0;$j < sizeof($data[$i] );$j++)
						<li><a onclick="setNameSub('{{ $typeNmae[$i] }}','{{ $data[$i][$j] }}')" href="javascript:;">{{ $data[$i][$j] }}</a></li>
						@endfor
					</ul>
				</div>
			@endfor

			</div>

			<div class="col-md-8 col-lg-9">


				<div class="row">
					<div class="col-md-12">
						<div action="#" class="search-form">
							<div class="form-group">
								<span class="icon ion-ios-search"></span>
								<input type="text" class="form-control" placeholder="Type a keyword and hit enter">
							</div>
						</div>
					</div>
					<div class="col-sm-12 col-md-12 col-lg-12">
						<div class="shop-control-bar">
							<h1 id="item_sub" class="page-title"></h1>
						</div>
					</div>

					<?php for ($i = 0; $i < 12; $i++) {

					?>
						<div class="col-sm-6 col-md-6 col-lg-4 ftco-animate">
							<div class="product">
								<a href="/product" class="img-prod"><img class="img-fluid" src="/frontend/img/pj4.png" alt="Colorlib Template">
									<span class="status">{{ number_format((40/120) *100) }}%</span>
									<div class="overlay"></div>
								</a>
								<div class="text py-3 px-3">
									<h3><a href="#">ROBOT/COBOT STAND</a></h3>
									<div class="d-flex">
										<div class="pricing">
											<p class="price">
												<span class="mr-2 price-dc">120.00</span>
												<span class="price-sale">80.00</span>
											</p>
										</div>
									</div>
									<p class="bottom-area d-flex px-3">
										<a href="/cart" class="add-to-cart text-center py-2 mr-1"><span>Add to cart <i class="ion-ios-add ml-1"></i></span></a>
										<!-- <a href="/cart" class="buy-now text-center py-2">Buy now<span><i class="ion-ios-cart ml-1"></i></span></a> -->
									</p>
								</div>
							</div>
						</div>

					<?php
					} ?>

				</div>
				<div class="row mt-5">
					<div class="col text-center">
						<div class="block-27">
							<ul>
								<li><a href="#">&lt;</a></li>
								<li class="active"><span>1</span></li>
								<li><a href="#">2</a></li>
								<li><a href="#">3</a></li>
								<li><a href="#">4</a></li>
								<li><a href="#">5</a></li>
								<li><a href="#">&gt;</a></li>
							</ul>
						</div>
					</div>
				</div>
			</div>


		</div>
	</div>
</section>
<script>
	var size_data = 7;
	function type_active(id_){
		console.log(id_);
		var data = $("#status_"+id_).text(); 
		if(data == 'แสดง'){
			$("#status_"+id_).text('ซ่อน'); 
			$("#sub_"+id_).removeClass('hide'); 
			$("#type_"+id_).addClass('active'); 
		}else{
			$("#status_"+id_).text('แสดง'); 
			$("#sub_"+id_).addClass('hide'); 
			$("#type_"+id_).removeClass('active'); 
		}

		// alert(data)
	}

	function setNameSub(name_type,name_sub){
		$("#item_sub").text(name_sub); 
		$("#header_sub").text(name_sub); 

		$("#header_type").text(name_type); 
			
	}


	setTimeout(function() {
		type_active(0);
	}, 300);


		

</script>
@endsection