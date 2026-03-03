<?php
require 'db_connection.php';
	$allUsers = mysqli_query($con,"SELECT * FROM sacard");
		if(mysqli_num_rows($allUsers) > 0){
			while($row = mysqli_fetch_array($allUsers)){
				$viewjson["cardid"] = $row['cardid'];
				$viewjson["usermail"] =$row['usermail'];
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
				$json_array["carddata"][] = $viewjson;
			}
			echo json_encode(["success"=>true,"cardlist"=>$json_array]);
			return;
		}
		else{
			echo json_encode(["success"=>false]);
			return;
		}

		


?>
