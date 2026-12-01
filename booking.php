<!DOCTYPE html>
<html lang="en">
<head>
  <title>Booking - River Raaga</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php include "header-files.php"; ?>



</head>
<body>


<?php include "header.php"; ?>

<div class="booking-page">

<div class="booking-main-wrapper">
<div class="booking-main-left">
<div class="booking-room-main-slider">
<div class="uk-position-relative uk-visible-toggle uk-light" tabindex="-1" uk-slider>

    <div class="uk-slider-items uk-child-width-1-1 uk-child-width-1-1@s uk-child-width-1-1@m">
	
	
	<?php
	$directory = "img/rooms";
	$images = glob($directory . "/*.png");
	$i=1;
	//echo "tttt";
	foreach($images as $image)
	{
		
		echo "<div>
            <div class='uk-panel'>
                <img src='".$image."' class='img img-responsive room-main-slider-img' >
            </div>
        </div>";
		
	?>
	
	<?php } ?>
	
	
        
    </div>

    <a class="uk-position-center-left uk-position-small uk-hidden-hover" href uk-slidenav-previous uk-slider-item="previous"></a>
    <a class="uk-position-center-right uk-position-small uk-hidden-hover" href uk-slidenav-next uk-slider-item="next"></a>

</div>

</div>

<div class="booking-room-secondary-slider">



	
	

<div class="uk-position-relative uk-visible-toggle uk-light" tabindex="-1" uk-slider>

    <div class="uk-slider-items uk-child-width-1-2 uk-child-width-1-3@m uk-grid">
	
	
	<?php
	$directory = "img/rooms";
	$images = glob($directory . "/*.png");
	$i=1;
	//echo "tttt";
	foreach($images as $image)
	{
		
		echo "<div>
            <div class='uk-panel'>
                <img src='".$image."' class='img img-responsive room-secondary-slider-img' >
            </div>
        </div>";
		
	?>
	
	<?php } ?>
	
		
	
    
    </div>

    <a class="uk-position-center-left uk-position-small uk-hidden-hover" href uk-slidenav-previous uk-slider-item="previous"></a>
    <a class="uk-position-center-right uk-position-small uk-hidden-hover" href uk-slidenav-next uk-slider-item="next"></a>

</div>


</div>

</div>
<div class="booking-main-right">
<h2 class="room-booking-title">Room Booking</h2>
<div class="accomodation-capacity">
<div class="total-room">
<img src="img/room-icon.png" /> <span>3 Rooms</span>
</div>
<div class="total-people">
<img src="img/people-icon.png" /> <span>16 Adults</span>
</div>
</div>
<p class="room-booking-description">
Immerse yourself in the tranquility of nature at our riverside homestay, nestled beside the serene Tunga River. Enjoy the soothing sounds of flowing water as you relax in our cozy, well-appointed spaces. Perfect for a peaceful getaway or a nature-filled adventure, our homestay offers a unique blend of comfort and natural beauty
</p>
<p class="booking-price">2500 Rs / Night <span>For Adults</span></p>
<p class="booking-perk">Inclusive of Unlimited Buffet Meals, Breakfast and Snacks</span></p>
<button class="btn btn-green btn-booking">BOOK NOW</button>
</div>
</div>

<div class="booking-room-tariff">
<div class="booking-room-tariff-title">
<div class="booking-room-tariff-title-left">
<h2>Room and Tariff</h2>
</div>
<div class="booking-room-tariff-title-right">
<p>Experience comfort and serenity at an affordable rate with our competitive room tariffs. Enjoy exceptional hospitality and beautiful riverside views without breaking the bank.</p>
</div>

</div>

<div class="room-tariff-div">


<div class="tariff-div pink-div">
<div class="tariff-div-content">

<p class="tariff-title">Lunch, Dinner and Stay for Night, Breakfast</p>

<ul class="room-facilities">
<li><img src="img/check-mark-icon.png" class="img img-responsive" />Check in at 1 PM</li>
<li><img src="img/check-mark-icon.png" class="img img-responsive" />Snacks</li>
<li><img src="img/check-mark-icon.png" class="img img-responsive" />Dinner</li>
<li><img src="img/check-mark-icon.png" class="img img-responsive" />Campfire</li>
<li><img src="img/check-mark-icon.png" class="img img-responsive" />Breakfast</li>

</ul>

</div>

<p class="tariff-div-price">2500 Rs / Night</p>

</div>


</div>

</div>


<div class="discover-amenities">
<div class="discover-left">
<h2>Discover Our Amenities</h2>
<p>Enjoy modern amenities with a touch of homely comfort at our riverside retreat.</p>
</div>
<div class="discover-right">
<div class="amenity-list">
<div class="amenity-box">
<img src="img/room-amm-icon.png" class="img img-responsive amm-icon" />
Comfort
</div>

<!-- <div class="amenity-box">
<img src="img/wifi-amm-icon.png" class="img img-responsive amm-icon" />
WiFi
</div> -->

<div class="amenity-box">
<img src="img/hotwater-amm-icon.png" class="img img-responsive amm-icon" />
Hot Water
</div>

<div class="amenity-box">
<img src="img/campfire-amm-icon.png" class="img img-responsive amm-icon" />
Campfire
</div>

<div class="amenity-box">
<img src="img/parking-amm-icon.png" class="img img-responsive amm-icon" />
Free Parking
</div>

<div class="amenity-box">
<img src="img/buffet-amm-icon.png" class="img img-responsive amm-icon" />
Buffet
</div>


<div class="amenity-box">
<img src="img/balcony-amm-icon.png" class="img img-responsive amm-icon" />
Private Balcony
</div>

<div class="amenity-box">
<img src="img/tv-amm-icon.png" class="img img-responsive amm-icon" />
Television
</div>

</div>
</div>
</div>

<div class="footer-wrapper-main">

<?php include "footer.php"; ?>

</div>


</div>



<div class="booking-menu">
<div class="booking-content">
<h3 class="booking-form-title">Send an enquiry and we will get back with
confirmation and details</h3>

<div class="form-group">
<label>Name</label>
<input type="text" class="form-control" placeholder="Name" id="name" />
</div>

<div class="form-group">
<label>Phone</label>
<input type="number" class="form-control" placeholder="Phone" id="phone" />
</div>

<div class="two-col-form">

<div class="form-group">
<label>From Date</label>
<input type="date" class="form-control" value="<?php echo date('Y-m-d'); ?>"  id="fdate" />
</div>


<div class="form-group">
<label>To Date</label>
<input type="date" class="form-control" value="<?php echo date('Y-m-d'); ?>"  id="tdate" />
</div>



</div>

<div class="form-group">
<label>Adults</label>
<select class="form-control" id="apax" >
<option>1</option>
<option>2</option>
<option>3</option>
<option>4</option>
<option>5</option>
<option>6</option>
<option>7</option>
<option>8</option>
<option>More than 8</option>

</select>
</div>

<div class="form-group">
<label>Kids</label>
<select class="form-control" id="kpax" >
<option>0</option>
<option>1</option>
<option>2</option>
<option>3</option>
<option>4</option>
<option>5</option>
<option>6</option>
<option>7</option>
<option>8</option>
<option>More than 8</option>
</select>
</div>

<div class="form-group">
<button class="btn btn-booking" id="submitBooking" >Submit Enquiry</button>
</div>

<div class="form-group">
<a class="close-booking">Close</a>
</div>

</div>
</div>





</body>





<script>
$(document).ready(function(){
	
	var now = new Date(),
    // minimum date the user can choose, in this case now and in the future
    minDate = now.toISOString().substring(0,10);

	$('#fdate').prop('min', minDate);
	$('#tdate').prop('min', minDate);



	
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
	
	$("#submitBooking").on("click",function(){
		
		var name = $("#name").val();
		var phone = $("#phone").val();
		var fdate = $("#fdate").val();
		var fdateTS = new Date(fdate).getTime();
		var tdate = $("#tdate").val();
		var tdateTS = new Date(tdate).getTime();
		var apax = $("#apax").val();
		var kpax = $("#kpax").val();
		
		
		
		if(name == "" || phone == "" ) {
			alertify.set('notifier','position', 'top-center');
			alertify.error("Please enter all mandatory fields");
		}
		else {
			if(tdate < fdate) {
			alertify.set('notifier','position', 'top-center');
			alertify.error("To Date cannot be lesser than from date");
			}
			else {
				
				var dataString = 'name='+name+"&phone="+phone+"&fdateTS="+fdateTS+"&tdateTS="+tdateTS+"&apax="+apax+"&kpax="+kpax;
			   $.ajax({
				type: "POST",
				url: "saveBookingController.php",
				data: dataString,
				cache: false,
				success: function(data){
					if(data == "success") {
					
					alertify.set('notifier','position', 'top-center');
					var msg = alertify.success("We have recieved your request and we will get back at the earliest",4);
					
					msg.callback = function() {
						
											//$sql3 = "INSERT INTO bookingMaster VALUES (NULL, '$name','$dateofbooking','$pax','$comments','$stayduration','$phone')";

										var dataString = 'name='+name+"&phone="+phone+"&fdateTS="+fdateTS+"&tdateTS="+tdateTS+"&apax="+apax+"&kpax="+kpax;
										   $.ajax({
											type: "POST",
											url: "https://advitize.in/websites/rrapp/saveDatafromWebsite.php",
											data: dataString,
											cache: false,
											success: function(data){
												if(data == "success") {
												
											//	window.location.reload();

												//alertify.set('notifier','position', 'top-center');
												//var msg = alertify.success("We have recieved your request and we will get back at the earliest",4);
												//msg.callback = function() {
													
													
												//}
												
												

												
												}
											}
											}); 
							
						
					}
					
					

					
					}
				}
				}); 
				
				
				
			}
		}
		
		
	})
	
})
</script>
</html>
