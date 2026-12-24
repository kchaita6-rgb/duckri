{{-- หน้าติดต่อเรา (Contact Us) — แสดงข้อมูลบริษัท ที่อยู่ แผนที่โรงงาน และช่องทางติดต่อทั้งหมด (โทร, LINE, อีเมล, โซเชียล) (รองรับ Desktop และ Mobile Portrait) --}}
@extends('frontend.layouts.default')
@section('content')
<div class="hero-wrap hero-bread" style="background-image: url('/frontend/img/bg_title.webp');">
  <div class="container">
    <div class="row no-gutters slider-text align-items-center justify-content-center">
      <div class="col-md-9 ftco-animate text-center">
        <p class="breadcrumbs"><span class="mr-2"><a href="/">{{ __('pages.contact.breadcrumb') }}</a></span></p>
        <h1 class="mb-0 bread">{{ __('pages.contact.hero_title') }}</h1>
      </div>
    </div>
  </div>
</div>

<div class="container">
  <div class="row">
    <div class="col-md-12 text-center py-5">
      <!-- <h1 class="f1_color">DUCK RIDERS DEVELOPMENT CO.,LTD.</h1> -->
      <h4 class="f1_color p-0">{{ __('pages.contact.company_name') }}</h4>
      <h4 class="f1_color p-0">{{ __('pages.contact.address_full') }}</h4>
      <div class="dot-1"><i></i></div>
    </div>

 
    <div class="col-md-12 text-center">
      <div class="row">
        <div class="col-md-4 text-center ">
          <p class=" bg-light p-2 br-radius">
            <img class="img-fluid max-width1 pb-2" src="/frontend/phone-call.png" alt="phone-call">
            <br>
            <span class="icon icon-phone"></span> Office: <a href="tel:+6621034404">02-103-4404</a>
            <br>
            <span class="icon icon-phone"></span> Sales: <a href="tel:+66909089678">090-908-9678</a>
          </p>
        </div>

        <div class="col-md-4 text-center">
          <p class=" bg-light p-2 br-radius">
            <img class="img-fluid max-width1 pb-2" src="/frontend/facebook.png" alt="facebook">
            <br>
            <a target="_blank" rel="noopener noreferrer" href="https://www.facebook.com/DuckRiders">DuckRiders</a>
          </p>
        </div>

        <div class="col-md-4 text-center ">
          <p class=" bg-light p-2 br-radius">
            <img class="img-fluid max-width1 pb-2" src="/frontend/line.png" alt="line">
            <br>
            <a href="https://lin.ee/K5zaQxBb" target="_blank" rel="noopener noreferrer">@duckriders (090-908-9678)</a>
          </p>
        </div>
      </div>
    </div>


    <div class="col-md-12">
      <div class="row bg-light p-2 br-radius mx-0">

        <div class="col-12 col-md-6 col-lg-3 text-center p-4">
          <img src="/frontend/img/p12.png" width="100%" alt="Duck Riders Logo" data-src="/frontend/img/p12.png" class="img-fluid lazy loaded" data-was-processed="true">
        </div>

        <div class="col-12 col-md-6 col-lg-3 p-2">
          <p class="font-weight-bold mb-2">{{ __('pages.contact.company_name') }}</p>
          <p class="mb-2">
            <span class="icon icon-map-marker"></span>
            {!! __('pages.contact.address_short_en') !!}
          </p>
          <p class="mb-0">
            <span class="icon icon-envelope"></span>
            <a href="mailto:center@duckriders.co.th">center@duckriders.co.th</a>
          </p>
        </div>

        <div class="col-12 col-md-6 col-lg-3 p-2">
          <p class="font-weight-bold mb-2">{{ __('pages.contact.contact_heading') }}</p>
          <p class="mb-1"><a target="_blank" rel="noopener noreferrer" href="https://www.facebook.com/DuckRiders"><img src="/frontend/img/facebook.png" width="16" height="16" alt="Facebook" class="lazy loaded"> DuckRiders</a></p>
          <p class="mb-1"><a href="https://lin.ee/K5zaQxBb" target="_blank" rel="noopener noreferrer"><img src="/frontend/img/line.png" width="16" height="16" alt="Line" class="lazy loaded"> @duckriders (090-908-9678)</a></p>
          <p class="mb-1"><a target="_blank" rel="noopener noreferrer" href="https://www.youtube.com/@DUCKRIDERSOFFICIAL"><img src="/frontend/img/youtube.png" width="16" height="16" alt="YouTube" class="lazy loaded"> @DUCKRIDERSOFFICIAL</a></p>
          <p class="mb-0"><a target="_blank" rel="noopener noreferrer" href="https://www.tiktok.com/@duckridersofficial"><img src="/frontend/img/tik-tok.png" width="16" height="16" alt="TikTok" class="lazy loaded"> @duckridersofficial</a></p>
        </div>

        <div class="col-12 col-md-6 col-lg-3 p-2">
          <p class="font-weight-bold mb-2"><span class="icon icon-map-marker"></span> {{ __('pages.contact.map_heading') }}</p>
          <iframe
            title="Duck Riders Development Co., Ltd. Google Map"
            src="https://maps.google.com/maps?q=13.6249192,100.646068+(Duck+Riders+Development+Co.,+Ltd.)&hl={{ dr_locale() }}&z=16&output=embed"
            width="100%"
            height="200"
            style="width: 100%; height: 200px; border: 0; border-radius: 6px; background: #e9ecef;"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"></iframe>
          <div class="mt-2 text-right">
            <a href="https://www.google.com/maps/search/?api=1&query=13.6249192,100.646068" target="_blank" rel="noopener noreferrer" class="small">{{ __('pages.contact.open_maps') }}</a>
          </div>
        </div>
     
      </div>
    </div>



    


    <!-- <div class="col-md-12 text-center">
      <div class="row">
        <div class="col-md-4 text-center p-2">
          <p class="p-2 bg-light"><span class="icon icon-map-marker"></span> 
          <span>57/2 Moo 2, Bangkeaw, Bangplee, Samutprakarn, Thailand 10540</span>
</br>
<span>Phone:</span> <span class="icon icon-phone"></span><a href="tel://+6627537832"> 02-103-4404</a>
        </p>

        </div>

        <div class="col-md-4 text-center p-2">
        <p  class="p-2 bg-light"><span class="icon icon-map-marker"></span> 
          <span>{{ __('frontend.footer.address') }}</span>
          </br>
          <span>{{ dr_is_en() ? 'Tel:' : 'โทร:' }}</span> <span class="icon icon-phone"></span><a href="tel://+6627537832"> 02-103-4404</a>


        </p>
        </div>

        <div class="col-md-4 text-center p-2">
        <p  class="p-2 bg-light"> 
          
        <span class="icon icon-envelope"></span>  center@duckriders.co.th
        </br>
          <span>
            <img src="/frontend/img/facebook-icon.png" data-src="/frontend/img/facebook-icon.png" class="lazy loaded" data-was-processed="true"> 
            Facebook:</span><a target="_blank" rel="noopener noreferrer" href="https://www.facebook.com/DuckRiders"> Link</a>
          </br>
          <span>
          <img src="/frontend/img/line-icon.png" data-src="/frontend/img/line-icon.png" class="lazy loaded" data-was-processed="true"> 
          Line:</span> @duckriders
        </p>
        </div>


      </div>
    </div> -->

    <!-- <div class="col-md-12 text-center">
      <p  class="p-2 bg-light">

          <span>Email:</span> center@duckriders.co.th , sales@duckriders.co.th
          </br>
          <span>Facebook:</span>DuckRiders
          </br>
          <span>Line:</span>DuckRiders
        </p>
    </div> -->

    <div class="col-md-12 text-center">
      <img style="width:100%;" src="/frontend/img/map.png">
    </div>
    <!-- <div class="col-md-6 text-center">
      <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15510.15762912053!2d100.646068!3d13.6249192!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x311d5f1246f2fcfd%3A0x455f5912a4bbbd6c!2sDuck%20Riders%20Development.co.%2Cltd!5e0!3m2!1sth!2sth!4v1699243100439!5m2!1sth!2sth" 
        style="width:100%;
            min-height: 400px;
         border:0;" 
        allowfullscreen="" 
        loading="lazy" 
        referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div> -->





  </div>
</div>




<!-- <section class="ftco-section contact-section p-0">
  <div class="container">
    <div class="row block-9">
      <div class="col-md-12 order-md-last d-flex">
        <form action="#" class="bg-white p-5 contact-form">
          <div class="form-group">
            <input type="text" class="form-control" placeholder="Your Name">
          </div>
          <div class="form-group">
            <input type="text" class="form-control" placeholder="Your Email">
          </div>
          <div class="form-group">
            <input type="text" class="form-control" placeholder="Subject">
          </div>
          <div class="form-group">
            <textarea name="" id="" cols="30" rows="7" class="form-control" placeholder="Message"></textarea>
          </div>
          <div class="form-group">
            <input type="submit" value="Send Message" class="btn btn-primary py-3 px-5">
          </div>
        </form>

      </div>
    </div>
  </div>
</section> -->
<style>
  .max-width1{
    max-width: 70px;
  }
  .br-radius{
    border-radius: 10px;
  }
</style>
@endsection

@section('mobile_portrait_content')
	{{-- 1. Dark Navy Hero Card --}}
	<section class="dr-mp-navy-card" style="display: flex; flex-direction: column; gap: 6px;">
		<span class="dr-mp-badge-emerald" style="align-self: flex-start;">{{ __('pages.contact.mp_kicker') }}</span>
		<h1 style="margin: 0; font-size: 21px; font-weight: 700; color: #ffffff;">{{ __('pages.contact.mp_title') }}</h1>
		<p style="margin: 0; font-size: 12px; color: #eff1f0; line-height: 1.45;">
			{{ __('pages.contact.mp_subtitle') }}
		</p>
	</section>

	{{-- 2. Quick 3 Contact Cards --}}
	<section aria-label="{{ __('pages.contact.contact_heading') }}" style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 8px;">
		<a href="tel:+66909089678" class="dr-mp-card" style="padding: 10px 6px; text-decoration: none; display: flex; flex-direction: column; align-items: center; text-align: center; gap: 6px;">
			<img src="/frontend/phone-call.png" alt="Phone" style="width: 28px; height: 28px; object-fit: contain;">
			<span style="font-size: 11px; font-weight: 700; color: #191c1c;">{{ __('pages.contact.mp_call_now') }} (Sales)</span>
			<span class="dr-mp-tabular" style="font-size: 10.5px; color: #005f2e; font-weight: 600;">090-908-9678</span>
		</a>
		<a href="https://web.facebook.com/DuckRiders" target="_blank" rel="noopener noreferrer" class="dr-mp-card" style="padding: 10px 6px; text-decoration: none; display: flex; flex-direction: column; align-items: center; text-align: center; gap: 6px;">
			<img src="/frontend/facebook.png" alt="Facebook" style="width: 28px; height: 28px; object-fit: contain;">
			<span style="font-size: 11px; font-weight: 700; color: #191c1c;">Facebook</span>
			<span style="font-size: 10.5px; color: #005f2e; font-weight: 600;">DuckRiders</span>
		</a>
		<a href="https://lin.ee/K5zaQxBb" target="_blank" rel="noopener noreferrer" class="dr-mp-card" style="padding: 10px 6px; text-decoration: none; display: flex; flex-direction: column; align-items: center; text-align: center; gap: 6px;">
			<img src="/frontend/line.png" alt="LINE" style="width: 28px; height: 28px; object-fit: contain;">
			<span style="font-size: 11px; font-weight: 700; color: #191c1c;">LINE Official</span>
			<span style="font-size: 10px; color: #005f2e; font-weight: 600; line-height: 1.25;">@duckriders<br>090-908-9678</span>
		</a>
	</section>

	{{-- 3. Company Details & Bilingual Addresses --}}
	<section aria-label="{{ __('pages.contact.company_name') }}" class="dr-mp-card" style="padding: 12px; display: flex; flex-direction: column; gap: 10px;">
		<div style="display: flex; align-items: center; gap: 12px;">
			<img src="/frontend/img/p12.png" alt="Duck Riders Development Co., Ltd." style="width: 72px; height: 72px; object-fit: contain; border-radius: 10px; background: #f2f4f3; padding: 6px; flex-shrink: 0;">
			<div>
				<span class="dr-mp-mono" style="font-size: 10px; font-weight: 700; color: #005f2e;">DUCK RIDERS DEVELOPMENT CO., LTD.</span>
				<h2 style="margin: 2px 0 0; font-size: 15px; font-weight: 700; color: #191c1c;">{{ __('pages.contact.company_name') }}</h2>
			</div>
		</div>
		<div class="dr-mp-card-low" style="padding: 10px; border-radius: 10px; display: flex; flex-direction: column; gap: 6px; font-size: 12px; color: #191c1c; line-height: 1.55;">
			<div>
				<strong style="color: #005f2e;">{{ __('pages.contact.mp_addr_th_label') }}</strong> 57/2 หมู่ 2 ตำบลบางแก้ว อำเภอบางพลี จังหวัดสมุทรปราการ 10540
			</div>
			<div style="border-top: 1px dashed #becabc; padding-top: 6px;">
				<strong style="color: #005f2e;">{{ __('pages.contact.mp_addr_en_label') }}</strong> 57/2 Moo 2, Bangkaew, Bangphli, Samutprakarn 10540, Thailand
			</div>
			<div style="border-top: 1px dashed #becabc; padding-top: 6px;">
				<strong style="color: #005f2e;">{{ __('pages.contact.mp_hours_label') }}</strong> {{ __('pages.contact.mp_hours_val') }}
			</div>
		</div>
	</section>

	{{-- 4. Direct Contact Channels --}}
	<section aria-label="{{ __('pages.contact.contact_heading') }}" style="display: flex; flex-direction: column; gap: 8px;">
		<a href="tel:+6621034404" class="dr-mp-card" style="padding: 12px; display: flex; align-items: center; gap: 12px; text-decoration: none;">
			<div class="dr-mp-mint-circle" style="width: 42px; height: 42px;">
				<span class="material-symbols-outlined" style="font-size: 21px;" aria-hidden="true">call</span>
			</div>
			<div style="display: flex; flex-direction: column;">
				<span style="font-size: 11px; font-weight: 600; color: #3f493f;">{{ __('pages.contact.mp_tel_label') }}</span>
				<span class="dr-mp-tabular" style="font-size: 16px; font-weight: 700; color: #191c1c;">02-103-4404</span>
			</div>
		</a>

		<a href="tel:+66909089678" class="dr-mp-card" style="padding: 12px; display: flex; align-items: center; gap: 12px; text-decoration: none;">
			<div class="dr-mp-mint-circle" style="width: 42px; height: 42px;">
				<span class="material-symbols-outlined" style="font-size: 21px;" aria-hidden="true">support_agent</span>
			</div>
			<div style="display: flex; flex-direction: column;">
				<span style="font-size: 11px; font-weight: 600; color: #3f493f;">{{ __('pages.contact.mp_sales_tel_label') }}</span>
				<span class="dr-mp-tabular" style="font-size: 16px; font-weight: 700; color: #005f2e;">090-908-9678</span>
			</div>
		</a>

		<a href="https://lin.ee/K5zaQxBb" target="_blank" rel="noopener noreferrer" class="dr-mp-card" style="padding: 12px; display: flex; align-items: center; gap: 12px; text-decoration: none;">
			<div class="dr-mp-mint-circle" style="width: 42px; height: 42px;">
				<span class="material-symbols-outlined" style="font-size: 21px;" aria-hidden="true">chat</span>
			</div>
			<div style="display: flex; flex-direction: column;">
				<span style="font-size: 11px; font-weight: 600; color: #3f493f;">{{ __('pages.contact.mp_line_label') }}</span>
				<span style="font-size: 15px; font-weight: 700; color: #005f2e;">@duckriders (090-908-9678)</span>
			</div>
		</a>

		<a href="mailto:center@duckriders.co.th" class="dr-mp-card" style="padding: 12px; display: flex; align-items: center; gap: 12px; text-decoration: none;">
			<div class="dr-mp-mint-circle" style="width: 42px; height: 42px;">
				<span class="material-symbols-outlined" style="font-size: 21px;" aria-hidden="true">mail</span>
			</div>
			<div style="display: flex; flex-direction: column;">
				<span style="font-size: 11px; font-weight: 600; color: #3f493f;">{{ __('pages.contact.mp_email_label') }}</span>
				<span style="font-size: 15px; font-weight: 700; color: #191c1c;">center@duckriders.co.th</span>
			</div>
		</a>
	</section>

	{{-- 5. Factory Map & Navigation Card --}}
	<section aria-label="{{ __('pages.contact.mp_map_title') }}" class="dr-mp-card" style="display: flex; flex-direction: column; gap: 10px;">
		<div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
			<div>
				<h2 style="margin: 0; font-size: 15.5px; font-weight: 700; color: #191c1c;">{{ __('pages.contact.mp_map_title') }}</h2>
				<span class="dr-mp-mono" style="font-size: 11px; color: #005f2e;">13.6249° N, 100.6461° E</span>
			</div>
			<a href="https://www.google.com/maps/search/?api=1&query=13.6249192,100.646068" target="_blank" rel="noopener noreferrer" class="dr-mp-btn-emerald" style="padding: 6px 12px; font-size: 11.5px;">
				<span class="material-symbols-outlined" style="font-size: 15px;" aria-hidden="true">directions</span>
				<span>{{ __('pages.contact.mp_map_btn') }}</span>
			</a>
		</div>

		<img src="/frontend/img/map.png" alt="{{ __('pages.contact.mp_map_title') }}" style="width: 100%; border-radius: 10px; border: 1px solid #becabc; background: #f2f4f3;">

		<div style="border-radius: 10px; overflow: hidden; border: 1px solid #becabc; background: #f2f4f3;">
			<iframe
				title="Duck Riders Development Co., Ltd. Google Map"
				src="https://maps.google.com/maps?q=13.6249192,100.646068+(Duck+Riders+Development+Co.,+Ltd.)&hl={{ dr_locale() }}&z=16&output=embed"
				width="100%"
				height="190"
				style="width: 100%; height: 190px; border: 0; display: block; background: #f2f4f3;"
				allowfullscreen=""
				loading="lazy"
				referrerpolicy="no-referrer-when-downgrade"></iframe>
		</div>
	</section>

	{{-- 6. Social Channels --}}
	<section class="dr-mp-card" style="display: flex; flex-direction: column; gap: 8px;">
		<h2 style="margin: 0; font-size: 15px; font-weight: 700; color: #191c1c;">{{ __('pages.contact.mp_social_title') }}</h2>
		<div class="dr-mp-grid-2">
			<a href="https://web.facebook.com/DuckRiders" target="_blank" rel="noopener noreferrer" class="dr-mp-btn-outline-emerald" style="justify-content: flex-start; padding: 8px 10px; font-size: 12px;">Facebook • DuckRiders</a>
			<a href="https://lin.ee/K5zaQxBb" target="_blank" rel="noopener noreferrer" class="dr-mp-btn-outline-emerald" style="justify-content: flex-start; padding: 8px 10px; font-size: 11.5px;">LINE • @duckriders (090-908-9678)</a>
			<a href="https://www.youtube.com/@DUCKRIDERSOFFICIAL" target="_blank" rel="noopener noreferrer" class="dr-mp-btn-outline-emerald" style="justify-content: flex-start; padding: 8px 10px; font-size: 12px;">YouTube Official</a>
			<a href="https://www.tiktok.com/@duckridersofficial" target="_blank" rel="noopener noreferrer" class="dr-mp-btn-outline-emerald" style="justify-content: flex-start; padding: 8px 10px; font-size: 12px;">TikTok Official</a>
		</div>
	</section>
@endsection