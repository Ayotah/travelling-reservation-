<?php

$servername="localhost";
$username="root";
$password="";
$db="form";




// create connection 
$conn = new mysqli($servername,$username,$password,$db);

// check connection
 if ($conn->connect_errno){
    die('connect fail'.$conn->connect_errno);
 }



?>