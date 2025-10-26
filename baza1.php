<!doctype html>
<html>
<head>
	<meta charset="utf-8">
</head>
<body>
	<form method="post" action="baza1.php">
		<p><input type="number" name="nr">Podaj numer zespolu</p>
		<p><input type="number" name="nr_d">Podaj numer dyspozytora</p>
		<p><input type="text" name="adres">Podaj adres</p>
		<input type="reset" value="wyczysc">
		<input type="submit" value="zglos">
	</form>
<?php
	if(isset($_POST['nr']) && isset($_POST['nr_d']) && isset($_POST['adres']))
	{
		$nr = $_POST['nr'];
		$nr_d = $_POST['nr_d'];
		$adres = $_POST['adres'];
		$zapytanie = "INSERT INTO zgloszenia (id, ratownicy_id, dyspozytorzy_id, adres, pilne, czas_zgloszenia) VALUES (NULL, $nr, $nr_d, '$adres', 0, NOW());";
		$id = mysqli_connect('localhost','root','','pogotowie');
		mysqli_query($id,$zapytanie);
		
		
		
		mysqli_close($id);
	}

?>
</body>
</html>