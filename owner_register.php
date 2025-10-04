<?php
include "config.php";

$ownername = $_POST['owner_name'];
$email = $_POST['email'];
$password = md5($_POST['password']);
$phone = $_POST['phone_number'];
$add = $_POST['address'];
$postcode = $_POST['post_code'];
$created = time();

if($oname = explode(" ", $ownername))
{
    $first_name = $oname[0];
    @$last_name = $oname[1];
}
else {
    $first_name = $ownername;
}

$ver_url = SITE_URL.'verify.php?em='.base64_encode($email).'&ut='.base64_encode('2');

$sqlq = "SELECT * FROM users where email = '$email'";
$result = mysqli_query($conn, $sqlq);
if (mysqli_num_rows($result) > 0) {
	$response = array("api_data" => "Email already exists.!!","status" => false); 
}
else {
    $sql_qry = "INSERT INTO users (first_name, last_name, email, password, phone_number, address, post_code, user_type, created) VALUES ('$first_name', '$last_name', '$email', '$password', '$phone', '$add', '$postcode', '2', $created)";
    $result = mysqli_query($conn, $sql_qry);
    if ($result) {
        
        $to = $email;
        $subject = "Shop Owner Account Verification - ".SITE_NAME;
        
        /*$message = "Hi " . $ownername . ",<br /><br />";
        $message .= "Thanks for registering with us!! <br /> Verify your account <a href='".$ver_url."' target='_blank'>Click Here</a>";*/

        $message = "
            <html>
            <head>
            <title>Shop Owner Account Verification</title>
            </head>
            <body>
            <div style='text-align:center;'><img style='max-width: 25%; width: 100%; padding: 0 0 10px 0px; clear: both; margin: 30px auto 0px;' src= '".APP_LOGO."'></div>
            <table style='width:100%;'>
            <tr>
            <th><h1 style='padding:0 0 0 0;'>Welcome " . $ownername . " to ".SITE_NAME."</h1></th>
            </tr>
            <tr>
            <th>Thank-you so much for joining ".SITE_NAME."! To complete your registeration process as a Shop Owner, just need to verify your  email by below link. <th>
            </tr>
            <tr>
            <th> <a style='background: #003580;color: #fff;text-decoration: none;display: inline-block;margin: 20px 0 0;padding: 8px 25px;border-radius: 30px;text-transform: uppercase;' href='".$ver_url."  '> Click to verify</th>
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
            $response = array("api_data" => "Thanks for registering your business with us, check your email for verifying the account.!!","status" => true);
        }
        else {
            $response = array("api_data" => "Email failed. Please try again.!!","status" => false);
        }
    }
    else {
        $response = array("api_data" => "Please try again.!!","status" => false);
    }
}
//mysqli_close($conn);
print_r(json_encode($response));

?>