<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $uname = $_POST['uname'];
    $pw = password_hash($_POST['pw'], PASSWORD_DEFAULT);
    
    $check_sql = "SELECT * FROM users WHERE uname = '$uname' OR email = '$email'";
    $check_result = $conn->query($check_sql);
    
    if ($check_result->num_rows > 0) {
        echo "<script>alert('Username or email already exists!'); window.location='signup.html';</script>";
    } else {
        $sql = "INSERT INTO users (`email`, `uname`, `pw`) VALUES ('$email', '$uname', '$pw')";
        
        if ($conn->query($sql)) {
            echo "<script>alert('Signup successful!'); window.location='login.html';</script>";
        } else {
            echo "<script>alert('Error: " . $conn->error . "'); window.location='signup.html';</script>";
        }
    }
}
?>