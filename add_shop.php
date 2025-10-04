<?php
include "config.php";

$aid = $_POST['owner_id'];
$user_type = $_POST['user_type'];
$shop_name = $_POST['shop_name'];
$shop_address = $_POST['shop_address'];
$post_code = $_POST['post_code'];
/*$days = $_POST['days'];
$start_time = $_POST['start_time'];
$end_time = $_POST['end_time'];
$status = $_POST['status'];*/
$created = time();

//$sql_qry = "INSERT INTO shop (owner_id, user_type, shop_name, shop_address, post_code, days, start_time, end_time, status, created) VALUES ('$aid', '$user_type', '$shop_name', '$shop_address', '$post_code', '$days', '$start_time', '$end_time', '$status', $created)";
$sql_qry = "INSERT INTO shops (owner_id, user_type, shop_name, shop_address, post_code, created) VALUES ('$aid', '$user_type', '$shop_name', '$shop_address', '$post_code', $created)";
$result = mysqli_query($conn, $sql_qry);
if ($result) {
    $response = array("api_data" => "Your shop has been created successfully.!!!!","status" => true);
}
else {
    $response = array("api_data" => "Please try again.!!","status" => false);
}
print_r(json_encode($response));

?>