<h2>Formulario Para modificar un cliente</h2>

<?php
//1.-Lee el ID del registro a modificar
//2.- crear la sentencia para crear todos los d ato del registro a modificar
//PASO 1 variable que lee el ID a modificar (1)
$num_proveedor = $_GET['num_proveedor'];

//PASO 2: crear la sentencia de lectura del registro
//variable conexion a la bse de datos 
$conexion = new mysqli('localhost','root','','empresa');
//Crear la consulta/sentencia
$query = "SELECT num_proveedor,nombre,direccion,telefono,correo FROM proveedor WHERE num_proveedor ='$num_proveedor'";
//verificar que la consulta no tenga errores o que existan datos
if ($resultado = mysqli_query($conexion,$query) )
{
	//si todo esta bien, agregar un arreglo para guardar la informacion 
	$DatosProveedor = array();
	// hay registros?
	if (mysqli_num_rows ($resultado)>0)
	{	
		//mysqli_fetch_assoc, quiere decir acomodar la informacion por los campos y registros
		while ($renglon = mysqli_fetch_assoc ($resultado))
		{
			//QUITAR los corchetes solo es un registro
			$DatosProveedor = array(
			//INDICE del arreglo	CAMPO de la Base De Datos
				'num_proveedor'=>$renglon['num_proveedor'],
				'nombre'=>$renglon['nombre'],
				'direccion'=>$renglon['direccion'],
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
	print_r($DatosProveedor);
}
?>
<center>
	<form name="frmModificarProveedor" id="frmModificarProveedor" action="Proveedor/ModificarProveedor.php" method = "POST">
     <!--El ID o llave primaria no se escribe en el formulario de REGISTRO-->
     <!--Los atributos son los de color rojo-->
	 
	  <label> num_proveedor*
		<input type="text" name="txtnum_proveedor" id="txtnum_proveedor" value="<?=$DatosProveedor['num_proveedor'] ?>" readonly  />
	 </label></br>
	 <label> nombre*
		<input type="text" name="txtnombre" id="txtnombre" value="<?=$DatosProveedor['nombre'] ?>"  required />
	 </label></br>
	 
	 <label> direccion*
		<input type="text" name="txtdireccion" id="txtdireccion" value="<?=$DatosProveedor['direccion'] ?>"  required />
	 </label></br> 
	 
	 <label> telefono*
		<input type="text" name="txttelefono" id="txttelefono" value="<?=$DatosProveedor['telefono'] ?>"  required />
	 </label></br>
	 
	 <label> correo*
		<input type="text" name="txtcorreo" id="txtcorreo" value="<?=$DatosProveedor['correo'] ?>"  required />
	 </label></br>
	 
		<input type= "submit" name="btnmodificarProveedor" id="btnmodificarProveedor" value="Guardar" />
		</br>
    </form>