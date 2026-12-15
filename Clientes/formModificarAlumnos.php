<h2>Formulario Para modificar un cliente</h2>

<?php
//1.-Lee el ID del registro a modificar
//2.- crear la sentencia para crear todos los d ato del registro a modificar
//PASO 1 variable que lee el ID a modificar (1)
$numero_cliente = $_GET['numero_cliente'];

//PASO 2: crear la sentencia de lectura del registro
//variable conexion a la bse de datos 
$conexion = new mysqli('localhost','root','','empresa');
//Crear la consulta/sentencia
$query = "SELECT numero_cliente,nombres,apellidos,telefono,correo FROM clientes WHERE numero_cliente ='$numero_cliente'";
//verificar que la consulta no tenga errores o que existan datos
if ($resultado = mysqli_query($conexion,$query) )
{
	//si todo esta bien, agregar un arreglo para guardar la informacion 
	$DatosClientes = array();
	// hay registros?
	if (mysqli_num_rows ($resultado)>0)
	{	
		//mysqli_fetch_assoc, quiere decir acomodar la informacion por los campos y registros
		while ($renglon = mysqli_fetch_assoc ($resultado))
		{
			//QUITAR los corchetes solo es un registro
			$DatosClientes = array(
			//INDICE del arreglo	CAMPO de la Base De Datos
				'numero_cliente'=>$renglon['numero_cliente'],
				'nombres'=>$renglon['nombres'],
				'apellidos'=>$renglon['apellidos'],
				'telefono'=>$renglon['telefono'],
				'correo'=>$renglon['correo']
				);//fin del arreglo, NO BORRAN
		}//fin del while, NO BORRAR
	}//fin del if, NO BORRAR
}
else
{
	//si hubo un error desplegarlo 
	echo mysqli_error($conexion);
	print_r($DatosClientes);
}
?>
<center>
	<form name="frmModificarAlumno" id="frmModificarAlumno" action="Clientes/ModificarAlumnos.php" method = "POST">
     <!--El ID o llave primaria no se escribe en el formulario de REGISTRO-->
     <!--Los atributos son los de color rojo-->
	 
	  <label> numero_cliente*
		<input type="text" name="txtnumero_cliente" id="txtnumero_cliente" value="<?=$DatosClientes['numero_cliente'] ?>" readonly  />
	 </label></br>
	 <label> nombres*
		<input type="text" name="txtnombre" id="txtnombre" value="<?=$DatosClientes['nombres'] ?>"  required />
	 </label></br>
	 
	 <label> apellidos*
		<input type="text" name="txtapellidos" id="txtapellidos" value="<?=$DatosClientes['apellidos'] ?>"  required />
	 </label></br> 
	 
	 <label> telefono*
		<input type="text" name="txttelefono" id="txttelefono" value="<?=$DatosClientes['telefono'] ?>"  required />
	 </label></br>
	 
	 <label> correo*
		<input type="text" name="txtcorreo" id="txtcorreo" value="<?=$DatosClientes['correo'] ?>"  required />
	 </label></br>
	 
		<input type= "submit" name="btnmodificarAlumno" id="btnmodificarAlumno" value="Guardar" />
		</br>
    </form>
</center>