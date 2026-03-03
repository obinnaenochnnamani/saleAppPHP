<?php 
require 'db_connection.php';



$data = json_decode(file_get_contents("php://input"));

if(isset($data->userfileToUpload)
	&& isset($data->useremail)
   
	){
		
	$useritemPicture= mysqli_real_escape_string($con, trim($data->userfileToUpload));
	
    $useremail= mysqli_real_escape_string($con, trim($data->useremail));
    
    $target_path="public/images/";
   $target_path=$target_path.basename($_FILES[$useritemPicture]['name']);
   $picname= $_FILES[$useritemPicture]['name'];
   if(move_uploaded_file($_FILES[$useritemPicture]['tmp_name'], $target_path)){
    echo json_encode(["success"=>true,"successMsg"=> "image Uploaded","useremail"=>$useremail ]);
    
    
    $sql="update sauserlogin set profilepic='$picname' where sauseremail='$useremail'";
    $result=mysqli_query($con,$sql);
    if($result){
		
        // echo json_encode(["success"=>true,"insertid"=> $row]);
        echo json_encode(["success"=>true,"insertid"=> "Added Successfuly","useremail"=>$useremail ]);
        return;
    }
   }else{
            echo json_encode(["success"=>false,"msg"=>"Server Problem. Please Try Again"]);
            return;
        } 

    
    
    
    


} else{
    echo json_encode(["success"=>false,"msg"=>"Please fill all the required fields!"]);
	return;
}
?>
