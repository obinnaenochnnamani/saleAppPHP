<?php 
require 'db_connection.php';



$data = json_decode(file_get_contents("php://input"));

if(isset($data->userfileToUpload)
	&& isset($data->useremail)
   
	){
		
	$useritemPicture= mysqli_real_escape_string($con, trim($data->userfileToUpload));
	
    $useremail= mysqli_real_escape_string($con, trim($data->useremail));
    
    $target_path="images/";
   $target_path=$target_path.basename($_FILES['fileto']['name']);
   $picname= $_FILES[$useritemPicture]['name'];


    $q="select * from sauserlogin where sauseremail='$useremail' ";
    $result=mysqli_query($con, $q);
    if(mysqli_num_rows($result)>0){
       
        $query="insert into sacard(
            picture 
            

            )
                values( 
                    '$picname'
                    
                    )";
        $add = mysqli_query($con,$query );
        if($add){
		
            // echo json_encode(["success"=>true,"insertid"=> $row]);
            echo json_encode(["success"=>true,"insertid"=> "Added Successfuly","useremail"=>$useremail ]);
            return;
        }else{
            echo json_encode(["success"=>false,"msg"=>"Server Problem. Please Try Again"]);
            return;
        } 

    }
    
    
    


} else{
    echo json_encode(["success"=>false,"msg"=>"Please fill all the required fields!"]);
	return;
}
?>
