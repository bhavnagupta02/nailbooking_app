<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
define("SITE_URL", "http://localhost/nailbooking_app/");
define("SITE_NAME", "Nail Booking");
define("APP_LOGO", SITE_URL."images/logo.png");
define("FROM_EMAIL", "bhavna.outsourcingtech@gmail.com");
define("FIREBASE_SERVER_KEY", "AAAA1MfZiIc:APA91bEszx2sYUzYDHSF6MP7r0Aimn9Ob-BGCrbqxkX_bHsaqo1vUmYow5W9ojyDmSVplwPxM_5V8BdVB6pibubxiYiFpTrLzZqDS9WPjR77nW9rjlLc_3nsKfU0loJ66rOtq4akPp1W");

	$server = "localhost";
	$db_user = "root";
	$db_pass = "";
	$db_name = "nailbooking_app";
	$conn = mysqli_connect($server, $db_user, $db_pass, $db_name);

	// Check connection
	if (mysqli_connect_errno())
	  {
	  echo "Failed to connect to MySQL: " . mysqli_connect_error();
	  }
	/*else {
	    echo "Success";
	}*/
	//mysqli_close($conn);
?> 