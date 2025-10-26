<><!doctype html>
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
	$zap = "select * from karty_wedkarskie";
	$dane = mysqli_query($id,$zap);
	echo "<table>";
		while($wiersz = mysqli_fetch_row($dane))
			echo "<tr><td>$wiersz[0]</td><td>$wiersz[1]</td><td>$wiersz[2]</td><td>$wiersz[3]</td><td>$wiersz[4]</td><td>$wiersz[5]</td></tr>";
	echo "</table>";
?>
<a href="dodaj.php" target="_blank"><button type="submit">wyslij</button></a>

</body>

</html>