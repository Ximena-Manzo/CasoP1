ESTADISTICAS:
<?php
	$alumnos = ["Xime", "Danna", "Max", "Edu", "Daniel", "Erick", "Juan", "Alejandro", "Brandon", "Ailyn"];

	//Definir variables
	$aprobados=0;
	$reprobados=0;
	$suma=0;
	$count_calif=0;
	$peor=10;
	$mejor=0;
	$num_np=0;
	$oportunidad="";
	$promedio=0;
	$por_aprobado=0;
	$por_reprobados=0;

	foreach ($_REQUEST as $calif) {
		if ($calif=="NP") {
				$num_np++;
		}	else {
				//Pasa la cadena calificación a entero
				$entero_calif = (int)$calif;

				//Suma 
				$suma = $suma + $entero_calif;

				//Agrega 1 a la cuenta de total
				$count_calif++;

				if ($entero_calif<=5) {
					$reprobados++;
					} else { 
						$aprobados++;	
					}

					if ($entero_calif > $mejor){ $mejor=$entero_calif;}
					if ($entero_calif < $peor){ $peor=$entero_calif;}

		
				}
	}		


		if ($count_calif>0) {
			//Promedio
			$promedio = $suma / $count_calif;

			//Porcentaje aprobados
			$por_aprobado = ($aprobados*100) / $count_calif;

			//Porcentaje reprobados
			$por_reprobados = ($reprobados*100) / $count_calif;
		} else {
			//Nada
		} 

		foreach ($alumnos as $alumno) {
			$dato = "cbo$alumno";
			$calif = $_REQUEST[$dato];

			if ($calif != "NP") {
				$ent_calif= (int)$calif;
				if ($ent_calif == 6) {
					$oportunidad .= "$alumno esta dentro del área de oportunidad. Con una calificación de: $ent_calif <br>";
				}
			}
		}

		//Imprimir en pantalla
		echo "Aprovechamiento General: $promedio <br>";
		echo "Porcentaje de Aprobados: $por_aprobado% <br>";
		echo "Porcentaje de Reprobados: $por_reprobados% <br>";
		echo "Mejor calificación: $mejor <br>";
		echo "Peor calificación: $peor <br>";
		echo "Cantidad de NP: $num_np <br>";

		if ($oportunidad != "") {
			echo $oportunidad;
		} else {
			echo "Nadie se encuentra en área de oportunidad. <br>";
		}
?>