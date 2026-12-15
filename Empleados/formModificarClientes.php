<h2>Formulario Para modificar un empleado</h2>

<?php
//1.-Lee el ID del registro a modificar
//2.- crear la sentencia para crear todos los d ato del registro a modificar
//PASO 1 variable que lee el ID a modificar (1)

    $id_empleado = $_GET['id_empleado'];


//PASO 2: crear la sentencia de lectura del registro
//variable conexion a la bse de datos 
$conexion = new mysqli('localhost','root','','empresa');
//Crear la consulta/sentencia
$query = "SELECT id_empleado,apellidos,nombres,edad,correo FROM empleado WHERE id_empleado ='$id_empleado'";
//verificar que la consulta no tenga errores o que existan datos
if ($resultado = mysqli_query($conexion,$query) )
{
	//si todo esta bien, agregar un arreglo para guardar la informacion 
	$DatosEmpleados = array();
	// hay registros?
	if (mysqli_num_rows ($resultado)>0)
	{	
		//mysqli_fetch_assoc, quiere decir acomodar la informacion por los campos y registros
		while ($renglon = mysqli_fetch_assoc ($resultado))
		{
			//QUITAR los corchetes solo es un registro
			$DatosEmpleados = array(
			//INDICE del arreglo	CAMPO de la Base De Datos
				'id_empleado'=>$renglon['id_empleado'],
				'apellidos'=>$renglon['apellidos'],
				'nombres'=>$renglon['nombres'],
				'edad'=>$renglon['edad'],
				'correo'=>$renglon['correo']
				);//fin del arreglo, NO BORRAN
		}//fin del while, NO BORRAR
	}//fin del if, NO BORRAR
}
else
{
	//si hubo un error desplegarlo 
	echo mysqli_error($conexion);
	print_r($DatosEmpleados);
}
?>
<center>
	<form name="frmModificarEmpleado" id="frmModificarEmpleado" action="Empleados/ModificarClientes.php" method = "POST">
     <!--El ID o llave primaria no se escribe en el formulario de REGISTRO-->
     <!--Los atributos son los de color rojo-->
	 
	  <label> id_empleado*
		<input type="text" name="txtid_empleado" id="txtid_empleado" value="<?=$DatosEmpleados['id_empleado'] ?>" readonly  />
	 </label></br>
	 
	 <label> apellidos*
		<input type="text" name="txtapellidos" id="txtapellidos" value="<?=$DatosEmpleados['apellidos'] ?>"  required />
	 </label></br> 
	 
	 <label> nombres*
		<input type="text" name="txtnombre" id="txtnombre" value="<?=$DatosEmpleados['nombres'] ?>"  required />
	 </label></br>
	 
	 <label> edad*
		<input type="text" name="txtedad" id="txtedad" value="<?=$DatosEmpleados['edad'] ?>"  required />
	 </label></br>
	 
	 <label> correo*
		<input type="text" name="txtcorreo" id="txtcorreo" value="<?=$DatosEmpleados['correo'] ?>"  required />
	 </label></br>
	 
		<input type= "submit" name="btnmodificarEmpleado" id="btnmodificarEmpleado" value="Guardar" />
		</br>
    </form>
</center>