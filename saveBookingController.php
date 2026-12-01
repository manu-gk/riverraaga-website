<?php


$name = $_POST['name'];
$phone = $_POST['phone'];
$fdateTS = $_POST['fdateTS'];
$tdateTS = $_POST['tdateTS'];
$apax = $_POST['apax'];
$kpax = $_POST['kpax'];

include "database.php";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 


	$sql3 = "INSERT INTO booking_table VALUES (NULL, '$name','$phone','$fdateTS','$tdateTS','$apax','$kpax','new')";
	//echo $sql3;
	//echo $sql3;
	if ($conn->query($sql3) === TRUE) {
		echo "success";
		
		/* PHP MAIL SENDING */
		$t = time();
		
		$to = "manu.uvce@gmail.com,riverraaganaturestay@gmail.com,info@riverraaga.com";
		$subject = "New Booking on River Raga Website - CODE".$t;

		$message = "


<html>
<head></head>
<body>
<table style='width:600px;'>
<tr>
<td style='background:#e47e00;height:100px;'>
<h2 style='color:#fff;margin:0;padding-left:20px;padding-right:20px;'>Hi, there is a new booking on your website</h2>
</td>
</tr>
<tr>
<td>&nbsp;</td>
</tr>
<tr>
<td>
<p style='font-size:20px;font-weight:bold;'>Here are the booking details</p>
</td>
</tr>

<tr>
<td>&nbsp;</td>
</tr>


<tr>
<td>
<table style='border-collapse:collapse;border:1px solid #fff;width:100%;'>
<tr>
<td style='border-collapse:collapse;border:1px solid #fff;font-weight:bold'>Name</td>
</tr>

<tr>
<td style='border-collapse:collapse;border:1px solid #fff'>".$name."</td>
</tr>

<tr>
<td>&nbsp;</td>
</tr>


<tr>
<td style='border-collapse:collapse;border:1px solid #fff;font-weight:bold'>Phone</td>
</tr>

<tr>
<td style='border-collapse:collapse;border:1px solid #fff'>".$phone."</td>
</tr>

<tr>
<td>&nbsp;</td>
</tr>




<tr>
<td style='border-collapse:collapse;border:1px solid #fff;font-weight:bold'>Booking Dates</td>
</tr>

<tr>
<td style='border-collapse:collapse;border:1px solid #fff'><p>".date('m/d/Y', $fdateTS/1000)." to ".date('m/d/Y', $tdateTS/1000)."</p></td>
</tr>

<tr>
<td>&nbsp;</td>
</tr>



<tr>
<td style='border-collapse:collapse;border:1px solid #fff;font-weight:bold'>No of People</td>

</tr>


<tr>
<td style='border-collapse:collapse;border:1px solid #fff'>
<p>Adults : ".$apax."</br>
Kids : ".$kpax."</p>
</td>
</tr>

<tr>
<td>&nbsp;</td>
</tr>

<tr>
<td><p>This is an automated email sent from the website.</p></td>
</tr>


</table>
</td>
</tr>
</table>
</body>
</html>
		";

		// Always set content-type when sending HTML email
		$headers = "MIME-Version: 1.0" . "\r\n";
		$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

		// More headers
		$headers .= 'From: Booking <noreply@riverraaga.com>' . "\r\n";

		//mail($to,$subject,$message,$headers);


		
	
		
		
	}




?>