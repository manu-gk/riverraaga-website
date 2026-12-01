

<div class="header-wrapper">
<div class="header-left">
<a href="tel:9480888588" class="header-call-btn"><img src="img/header-phone-icon.png" class="img img-responsive" /> 9480888588 / 9880888588</a>
</div>
<div class="header-middle">
<a href="index.php" class="header-logo"><img src="img/logo.png" class="header-logo" /></a>
</div>
<div class="header-right">
<img src="img/kstdc-logo.svg" class="img img-responsive kstdc-logo desktop-only" />
<a href="booking.php" class="btn btn-outline book-now-btn btn-booking-secondary">BOOK NOW</a>
<a class="menu-btn"><img src="img/ham-icon.png" class="img img-responsive" /> MENU</a>
</div>
</div>

<div class="ham-menu">
<img src="img/close-mark.png" class="img img-responsive ham-menu-close" />
<div class="ham-content">
<ul>
<li><a href="booking.php">Book your stay</a></li>
<li><a href="activities.php" >Activities</a></li>
<li><a href="contact.php">Contact</a></li>
<li style="display:none;"><a href="#" >About Us</a></li>
<li><a href="https://www.instagram.com/riverraaga/" target="_blank">Instagram</a></li>
</ul>
</div>
</div>

<script>
$(document).ready(function(){
	
	$(".menu-btn").on("click",function(){
		
		$("body").addClass("ham-menu-show");
		
	})
	
	$(".ham-menu-close").on("click",function(){
		$("body").removeClass("ham-menu-show");
	})
	
})
</script>