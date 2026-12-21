/**
 * สคริปต์ UI หลักสำหรับหน้าบ้าน (Frontend) ของเว็บไซต์ Duckriders
 *
 * จัดการเอฟเฟกต์และปฏิสัมพันธ์หลักของเทมเพลต เช่น AOS, Parallax, สไลด์หน้าแรก,
 * Dropdown เมนู, Sticky Navbar, ตัวเลขวิ่ง (Counter), Smooth Scroll และ Popup รูป/วิดีโอ
 */

 // เริ่มต้นไลบรารี AOS สำหรับแอนิเมชันตอนเลื่อนหน้าจอ
 AOS.init({
 	duration: 800,
 	easing: 'slide'
 });

(function($) {

	"use strict";

	// ตรวจจับว่าเป็นอุปกรณ์มือถือหรือไม่จาก User-Agent
	var isMobile = {
		Android: function() {
			return navigator.userAgent.match(/Android/i);
		},
			BlackBerry: function() {
			return navigator.userAgent.match(/BlackBerry/i);
		},
			iOS: function() {
			return navigator.userAgent.match(/iPhone|iPad|iPod/i);
		},
			Opera: function() {
			return navigator.userAgent.match(/Opera Mini/i);
		},
			Windows: function() {
			return navigator.userAgent.match(/IEMobile/i);
		},
			any: function() {
			return (isMobile.Android() || isMobile.BlackBerry() || isMobile.iOS() || isMobile.Opera() || isMobile.Windows());
		}
	};


	// เปิดใช้งานเอฟเฟกต์ Parallax พื้นหลังและองค์ประกอบผ่าน Stellar.js
	$(window).stellar({
    responsive: true,
    parallaxBackgrounds: true,
    parallaxElements: true,
    horizontalScrolling: false,
    hideDistantElements: false,
    scrollProperty: 'scroll'
  });


	// ปรับความสูงของ element คลาส .js-fullheight ให้เท่ากับหน้าจอและอัปเดตเมื่อย่อ/ขยายจอ
	var fullHeight = function() {

		$('.js-fullheight').css('height', $(window).height());
		$(window).resize(function(){
			$('.js-fullheight').css('height', $(window).height());
		});

	};
	fullHeight();

	// ซ่อนตัวหมุนโหลดหน้าเว็บ (#ftco-loader) ทันทีที่สคริปต์ทำงานพร้อม
	var loader = function() {
		setTimeout(function() { 
			if($('#ftco-loader').length > 0) {
				$('#ftco-loader').removeClass('show');
			}
		}, 1);
	};
	loader();

	// เปิดใช้งาน Scrollax สำหรับเอฟเฟกต์การเลื่อน
   $.Scrollax();

	// ตั้งค่า Carousel ด้วย Owl Carousel สำหรับสไลด์หน้าแรกและรีวิวลูกค้า
	var carousel = function() {
		$('.home-slider').owlCarousel({
	    loop:true,
	    autoplay: true,
	    margin:0,
	    animateOut: 'fadeOut',
	    animateIn: 'fadeIn',
	    nav:false,
	    autoplayHoverPause: false,
	    items: 1,
	    navText : ["<span class='ion-md-arrow-back'></span>","<span class='ion-chevron-right'></span>"],
	    responsive:{
	      0:{
	        items:1
	      },
	      600:{
	        items:1
	      },
	      1000:{
	        items:1
	      }
	    }
		});
	
		$('.carousel-testimony').owlCarousel({
			center: true,
			loop: false,
			items:1,
			margin: 30,
			stagePadding: 0,
			nav: false,
			navText: ['<span class="ion-ios-arrow-back">', '<span class="ion-ios-arrow-forward">'],
			responsive:{
				0:{
					items: 1
				},
				600:{
					items: 3
				},
				1000:{
					items: 3
				}
			}
		});

	};
	carousel();

	// เปิด/ปิดเมนู Dropdown ใน Navbar อัตโนมัติเมื่อเอาเมาส์ชี้ (hover)
	$('nav .dropdown').hover(function(){
		var $this = $(this);
		// 	 timer;
		// clearTimeout(timer);
		$this.addClass('show');
		$this.find('> a').attr('aria-expanded', true);
		// $this.find('.dropdown-menu').addClass('animated-fast fadeInUp show');
		$this.find('.dropdown-menu').addClass('show');
	}, function(){
		var $this = $(this);
			// timer;
		// timer = setTimeout(function(){
			$this.removeClass('show');
			$this.find('> a').attr('aria-expanded', false);
			// $this.find('.dropdown-menu').removeClass('animated-fast fadeInUp show');
			$this.find('.dropdown-menu').removeClass('show');
		// }, 100);
	});


	$('#dropdown04').on('show.bs.dropdown', function () {
	  console.log('show');
	});

	// สลับสถานะ Navbar (scrolled / awake / sleep) ตามตำแหน่ง scroll
	// พร้อมเติม padding-top ให้ body เท่าความสูง Navbar กันเนื้อหากระตุก
	var scrollWindow = function() {
		$(window).scroll(function(){
			var $w = $(this),
					st = $w.scrollTop(),
					navbar = $('.ftco_navbar'),
					sd = $('.js-scroll-wrap');

			if (st > 150) {
				if ( !navbar.hasClass('scrolled') ) {
					var navHeight = navbar.outerHeight();
					$('body').css('padding-top', navHeight + 'px');
					navbar.addClass('scrolled');	
				}
			} 
			if (st < 150) {
				if ( navbar.hasClass('scrolled') ) {
					navbar.removeClass('scrolled sleep awake');
					$('body').css('padding-top', '');
				}
			} 
			if ( st > 350 ) {
				if ( !navbar.hasClass('awake') ) {
					navbar.addClass('awake');	
				}
				
				if(sd.length > 0) {
					sd.addClass('sleep');
				}
			}
			if ( st < 350 ) {
				if ( navbar.hasClass('awake') ) {
					navbar.removeClass('awake');
					navbar.addClass('sleep');
				}
				if(sd.length > 0) {
					sd.removeClass('sleep');
				}
			}
		});
	};
	scrollWindow();

	
	// ตัวเลขวิ่ง (Animated Counter) เมื่อเลื่อนมาถึงส่วน #section-counter
	var counter = function() {
		
		$('#section-counter').waypoint( function( direction ) {

			if( direction === 'down' && !$(this.element).hasClass('ftco-animated') ) {

				var comma_separator_number_step = $.animateNumber.numberStepFactories.separator(',')
				$('.number').each(function(){
					var $this = $(this),
						num = $this.data('number');
						console.log(num);
					$this.animateNumber(
					  {
					    number: num,
					    numberStep: comma_separator_number_step
					  }, 7000
					);
				});
				
			}

		} , { offset: '95%' } );

	}
	counter();

	// แสดงแอนิเมชัน (fadeIn/Left/Right/Up) ตามลำดับเมื่อเลื่อนหน้าจอมาถึง .ftco-animate
	var contentWayPoint = function() {
		var i = 0;
		$('.ftco-animate').waypoint( function( direction ) {

			if( direction === 'down' && !$(this.element).hasClass('ftco-animated') ) {
				
				i++;

				$(this.element).addClass('item-animate');
				setTimeout(function(){

					$('body .ftco-animate.item-animate').each(function(k){
						var el = $(this);
						setTimeout( function () {
							var effect = el.data('animate-effect');
							if ( effect === 'fadeIn') {
								el.addClass('fadeIn ftco-animated');
							} else if ( effect === 'fadeInLeft') {
								el.addClass('fadeInLeft ftco-animated');
							} else if ( effect === 'fadeInRight') {
								el.addClass('fadeInRight ftco-animated');
							} else {
								el.addClass('fadeInUp ftco-animated');
							}
							el.removeClass('item-animate');
						},  k * 50, 'easeInOutExpo' );
					});
					
				}, 100);
				
			}

		} , { offset: '95%' } );
	};
	contentWayPoint();


	// เลื่อนหน้าจอแบบนุ่มนวล (Smooth Scroll) สำหรับลิงก์ภายในหน้า (#anchor) และพับเมนูมือถืออัตโนมัติ
	var OnePageNav = function() {
		$(".smoothscroll[href^='#'], #ftco-nav ul li a[href^='#']").on('click', function(e) {
		 	e.preventDefault();

		 	var hash = this.hash,
		 			navToggler = $('.navbar-toggler');
		 	$('html, body').animate({
		    scrollTop: $(hash).offset().top
		  }, 700, 'easeInOutExpo', function(){
		    window.location.hash = hash;
		  });


		  if ( navToggler.is(':visible') ) {
		  	navToggler.click();
		  }
		});
		$('body').on('activate.bs.scrollspy', function () {
		  console.log('nice');
		})
	};
	OnePageNav();


	// เปิด Popup ดูรูปภาพแบบ Gallery และ Popup วิดีโอ/แผนที่ด้วย Magnific Popup
	$('.image-popup').magnificPopup({
    type: 'image',
    closeOnContentClick: true,
    closeBtnInside: false,
    fixedContentPos: true,
    mainClass: 'mfp-no-margins mfp-with-zoom', // ลบ margin ซ้ายขวาเริ่มต้นของ popup
     gallery: {
      enabled: true,
      navigateByImgClick: true,
      preload: [0,1] // โหลดรูปล่วงหน้า 0 รูปก่อนหน้า และ 1 รูปถัดไป
    },
    image: {
      verticalFit: true
    },
    zoom: {
      enabled: true,
      duration: 300 // ถ้าแก้เวลานี้ อย่าลืมแก้ duration ใน CSS ให้ตรงกันด้วย
    }
  });

  $('.popup-youtube, .popup-vimeo, .popup-gmaps').magnificPopup({
    disableOn: 700,
    type: 'iframe',
    mainClass: 'mfp-fade',
    removalDelay: 160,
    preloader: false,

    fixedContentPos: false
  });



	// ปุ่มเลื่อนลง (scroll indicator) พาผู้ใช้ไปยังส่วน .goto-here
	var goHere = function() {

		$('.mouse-icon').on('click', function(event){
			
			event.preventDefault();

			$('html,body').animate({
				scrollTop: $('.goto-here').offset().top
			}, 500, 'easeInOutExpo');
			
			return false;
		});
	};
	goHere();




})(jQuery);

