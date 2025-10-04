<?php
include "config.php";

$uid = $_POST['user_id'];
$old_pass = md5($_POST['old_password']);
$new_pass = md5($_POST['new_password']);

$sqlq = "SELECT * FROM users where id = '$uid'";
$result = mysqli_query($conn, $sqlq);
$data = mysqli_fetch_assoc($result);

if (mysqli_num_rows($result) > 0) {
	// Admin Change Password
	if($data['user_type'] == 1) {
		if($old_pass == $data['password']){
	        $sql = " UPDATE users SET password='".$new_pass."'  WHERE id = ".$uid." ";
	        if(mysqli_query($conn, $sql)){
	            $response = array("api_data" => "Account password has been changed successfully!","status" => true); 
	        }else{
	            $response = array("api_data" => "Something went worng. Please try again!!","status" => false);
	        }
    	}
	    else {
	        $response = array("api_data" => "Old password does not match.","status" => false);
	    }
	}
	// Shop Owner Change Password
	else if($data['user_type'] == 2) {
		if($old_pass == $data['password']){
	        $sql = " UPDATE users SET password='".$new_pass."'  WHERE id = ".$uid." ";
	        if(mysqli_query($conn, $sql)){
	            $response = array("api_data" => "Account password has been changed successfully!","status" => true); 
	        }else{
	            $response = array("api_data" => "Something went worng. Please try again!!","status" => false);
	        }
    	}
	    else {
	        $response = array("api_data" => "Old password does not match.","status" => false);
	    }
	}
	// User Change Password
	else if($data['user_type'] == 3 && $data['login_type'] != 'fb') {
		if($old_pass == $data['password']){
	        $sql = " UPDATE users SET password='".$new_pass."'  WHERE id = ".$uid." ";
	        if(mysqli_query($conn, $sql)){
	            $response = array("api_data" => "Account password has been changed successfully!","status" => true); 
	        }else{
	            $response = array("api_data" => "Something went worng. Please try again!!","status" => false);
	        }
    	}
	    else {
	        $response = array("api_data" => "Old password does not match.","status" => false);
	    }
	}	
}
else {
    $response = array("api_data" => "Account not found.!!","status" => false); 
}
print_r(json_encode($response));

?>