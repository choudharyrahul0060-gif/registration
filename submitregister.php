<?php
include "database.php";
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = (md5($_POST['password']));

    $sql = "INSERT INTO `register`(`name`, `email`, `password`)VALUE('$name', '$email', '$password')";
    $result = $conn->query($sql);
    if($result === TRUE){
        header("location: loginform.php");
    }else{
        echo"data is not added";
    }
}
    $conn->close();
?>