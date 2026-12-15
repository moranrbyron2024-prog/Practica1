<h2>Formulario Para modificar un producto</h2>

<?php
//1.-Lee el ID del registro a modificar
//2.- crear la sentencia para crear todos los datos del registro a modificar
$codproducto = $_GET['codproducto'] ?? '';

// variable conexion a la base de datos
$conexion = new mysqli('localhost', 'root', '', 'empresa');
$conexion->set_charset('utf8mb4');

// Crear la consulta/sentencia
$query = "SELECT codproducto,nombre,imagen,tipo,precio,stock FROM productos WHERE codproducto = ?";
$stmt = $conexion->prepare($query);
$stmt->bind_param("s", $codproducto);
$stmt->execute();
$resultado = $stmt->get_result();
$DatosProductos = array();

if ($resultado && mysqli_num_rows($resultado) > 0) {
    $DatosProductos = mysqli_fetch_assoc($resultado);
} else {
    echo "No se encontró el producto.";
}
?>

<?php if (!empty($DatosProductos)) { ?>
<center>
    <form name="frmModificarProducto" id="frmModificarProducto"
          action="Producto/ModificarProducto.php"
          method="POST" enctype="multipart/form-data">

        <!--El ID o llave primaria no se escribe en el formulario de REGISTRO-->
        <!--Los atributos son los de color rojo-->

        <label> codproducto*
            <input type="text" name="txtcodproducto" id="txtcodproducto"
                   value="<?=$DatosProductos['codproducto']?>" readonly />
        </label><br>

        <label> nombre*
            <input type="text" name="txtnombre" id="txtnombre"
                   value="<?=$DatosProductos['nombre']?>" required />
        </label><br>

        <label> imagen*
            <p>Arrastra la imagen o escríbelo manualmente</p>
            <img src="/Practica_4/Producto/<?=$DatosProductos['imagen']?>"
                 width="100" alt="Imagen actual del producto" /><br>
            <input type="file" name="imagenArchivo" id="imagenArchivo" accept="image/*" />
            <input type="text" name="txtimagen" id="txtimagen"
                   value="<?=$DatosProductos['imagen']?>"
                   placeholder="Nombre del archivo de imagen" />
            <small>Si no seleccionas otra imagen, se conservará la actual.</small>
        </label><br>

        <label> tipo*
            <input type="text" name="txttipo" id="txttipo"
                   value="<?=$DatosProductos['tipo']?>" required />
        </label><br>
        <label> precio*
            <input type="text" name="txtprecio" id="txtprecio"
                   value="<?=$DatosProductos['precio']?>" required />
        </label><br>
        <label> stock*
            <input type="text" name="txtstock" id="txtstock"
                   value="<?=$DatosProductos['stock']?>" required />
        </label><br>

        <input type="submit" name="btnmodificarProducto" id="btnmodificarProducto" value="Guardar" />
    </form>
</center>
<?php } ?>
