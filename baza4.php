<!doctype html>
<html lang="pl">
<head>
	<meta charset="utf-8">
	<style type="text/css">
		table{
			border:1px solid black;
			border-collapse:collapse;
		}
		td,th{
			border:1px solid black;
		}
	</style>
</head>
<body>
<?php
	$id = mysqli_connect('localhost','root','','pogotowie');
	$zap = "select * from dyspozytorzy";
	$dane = mysqli_query($id,$zap);

?>
	<form method="post" action="baza4.php">
		<select name="wybor">
			<?php
			while($wiersz = mysqli_fetch_row($dane))
				echo "<option value=".$wiersz[0].">$wiersz[0] $wiersz[1] $wiersz[2]</option>";
			?>
		</select>
		<br><br>
		<button type="submit">wyslij</button>
	</form>
<?php
	if(isset($_POST['wybor']))
	{
		$wyb = $_POST['wybor'];
		echo "<p>$wyb</p>";
		$zap = "select * from zgloszenia where dyspozytorzy_id=$wyb";
		$dane = mysqli_query($id,$zap);
		echo "<table>";
		echo "<tr><th>id</th> <th>id_ratownika</th> <th>id_dyspozytora</th> <th>adres</th> <th>pilne</th> <th>czas_zgloszenia</th></tr>";
		while($wiersz = mysqli_fetch_row($dane))
			echo "<tr><td>$wiersz[0]</td><td>$wiersz[1]</td><td>$wiersz[2]</td><td>$wiersz[3]</td><td>$wiersz[4]</td><td>$wiersz[5]</td></tr>";
		echo "</table>";
	}

	mysqli_close($id);
?>
</body>

</html>