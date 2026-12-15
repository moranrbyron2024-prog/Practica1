<?php
//ModificarAlumnos.php código para actualizar la informacion de un REGISTRO

// Hay dos foemas de leer/visualizar la información capturada en el formulario

// print_r($_REQUEST)

//print_r($_POST);

$conexion = new mysqli('localhost','root','','empresa');
$txtnum_proveedor = $_REQUEST['txtnum_proveedor'];
$txtnombre = $_REQUEST['txtnombre'];
$txtdireccion = $_REQUEST['txtdireccion'];
$txttelefono = $_REQUEST['txttelefono'];
$txtcorreo = $_REQUEST['txtcorreo'];
//print_r($conexion);

// el ID o llave primaria no se escribe en la sentencia
// INSERT INTO clientes (campos) values (texto o cantidad)
// La cantidad de campos son la misma que la cantidad de datos o variables
// El orden de
// Sentencia de
//aintaxis  SET Nombretabla campo1=variable1, campo2=variable2, campo3=variable3 WHERE llave primaria = variable llave primaria
		$query = "UPDATE proveedor SET nombre ='$txtnombre',
		direccion='$txtdireccion',
		telefono='$txttelefono',
		correo='$txtcorreo' WHERE num_proveedor='$txtnum_proveedor'";  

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
else
{
	echo "Error al registrar";
	echo exit(mysqli_error($conexion));
?>
<h2>Error la modificar al proveedor</h2>
<h2><?ECHO EXIT(mysqli_error($conexion))?></h2>
<?php	
}
?>
