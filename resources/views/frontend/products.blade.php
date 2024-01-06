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
	$index = 0;
	//Define
	$typeNmae = [];
	$typeId = [];
	$data = [];
	$product_list = [];

	//Menu
	//Index 0
	$typeNmae[] = "สินค้าทั้งหมด (All product)";
	$typeId[] = 'All';  
	$data[$index] = [];
	$product_list[$index] = [];
	$index++;

	//Index 1
	$typeNmae[] = "สินค้าใหม่ (New product)"; 
	$typeId[] = 'New'; 
	$data[$index] = [];
	$product_list[$index] = [];
	$index++;

	//Index 2
	$typeNmae[] = "แบรนด์ (Brands)"; 
	$typeId[] = 'Brands'; //2
	$data[$index] = [];
	$product_list[$index] = [];
	foreach($product_brand as $item){
		$data[$index][] = $item->name;
	}
	$index++;


	//Index 3 - end
	foreach($product_type as $item){
		$typeNmae[] = $item->name; 
		$typeId[] = $item->id;
		$product_list[$index] = [];

		$data[$index] = [];
		//For each type
		foreach($product as $itemP){
			if($item->id == $itemP->product_type_id){
				$data[$index][] = $itemP->product_category_name;
				$product_list[$index][] = $itemP;
			}
		}
		$index++;


	}

	// dd($index,$data, $typeNmae, $typeId, $product_type, $product);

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

			@for($i=0;$i < sizeof($typeNmae);$i++)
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
						@if(isset($data[$i]))
							@for($j=0;$j < sizeof($data[$i]);$j++)
							<li><a onclick="setNameSub('{{ $typeNmae[$i] }}','{{ $data[$i][$j] }}','{{ $i }}','{{ $typeId[$i] }}')" href="javascript:;">{{ $data[$i][$j] }}</a></li>
							@endfor
						@endif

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
					<div class="col-md-12">
						<div class="row" id="main_products">
						<?php if(false) for ($i = 0; $i < 12; $i++) {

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
					</div>
				</div>
				<div class="row mt-5">
					<div class="col text-center">
						<div class="block-27">
							<ul id="controlPage">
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
	var typeId = [<?php echo json_encode($typeId); ?>][0];
	var typeNmae = [<?php echo json_encode($typeNmae); ?>][0];
	var size_data = 7;
	var products = [<?php echo json_encode($product_list); ?>][0];
	var products_all = [<?php echo json_encode($product); ?>][0];
	
	function type_active(id_){
		// console.log('type_active'+id_);
		// if(id_ < 3){
		// 	for (let i = 0; i < typeId.length; i++) {
		// 		setLeftMenu(i, 0);
		// 	}
		// 	setLeftMenu(id_, 1);
		// }else{
		// 	setLeftMenu(id_, 2);
		// }

		for (let i = 0; i < typeId.length; i++) {
				setLeftMenu(i, 0);
			}
		setLeftMenu(id_, 1);
	}

	function setLeftMenu(id_, mode){
		if(mode == 0){
			$("#status_"+id_).text('แสดง'); 
			$("#sub_"+id_).addClass('hide'); 
			$("#type_"+id_).removeClass('active'); 

		}else if(mode == 1){
			$("#status_"+id_).text('ซ่อน'); 
			$("#sub_"+id_).removeClass('hide'); 
			$("#type_"+id_).addClass('active'); 
			// console.log(typeNmae[id_], '', id_, '');
			setNameSub(typeNmae[id_], '', id_, '');
		}else{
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
		}
	}

	function setNameSub(name_type,name_sub, typeId, catId){
		// console.log( name_type,name_sub,products, typeId, typeNmae);
		$("#item_sub").text(name_sub); 
		$("#header_sub").text(name_sub); 
		$("#header_type").text(name_type); 

		setProductList(typeId, catId);
		// $("#main_products").html("Hello <b>world</b>!");

		// for (var i = 0; $ < 12; i++) {

		// 	<div class="col-sm-6 col-md-6 col-lg-4 ftco-animate">
		// 		<div class="product">
		// 			<a href="/product" class="img-prod"><img class="img-fluid" src="/frontend/img/pj4.png" alt="Colorlib Template">
		// 				<span class="status">{{ number_format((40/120) *100) }}%</span>
		// 				<div class="overlay"></div>
		// 			</a>
		// 			<div class="text py-3 px-3">
		// 				<h3><a href="#">ROBOT/COBOT STAND</a></h3>
		// 				<div class="d-flex">
		// 					<div class="pricing">
		// 						<p class="price">
		// 							<span class="mr-2 price-dc">120.00</span>
		// 							<span class="price-sale">80.00</span>
		// 						</p>
		// 					</div>
		// 				</div>
		// 				<p class="bottom-area d-flex px-3">
		// 					<a href="/cart" class="add-to-cart text-center py-2 mr-1"><span>Add to cart <i class="ion-ios-add ml-1"></i></span></a>
		// 					<!-- <a href="/cart" class="buy-now text-center py-2">Buy now<span><i class="ion-ios-cart ml-1"></i></span></a> -->
		// 				</p>
		// 			</div>
		// 		</div>
		// 	</div>	
		// }
	}

	function setProductList(typeId, catId){
		var str = '';
		console.log(typeId, catId, products);
		// $("#main_products").html("Hello <b>world</b>!");
		if(typeId == 0){
			for (var i = 0; i < products_all.length; i++) {
				str += getHtmlProduct(products_all[i].id,products_all[i].name,products_all[i].img, products_all[i].original_price, products_all[i].sale_price);
			}
		}else if(typeId == 1){

		}else if(typeId == 2){
			
		}else{
			for (var i = 0; i < products[typeId].length; i++) {
				str += getHtmlProduct(products[typeId][i].id,products[typeId][i].name,products[typeId][i].img, products[typeId][i].original_price, products[typeId][i].sale_price);
			}
		}
		
		$("#main_products").html(str);

		$("#controlPage").html('');
		
	}

	function getHtmlProduct(id,name,img, original_price, sale_price){
		var str = '';
		str += '<div class="col-sm-6 col-md-6 col-lg-4 ">'
			str += '<div class="product">'
			str += '<a target="_blank" href="/product/'+id+'" class="img-prod"><img class="img-fluid" src="/backend/img/products/product_'+id+'/product_image_'+id+'/'+img+'" alt="Colorlib Template">'
			if(original_price != sale_price){
				str += '<span class="status">'+ Number((( original_price - sale_price )/original_price) * 100).toFixed(0) +'%</span>'
			}
			str += '<div class="overlay"></div>'
			str += '</a>'
			str += '<div class="text py-3 px-3">'
			str += '<h3><a href="#">'+name+'</a></h3>'
			str += '<div class="d-flex">'
			str += '<div class="pricing">'
			str += '<p class="price">'
			if(original_price != sale_price){
				str += '<span class="mr-2 price-dc">'+original_price.toFixed(2)+'</span>'
				str += '<span class="price-sale">'+sale_price.toFixed(2)+'</span>'
			}else{
				str += '<span class="price-sale">'+sale_price.toFixed(2)+'</span>'
			}
			str += '</p>'
			str += '</div>'
			str += '</div>'
			str += '<p class="bottom-area d-flex px-3">'
			str += '<a href="/product/'+id+'" class="add-to-cart text-center py-2 mr-1"><span>Add to cart <i class="ion-ios-add ml-1"></i></span></a>'
			str += '</p>'
			str += '</div>'
			str += '</div>'
			str += '</div>'
		return str;
	}


	setTimeout(function() {
		type_active(0);
	}, 300);


		

</script>
@endsection