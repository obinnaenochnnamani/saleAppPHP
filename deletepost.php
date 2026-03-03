<?php 
require 'db_connection.php';

if ($_SERVER['REQUEST_METHOD']==='POST'){
	$data =json_decode(file_get_contents("php://input"));
	$delete_item= $data->item_to_delete_id;
	$query="DELETE FROM sacard WHERE cardid ='$delete_item'";
	$delete=mysqli_query($con, $query);
	if($delete){
		
		// echo json_encode(["success"=>true,"insertid"=> $row]);
		echo json_encode(["success"=>true,"deleteRes"=> "deleted Successfuly","itemzid"=>$delete_item ]);
		return;
    }else{
        echo json_encode(["success"=>false,"msg"=>"Server Problem. Please Try Again"]);
		return;
    } 



}	


?>
