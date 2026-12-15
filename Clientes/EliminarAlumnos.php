<?php
// $REQUEST es una variable global/supervariable, es un arreglo
// print_r 

var_dump($_REQUEST);

$conexion = new mysqli('localhost','root','','empresa');
// Lectura de las variables donde tiene la informacion capturada en el formulario
$txtnumero_cliente = $_REQUEST['txtnumero_cliente'] ?? $_REQUEST['numero_cliente'] ?? '';

// Si viene vacío, detener el script y mostrar un mensaje claro
if (empty($txtnumero_cliente)) {
    die("Error: No se proporcionó el número de cliente para eliminar.");
}

//print_r($conexion);

// el ID o llave primaria no se escribe en la sentencia
// INSERT INTO clientes (campos) values (texto o cantidad)
// La cantidad de campos son la misma que la cantidad de datos o variables
// El orden de
$query = "DELETE FROM clientes WHERE numero_cliente = '$txtnumero_cliente'";

// Verificar si hubo algun error
if($resultado = mysqli_query($conexion,$query))
{
	//echo "Cliente registrado";
	

?>
<h2>Cliente eliminado</h2>

<?php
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