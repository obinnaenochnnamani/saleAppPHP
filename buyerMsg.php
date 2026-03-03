<?php
require 'db_connection.php';


$data=  json_decode(file_get_contents("php://input"));

if(isset($data->buyerzTxt)
&& isset($data->buyerzID)
&& isset($data->itemzID)
&& !empty(trim($data->buyerzTxt))
&& !empty(trim($data->buyerzID))
&& !empty(trim($data->itemzID))
){
    $buyersMsg=mysqli_real_escape_string($con, trim($data->buyerzTxt));
    $buyersID= mysqli_real_escape_string($con, trim($data->buyerzID));
    $itemID= mysqli_real_escape_string($con, trim($data->itemzID));
   
    $grap_ownersID="select *from sacard where cardid='$itemID'";
   
    $IDgrabbed=mysqli_query($con, $grap_ownersID);
    if(mysqli_num_rows($IDgrabbed)>0){
         $row=mysqli_fetch_array($IDgrabbed);
         $sellerIDgrapped= $row['usermail'];
         
         if($sellerIDgrapped===$buyersID){
            echo json_encode(["MsgSuccess"=>true, "addingReply"=>"You can not Message yourself"]);
                    return;
         }
       
     $addMsg= "insert into textmsg(senderid, receiverid, itemid, msg)
            values( '$buyersID','$sellerIDgrapped', $itemID, '$buyersMsg')" ;
      
            $addingMsg=mysqli_query($con, $addMsg);
            if($addingMsg){
           echo json_encode(["MsgSuccess"=>true, "addingReply"=>$sellerIDgrapped]);
                    return;
        } else{
            echo json_encode(["MsgSuccess"=>false, "addingReply"=>"Msg not Added"]);
              return;
        }
        
    
     
    
    }else{
        echo json_encode(["MsgSuccess"=>false, "addingReply"=>"user ID not grapped"]);
    }
    


} else{
    echo json_encode(["MsgSuccess"=>false, "addingReply"=>"Network Error"]);
}


 





?>