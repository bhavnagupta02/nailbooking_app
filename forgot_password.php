<?php
include "config.php";

$email = $_POST['email'];

$sqlq = "SELECT * FROM users where email = '$email'";
$result = mysqli_query($conn, $sqlq);
$data = mysqli_fetch_assoc($result);

if (mysqli_num_rows($result) > 0) {
	// Admin Forgot Password
	if($data['user_type'] == 1) {
		$fullname = $data['first_name']." ".$data['last_name'];
	    $reset_url = SITE_URL.'reset_password.php?em='.base64_encode($email).'&ut='.base64_encode($data['user_type']);
	    
	    $to = $email;
	    $subject = "Admin Account Reset Password - ".SITE_NAME;

	    $message = "
	        <html>
	        <head>
	        <title>Admin Account Reset Password</title>
	        </head>
	        <body>
	        <div style='text-align:center;'><img style='max-width: 25%; width: 100%; padding: 0 0 10px 0px; clear: both; margin: 30px auto 0px;' src= '".APP_LOGO."'></div>
	        <table style='width:100%;'>
	        <tr>
	        <th><h1 style='padding:0 0 0 0;'>Hi, Admin</h1></th>
	        </tr>
	        <tr>
	        <th>You recently requested to reset your password for your ".SITE_NAME." admin account. Click the button below to reset it. <th>
	        </tr>
	        <tr>
	        <th> <a style='background: #003580;color: #fff;text-decoration: none;display: inline-block;margin: 20px 0 0;padding: 8px 25px;border-radius: 30px;text-transform: uppercase;' href='".$reset_url."  '>Reset Your Password</th>
	        </tr>
	        </table>
	        </body>
	        </html>
	        ";
	    
	    $headers = "MIME-Version: 1.0" . "\r\n";
	    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
	    $headers .= 'From: '.SITE_NAME.'<'.FROM_EMAIL.'>' . "\r\n";
	    //$headers .= 'Cc: myboss@example.com' . "\r\n";
	    
	    if(mail($to,$subject,$message,$headers)){
	        $response = array("api_data" => "Reset password link send to your email account. Please check the email.!!","status" => true);
	        //$response = array("api_data" => "Thank-you your reset password request send to the admin. They will contact you soon.!!","status" => true);
	    }
	    else {
	        $response = array("api_data" => "Please try again.!!","status" => false);
	    }
	}
	// Shop Owner Forgot Password
	else if($data['user_type'] == 2) {
		$fullname = $data['first_name']." ".$data['last_name'];
	    $reset_url = SITE_URL.'reset_password.php?em='.base64_encode($email).'&ut='.base64_encode($data['user_type']);

	    $to = FROM_EMAIL;
	    $subject = "Shop Owner Reset Account Password Request - ".SITE_NAME;

	    $message = "
	        <html>
	        <head>
	        <title>Shop Owner Reset Account Password Request</title>
	        </head>
	        <body>
	        <div style='text-align:center;'><img style='max-width: 25%; width: 100%; padding: 0 0 10px 0px; clear: both; margin: 30px auto 0px;' src= '".APP_LOGO."'></div>
	        <table style='width:100%;'>
	        <tr>
	        <th><h1 style='padding:0 0 0 0;'>Hi, Admin</h1></th>
	        </tr>
	        <tr>
	        <th>Reset Password Link: " . $reset_url . " </th>
	        </tr>
	        <tr>
	        <th>You recently received the request from '" . $fullname . "' to reset the password for their ".SITE_NAME." Shop account. Send the reset password link to below email.!! </th>
	        </tr>
	        <tr>
	        <th>" . $email . " </th>
	        </tr>
	        
	        </table>
	        </body>
	        </html>
	        ";
	    
	    $headers = "MIME-Version: 1.0" . "\r\n";
	    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
	    $headers .= 'From: '.SITE_NAME.'<'.$email.'>' . "\r\n";
	    //$headers .= 'Cc: myboss@example.com' . "\r\n";
	    
	    if(mail($to,$subject,$message,$headers)){
	        $response = array("api_data" => "Thank-you your reset password request send to the admin. They will contact you soon.!!","status" => true);
	        //$response = array("api_data" => "Thank-you your reset password request send to the admin. They will contact you soon.!!","status" => true);
	    }
	    else {
	        $response = array("api_data" => "Please try again.!!","status" => false);
	    }
	}
	// User Forgot Password
	else if($data['user_type'] == 3 && $data['login_type'] != 'fb') {
		$fullname = $data['first_name']." ".$data['last_name'];
	    $reset_url = SITE_URL.'reset_password.php?em='.base64_encode($email).'&ut='.base64_encode($data['user_type']);

	    $to = FROM_EMAIL;
	    $subject = "User Reset Account Password Request - ".SITE_NAME;

	    $message = "
	        <html>
	        <head>
	        <title>User Reset Account Password Request</title>
	        </head>
	        <body>
	        <div style='text-align:center;'><img style='max-width: 25%; width: 100%; padding: 0 0 10px 0px; clear: both; margin: 30px auto 0px;' src= '".APP_LOGO."'></div>
	        <table style='width:100%;'>
	        <tr>
	        <th><h1 style='padding:0 0 0 0;'>Hi, Admin</h1></th>
	        </tr>
	        <tr>
	        <th>Reset Password Link: " . $reset_url . " </th>
	        </tr>
	        <tr>
	        <th>You recently received the request from '" . $fullname . "' to reset the password for their ".SITE_NAME." account. Send the reset password link to below email.!! </th>
	        </tr>
	        <tr>
	        <th>" . $email . " </th>
	        </tr>
	        
	        </table>
	        </body>
	        </html>
	        ";
	    
	    $headers = "MIME-Version: 1.0" . "\r\n";
	    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
	    $headers .= 'From: '.SITE_NAME.'<'.$email.'>' . "\r\n";
	    //$headers .= 'Cc: myboss@example.com' . "\r\n";
	    
	    /*$to = $email;
	    $subject = "Reset Account Password - ".SITE_NAME;

	    $message = "
	        <html>
	        <head>
	        <title>Reset Account Password</title>
	        </head>
	        <body>
	        <div style='text-align:center;'><img style='max-width: 25%; width: 100%; padding: 0 0 10px 0px; clear: both; margin: 30px auto 0px;' src= '".APP_LOGO."'></div>
	        <table style='width:100%;'>
	        <tr>
	        <th><h1 style='padding:0 0 0 0;'>Hi " . $fullname . "</h1></th>
	        </tr>
	        <tr>
	        <th>You recently requested to reset your password for your ".SITE_NAME." account. Click the button below to reset it. <th>
	        </tr>
	        <tr>
	        <th> <a style='background: #003580;color: #fff;text-decoration: none;display: inline-block;margin: 20px 0 0;padding: 8px 25px;border-radius: 30px;text-transform: uppercase;' href='".$reset_url."  '>Reset Your Password</th>
	        </tr>
	        </table>
	        </body>
	        </html>
	        ";
	    
	    $headers = "MIME-Version: 1.0" . "\r\n";
	    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
	    $headers .= 'From: '.SITE_NAME.'<'.FROM_EMAIL.'>' . "\r\n";
	    //$headers .= 'Cc: myboss@example.com' . "\r\n";*/
	    
	    if(mail($to,$subject,$message,$headers)){
	        $response = array("api_data" => "Thank-you your reset password request send to the admin. They will contact you soon.!!","status" => true);
	    }
	    else {
	        $response = array("api_data" => "Please try again.!!","status" => false);
	    }
	}	
}
else {
    $response = array("api_data" => "Email not found.!!","status" => false); 
}
print_r(json_encode($response));

?>