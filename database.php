<?php
$dbHost = "localhost:4306";
$dbUser = "root";
$dbPass = "";
$dbName = "uniformstock";
$conn = mysqli_connect($dbHost , $dbUser , $dbPass , $dbName);
if(!$conn){
  die("Something went wrong!");
}
?>