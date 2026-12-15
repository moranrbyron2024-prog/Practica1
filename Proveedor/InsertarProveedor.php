<?php
// $REQUEST es una variable global/supervariable, es un arreglo
// print_r 

var_dump($_REQUEST);

$conexion = new mysqli('localhost','root','','empresa');
// Lectura de las variables donde tiene la informacion capturada en el formulario
$txtnombre = $_REQUEST['txtnombre'];
$txtdireccion = $_REQUEST['txtdireccion'];
$txttelefono = $_REQUEST['txttelefono'];
$txtcorreo = $_REQUEST['txtcorreo'];
//print_r($conexion);

// el ID o llave primaria no se escribe en la sentencia
// INSERT INTO clientes (campos) values (texto o cantidad)
// La cantidad de campos son la misma que la cantidad de datos o variables
// El orden de
$query = "INSERT INTO proveedor (nombre,direccion,telefono,correo) values ('$txtnombre','$txtdireccion','$txttelefono','$txtcorreo')";

// Verificar si hubo algun error
if($resultado = mysqli_query($conexion,$query))
{
	//echo "Cliente registrado";
	

?>
<h2>Proveedor registrado</h2>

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