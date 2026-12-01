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

	@foreach($myContent as $key=>$value)
		@if(($key % 2) == 0)
			<div class="row">
				<div class="col-md-3 ">
					<img class="p-3" style="width:100%" src="/backend/img/solutions/solution_{{ $value->id }}/{{ $value->img }}" alt="Product Image">
				</div>
				<div class="col-md-9">
					<div class=" py-3 py-md-5">
						<h2 class="mb-4">{{ $value->name }}</h2>
						<p>{{ $value->about }}</p>
						<p><a href="/solution/{{ $value->id }}" class="btn btn-white px-4 py-3">ขอใบเสนอราคา</a></p>
					</div>
				</div>
			</div>
		@else
			<div class="row">
				<div class="col-md-9">
					<div class=" py-3 py-md-5">
						<h2 class="mb-4">{{ $value->name }}</h2>
						<p>{{ $value->about }}</p>
						<p><a href="/solution/{{ $value->id }}" class="btn btn-white px-4 py-3">ขอใบเสนอราคา</a></p>
					</div>
				</div>
				<div class="col-md-3">
					<img class="p-3" style="width:100%" src="/backend/img/solutions/solution_{{ $value->id }}/{{ $value->img }}" alt="Product Image">
				</div>
			</div>
		@endif
	@endforeach
		<!-- <div class="row">
			<div class="col-md-3 ">
				<img class="p-3" style="width:100%" src="/frontend/img/pj1.png" alt="Product Image">
			</div>
			<div class="col-md-9">
				<div class=" py-3 py-md-5">
					<h2 class="mb-4">Auto Brazing</h2>
					<p>เครื่องเชื่อมอัตโนมัติ ที่มีความแม่นยำในการปรับค่า แก๊ส ออกซิเจน ไนโตรเจน ผ่านหน้าจอ HMI และควบคุมตำแหน่งด้วย SERVO MOTOR และยังสามารถตรวจวัดอุณหภูมิเพื่อป้อนลวดได้ในเวลาที่เหมาะสมได้</p>
					<p><a href="/solution" class="btn btn-white px-4 py-3">ขอใบเสนอราคา</a></p>
				</div>
			</div>
		</div>

		<div class="row">

			<div class="col-md-9">
				<div class=" py-3 py-md-5">
					<h2 class="mb-4">MINI MODULE SYSTEM TRAINING KIT</h2>
					<p>ชุดฝึกจำลองการผลิตอัตโนมัติในอุตสาหกรรม ที่สามารถฝึกการเขียน PLC เพื่อสั่งงานกระบอกสูบ มอเตอร์ไฟฟ้ากระแสตรง lamp buzzer และอื่นๆ</p>
					<p><a href="/solution" class="btn btn-white px-4 py-3">ขอใบเสนอราคา</a></p>
				</div>
			</div>
			<div class="col-md-3">
				<img class="p-3" style="width:100%" src="/frontend/img/pj2.png" alt="Product Image">
			</div>
		</div>

		<div class="row">
			<div class="col-md-3 ">
				<img class="p-3" style="width:100%" src="/frontend/img/pj3.png" alt="Product Image">
			</div>
			<div class="col-md-9">
				<div class=" py-3 py-md-5">
					<h2 class="mb-4">SMART MODULE SYSTEM TRAINING KIT</h2>
					<p>ชุดจำลองการผลิตอัตโนมัติและการควบคุมทางไกล ที่สามารถฝึกการเขียน PLC เพื่อสั่งงานกระบอกสูบ มอเตอร์ไฟฟ้ากระแสตรง lamp buzzer ที่สามารถควบคุมระยะไกล และอื่นๆ</p>
					<p><a href="/solution" href="#section_from" class="btn btn-white px-4 py-3">ขอใบเสนอราคา</a></p>
				</div>
			</div>
		</div>

		<div class="row">

			<div class="col-md-9">
				<div class=" py-3 py-md-5">
					<h2 class="mb-4">Robot/cobot stand</h2>
					<p>Robot Stand Cobot Stand is easy to use, can be used in a variety of ways, can be adjusted up and down, can move around, heavy and stable, smooth wheels, easy to move, complete set, ready to use, good price. โรบอทสแตน โคบอทสแตน ใช้งานง่าย ใช้งานได้หลากหลาย ปรับขึ้นลง ขยับได้รอบ หนักมั่นคง ล้อลื่น เคลื่อนย้ายง่าย ครบชุด พร้อมใช้งาน</p>
					<p><a href="/solution" href="#section_from" class="btn btn-white px-4 py-3">ขอใบเสนอราคา</a></p>
				</div>
			</div>
			<div class="col-md-3 ">
				<img class="p-3" style="width:100%" src="/frontend/img/pj4.png" alt="Product Image">
			</div>
		</div>

		<div class="row">
			<div class="col-md-3 ">
				<img class="p-3" style="width:100%" src="/frontend/img/pj3.png" alt="Product Image">
			</div>
			<div class="col-md-9">
				<div class=" py-3 py-md-5">
					<h2 class="mb-4">Auto brazing 3 way</h2>
					<p>เครื่องเชื่อมอัตโนมัติ ที่มีความแม่นยำในการปรับค่า แก๊ส ออกซิเจน ไนโตรเจน ผ่านหน้าจอ HMI ที่สามารถเชื่อมพร้อมกัน 3 ช่องทาง</p>
					<p><a href="/solution" href="#section_from" class="btn btn-white px-4 py-3">ขอใบเสนอราคา</a></p>
				</div>
			</div>
		</div> -->

	</div>
</section>
<section class="ftco-section ftco-choose ftco-no-pb ftco-no-pt mt-3">
	<div class="container">
		
	</div>
</section>
<section class="ftco-section ftco-choose ftco-no-pb ftco-no-pt mt-3">
	<div class="container">

	</div>
</section>
<div class="container">
<div class="row mt-5 mb-5">
	<div class="col text-center">
		<div class="block-27">
			<ul>
				<li><a href="/solutions?page={{ ($currentPage > 1) ? ($currentPage - 1) : 1  }}">&lt;</a></li>
				@for($i = 1; $i <= $totalPage ;$i++)
					<li class="{{ ($i == $currentPage) ? 'active':'' }}"><a href="/solutions?page={{ $i }}">{{ $i }}</a></li>
				@endfor
				<li><a href="/solutions?page={{ ($currentPage < $totalPage) ? ($currentPage + 1) : $totalPage  }}">&gt;</a></li>
				<!-- <li class="active"><span>1</span></li>
				<li><a href="#">2</a></li> -->
				<!-- <li><a href="#">3</a></li>
				<li><a href="#">4</a></li>
				<li><a href="#">5</a></li> -->
				<!-- <li><a href="solutions?page=3">&gt;</a></li> -->
			</ul>
		</div>
	</div>
</div>
</div>
<!-- <div class="container" id="section_from">
	<div class="comment-form-wrap pt-5">

		<form action="#" class="p-5 bg-light">
		<h3 class="mb-5">ขอใบเสนอราคา</h3>
			<div class="form-group">
				<label for="name">Name *</label>
				<input type="text" class="form-control" id="name">
			</div>
			<div class="form-group">
				<label for="email">Email *</label>
				<input type="email" class="form-control" id="email">
			</div>
			<div class="form-group">
				<label for="website">สินค้า</label>
				<input type="url" class="form-control" id="product">
			</div>

			<div class="form-group">
				<label for="message">รายละเอียด</label>
				<textarea name="" id="message" cols="30" rows="10" class="form-control"></textarea>
			</div>
			<div class="form-group">
				<input type="submit" value="ส่งคำขอใบเสนอราคา / Request Quote" class="btn py-3 px-4 btn-primary">
			</div>

		</form>
	</div>
</div> -->
<script>
	function setFrom(name) {
		document.getElementById("product").value = name;
	}
</script>
@endsection