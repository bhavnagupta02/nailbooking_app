<?php
include "config.php";

$email = base64_decode($_GET['em']);
$u_type = base64_decode($_GET['ut']);

$query = "SELECT * FROM users WHERE email = '$email' AND user_type = $u_type ";
$res = mysqli_query($conn, $query);
$resdata = mysqli_fetch_assoc($res);

if(mysqli_num_rows($res) > 0) {
    if(isset($_POST['pass_submit'])){
        $new_password = md5($_POST['new_password']);
        $confirm_password = md5($_POST['confirm_password']);

        if($new_password == $confirm_password) {

            $query2 = "UPDATE users SET password='".$new_password."' WHERE id = ".$resdata['id']." AND user_type = ".$u_type." ";
            mysqli_query($conn, $query2);
            $response = 'You have change your password successfully.!!';
        }
        else {
            $response = 'Password does not match.!!';
        }
    }
    /*else {
            $response = 'Something went worng. Please try again.!!';
    } */
}
else {
    $response = 'Email can not found. Please try again.!!';
}
?>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
<!-- jQuery library -->
<meta name="viewport" content="width=device-width, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<!-- Latest compiled JavaScript -->
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
<form class="validatedForm" method="post" enctype="multipart/form-data">
<div class="main_div">
    <div class="col-sm-12">
        <div class="bg-white p20">
            <div class="text list-features"> 
                <div class="col-sm-12">
                    <div class="form-group hdr">
                        <img src= "<?php echo APP_LOGO; ?>">
                        <h1>Reset Password</h1>
                    </div>
                </div>
<?php if(isset($response)) {
    echo $response."<br/><br/>"; }
?>
                <div class="col-sm-12">
                    <div class="form-group">
                    <!-- <label for="password">Enter New Password</label> -->
                    <input type="password" class="form-control" id="password" name="new_password" required="" value="" placeholder="New Password">
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="form-group">
                    <!-- <label for="confirm_password">Enter Confirm Password</label> -->
                    <input type="password" name="confirm_password" class="form-control" required="" id="confirm_password" size="80" value="" placeholder="Confirm Password"  >
                    <div class="error">
                    </div>
                    </div>
                </div>

                <div class="col-sm-12">
                    <button id="pass_submit" type="submit"  name="pass_submit" >Update your Password</button>
                </div>
            </div>
            
        </div>
    </div>
</div>
</form>
<style>
.main_div {
    margin: 40px auto 0;
    max-width: 30%;
    text-align: center;
}
button#pass_submit {
    background: #003580;
    color: #fff !important;
    text-decoration: none;
    display: inline-block;
    padding: 6px 25px;
    border-radius: 0;
    text-transform: uppercase;
    border: none;
    letter-spacing: 2px;
    font-size: 14px;
    font-weight: 600;
}
.main_div .form-control {
    border-radius: 0;
}
.form-group.hdr img {
    max-width: 60%;
    width: 100%;
}
.form-group.hdr h1 {
    font-size: 24px;
    margin: 10px auto;
    text-align: center;
}
@media screen and (max-width: 768px){
.main_div {
    margin: 40px auto 0;
    max-width: 100%;
    text-align: center;
}
}
</style>