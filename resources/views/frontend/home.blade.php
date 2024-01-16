@extends('frontend.layouts.default')
@section('content')

<section class="ftco-section ftco-no-pb pt-4">

	<div class="container">
		<div class="row">
			<div class="col-md-12 text-center py-5">
				<h1 class="f1_color">DUCK RIDERS DEVELOPMENT CO.,LTD.</h1>
				<h2 class="">บริการออกแบบและสร้างเครื่องจักรอัตโนมัติ</h2>
				<div class="dot-1"><i></i></div>
				<p class="font_8 f2_color">WE ARE THE AUTOMATION MACHINE AND CONTROL SYSTEM MAKER. IT HAD BETTER BE AUTOMATIC.</p>
				<p class="font_8"> รับออกแบบและสร้างเครื่องจักรอัตโนมัติให้โรงงานอุตสาหกรรมต่างๆ ออกแบบระบบคอนโทรล ตู้คอนโทรล Wiring รับประกอบเครื่องจักรตามแบบ รับผลิตชิ้นส่วนเครื่องจักร ตามแบบ โดยเครื่องจักรที่เราออกแบบก็จะมีลักษณะรูปร่างการทำงานที่แตกต่าง การทำงานที่ต่างกันไป ตามแต่ลูกค้าจะต้องการ</p>
			</div>

			<div class="col-lg-4 ftco-services text-center">
				<div class="media block-6 services">
					<div class="icon d-flex justify-content-center align-items-center mb-4">
						<img class="p-3" style="width:120px" src="/frontend/p1.png">
						<!-- <span class="flaticon-002-recommended"></span> -->
					</div>
					<div class="media-body">
						<h3 class="heading">We Are Professional</h3>
						<p>เราเป็นผู้เชี่ยวชาญในการออกแบบและผลิตเครื่องจักรอัตโนมัติ.</p>
					</div>
				</div>
			</div>
			<div class="col-lg-4 ftco-services text-center">
				<div class="media block-6 services">
					<div class="icon d-flex justify-content-center align-items-center mb-4">
						<img class="p-3" style="width:120px" src="/frontend/p2.png">
						<!-- <span class="flaticon-001-box"></span> -->
					</div>
					<div class="media-body">
						<h3 class="heading">Finished On Time</h3>
						<p>มีส่วนร่วมกับสมาชิกในทีมที่ทำงานเสร็จตรงเวลา.</p>
					</div>
				</div>
			</div>
			<div class="col-lg-4 ftco-services text-center">
				<div class="media block-6 services">
					<div class="icon d-flex justify-content-center align-items-center mb-4">
						<img class="p-3" style="width:120px" src="/frontend/p3.png">
						<!-- <span class="flaticon-003-medal"></span> -->
					</div>
					<div class="media-body">
						<h3 class="heading">Superior Quality</h3>
						<p>ที่ตรงตามมาตรฐานคุณภาพที่ผู้ใช้ของเรากำหนด.</p>
					</div>
				</div>
			</div>


		</div>
	</div>
</section>

<section class="ftco-section bg-light py-3">
	<div class="container">
		<div class="row justify-content-center mb-3 pb-3">
			<div class="col-md-12 heading-section text-center ftco-animate mb-4 pb-3">
				<h2 class="m-0">Best seller</h2>
				<p class="m-0">สิ้นค้าขายดี</p>
				<div class="dot-1"><i></i></div>
			</div>
			@foreach($product as $item)
				<div class="col-6 col-md-3">
					<a target="_blank" href="/product/{{ $item['id'] }}" >
					<img class="p-3" style="width:100%" target="_blank" href="/product/{{ $item['id'] }}" class="img-prod"><img class="img-fluid" src="/backend/img/products/product_{{ $item['id'] }}/product_image_{{ $item['id'] }}/{{ $item['img'] }}" alt="Product Image">
					<p class="mb-0 text-center">{{ $item['name'] }}</p>
					<p class="mb-0 text-center">{{ $item['sale_price'] }}</p>
					</a>
				</div>
			@endforeach
		
			<!-- <div class="col-6 col-md-3">
				<img class="p-3" style="width:100%" src="/frontend/img/pj4.png" alt="Product Image">
				<p class="mb-0 text-center">ROBOT/COBOT STAND</p>
				<p class="mb-0 text-center">80.00 บาท</p>
			</div>
			<div class="col-6 col-md-3">
				<img class="p-3" style="width:100%" src="/frontend/img/pj4.png" alt="Product Image">
				<p class="mb-0 text-center">ROBOT/COBOT STAND</p>
				<p class="mb-0 text-center">80.00 บาท</p>

			</div>
			<div class="col-6 col-md-3">
				<img class="p-3" style="width:100%" src="/frontend/img/pj4.png" alt="Product Image">
				<p class="mb-0 text-center">ROBOT/COBOT STAND</p>
				<p class="mb-0 text-center">80.00 บาท</p>
			</div>
			<div class="col-6 col-md-3">
				<img class="p-3" style="width:100%" src="/frontend/img/pj4.png" alt="Product Image">
				<p class="mb-0 text-center">ROBOT/COBOT STAND</p>
				<p class="mb-0 text-center">80.00 บาท</p>
			</div> -->

		</div>
	</div>
</section>



<section class="ftco-section ftco-choose ftco-no-pb ftco-no-pt my-4 p-3">
	<div class="container pt-5 p-2">
		<div class="col-md-12 heading-section text-center ftco-animate mb-4">
			<h2 class="m-0">Solutions</h2>
			<p class="m-0">เครื่องจักร</p>
			<div class="dot-1"><i></i></div>
		</div>
		@foreach($solutions as $key=>$value)
			@if(($key % 2) == 0)
				<div class="mySlides animate-fading">
					<div class="row animate-fading">
						<div class="col-md-3 ">
							<img class="p-3" style="width:100%" src="/backend/img/solutions/solution_{{ $value->id }}/{{ $value->img  }}" alt="Product Image">
						</div>
						<div class="col-md-9">
							<div class=" py-3 py-md-5">
								<h2 class="mb-4">{{ $value->name }}</h2>
								<p>{{ $value->about }}</p>
								<p><a href="/solution/{{ $value->id }}"  class="btn btn-white px-4 py-3">ขอใบเสนอราคา</a></p>
							</div>
						</div>
					</div>
				</div>
			@else
				<div class="mySlides animate-fading">
					<div class="row">
						<div class="col-md-9">
							<div class=" py-3 py-md-5">
								<h2 class="mb-4">{{ $value->name }}</h2>
								<p>{{ $value->name }}</p>
								<p><a href="/solution/{{ $value->id }}" class="btn btn-white px-4 py-3">ขอใบเสนอราคา</a></p>
							</div>
						</div>
						<div class="col-md-3">
							<img class="p-3" style="width:100%"  src="/backend/img/solutions/solution_{{ $value->id }}/{{ $value->img  }}" alt="Product Image">
						</div>
					</div>
				</div>
			@endif
		@endforeach

		<!-- <div class="mySlides animate-fading">
			<div class="row animate-fading">
				<div class="col-md-3 ">
					<img class="p-3" style="width:100%" src="/frontend/img/pj1.png" alt="Product Image">
				</div>
				<div class="col-md-9">
					<div class=" py-3 py-md-5">
						<h2 class="mb-4">Auto Brazing</h2>
						<p>เครื่องเชื่อมอัตโนมัติ ที่มีความแม่นยำในการปรับค่า แก๊ส ออกซิเจน ไนโตรเจร ผ่านหน้าจอ HMI และควบคุมตำแหน่งด้วย SERVO MOTOR ละยังสามารถตรวจวัดอุณหภูมิเพื่อป้อนลวดได้ในเวลาที่เหมาะสมได้</p>
						<p><a href="/solution" class="btn btn-white px-4 py-3">ขอใบเสนอราคา</a></p>
					</div>
				</div>
			</div>
		</div>
		<div class="mySlides animate-fading">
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
		</div>
		<div class="mySlides animate-fading">
			<div class="row">
				<div class="col-md-3 ">
					<img class="p-3" style="width:100%" src="/frontend/img/pj3.png" alt="Product Image">
				</div>
				<div class="col-md-9">
					<div class=" py-3 py-md-5">
						<h2 class="mb-4">SMART MODULE SYSTEM TRAINING KIT</h2>
						<p>ชุดจำลองการผลิตอัตโนมัติและการควบคุมทางไกล ที่สามารถฝึกการเขียน PLC เพื่อสั่งงานกระบอกสูบ มอเตอร์ไฟฟ้ากระแสตรง lamp buzzer ที่สามรถควบคุมระยะไกล และอื่นๆ</p>
						<p><a href="/solution" href="#section_from" class="btn btn-white px-4 py-3">ขอใบเสนอราคา</a></p>
					</div>
				</div>
			</div>
		</div>
		<div class="mySlides animate-fading">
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
		</div> -->


	</div>
	

	<div class="row ">
		<div class="col-12 text-center">
			<button class="w3-button w3-light-grey" onclick="plusDivs(-1)">❮ Prev</button>
			<button class="w3-button w3-light-grey" onclick="plusDivs(1)">Next ❯</button>

		</div>
	</div>


	</div>
</section>


<section class="ftco-section  bg-light py-0">
	<div class="container">
		<div class="row justify-content-center mb-3 pb-3">
			<div class="col-md-12 heading-section text-center ftco-animate mb-4 pb-3">
				<h2 class="m-0">Blogs</h2>
				<p class="m-0">บทความ</p>
				<div class="dot-1"><i></i></div>
			</div>

			<div class="col-lg-12 ftco-animate">
				<div class="row">


					@foreach($blogs as $key=>$value)
					<div class="col-md-12 d-flex ftco-animate p-1">
						<div class="row">
							<div class="col-md-3 text-center">
								<img src="/backend/img/blogs/blog_{{ $value->id }}/{{ $value->img }}" style="max-height: 249px;">
							</div>
							<div class="col-md-9">
								<div class="text d-block pl-md-4">
									<div class="meta mb-3">
										<span class="f_stylt1">Date : {{ $value->created_at }}</span>
									</div>
									<h2 class="heading f_stylt2">{{ $value->title }}</h2>
									<p>{{ $value->description }}</p>
									<p><a href="/blog/{{ $value->id }}" class="btn btn-primary py-2 px-3">อ่านต่อ...</a></p>
								</div>
							</div>
						</div>
					</div>
					@endforeach

				</div>
			</div>

		</div>
	</div>
</section>

<section class="ftco-section py-5">
	<div class="container">
		<div class="row justify-content-center mb-3 pb-3">
			<div class="col-md-12 heading-section text-center ftco-animate pb-3">
				<h2 class="mb-4">Highlight products</h2>
				<div class="dot-1"><i></i></div>
				<p>
					<!-- Automation System Solution and Integrated -->
					We are specialist in Automation Machine, CNC Pipe Bender Machine, Auto Brazing Machine, Pallet Free Flow
					Conveyor and Pallet Return Lifter
					We are OEM Education Training Kit for PLC, HMI, Servo Motor, DC Motor, Inverter, Pneumatic, Conveyor, Camera
					and etc.
				</p>
			</div>

			<div class="col-md-6 heading-section text-center ftco-animate">
				<img class="img-fluid" src="/frontend/img/hl1.png" style="    max-height: 300px;">
				<h3 class="mb-4">The focused industries</h3>
				<p>Air Condition, Air Compressor and Automotive</p>
			</div>

			<div class="col-md-6 heading-section text-center ftco-animate">
				<img class="img-fluid" src="/frontend/img/hl2.png" style="    max-height: 300px;">
				<h3 class="mb-4">Applications</h3>
				<p>Auto Brazing Machine and Made to Order Special Machine</p>
			</div>

		</div>
	</div>
</section>



<section class="ftco-section ftco-counter bg-light img" id="section-counter" style="background-image: url(/frontend/images/bg_4.jpg);">
	<div class="container">
		<div class="row justify-content-center py-5">
			<div class="col-md-10">
				<div class="row">
					<div class="col-md-3 d-flex justify-content-center counter-wrap ftco-animate">
						<div class="block-18 text-center">
							<div class="text">
								<strong class="number" data-number="10000">0</strong>
								<span>Happy Customers</span>
							</div>
						</div>
					</div>
					<div class="col-md-3 d-flex justify-content-center counter-wrap ftco-animate">
						<div class="block-18 text-center">
							<div class="text">
								<strong class="number" data-number="100">0</strong>
								<span>Branches</span>
							</div>
						</div>
					</div>
					<div class="col-md-3 d-flex justify-content-center counter-wrap ftco-animate">
						<div class="block-18 text-center">
							<div class="text">
								<strong class="number" data-number="1000">0</strong>
								<span>Partner</span>
							</div>
						</div>
					</div>
					<div class="col-md-3 d-flex justify-content-center counter-wrap ftco-animate">
						<div class="block-18 text-center">
							<div class="text">
								<strong class="number" data-number="100">0</strong>
								<span>Awards</span>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="ftco-section-parallax">
	<div class="parallax-img d-flex align-items-center">
		<div class="container">
			<div class="row d-flex justify-content-center py-5">
				<div class="col-md-7 text-center heading-section ftco-animate">
					<h2>Follow us on / ติดตามเราได้ที่</h2>
					<div class="row d-flex justify-content-center mt-5">
						<div class="col-md-8">
							<form action="#" class="subscribe-form">
								<div class="form-group d-flex">
									<input type="text" class="form-control text-center" value="facebook.com/DuckRiders" placeholder="Enter email address">
									<!-- <input type="submit" value="Subscribe" class="submit px-3"> -->
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<style>
	.w3-button:hover {
		color: #222 !important;
		background-color: #ffa45c !important;
	}

	.w3-button {
		color: #222 !important;
		background-color: #f1f1f1 !important;
		border: none;
		display: inline-block;
		padding: 8px 16px;
		vertical-align: middle;
		overflow: hidden;
		text-decoration: none;
		color: inherit;
		background-color: inherit;
		text-align: center;
		cursor: pointer;
		white-space: nowrap;
	}

	@keyframes fading {
		0% {
			opacity: 0
		}

		100% {
			opacity: 1
		}
	}

	.animate-fading {
		animation: fading 3s;
	}
</style>
<script>
	var slideIndex = 1;
	showDivs(slideIndex);

	function plusDivs(n) {
		showDivs(slideIndex += n);
	}

	function currentDiv(n) {
		showDivs(slideIndex = n);
	}

	setInterval(function() {
		plusDivs(1)
	}, 10000);

	function showDivs(n) {
		var i;
		var x = document.getElementsByClassName("mySlides");
		//   var dots = document.getElementsByClassName("demo");
		if (n > x.length) {
			slideIndex = 1
		}
		if (n < 1) {
			slideIndex = x.length
		}
		for (i = 0; i < x.length; i++) {
			x[i].style.display = "none";
		}
		//   for (i = 0; i < dots.length; i++) {
		//     dots[i].className = dots[i].className.replace(" w3-red", "");
		//   }
		x[slideIndex - 1].style.display = "block";
		//   dots[slideIndex-1].className += " w3-red";
	}
</script>

@endsection