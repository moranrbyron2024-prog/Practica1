<div id="resultadosBusqueda" class="resultados-entrada"><?php
// Establecer la conexión con la base de datos.
$conexion = new mysqli('localhost', 'root', '', 'empresa');

if ($conexion->connect_error) {
    die('Error de conexión: ' . $conexion->connect_error);
}

$conexion->set_charset('utf8mb4');

// Obtener el nombre de la tabla escrito en el buscador.
$busqueda = strtolower(trim($_GET['q'] ?? ''));

// Si el buscador está vacío, mostrar todas las tablas.
// Si tiene texto, mostrar las tablas cuyo nombre coincida.
function mostrarTabla($tabla, $busqueda)
{
    $tabla = strtolower($tabla);
    $busqueda = strtolower(trim($busqueda));

    if ($busqueda === '') {
        return true;
    }

    // También permite escribir el nombre en singular o plural
    // cuando uno contiene al otro, por ejemplo proveedor/proveedores.
    return strpos($tabla, $busqueda) !== false || strpos($busqueda, $tabla) !== false;
}

// Inicializar todos los arreglos para evitar variables no definidas.
$listaAlumno = array();
$listaempleados = array();
$listaCliente = array();
$listaProductos = array();
$listaProveedor = array();


// ------------------------- ALUMNOS -------------------------
$queryalumnos = "SELECT id_alumno, apaterno, amaterno, nombres, edad, grupo, altura FROM alumnos";
$resultado = mysqli_query($conexion, $queryalumnos);

if ($resultado) {
    while ($renglon = mysqli_fetch_assoc($resultado)) {
        $listaAlumno[] = array(
            'id_alumno' => $renglon['id_alumno'],
            'apaterno' => $renglon['apaterno'],
            'amaterno' => $renglon['amaterno'],
            'nombres' => $renglon['nombres'],
            'edad' => $renglon['edad'],
            'grupo' => $renglon['grupo'],
            'altura' => $renglon['altura']
        );
    }
} else {
    echo 'Error al consultar alumnos: ' . mysqli_error($conexion);
}

// ------------------------ EMPLEADOS ------------------------
$queryempleados = "SELECT id_empleado, apellidos, nombres, edad, correo FROM empleado";
$resultado = mysqli_query($conexion, $queryempleados);

if ($resultado) {
    while ($renglon = mysqli_fetch_assoc($resultado)) {
        $listaempleados[] = array(
            'id_empleado' => $renglon['id_empleado'],
            'apellidos' => $renglon['apellidos'],
            'nombres' => $renglon['nombres'],
            'edad' => $renglon['edad'],
            'correo' => $renglon['correo']
        );
    }
} else {
    echo 'Error al consultar empleados: ' . mysqli_error($conexion);
}

// ------------------------- CLIENTES -------------------------
$queryclientes = "SELECT numero_cliente, nombres, apellidos, telefono, correo FROM clientes";
$resultado = mysqli_query($conexion, $queryclientes);

if ($resultado) {
    while ($renglon = mysqli_fetch_assoc($resultado)) {
        $listaCliente[] = array(
            'numero_cliente' => $renglon['numero_cliente'],
            'nombres' => $renglon['nombres'],
            'apellidos' => $renglon['apellidos'],
            'telefono' => $renglon['telefono'],
            'correo' => $renglon['correo']
        );
    }
} else {
    echo 'Error al consultar clientes: ' . mysqli_error($conexion);
}

// ------------------------- PRODUCTOS -------------------------
$queryproductos = "SELECT codproducto, imagen, nombre, tipo, precio, stock FROM productos";
$resultado = mysqli_query($conexion, $queryproductos);

if ($resultado) {
    while ($renglon = mysqli_fetch_assoc($resultado)) {
        $listaProductos[] = array(
            'codproducto' => $renglon['codproducto'],
            'imagen' => $renglon['imagen'],
            'nombre' => $renglon['nombre'],
            'tipo' => $renglon['tipo'],
            'precio' => $renglon['precio'],
            'stock' => $renglon['stock']
        );
    }
} else {
    echo 'Error al consultar productos: ' . mysqli_error($conexion);
}

// ------------------------ PROVEEDORES ------------------------
$queryproveedor = "SELECT num_proveedor, nombre, direccion, telefono, correo FROM proveedor";
$resultado = mysqli_query($conexion, $queryproveedor);

if ($resultado) {
    while ($renglon = mysqli_fetch_assoc($resultado)) {
        $listaProveedor[] = array(
            'num_proveedor' => $renglon['num_proveedor'],
            'nombre' => $renglon['nombre'],
            'direccion' => $renglon['direccion'],
            'telefono' => $renglon['telefono'],
            'correo' => $renglon['correo']
        );
    }
} else {
    echo 'Error al consultar proveedores: ' . mysqli_error($conexion);
}

// Identificar si la búsqueda corresponde al nombre de una tabla.
$busquedaEsTabla = false;
if ($busqueda !== '') {
    $tablasDisponibles = array('alumnos', 'empleados', 'clientes', 'productos', 'proveedor');

    foreach ($tablasDisponibles as $nombreTabla) {
        if (mostrarTabla($nombreTabla, $busqueda)) {
            $busquedaEsTabla = true;
            break;
        }
    }
}

// Buscar productos por nombre cuando la búsqueda no corresponde a una tabla.
$productosEncontrados = array();
if ($busqueda !== '' && !$busquedaEsTabla) {
    foreach ($listaProductos as $producto) {
        $nombreProducto = strtolower(trim($producto['nombre']));
        if (strpos($nombreProducto, $busqueda) !== false) {
            $productosEncontrados[] = $producto;
        }
    }
}

// Decidir qué tablas deben mostrarse.
$mostrarAlumnos = ($busqueda === '' || ($busquedaEsTabla && mostrarTabla('alumnos', $busqueda)));
$mostrarEmpleados = ($busqueda === '' || ($busquedaEsTabla && mostrarTabla('empleados', $busqueda)));
$mostrarClientes = ($busqueda === '' || ($busquedaEsTabla && mostrarTabla('clientes', $busqueda)));
$mostrarProveedores = ($busqueda === '' || ($busquedaEsTabla && mostrarTabla('proveedor', $busqueda)));

// La lista general de productos conserva el formato de tabla.
// Las tarjetas aparecen solamente al buscar un producto por su nombre.
$mostrarTablaProductos = ($busqueda === '' || ($busquedaEsTabla && mostrarTabla('productos', $busqueda)));
$mostrarTarjetasProducto = ($busqueda !== '' && !$busquedaEsTabla && !empty($productosEncontrados));
$productosParaMostrar = $productosEncontrados;
?>

<?php if ($mostrarAlumnos) { ?>
<h2>Lista Alumnos</h2>

<table border="1" >
   <tr>
     <th>id_alumno</th>
     <th>apaterno</th>
     <th>amaterno</th>
     <th>nombres</th>
     <th>edad</th>
     <th>grupo</th>
     <th>altura</th>
   </tr>
<?php //el ciclo foreach es para
        foreach($listaAlumno AS $campos)
    {
      ?>
      <tr>
          <td><?=$campos['id_alumno']?></td>
          <td><?=$campos['apaterno']?></td>
          <td><?=$campos['amaterno']?></td>
          <td><?=$campos['nombres']?></td>
          <td><?=$campos['edad']?></td>
          <td><?=$campos['grupo']?></td>
          <td><?=$campos['altura']?></td>
          <td><a href="http://localhost/Practica_4/?accion=EliminarAlumno&id_alumno=<?=$campos['id_alumno']?>"> Eliminar</a></td>
          <td><a href="http://localhost/Practica_4/?accion=verFormModificarAlumno&id_alumno=<?=$campos['id_alumno']?>">Modificar</a></td>
      </tr>
      <?php
    }//Fin del foreach,NO borrar
?>

</table>
<?php } ?>

<?php if ($mostrarEmpleados) { ?>
<h2>Lista empleados</h2>

<table border="1" >
   <tr>
     <th>id_empleado</th>
     <th>apellidos</th>
     <th>nombres</th>
     <th>edad</th>
     <th>correo</th>
   </tr>
<?php //el ciclo foreach es para
        foreach($listaempleados AS $campos)
    {
      ?>
      <tr>
          <td><?=$campos['id_empleado']?></td>
          <td><?=$campos['apellidos']?></td>
          <td><?=$campos['nombres']?></td>
          <td><?=$campos['edad']?></td>
          <td><?=$campos['correo']?></td>
          <td><a href="http://localhost/Practica_4/?accion=EliminarEmpleado&id_empleado=<?=$campos['id_empleado']?>"> Eliminar</a></td>
          <td><a href="http://localhost/Practica_4/?accion=verFormModificarEmpleado&id_empleado=<?=$campos['id_empleado']?>">Modificar</a></td>
      </tr>
      <?php
    }//Fin del foreach,NO borrar
?>

</table>
<?php } ?>

<?php if ($mostrarClientes) { ?>
<h2>Lista clientes</h2>

<table border="1" >
   <tr>
     <th>numero_cliente</th>
     <th>nombres</th>
     <th>apellidos</th>
     <th>telefono</th>
     <th>correo</th>
   </tr>
<?php //el ciclo foreach es para
        foreach($listaCliente AS $campos)
    {
      ?>
      <tr>
          <td><?=$campos['numero_cliente']?></td>
          <td><?=$campos['nombres']?></td>
          <td><?=$campos['apellidos']?></td>
          <td><?=$campos['telefono']?></td>
          <td><?=$campos['correo']?></td>
          <!--El & es para separar variables en las direcciones, envio de datos visible(GET) -->
          <td><a href="http://localhost/Practica_4/?accion=EliminarCliente&numero_cliente=<?=$campos['numero_cliente']?>"> Eliminar</a></td>
          <td><a href="http://localhost/Practica_4/?accion=verFormModificarCliente&numero_cliente=<?=$campos['numero_cliente']?>">Modificar</a></td>
      </tr>
      <?php
    }//Fin del foreach,NO borrar
?>

</table>
<?php } ?>

<?php if ($mostrarTablaProductos) { ?>
<h2>Lista productos</h2>

<table border="1">
   <tr>
     <th>codproducto</th>
     <th>imagen</th>
     <th>nombre</th>
     <th>tipo</th>
     <th>precio</th>
     <th>stock</th>
   </tr>
<?php foreach($listaProductos AS $campos) { ?>
      <tr>
          <td><?=$campos['codproducto']?></td>
          <td>
          <img src="Producto/<?=$campos['imagen']?>"    alt="Imagen del producto"   width="100"   height="100"  style="object-fit: contain;">
		  </td>
          <td><?=$campos['nombre']?></td>
          <td><?=$campos['tipo']?></td>
          <td><?=$campos['precio']?></td>
          <td><?=$campos['stock']?></td>
          <td><a href="http://localhost/Practica_4/?accion=EliminarProducto&codproducto=<?=$campos['codproducto']?>">Eliminar</a></td>
          <td><a href="http://localhost/Practica_4/?accion=verFormModificarProducto&codproducto=<?=$campos['codproducto']?>">Modificar</a></td>
      </tr>
<?php } ?>
</table>
<?php } ?>

<!-- Creación de una tarjeta-->
<?php if ($mostrarTarjetasProducto) { ?>
<link rel="stylesheet" type="text/css" href="Estilos/CuadroProducto.css" />

<section class="productos-panel">
    <header class="productos-encabezado">
        <span class="productos-etiqueta">RESULTADO DE BÚSQUEDA</span>
        <h2>Producto encontrado</h2>
        <p>Información del producto que buscaste.</p>
    </header>

    <div class="productos-lista">
        <?php foreach($productosParaMostrar AS $campos) { ?>
            <article class="producto-tarjeta">
                <div class="producto-imagen-marco">
                    <img class="producto-imagen" src="/Practica_4/Producto/<?=$campos['imagen']?>" alt="<?=$campos['nombre']?>">
                </div>
                <div class="producto-contenido">
                    <div class="producto-titulo-fila">
                        <div>
                            <span class="producto-codigo">PRODUCTO #<?=$campos['codproducto']?></span>
                            <h3 class="producto-nombre"><?=$campos['nombre']?></h3>
                        </div>
                        <span class="producto-precio">$<?=$campos['precio']?></span>
                    </div>
                    <div class="producto-atributos">
                        <div class="producto-atributo">
                            <span class="atributo-etiqueta">Tipo</span>
                            <span class="producto-tipo"><?=$campos['tipo']?></span>
                        </div>
                        <div class="producto-atributo">
                            <span class="atributo-etiqueta">Stock</span>
                            <span class="producto-stock"><?=$campos['stock']?> disponibles</span>
                        </div>
                    </div>
                    <div class="producto-acciones">
                        <a class="producto-boton producto-eliminar" href="http://localhost/Practica_4/?accion=EliminarProducto&codproducto=<?=$campos['codproducto']?>">Eliminar</a>
                        <a class="producto-boton producto-modificar" href="http://localhost/Practica_4/?accion=verFormModificarProducto&codproducto=<?=$campos['codproducto']?>">Modificar</a>
                    </div>
                </div>
            </article>
        <?php } ?>
    </div>
</section>
<?php } ?>

<?php if ($mostrarProveedores) { ?>
<h2>Lista proveedores</h2>

<table border="1" >
   <tr>
     <th>num_proveedor</th>
     <th>nombre</th>
     <th>direccion</th>
     <th>telefono</th>
     <th>correo</th>
   </tr>
<?php //el ciclo foreach es para
        foreach($listaProveedor AS $campos)
    {
      ?>
      <tr>
          <td><?=$campos['num_proveedor']?></td>
          <td><?=$campos['nombre']?></td>
          <td><?=$campos['direccion']?></td>
          <td><?=$campos['telefono']?></td>
          <td><?=$campos['correo']?></td>
          <td><a href="http://localhost/Practica_4/?accion=EliminarProveedor&num_proveedor=<?=$campos['num_proveedor']?>"> Eliminar</a></td>
          <td><a href="http://localhost/Practica_4/?accion=verFormModificarProveedor&num_proveedor=<?=$campos['num_proveedor']?>">Modificar</a></td>

      </tr>
      <?php
    }//Fin del foreach,NO borrar
?>

</table>
<?php } ?>

<?php
// Avisar cuando la búsqueda no coincide con una tabla ni con un producto.
if ($busqueda !== '' && !$busquedaEsTabla && empty($productosEncontrados)) {
    echo '<p>No se encontró ningún producto con ese nombre.</p>';
}

$conexion->close();
?>


</div>


