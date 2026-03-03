<?php 
require 'db_connection.php';



$data = json_decode(file_get_contents("php://input"));

if(isset($data->useremail)
	&& isset($data->userpassword) 
	&& !empty(trim($data->useremail))
	&& !empty(trim($data->userpassword))
	){
		
	$useremail = mysqli_real_escape_string($con, trim($data->useremail));
	$userpassword = mysqli_real_escape_string($con, trim($data->userpassword));
	
    $query="select * from sauserlogin where sauseremail='$useremail' and sauserpassword='$userpassword'";
	$add = mysqli_query($con,$query );
	if($add->num_rows>0){
		$row=mysqli_fetch_array($add);
		// echo json_encode(["success"=>true,"insertid"=> $row]);
		echo json_encode(["success"=>true,"insertid"=> "Login Successfuly","useremail"=>$useremail ]);
		return;
    }else{
        echo json_encode(["success"=>false,"msg"=>"Server Problem. Please Try Again"]);
		return;
    } 

} else{
    echo json_encode(["success"=>false,"msg"=>"Please fill all the required fields!"]);
	return;
}
?>
