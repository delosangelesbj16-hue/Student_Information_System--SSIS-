<?php
$conn = new mysqli("localhost", "root", "", "ssis_db");

if($conn->connect_error){
  die("Database error");
}
?>
