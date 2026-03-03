<?php
require 'db_connection.php';
$data = json_decode(file_get_contents("php://input"));
if(isset($data->userids) 
	&& !empty(trim($data->userids))
	){
  $adduserid = mysqli_real_escape_string($con, trim($data->userids));
	$allUsers = mysqli_query($con,"SELECT * FROM sacard where usermail = '".$adduserid."'");
	if(mysqli_num_rows($allUsers) > 0){
		while($row = mysqli_fetch_array($allUsers)){
			$viewjson["cardid"] = $row['cardid'];
			$viewjson["description"] = $row['description'];
			$viewjson["picture"] = $row['picture'];
			$viewjson["price"] = $row['price'];
			$viewjson["f_name"] = $row['fname'];
			$viewjson["o_name"] = $row['oname'];
			$viewjson["s_name"] = $row['sname'];
			$viewjson["propicture"] = $row['propicture'];
			$viewjson["street"] = $row['street'];
			$viewjson["city"] = $row['city'];
			$viewjson["country"] = $row['country'];
      $json_array["userdata"][] = $viewjson;
		}
		echo json_encode(["success"=>true,"userlist"=>$json_array]);
		return;
			
	}
	else{
		echo json_encode(["success"=>false]);
		return;
	}
		
}
?>
