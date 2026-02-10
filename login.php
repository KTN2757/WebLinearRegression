<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $uname = $_POST['uname'];
    $pw = $_POST['pw'];
    
    $sql = "SELECT * FROM users WHERE uname = '$uname'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        if (password_verify($pw, $user['pw'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['uname'];
            echo "<script>alert('Login successful!'); window.location='dashboard.php';</script>";
        } else {
            echo "<script>alert('Wrong password!'); window.location='login.html';</script>";
        }
    } else {
        echo "<script>alert('User not found!'); window.location='login.html';</script>";
    }
}
?>