@extends('frontend.layouts.default')
@section('content')

<div class="hero-wrap hero-bread" style="background-image: url('/frontend/img/bg_title.webp');">
	<div class="container">
		<div class="row no-gutters slider-text align-items-center justify-content-center">
			<div class="col-md-9 ftco-animate text-center">
				<p class="breadcrumbs"><span class="mr-2"><a href="/">เครื่องจักร</a></span></p>
				<h1 class="mb-0 bread">Solutions</h1>
			</div>
		</div>
	</div>
</div>


<section class="ftco-section ftco-choose ftco-no-pb ftco-no-pt my-4">
	<div class="container pt-5">
	@if("" != session()->get('error'))
		<div class="alert alert-danger alert-dismissable" role="alert">
			<button type="button" class="close" data-dismiss="alert" aria-label="Close">
				<span aria-hidden="true">&times;</span>
			</button>
			<h5 class="alert-heading font-w300 my-2"><i class="fa-solid fa-triangle-exclamation"></i> คำเตือน</h5>
			<p class="mb-0">{!! session()->get('error') !!}</p>
		</div>
		@enderror  

		@if("" != session()->get('success'))
		<div class="alert alert-success alert-dismissable" role="alert">
			<button type="button" class="close" data-dismiss="alert" aria-label="Close">
				<span aria-hidden="true">&times;</span>
			</button>
			<h5 class="alert-heading font-w300 my-2"><i class="fa-solid fa-triangle-exclamation"></i> สำเร็จ</h5>
			<p class="mb-0">{!! session()->get('success') !!}</p>
		</div>
		@enderror  
	<nav aria-label="breadcrumb">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="/">หน้าแรก</a></li>
				<li class="breadcrumb-item"><a href="/solutions" id='header_type'>solutions</a></li>
			</ol>
		</nav>
		<div class="row">
			<div class="col-md-12 text-center">
				<img class="p-3" style="width:100%; max-width:300px;" src="/backend/img/solutions/solution_{{ $myContent->id }}/{{ $myContent['img']  }}" alt="Product Image">
				<!-- <div class="img" style="background-image: url(/frontend/img/pj1.png); width:65%;   background-color: #eeedeed6;"></div> -->
			</div>
			<div class="col-md-12">
				<div class=" py-3 py-md-5">
					<h2 class="mb-4">{{ $myContent['name'] }}</h2>
					
					<h2 class="mb-4 text-dark">ราคา {{ $myContent['price']  }} ฿</h2>
					<p>{{ $myContent['about'] }}</p>
					<div><?php echo $myContent['description']; ?></div>
					<!-- <div>{{ $myContent['description']  }}</div> -->
					<!-- <p><a onclick="setFrom('Auto Brazing')" href="#section_from" class="btn btn-white px-4 py-3">ขอใบเสนอราคา</a></p> -->
				</div>
			</div>
		</div>
	</div>
</section>

<div class="container" id="section_from">
	<div class="comment-form-wrap pt-5">
	

		<form action="/request_solution" method="post" class="p-5 bg-light"  >
			@csrf
			<h3 class="mb-5">ขอใบเสนอราคา</h3>
			<div class="form-group">
				<label for="name">Name *</label> 
				<input type="text" class="form-control" name="name" id="name" value="{!! session()->get('first_name') !!} {!! session()->get('last_name') !!}" required>
				<input type="hidden" class="form-control" value="{{ $myContent['id'] }}" name="id">
			</div>
			<div class="form-group">
				<label for="email">Email *</label>
				<input type="email" class="form-control"  name="email" value="{!! session()->get('email') !!}" id="email" required>
			</div>
			<div class="form-group">
				<label for="website">เบอร์โทร</label>
				<input type="text" class="form-control" name="phone"  id="phone" value="{!! session()->get('phone') !!}" required>
			</div>
			<div class="form-group">
				<label for="website">สินค้า</label>
				<input type="text" class="form-control" name="solution_name"  id="solution" value="{{ $myContent['name'] }}" required>
			</div>

			<div class="form-group">
				<label for="message">รายละเอียด</label>
				<textarea name="detail" id="message" cols="30" rows="10" class="form-control" required></textarea>
			</div>
			<div class="form-group">
				<input type="submit" value="ส่งคำขอใบเสนอราคา / Request Quote" class="btn py-3 px-4 btn-primary">
			</div>
		</form>
	</div>
</div>

@endsection