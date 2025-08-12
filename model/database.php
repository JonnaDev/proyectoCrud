<?php

function connection(){
$host = "127.0.0.1";
$user = "root";
$password = "";
$database = "crud";
$port = "3306";


$connect = mysqli_connect($host, $user, $password, $database, $port);


  return $connect;
};
?>