<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "linearregression";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error)
    die("Connection failed");
?>
