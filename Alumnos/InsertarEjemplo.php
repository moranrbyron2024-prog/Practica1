<?php
// $REQUEST es una variable global/supervariable, es un arreglo
// print_r 



$conexion = new mysqli('localhost','root','','empresa');
// Lectura de las variables donde tiene la informacion capturada en el formulario
$txtapaterno = $_REQUEST['txtapaterno'];
$txtamaterno = $_REQUEST['txtamaterno'];
$txtnombres = $_REQUEST['txtnombres'];
$txtedad = $_REQUEST['txtedad'];
$txtgrupo = $_REQUEST['txtgrupo'];
$txtaltura = $_REQUEST['txtaltura'];
//print_r($conexion);

// el ID o llave primaria no se escribe en la sentencia
// INSERT INTO clientes (campos) values (texto o cantidad)
// La cantidad de campos son la misma que la cantidad de datos o variables
// El orden de
$query = "INSERT INTO alumnos (apaterno,amaterno,nombres,edad,grupo,altura) values ('$txtapaterno','$txtamaterno','$txtnombres','$txtedad','$txtgrupo','$txtaltura')";

// Verificar si hubo algun error
if($resultado = mysqli_query($conexion,$query))
{
	//echo "Cliente registrado";
	

?>
<h2>Alumno registrado</h2>
 
<?php
}
else
{
	echo "Error al registrar";
	echo exit(mysqli_error($conexion));
?>
<h2>Error la registrar al alumno</h2>

<?php	
}
?>