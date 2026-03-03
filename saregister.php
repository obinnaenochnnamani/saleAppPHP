<?php 
require 'db_connection.php';



$data = json_decode(file_get_contents("php://input"));

if(isset($data->useremail)
	&& isset($data->userpassword) 
    && isset($data->usercountry)
    && isset($data->usercity)
    && isset($data->userstreet)
    && isset($data->userfirstname)
    && isset($data->userothername)
    && isset($data->usersurname)
	&& !empty(trim($data->useremail))
	&& !empty(trim($data->userpassword))
    && !empty(trim($data->usersurname))
    && !empty(trim($data->userfirstname))
    && !empty(trim($data->userothername))
    && !empty(trim($data->userstreet))
    && !empty(trim($data->usercity))
    && !empty(trim($data->usercountry))
	){
		
	$useremail = mysqli_real_escape_string($con, trim($data->useremail));
	$userpassword = mysqli_real_escape_string($con, trim($data->userpassword));
    $usersurname= mysqli_real_escape_string($con, trim($data->usersurname));
    $userfirstname = mysqli_real_escape_string($con, trim($data->userfirstname));
    $userothername = mysqli_real_escape_string($con, trim($data->userothername));
    $userstreet= mysqli_real_escape_string($con, trim($data->userstreet));
    $usercity = mysqli_real_escape_string($con, trim($data->usercity));
    $usercountry = mysqli_real_escape_string($con, trim($data->usercountry));
	
    $query="select * from sauserlogin where sauseremail='$useremail'";
	$add = mysqli_query($con,$query );
	if($add->num_rows>0){
		$row=mysqli_fetch_array($add);
		// echo json_encode(["success"=>true,"insertid"=> $row]);
		echo json_encode(["useravailablesuccess"=>true,"useravailable"=> "user already Exist", "useremail"=>$useremail ]);
		return;
    }

    $query="insert into sauserlogin(
        sauserpassword, 
        fname, 
        oname, 
        sname, 
        street, 
        city,
        country, 
        sauseremail)
            values( 
                '$userpassword',
                '$userfirstname',
                '$userothername',
                '$usersurname',
                '$userstreet',
                '$usercity',
                '$usercountry',
                '$useremail'
                
                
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

} else{
    echo json_encode(["success"=>false,"msg"=>"Please fill all the required fields!"]);
	return;
}
?>
