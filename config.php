<?php
$server = 'localhost';//127.0.0.1 or ip for hosting
$username = 'root';
$password = 'root';
$db_name = 'db1';

// $conn = @mysqli_connect($server,$username,$password,$db_name);
// if(!$conn){
//     die("Connect Error");
// }
// @ تمنع يظهر لي نوع الخطأ
$conn = mysqli_connect($server, $username, $password, $db_name);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$conn->query("SET NAMES utf8");
$conn->query("SET CHARACTER SET utf8");
$conn->set_charset("utf8");

// لدعم اللغة العربية
