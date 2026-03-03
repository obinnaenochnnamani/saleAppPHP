<?php




$con= new mysqli(
    'localhost',
    'phpReact',
    'phpReact121', 
    'phpreact');
    
    if(!$con){
        // echo 'connected';
        die(mysqli_error($con));
    }
     
    


?>