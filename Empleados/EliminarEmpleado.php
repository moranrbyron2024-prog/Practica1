<?php
// $REQUEST es una variable global/supervariable, es un arreglo
// print_r 

var_dump($_REQUEST);

$conexion = new mysqli('localhost','root','','empresa');
// Lectura de las variables donde tiene la informacion capturada en el formulario
$id_empleado = $_REQUEST['id_empleado'];

// Si viene vacío, detener el script y mostrar un mensaje claro

//print_r($conexion);

// el ID o llave primaria no se escribe en la sentencia
// INSERT INTO clientes (campos) values (texto o cantidad)
// La cantidad de campos son la misma que la cantidad de datos o variables
// El orden de
$query = "DELETE FROM empleado WHERE id_empleado = '$id_empleado'";

// Verificar si hubo algun error
if($resultado = mysqli_query($conexion,$query))
{
	//echo "Cliente registrado";
	

?>
<h2>Empleado eliminado</h2>

<?php
}
else
{
	echo "Error al eliminar";
	echo exit(mysqli_error($conexion));
?>
<h2>Error al eliminar al empleado</h2>
<h2><?ECHO EXIT(mysqli_error($conexion))?></h2>
<?php	
}
?>