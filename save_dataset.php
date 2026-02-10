<?php
include "db.php";

$user_id = $_SESSION['user_id'];
$name = $_POST['datasetName'];
$data = file_get_contents($_FILES['csvFile']['tmp_name']);

$sql = "INSERT INTO datasets(user_id,name,data) VALUES('$user_id','$name','$data')";

$conn->query($sql);
echo "<script>alert('Successfully saved dataset!'); window.location='dashboard.php';</script>";
?>
