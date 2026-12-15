<h2>Formulario Para modificar un alumno</h2>

<?php
//1.-Lee el ID del registro a modificar
//2.- crear la sentencia para crear todos los d ato del registro a modificar
//PASO 1 variable que lee el ID a modificar (1)
$id_alumno = $_GET['id_alumno'];

//PASO 2: crear la sentencia de lectura del registro
//variable conexion a la bse de datos 
$conexion = new mysqli('localhost','root','','empresa');
//Crear la consulta/sentencia
$query = "SELECT id_alumno,amaterno,apaterno,nombres,edad,grupo,altura FROM alumnos WHERE id_alumno ='$id_alumno'";
//verificar que la consulta no tenga errores o que existan datos
if ($resultado = mysqli_query($conexion,$query) )
{
	//si todo esta bien, agregar un arreglo para guardar la informacion 
	$DatosAlumnos = array();
	// hay registros?
	if (mysqli_num_rows ($resultado)>0)
	{	
		//mysqli_fetch_assoc, quiere decir acomodar la informacion por los campos y registros
		while ($renglon = mysqli_fetch_assoc ($resultado))
		{
			//QUITAR los corchetes solo es un registro
			$DatosAlumnos = array(
			//INDICE del arreglo	CAMPO de la Base De Datos
				'id_alumno'=>$renglon['id_alumno'],
				'apaterno'=>$renglon['apaterno'],
				'amaterno'=>$renglon['amaterno'],
				'nombres'=>$renglon['nombres'],
				'edad'=>$renglon['edad'],
				'grupo'=>$renglon['grupo'],
				'altura'=>$renglon['altura']
				);//fin del arreglo, NO BORRAN
		}//fin del while, NO BORRAR
	}//fin del if, NO BORRAR
}
else
{
	//si hubo un error desplegarlo 
	echo mysqli_error($conexion);
	print_r($DatosAlumnos);
}
?>
<center>
	<form name="frmModificarEjemplo" id="frmModificarEjemplo" action="Alumnos/ModificarEjemplo.php" method = "POST">
     <!--El ID o llave primaria no se escribe en el formulario de REGISTRO-->
     <!--Los atributos son los de color rojo-->
	 
	  <label> id_alumno*
		<input type="text" name="txtid_alumno" id="txtid_alumno" value="<?=$DatosAlumnos['id_alumno'] ?>" readonly  />
	 </label></br>
	 <label> apellido paterno*
		<input type="text" name="txtapaterno" id="txtamaterno" value="<?=$DatosAlumnos['apaterno'] ?>"  required />
	 </label></br>
	 
	 <label> apellido materno*
		<input type="text" name="txtamaterno" id="txtamaterno" value="<?=$DatosAlumnos['amaterno'] ?>"  required />
	 </label></br> 
	 
	 <label> nombres*
		<input type="text" name="txtnombres" id="txtnombres" value="<?=$DatosAlumnos['nombres'] ?>"  required />
	 </label></br>
	 
	 <label> edad*
		<input type="text" name="txtedad" id="txtedad" value="<?=$DatosAlumnos['edad'] ?>"  required />
	 </label></br>
	 
	  <label> grupo*
		<input type="text" name="txtgrupo" id="txtgrupo" value="<?=$DatosAlumnos['grupo'] ?>"  required />
	 </label></br>
	 
	  <label> altura*
		<input type="text" name="txtaltura" id="txtaltura" value="<?=$DatosAlumnos['altura'] ?>"  required />
	 </label></br>
	 
	 
	 
		<input type= "submit" name="btnmodificarEjemplo" id="btnmodificarEjemplo" value="Guardar" />
		</br>
    </form>
</center>