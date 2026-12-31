<?php
require "./connect.php";
try{
$sql="SELECT p.player_name,p.age,c.city_name FROM exam_players p INNER JOIN exam_cities c ON p.city_id =c.city_id;";
$result=$pdo->query($sql);
}
catch(PDOException $e){
	die($e->getMessage());
}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
	<table>
		<tr>
			<th>Player Name</th>
			<th>Age</th>
			<th>city_Name</th>
		</tr>
		<?php foreach ($result as $res):?>
		<tr>
			
					<td><?=htmlspecialchars($res['player_name'])?></td>
					<td><?=htmlspecialchars($res['age'])?></td>
					<td><?=htmlspecialchars($res['city_name'])?></td><br>
			
		</tr>
		<?php endforeach;?>

	</table>

		<a href="<?=header("Location:add.php")?>">Add</a>



</body>
</html>