<?php
// $REQUEST es una variable global/supervariable, es un arreglo
// print_r 

var_dump($_REQUEST);

$conexion = new mysqli('localhost','root','','empresa');
// Lectura de las variables donde tiene la informacion capturada en el formulario
$txtapellidos = $_REQUEST['txtapellidos'];
$txtnombres = $_REQUEST['txtnombres'];
$txtedad = $_REQUEST['txtedad'];
$txtcorreo = $_REQUEST['txtcorreo'];
//print_r($conexion);

// el ID o llave primaria no se escribe en la sentencia
// INSERT INTO clientes (campos) values (texto o cantidad)
// La cantidad de campos son la misma que la cantidad de datos o variables
// El orden de
$query = "INSERT INTO empleado (apellidos,nombres,edad,correo) values ('$txtapellidos','$txtnombres','$txtedad','$txtcorreo')";

// Verificar si hubo algun error
if($resultado = mysqli_query($conexion,$query))
{
	//echo "Cliente registrado";
	

?>
<h2>Cliente registrado</h2>
 <li><a href="http://Localhost/Practica_4/?accion=verListaAlumnos">Lista Alumnos </a></li>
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