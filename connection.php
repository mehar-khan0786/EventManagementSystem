<?php
$host = "localhost";     // or 127.0.0.1
$port = "3306";          // Change if you use a different port
$username = "root";      // Your MySQL Workbench username
$password = "meharkhan";          // Your MySQL Workbench password
$database = "eventpro";    // Name of the database you want to connect to

$conn=new PDO("mysql:host=$host;dbname=eventpro",$username,$password);
$conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);


?>