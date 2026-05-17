<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "ghar_ki_rasoi";

$conn = mysqli_connect($host,$user,$password,$database);

if(!$conn){
die("Database Connection Failed");
}

?>