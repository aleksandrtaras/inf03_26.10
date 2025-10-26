<!doctype html>
<html lang="pl">
<head>
	<meta charset="utf-8">
</head>
<body>
	<form method="post" action="baza3.php">
		<p><input type="text" name="imie">Podaj imie dyspozytora</p>
		<p><input type="text" name="nazwisko">Podaj nazwisko dyspozytora</p>
		<input type="reset" value="wyczysc">
		<input type="submit" value="zglos">
	</form>
<?php
	if(isset($_POST['imie']) && isset($_POST['nazwisko']))
	{
		$imie = $_POST['imie'];
		$nazwisko = $_POST['nazwisko'];
		$zapytanie = "INSERT INTO dyspozytorzy (id, imie, nazwisko) VALUES (NULL, '$imie', '$nazwisko');";
		$id = mysqli_connect('localhost','root','','pogotowie');
		mysqli_query($id,$zapytanie);
		$zap = "select * from dyspozytorzy";
		$dane = mysqli_query($id,$zap);
		echo "<table>";
		while($wiersz = mysqli_fetch_row($dane))
			echo "<tr><td>$wiersz[0]</td><td>$wiersz[1]</td><td>$wiersz[2]</td></tr>";
		echo "</table>";
		
		
		mysqli_close($id);
	}

?>
</body>
</html>