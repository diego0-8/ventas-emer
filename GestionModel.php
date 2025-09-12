<?php 
class GestionModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getGestionByAsesorAndCliente($asesorId, $clienteId) {
        $sql = "SELECT hg.* FROM historial_gestion hg JOIN asignaciones_clientes ac ON hg.asignacion_id = ac.id WHERE ac.asesor_id = ? AND ac.cliente_id = ? ORDER BY hg.fecha_gestion DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$asesorId, $clienteId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getGestionByAsesor($asesorId) {
        $sql = "SELECT hg.*, c.nombre as cliente_nombre, c.id as cliente_id FROM historial_gestion hg JOIN asignaciones_clientes ac ON hg.asignacion_id = ac.id JOIN clientes c ON ac.cliente_id = c.id WHERE ac.asesor_id = ? ORDER BY hg.fecha_gestion DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$asesorId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createGestion($asignacionId, $tipo, $comentarios, $resultado = null, $monto = null, $duracion = null, $edad = null, $numPersonas = null, $valorCotizacion = null, $whatsappEnviado = null) {
        $sql = "INSERT INTO historial_gestion (asignacion_id, fecha_gestion, tipo_gestion, comentarios, resultado, monto_venta, duracion_llamada, edad, num_personas, valor_cotizacion, whatsapp_enviado) VALUES (?, NOW(), ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$asignacionId, $tipo, $comentarios, $resultado, $monto, $duracion, $edad, $numPersonas, $valorCotizacion, $whatsappEnviado]);
    }

    public function updateAsignacionStatus($asignacionId, $estado) {
        $sql = "UPDATE asignaciones_clientes SET estado = ? WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$estado, $asignacionId]);
    }

    // MÉTODOS COMPLETOS PARA EL DASHBOARD DEL ASESOR
    
    public function getMetricasDashboard($asesorId, $periodo = 'dia') {
        $fechaInicio = $this->getFechaInicio($periodo);
        
        $sql = "SELECT 
                    COUNT(*) as total_llamadas,
                    COUNT(CASE WHEN hg.resultado IS NOT NULL THEN 1 END) as contactos_efectivos,
                    COUNT(CASE WHEN hg.resultado IN ('Venta Exitosa', 'VENTA INGRESADA', 'Agendado', 'Interesado') THEN 1 END) as ventas_exitosas,
                    COUNT(CASE WHEN hg.resultado IN ('Rechazo por Precio', 'Rechazo por Competencia', 'No Interesado', 'No Califica', 'Necesita Pensarlo') THEN 1 END) as ventas_fallidas,
                    COUNT(CASE WHEN hg.resultado IN ('No Contesta', 'Número Equivocado', 'Buzón de Voz', 'Número Fuera de Servicio', 'Cliente Ocupado') THEN 1 END) as contactos_no_efectivos,
                    COUNT(CASE WHEN hg.resultado = 'Agenda Llamada de Seguimiento' THEN 1 END) as seguimientos_agendados,
                    COUNT(CASE WHEN hg.resultado IN ('Problema Técnico', 'Error en la Base de Datos', 'Cliente Molesto/Insultos') THEN 1 END) as errores_gestion,
                    AVG(hg.duracion_llamada) as tiempo_promedio_conversacion,
                    SUM(hg.monto_venta) as total_ventas_monto,
                    AVG(CASE WHEN hg.monto_venta > 0 THEN hg.monto_venta END) as promedio_venta,
                    COUNT(CASE WHEN hg.duracion_llamada > 0 THEN 1 END) as llamadas_con_duracion
                FROM historial_gestion hg 
                JOIN asignaciones_clientes ac ON hg.asignacion_id = ac.id 
                WHERE ac.asesor_id = ? AND hg.fecha_gestion >= ?";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$asesorId, $fechaInicio]);
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Calcular métricas adicionales
        $resultado['tasa_conversion'] = $resultado['total_llamadas'] > 0 ? 
            round(($resultado['ventas_exitosas'] / $resultado['total_llamadas']) * 100, 2) : 0;
        
        $resultado['tasa_contacto_efectivo'] = $resultado['total_llamadas'] > 0 ? 
            round(($resultado['contactos_efectivos'] / $resultado['total_llamadas']) * 100, 2) : 0;
        
        $resultado['tiempo_promedio_conversacion'] = $resultado['tiempo_promedio_conversacion'] !== null ? 
            round($resultado['tiempo_promedio_conversacion'], 2) : 0;
        $resultado['promedio_venta'] = $resultado['promedio_venta'] !== null ? 
            round($resultado['promedio_venta'], 2) : 0;
        
        return $resultado;
    }

    public function getTipificacionesPorResultado($asesorId, $periodo = 'dia') {
        $fechaInicio = $this->getFechaInicio($periodo);
        
        $sql = "SELECT 
                    hg.resultado,
                    COUNT(*) as cantidad,
                    AVG(hg.duracion_llamada) as tiempo_promedio,
                    SUM(hg.monto_venta) as total_monto
                FROM historial_gestion hg 
                JOIN asignaciones_clientes ac ON hg.asignacion_id = ac.id 
                WHERE ac.asesor_id = ? AND hg.fecha_gestion >= ? AND hg.resultado IS NOT NULL
                GROUP BY hg.resultado
                ORDER BY cantidad DESC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$asesorId, $fechaInicio]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getLlamadasPorDia($asesorId, $periodo = 'semana') {
        $fechaInicio = $this->getFechaInicio($periodo);
        
        $sql = "SELECT 
                    DATE(hg.fecha_gestion) as fecha,
                    COUNT(*) as total_llamadas,
                    COUNT(CASE WHEN hg.resultado IS NOT NULL THEN 1 END) as contactos_efectivos,
                    COUNT(CASE WHEN hg.resultado IN ('Venta Exitosa', 'VENTA INGRESADA', 'Agendado', 'Interesado') THEN 1 END) as ventas_exitosas,
                    AVG(hg.duracion_llamada) as tiempo_promedio
                FROM historial_gestion hg 
                JOIN asignaciones_clientes ac ON hg.asignacion_id = ac.id 
                WHERE ac.asesor_id = ? AND hg.fecha_gestion >= ?
                GROUP BY DATE(hg.fecha_gestion)
                ORDER BY fecha DESC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$asesorId, $fechaInicio]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getClientesConSeguimiento($asesorId) {
        $sql = "SELECT 
                    c.id, c.nombre, c.cedula, c.telefono, c.celular2,
                    hg.proxima_fecha, hg.resultado, hg.fecha_gestion, hg.comentarios,
                    ac.id as asignacion_id
                FROM historial_gestion hg 
                JOIN asignaciones_clientes ac ON hg.asignacion_id = ac.id 
                JOIN clientes c ON ac.cliente_id = c.id 
                WHERE ac.asesor_id = ? AND hg.proxima_fecha IS NOT NULL 
                AND hg.proxima_fecha > NOW()
                ORDER BY hg.proxima_fecha ASC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$asesorId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Obtiene clientes con tipificación "volver a llamar" en su ÚLTIMA gestión
     * Solo incluye clientes que actualmente tienen esta tipificación
     */
    public function getClientesVolverALlamar($asesorId) {
        $sql = "SELECT 
                    c.id as cliente_id, 
                    c.nombre as cliente_nombre, 
                    c.cedula, 
                    c.telefono, 
                    c.celular2,
                    hg.proxima_fecha, 
                    hg.resultado, 
                    hg.fecha_gestion, 
                    hg.comentarios,
                    ac.id as asignacion_id
                FROM clientes c
                JOIN asignaciones_clientes ac ON c.id = ac.cliente_id
                JOIN (
                    SELECT 
                        ac2.cliente_id,
                        MAX(hg2.fecha_gestion) as ultima_fecha
                    FROM historial_gestion hg2
                    JOIN asignaciones_clientes ac2 ON hg2.asignacion_id = ac2.id
                    WHERE ac2.asesor_id = ?
                    GROUP BY ac2.cliente_id
                ) ultima ON c.id = ultima.cliente_id
                JOIN historial_gestion hg ON hg.asignacion_id = ac.id 
                    AND hg.fecha_gestion = ultima.ultima_fecha
                WHERE ac.asesor_id = ? 
                    AND (hg.resultado LIKE '%volver a llamar%' OR hg.resultado LIKE '%volver_llamar%')
                    AND hg.proxima_fecha IS NOT NULL
                    AND DATE(hg.proxima_fecha) = CURDATE()
                ORDER BY hg.proxima_fecha ASC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$asesorId, $asesorId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
        /**
     * Obtiene el total de clientes con tipificación "volver a llamar"
     */
    public function getTotalClientesVolverALlamar($asesorId) {
        $sql = "SELECT COUNT(DISTINCT c.id) as total
                FROM clientes c
                JOIN asignaciones_clientes ac ON c.id = ac.cliente_id
                JOIN (
                    SELECT 
                        ac2.cliente_id,
                        MAX(hg2.fecha_gestion) as ultima_fecha
                    FROM historial_gestion hg2
                    JOIN asignaciones_clientes ac2 ON hg2.asignacion_id = ac2.id
                    WHERE ac2.asesor_id = ?
                    GROUP BY ac2.cliente_id
                    ) ultima ON c.id = ultima.cliente_id
                JOIN historial_gestion hg ON hg.asignacion_id = ac.id 
                    AND hg.fecha_gestion = ultima.ultima_fecha
                WHERE ac.asesor_id = ? 
                    AND (hg.resultado LIKE '%volver a llamar%' OR hg.resultado LIKE '%volver_llamar%')
                    AND hg.proxima_fecha IS NOT NULL
                    AND DATE(hg.proxima_fecha) = CURDATE()";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$asesorId, $asesorId]);
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        return $resultado['total'] ?? 0;
    }
    
    /**
     * Obtiene llamadas pendientes para el día actual (método alternativo más preciso)
     */
    public function getLlamadasPendientesHoy($asesorId) {
        $sql = "SELECT 
                    c.id as cliente_id, 
                    c.nombre as cliente_nombre, 
                    c.cedula, 
                    c.telefono, 
                    c.celular2,
                    hg.proxima_fecha, 
                    hg.resultado, 
                    hg.fecha_gestion, 
                    hg.comentarios,
                    ac.id as asignacion_id
                FROM clientes c
                JOIN asignaciones_clientes ac ON c.id = ac.cliente_id
                JOIN historial_gestion hg ON hg.asignacion_id = ac.id
                WHERE ac.asesor_id = ? 
                    AND hg.resultado = 'VOLVER A LLAMAR'
                    AND hg.fecha_gestion = (
                        SELECT MAX(hg2.fecha_gestion)
                        FROM historial_gestion hg2
                        JOIN asignaciones_clientes ac2 ON hg2.asignacion_id = ac2.id
                        WHERE ac2.cliente_id = c.id AND ac2.asesor_id = ?
                    )
                    AND (
                        (hg.proxima_fecha IS NOT NULL AND DATE(hg.proxima_fecha) = CURDATE())
                        OR
                        (hg.proxima_fecha IS NULL AND DATE(hg.fecha_gestion) = CURDATE())
                    )
                ORDER BY hg.fecha_gestion DESC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$asesorId, $asesorId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Obtiene el total de llamadas pendientes para el día actual
     */
    public function getTotalLlamadasPendientesHoy($asesorId) {
        $sql = "SELECT COUNT(DISTINCT c.id) as total
                FROM clientes c
                JOIN asignaciones_clientes ac ON c.id = ac.cliente_id
                JOIN historial_gestion hg ON hg.asignacion_id = ac.id
                WHERE ac.asesor_id = ? 
                    AND hg.resultado = 'VOLVER A LLAMAR'
                    AND hg.fecha_gestion = (
                        SELECT MAX(hg2.fecha_gestion)
                        FROM historial_gestion hg2
                        JOIN asignaciones_clientes ac2 ON hg2.asignacion_id = ac2.id
                        WHERE ac2.cliente_id = c.id AND ac2.asesor_id = ?
                    )
                    AND (
                        (hg.proxima_fecha IS NOT NULL AND DATE(hg.proxima_fecha) = CURDATE())
                        OR
                        (hg.proxima_fecha IS NULL AND DATE(hg.fecha_gestion) = CURDATE())
                    )";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$asesorId, $asesorId]);
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        return $resultado['total'] ?? 0;
    }

    public function getUltimasGestiones($asesorId, $limite = 5) {
        $sql = "SELECT 
                    hg.id, hg.tipo_gestion, hg.resultado, hg.fecha_gestion, hg.duracion_llamada,
                    c.nombre as cliente_nombre, c.cedula, c.telefono, c.celular2
                FROM historial_gestion hg 
                JOIN asignaciones_clientes ac ON hg.asignacion_id = ac.id 
                JOIN clientes c ON ac.cliente_id = c.id 
                WHERE ac.asesor_id = ? 
                ORDER BY hg.fecha_gestion DESC
                LIMIT " . $limite;
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$asesorId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene el número real de clientes gestionados por un asesor
     * (clientes que han sido contactados al menos una vez)
     */
    public function getClientesGestionados($asesorId) {
        $sql = "SELECT 
                    COUNT(DISTINCT ac.cliente_id) as total_clientes_gestionados
                FROM historial_gestion hg 
                JOIN asignaciones_clientes ac ON hg.asignacion_id = ac.id 
                WHERE ac.asesor_id = ? AND hg.fecha_gestion IS NOT NULL";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$asesorId]);
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $resultado['total_clientes_gestionados'] ?? 0;
    }

    /**
     * Obtiene el total recaudado real por un asesor
     * (suma de todas las ventas exitosas)
     */
    public function getTotalRecaudado($asesorId) {
        $sql = "SELECT 
                    COALESCE(SUM(hg.monto_venta), 0) as total_recaudado
                FROM historial_gestion hg 
                JOIN asignaciones_clientes ac ON hg.asignacion_id = ac.id 
                WHERE ac.asesor_id = ? AND hg.monto_venta > 0";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$asesorId]);
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $resultado['total_recaudado'] ?? 0;
    }

    public function getEstadisticasPorTipoVenta($asesorId, $periodo = 'dia') {
        $fechaInicio = $this->getFechaInicio($periodo);
        
        $sql = "SELECT 
                    hg.resultado,
                    COUNT(*) as cantidad,
                    AVG(hg.monto_venta) as monto_promedio,
                    SUM(hg.monto_venta) as monto_total,
                    AVG(hg.duracion_llamada) as tiempo_promedio
                FROM historial_gestion hg 
                JOIN asignaciones_clientes ac ON hg.asignacion_id = ac.id 
                WHERE ac.asesor_id = ? AND hg.fecha_gestion >= ? 
                AND hg.resultado IN ('Venta Exitosa', 'VENTA INGRESADA', 'Agendado', 'Interesado')
                GROUP BY hg.resultado
                ORDER BY cantidad DESC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$asesorId, $fechaInicio]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getEstadisticasPorRechazo($asesorId, $periodo = 'dia') {
        $fechaInicio = $this->getFechaInicio($periodo);
        
        $sql = "SELECT 
                    hg.resultado,
                    COUNT(*) as cantidad,
                    AVG(hg.duracion_llamada) as tiempo_promedio
                FROM historial_gestion hg 
                JOIN asignaciones_clientes ac ON hg.asignacion_id = ac.id 
                WHERE ac.asesor_id = ? AND hg.fecha_gestion >= ? 
                AND hg.resultado IN ('Rechazo por Precio', 'Rechazo por Competencia', 'No Interesado', 'No Califica', 'Necesita Pensarlo')
                GROUP BY hg.resultado
                ORDER BY cantidad DESC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$asesorId, $fechaInicio]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getEstadisticasContactosNoEfectivos($asesorId, $periodo = 'dia') {
        $fechaInicio = $this->getFechaInicio($periodo);
        
        $sql = "SELECT 
                    hg.resultado,
                    COUNT(*) as cantidad,
                    AVG(hg.duracion_llamada) as tiempo_promedio
                FROM historial_gestion hg 
                JOIN asignaciones_clientes ac ON hg.asignacion_id = ac.id 
                WHERE ac.asesor_id = ? AND hg.fecha_gestion >= ? 
                AND hg.resultado IN ('No Contesta', 'Número Equivocado', 'Buzón de Voz', 'Número Fuera de Servicio', 'Cliente Ocupado')
                GROUP BY hg.resultado
                ORDER BY cantidad DESC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$asesorId, $fechaInicio]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getProductividadPorHora($asesorId, $periodo = 'dia') {
        $fechaInicio = $this->getFechaInicio($periodo);
        
        $sql = "SELECT 
                    HOUR(hg.fecha_gestion) as hora,
                    COUNT(*) as total_llamadas,
                    COUNT(CASE WHEN hg.resultado IS NOT NULL THEN 1 END) as contactos_efectivos,
                    AVG(hg.duracion_llamada) as tiempo_promedio
                FROM historial_gestion hg 
                JOIN asignaciones_clientes ac ON hg.asignacion_id = ac.id 
                WHERE ac.asesor_id = ? AND hg.fecha_gestion >= ?
                GROUP BY HOUR(hg.fecha_gestion)
                ORDER BY hora ASC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$asesorId, $fechaInicio]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getGestionByClienteAndAsesor($clienteId, $asesorId) {
        $sql = "SELECT hg.*, c.nombre as cliente_nombre, c.cedula, c.telefono, c.celular2,
                       u.nombre_completo as asesor_nombre
                FROM historial_gestion hg 
                JOIN asignaciones_clientes ac ON hg.asignacion_id = ac.id 
                JOIN clientes c ON ac.cliente_id = c.id 
                LEFT JOIN usuarios u ON ac.asesor_id = u.id 
                WHERE c.id = ? AND ac.asesor_id = ? 
                ORDER BY hg.fecha_gestion DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$clienteId, $asesorId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene gestiones de un asesor en un rango de fechas específico
     * CORREGIDO para usar la estructura real de la tabla historial_gestion
     */
    public function getGestionByAsesorAndFechas($asesorId, $fechaInicio, $fechaFin) {
        try {
            // Usar la estructura correcta con asignaciones_clientes
            $sql = "SELECT hg.*, c.nombre as cliente_nombre, c.cedula, c.telefono, c.celular2,
                           ac.asesor_id, ac.estado as estado_asignacion
                    FROM historial_gestion hg
                    JOIN asignaciones_clientes ac ON hg.asignacion_id = ac.id
                    JOIN clientes c ON ac.cliente_id = c.id
                    WHERE ac.asesor_id = ? 
                    AND DATE(hg.fecha_gestion) BETWEEN ? AND ?
                    ORDER BY hg.fecha_gestion DESC";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$asesorId, $fechaInicio, $fechaFin]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (Exception $e) {
            error_log("Error en getGestionByAsesorAndFechas: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtiene gestiones de un asesor en un rango de fechas específico con información de base de datos
     */
    public function getGestionByAsesorAndFechasConBaseDatos($asesorId, $fechaInicio, $fechaFin) {
        try {
            // Usar la estructura correcta con asignaciones_clientes e incluir información de base de datos
            $sql = "SELECT hg.*, c.nombre as cliente_nombre, c.cedula, c.telefono, c.celular2,
                           ac.asesor_id, ac.estado as estado_asignacion,
                           ce.nombre_cargue as base_datos_nombre, ce.fecha_cargue as base_datos_fecha
                    FROM historial_gestion hg
                    JOIN asignaciones_clientes ac ON hg.asignacion_id = ac.id
                    JOIN clientes c ON ac.cliente_id = c.id
                    LEFT JOIN cargas_excel ce ON c.carga_excel_id = ce.id
                    WHERE ac.asesor_id = ? 
                    AND DATE(hg.fecha_gestion) BETWEEN ? AND ?
                    ORDER BY hg.fecha_gestion DESC";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$asesorId, $fechaInicio, $fechaFin]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (Exception $e) {
            error_log("Error en getGestionByAsesorAndFechasConBaseDatos: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtiene gestiones de un asesor con filtros avanzados del modal
     * CORREGIDO para usar la estructura real de la tabla historial_gestion
     */
    public function getGestionByAsesorAndFechasConFiltros($asesorId, $fechaInicio, $fechaFin, $filtros = []) {
        try {
            // Construir consulta base usando la estructura real de historial_gestion
            $sql = "SELECT hg.*, c.nombre as cliente_nombre, c.cedula, c.telefono, c.celular2,
                           c.fecha_creacion, ac.estado as estado_asignacion
                    FROM historial_gestion hg
                    JOIN asignaciones_clientes ac ON hg.asignacion_id = ac.id
                    JOIN clientes c ON ac.cliente_id = c.id
                    WHERE ac.asesor_id = ?";
            
            $params = [$asesorId];
            
            // Filtro de fechas de gestión
            if ($fechaInicio && $fechaFin) {
                $sql .= " AND DATE(hg.fecha_gestion) BETWEEN ? AND ?";
                $params[] = $fechaInicio;
                $params[] = $fechaFin;
            }
            
            // Filtro de gestión (gestionado, no gestionado)
            if (!empty($filtros['gestion'])) {
                if ($filtros['gestion'] === 'gestionado') {
                    $sql .= " AND hg.id IS NOT NULL";
                } elseif ($filtros['gestion'] === 'no_gestionado') {
                    $sql .= " AND hg.id IS NULL";
                }
            }
            
            // Filtro de contacto (contactado, no contactado)
            if (!empty($filtros['contacto'])) {
                if ($filtros['contacto'] === 'contactado') {
                    $sql .= " AND hg.resultado IS NOT NULL AND hg.resultado != ''";
                } elseif ($filtros['contacto'] === 'no_contactado') {
                    $sql .= " AND (hg.resultado IS NULL OR hg.resultado = '')";
                }
            }
            
            // Filtro de tipificación específica
            if (!empty($filtros['tipificacion']) && $filtros['tipificacion'] !== 'todos') {
                $sql .= " AND hg.resultado = ?";
                $params[] = $filtros['tipificacion'];
            }
            
            // Filtro de tipificación específica (usando valores exactos de la base de datos)
            if (!empty($filtros['tipificacion_especifica']) && $filtros['tipificacion_especifica'] !== 'todos') {
                if ($filtros['tipificacion_especifica'] === 'sin_gestion') {
                    $sql .= " AND (hg.resultado IS NULL OR hg.resultado = '' OR hg.resultado = 'Sin gestión')";
                } else {
                    // Usar el valor exacto de la base de datos
                    $sql .= " AND hg.resultado = ?";
                    $params[] = $filtros['tipificacion_especifica'];
                }
            }
            
            // Filtro de fechas de creación del cliente
            if (!empty($filtros['fecha_creacion_inicio'])) {
                $sql .= " AND DATE(c.fecha_creacion) >= ?";
                $params[] = $filtros['fecha_creacion_inicio'];
            }
            
            if (!empty($filtros['fecha_creacion_fin'])) {
                $sql .= " AND DATE(c.fecha_creacion) <= ?";
                $params[] = $filtros['fecha_creacion_fin'];
            }
            
            $sql .= " ORDER BY hg.fecha_gestion DESC";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (Exception $e) {
            error_log("Error en getGestionByAsesorAndFechasConFiltros: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtiene gestiones filtradas para el coordinador con múltiples criterios
     * CORREGIDO para usar la estructura real de la tabla historial_gestion
     */
    public function getGestionFiltrada($coordinadorId, $fechaInicio, $fechaFin, $asesorId = null, $resultado = null, $tipoGestion = null) {
        $sql = "SELECT hg.*, c.nombre as cliente_nombre, c.cedula, c.telefono, c.celular2,
                       u.nombre_completo as asesor_nombre, ac.estado as estado_asignacion
                FROM historial_gestion hg 
                JOIN asignaciones_clientes ac ON hg.asignacion_id = ac.id
                JOIN clientes c ON ac.cliente_id = c.id 
                JOIN usuarios u ON ac.asesor_id = u.id 
                JOIN asignaciones_asesor_coordinador aac ON ac.asesor_id = aac.asesor_id
                WHERE aac.coordinador_id = ? 
                AND DATE(hg.fecha_gestion) BETWEEN ? AND ?";
        
        $params = [$coordinadorId, $fechaInicio, $fechaFin];
        
        if ($asesorId) {
            $sql .= " AND ac.asesor_id = ?";
            $params[] = $asesorId;
        }
        
        if ($resultado) {
            $sql .= " AND hg.resultado = ?";
            $params[] = $resultado;
        }
        
        if ($tipoGestion) {
            $sql .= " AND hg.tipo_gestion = ?";
            $params[] = $tipoGestion;
        }
        
        $sql .= " ORDER BY hg.fecha_gestion DESC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Crea una nueva gestión en la tabla historial_gestion
     * CORREGIDO para usar solo los campos que realmente existen en la tabla
     */
    public function crearGestion($gestionData) {
        try {
            // Validar que los campos obligatorios estén presentes
            if (empty($gestionData['asignacion_id']) || empty($gestionData['tipo_gestion']) || empty($gestionData['comentarios'])) {
                throw new Exception("Campos obligatorios faltantes para crear la gestión");
            }
            
            // Usar solo los campos que realmente existen en la tabla historial_gestion
            $sql = "INSERT INTO historial_gestion (
                        asignacion_id, fecha_gestion, tipo_gestion, comentarios, resultado,
                        monto_venta, duracion_llamada, edad, num_personas, 
                        valor_cotizacion, whatsapp_enviado, proxima_fecha
                    ) VALUES (?, NOW(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $this->pdo->prepare($sql);
            
            // Preparar los parámetros en el orden correcto según la estructura real de la tabla
            $params = [
                $gestionData['asignacion_id'],
                $gestionData['tipo_gestion'],
                $gestionData['comentarios'],
                $gestionData['resultado'] ?? null,
                $gestionData['monto_venta'] ?? null,
                $gestionData['duracion_llamada'] ?? null,
                $gestionData['edad'] ?? $gestionData['edad_cliente'] ?? null,
                $gestionData['num_personas'] ?? null,
                $gestionData['valor_cotizacion'] ?? null,
                $gestionData['whatsapp_enviado'] ?? null,
                $gestionData['proxima_fecha'] ?? null
            ];
            
            // Ejecutar la consulta
            $success = $stmt->execute($params);
            
            if (!$success) {
                throw new Exception("Error al ejecutar la consulta SQL");
            }
            
            return $this->pdo->lastInsertId();
            
        } catch (Exception $e) {
            error_log("Error en crearGestion: " . $e->getMessage());
            error_log("Datos recibidos: " . json_encode($gestionData));
            throw $e;
        }
    }

    /**
     * Método de prueba simplificado para crear gestiones
     * Usa solo las columnas que realmente existen en la tabla
     */
    public function crearGestionSimple($asignacionId, $tipoGestion, $comentarios, $resultado = null) {
        try {
            $sql = "INSERT INTO historial_gestion (asignacion_id, fecha_gestion, tipo_gestion, comentarios, resultado) VALUES (?, NOW(), ?, ?, ?)";
            $stmt = $this->pdo->prepare($sql);
            
            $success = $stmt->execute([$asignacionId, $tipoGestion, $comentarios, $resultado]);
            
            if (!$success) {
                throw new Exception("Error al ejecutar la consulta SQL");
            }
            
            return $this->pdo->lastInsertId();
            
        } catch (Exception $e) {
            error_log("Error en crearGestionSimple: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Obtiene el total de llamadas realizadas por un asesor
     */
    public function getTotalLlamadasByAsesor($asesorId) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) as total FROM historial_gestion hg
                                    JOIN asignaciones_clientes ac ON hg.asignacion_id = ac.id
                                    WHERE ac.asesor_id = ?");
        $stmt->execute([$asesorId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }

    /**
     * Obtiene el total de ventas realizadas por un asesor
     */
    public function getTotalVentasByAsesor($asesorId) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) as total FROM historial_gestion hg
                                    JOIN asignaciones_clientes ac ON hg.asignacion_id = ac.id
                                    WHERE ac.asesor_id = ? AND hg.resultado IN ('Venta Exitosa', 'VENTA INGRESADA', 'Agendado', 'Interesado')");
        $stmt->execute([$asesorId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }

    /**
     * Obtiene el total de gestiones por resultado específico
     */
    public function getTotalGestionesByResultado($asesorId, $resultado) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) as total FROM historial_gestion hg
                                    JOIN asignaciones_clientes ac ON hg.asignacion_id = ac.id
                                    WHERE ac.asesor_id = ? AND hg.resultado = ?");
        $stmt->execute([$asesorId, $resultado]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }

    /**
     * Obtiene la fecha de inicio según el período seleccionado
     */
    private function getFechaInicio($periodo) {
        switch ($periodo) {
            case 'total':
                // Para mostrar todas las gestiones históricas, retornar una fecha muy antigua
                return '1900-01-01 00:00:00';
            case 'dia':
                return date('Y-m-d 00:00:00');
            case 'semana':
                return date('Y-m-d 00:00:00', strtotime('-7 days'));
            case 'mes':
                return date('Y-m-d 00:00:00', strtotime('-30 days'));
            default:
                return date('Y-m-d 00:00:00');
        }
    }
    
    /**
     * Obtiene la fecha de inicio basada en fechas específicas
     */
    private function getFechaInicioFromFechas($fechaInicio, $fechaFin) {
        if ($fechaInicio && $fechaFin) {
            return $fechaInicio . ' 00:00:00';
        }
        return date('Y-m-d 00:00:00');
    }
    
    /**
     * Obtiene la fecha de fin basada en fechas específicas
     */
    private function getFechaFinFromFechas($fechaInicio, $fechaFin) {
        if ($fechaInicio && $fechaFin) {
            return $fechaFin . ' 23:59:59';
        }
        return date('Y-m-d 23:59:59');
    }

    /**
     * Obtiene métricas del equipo para el coordinador
     */
    public function getMetricasEquipo($coordinadorId, $periodo = 'dia') {
        $fechaInicio = $this->getFechaInicio($periodo);
        
        // Primero obtener el total de asesores asignados al coordinador
        $sqlAsesores = "SELECT COUNT(DISTINCT aac.asesor_id) as total_asesores
                        FROM asignaciones_asesor_coordinador aac 
                        WHERE aac.coordinador_id = ? AND aac.estado = 'Activa'";
        $stmtAsesores = $this->pdo->prepare($sqlAsesores);
        $stmtAsesores->execute([$coordinadorId]);
        $totalAsesores = $stmtAsesores->fetch(PDO::FETCH_ASSOC)['total_asesores'];
        
        // Luego obtener las métricas del equipo
        $sql = "SELECT 
                    COUNT(DISTINCT ac.cliente_id) as total_clientes,
                    COUNT(hg.id) as total_gestiones,
                    COUNT(CASE WHEN hg.resultado IS NOT NULL THEN 1 END) as contactos_efectivos,
                    COUNT(CASE WHEN hg.resultado IN ('Venta Exitosa', 'VENTA INGRESADA', 'Agendado', 'Interesado') THEN 1 END) as ventas_exitosas,
                    COUNT(CASE WHEN hg.resultado IN ('Rechazo por Precio', 'Rechazo por Competencia', 'No Interesado', 'No Califica', 'Necesita Pensarlo') THEN 1 END) as ventas_fallidas,
                    COUNT(CASE WHEN hg.resultado IN ('No Contesta', 'Número Equivocado', 'Buzón de Voz', 'Número Fuera de Servicio', 'Cliente Ocupado') THEN 1 END) as contactos_no_efectivos,
                    AVG(hg.duracion_llamada) as tiempo_promedio_conversacion,
                    SUM(hg.monto_venta) as total_ventas_monto,
                    AVG(CASE WHEN hg.monto_venta > 0 THEN hg.monto_venta END) as promedio_venta
                FROM asignaciones_clientes ac
                JOIN asignaciones_asesor_coordinador aac ON ac.asesor_id = aac.asesor_id
                LEFT JOIN historial_gestion hg ON ac.id = hg.asignacion_id AND hg.fecha_gestion >= ?
                WHERE aac.coordinador_id = ? AND aac.estado = 'Activa'";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$fechaInicio, $coordinadorId]);
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Agregar el total de asesores calculado por separado
        $resultado['total_asesores'] = $totalAsesores;
        
        // Calcular métricas adicionales
        $resultado['tasa_conversion'] = $resultado['total_gestiones'] > 0 ? 
            round(($resultado['ventas_exitosas'] / $resultado['total_gestiones']) * 100, 2) : 0;
        
        $resultado['tasa_contacto_efectivo'] = $resultado['total_gestiones'] > 0 ? 
            round(($resultado['contactos_efectivos'] / $resultado['total_gestiones']) * 100, 2) : 0;
        
        $resultado['tiempo_promedio_conversacion'] = $resultado['tiempo_promedio_conversacion'] !== null ? 
            round($resultado['tiempo_promedio_conversacion'], 2) : 0;
        $resultado['promedio_venta'] = $resultado['promedio_venta'] !== null ? 
            round($resultado['promedio_venta'], 2) : 0;
        
        return $resultado;
    }
    
    /**
     * Obtiene métricas del equipo para el coordinador con fechas específicas
     */
    public function getMetricasEquipoConFechas($coordinadorId, $fechaInicio, $fechaFin) {
        $fechaInicioFormateada = $this->getFechaInicioFromFechas($fechaInicio, $fechaFin);
        $fechaFinFormateada = $this->getFechaFinFromFechas($fechaInicio, $fechaFin);
        
        // Primero obtener el total de asesores asignados al coordinador
        $sqlAsesores = "SELECT COUNT(DISTINCT aac.asesor_id) as total_asesores
                        FROM asignaciones_asesor_coordinador aac 
                        WHERE aac.coordinador_id = ? AND aac.estado = 'Activa'";
        $stmtAsesores = $this->pdo->prepare($sqlAsesores);
        $stmtAsesores->execute([$coordinadorId]);
        $totalAsesores = $stmtAsesores->fetch(PDO::FETCH_ASSOC)['total_asesores'];
        
        // Luego obtener las métricas del equipo con fechas específicas
        $sql = "SELECT 
                    COUNT(DISTINCT ac.cliente_id) as total_clientes,
                    COUNT(hg.id) as total_gestiones,
                    COUNT(CASE WHEN hg.resultado IS NOT NULL THEN 1 END) as contactos_efectivos,
                    COUNT(CASE WHEN hg.resultado IN ('Venta Exitosa', 'VENTA INGRESADA', 'Agendado', 'Interesado') THEN 1 END) as ventas_exitosas,
                    COUNT(CASE WHEN hg.resultado IN ('Rechazo por Precio', 'Rechazo por Competencia', 'No Interesado', 'No Califica', 'Necesita Pensarlo') THEN 1 END) as ventas_fallidas,
                    COUNT(CASE WHEN hg.resultado IN ('No Contesta', 'Número Equivocado', 'Buzón de Voz', 'Número Fuera de Servicio', 'Cliente Ocupado') THEN 1 END) as contactos_no_efectivos,
                    AVG(hg.duracion_llamada) as tiempo_promedio_conversacion,
                    SUM(hg.monto_venta) as total_ventas_monto,
                    AVG(CASE WHEN hg.monto_venta > 0 THEN hg.monto_venta END) as promedio_venta
                FROM asignaciones_clientes ac
                JOIN asignaciones_asesor_coordinador aac ON ac.asesor_id = aac.asesor_id
                LEFT JOIN historial_gestion hg ON ac.id = hg.asignacion_id 
                    AND hg.fecha_gestion >= ? AND hg.fecha_gestion <= ?
                WHERE aac.coordinador_id = ? AND aac.estado = 'Activa'";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$fechaInicioFormateada, $fechaFinFormateada, $coordinadorId]);
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Agregar el total de asesores calculado por separado
        $resultado['total_asesores'] = $totalAsesores;
        
        // Calcular métricas adicionales
        $resultado['tasa_conversion'] = $resultado['total_gestiones'] > 0 ? 
            round(($resultado['ventas_exitosas'] / $resultado['total_gestiones']) * 100, 2) : 0;
        
        $resultado['tasa_contacto_efectivo'] = $resultado['total_gestiones'] > 0 ? 
            round(($resultado['contactos_efectivos'] / $resultado['total_gestiones']) * 100, 2) : 0;
        
        $resultado['tiempo_promedio_conversacion'] = $resultado['tiempo_promedio_conversacion'] !== null ? 
            round($resultado['tiempo_promedio_conversacion'], 2) : 0;
        $resultado['promedio_venta'] = $resultado['promedio_venta'] !== null ? 
            round($resultado['promedio_venta'], 2) : 0;
        
        return $resultado;
    }

    /**
     * Obtiene métricas de un asesor específico para el coordinador
     * MEJORADO para manejar casos donde no hay gestiones
     */
    public function getMetricasAsesor($asesorId, $periodo = 'dia') {
        try {
            $fechaInicio = $this->getFechaInicio($periodo);
            
            // CONSULTA CORREGIDA: Contar solo clientes actualmente asignados en tabla clientes
            $sql = "SELECT 
                        (
                            -- Contar clientes actualmente asignados en tabla clientes
                            SELECT COUNT(*) 
                            FROM clientes c 
                            WHERE c.asesor_id = ?
                        ) as total_clientes,
                        (
                            -- Gestiones por asignacion_id únicamente
                            SELECT COUNT(hg1.id) 
                            FROM historial_gestion hg1 
                            JOIN asignaciones_clientes ac1 ON hg1.asignacion_id = ac1.id 
                            WHERE ac1.asesor_id = ? AND hg1.fecha_gestion >= ?
                        ) as total_gestiones,
                        (
                            -- Contactos efectivos por asignacion_id únicamente
                            SELECT COUNT(hg1.id) 
                            FROM historial_gestion hg1 
                            JOIN asignaciones_clientes ac1 ON hg1.asignacion_id = ac1.id 
                            WHERE ac1.asesor_id = ? AND hg1.fecha_gestion >= ? AND hg1.resultado IS NOT NULL
                        ) as contactos_efectivos,
                        (
                            -- Ventas exitosas por asignacion_id únicamente
                            SELECT COUNT(hg1.id) 
                            FROM historial_gestion hg1 
                            JOIN asignaciones_clientes ac1 ON hg1.asignacion_id = ac1.id 
                            WHERE ac1.asesor_id = ? AND hg1.fecha_gestion >= ? AND hg1.resultado IN ('Venta Exitosa', 'VENTA INGRESADA', 'Agendado', 'Interesado')
                        ) as ventas_exitosas,
                        (
                            -- Ventas fallidas por asignacion_id únicamente
                            SELECT COUNT(hg1.id) 
                            FROM historial_gestion hg1 
                            JOIN asignaciones_clientes ac1 ON hg1.asignacion_id = ac1.id 
                            WHERE ac1.asesor_id = ? AND hg1.fecha_gestion >= ? AND hg1.resultado IN ('Rechazo por Precio', 'Rechazo por Competencia', 'No Interesado', 'No Califica', 'Necesita Pensarlo')
                        ) as ventas_fallidas,
                        (
                            -- Tiempo promedio por asignacion_id únicamente
                            SELECT AVG(hg1.duracion_llamada) 
                            FROM historial_gestion hg1 
                            JOIN asignaciones_clientes ac1 ON hg1.asignacion_id = ac1.id 
                            WHERE ac1.asesor_id = ? AND hg1.fecha_gestion >= ? AND hg1.duracion_llamada > 0
                        ) as tiempo_promedio_conversacion,
                        (
                            -- Total ventas por asignacion_id únicamente
                            SELECT COALESCE(SUM(hg1.monto_venta), 0) 
                            FROM historial_gestion hg1 
                            JOIN asignaciones_clientes ac1 ON hg1.asignacion_id = ac1.id 
                            WHERE ac1.asesor_id = ? AND hg1.fecha_gestion >= ? AND hg1.monto_venta > 0
                        ) as total_ventas_monto
                    FROM clientes c
                    WHERE c.asesor_id = ?";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                $asesorId,  // total_clientes
                $asesorId, $fechaInicio,  // total_gestiones
                $asesorId, $fechaInicio,  // contactos_efectivos
                $asesorId, $fechaInicio,  // ventas_exitosas
                $asesorId, $fechaInicio,  // ventas_fallidas
                $asesorId, $fechaInicio,  // tiempo_promedio_conversacion
                $asesorId, $fechaInicio,  // total_ventas_monto
                $asesorId  // WHERE final
            ]);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Verificar si la consulta devolvió resultados
            if ($resultado === false) {
                $resultado = [
                    'total_clientes' => 0,
                    'total_gestiones' => 0,
                    'contactos_efectivos' => 0,
                    'ventas_exitosas' => 0,
                    'ventas_fallidas' => 0,
                    'tiempo_promedio_conversacion' => 0,
                    'total_ventas_monto' => 0
                ];
            } else {
                // Asegurar que todos los campos tengan valores por defecto si son null
                $resultado = array_map(function($value) {
                    return $value !== null ? $value : 0;
                }, $resultado);
            }
            
            // Calcular métricas adicionales con manejo seguro de división por cero
            $resultado['tasa_conversion'] = $resultado['total_gestiones'] > 0 ? 
                round(($resultado['ventas_exitosas'] / $resultado['total_gestiones']) * 100, 2) : 0;
            
            $resultado['tasa_contacto_efectivo'] = $resultado['total_gestiones'] > 0 ? 
                round(($resultado['contactos_efectivos'] / $resultado['total_gestiones']) * 100, 2) : 0;
            
            $resultado['tiempo_promedio_conversacion'] = $resultado['tiempo_promedio_conversacion'] !== null ? 
                round($resultado['tiempo_promedio_conversacion'], 2) : 0;
            
            // Calcular promedio de venta correctamente
            $total_ventas_count = $resultado['ventas_exitosas'] ?? 0;
            if ($total_ventas_count > 0 && $resultado['total_ventas_monto'] > 0) {
                $resultado['promedio_venta'] = round($resultado['total_ventas_monto'] / $total_ventas_count, 2);
            } else {
                $resultado['promedio_venta'] = 0;
            }
            
            // Log para debugging
            error_log("Métricas obtenidas para asesor ID: " . $asesorId . " - Clientes: " . $resultado['total_clientes'] . ", Gestiones: " . $resultado['total_gestiones']);
            
            return $resultado;
            
        } catch (Exception $e) {
            error_log("Error en getMetricasAsesor para asesor ID: " . $asesorId . " - Error: " . $e->getMessage());
            
            // Retornar métricas por defecto en caso de error
            return [
                'total_clientes' => 0,
                'total_gestiones' => 0,
                'contactos_efectivos' => 0,
                'ventas_exitosas' => 0,
                'ventas_fallidas' => 0,
                'tiempo_promedio_conversacion' => 0,
                'total_ventas_monto' => 0,
                'promedio_venta' => 0,
                'tasa_conversion' => 0,
                'tasa_contacto_efectivo' => 0
            ];
        }
    }

    /**
     * Obtiene las llamadas pendientes de un asesor (clientes que debe volver a llamar)
     * SOLUCIÓN HÍBRIDA: Busca tanto en proxima_fecha como en gestiones existentes
     */
    public function getLlamadasPendientes($asesorId) {
        // CONSULTA HÍBRIDA: Combinar gestiones nuevas (con proxima_fecha) y existentes (con resultado VOLVER A LLAMAR)
        $sql = "SELECT 
                    hg.*, 
                    c.nombre as cliente_nombre, 
                    c.telefono, 
                    c.celular2, 
                    ac.cliente_id,
                    CASE 
                        WHEN hg.proxima_fecha IS NOT NULL THEN hg.proxima_fecha
                        WHEN hg.resultado = 'VOLVER A LLAMAR' THEN DATE_ADD(hg.fecha_gestion, INTERVAL 1 DAY)
                        ELSE NULL
                    END as fecha_llamada_pendiente
                FROM historial_gestion hg
                JOIN asignaciones_clientes ac ON hg.asignacion_id = ac.id
                JOIN clientes c ON ac.cliente_id = c.id
                WHERE ac.asesor_id = ? 
                AND (
                    -- Gestiones nuevas con proxima_fecha
                    (hg.proxima_fecha IS NOT NULL 
                     AND hg.proxima_fecha >= CURDATE()
                     AND hg.proxima_fecha <= DATE_ADD(CURDATE(), INTERVAL 7 DAY))
                    OR
                    -- Gestiones existentes de VOLVER A LLAMAR (sin proxima_fecha)
                    (hg.resultado = 'VOLVER A LLAMAR' 
                     AND hg.proxima_fecha IS NULL
                     AND hg.fecha_gestion >= DATE_SUB(CURDATE(), INTERVAL 30 DAY))
                )
                ORDER BY fecha_llamada_pendiente ASC, hg.fecha_gestion DESC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$asesorId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    

    
    /**
     * Obtiene todas las gestiones de seguimiento de un asesor (nuevas y existentes)
     * SOLUCIÓN HÍBRIDA para compatibilidad con gestiones existentes
     */
    public function getGestionesSeguimiento($asesorId) {
        $sql = "SELECT 
                    hg.*, 
                    c.nombre as cliente_nombre, 
                    c.telefono, 
                    c.celular2, 
                    ac.cliente_id,
                    CASE 
                        WHEN hg.proxima_fecha IS NOT NULL THEN hg.proxima_fecha
                        WHEN hg.resultado = 'VOLVER A LLAMAR' THEN DATE_ADD(hg.fecha_gestion, INTERVAL 1 DAY)
                        ELSE NULL
                    END as fecha_seguimiento,
                    CASE 
                        WHEN hg.proxima_fecha IS NOT NULL THEN 'Nueva Gestión'
                        WHEN hg.resultado = 'VOLVER A LLAMAR' THEN 'Gestión Existente'
                        ELSE 'Sin Seguimiento'
                    END as tipo_seguimiento
                FROM historial_gestion hg
                JOIN asignaciones_clientes ac ON hg.asignacion_id = ac.id
                JOIN clientes c ON ac.cliente_id = c.id
                WHERE ac.asesor_id = ? 
                AND (
                    -- Gestiones nuevas con proxima_fecha
                    hg.proxima_fecha IS NOT NULL 
                    OR
                    -- Gestiones existentes de VOLVER A LLAMAR
                    hg.resultado = 'VOLVER A LLAMAR'
                )
                ORDER BY fecha_seguimiento ASC, hg.fecha_gestion DESC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$asesorId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene el historial COMPLETO de gestiones de un asesor
     * INCLUYE múltiples gestiones por cliente para el CSV
     */
    public function getHistorialCompletoAsesor($asesorId, $fechaInicio = null, $fechaFin = null) {
        try {
            $sql = "SELECT 
                        hg.id,
                        hg.fecha_gestion,
                        hg.tipo_gestion,
                        hg.resultado,
                        hg.comentarios,
                        hg.monto_venta,
                        hg.duracion_llamada,
                        hg.edad,
                        hg.num_personas,
                        hg.valor_cotizacion,
                        hg.whatsapp_enviado,
                        c.nombre as cliente_nombre,
                        c.cedula,
                        c.telefono,
                        c.celular2,
                        c.fecha_creacion,
                        ac.estado as estado_asignacion,
                        ac.cliente_id
                    FROM historial_gestion hg
                    LEFT JOIN asignaciones_clientes ac ON hg.asignacion_id = ac.id
                    LEFT JOIN clientes c ON ac.cliente_id = c.id
                    WHERE (ac.asesor_id = ? OR hg.asesor_id = ?)";
            
            $params = [$asesorId, $asesorId];
            
            // Filtro de fechas si se especifican
            if ($fechaInicio && $fechaFin) {
                $sql .= " AND DATE(hg.fecha_gestion) BETWEEN ? AND ?";
                $params[] = $fechaInicio;
                $params[] = $fechaFin;
            }
            
            // Ordenar por cliente y luego por fecha de gestión
            $sql .= " ORDER BY c.nombre ASC, hg.fecha_gestion DESC";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (Exception $e) {
            error_log("Error en getHistorialCompletoAsesor: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Obtiene métricas de un asesor específico con fechas específicas
     */
    public function getMetricasAsesorConFechas($asesorId, $fechaInicio, $fechaFin) {
        try {
            $fechaInicioFormateada = $this->getFechaInicioFromFechas($fechaInicio, $fechaFin);
            $fechaFinFormateada = $this->getFechaFinFromFechas($fechaInicio, $fechaFin);
            
            $sql = "SELECT 
                        COUNT(DISTINCT ac.cliente_id) as total_clientes,
                        COUNT(hg.id) as total_gestiones,
                        COUNT(CASE WHEN hg.resultado IS NOT NULL THEN 1 END) as contactos_efectivos,
                        COUNT(CASE WHEN hg.resultado IN ('Venta Exitosa', 'VENTA INGRESADA', 'Agendado', 'Interesado') THEN 1 END) as ventas_exitosas,
                        COUNT(CASE WHEN hg.resultado IN ('Rechazo por Precio', 'Rechazo por Competencia', 'No Interesado', 'No Califica', 'Necesita Pensarlo') THEN 1 END) as ventas_fallidas,
                        AVG(hg.duracion_llamada) as tiempo_promedio_conversacion,
                        SUM(hg.monto_venta) as total_ventas_monto,
                        AVG(CASE WHEN hg.monto_venta > 0 THEN hg.monto_venta END) as promedio_venta
                    FROM asignaciones_clientes ac
                    LEFT JOIN historial_gestion hg ON ac.id = hg.asignacion_id 
                        AND hg.fecha_gestion >= ? AND hg.fecha_gestion <= ?
                    WHERE ac.asesor_id = ? AND ac.estado = 'asignado'";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$fechaInicioFormateada, $fechaFinFormateada, $asesorId]);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Asegurar que todos los campos tengan valores por defecto si son null
            $resultado = array_map(function($value) {
                return $value !== null ? $value : 0;
            }, $resultado);
            
            // Calcular métricas adicionales con manejo seguro de división por cero
            $resultado['tasa_conversion'] = $resultado['total_gestiones'] > 0 ? 
                round(($resultado['ventas_exitosas'] / $resultado['total_gestiones']) * 100, 2) : 0;
            
            $resultado['tasa_contacto_efectivo'] = $resultado['total_gestiones'] > 0 ? 
                round(($resultado['contactos_efectivos'] / $resultado['total_gestiones']) * 100, 2) : 0;
            
            $resultado['tiempo_promedio_conversacion'] = $resultado['tiempo_promedio_conversacion'] !== null ? 
                round($resultado['tiempo_promedio_conversacion'], 2) : 0;
            $resultado['promedio_venta'] = $resultado['promedio_venta'] !== null ? 
                round($resultado['promedio_venta'], 2) : 0;
            
            return $resultado;
            
        } catch (Exception $e) {
            error_log("Error en getMetricasAsesorConFechas para asesor ID: " . $asesorId . " - Error: " . $e->getMessage());
            
            // Retornar métricas por defecto en caso de error
            return [
                'total_clientes' => 0,
                'total_gestiones' => 0,
                'contactos_efectivos' => 0,
                'ventas_exitosas' => 0,
                'ventas_fallidas' => 0,
                'tiempo_promedio_conversacion' => 0,
                'total_ventas_monto' => 0,
                'promedio_venta' => 0,
                'tasa_conversion' => 0,
                'tasa_contacto_efectivo' => 0
            ];
        }
    }
}
?>
