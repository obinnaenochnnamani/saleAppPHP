<?php

header("Access-Control-Allow-Origin: localhost:3000");
header("Access-Control-Allow-Headers: access");
header("Access-Control-Allow-Methods: POST");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Headers:
 Content-Type, Access-Control-Allow-Headers,
  Authorization, X-Requested-With");


require 'config.php';

 $data = json_decode(file_get_contents("php://input"));

 $first_name=$data->first_name;
$last_name=$data->last_name;
$email=$data->email;
 $password= $data-> password;
 
 $sql=" insert into register(
    fname,
    lname,
    email,
    pword,
    )
    values(
        $first_name,
        $last_name,
        $email,
        $password,

    )";
    $result= mysqli_query($con, $sql);
    if($result){
        $response['data']= array(
            'status'=>'valid'
        );
        echo json_encode($response);
    }
    else{
        $response['data']= array(
            'status'=>'Invalid'
        );
        echo json_encode($response);
    }

    ?>