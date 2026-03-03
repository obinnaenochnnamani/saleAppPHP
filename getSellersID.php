<?php
require 'db_connection.php';


$data=  json_decode(file_get_contents("php://input"));

if(isset($data->itemzIDs)){
    
 $itemID= mysqli_real_escape_string($con, trim($data->itemzIDs));

 $grap_ownersID="select *from sacard where cardid='$itemID'";
   
 $IDgrabbed=mysqli_query($con, $grap_ownersID);
 if(mysqli_num_rows($IDgrabbed)>0){
    $row=mysqli_fetch_array($IDgrabbed);
    $sellerIDgrapped= $row['usermail'];
    
        echo json_encode(["SuccessMsg"=>true, "addingReplys"=>$sellerIDgrapped]);
                return;
     
 }
 echo json_encode(["SuccessMsg"=>false, "addingReplys"=>"could not get salersID"]);
                return;
}
echo json_encode(["SuccessMsg"=>false, "addingReplys"=>"Bad Network"]);
                return;

?>