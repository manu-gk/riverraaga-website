<!DOCTYPE html>
<html lang="en">
<head>
  <title>Contact - River Raaga</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
<?php include "header-files.php"; ?>



</head>
<body>


<?php include "header.php"; ?>

<div class="activity-page">

<div class="activity-title-wrapper">
<h2>Games and Activities</h2>
<p>Discover a variety of exciting activities at our homestay, designed to delight and engage guests of all ages. From thrilling outdoor adventures to relaxing leisure options, there's something for everyone to enjoy.</p>
</div>

<div class="activity-list-wrapper">
<div class="activity-item">
<img src="img/activity-cricket-icon.png" class="img img-responsive act-icon" />
<p>Cricket</p>
</div>

<div class="activity-item">
<img src="img/activity-volleyball-icon.png" class="img img-responsive act-icon" />
<p>Volleyball</p>
</div>

<div class="activity-item">
<img src="img/activity-tt-icon.png" class="img img-responsive act-icon" />
<p>Table Tennis</p>
</div>


<div class="activity-item">
<img src="img/activity-trampoline-icon.png" class="img img-responsive act-icon" />
<p>Trampoline</p>
</div>

<div class="activity-item">
<img src="img/activity-badminton-icon.png" class="img img-responsive act-icon" />
<p>Badminton</p>
</div>

<div class="activity-item">
<img src="img/activity-cycle-icon.png" class="img img-responsive act-icon" />
<p>Cycling</p>
</div>

<div class="activity-item">
<img src="img/activity-chess-icon.png" class="img img-responsive act-icon" />
<p>Chess</p>
</div>


<div class="activity-item">
<img src="img/activity-carrom-icon.png" class="img img-responsive act-icon" />
<p>Carrom</p>
</div>

<div class="activity-item">
<img src="img/activity-nature-walk-icon.png" class="img img-responsive act-icon" />
<p>Nature Walk</p>
</div>

</div>


<h3 class="activity-section-title" style="display:none;" >For Kids</h3>

<div class="activity-list-wrapper" style="display:none;">
<div class="activity-item">
<img src="img/activity-cricket-icon.png" class="img img-responsive act-icon" />
<p>Cricket</p>
</div>

<div class="activity-item">
<img src="img/activity-cricket-icon.png" class="img img-responsive act-icon" />
<p>Cricket</p>
</div>

<div class="activity-item">
<img src="img/activity-cricket-icon.png" class="img img-responsive act-icon" />
<p>Cricket</p>
</div>


<div class="activity-item">
<img src="img/activity-cricket-icon.png" class="img img-responsive act-icon" />
<p>Cricket</p>
</div>

<div class="activity-item">
<img src="img/activity-cricket-icon.png" class="img img-responsive act-icon" />
<p>Cricket</p>
</div>

<div class="activity-item">
<img src="img/activity-cricket-icon.png" class="img img-responsive act-icon" />
<p>Cricket</p>
</div>

<div class="activity-item">
<img src="img/activity-cricket-icon.png" class="img img-responsive act-icon" />
<p>Cricket</p>
</div>

</div>

<div class="corporate-offer-section">
<a href="contact.php#contactFormDiv">
<img src="img/corporate-banner.png" class="img img-responsive" />
</a>
</div>


<div class="footer-wrapper-main">

<?php include "footer.php"; ?>

</div>


</div>



</body>





<script>
$(document).ready(function(){
	
	$(".header-right .book-now-btn").removeAttr("href");
	$(".header-right .book-now-btn").addClass("btn-booking-secondary");
	
	
	$(".booking-main-right .btn-booking").on("click",function(){
		$("body").addClass("show-menu");
	})
	
	$(".btn-booking-secondary").on("click",function(){
		$("body").addClass("show-menu");
	})
	
	$(".close-booking").on("click",function(){
		$("body").removeClass("show-menu");
	})
	
	$(".room-secondary-slider-img").on("click",function(){
		var cobj = $(this);
		var thumbnailsrc = $(cobj).attr("src");
		$(".room-main-slider-img").attr("src",thumbnailsrc); 
	})
	
})
</script>
</html>
