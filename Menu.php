
<?php
// Obtener los nombres de los productos para el autocompletado.
$productosSugeridos = array();
$conexionMenu = new mysqli('localhost', 'root', '', 'empresa');

if (!$conexionMenu->connect_error) {
    $conexionMenu->set_charset('utf8mb4');

    $consultaProductos = "SELECT DISTINCT nombre FROM productos ORDER BY nombre";
    $resultadoProductos = mysqli_query($conexionMenu, $consultaProductos);

    if ($resultadoProductos) {
        while ($producto = mysqli_fetch_assoc($resultadoProductos)) {
            $productosSugeridos[] = $producto['nombre'];
        }
    }

    $conexionMenu->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="Alta Hygienia es un sitio dedicado a la realización de encuestas para devolver sugerencias y visitar nuestras sucursales.">
    <meta name="author" content="Moran Reyes Byron">
    <meta name="keywords" content="alta higienia, alta hygienia, hygienia encuestas">

    <link rel="icon" href="favicon.ico" type="image/x-icon">

    <title>Alta Hygienia</title>

    <link rel="stylesheet" href="Estilos/MenuEstilo.css">
    <link rel="stylesheet" href="Estilos/header.css">
    <link rel="stylesheet" href="Estilos/formulario.css">
    <link rel="stylesheet" href="Estilos/tabla.css">
    <link rel="stylesheet" href="Estilos/buscador.css">
    <link rel="stylesheet" href="Estilos/Fondo.css">
</head>

<body>

<h1>Menú</h1>
<h1>Alta Hygienia</h1>

<!-- BUSCADOR -->
<form
    id="formBusqueda"
    class="search-minimal"
    action="http://localhost/Practica_4/index.php"
    method="GET"
>
    <input type="hidden" name="accion" value="buscarTodo">

    <input
        type="search"
        id="buscador"
        name="q"
        list="opcionesBusqueda"
        placeholder="Buscar tabla o producto..."
        autocomplete="on"
    >

    <datalist id="opcionesBusqueda">
        <option value="alumnos">
        <option value="empleados">
        <option value="clientes">
        <option value="productos">
        <option value="proveedor">

        <?php foreach ($productosSugeridos as $nombreProducto) { ?>
            <option value="<?=$nombreProducto?>">
        <?php } ?>
    </datalist>

    <button type="submit" aria-label="Buscar">
        <svg width="18" height="18" viewBox="0 0 24 24"
             fill="none" stroke="currentColor"
             stroke-width="2" stroke-linecap="round"
             stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"></circle>
            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
    </button>
</form>

<!-- ANIMACIÓN DEL BUSCADOR -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    const formulario = document.getElementById("formBusqueda");

    if (!formulario) {
        return;
    }

    formulario.addEventListener("submit", function (evento) {

        const resultados = document.getElementById("resultadosBusqueda");

        // Si todavía no existen resultados, se envía normalmente.
        if (!resultados || formulario.dataset.enviando === "true") {
            return;
        }

        evento.preventDefault();
        formulario.dataset.enviando = "true";

        const animacion = resultados.animate(
            [
                {
                    opacity: 1,
                    transform: "translateX(0)"
                },
                {
                    opacity: 0,
                    transform: "translateX(-70px)"
                }
            ],
            {
                duration: 300,
                easing: "ease-in",
                fill: "forwards"
            }
        );

        animacion.finished.then(function () {
            formulario.submit();
        }).catch(function () {
            formulario.submit();
        });

    });

});
</script>

<!-- MENÚ PRINCIPAL -->
<ul class="menu">

    <li>
        <a href="http://localhost/Practica_4/index.php">Inicio</a>
    </li>

    <li>
        <a href="http://localhost/Practica_4/?accion=verListaAlumnos">
            Lista
        </a>
    </li>

    <li>
        <a href="index.php?accion=Formularios">Formularios</a>
    </li>

    <li>
        <a href="#">Prácticas</a>
        <ul>
            <li>
                <a href="http://localhost/Practica_4/Practicas/Practica.php">
                    Práctica 1
                </a>
            </li>
            <li>
                <a href="http://localhost/Practica_4/Practicas/Practica2.php">
                    Práctica 2
                </a>
            </li>
            <li>
                <a href="http://localhost/Practica_4/Practicas/Practica3.php">
                    Práctica 3
                </a>
            </li>
        </ul>
    </li>

    <li>
        <a href="http://localhost/Practica_4/15_de_septiembre_funcional/index.php"
           class="boton-seccion2">
            Sección 2
        </a>
    </li>

</ul>

</body>
</html>