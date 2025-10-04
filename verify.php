<?php
include "config.php";

$email = base64_decode($_GET['em']);
$u_type = base64_decode($_GET['ut']);

$query = "SELECT id,status FROM users WHERE email = '$email' AND user_type = $u_type ";
$res = mysqli_query($conn, $query);
$resdata = mysqli_fetch_assoc($res);
if(mysqli_num_rows($res) > 0) {
    if($resdata['status'] == 1) {
        $response = 'Your account is already verified.!!';
    }
    else {
        // $query2 = "UPDATE users SET status=1 WHERE id = ".$resdata['id']." ";
        $query2 = "UPDATE users SET status = 1 WHERE id = ".$resdata['id']." AND user_type = ".$u_type." ";
        if(mysqli_query($conn, $query2)) {
            $response = 'Thank-you for verify your account. Now you can access login section.!!';
        }
        else {
            $response = 'Verification failed. Please try again.!!';
        } 
    }    
}
else {
    $response = 'Email can not found. Please try again.!!';
}
echo $response;
die();
?>