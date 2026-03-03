<?php
require 'db_connection.php';
$data = json_decode(file_get_contents("php://input"));
if(isset($data->userids) 
	&& !empty(trim($data->userids))
	){
  $adduserid = mysqli_real_escape_string($con, trim($data->userids));
  echo $adduserid;
  
	$allUsers = mysqli_query($con,"SELECT * FROM sauseruserlogin where useremail = '".$adduserid."'");
	if(mysqli_num_rows($allUsers) > 0){
		while($row = mysqli_fetch_array($allUsers)){
      $viewjson["user_id"] = $row['sauserid'];
      $viewjson["first_name"] = $row['fname'];
      $viewjson["last_name"] = $row['sname'];
      $viewjson["email"] = $row['sauseremail'];
      $viewjson["profile_pic"] = $row['profilepic'];
      $json_array["carddatad"][] = $viewjson;
		}
		echo json_encode(["success"=>true,"cardlistd"=>$json_array]);
		return;
			
	}
	else{
		echo json_encode(["success"=>false,]);
		return;
	}
		
}
?>
