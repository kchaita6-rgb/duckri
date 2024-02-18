<div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel" data-interval="3000">
		<ol class="carousel-indicators">
			<li data-target="#carouselExampleIndicators" data-slide-to="1" class="active"></li>
			<?php for ($i = 2; $i < sizeof($banner); $i++) { ?>
				<li data-target="#carouselExampleIndicators" data-slide-to="<?php echo $i; ?>"></li>
			<?php } ?>
		</ol>
		<div class="carousel-inner">
			<?php for ($i = 1; $i < sizeof($banner); $i++) { ?>
				<div class="carousel-item <?php if($i == 1){ echo 'active'; }else{ echo ''; } ?> ">
					<img class="d-block w-100" src="<?php echo $banner[$i]; ?>" alt="First slide">
					<!-- <img class="d-block w-100" src="/frontend/img/Banner-0<?php echo $i; ?>.jpg" alt="First slide"> -->
				</div>
			<?php } ?>
		  <!-- <div class="carousel-item active">
			<img class="d-block w-100" src="/frontend/img/LINE_ALBUM_2023.9.18_230925.jpg" alt="First slide">
		  </div>
		  <div class="carousel-item">
			<img class="d-block w-100" src="/frontend/img/LINE_ALBUM_2023.9.18_230925.jpg" alt="Second slide">
		  </div>
		  <div class="carousel-item">
			<img class="d-block w-100" src="/frontend/img/LINE_ALBUM_2023.9.18_230925.jpg" alt="Third slide">
		  </div> -->
		</div>
		<a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
		  <span class="carousel-control-prev-icon" aria-hidden="true"></span>
		  <span class="sr-only">Previous</span>
		</a>
		<a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
		  <span class="carousel-control-next-icon" aria-hidden="true"></span>
		  <span class="sr-only">Next</span>
		</a>
	  </div>


	  <script>

$( document ).ready(function() {
	$('.carousel').carousel({
		interval: 3000 * 1
	});
});


	  </script>