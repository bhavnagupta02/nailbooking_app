<?php 
include "config.php";

$fbuser_name = $_POST['name'];
$email= $_POST['email'];
$profile_pic = $_POST['profile_pic'];
$notify_token = $_POST['token_id'];
$created = time();

if($fbu_name = explode(" ", $fbuser_name))
{
    $first_name = $fbu_name[0];
    @$last_name = $fbu_name[1];
    $fbname = $first_name." ".$last_name;
}
else {
    $first_name = $fbuser_name;
    $fbname = $first_name;
}
$sqli ="SELECT * FROM users WHERE email='$email' AND login_type='fb' ";
$result = mysqli_query($conn, $sqli);
$data = mysqli_fetch_assoc($result);

if (mysqli_num_rows($result) > 0) {
    //FB Login with exist user
    if($data['user_type'] == 3 && $data['login_type'] == 'fb' && $data['status'] == 1) {
        $created_date = date("d-m-Y h:i:s A", $data['created']);
        $id = $data['id'];
        $fullname = $data['first_name']." ".$data['last_name'];
        $email = $data['email'];
        $profile_pic = $data['profile_pic'];
        $user_type = $data['user_type'];
        $login_type = $data['login_type'];
        
        $sql_qry = "INSERT INTO notify_token (user_id, user_type, token_key, created) VALUES ('$id', '$user_type', '$notify_token', $created)";
        mysqli_query($conn, $sql_qry);

        $response = array("api_data" => "Login successfully.!!","id" => $id,"full_name" => $fullname,"email" => $email,"profile_pic" => $profile_pic,"user_type" => $user_type,"login_type" => $login_type,"status" => true);
    }
    else {
        $response = array("api_data" => "Please try again.!!", "status" => false);   
    } 
}
else {
    //FB Login with new user
    $sql_ins_qry = "INSERT INTO users (first_name, last_name, email, user_type, profile_pic, login_type, status, created) VALUES ('$first_name', '$last_name', '$email', '3', '$profile_pic', 'fb', '1', $created)";
    $sql_ins_result = mysqli_query($conn, $sql_ins_qry);

    if ($sql_ins_result) {
        $id = mysqli_insert_id($conn);
        $sql_qry = "INSERT INTO notify_token (user_id, user_type, token_key, created) VALUES ('$id', '3', '$notify_token', $created)";
        mysqli_query($conn, $sql_qry);

        $response = array("api_data" => "Login successfully.!!","id" => $id,"full_name" => $fbname,"email" => $email,"profile_pic" => $profile_pic,"user_type" => '3',"login_type" => 'fb',"status" => true);
    }
    else {
        $response = array("api_data" => "Please try again.!!", "status" => false);   
    } 

}  
print_r(json_encode($response)); 

?>