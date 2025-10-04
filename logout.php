<?php
include "config.php";

$id = $_POST['user_id'];
$notify_token = $_POST['notification_token'];

$query = "SELECT * FROM notify_token WHERE user_id = '$id' AND token_key = '$notify_token' ";
$res = mysqli_query($conn, $query);
$resdata = mysqli_fetch_assoc($res);
if(mysqli_num_rows($res) > 0) {
    $query2 = "DELETE FROM notify_token WHERE user_id = '$id' AND token_key = '$notify_token' ";
    if(mysqli_query($conn, $query2)) {
        $response = array("api_data" => "You have logout successfully.!!","status" => true);
    }       
}
else {
    $response = array("api_data" => "Something went wront. Please try again!!", "status" => false);   
}   
print_r(json_encode($response));
?>