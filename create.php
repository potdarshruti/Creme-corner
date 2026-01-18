<?php
$con = new mysqli("localhost", "root", "" , "userdemo");
if(mysqli_connect_errno()){
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
}
$phpdbtable = "CREATE TABLE shop_register (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(15),
    password VARCHAR(255) NOT NULL)";

if(mysqli_query($con, $phpdbtable)){
    echo "Table created successfully";
} else{
    echo "Failed to create table: " . mysqli_error($con);
}
mysqli_close($con);
?>