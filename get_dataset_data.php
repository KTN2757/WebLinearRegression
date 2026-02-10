<?php
include "db.php";

$dataset_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

$sql = "SELECT data FROM datasets WHERE id = '$dataset_id' AND user_id = '$user_id'";
$result = $conn->query($sql);

if($result->num_rows > 0){
    $row = $result->fetch_assoc();
    echo $row['data'];
}
?>