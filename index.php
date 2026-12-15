<?php
mysqli_report(MYSQLI_REPORT_OFF);

$dbTablespaceError = '';
$conexionInit = @new mysqli('localhost', 'root', '');

if ($conexionInit && !$conexionInit->connect_error) {
    mysqli_set_charset($conexionInit, 'utf8mb4');
    mysqli_query($conexionInit, "CREATE DATABASE IF NOT EXISTS `empresa` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
    mysqli_select_db($conexionInit, 'empresa');

    if (!function_exists('safeInitTable')) {
        function safeInitTable($conn, $tableName, $createSql, $seedSql, &$errOut) {
            mysqli_query($conn, $createSql);
            $chk = mysqli_query($conn, "SELECT COUNT(*) AS c FROM `$tableName`");

            if (!$chk) {
                $errno = mysqli_errno($conn);
                if ($errno === 194 || $errno === 1812 || $errno === 1146 || $errno === 1030) {
                    mysqli_query($conn, "DROP TABLE IF EXISTS `$tableName`");
                    mysqli_query($conn, $createSql);
                    $chk = mysqli_query($conn, "SELECT COUNT(*) AS c FROM `$tableName`");
                }
            }

            if ($chk) {
                $row = mysqli_fetch_assoc($chk);
                if ($row && (int)$row['c'] === 0 && $seedSql !== '') {
                    mysqli_query($conn, $seedSql);
                }
            } else {
                $errOut = mysqli_error($conn);
            }
        }
    }

    safeInitTable(
        $conexionInit,
        'empresa',
        "CREATE TABLE IF NOT EXISTS `empresa` (
          `id_sucursal` int(11) NOT NULL AUTO_INCREMENT,
          `direccion` varchar(100) NOT NULL,
          `telefono` int(11) NOT NULL,
          `correo` varchar(100) NOT NULL,
          PRIMARY KEY (`id_sucursal`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci",
        "INSERT INTO `empresa` (`direccion`, `telefono`, `correo`) VALUES
        ('AV Ingenieros, AguasCalientes', 449943821, 'altahygieniaAguascalients@hotmail.com'),
        ('AV Revolucion, calle tercera 1456, Tijuana', 664849567, 'tijuana@altahygienia.com'),
        ('AV Santo Miguel 8465, Tampico, Tamaulipas', 833456231, 'tamaulipas@altahygienia.com'),
        ('AV. Juan Gutierrez 326, Texcoco, Mexico', 595765987, 'texcoco@altahygienia.com'),
        ('AV Benito Juarez, Chihuahua', 614555019, 'benitojuarez@altahygienia.com')",
        $dbTablespaceError
    );

    safeInitTable(
        $conexionInit,
        'importadora',
        "CREATE TABLE IF NOT EXISTS `importadora` (
          `cod_area` int(11) NOT NULL AUTO_INCREMENT,
          `nombre` varchar(100) NOT NULL,
          `direccion` varchar(100) NOT NULL,
          `tipo` varchar(100) NOT NULL,
          `telefono` int(11) NOT NULL,
          PRIMARY KEY (`cod_area`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci",
        "INSERT INTO `importadora` (`nombre`, `direccion`, `tipo`, `telefono`) VALUES
        ('Importadora Arcana', 'Zona Centro, AguasCalientes', 'Insumos y Esencias Especiales', 449943821),
        ('Valdes Imports', 'AV Revolucion 1456, Tijuana, Baja California', 'Articulos de Higiene Importados', 664849567),
        ('Grupo Hernandez', 'AV. Juan Gutierrez 326, Texcoco, Mexico', 'Productos de Importacion y Nacionales', 595765987),
        ('Distribuidora Tampico', 'AV Santo Miguel 8465, Tampico, Tamaulipas', 'Limpieza e Higiene Industrial', 833288786),
        ('Chipper & Sons Lumber Co.', 'AV Benito Juarez, Chihuahua', 'Maderas, Mangos y Herramientas', 614555019)",
        $dbTablespaceError
    );

    safeInitTable(
        $conexionInit,
        'encuestas',
        "CREATE TABLE IF NOT EXISTS `encuestas` (
          `num_encuesta` int(11) NOT NULL AUTO_INCREMENT,
          `descripcion` varchar(100) NOT NULL,
          `respuesta` varchar(200) NOT NULL,
          `imagen` varchar(100) NOT NULL,
          `precio` int(11) NOT NULL,
          PRIMARY KEY (`num_encuesta`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci",
        "INSERT INTO `encuestas` (`descripcion`, `respuesta`, `imagen`, `precio`) VALUES
        ('Evaluacion de Shampoo Alta Hygienia', 'Excelente calidad, limpieza profunda y aroma duradero', 'imagenes/encuesta1_e8e153dd_e8e153dd.jpg', 185),
        ('Encuesta de Jabon Alta Hygienia', 'Muy buena espuma y cuidado suave para todo tipo de piel', 'imagenes/Encuesta2_e9fd432b_e9fd432b.jpg', 65),
        ('Satisfaccion Escoba Industrial', 'Cerdas resistentes, mango firme y facil de usar', 'imagenes/Encuesta3_41251e99_41251e99.jpg', 120),
        ('Servicio en Sucursal AguasCalientes', 'Atencion rapida, surtido completo y precios accesibles', 'imagenes/Encuesta4_c05151fa_c05151fa.jpg', 150),
        ('Evaluacion Empresarial Alta Hygienia', 'Excelente coordinacion de entregas y productos de limpieza', 'imagenes/Encuesta5_a9501c5b_a9501c5b.jpg', 210)",
        $dbTablespaceError
    );

    safeInitTable(
        $conexionInit,
        'productos',
        "CREATE TABLE IF NOT EXISTS `productos` (
          `codproducto` int(11) NOT NULL AUTO_INCREMENT,
          `nombre` varchar(100) NOT NULL,
          `tipo` varchar(100) NOT NULL,
          `precio` float(5,2) NOT NULL,
          `stock` int(11) NOT NULL,
          PRIMARY KEY (`codproducto`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci",
        "INSERT INTO `productos` (`nombre`, `tipo`, `precio`, `stock`) VALUES
        ('Cepillo', 'Cuidado Personal', 75.00, 40),
        ('Colgate Luminous White', 'Higiene Bucal', 58.50, 85),
        ('Jabon Zote', 'Lavanderia y Hogar', 28.00, 150),
        ('Pinol El Original', 'Limpieza del Hogar', 42.50, 95),
        ('Suavitel Fresca Primavera', 'Cuidado de Ropa', 118.00, 55)",
        $dbTablespaceError
    );

    safeInitTable(
        $conexionInit,
        'alumnos',
        "CREATE TABLE IF NOT EXISTS `alumnos` (
          `id_alumno` int(11) NOT NULL AUTO_INCREMENT,
          `apaterno` varchar(100) NOT NULL,
          `amaterno` varchar(100) NOT NULL,
          `nombres` varchar(100) NOT NULL,
          `edad` int(11) NOT NULL,
          `grupo` varchar(20) NOT NULL,
          `altura` varchar(20) NOT NULL,
          PRIMARY KEY (`id_alumno`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci",
        "INSERT INTO `alumnos` (`apaterno`, `amaterno`, `nombres`, `edad`, `grupo`, `altura`) VALUES
        ('Valdes', 'Zavala', 'Diego', 17, '5DM', '1.75'),
        ('Moran', 'Reyes', 'Byron Danilo', 17, '5DM', '1.72'),
        ('Lonce', 'Pelaez', 'Alan', 17, '5DM', '1.70')",
        $dbTablespaceError
    );

    mysqli_query($conexionInit, "CREATE TABLE IF NOT EXISTS `resenas` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `author` varchar(120) NOT NULL,
      `role` varchar(150) NOT NULL,
      `rating` int(11) NOT NULL,
      `avatar` varchar(255) NOT NULL DEFAULT '',
      `proofImage` varchar(255) NOT NULL DEFAULT '',
      `comment` text NOT NULL,
      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

    $chkRes = mysqli_query($conexionInit, "SELECT COUNT(*) AS c FROM `resenas`");
    if ($chkRes) {
        $rowRes = mysqli_fetch_assoc($chkRes);
        if ($rowRes && (int)$rowRes['c'] === 0) {
            include_once(__DIR__ . '/reseñas/semilla_resenias.php');
            if (isset($SEMILLA_RESENIAS) && is_array($SEMILLA_RESENIAS)) {
                $stmtSeed = $conexionInit->prepare("INSERT INTO `resenas` (`author`, `role`, `rating`, `avatar`, `proofImage`, `comment`) VALUES (?, ?, ?, ?, ?, ?)");
                if ($stmtSeed) {
                    foreach ($SEMILLA_RESENIAS as $sr) {
                        $stmtSeed->bind_param('ssisss', $sr['author'], $sr['role'], $sr['rating'], $sr['avatar'], $sr['proofImage'], $sr['comment']);
                        $stmtSeed->execute();
                    }
                    $stmtSeed->close();
                }
            }
        }
    }
}

$accion = isset($_GET["accion"]) ? $_GET["accion"] : "inicio";
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Senor Bestia dame higyene">
  <meta name="author" content="Diego Valdes Zavala">
  <meta name="keyword" content="Alta Hygienia">
  <title>Alta Hygienia — Diego Valdes Zavala</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,400;0,700;1,400&family=Poiret+One&display=swap">
  <link rel="stylesheet" href="Miestilo.css">
</head>
<body>

<?php include("menu.php"); ?>

<main class="main-wrap">
  <div id="contenedor">
    <div class="site-header">
      <h1>Alta Hygienia</h1>
      <h2>Diego Valdes Zavala</h2>
    </div>
<?php if (!empty($dbTablespaceError)) { ?>
    <div class="alert-delete" style="margin-bottom:20px;">
      <strong>Aviso de MySQL en XAMPP (Error de Tablespace InnoDB):</strong><br>
      <?= htmlspecialchars($dbTablespaceError) ?><br>
      Para repararlo en XAMPP: detén MySQL en el panel de XAMPP, borra la carpeta <code>C:\xampp\mysql\data\empresa</code> y vuelve a iniciar MySQL; al recargar esta página las tablas se crearán automáticamente.
    </div>
<?php } ?>

<?php
switch ($accion) {
    // --- EMPRESA ---
    case "verListaEmpresa":
        include("ListaEmpresa.php");
        break;
    case "formInsertarEmpresa":
        include("frmInsertarEmpresa.php");
        break;
    case "InsertarEmpresa":
        include("InsertarEmpresa.php");
        break;
    case "verFormModificarEmpresa":
        include("formModificarEmpresa.php");
        break;
    case "modificarEmpresa":
        include("modificarEmpresa.php");
        break;
    case "FormEliminarEmpresa":
        include("FormEliminarEmpresa.php");
        break;
    case "EliminarEmpresa":
        include("EliminarEmpresa.php");
        break;

    // --- IMPORTADORA ---
    case "verListaImportadora":
        include("ListaImportadora.php");
        break;
    case "formRegistrarImportadora":
        include("frmInsertarImportadora.php");
        break;
    case "InsertarImportadora":
        include("InsertarImportadora.php");
        break;
    case "verFormModificarImportadoras":
        include("formModificarImportadoras.php");
        break;
    case "ModificarImportadoras":
        include("ModificarImportadoras.php");
        break;
    case "FormEliminarImportadora":
        include("FormEliminarImportadora.php");
        break;
    case "EliminarImportadora":
        include("EliminarImportadora.php");
        break;

    // --- ENCUESTAS ---
    case "verListaEncuesta":
        include("listaencuesta.php");
        break;
    case "formRegistrarEncuesta":
        include("frmInsertarEncuesta.php");
        break;
    case "InsertarEncuesta":
        include("InsertarEncuesta.php");
        break;
    case "verFormModificarEncuesta":
        include("formModificarEncuesta.php");
        break;
    case "ModificarEncuesta":
        include("ModificarEncuesta.php");
        break;
    case "FormEliminarEncuesta":
        include("FormEliminarEncuesta.php");
        break;
    case "EliminarEncuesta":
        include("eliminarEncuesta.php");
        break;

    // --- PRODUCTOS ---
    case "verListaProductos":
        include("ListaProductos.php");
        break;
    case "FormRegistrarProducto":
        include("frmInsertarProducto.php");
        break;
    case "InsertarProductos":
        include("InsertarProductos.php");
        break;
    case "verFormModificarProducto":
        include("formModificarProductos.php");
        break;
    case "ModificarProductos":
        include("ModificarProductos.php");
        break;
    case "FormEliminarProductos":
        include("FormEliminarProductos.php");
        break;
    case "EliminarProductos":
        include("EliminarProductos.php");
        break;

    // --- ALUMNOS ---
    case "verListaAlumnos":
        include("ListaAlumnos.php");
        break;
    case "formRegistrarEjemplo":
        include("formRegistrarEjemplo.php");
        break;
    case "InsertarEjemplo":
        include("InsertarEjemplo.php");
        break;
    case "verFormModificarAlumno":
        include("formModificarEjemplo.php");
        break;
    case "ModificarEjemplo":
        include("ModificarEjemplo.php");
        break;
    case "FormEliminarAlumno":
        include("FormEliminarAlumno.php");
        break;
    case "EliminarAlumno":
        include("EliminarEjemplo.php");
        break;

    // --- PRACTICAS ---
    case "verPractica1":
        include("Practica.php");
        break;
    case "verPractica2":
        include("Practica2.php");
        break;
    case "verPractica3":
        include("Practica3.php");
        break;

    // --- RESENAS ---
    case "verResenas":
        include("reseñas/pagina_resenias.php");
        break;
    case "InsertarResena":
        include("reseñas/InsertarResena.php");
        break;

    case "inicio":
    default:
        include("Plantilla.php");
        break;
}
?>
  </div>
</main>

<?php include("PieDePagina.php"); ?>

</body>
</html>
