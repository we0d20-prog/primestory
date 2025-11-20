<?php
$host = "sql104.infinityfree.com";
$user = "if0_40253984";     
$pass = "aVd76AU6bHE3";         
$db   = "if0_40253984_shop";   

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die(" Connection failed: " . $conn->connect_error);
}
?>