<?php
//ModificarAlumnos.php código para actualizar la informacion de un REGISTRO

// Hay dos foemas de leer/visualizar la información capturada en el formulario

// print_r($_REQUEST)

//print_r($_POST);

$conexion = new mysqli('localhost','root','','empresa');
$txtid_empleado = $_REQUEST['txtid_empleado'];
$txtapellidos = $_REQUEST['txtapellidos'];
$txtnombre = $_REQUEST['txtnombre'];
$txtedad = $_REQUEST['txtedad'];
$txtcorreo = $_REQUEST['txtcorreo'];
//print_r($conexion);

// el ID o llave primaria no se escribe en la sentencia
// INSERT INTO clientes (campos) values (texto o cantidad)
// La cantidad de campos son la misma que la cantidad de datos o variables
// El orden de
// Sentencia de
//aintaxis  SET Nombretabla campo1=variable1, campo2=variable2, campo3=variable3 WHERE llave primaria = variable llave primaria
		$query = "UPDATE empleado SET apellidos ='$txtapellidos',
		nombres='$txtnombre',
		edad='$txtedad',
		correo='$txtcorreo' WHERE id_empleado='$txtid_empleado'";  

// Verificar si hubo algun error
if($resultado = mysqli_query($conexion,$query))
{
	//echo "Cliente registrado";
	

?>


<?php
echo "<p>Los datos se modificaron correctamente.</p>";

echo '
<meta http-equiv="refresh" content="1;url=../index.php">
';
}
}
else
{
	echo "Error al registrar";
	echo exit(mysqli_error($conexion));
?>
<h2>Error la registrar al cliente</h2>
<h2><?ECHO EXIT(mysqli_error($conexion))?></h2>
<?php	
}
?>
