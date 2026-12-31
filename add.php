<?php 
require "./connect.php";
if($_SERVER['REQUEST_METHOD']=="POST"){
	$player_name=$_POST['playerName'];
	$age=$_POST['playerName'];
	$city_id=$_POST['cityID']
	try{
 $sql="INSERT INTO exam_players (player_name,age,city_id)VALUES(:player_name,:age,:city_id)";
 $stmt=$pdo->prepare($sql);
 $stmt->execute([":player_name"=>$player_name,":age"=>$age,":city_id"=>$city_id]);
 header("Location:index.php");
	}
	catch(PDOException $e){
		die($e->getMessage())
	}
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
<form action="add.php" method="post">
	<labels>Player name</labels><input type="text" name="playerName" id="name" required>
	<labels>age</labels><input type="number" name="age" id="age" required> 
	<labels>City id</labels><input type="number" name="cityId" id="city" required>
	<button type="submit">Submit</button>
</form>
</body>
</html>
<?php
require "./index.php";
?>