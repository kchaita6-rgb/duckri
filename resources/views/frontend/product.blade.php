@extends('frontend.layouts.default')
@section('content')
<style>
    .product-image-thumbs {
        -ms-flex-align: stretch;
        align-items: stretch;
        display: -ms-flexbox;
        display: flex;
        margin-top: 2rem;
    }

    .product-image-thumb {
        box-shadow: 0 1px 2px rgba(0, 0, 0, .075);
        border-radius: 0.25rem;
        background-color: #fff;
        border: 1px solid #dee2e6;
        display: -ms-flexbox;
        display: flex;
        margin-right: 1rem;
        max-width: 7rem;
        padding: 0.5rem;
    }
</style>
<div class="hero-wrap hero-bread" style="background-image: url('/frontend/img/bg_title.webp');">
    <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center">
            <div class="col-md-9 ftco-animate text-center">
                <p class="breadcrumbs"><span class="mr-2"><a href="index.html">Home</a></span> <span class="mr-2"><a href="index.html">Product</a></span> <span>Product Single</span></p>
                <h1 class="mb-0 bread">Product Single</h1>
            </div>
        </div>
    </div>
</div>

<section class="ftco-section pt-5">
    <div class="container">
    <nav aria-label="breadcrumb">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="/">หน้าแรก</a></li>
				<li class="breadcrumb-item"><a href="/products">{{ $product->product_type_name }}</a></li>
                <li class="breadcrumb-item"><a href="/products">{{ $product->product_category_name }}</a></li>
				<!-- <li class="breadcrumb-item active" aria-current="page">Circuit breaker</li> -->
			</ol>
		</nav>


        <div class="row">
            <div class="col-lg-6 mb-5 ftco-animate">
                <div class="col-lg-12 text-center">
                    @if(sizeof($images) > 0)
                    <img data-toggle="modal" data-target="#image_model_1" onclick="setModel(this.src)" class="img-fluid" src="/backend/img/products/product_{{ $product->id }}/product_image_{{ $product->id }}/{{ $images[0]->name }}" style="max-height: 400px;" class="img-fluid product-image" alt="Colorlib Template">
                    @endif
                </div>
                <div class="col-lg-12 text-center">
                    <div class="col-12 product-image-thumbs">

                        @foreach($images as $item)
                            <div class="product-image-thumb active">
                                <img data-toggle="modal" data-target="#image_model_1" onclick="setModel(this.src)" class="img-fluid" src="/backend/img/products/product_{{ $product->id }}/product_image_{{ $product->id }}/{{ $item->name }}" alt="Product Image">
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
            <div class="col-lg-6 product-details pl-md-5 ftco-animate">
                <h3>{{ $product->product_category_name }}</h3>
                <p class="price"><span>{{ $product->sale_price }} ฿</span></p>

                <p class="m-0">Brands : {{ $product->product_brand_name }} </p>
                <p class="m-0">ประเภท : {{ $product->product_type_name }} </p>
                <p>หมวดหมู่ : {{ $product->product_category_name }} </p>
                <!-- <div class="rating d-flex">
                    <p class="text-left">
                        <a href="#" class="mr-2" style="color: #000;">500 <span style="color: #bbb;">Sold</span></a>
                    </p>
                </div> -->
                
                <!-- <p>High Power Igniter คืออุปกรณ์ที่ใช้ในกระบวนการจุดไฟหรือการเริ่มต้นการเผาไหม้ที่ต้องการพลังงานมาก ๆ หรืออุปกรณ์ที่ต้องการการจุดไฟที่มีพลังงานสูง</p> -->

                <div class="row mt-4">
                <p>{{ $product->about }} </p>
                    <!-- <div class="col-md-6">
                        <div class="form-group d-flex">
                            <div class="select-wrap">
                                <div class="icon"><span class="ion-ios-arrow-down"></span></div>
                                <select name="" id="" class="form-control">
                                    <option value="">Small</option>
                                    <option value="">Medium</option>
                                    <option value="">Large</option>
                                    <option value="">Extra Large</option>
                                </select>
                            </div>
                        </div>
                    </div> -->
                    <div class="w-100"></div>
                    <div class="input-group col-md-6 d-flex mb-3">
                        <span class="input-group-btn mr-2">
                            <button type="button" onclick="removeItem()" class="quantity-left-minus btn" data-type="minus" data-field="">
                                <i class="ion-ios-remove"></i>
                            </button>
                        </span>
                        <input type="text" id="quantity" name="quantity" class="form-control input-number" value="1" min="1" max="100">
                        <span class="input-group-btn ml-2">
                            <button type="button"  onclick="addItem()" class="quantity-right-plus btn" data-type="plus" data-field="">
                                <i class="ion-ios-add"></i>
                            </button>
                        </span>
                    </div>
                    <div class="w-100"></div>
                    <div class="col-md-12">
                        <!-- <p style="color: #000;">80 piece available</p> -->
                        <p style="color: #000;">Available</p>
                    </div>
                </div>
                <form action="/addToCart" method="post" id="addToCart" >
                    @csrf
                    <input type="hidden" name="amount" value="1" id="amount" >
                    <input type="hidden" name="id" value="{{ $product->id }}" >
                    <p><a href="javascript:;" type="submit"  onclick="addItemToCart()" class="btn btn-black py-3 px-5">Add to Cart</a></p>
                    <!-- <button  type="submit"  class="btn btn-main btn-block btn-round text-black">Add to Cart</button> -->
                </form>
            </div>

            <div class="col-lg-12 product-details pl-md-5 ftco-animate">
                <div class="row mt-4">
                    <nav class="w-100">
                        <div class="nav nav-tabs" id="product-tab" role="tablist">
                            <a class="nav-item nav-link active" id="product-desc-tab" data-toggle="tab" href="#product-desc" role="tab" aria-controls="product-desc" aria-selected="true">Description</a>
                            <a class="nav-item nav-link" id="product-comments-tab" data-toggle="tab" href="#product-comments" role="tab" aria-controls="product-comments" aria-selected="false">Specification</a>
                        </div>
                    </nav>
                    <div class="tab-content p-3" id="nav-tabContent">
                        <div class="tab-pane fade show active" id="product-desc" role="tabpanel" aria-labelledby="product-desc-tab">
                        <?php echo $product->description; ?>
                            <!-- High Power Igniter คืออุปกรณ์ที่ใช้ในกระบวนการจุดไฟหรือการเริ่มต้นการเผาไหม้ที่ต้องการพลังงานมาก ๆ หรืออุปกรณ์ที่ต้องการการจุดไฟที่มีพลังงานสูง
                            เช่น เติมน้ำมันหล่อเย็น ระบบจ่ายเชื้อเพลิงในอุตสาหกรรม หรือแม้กระทั่งในการทดสอบหรือทดลองกับวัสดุที่ต้องการการทดสอบแรงเผาผลาญที่สูง ๆ
                            แบบไฮเปอร์เรจเทอร์เจน ตัวอุปกรณ์นี้มักจะใช้ไฟฟ้าเพื่อสร้างปลายของพลังงานสูงที่สามารถจุดไฟในสภาวะที่ยากลำบากได้ -->
                        </div>
                        <div class="tab-pane fade" id="product-comments" role="tabpanel" aria-labelledby="product-comments-tab">
                            @foreach($specs as $item)
                                <img data-toggle="modal" data-target="#image_model_1" src="/backend/img/products/product_{{ $product->id }}/product_spec_{{ $product->id }}/{{ $item->name }}" class="img-fluid" alt="Product Image">
                            @endforeach
                        </div>
                        <a href="#" onclick="topFunction()">Go to Top</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<div class="modal fade" id="image_model_1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">ROBOT/COBOT STAND </h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <img id="modal_img" src="/frontend/img/pj4.png" class="img-fluid  product-image" alt="ROBOT/COBOT STAND">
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
<script>
    function setModel(img){
        $("#modal_img").attr("src",img);
    }

    function addItem(){
        $("#quantity").val( Number($("#quantity").val())+1); 
    }

    function addItemToCart(){
        $("#amount").val( Number($("#quantity").val())); 
        $("#addToCart").submit();
    }

    function removeItem(){
      if( Number($("#quantity").val()) == 1 ||  Number($("#quantity").val()) < 1 ){
        $("#quantity").val(1);
      }else{
        $("#quantity").val( Number($("#quantity").val())-1);
      }
    }

 </script>
@endsection