<?php
require 'db_connection.php';
$data = json_decode(file_get_contents("php://input"));

if($_FILES['file']['error']===UPLOAD_ERR_OK){
    $filename=$_FILES['file']['name'];
   
    $tempname=$_FILES['file']['tmp_name'];
    $allowed=array('gif', 'jpeg', 'png', 'jpg');
    $ext=pathinfo($filename, PATHINFO_EXTENSION);
    if(in_array($ext,$allowed )){
        $new_file_name=uniqid().'.'.$ext;
  
        $folder='C:/wamp/www/sale-app/public/imgF/';
        if(move_uploaded_file($tempname,$folder.$new_file_name)){
    
            echo json_encode(["success"=>true,"Msg"=>"Upload Successfuly","ImageName"=>$new_file_name]);
    
        
        } 
        else{
            echo'Error uploading';
            echo json_encode(["unsuccess"=>true,"Msg1"=>"select file"]);
                    
        }
    }
  
			
}else{
    echo'Error uploading';
    echo json_encode(["success"=>false,"Msg"=>"select file"]);
			
}


?>