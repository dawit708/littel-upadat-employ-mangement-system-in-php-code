<?php
include 'regconnect.php';
session_start();

// SIGN UP
if(isset($_POST['signup'])){

   $firsName = $_POST['FName'];
   $lastName = $_POST['LName']; 
   $Email    = $_POST['Email'];
   $password = md5($_POST['password']);

   // Check Email
   $checkEmail = "SELECT * FROM users WHERE Email='$Email'";
   $result = $conn->query($checkEmail);

   if($result->num_rows > 0){
       echo "Email Address already Exists!";
   } else {

       $insertQuery = "INSERT INTO users(FName,LName,Email,password)
                       VALUES('$firsName','$lastName','$Email','$password')";

       if($conn->query($insertQuery) === TRUE){
            header("Location: register.php");
            exit();
       } else {
            echo "Error: ".$conn->error;
       }
   }
}

// SIGN IN
if(isset($_POST['signIn'])){

    $Email = $_POST['Email']; 
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM users WHERE Email='$Email' AND password='$password'";
    $result = $conn->query($sql);

    if($result->num_rows > 0){

        $row = $result->fetch_assoc();
        $_SESSION['Email'] = $row['Email'];

        header("Location: home.php");
        exit();

    } else {
        echo "Incorrect Email or Password";
    }
}
?>
