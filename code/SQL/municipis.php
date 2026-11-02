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
	<style>
		body {
			font-size: 1.25em;
			font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
		}

		h3,
		table {
			margin: 0 auto;
		}

		table,
		tr,
		td,
		th {
			border: 1px solid gray;
			border-collapse: collapse;
		}

		h3 {
			width: 50%;
		}
	</style>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
</head>

<body>
	<h3>Llistat de Municipis</h3>
	<table border="1">
		<tr>
			<th>Codi</th>
			<th>Municipi</th>
		</tr>

        <?php
        while ($fila = mysqli_fetch_array($resultat)) {
        ?>

            <tr>
                <td><?= $fila['id']; ?></td>
                <td>
                    <a href="<?= $fila['link'] ?>" >
                        <?= $fila['nom']; ?>
                    </a>
                </td>
            </tr>
        <?php
        }

        mysqli_close($connexio);
        ?>

</body>

</html>