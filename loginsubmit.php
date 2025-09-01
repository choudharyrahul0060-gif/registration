<?php
include "database.php";
session_start();
if(isset($_POST['submit'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql="SELECT * FROM `register` WHERE email = '$email' AND password = '$password'";
    $result = Mysqli_query($conn, $sql);
    if($result->num_rows >0){
        $row = $result->fetch_assoc();
        $_SESSION['email'] = $email;
        echo"login sucessfully";
    }else{
        echo"invalid email and password";
    }
}
?>