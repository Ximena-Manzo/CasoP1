CALIFICACIONES:
<?php
	$alumnos = ["Xime", "Danna", "Max", "Edu", "Daniel", "Erick", "Juan", "Alejandro", "Brandon", "Ailyn"];
	$calificaciones = ["10", "9", "8", "7", "6", "5", "4", "3", "2", "1", "0", "NP"];
?>


<html>
	<head></head>

	<style>
		body{
			font-family: Century Gothic, Arial;
		}

		#tabla {
			background-color: #DDFCFF;
			text-align: center;
			border: 3px solid #2C4354;
			margin-left: 550px;
		}

		th, td {
			border: 3px solid #2C4354;
			border-collapse: collapse;
		}

		h1 {
			color: #6691B0;
			text-align: center;
		}

		#boton {
			font-family: Century Gothic, Arial;
			background-color: #5D7185;
			color: white;
			font-size: 20px;
			border: none;
			border-radius: 5px;
			margin-left: 550px;
		}


	</style>


	<body>
		<h1>Mis alumnos</h1>
		<form method="POST" action="Est_CasoP1.php">
			<table id="tabla">
				<tr>
					<th>Nombre</th>
					<th>Calificación</th>
				</tr>
				<?php foreach ($alumnos as $alumno):?>
				<tr>
					<td><label><?php echo $alumno?></label></td>

					<td><select name="cbo<?php echo $alumno ?>">
						<?php foreach($calificaciones as $calif): ?>
							<option><?php echo $calif ?>
						</option>
						<?php endforeach; ?>
						
						</select>
					</td>
				<?php endforeach; ?>

				</tr>
			</table>
			<br>
			<input type="submit" id="boton">
		</form>
	</body>
</html>