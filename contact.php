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

<div class="contact-page">

<div class="contact-main-content">
<h2 class="contact-title">We are here</h2>
<h2 class="contact-address">#290, Bheemana Honda, Gajanuru </br> Shivamogga</h2>
<a class="btn btn-orange" >FIND ON MAP</a>
</div>

<div class="contact-methods">
<div class="contact-method-box">
<img src="img/makeacall-orange-icon.png" class="img img-responsive" />
<p class="contact-method-title">Make a Call</p>
<p class="contact-method-caption">Feel free to conact us for anything</p>
<a href="tel:+91-9480888588" class="contact-phone">+91-9480888588</a>
</div>

<div class="contact-method-box">
<img src="img/sendmail-orange-icon.png" class="img img-responsive" />
<p class="contact-method-title">Send a Mail</p>
<p class="contact-method-caption">Send an email for all queries</p>
<a href="mailto:info@riverraaga.com" class="contact-email">info@riverraaga.com</a>
</div>


<div class="contact-method-box">
<img src="img/whatsapp-orange-icon.png" class="img img-responsive" />
<p class="contact-method-title">Whatsapp</p>
<p class="contact-method-caption">Love to chat online we just a "Hi" away</p>
<a  href="whatsapp://send?phone=9480888588&text=Hello%2C%20River Raaga!" class="contact-whatsapp">+91-9480888588</a>
</div>

</div>

<div class="contact-form" id="contactFormDiv">

<div class="contact-form-box">
<h2>Send your message</h2>
<div class="contact-form-content">
<div class="form-group">
<label>Name</label>
<input type="text" class="form-control" id="contact_name" placeholder="Name" />
</div>

<div class="form-group">
<label>Phone</label>
<input type="text" class="form-control" id="contact_phone" placeholder="Phone" />
</div>

<div class="form-group">
<label>Message</label>
<textarea class="form-control contact-msg" id="contact_msg" placeholder="Corporate Outing, Family Outing, Looking for Celebrations" >
</textarea>
</div>

<div class="form-group">
<button class="btn btn-send-msg">SEND MESSAGE</button>
</div>

</div>
</div>

<div class="frequent-contacts">
<div class="frequent-contact">
<p class="frequent-contact-method">Booking, Enquiry and Collab</p>
<a href="tel:+91-9480888588" class="frequent-phone"></a>
<a href="mailo:info@riverraaga.com" class="frequent-email">info@riverraaga.com</a>
</div>




</div>


</div>

<div class="footer-wrapper-main">

<?php include "footer.php"; ?>

</div>


</div>



</body>





<script>
$(document).ready(function(){
	
	
	
	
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
	
	$(".btn-send-msg").on("click",function(){
		var name = $("#contact_name").val();
		var phone = $("#contact_phone").val();
		var  msg = $("#contact_msg").val();
		
		
		if(name == "" || phone == "" || msg == "" ) {
			alertify.set('notifier','position', 'top-center');
			alertify.error("Please enter all mandatory fields");
					
		}
		else {
			
			var dataString = 'name='+name+"&phone="+phone+"&msg="+msg;
			   $.ajax({
				type: "POST",
				url: "saveContactMsgController.php",
				data: dataString,
				cache: false,
				success: function(data){
					if(data == "success") {
					
					alertify.set('notifier','position', 'top-center');
					var msg = alertify.success("We have recieved your message and we will get back at the earliest",4);
					msg.callback = function() {
						
					window.location.reload();
						
					}
					
					

					
					}
				}
				}); 
				
				
		}
		
		
				
				
	})
	
})
</script>
</html>
