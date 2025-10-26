<!doctype html>
<html lang="pl">
<head>
	<meta charset="utf-8">
</head>
<body>
	<form action="dodaj.php" method="post">
		<p><input type="text" name="imie">Podaj imie</p>
		<p><input type="text" name="nazwisko">Podaj nazwisko</p>
		<p><input type="text" name="adres">Podaj adres</p>
		<p><input type="date" name="data">Data zezwolenia</p>
		<p><input type="number" name="punkty">Podaj punkty</p>
		<input type="submit" value="DODAJ">
	</form>
<?php
	if(isset($_POST['imie']))
	{
		$imie = $_POST['imie'];
		$nazwisko = $_POST['nazwisko'];
		$adres = $_POST['adres'];
		$data = $_POST['data'];
		$punkty = $_POST['punkty'];
		$zap = "INSERT INTO karty_wedkarskie (id, imie, nazwisko, adres, data_zezwolenia, punkty) VALUES (NULL, '$imie', '$nazwisko', '$adres', $data, $punkty);";
		$id = mysqli_connect('localhost','root','','pogotowie');
		mysqli_query($id,$zap);
		mysqli_close($id);
	}



?>
</body>

</html>