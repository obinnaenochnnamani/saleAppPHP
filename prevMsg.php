<?php
require 'db_connection.php';


$data=  json_decode(file_get_contents("php://input"));

if(
isset($data->buyerzID)
&& isset($data->itemzID)

&& !empty(trim($data->buyerzID))
&& !empty(trim($data->itemzID))
){
   
    $buyersID= mysqli_real_escape_string($con, trim($data->buyerzID));
    $itemID= mysqli_real_escape_string($con, trim($data->itemzID));
   
    $grap_ownersID="select *from sacard where cardid='$itemID'";
   
    $IDgrabbed=mysqli_query($con, $grap_ownersID);
    if(mysqli_num_rows($IDgrabbed)>0){
         $row=mysqli_fetch_array($IDgrabbed);
         $sellerIDgrapped= $row['usermail'];
         
         
       
     $getMsg= "select *from  textmsg where itemid ='$itemID'";
           
            $gettingMsg=mysqli_query($con, $getMsg);
            if(mysqli_num_rows($gettingMsg)>0){
                while($row=mysqli_fetch_assoc($gettingMsg)){
                    $viewjson["my_msg"] =$row['msg'];
                    $viewjson["msg_time"] =$row['txttime'];
                    $json_array["msg_data"][]=$viewjson;

                }
           echo json_encode(["MsgSuccessz"=>true, "addingReplys"=>$sellerIDgrapped, "msg_list"=>$json_array] );
                    return;
        } else{
            echo json_encode(["MsgSuccessz"=>false, "addingReplys"=>"Msg not Added"]);
              return;
        }
        
    
     
    
    }else{
        echo json_encode(["MsgSuccess"=>false, "addingReply"=>"user ID not grapped"]);
    }
    


} else{
    echo json_encode(["MsgSuccess"=>false, "addingReply"=>"Network Error"]);
}


 





?>