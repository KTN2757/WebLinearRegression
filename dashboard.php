<?php
include "db.php";

if(!isset($_SESSION['user_id'])){
	header("Location: login.html");
	exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT id,name FROM datasets WHERE user_id='$user_id'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Dashboard</title>
	<link rel="stylesheet" href="style.css">
	<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.bundle.js" integrity="sha512-zO8oeHCxetPn1Hd9PdDleg5Tw1bAaP0YmNvPY8CwcRyUk7d7/+nyElmFrB6f7vg4f7Fv4sui1mcep8RIEShczg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</head>

<body>
	<div class="topnav">
		<a href="dashboard.php">Dashboard</a>
		<a href="logout.php">Logout</a>
	</div>
	<div class="dashboard-container">
		<h1>Linear Regression Trainer</h1>
		<div class="section">
			<h2>Upload Dataset</h2>
			<form action="save_dataset.php" method="POST" enctype="multipart/form-data">
				<label for="datasetName">Dataset Name</label>
				<input type="text" id="datasetName" name="datasetName" required>
				<label for="csvFile">CSV File</label>
				<input type="file" id="csvFile" name="csvFile" required>
				<input type="submit" value="Upload">
			</form>
		</div>

		<div class="section">
			<h2>Train Model</h2>
			<label for="dataset">Select Dataset</label>
			<select id="dataset">
				<option value="">Select dataset</option>
				<?php
				while($row=$result->fetch_assoc())
					echo "<option value='".$row['id']."'>".$row['name']."</option>";
				?>
			</select>

			<label for="epochs">Epochs</label>
			<input type="number" id="epochs" value="1000">

			<label for="lr">Learning Rate</label>
			<input type="number" id="lr" value="0.001" step="0.0001">

			<button onclick="train()">Train Model</button>
		</div>

		<div class="section">
			<h2>Model Result</h2>
			<div id="result">No model trained yet</div>
			<canvas id="chart" style="max-height: 400px;"></canvas>
		</div>

		<div class="section">
			<h2>Prediction</h2>
			<label for="x">X value</label>
			<input type="number" id="x">
			<button onclick="predict()">Predict</button>
			<div id="prediction"></div>
		</div>
	</div>
	<script src="dashboard.js"></script>
</body>
</html>
