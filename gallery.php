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

<div class="activity-page gallery-page">

<div class="activity-title-wrapper gallery-title-wrapper">
<h2>Gallery</h2>
<p>Explore our stunning homestay through these captivating photos. From Comfortable rooms and amenities to breathtaking natural beauty, see why River Raaga is the ultimate destination for your next getaway. Every corner of our home is designed to offer you an unforgettable experience</p>
</div>

<div class="gallery-wrapper">


<div class="gallery-main-image">
</div>
<div class="gallery-images">

<!-- Images used to open the lightbox -->
<div class="row">

<?php

$directory = "img/gallery";
$images = glob($directory . "/*.JPG");
$i=1;
foreach($images as $image)
{
  //echo $image;
  
  echo "<div class='column'>
    <img src='".$image."' onclick='openModal();currentSlide(".$i.")' class='hover-shadow'>
  </div>";
  
  $i++;
}


?>


</div>

<!-- The Modal/Lightbox -->
<div id="myModal" class="modal">
  <span class="close cursor" onclick="closeModal()">&times;</span>
  <div class="modal-content">
  
  <?php

$directory = "img/gallery";
$images = glob($directory . "/*.JPG");
$i=1;
foreach($images as $image)
{
	

	echo "<div class='mySlides'>
      <div class='numbertext'>1 / 4</div>
    <img src='".$image."' style='width:100%'>
    </div>";
	
}

	?>
    

    <!-- Next/previous controls -->
    <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
    <a class="next" onclick="plusSlides(1)">&#10095;</a>

    <!-- Caption text -->
	
	

    <div class="caption-container">
      <p id="caption"></p>
    </div>
	

    
  </div>
</div>


</div>
</div>

<div class="corporate-offer-section">
<a>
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

<style>
.gallery-images .row > .column {
  padding: 0 8px;
}

.gallery-images .row:after {
  content: "";
  display: table;
  clear: both;
}

/* Create four equal columns that floats next to eachother */
.gallery-images .column {
  float: left;
  width: 25%;
}

/* The Modal (background) */
.gallery-images .modal {
  display: none;
  position: fixed;
  z-index: 1;
  padding-top: 100px;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  overflow: auto;
  background-color: black;
}

/* Modal Content */
.gallery-images .modal-content {
  position: relative;
  background-color: #fefefe;
  margin: auto;
  padding: 0;
  width: 90%;
  max-width: 1200px;
}

/* The Close Button */
.gallery-images .close {
  color: white;
  position: absolute;
  top: 10px;
  right: 25px;
  font-size: 35px;
  font-weight: bold;
}

.gallery-images .close:hover,
.gallery-images .close:focus {
  color: #999;
  text-decoration: none;
  cursor: pointer;
}

/* Hide the slides by default */
.gallery-images .mySlides {
  display: none;
}

/* Next & previous buttons */
.gallery-images .prev,
.gallery-images .next {
  cursor: pointer;
  position: absolute;
  top: 50%;
  width: auto;
  padding: 16px;
  margin-top: -50px;
  color: white;
  font-weight: bold;
  font-size: 20px;
  transition: 0.6s ease;
  border-radius: 0 3px 3px 0;
  user-select: none;
  -webkit-user-select: none;
}

/* Position the "next button" to the right */
.gallery-images .next {
  right: 0;
  border-radius: 3px 0 0 3px;
}

/* On hover, add a black background color with a little bit see-through */
.gallery-images .prev:hover,
.gallery-images .next:hover {
  background-color: rgba(0, 0, 0, 0.8);
}

/* Number text (1/3 etc) */
.gallery-images .numbertext {
  color: #f2f2f2;
  font-size: 12px;
  padding: 8px 12px;
  position: absolute;
  top: 0;
}

/* Caption text */
.gallery-images .caption-container {
  text-align: center;
  background-color: black;
  padding: 2px 16px;
  color: white;
}

.gallery-images img.demo {
  opacity: 0.6;
}

.gallery-images .active,
.demo:hover {
  opacity: 1;
}

.gallery-images img.hover-shadow {
  transition: 0.3s;
}

.gallery-images .hover-shadow:hover {
  box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
}

</style>

<script>
// Open the Modal
function openModal() {
  document.getElementById("myModal").style.display = "block";
}

// Close the Modal
function closeModal() {
  document.getElementById("myModal").style.display = "none";
}

var slideIndex = 1;
showSlides(slideIndex);

// Next/previous controls
function plusSlides(n) {
  showSlides(slideIndex += n);
}

// Thumbnail image controls
function currentSlide(n) {
  showSlides(slideIndex = n);
}

function showSlides(n) {
  var i;
  var slides = document.getElementsByClassName("mySlides");
  var dots = document.getElementsByClassName("demo");
  var captionText = document.getElementById("caption");
  if (n > slides.length) {slideIndex = 1}
  if (n < 1) {slideIndex = slides.length}
  for (i = 0; i < slides.length; i++) {
    slides[i].style.display = "none";
  }
  for (i = 0; i < dots.length; i++) {
    dots[i].className = dots[i].className.replace(" active", "");
  }
  slides[slideIndex-1].style.display = "block";
  dots[slideIndex-1].className += " active";
  captionText.innerHTML = dots[slideIndex-1].alt;
}
</script>



</html>
