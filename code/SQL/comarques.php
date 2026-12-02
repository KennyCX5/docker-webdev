<?php
$user = 'root';
$clau = 'root';
$bd = 'Municipis';
$host = 'host.docker.internal';

$connexio = mysqli_connect($host, $user, $clau, $bd);   //  establim la connexió amb el servidor i la BD


mysqli_set_charset($connexio, 'utf8');

if (mysqli_connect_errno()) {
    printf("Connexió fallida: %s\n", mysqli_connect_error());
    exit();
}

$sql = "SELECT * FROM municipi";

$resultat = mysqli_query($connexio, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
		body {
			font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
			font-size: 1.5em;
		}
		form,
		section {
			width: 50%;
			margin: 50px auto 0;
			text-align: center;
		}
		select, input {
			font-size: 1.5em;
		}
		table, tr, td, th {
			border: 1px solid gray;
			border-collapse: collapse;
			margin: 0 auto;
		}
		td {
			padding: 10px;
		}
	</style>
        
    
</head>
<body>
    
    
</body>
</html>