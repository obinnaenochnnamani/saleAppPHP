<?php
require 'db_connection.php';


$data=  json_decode(file_get_contents("php://input"));

if(isset($data->holdItemId) && isset($data->holdBuyersId)){
    
 $itemID= mysqli_real_escape_string($con, trim($data->holdItemId));
 $itembuyerid= mysqli_real_escape_string($con, trim($data->holdBuyersId));

 $grap_ownersID="select *from sacard where cardid='$itemID'";
   
 $IDgrabbed=mysqli_query($con, $grap_ownersID);
 if(!(mysqli_num_rows($IDgrabbed)>0)){
     echo json_encode(["SuccessMsg"=>false, "addingReplys"=>"fail to get salerid"]);
                die();
        }
     $row=mysqli_fetch_array($IDgrabbed);
     $sellerIDgrapped= $row['usermail'];
     
     $allUsers = mysqli_query($con,"SELECT msg FROM textmsg where receiverid='$sellerIDgrapped'");
		if(mysqli_num_rows($allUsers) > 0){
			while($row = mysqli_fetch_array($allUsers)){
				$viewjson["my_msg"] = $row['msg'];
				
				$json_array["userdata"][] = $viewjson;
			}
			echo json_encode(["SuccessMsg"=>true,"addingReplys"=>$json_array, "b"=>$itembuyerid]);
			return;
		}
		else{
			echo json_encode(["SuccessMsg"=>false, "addingReplys"=>"bad network"]);
			return;
		}

}

?>