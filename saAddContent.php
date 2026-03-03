<?php 
require 'db_connection.php';



$data = json_decode(file_get_contents("php://input"));

if(isset($data->useremail)
	&& isset($data->useritemname) 
    && isset($data->usercategory)
    && isset($data->usercurrency)
    && isset($data-> useritemPicture)
    && isset($data->userprice)
    && isset($data->useritemdescription)
  
	){
		
	$useremailSS = mysqli_real_escape_string($con, trim($data->useremail));
	$useritemnameSS = mysqli_real_escape_string($con, trim($data->useritemname));
    $usercategorySS= mysqli_real_escape_string($con, trim($data->usercategory));
    $usercurrencySS = mysqli_real_escape_string($con, trim($data->usercurrency));
    
    $userpriceSS= mysqli_real_escape_string($con, trim($data->userprice));
    $useritemdescriptionSS = mysqli_real_escape_string($con, trim($data->useritemdescription));
   
    $query="select * from sauserlogin where sauseremail='$useremailSS'";
	$result = mysqli_query($con,$query );
	if(mysqli_num_rows($result) > 0){
		while($row=mysqli_fetch_array($result)){
            $userFname=$row["fname"];
            $userSname=$row["sname"];
            $userOname=$row["oname"];
            $userProfilePic=$row["profilepic"];
            $userStreet=$row["street"];
            $userCity=$row["city"];
            $userCountry=$row["country"];
            $userId=$row["sauserid"];

        }
		$add="insert into sacard(
            description, 
           
            price, 
            sauserid, 
            fname, 
            oname,
            sname, 
            propicture,
            street,
            city,
            country,
            currency,
            itemname,
            itemcategory
            
            
            )
                values( 
                    '$useritemdescriptionSS',
                   
                    '$userpriceSS',
                    '$userId',
                    '$userFname',
                    '$userOname',
                    '$userSname',
                    '$userProfilePic',
                    '$userStreet',
                    '$userCity',
                    '$userCountry',
                    '$usercurrencySS',
                    '$useritemnameSS',
                    '$usercategorySS'
                    
                    )";
		
    }

	$result = mysqli_query($con,$add );
	if($result ){
		
		// echo json_encode(["success"=>true,"insertid"=> $row]);
		echo json_encode(["success"=>true,"insertMsg"=> "Added Successfuly","useremail"=>$useremail ]);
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
