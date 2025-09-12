<?php
// Archivo: index.php
// Este es el router principal de la aplicación.
// Incluye los archivos necesarios y maneja las peticiones.

require_once 'config.php';

session_start();
require_once 'models/UsuarioModel.php';
require_once 'models/CargaExcelModel.php';
require_once 'models/ClienteModel.php';
require_once 'models/GestionModel.php';
require_once 'controllers/adminController.php';
require_once 'controllers/CoordinadorController.php';
require_once 'controllers/AsesorController.php';

// Conexión a la base de datos
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    error_log("Conexión a la base de datos exitosa");
} catch (PDOException $e) {
    error_log("Error de conexión a la base de datos: " . $e->getMessage());
    die("Error de conexión: " . $e->getMessage());
}

$action = isset($_GET['action']) ? $_GET['action'] : 'login';
$user_role = isset($_SESSION['user_role']) ? $_SESSION['user_role'] : '';

// Lógica de ruteo y control de sesión
// SOLUCIÓN AL BUCLE: Solo redirigir si no hay sesión Y la acción no es login
if (!isset($_SESSION['user_id']) && $action !== 'login') {
    // En lugar de cambiar $action, redirigir directamente
    header('Location: index.php?action=login');
    exit;
}

// Este switch maneja todas las rutas, llamando a la lógica del controlador apropiado.
// La instanciación del controlador se mueve dentro de cada case para asegurar que
// siempre se tenga el controlador correcto.
switch ($action) {
    case 'login':
        $controller = new adminController($pdo);
        $controller->login();
        break;
        
    case 'logout':
        $controller = new adminController($pdo);
        $controller->logout();
        break;
        
    case 'dashboard':
        // Se instancia el controlador aquí, basándose en el rol del usuario
        if ($user_role === 'administrador') {
            $controller = new adminController($pdo);
            $controller->dashboard();
        } elseif ($user_role === 'coordinador') {
            $controller = new CoordinadorController($pdo);
            $controller->dashboard();
        } elseif ($user_role === 'asesor') {
            $controller = new AsesorController($pdo);
            $controller->dashboard();
        } else {
            // Si no hay rol, redirigir al login
            header('Location: index.php?action=login');
            exit;
        }
        break;
        
    // Acciones para el rol de Admin
    case 'list_usuarios':
    case 'crear_usuario':
    case 'editar_usuario':
    case 'toggle_estado':
    case 'ver_actividades':
    case 'asignar_personal':
    case 'ver_gestion_coordinador':
    case 'ver_gestion_asesor':
    case 'asignar_asesor':
    case 'liberar_asesor':
        if ($user_role === 'administrador') {
            $controller = new adminController($pdo);
            if ($action === 'list_usuarios') $controller->listUsuarios();
            if ($action === 'crear_usuario') $controller->createUsuario();
            if ($action === 'editar_usuario' && isset($_GET['id'])) $controller->editUsuario($_GET['id']);
            if ($action === 'toggle_estado' && isset($_GET['id'])) $controller->toggleEstadoUsuario($_GET['id']);
            if ($action === 'ver_actividades') $controller->verActividades();
            if ($action === 'asignar_personal') $controller->asignarPersonal();
            if ($action === 'ver_gestion_coordinador' && isset($_GET['id'])) $controller->verGestionCoordinador($_GET['id']);
            if ($action === 'ver_gestion_asesor' && isset($_GET['id'])) $controller->verGestionAsesor($_GET['id']);
            if ($action === 'asignar_asesor') $controller->asignarAsesor();
            if ($action === 'liberar_asesor' && isset($_GET['asesor_id']) && isset($_GET['coordinador_id'])) $controller->liberarAsesor($_GET['asesor_id'], $_GET['coordinador_id']);
        } else {
            header('Location: index.php?action=login');
            exit;
        }
        break;
        
    // Acciones para el rol de Coordinador
    case 'dashboard':
    case 'tareas_coordinador':
    case 'gestionar_traspasos':
    case 'subir_excel':
    case 'crear_nueva_base':
    case 'gestion_cargas':
    case 'list_cargas':
    case 'descargas':
    case 'get_detalles_asesor':
    case 'ver_detalle_cliente':
    case 'ver_detalle_gestion_asesor':
    case 'liberar_clientes':
    case 'asignarClientes':
    case 'asignar_automatico':
    case 'resultados_equipo':
    case 'reportes_exportacion':
    case 'ver_clientes':
    case 'buscar_clientes':
    case 'asignar_clientes':
    case 'ver_gestion_asesor':
    case 'get_asesores_disponibles':
    case 'get_asesores_asignados':
    case 'asignar_asesor_base':
    case 'liberar_asesor_base':
    case 'eliminar_base_datos':
        if ($user_role === 'coordinador') {
            $controller = new CoordinadorController($pdo);
            if ($action === 'dashboard') $controller->dashboard();
            if ($action === 'tareas_coordinador') $controller->tareas();
            if ($action === 'gestionar_traspasos') $controller->gestionarTraspasos();
            if ($action === 'subir_excel') $controller->uploadExcel();
            if ($action === 'crear_nueva_base') $controller->crearNuevaBase();
            if ($action === 'gestion_cargas') $controller->gestionCargas();
            if ($action === 'list_cargas') $controller->listCargas();
            if ($action === 'descargas') $controller->descargas();
            if ($action === 'get_detalles_asesor') $controller->getDetallesAsesor();
            if ($action === 'ver_detalle_cliente' && isset($_GET['id'])) $controller->verDetalleCliente($_GET['id']);
            if ($action === 'ver_detalle_gestion_asesor' && isset($_GET['cliente_id']) && isset($_GET['asesor_id'])) $controller->verDetalleGestionAsesor($_GET['cliente_id'], $_GET['asesor_id']);
            if ($action === 'liberar_clientes') $controller->liberarTodosClientes();
            if ($action === 'asignarClientes') $controller->asignarClientes();
            if ($action === 'asignar_automatico') $controller->asignarAutomatico();
            if ($action === 'resultados_equipo') $controller->resultadosEquipo();
            if ($action === 'reportes_exportacion') $controller->reportesExportacion();
            if ($action === 'ver_clientes') $controller->verClientes();
            if ($action === 'asignar_clientes') $controller->asignarClientesVista();
            if ($action === 'ver_gestion_asesor') $controller->verGestionAsesor();
            if ($action === 'get_asesores_disponibles') $controller->getAsesoresDisponibles();
            if ($action === 'get_asesores_asignados') $controller->getAsesoresAsignados();
            if ($action === 'asignar_asesor_base') $controller->asignarAsesorBase();
            if ($action === 'liberar_asesor_base') $controller->liberarAsesorBase();
            if ($action === 'eliminar_base_datos') $controller->eliminarBaseDatos();
        } else {
            header('Location: index.php?action=login');
            exit;
        }
        break;
        
    // Acciones de exportación para coordinadores
    case 'exportar_gestion_asesor':
    case 'exportar_gestion_todos_asesores':
    case 'exportar_reporte_personalizado':
    case 'exportar_clientes':
    case 'exportar_cargas':
        if ($user_role === 'coordinador') {
            $controller = new CoordinadorController($pdo);
            if ($action === 'exportar_gestion_asesor') {
                // Recopilar todos los filtros del modal
                $filtros = [
                    'gestion' => $_GET['gestion'] ?? null,
                    'contacto' => $_GET['contacto'] ?? null,
                    'tipificacion' => $_GET['tipificacion'] ?? null,
                    'fecha_creacion_inicio' => $_GET['fecha_creacion_inicio'] ?? null,
                    'fecha_creacion_fin' => $_GET['fecha_creacion_fin'] ?? null
                ];
                $controller->exportarGestionAsesor(
                    $_GET['asesor_id'] ?? null, 
                    $_GET['fecha_inicio'] ?? null, 
                    $_GET['fecha_fin'] ?? null,
                    $filtros
                );
            }
            if ($action === 'exportar_gestion_todos_asesores') $controller->exportarGestionTodosAsesores($_GET['fecha_inicio'] ?? null, $_GET['fecha_fin'] ?? null);
            if ($action === 'exportar_reporte_personalizado') $controller->exportarReportePersonalizado($_GET);
            if ($action === 'exportar_clientes') $controller->exportarClientes($_GET['fecha_inicio'] ?? null, $_GET['fecha_fin'] ?? null, $_GET['estado_cliente'] ?? null);
            if ($action === 'exportar_cargas') $controller->exportarCargas($_GET['estado_carga'] ?? null);
        } else {
            header('Location: index.php?action=login');
            exit;
        }
        break;
        
    // Acciones para el rol de Asesor
    case 'mis_clientes':
    case 'gestionar_cliente':
    case 'guardar_tipificacion':
    case 'guardar_cliente_nuevo':
    case 'obtener_siguiente_cliente':
    case 'obtener_historial_cliente':
        if ($user_role === 'asesor') {
            $controller = new AsesorController($pdo);
            if ($action === 'mis_clientes') $controller->misClientes();
            if ($action === 'gestionar_cliente' && isset($_GET['id'])) $controller->gestionarCliente($_GET['id']);
            if ($action === 'guardar_tipificacion') $controller->guardarTipificacion();
            if ($action === 'guardar_cliente_nuevo') $controller->guardarClienteNuevo();
            if ($action === 'obtener_siguiente_cliente') $controller->obtenerSiguienteCliente();
            if ($action === 'obtener_historial_cliente' && isset($_GET['id'])) $controller->obtenerHistorialCliente();
        } else {
            header('Location: index.php?action=login');
            exit;
        }
        break;
        
    default:
        // Si la acción no coincide, redirigir al dashboard (o login si no está logueado)
        if (isset($_SESSION['user_id'])) {
            header('Location: index.php?action=dashboard');
        } else {
            header('Location: index.php?action=login');
        }
        exit;
}
?>
