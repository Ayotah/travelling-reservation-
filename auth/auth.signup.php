<?php

//connecting to the database
require "../conn/conn.php";

//defining initial values for variables
$name =$email= $password =$confirm_password= "";
$nameErr =$emailErr=  $passwordErr = $confirmedErr= "";

//getting post array varibles
if($_SERVER['REQUEST_METHOD'] == "POST"){
    $name = $_POST["name"];
    $email = $_POST["email"];
    $passowrd = $_POST["password"];

    //checking if values are set
    if(empty($name) || empty($email) || empty($passowrd)){
        $nameErr =" this field is required";
        $emailErr=  " this field is required";
        $passwordErr = " this field is required";
        $confirmedErr= " this field is required";

        header("Location: ../registration.php");
    }

    $hash = password_hash($passowrd,PASSWORD_DEFAULT);

    //insert the data 
    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES(?,?,?)");
    $stmt->bind_param("sss", $name, $email, $hash);

    if($stmt->execute() == true){
        header("Location: ../signin.php");
    }else{
        echo "failed to submit data ...";
    }
    
}

$conn->close();