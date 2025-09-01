<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "registration";

$conn = Mysqli_connect($servername, $username, $password, $dbname);

if($conn){
    //echo"connected sucessfully";
}else{
    echo"not connected";
}
?>