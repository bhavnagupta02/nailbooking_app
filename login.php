<?php 
include "config.php";

$email= $_POST['email'];
$pass= md5($_POST['password']);
$notify_token = $_POST['notification_token'];
$created = time();

$sqli ="SELECT * FROM users WHERE (email='$email' OR phone_number='$email') AND password='$pass' ";
$result = mysqli_query($conn, $sqli);
$data = mysqli_fetch_assoc($result);

if (mysqli_num_rows($result) > 0) {
    //Admin Login
    if($data['user_type'] == 1 && $data['status'] == 1) {
        $created_date = date("d-m-Y h:i:s A", $data['created']);
        $aid = $data['id'];
        $adminname = $data['first_name']." ".$data['last_name'];
        $email = $data['email'];
        $phone = $data['phone_number'];
        $add = $data['address'];
        $postcode = $data['post_code'];
        $user_type = $data['user_type'];
        $status = $data['status'];

        $sql_qry = "INSERT INTO notify_token (user_id, user_type, token_key, created) VALUES ('$aid', '$user_type', '$notify_token', $created)";
        mysqli_query($conn, $sql_qry);

        $response = array("api_data" => "Login successfully.!!","id" => $aid,"full_name" => $adminname,"email" => $email,"phone_number" => $phone,"address" => $add,"post_code" => $postcode,"user_type" => $user_type,"status" => true);
    }
    //Shop Owner Login
    else if($data['user_type'] == 2 && $data['status'] == 1) {
        $date = date("d-m-Y h:i:s A", $data['created']);
        $oid = $data['id'];
        $ownername = $data['first_name']." ".$data['last_name'];
        $email = $data['email'];
        $phone = $data['phone_number'];
        $add = $data['address'];
        $postcode = $data['post_code'];
        $user_type = $data['user_type'];
        $status = $data['status'];

        $sql_qry = "INSERT INTO notify_token (user_id, user_type, token_key, created) VALUES ('$oid', '$user_type', '$notify_token', $created)";
        mysqli_query($conn, $sql_qry);

        $response = array("api_data" => "Login successfully.!!","id" => $oid,"full_name" => $ownername,"email" => $email,"phone_number" => $phone,"address" => $add,"post_code" => $postcode,"user_type" => $user_type,"status" => true);
    }
    //User Login
    else if($data['user_type'] == 3 && $data['status'] == 1) {
        $created_date = date("d-m-Y h:i:s A", $data['created']);
        $uid = $data['id'];
        $fullname = $data['first_name']." ".$data['last_name'];
        $email = $data['email'];
         $phone = $data['phone_number'];
        $add = $data['address'];
        $postcode = $data['post_code'];
        $user_type = $data['user_type'];
        $status = $data['status'];

        $sql_qry = "INSERT INTO notify_token (user_id, user_type, token_key, created) VALUES ('$uid', '$user_type', '$notify_token', $created)";
        mysqli_query($conn, $sql_qry);

        $response = array("api_data" => "Login successfully.!!","id" => $uid,"full_name" => $fullname,"email" => $email,"phone_number" => $phone,"address" => $add,"post_code" => $postcode,"user_type" => $user_type,"status" => true);
    }
    else {
        $response = array("api_data" => "Please verify your account first.!!","status" => false);
    }
}
else {
    $response = array("api_data" => "Email or password is wrong. Please try again.!!", "status" => false);   
}   
print_r(json_encode($response)); 

?>