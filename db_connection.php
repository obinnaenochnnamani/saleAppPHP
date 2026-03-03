<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: access");
header("Access-Control-Allow-Methods: POST");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

$con= new mysqli(
    'localhost',
    'saleapp',
    'saleapp', 
    'saleapp');
    if(!$con){
        
        die(mysqli_error($con));
        
    }
   