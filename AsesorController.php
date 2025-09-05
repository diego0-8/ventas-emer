<?php
// Archivo: AsesorController.php
// Lógica para el asesor
class AsesorController {
    private $clienteModel;
    private $gestionModel;

    public function __construct($pdo) {
        $this->clienteModel = new ClienteModel($pdo);
        $this->gestionModel = new GestionModel($pdo);
    }
    
    public function dashboard() {
        $page_title = "Dashboard Profesional del Asesor";
        $asesor_id = $_SESSION['user_id'];
        
        // Obtener período seleccionado (día, semana, mes)
        $periodo = $_GET['periodo'] ?? 'dia';
        
        // Obtener métricas del dashboard para el período seleccionado
        $metricas = $this->gestionModel->getMetricasDashboard($asesor_id, $periodo);
        $tipificaciones = $this->gestionModel->getTipificacionesPorResultado($asesor_id, $periodo);
        $llamadasPorDia = $this->gestionModel->getLlamadasPorDia($asesor_id, $periodo);
        
        // Obtener métricas TOTALES (sin filtro de fecha) para mostrar datos históricos
        $metricasTotales = $this->gestionModel->getMetricasDashboard($asesor_id, 'total');
        $tipificacionesTotales = $this->gestionModel->getTipificacionesPorResultado($asesor_id, 'total');
        
        // Obtener datos de seguimiento y últimas gestiones (sin filtro de fecha)
        $clientesSeguimiento = $this->gestionModel->getClientesConSeguimiento($asesor_id);
        $ultimasGestiones = $this->gestionModel->getUltimasGestiones($asesor_id, 5);
        
        // Obtener estadísticas por tipo de venta (período seleccionado)
        $estadisticasVentas = $this->gestionModel->getEstadisticasPorTipoVenta($asesor_id, $periodo);
        $estadisticasRechazos = $this->gestionModel->getEstadisticasPorRechazo($asesor_id, $periodo);
        $contactosNoEfectivos = $this->gestionModel->getEstadisticasContactosNoEfectivos($asesor_id, $periodo);
        $productividadPorHora = $this->gestionModel->getProductividadPorHora($asesor_id, $periodo);
        
        // Obtener clientes con tipificación "volver a llamar" para el día actual
        $llamadasPendientes = $this->gestionModel->getLlamadasPendientesHoy($asesor_id);
        $totalLlamadasPendientesHoy = $this->gestionModel->getTotalLlamadasPendientesHoy($asesor_id);
        
        // Obtener clientes asignados para las tarjetas de resumen
        $clientes = $this->clienteModel->getAssignedClientsForAsesor($asesor_id);
        $total_clientes = count($clientes);
        
        // Obtener métricas REALES del asesor (no solo asignaciones)
        $clientes_gestionados = $this->gestionModel->getClientesGestionados($asesor_id);
        $total_recaudado = $this->gestionModel->getTotalRecaudado($asesor_id);
        
        // Datos adicionales para el dashboard
        $datos_dashboard = [
            'total_clientes' => $total_clientes,
            'clientes_gestionados' => $clientes_gestionados,
            'total_recaudado' => $total_recaudado,
            'periodo' => $periodo,
            'llamadas_pendientes' => $llamadasPendientes,
            'total_llamadas_pendientes_hoy' => $totalLlamadasPendientesHoy,
            // Agregar métricas totales para mostrar datos históricos
            'metricas_totales' => $metricasTotales,
            'tipificaciones_totales' => $tipificacionesTotales
        ];

        require 'views/asesor_dashboard.php';
    }

    public function misClientes() {
        $page_title = "Mis Clientes";
        $asesorId = $_SESSION['user_id'];
        
        // Parámetros de paginación
        $por_pagina = 10; // 10 clientes por página
        $pagina_actual = isset($_GET['pagina']) ? max(1, intval($_GET['pagina'])) : 1;
        $offset = ($pagina_actual - 1) * $por_pagina;
        
        // Obtener todos los clientes asignados
        $todosClientes = $this->clienteModel->getAssignedClientsForAsesor($asesorId);
        
        // Filtrar por cédula si se proporciona un término de búsqueda
        $terminoBusqueda = $_GET['buscar'] ?? '';
        if (!empty($terminoBusqueda)) {
            $todosClientes = array_filter($todosClientes, function($cliente) use ($terminoBusqueda) {
                return stripos($cliente['cedula'], $terminoBusqueda) !== false;
            });
        }
        
        // Separar clientes por estado para las pestañas
        $clientes_pendientes = array_filter($todosClientes, function($cliente) {
            return $cliente['total_gestiones'] == 0;
        });
        
        $clientes_gestionados = array_filter($todosClientes, function($cliente) {
            return $cliente['total_gestiones'] > 0;
        });
        
        $clientes_con_ventas = array_filter($todosClientes, function($cliente) {
            return !empty($cliente['ultimo_resultado']) && 
                   in_array($cliente['ultimo_resultado'], ['Venta Exitosa', 'Venta en Frío', 'Venta con Seguimiento', 'Venta Cruzada']);
        });
        
        // Calcular estadísticas
        $clientesGestionados = count($clientes_con_ventas);
        $clientesPendientes = count($clientes_pendientes);
        $clientesConGestiones = count($clientes_gestionados);
        $totalVentas = 0;
        
        foreach ($todosClientes as $cliente) {
            if (!empty($cliente['monto_venta'])) {
                $totalVentas += $cliente['monto_venta'];
            }
        }
        
        // Obtener datos de llamadas pendientes para las notificaciones
        $llamadasPendientes = $this->gestionModel->getLlamadasPendientesHoy($asesorId);
        $totalLlamadasPendientesHoy = $this->gestionModel->getTotalLlamadasPendientesHoy($asesorId);
        
        // Crear array de datos del dashboard para las notificaciones
        $datos_dashboard = [
            'llamadas_pendientes' => $llamadasPendientes,
            'total_llamadas_pendientes_hoy' => $totalLlamadasPendientesHoy
        ];
        
        // Determinar qué pestaña está activa
        $pestaña_activa = isset($_GET['filter']) ? $_GET['filter'] : 'todos';
        
        // Calcular paginación para la pestaña activa
        switch ($pestaña_activa) {
            case 'pendientes':
                $total_clientes = count($clientes_pendientes);
                $clientesAsignados = array_slice($clientes_pendientes, $offset, $por_pagina);
                $total_paginas = ceil($total_clientes / $por_pagina);
                break;
            case 'gestionados':
                // Aplicar filtros adicionales para clientes gestionados
                $filtro_resultado = $_GET['filtro_resultado'] ?? 'todos';
                $clientes_gestionados_filtrados = $this->filtrarClientesGestionados($clientes_gestionados, $filtro_resultado);
                
                $total_clientes = count($clientes_gestionados_filtrados);
                $clientesAsignados = array_slice($clientes_gestionados_filtrados, $offset, $por_pagina);
                $total_paginas = ceil($total_clientes / $por_pagina);
                break;
            case 'ventas':
                $total_clientes = count($clientes_con_ventas);
                $clientesAsignados = array_slice($clientes_con_ventas, $offset, $por_pagina);
                $total_paginas = ceil($total_clientes / $por_pagina);
                break;
            case 'seguimiento':
                // Obtener clientes que necesitan seguimiento (con llamadas pendientes)
                $clientesSeguimiento = [];
                foreach ($llamadasPendientes as $llamada) {
                    // Buscar el cliente correspondiente
                    foreach ($todosClientes as $cliente) {
                        if ($cliente['id'] == $llamada['cliente_id']) {
                            $cliente['proxima_fecha'] = $llamada['proxima_fecha'];
                            $cliente['comentarios_seguimiento'] = $llamada['comentarios'];
                            $clientesSeguimiento[] = $cliente;
                            break;
                        }
                    }
                }
                $total_clientes = count($clientesSeguimiento);
                $clientesAsignados = array_slice($clientesSeguimiento, $offset, $por_pagina);
                $total_paginas = ceil($total_clientes / $por_pagina);
                break;
            default: // 'todos'
                $total_clientes = count($todosClientes);
                $clientesAsignados = array_slice($todosClientes, $offset, $por_pagina);
                $total_paginas = ceil($total_clientes / $por_pagina);
                break;
        }
        
        require 'views/asesor_clientes_list.php';
    }
    
    /**
     * Filtra los clientes gestionados según el resultado de la gestión
     */
    private function filtrarClientesGestionados($clientesGestionados, $filtroResultado) {
        if ($filtroResultado === 'todos') {
            return $clientesGestionados;
        }
        
        $clientesFiltrados = [];
        
        foreach ($clientesGestionados as $cliente) {
            $ultimoResultado = $cliente['ultimo_resultado'] ?? '';
            
            switch ($filtroResultado) {
                case 'volver_llamar':
                    if (in_array($ultimoResultado, ['VOLVER A LLAMAR', 'Agenda Llamada de Seguimiento'])) {
                        $clientesFiltrados[] = $cliente;
                    }
                    break;
                    
                case 'interesados':
                    if (in_array($ultimoResultado, ['INTERESADO', 'Cliente Interesado', 'Necesita Pensarlo'])) {
                        $clientesFiltrados[] = $cliente;
                    }
                    break;
                    
                case 'ventas_positivas':
                    if (in_array($ultimoResultado, ['VENTA INGRESADA', 'Venta Exitosa', 'Venta en Frío', 'Venta con Seguimiento', 'Venta Cruzada'])) {
                        $clientesFiltrados[] = $cliente;
                    }
                    break;
                    
                case 'rechazos':
                    if (in_array($ultimoResultado, ['Rechazo por Precio', 'Rechazo por Competencia', 'No Interesado', 'No Califica'])) {
                        $clientesFiltrados[] = $cliente;
                    }
                    break;
                    
                case 'contactos_no_efectivos':
                    if (in_array($ultimoResultado, ['No Contesta', 'Número Equivocado', 'Buzón de Voz', 'Número Fuera de Servicio', 'Cliente Ocupado'])) {
                        $clientesFiltrados[] = $cliente;
                    }
                    break;
                    
                case 'otros':
                    if (!in_array($ultimoResultado, [
                        'VOLVER A LLAMAR', 'Agenda Llamada de Seguimiento',
                        'INTERESADO', 'Cliente Interesado', 'Necesita Pensarlo',
                        'VENTA INGRESADA', 'Venta Exitosa', 'Venta en Frío', 'Venta con Seguimiento', 'Venta Cruzada',
                        'Rechazo por Precio', 'Rechazo por Competencia', 'No Interesado', 'No Califica',
                        'No Contesta', 'Número Equivocado', 'Buzón de Voz', 'Número Fuera de Servicio', 'Cliente Ocupado'
                    ]) && !empty($ultimoResultado)) {
                        $clientesFiltrados[] = $cliente;
                    }
                    break;
            }
        }
        
        return $clientesFiltrados;
    }
    
    /**
     * Determina la clase CSS para el resultado de la gestión
     */
    private function getClaseResultado($resultado) {
        if (empty($resultado)) return '';
        
        if (in_array($resultado, ['VOLVER A LLAMAR', 'Agenda Llamada de Seguimiento'])) {
            return 'volver-llamar';
        } elseif (in_array($resultado, ['INTERESADO', 'Cliente Interesado', 'Necesita Pensarlo'])) {
            return 'interesado';
        } elseif (in_array($resultado, ['VENTA INGRESADA', 'Venta Exitosa', 'Venta en Frío', 'Venta con Seguimiento', 'Venta Cruzada'])) {
            return 'venta';
        } elseif (in_array($resultado, ['Rechazo por Precio', 'Rechazo por Competencia', 'No Interesado', 'No Califica'])) {
            return 'rechazo';
        } elseif (in_array($resultado, ['No Contesta', 'Número Equivocado', 'Buzón de Voz', 'Número Fuera de Servicio', 'Cliente Ocupado'])) {
            return 'contacto-no-efectivo';
        } else {
            return 'otro';
        }
    }

    public function misTareas() {
        $page_title = "Mis Tareas y Clientes";
        $asesorId = $_SESSION['user_id'];
        
        // Parámetros de paginación
        $por_pagina = 10; // Cambiado a 10 por página
        $pagina_actual = isset($_GET['pagina']) ? max(1, intval($_GET['pagina'])) : 1;
        $offset = ($pagina_actual - 1) * $por_pagina;
        
        // Obtener todos los clientes asignados
        $todosClientes = $this->clienteModel->getAssignedClientsForAsesor($asesorId);
        
        // Separar clientes por estado
        $clientes_no_gestionados = []; // Primer contacto
        $clientes_gestionados = []; // Ya llamó (contestó o no)
        
        foreach ($todosClientes as $cliente) {
            if ($cliente['total_gestiones'] == 0) {
                // Cliente NO GESTIONADO (primer contacto)
                $clientes_no_gestionados[] = $cliente;
            } else {
                // Cliente GESTIONADO (ya llamó, contestó o no)
                $clientes_gestionados[] = $cliente;
            }
        }
        
        // Aplicar paginación a cada pestaña
        $total_no_gestionados = count($clientes_no_gestionados);
        $total_gestionados = count($clientes_gestionados);
        
        $paginas_no_gestionados = ceil($total_no_gestionados / $por_pagina);
        $paginas_gestionados = ceil($total_gestionados / $por_pagina);
        
        // Obtener clientes para la página actual de cada pestaña
        $clientes_no_gestionados_pagina = array_slice($clientes_no_gestionados, $offset, $por_pagina);
        $clientes_gestionados_pagina = array_slice($clientes_gestionados, $offset, $por_pagina);
        
        // Determinar qué pestaña está activa
        $pestaña_activa = isset($_GET['tab']) ? $_GET['tab'] : 'no_gestionados';
        
        // Calcular paginación para la pestaña activa
        if ($pestaña_activa === 'no_gestionados') {
            $total_paginas = $paginas_no_gestionados;
            $clientes_mostrar = $clientes_no_gestionados_pagina;
            $total_clientes_mostrar = $total_no_gestionados;
        } else {
            $total_paginas = $paginas_gestionados;
            $clientes_mostrar = $clientes_gestionados_pagina;
            $total_clientes_mostrar = $total_gestionados;
        }
        
        require 'views/asesor_tareas.php';
    }

    public function gestionarCliente($clienteId) {
        $page_title = "Gestionar Cliente";
        $asesorId = $_SESSION['user_id'];
        
        // Obtener el ID de la asignación
        $asignacionId = $this->clienteModel->getAsignacionId($asesorId, $clienteId);
        
        if (!$asignacionId) {
            $_SESSION['error_message'] = "No tienes permisos para gestionar este cliente.";
            header('Location: index.php?action=mis_tareas');
            exit;
        }
        
        // Obtener información del cliente
        $cliente = $this->clienteModel->getClienteById($clienteId);
        
        // Obtener estadísticas básicas del cliente
        $total_gestiones = 0; // Se puede implementar después
        $ultima_gestion = 'N/A'; // Se puede implementar después
        $estado_actual = 'Nuevo'; // Se puede implementar después
        
        // Procesar formulario si se envía
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->procesarGestionCliente($asesorId, $clienteId, $asignacionId);
        }
        
        // Obtener historial de gestiones (usar método existente)
        $historial = $this->gestionModel->getGestionByAsesorAndCliente($asesorId, $clienteId);
        
        require 'views/gestionar_cliente.php';
    }
    
    private function procesarGestionCliente($asesorId, $clienteId, $asignacionId) {
        try {
            // Validar datos requeridos
            if (empty($_POST['sub_tipificacion']) || empty($_POST['comentarios'])) {
                throw new Exception("Todos los campos obligatorios deben ser completados.");
            }
            
            $sub_tipificacion = $_POST['sub_tipificacion'];
            $comentarios = $_POST['comentarios'];
            
            // Determinar el tipo de gestión basado en la tipificación
            $tipo_gestion = 'Llamada de Venta'; // Por defecto
            
            // Campos específicos según la tipificación
            $monto_venta = null;
            $producto_vendido = null;
            $fecha_agendamiento = null;
            $fecha_nueva_llamada = null;
            $motivo_nueva_llamada = null;
            
            // Procesar según la tipificación seleccionada
            if ($sub_tipificacion === 'INTERESADO') {
                // Cliente interesado - información completa
                $tipo_gestion = 'Cliente Interesado';
                $edad = $_POST['edad'] ?? null;
                $num_personas = $_POST['num_personas'] ?? null;
                $valor_cotizacion = $_POST['valor_cotizacion'] ?? null;
                $whatsapp_enviado = $_POST['whatsapp_enviado'] ?? null;
                
                if (empty($edad) || empty($num_personas) || empty($valor_cotizacion) || empty($whatsapp_enviado)) {
                    throw new Exception("Para clientes interesados, todos los campos son obligatorios.");
                }
                
                // Agregar información adicional a los comentarios
                $comentarios .= "\n\n📊 INFORMACIÓN DEL CLIENTE INTERESADO:\n";
                $comentarios .= "Edad: " . $edad . " años\n";
                $comentarios .= "Personas a cubrir: " . $num_personas . "\n";
                $comentarios .= "Valor cotización: $" . number_format($valor_cotizacion, 0, ',', '.') . "\n";
                $comentarios .= "WhatsApp: " . $whatsapp_enviado;
                
            } elseif ($sub_tipificacion === 'VENTA INGRESADA') {
                // Venta ingresada - información completa
                $tipo_gestion = 'Venta Ingresada';
                $edad = $_POST['edad'] ?? null;
                $num_personas = $_POST['num_personas'] ?? null;
                $valor_cotizacion = $_POST['valor_cotizacion'] ?? null;
                $whatsapp_enviado = $_POST['whatsapp_enviado'] ?? null;
                
                if (empty($edad) || empty($num_personas) || empty($valor_cotizacion) || empty($whatsapp_enviado)) {
                    throw new Exception("Para ventas ingresadas, todos los campos son obligatorios.");
                }
                
                // Agregar información adicional a los comentarios
                $comentarios .= "\n\n💰 INFORMACIÓN DE LA VENTA INGRESADA:\n";
                $comentarios .= "Edad: " . $edad . " años\n";
                $comentarios .= "Personas a cubrir: " . $num_personas . "\n";
                $comentarios .= "Valor venta: $" . number_format($valor_cotizacion, 0, ',', '.') . "\n";
                $comentarios .= "WhatsApp: " . $whatsapp_enviado;
                
            } elseif ($sub_tipificacion === 'VOLVER A LLAMAR') {
                // Agendar nueva llamada
                $fecha_nueva_llamada = $_POST['fecha_nueva_llamada'] ?? null;
                $motivo_nueva_llamada = $_POST['motivo_nueva_llamada'] ?? null;
                
                if (empty($fecha_nueva_llamada) || empty($motivo_nueva_llamada)) {
                    throw new Exception("Para agendar nueva llamada, fecha y motivo son obligatorios.");
                }
                
                $tipo_gestion = 'Llamada de Seguimiento';
                $comentarios .= "\n\n📅 NUEVA LLAMADA AGENDADA:\nFecha: " . date('d/m/Y H:i', strtotime($fecha_nueva_llamada)) . "\nMotivo: " . $motivo_nueva_llamada;
                
            } else {
                // Otras tipificaciones - solo observaciones
                $tipo_gestion = 'Llamada de Gestión';
            }
            
            // Procesar información adicional del cliente si se proporciona
            $this->procesarInformacionAdicional($clienteId, $_POST);
            
            // Crear la gestión
            $gestionData = [
                'asignacion_id' => $asignacionId,
                'tipo_gestion' => $tipo_gestion,
                'resultado' => $sub_tipificacion,
                'comentarios' => $comentarios,
                // Campos específicos de tipificación que sí existen en la tabla
                'edad' => $_POST['edad'] ?? null,
                'num_personas' => $_POST['num_personas'] ?? null,
                'valor_cotizacion' => $_POST['valor_cotizacion'] ?? null,
                'whatsapp_enviado' => $_POST['whatsapp_enviado'] ?? null,
                'monto_venta' => ($sub_tipificacion === 'VENTA INGRESADA') ? ($_POST['valor_cotizacion'] ?? null) : null
            ];
            
            $gestionId = $this->gestionModel->crearGestion($gestionData);
            
            if ($gestionId) {
                            // Actualizar estado del cliente según la tipificación
            $nuevoEstado = $this->determinarNuevoEstadoCliente($sub_tipificacion);
            $this->clienteModel->actualizarCliente($clienteId, ['estado_cliente' => $nuevoEstado]);
                
                $_SESSION['success_message'] = "Gestión guardada exitosamente. El cliente ha sido marcado como: " . $nuevoEstado;
                
                // Redirigir de vuelta a la gestión del cliente para mostrar el botón de siguiente
                header('Location: index.php?action=gestionar_cliente&id=' . $asignacionId . '&gestion_guardada=1');
                exit;
            } else {
                throw new Exception("Error al guardar la gestión.");
            }
            
        } catch (Exception $e) {
            $_SESSION['error_message'] = $e->getMessage();
            header('Location: index.php?action=gestionar_cliente&id=' . $asignacionId);
            exit;
        }
    }
    
    /**
     * Guarda un cliente nuevo durante la llamada
     */
    public function guardarClienteNuevo() {
        try {
            // Verificar que sea un asesor
            if ($_SESSION['user_role'] !== 'asesor') {
                throw new Exception("Acceso denegado.");
            }
            
            $asesorId = $_SESSION['user_id'];
            
            // Validar campos obligatorios
            if (empty($_POST['nuevo_nombre']) || empty($_POST['nuevo_cedula']) || empty($_POST['nuevo_telefono'])) {
                throw new Exception("Los campos Nombre, Cédula y Teléfono son obligatorios.");
            }
            
            // Preparar datos del cliente
            $clienteData = [
                'nombre' => trim($_POST['nuevo_nombre']),
                'cedula' => trim($_POST['nuevo_cedula']),
                'telefono' => trim($_POST['nuevo_telefono']),
                'celular2' => trim($_POST['nuevo_celular'] ?? ''),
                'email' => trim($_POST['nuevo_email'] ?? ''),
                'ciudad' => trim($_POST['nuevo_ciudad'] ?? ''),
                'estado_cliente' => 'Nuevo',
                'asesor_id' => $asesorId,
                'coordinador_id' => $_SESSION['user_coordinador_id'] ?? null,
                'carga_excel_id' => null // Cliente nuevo no viene de carga
            ];
            
            // Crear el cliente
            $clienteId = $this->clienteModel->crearCliente($clienteData);
            
            if ($clienteId) {
                // Crear gestión inicial para el cliente nuevo
                $gestionData = [
                    'cliente_id' => $clienteId,
                    'asesor_id' => $asesorId,
                    'coordinador_id' => $_SESSION['user_coordinador_id'] ?? null,
                    'tipo_gestion' => 'Llamada',
                    'resultado' => 'INTERESADO',
                    'comentarios' => "Cliente nuevo captado durante llamada. " . ($_POST['nuevo_observaciones'] ?? ''),
                    'estado' => 'Completada'
                ];
                
                $this->gestionModel->crearGestion($gestionData);
                
                // Respuesta exitosa
                echo json_encode([
                    'success' => true,
                    'message' => 'Cliente nuevo guardado exitosamente',
                    'cliente_id' => $clienteId
                ]);
            } else {
                throw new Exception("Error al crear el cliente.");
            }
            
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
    
    /**
     * Obtiene el siguiente cliente en la lista del asesor
     */
    public function obtenerSiguienteCliente() {
        try {
            // Verificar que sea un asesor
            if ($_SESSION['user_role'] !== 'asesor') {
                throw new Exception("Acceso denegado.");
            }
            
            $asesorId = $_SESSION['user_id'];
            
            // Obtener el siguiente cliente no gestionado
            $siguienteCliente = $this->clienteModel->getSiguienteClienteAsesor($asesorId);
            
            if ($siguienteCliente) {
                echo json_encode([
                    'success' => true,
                    'siguiente_cliente' => $siguienteCliente
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'No hay más clientes en tu lista'
                ]);
            }
            
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
    
    /**
     * Determina el nuevo estado del cliente según la tipificación
     */
    private function determinarNuevoEstadoCliente($tipificacion) {
        switch ($tipificacion) {
            case 'VENDIDO':
                return 'Vendido';
            case 'INTERESADO':
                return 'En Proceso';
            case 'NO LE INTERESA':
                return 'No Interesado';
            case 'VOLVER A LLAMAR':
                return 'En Proceso';
            default:
                return 'Contactado';
        }
    }
    
    private function procesarInformacionAdicional($clienteId, $postData) {
        try {
            $nuevo_telefono = $postData['nuevo_telefono'] ?? null;
            $nuevo_celular = $postData['nuevo_celular'] ?? null;
            $nuevo_email = $postData['nuevo_email'] ?? null;
            $nueva_direccion = $postData['nueva_direccion'] ?? null;
            $nueva_ciudad = $postData['nueva_ciudad'] ?? null;
            
            // Solo procesar si hay información nueva
            if ($nuevo_telefono || $nuevo_celular || $nuevo_email || $nueva_direccion || $nueva_ciudad) {
                // Preparar datos para actualizar
                $datosActualizar = [];
                
                if ($nuevo_telefono) {
                    $datosActualizar['telefono'] = $nuevo_telefono;
                }
                
                if ($nuevo_celular) {
                    $datosActualizar['celular2'] = $nuevo_celular;
                }
                
                if ($nuevo_email) {
                    $datosActualizar['email'] = $nuevo_email;
                }
                
                if ($nueva_direccion) {
                    $datosActualizar['direccion'] = $nueva_direccion;
                }
                
                if ($nueva_ciudad) {
                    $datosActualizar['ciudad'] = $nueva_ciudad;
                }
                
                // Actualizar cliente si hay datos nuevos
                if (!empty($datosActualizar)) {
                    $this->clienteModel->actualizarCliente($clienteId, $datosActualizar);
                    
                    error_log("Información adicional actualizada para cliente $clienteId: " . json_encode($datosActualizar));
                }
            }
        } catch (Exception $e) {
            error_log("Error procesando información adicional: " . $e->getMessage());
        }
    }
    
    /**
     * Guarda la tipificación de un cliente
     */
    public function guardarTipificacion() {
        try {
            // Verificar que sea un asesor
            if ($_SESSION['user_role'] !== 'asesor') {
                throw new Exception("Acceso denegado.");
            }
            
            $asesorId = $_SESSION['user_id'];
            $clienteId = $_POST['cliente_id'] ?? null;
            
            if (!$clienteId) {
                throw new Exception("ID de cliente no proporcionado.");
            }
            
            // Obtener datos del formulario
            $tipificacion = $_POST['tipificacion'] ?? '';
            $subTipificacion = $_POST['sub_tipificacion'] ?? '';
            $comentarios = $_POST['comentarios'] ?? '';
            $edadCliente = $_POST['edad'] ?? null;
            $numPersonas = $_POST['num_personas'] ?? null;
            $valorCotizacion = $_POST['valor_cotizacion'] ?? null;
            $whatsappEnviado = $_POST['whatsapp_enviado'] ?? null;
            $montoVenta = $_POST['monto_venta'] ?? null;
            $duracionLlamada = $_POST['duracion_llamada'] ?? null;
            $fechaProximaLlamada = $_POST['fecha_nueva_llamada'] ?? null;
            $horaProximaLlamada = null;
            
            // Procesar campos de valor (remover formato de pesos)
            if ($valorCotizacion) {
                $valorCotizacion = (int) str_replace(['.', ','], '', $valorCotizacion);
            }
            if ($montoVenta) {
                $montoVenta = (int) str_replace(['.', ','], '', $montoVenta);
            }
            
            // Validar campos obligatorios
            if (empty($tipificacion) || empty($comentarios)) {
                throw new Exception("La tipificación y los comentarios son obligatorios.");
            }
            
            // Obtener el ID de asignación
            $asignacionId = $this->clienteModel->getAsignacionId($asesorId, $clienteId);
            
            if (!$asignacionId) {
                throw new Exception("No se encontró la asignación del cliente para este asesor.");
            }
            
            // Crear registro en historial_gestion
            $gestionData = [
                'asignacion_id' => $asignacionId,
                'tipo_gestion' => $tipificacion,
                'resultado' => $subTipificacion ?: $tipificacion,
                'comentarios' => $comentarios,
                'monto_venta' => $montoVenta,
                'duracion_llamada' => $duracionLlamada,
                'edad' => $edadCliente,
                'num_personas' => $numPersonas,
                'valor_cotizacion' => $valorCotizacion,
                'whatsapp_enviado' => $whatsappEnviado
            ];
            
            // Guardar en historial_gestion
            $gestionId = $this->gestionModel->crearGestion($gestionData);
            
            if (!$gestionId) {
                throw new Exception("Error al guardar la gestión.");
            }
            
            // Actualizar estado del cliente
            $nuevoEstado = $this->determinarNuevoEstadoCliente($subTipificacion ?: $tipificacion);
            $this->clienteModel->actualizarCliente($clienteId, ['estado_cliente' => $nuevoEstado]);
            
            // Procesar información adicional si existe
            $this->procesarInformacionAdicional($clienteId, $_POST);
            
            // Respuesta exitosa
            echo json_encode([
                'success' => true,
                'message' => 'Tipificación guardada exitosamente',
                'gestion_id' => $gestionId,
                'redirect_url' => 'index.php?action=gestionar_cliente&id=' . $clienteId . '&gestion_guardada=1'
            ]);
            
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
    
    /**
     * Obtiene el historial de gestiones de un cliente específico
     */
    public function obtenerHistorialCliente() {
        try {
            // Verificar que sea un asesor
            if ($_SESSION['user_role'] !== 'asesor') {
                throw new Exception("Acceso denegado.");
            }
            
            $asesorId = $_SESSION['user_id'];
            $clienteId = $_GET['id'] ?? null;
            
            if (!$clienteId) {
                throw new Exception("ID de cliente no proporcionado.");
            }
            
            // Obtener el historial del cliente
            $historial = $this->gestionModel->getGestionByAsesorAndCliente($asesorId, $clienteId);
            
            if ($historial === false) {
                throw new Exception("Error al obtener el historial del cliente.");
            }
            
            // Respuesta exitosa
            echo json_encode([
                'success' => true,
                'historial' => $historial
            ]);
            
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
}

