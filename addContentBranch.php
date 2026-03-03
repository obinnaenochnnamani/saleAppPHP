<?php 
require 'db_connection.php';



$data = json_decode(file_get_contents("php://input"));




if(isset($data->useritemdescription)
	&& isset($data->useritemname) 
    && isset($data->usercategory)
    && isset($data->usercurrency)
    && isset($data->userprice)
    && isset($data->useremail)
    && isset($data->pictureName)
   
	){
		
	$useritemdescription = mysqli_real_escape_string($con, trim($data->useritemdescription));
	$useritemname = mysqli_real_escape_string($con, trim($data->useritemname));
    $usercategory= mysqli_real_escape_string($con, trim($data->usercategory));
    $usercurrency = mysqli_real_escape_string($con, trim($data->usercurrency));
    $userprice = mysqli_real_escape_string($con, trim($data->userprice));
    $useremail= mysqli_real_escape_string($con, trim($data->useremail));
    $itempicture= mysqli_real_escape_string($con, trim($data->pictureName));
    $q="select * from sauserlogin where sauseremail='$useremail' ";
    $result=mysqli_query($con, $q);
    if(mysqli_num_rows($result)>0){
        while($row=mysqli_fetch_array($result)){
            $first_name=$row['fname'];
            $last_name=$row['sname'];
            $other_name=$row['oname'];
            $profile_picture=$row['profilepic'];
            $user_street=$row['street'];
            $user_city=$row['city'];
            $user_country=$row['country'];
            $user_id=$row['sauserid'];
        }
        $query="insert into sacard(
            description, 
            itemname, 
            itemcategory, 
            currency, 
            price, 
            fname,
            sname,
            oname,
            propicture,
            street,
            city,
            country,
            sauserid,
            picture, 
            usermail
            

            )
                values( 
                    '$useritemdescription',
                    '$useritemname',
                    '$usercategory',
                    '$usercurrency',
                    '$userprice ',
                    '$first_name',
                    '$last_name',
                    '$other_name',
                    '$profile_picture',
                    '$user_street',
                    '$user_city',
                    '$user_country',
                    '$user_id',
                    '$itempicture',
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

    }
    
    
    


} else{
    echo json_encode(["success"=>false,"msg"=>"Please fill all the required fields!"]);
	return;
}
?>
