<?php
/*
 * INDEX INTEGRADO
 * Conserva las rutas que ya tenía este archivo y agrega las acciones
 * de Empresa, Importadora, Encuestas, Productos, Alumnos, Prácticas y Reseñas.
 */

$accion = $_GET['accion'] ?? 'inicio';

/**
 * Incluye un archivo solamente si existe.
 * Así, si el nombre o la carpeta de algún archivo difiere en tu proyecto,
 * se muestra un aviso en lugar de provocar un error fatal.
 */
function incluirVista($archivo)
{
    $ruta = __DIR__ . '/' . $archivo;

    if (is_file($ruta)) {
        include $ruta;
    } else {
        echo '<div class="alert-delete">';
        echo 'No se encontró el archivo solicitado: <code>' .
             htmlspecialchars($archivo, ENT_QUOTES, 'UTF-8') .
             '</code>. Revisa el nombre y la ubicación.';
        echo '</div>';
    }
}

include_once __DIR__ . '/Menu.php';

switch ($accion) {

case "buscarTodo":
    incluirVista('verListaAlumnos.php');
    break;

case 'inicio':
    incluirVista('home.php');
    break;

case 'verListaAlumnos':
    incluirVista('verListaAlumnos.php');
    break;

    case 'Formularios':
        incluirVista('Formularios.php');
        break;


    // ---------------------------------------------------------
    // FORMULARIO GENERAL: INSERTAR SEGÚN EL TIPO SELECCIONADO
    // El formulario debe enviar: name="tipoFormulario".
    // ---------------------------------------------------------

case 'InsertarFormulario':

    $tiposSeleccionados = $_POST['tipos'] ?? [];

    $datosOriginales = $_POST['datos'] ?? [];
    $archivosOriginales = $_FILES;
    $postOriginal = $_POST;
    $requestOriginal = $_REQUEST;

    if (!is_array($tiposSeleccionados) || empty($tiposSeleccionados)) {

        echo '<p>No se seleccionaron formularios.</p>';

    } else {

        foreach ($tiposSeleccionados as $tipoFormulario) {

            // Recuperar los datos del formulario actual
            $datosFormulario = $datosOriginales[$tipoFormulario] ?? [];

            // Adaptar los datos para los archivos existentes
            $_POST = $datosFormulario;
            $_REQUEST = array_merge($requestOriginal, $datosFormulario);
            $_FILES = $archivosOriginales;

            switch ($tipoFormulario) {

                case 'alumno':
                    incluirVista('Alumnos/InsertarEjemplo.php');
                    break;

                case 'cliente':
                    incluirVista('Clientes/InsertarCliente.php');
                    break;

                case 'empleado':
                    incluirVista('Empleados/InsertarEmpleado.php');
                    break;

                case 'producto':

                    // Recuperar la imagen del producto
                    if (isset($archivosOriginales['imagenArchivo'])) {

                        foreach (['name', 'type', 'tmp_name', 'error', 'size'] as $campo) {
                            $_FILES['imagenArchivo'][$campo] =
                                $archivosOriginales['imagenArchivo'][$campo]['producto'] ?? '';
                        }
                    }

                    incluirVista('Producto/InsertarProductos.php');
                    break;

                case 'proveedor':
                    incluirVista('Proveedor/InsertarProveedor.php');
                    break;

                default:
                    echo '<p>Formulario no válido.</p>';
                    break;
            }
        }
    }

    // Restaurar los datos originales
    $_POST = $postOriginal;
    $_REQUEST = $requestOriginal;
    $_FILES = $archivosOriginales;

    break;
    // ---------------------------------------------------------
    // EMPRESA
    // ---------------------------------------------------------
    case 'verListaEmpresa':
        incluirVista('ListaEmpresa.php');
        break;

    case 'formInsertarEmpresa':
        incluirVista('frmInsertarEmpresa.php');
        break;

    case 'InsertarEmpresa':
        incluirVista('InsertarEmpresa.php');
        break;

    case 'verFormModificarEmpresa':
        incluirVista('formModificarEmpresa.php');
        break;

    case 'modificarEmpresa':
        incluirVista('modificarEmpresa.php');
        break;

    case 'FormEliminarEmpresa':
        incluirVista('FormEliminarEmpresa.php');
        break;

    case 'EliminarEmpresa':
        incluirVista('EliminarEmpresa.php');
        break;


    // ---------------------------------------------------------
    // IMPORTADORA
    // ---------------------------------------------------------
    case 'verListaImportadora':
        incluirVista('ListaImportadora.php');
        break;

    case 'formRegistrarImportadora':
        incluirVista('frmInsertarImportadora.php');
        break;

    case 'InsertarImportadora':
        incluirVista('InsertarImportadora.php');
        break;

    case 'verFormModificarImportadoras':
        incluirVista('formModificarImportadoras.php');
        break;

    case 'ModificarImportadoras':
        incluirVista('ModificarImportadoras.php');
        break;

    case 'FormEliminarImportadora':
        incluirVista('FormEliminarImportadora.php');
        break;

    case 'EliminarImportadora':
        incluirVista('EliminarImportadora.php');
        break;


    // ---------------------------------------------------------
    // ENCUESTAS
    // ---------------------------------------------------------
    case 'verListaEncuesta':
        incluirVista('listaencuesta.php');
        break;

    case 'formRegistrarEncuesta':
        incluirVista('frmInsertarEncuesta.php');
        break;

    case 'InsertarEncuesta':
        incluirVista('InsertarEncuesta.php');
        break;

    case 'verFormModificarEncuesta':
        incluirVista('formModificarEncuesta.php');
        break;

    case 'ModificarEncuesta':
        incluirVista('ModificarEncuesta.php');
        break;

    case 'FormEliminarEncuesta':
        incluirVista('FormEliminarEncuesta.php');
        break;

    case 'EliminarEncuesta':
        incluirVista('eliminarEncuesta.php');
        break;


    // ---------------------------------------------------------
    // PRODUCTOS
    // Se aceptan los nombres de acción de ambos archivos.
    // ---------------------------------------------------------
    case 'verListaProductos':
        incluirVista('ListaProductos.php');
        break;

    case 'FormRegistrarProducto':
    case 'FormRegistrarProductos':
        incluirVista('Producto/FormRegistrarProductos.php');
        break;

    case 'InsertarProductos':
        incluirVista('Producto/InsertarProductos.php');
        break;

    case 'verFormModificarProducto':
        incluirVista('Producto/formModificarProducto.php');
        break;

    case 'ModificarProductos':
        incluirVista('Producto/ModificarProductos.php');
        break;

    case 'FormEliminarProductos':
        incluirVista('Producto/FormEliminarProductos.php');
        break;

    case 'EliminarProductos':
    case 'EliminarProducto':
        incluirVista('Producto/EliminarProducto.php');
        break;


    // ---------------------------------------------------------
    // ALUMNOS
    // Se conservan las carpetas del segundo index.
    // ---------------------------------------------------------
    case 'FormRegistrarAlumno':
        incluirVista('Clientes/formRegistrarAlumnos.php');
        break;

    case 'formRegistrarEjemplo':
        incluirVista('Alumnos/formRegistrarEjemplo.php');
        break;

    case 'InsertarEjemplo':
        incluirVista('Alumnos/InsertarEjemplo.php');
        break;

    case 'verFormModificarAlumno':
        incluirVista('Alumnos/formModificarEjemplo.php');
        break;

    case 'ModificarEjemplo':
        incluirVista('Alumnos/ModificarEjemplo.php');
        break;

    case 'FormEliminarAlumno':
        incluirVista('Alumnos/FormEliminarAlumno.php');
        break;

    case 'EliminarAlumno':
        incluirVista('Alumnos/EliminarEjemplo.php');
        break;


    // ---------------------------------------------------------
    // CLIENTES
    // ---------------------------------------------------------
    case 'verFormModificarCliente':
        incluirVista('Clientes/formModificarAlumnos.php');
        break;

    case 'formRegistrarClientes':
        incluirVista('Empleados/formRegistrarCllientes.php');
        break;

    case 'ModificarCliente':
        incluirVista('Clientes/ModificarCliente.php');
        break;

    case 'EliminarCliente':
        incluirVista('Clientes/EliminarAlumnos.php');
        break;


    // ---------------------------------------------------------
    // EMPLEADOS
    // ---------------------------------------------------------
    case 'verFormModificarEmpleado':
        incluirVista('Empleados/formModificarClientes.php');
        break;

    case 'ModificarEmpleado':
        incluirVista('Empleados/ModificarEmpleado.php');
        break;

    case 'EliminarEmpleado':
        incluirVista('Empleados/EliminarEmpleado.php');
        break;


    // ---------------------------------------------------------
    // PROVEEDORES
    // ---------------------------------------------------------
    case 'formInsertarProveedor':
        incluirVista('Proveedor/formInsertarProveedor.php');
        break;

    case 'verFormModificarProveedor':
        incluirVista('Proveedor/formModificarProveedor.php');
        break;

    case 'ModificarProveedor':
        incluirVista('Proveedor/ModificarProveedor.php');
        break;

    case 'EliminarProveedor':
        incluirVista('Proveedor/EliminarProveedor.php');
        break;


    // ---------------------------------------------------------
    // RESEÑAS
    // ---------------------------------------------------------
    case 'verResenas':
        incluirVista('reseñas/pagina_resenias.php');
        break;

    case 'InsertarResena':
        incluirVista('reseñas/InsertarResena.php');
        break;


    // ---------------------------------------------------------
    // PÁGINA POR DEFECTO
    // ---------------------------------------------------------
    default:
        incluirVista('home.php');
        break;
}
?>




<?php
include_once __DIR__ . '/PieDePagina.php';
?>
