<!doctype html>
<html lang="pl">
<head>
	<meta charset="utf-8">
</head>
<body>
	<form method="post" action="baza2.php">
		<p><input type="number" name="id_karetki">Podaj numer karetki</p>
		<p><input type="text" name="rat1">Podaj dane pierwszego ratownika</p>
		<p><input type="text" name="rat2">Podaj dane drugiego ratownika</p>
		<p><input type="text" name="rat3">Podaj dane trzeciego ratownika</p>
		<input type="reset" value="wyczysc">
		<input type="submit" value="zglos">
	</form>
<?php
	if(isset($_POST['id_karetki']) && isset($_POST['rat1']) && isset($_POST['rat2']) && isset($_POST['rat3']))
	{
		$id_karetki = $_POST['id_karetki'];
		$rat1 = $_POST['rat1'];
		$rat2 = $_POST['rat2'];
		$rat3 = $_POST['rat3'];
		$zapytanie = "INSERT INTO ratownicy (id, nrKaretki, ratownik1, ratownik2, ratownik3) VALUES (NULL, $id_karetki, '$rat1', '$rat2', '$rat3');";
		$id = mysqli_connect('localhost','root','','pogotowie');
		mysqli_query($id,$zapytanie);
		
		
		
		mysqli_close($id);
	}

?>
</body>
</html>