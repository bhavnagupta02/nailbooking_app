<?php 
include "config.php";

$sql_shp_qry ="SELECT * FROM shop_times";
$shp_tm_result = mysqli_query($conn, $sql_shp_qry);
while($shp_tm_data = mysqli_fetch_assoc($shp_tm_result))
{
	$time[] = $shp_tm_data['time'];
	$response = array("api_data" => "Success.!!","time" => $time,"status" => true);
}
print_r(json_encode($response)); 
?>