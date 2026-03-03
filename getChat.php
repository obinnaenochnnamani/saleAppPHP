<?php
require 'db_connection.php';


$data=  json_decode(file_get_contents("php://input"));



 if(isset($data->itemDemandID)){
   $items_id=mysqli_escape_string($con, trim($data->itemDemandID));

$get_previous_msg="select * from textmsg where itemid='$items_id'";
$msg_grapped= mysqli_query($con, $get_previous_msg);
    if(mysqli_num_rows($msg_grapped)> 0){
        while($row=mysqli_fetch_array($msg_grapped)){
            $viewjson["text_info"]=$row["msg"];
            $json_array["chatInfo"][]=$viewjson;
        }

        echo json_encode(["success"=> true, "output"=>$json_array]);
    }

 
 }
/////////////////////////////////////////


// $grapPrevMsg="select *from textmsg where senderid='$b'";
// $PrevMsgGraped= mysqli_query($con, $grapPrevMsg);

// if(mysqli_num_rows($PrevMsgGraped)>0){
//    while($row=mysqli_fetch_array($PrevMsgGraped)){
//       $viewjson["messageChat"]= $row["msg"];
//       $json_array["chatData"][]=$viewjson;
//    }
// //  echo json_encode(["chatSuccess"=>true, "chatList"=>$json_array]);
// //   return;
// }
// else{
   
//     echo json_encode(["chatSuccess"=> false, "chatList"=>"Could not fetch Chart"]);
//  return;
// }
 


// else{
//    echo json_encode(["chatSuccess"=> false, "chatList"=>"Bad Network"]);
// return;
// }
////////////////////////////////////////////////////
// $PrevMsgGraped= mysqli_query($con, $grapPrevMsg);
// while($row=mysqli_fetch_array($PrevMsgGraped)){
//    $viewjson["messagez"] = $row['msg'];
//    $json_array["carddata"][] = $viewjson;
// }
// echo json_encode(["MsgSuccess"=>true,"cardlist"=>$json_array]);

?>






