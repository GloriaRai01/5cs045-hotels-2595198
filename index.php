<?php
require_once __DIR__ . '/connect.php';

if($_SERVER['REQUEST_METHOD']=='POST'){

	$hotel_id = trim($_POST['hotel_id'] ?? "");
	$hotel_name = trim($_POST['hotel_name'] ?? "");
	$price = trim($_POST['price'] ?? "");
	$city_id = trim($_POST['city_id'] ?? "");

	$sql = "INSERT INTO exam_hotels (hotel_name, price, city_id) VALUES (?,?,?)";
	$stmt = $pdo->prepare($sql);
	$stmt->execute([$hotel_name,$price,$city_id]);

	header('Location: index.php');
	exit();
}

$sql = "SELECT h.hotel_name, h.price, c.city_name
		FROM exam_hotels as h
		LEFT JOIN exam_cities as c
		ON h.city_id = c.city_id
		ORDER BY hotel_id ASC";
$stmt = $pdo->query($sql);
$results = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Hotels</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<main>
		<h1 class="heading">Hotels</h1>
		<section class="section">
			<form method="post">
				<div class="input">
				<label>Hotel name: </label>
				<input type="text" name="hotel_name" required>
				</div>

				<div class="input">
				<label>Price: </label>
				<input type="number" name="price" required>
				</div>

				<div class="input">
				<label>City ID: </label>
				<input type="number" name="city_id" required>
				</div>

				<div class="action">
				<button class="btn" type="submit">Add Hotel</button>	
				</div>
				
			</form>
		</section>
		
		<section class="section">
			<table>
				<thead>
					<tr>
						<th>Hotel name: </th>
						<th>Price: </th>
						<th>City name: </th>
					</tr>
				</thead>
				<tbody>
					<?php foreach($results as $row): ?>
					<tr>
						<td><?=htmlspecialchars($row['hotel_name'] ?? "")?></td>
						<td><?=htmlspecialchars($row['price']?? "")?></td>
						<td><?=htmlspecialchars($row['city_name']?? "")?></td>
					</tr>
				<?php endforeach ?>
				</tbody>
			</table>
		</section>
	</main>
</body>
</html>