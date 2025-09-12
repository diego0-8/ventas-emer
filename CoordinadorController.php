<?php 
// Archivo: CoordinadorController.php
// Lógica para el coordinador

// Controlador del coordinador - Manejo de CSV sin dependencias externas

class CoordinadorController {
    private $cargaModel;
    private $clienteModel;
    private $usuarioModel;
    private $gestionModel;
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->cargaModel = new CargaExcelModel($pdo);
        $this->clienteModel = new ClienteModel($pdo);
        $this->usuarioModel = new UsuarioModel($pdo);
        $this->gestionModel = new GestionModel($pdo);
    }

    public function dashboard() {
        $page_title = "Dashboard Coordinador";
        $coordinador_id = $_SESSION['user_id'];
        
        // Obtener filtros de fechas o período
        $fecha_inicio = $_GET['fecha_inicio'] ?? null;
        $fecha_fin = $_GET['fecha_fin'] ?? null;
        $periodo = $_GET['periodo'] ?? 'total'; // Usar 'total' por defecto para mostrar todas las gestiones
        
        // Si hay fechas específicas, usar esas; si no, usar el período
        if ($fecha_inicio && $fecha_fin) {
            // Usar fechas específicas para las métricas
            $metricas_equipo = $this->gestionModel->getMetricasEquipoConFechas($coordinador_id, $fecha_inicio, $fecha_fin);
        } else {
            // Usar período predefinido
            $metricas_equipo = $this->gestionModel->getMetricasEquipo($coordinador_id, $periodo);
        }
        
        // Obtener asesores asignados al coordinador
        $asesores = $this->usuarioModel->getAsesoresByCoordinador($coordinador_id);
        
        // Filtrar por término de búsqueda si se proporciona
        $terminoBusqueda = $_GET['buscar'] ?? '';
        if (!empty($terminoBusqueda)) {
            $asesores = array_filter($asesores, function($asesor) use ($terminoBusqueda) {
                return stripos($asesor['nombre_completo'], $terminoBusqueda) !== false ||
                       stripos($asesor['username'], $terminoBusqueda) !== false;
            });
        }
        
        // Calcular métricas para cada asesor usando el nuevo método
        foreach ($asesores as $key => $asesor) {
            try {
                // Si hay fechas específicas, usar métricas con fechas; si no, usar período
                if ($fecha_inicio && $fecha_fin) {
                    $asesores[$key]['metricas'] = $this->gestionModel->getMetricasAsesorConFechas($asesor['id'], $fecha_inicio, $fecha_fin);
                } else {
                    $asesores[$key]['metricas'] = $this->gestionModel->getMetricasAsesor($asesor['id'], $periodo);
                }
                
                // Verificar que las métricas se obtuvieron correctamente
                if ($asesores[$key]['metricas'] && is_array($asesores[$key]['metricas'])) {
                    // Mantener compatibilidad con el código existente
                    $asesores[$key]['total_clientes'] = $asesores[$key]['metricas']['total_clientes'] ?? 0;
                    $asesores[$key]['llamadas_realizadas'] = $asesores[$key]['metricas']['total_gestiones'] ?? 0;
                    $asesores[$key]['ventas_realizadas'] = $asesores[$key]['metricas']['ventas_exitosas'] ?? 0;
                    
                    // Calcular porcentaje de llamadas
                    if ($asesores[$key]['total_clientes'] > 0) {
                        $asesores[$key]['porcentaje_llamadas'] = round(($asesores[$key]['llamadas_realizadas'] / $asesores[$key]['total_clientes']) * 100, 1);
                    } else {
                        $asesores[$key]['porcentaje_llamadas'] = 0;
                    }
                } else {
                    // Si no se pudieron obtener métricas, establecer valores por defecto
                    $asesores[$key]['metricas'] = [
                        'total_clientes' => 0,
                        'total_gestiones' => 0,
                        'ventas_exitosas' => 0,
                        'tasa_conversion' => 0,
                        'tasa_contacto_efectivo' => 0,
                        'tiempo_promedio_conversacion' => 0,
                        'total_ventas_monto' => 0,
                        'promedio_venta' => 0
                    ];
                    
                    $asesores[$key]['total_clientes'] = 0;
                    $asesores[$key]['llamadas_realizadas'] = 0;
                    $asesores[$key]['ventas_realizadas'] = 0;
                    $asesores[$key]['porcentaje_llamadas'] = 0;
                    
                    // Log del error para debugging
                    error_log("No se pudieron obtener métricas para el asesor ID: " . $asesor['id'] . " - Nombre: " . $asesor['nombre_completo']);
                }
            } catch (Exception $e) {
                // En caso de error, establecer valores por defecto y log del error
                error_log("Error al obtener métricas del asesor ID: " . $asesor['id'] . " - Error: " . $e->getMessage());
                
                $asesores[$key]['metricas'] = [
                    'total_clientes' => 0,
                    'total_gestiones' => 0,
                    'ventas_exitosas' => 0,
                    'tasa_conversion' => 0,
                    'tasa_contacto_efectivo' => 0,
                    'tiempo_promedio_conversacion' => 0,
                    'total_ventas_monto' => 0,
                    'promedio_venta' => 0
                ];
                
                $asesores[$key]['total_clientes'] = 0;
                $asesores[$key]['llamadas_realizadas'] = 0;
                $asesores[$key]['ventas_realizadas'] = 0;
                $asesores[$key]['porcentaje_llamadas'] = 0;
            }
        }
        
        // Usar métricas del equipo para estadísticas generales
        $total_asesores = $metricas_equipo['total_asesores'];
        $total_clientes = $metricas_equipo['total_clientes'];
        $total_llamadas = $metricas_equipo['total_gestiones'];
        $total_ventas = $metricas_equipo['ventas_exitosas'];
        
        // Datos adicionales para el dashboard
        $datos_dashboard = [
            'total_asesores' => $total_asesores,
            'total_clientes' => $total_clientes,
            'total_llamadas' => $total_llamadas,
            'total_ventas' => $total_ventas,
            'tasa_conversion' => $metricas_equipo['tasa_conversion'],
            'tasa_contacto_efectivo' => $metricas_equipo['tasa_contacto_efectivo'],
            'tiempo_promedio_conversacion' => $metricas_equipo['tiempo_promedio_conversacion'],
            'total_ventas_monto' => $metricas_equipo['total_ventas_monto'],
            'promedio_venta' => $metricas_equipo['promedio_venta'],
            'periodo' => $periodo
        ];
        
        require 'views/coordinador_dashboard.php';
    }
    
    public function listCargas() {
        $page_title = "Gestión de Bases de Datos";
        $coordinador_id = $_SESSION['user_id'];
        $cargas = $this->cargaModel->getCargasByCoordinador($coordinador_id);
        
        // Calcular estadísticas para cada carga
        $cargas_con_stats = [];
        foreach ($cargas as $carga) {
            $carga['total_clientes'] = $this->clienteModel->getTotalClientsByCargaIdAndCoordinador($carga['id'], $coordinador_id);
            $carga['clientes_asignados'] = $this->clienteModel->getTotalClientsAsignadosByCargaIdAndCoordinador($carga['id'], $coordinador_id);
            $carga['clientes_pendientes'] = $carga['total_clientes'] - $carga['clientes_asignados'];
            $cargas_con_stats[] = $carga;
        }
        $cargas = $cargas_con_stats;
        
        require 'views/cargas_excel_list.php';
    }

    public function gestionCargas() {
        $page_title = "Gestión de Cargas de Archivos";
        $coordinador_id = $_SESSION['user_id'];
        
        // Obtener cargas existentes para mostrar en la interfaz
        $cargas = $this->cargaModel->getCargasByCoordinador($coordinador_id);
        
        require 'views/gestion_cargas_integrada.php';
    }

    public function uploadExcel() {
        $page_title = "Subir Nuevo Archivo CSV";

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['archivo_excel'])) {
            $action = $_POST['action'] ?? 'consolidada';
            $usuarioCoordinadorId = $_SESSION['user_id'];
            
            // Determinar el nombre según la acción
            if ($action === 'consolidada') {
                $nombreCargue = 'BASE_DATOS_CONSOLIDADA';
            } else {
                $nombreCargue = $_POST['nombre_cargue'] ?? 'BASE_DATOS_CONSOLIDADA';
            }
            
            // Verificar el tamaño del archivo
            $fileSize = $_FILES['archivo_excel']['size'];
            $maxFileSize = 100 * 1024 * 1024; // 100MB para archivos CSV grandes
            
            if ($fileSize > $maxFileSize) {
                $_SESSION['error_message'] = "❌ Error en la carga: El archivo es demasiado grande. El tamaño máximo permitido es 100MB.";
                header('Location: index.php?action=gestion_cargas');
                exit;
            }
            
            // Verificar tipo de archivo
            $fileType = strtolower(pathinfo($_FILES['archivo_excel']['name'], PATHINFO_EXTENSION));
            if ($fileType !== 'csv') {
                $_SESSION['error_message'] = "❌ Error en la carga: Solo se permiten archivos CSV.";
                header('Location: index.php?action=gestion_cargas');
                exit;
            }
            
            // Procesar el archivo CSV
            $handle = fopen($_FILES['archivo_excel']['tmp_name'], 'r');
            if (!$handle) {
                $_SESSION['error_message'] = "❌ Error en la carga: No se pudo abrir el archivo CSV.";
                header('Location: index.php?action=gestion_cargas');
                exit;
            }
            
            // Detectar delimitador automáticamente
            $first_line = fgets($handle);
            rewind($handle);
            
            $delimiters = [',', ';', "\t"];
            $delimiter = ',';
            $max_count = 0;
            
            foreach ($delimiters as $d) {
                $count = substr_count($first_line, $d);
                if ($count > $max_count) {
                    $max_count = $count;
                    $delimiter = $d;
                }
            }
            
            // Leer encabezados con el delimitador detectado
            $headers = fgetcsv($handle, 0, $delimiter);
            if (!$headers) {
                $error_message = "❌ Error en la carga: El archivo CSV está vacío o no tiene encabezados válidos.";
                fclose($handle);
                $page_title = "Subir Nuevo Archivo CSV";
                $coordinador_id = $_SESSION['user_id'];
                $cargaExistente = $this->cargaModel->getCargaConsolidada($coordinador_id);
                header('Location: index.php?action=gestion_cargas');
                exit;
                return;
            }
            
            // Log para debug
            error_log("Delimitador detectado: " . $delimiter);
            error_log("Encabezados encontrados: " . implode(', ', $headers));
            
            // Mapear columnas por nombre (insensible a mayúsculas/minúsculas)
            $columnMap = [];
            foreach ($headers as $index => $header) {
                if (empty(trim($header))) {
                    continue; // Saltar encabezados vacíos
                }
                
                $headerLower = strtolower(trim($header));
                
                // Mapeo más flexible para nombre
                if (strpos($headerLower, 'nombre') !== false || 
                    strpos($headerLower, 'name') !== false ||
                    strpos($headerLower, 'nombres') !== false) {
                    $columnMap['nombre'] = $index;
                }
                // Mapeo más flexible para cédula
                elseif (strpos($headerLower, 'cedula') !== false || 
                        strpos($headerLower, 'dni') !== false ||
                        strpos($headerLower, 'identificacion') !== false ||
                        strpos($headerLower, 'id') !== false ||
                        strpos($headerLower, 'documento') !== false) {
                    $columnMap['cedula'] = $index;
                }
                // Mapeo más flexible para teléfono
                elseif (strpos($headerLower, 'telefono') !== false || 
                        strpos($headerLower, 'tel') !== false ||
                        strpos($headerLower, 'phone') !== false ||
                        strpos($headerLower, 'fono') !== false) {
                    $columnMap['telefono'] = $index;
                }
                // Mapeo más flexible para celular
                elseif (strpos($headerLower, 'celular') !== false || 
                        strpos($headerLower, 'cel') !== false ||
                        strpos($headerLower, 'mobile') !== false ||
                        strpos($headerLower, 'movil') !== false) {
                    $columnMap['celular'] = $index;
                }
                // Mapeo más flexible para email
                elseif (strpos($headerLower, 'email') !== false || 
                        strpos($headerLower, 'correo') !== false ||
                        strpos($headerLower, 'e-mail') !== false ||
                        strpos($headerLower, 'mail') !== false) {
                    $columnMap['email'] = $index;
                }
                // Mapeo más flexible para dirección
                elseif (strpos($headerLower, 'direccion') !== false || 
                        strpos($headerLower, 'dir') !== false ||
                        strpos($headerLower, 'address') !== false ||
                        strpos($headerLower, 'domicilio') !== false) {
                    $columnMap['direccion'] = $index;
                }
                // Mapeo más flexible para ciudad
                elseif (strpos($headerLower, 'ciudad') !== false || 
                        strpos($headerLower, 'city') !== false ||
                        strpos($headerLower, 'municipio') !== false ||
                        strpos($headerLower, 'localidad') !== false) {
                    $columnMap['ciudad'] = $index;
                }
            }
            
            // Log para debug del mapeo
            error_log("Mapeo de columnas: " . json_encode($columnMap));
            
            // Verificar columnas obligatorias
            if (!isset($columnMap['nombre']) || !isset($columnMap['cedula']) || !isset($columnMap['telefono'])) {
                $error_message = "❌ Error en la carga: El archivo CSV debe contener al menos: Nombre, Cédula y Teléfono.<br><br>
                <strong>Columnas encontradas:</strong><br>";
                
                if (!empty($headers)) {
                    $error_message .= "• " . implode("<br>• ", array_map('htmlspecialchars', $headers));
                } else {
                    $error_message .= "No se encontraron encabezados en el archivo.";
                }
                
                $error_message .= "<br><br><strong>Columnas requeridas:</strong><br>• Nombre (o similar)<br>• Cédula/DNI (o similar)<br>• Teléfono (o similar)";
                
                fclose($handle);
                $page_title = "Subir Nuevo Archivo CSV";
                $coordinador_id = $_SESSION['user_id'];
                $cargaExistente = $this->cargaModel->getCargaConsolidada($coordinador_id);
                header('Location: index.php?action=gestion_cargas');
                exit;
                return;
            }
            
            // Verificar solo las columnas obligatorias
            $columnasObligatorias = ['nombre', 'cedula', 'telefono'];
            $columnasFaltantes = [];
            
            foreach ($columnasObligatorias as $columna) {
                if (!isset($columnMap[$columna])) {
                    $columnasFaltantes[] = $columna;
                }
            }
            
            if (!empty($columnasFaltantes)) {
                $error_message = "❌ Error en la carga: El archivo CSV debe contener las columnas obligatorias: Nombre, Cédula y Teléfono.<br><br>
                <strong>Columnas faltantes:</strong><br>• " . implode("<br>• ", $columnasFaltantes) . "<br><br>
                <strong>Columnas encontradas:</strong><br>";
                
                if (!empty($headers)) {
                    $error_message .= "• " . implode("<br>• ", array_map('htmlspecialchars', $headers));
                }
                
                $error_message .= "<br><br><strong>Columnas obligatorias:</strong><br>• Nombre (o similar)<br>• Cédula/DNI (o similar)<br>• Teléfono (o similar)<br><br>
                <strong>Columnas opcionales (recomendadas):</strong><br>• Celular<br>• Email<br>• Dirección<br>• Ciudad";
                
                fclose($handle);
                $page_title = "Subir Nuevo Archivo CSV";
                $coordinador_id = $_SESSION['user_id'];
                $cargaExistente = $this->cargaModel->getCargaConsolidada($coordinador_id);
                header('Location: index.php?action=gestion_cargas');
                exit;
                return;
            }
            
            // Siempre usar la misma carga consolidada para el coordinador
            $cargaExistente = $this->cargaModel->getCargaConsolidada($usuarioCoordinadorId);
            
                        if ($cargaExistente) {
                // Usar carga existente
                $cargaId = $cargaExistente['id'];
                $esNuevaBase = false;
            } else {
                // Crear única carga consolidada
                $cargaId = $this->cargaModel->crearCargaConsolidada($usuarioCoordinadorId);
                if (!$cargaId) {
                    $_SESSION['error_message'] = "❌ Error en la carga: No se pudo crear la base de datos consolidada.";
                    fclose($handle);
                    header('Location: index.php?action=gestion_cargas');
                    exit;
                }
                $esNuevaBase = true;
            }
            
            // Contadores para el resumen
            $clientesNuevos = 0;
            $clientesDuplicados = 0;
            $clientesAgregados = 0;
            $errores = 0;
            
            // Procesar cada fila del CSV con el delimitador detectado
            $rowNumber = 1; // Comenzar en 1 porque ya leímos los encabezados
            while (($data = fgetcsv($handle, 0, $delimiter)) !== false) {
                $rowNumber++;
                
                try {
                    // Verificar que las columnas obligatorias existan en el mapeo
                    if (!isset($columnMap['nombre']) || !isset($columnMap['cedula']) || !isset($columnMap['telefono'])) {
                        $errores++;
                        error_log("Error en fila {$rowNumber}: Columnas obligatorias no encontradas en el mapeo. Mapeo actual: " . json_encode($columnMap));
                        continue;
                    }
                    
                    // Extraer datos según el mapeo con validación
                    // Columnas obligatorias - deben tener contenido
                    $nombre = isset($data[$columnMap['nombre']]) ? trim($data[$columnMap['nombre']]) : '';
                    $cedula = isset($data[$columnMap['cedula']]) ? trim($data[$columnMap['cedula']]) : '';
                    $telefono = isset($data[$columnMap['telefono']]) ? trim($data[$columnMap['telefono']]) : '';
                    
                    // Columnas opcionales - pueden estar vacías
                    $celular = (isset($columnMap['celular']) && isset($data[$columnMap['celular']])) ? trim($data[$columnMap['celular']]) : '';
                    $email = (isset($columnMap['email']) && isset($data[$columnMap['email']])) ? trim($data[$columnMap['email']]) : '';
                    $direccion = (isset($columnMap['direccion']) && isset($data[$columnMap['direccion']])) ? trim($data[$columnMap['direccion']]) : '';
                    $ciudad = (isset($columnMap['ciudad']) && isset($data[$columnMap['ciudad']])) ? trim($data[$columnMap['ciudad']]) : '';
                    
                    // Validar datos obligatorios
                    if (empty($nombre) || empty($cedula) || empty($telefono)) {
                        $errores++;
                        error_log("Error en fila {$rowNumber}: Datos obligatorios vacíos - Nombre: '{$nombre}', Cédula: '{$cedula}', Teléfono: '{$telefono}'");
                        continue;
                    }
                    
                    // Verificar si el cliente ya existe
                    $clienteExistente = $this->clienteModel->getClienteByCedula($cedula);
                    
                    if ($clienteExistente) {
                        // Cliente existe, verificar si ya está en esta carga
                        if (!$this->clienteModel->clienteYaEnCarga($clienteExistente['id'], $cargaId)) {
                            // Agregar cliente existente a la carga
                            $this->clienteModel->agregarClienteACarga($cargaId, $clienteExistente['id']);
                            $clientesAgregados++;
                        }
                        $clientesDuplicados++;
                    } else {
                        // Cliente nuevo, crearlo y agregarlo a la carga
                        $nuevoClienteId = $this->clienteModel->crearCliente([
                            'nombre' => $nombre,
                            'cedula' => $cedula,
                            'telefono' => $telefono,
                            'celular2' => $celular,
                            'email' => $email,
                            'ciudad' => $ciudad,
                            'carga_excel_id' => $cargaId
                        ]);
                        
                        if ($nuevoClienteId) {
                            $clientesNuevos++;
                            $clientesAgregados++;
                        } else {
                            $errores++;
                        }
                    }
                    
                } catch (Exception $e) {
                    $errores++;
                    error_log("Error procesando fila {$rowNumber}: " . $e->getMessage());
                }
            }
            
            fclose($handle);
            
            // Verificar si hubo errores críticos
            if ($errores > 0 && $clientesAgregados == 0) {
                $error_message = "❌ <strong>Error en la carga: No se pudo procesar el archivo correctamente.</strong><br><br>
                <strong>Detalles del error:</strong><br>
                • <strong>Total de filas procesadas:</strong> " . ($rowNumber - 1) . "<br>
                • <strong>Errores encontrados:</strong> {$errores}<br>
                • <strong>Clientes agregados:</strong> {$clientesAgregados}<br><br>
                <strong>Posibles causas:</strong><br>
                • Columnas obligatorias vacías (Nombre, Cédula, Teléfono)<br>
                • Formato incorrecto del CSV<br>
                • Datos malformados en las filas<br>
                • Problemas de permisos en el servidor<br><br>
                <strong>Recomendaciones:</strong><br>
                • Verifique que las columnas obligatorias tengan datos<br>
                • Revise el formato del archivo CSV<br>
                • Asegúrese de que no haya filas completamente vacías<br>
                • Contacte al administrador si el problema persiste";
            } else {
                // Mostrar mensaje según el resultado
                if ($clientesNuevos > 0) {
                    // Hay contactos nuevos - mostrar éxito
                    $mensajeBase = $esNuevaBase ? "🏗️ ¡Base de datos creada exitosamente! Se agregaron nuevos contactos." : "✅ ¡Carga exitosa! Se agregaron nuevos contactos a la base de datos.";
                    $success_message = "
                        <strong>{$mensajeBase}</strong><br><br>
                        <strong>Resumen del archivo:</strong><br>
                        • <strong>Total de filas procesadas:</strong> " . ($rowNumber - 1) . "<br>
                        • <strong>Clientes nuevos agregados:</strong> {$clientesNuevos}<br>
                        • <strong>Clientes duplicados encontrados:</strong> {$clientesDuplicados}<br>
                        • <strong>Total clientes agregados:</strong> {$clientesAgregados}<br>
                        • <strong>Errores encontrados:</strong> {$errores}<br><br>
                        <strong>📊 Base de Datos Consolidada:</strong><br>
                        • <strong>Total de clientes en la base:</strong> " . $this->clienteModel->getTotalClientsByCargaId($cargaId) . "<br>
                        • <strong>Clientes únicos totales:</strong> " . $this->clienteModel->getTotalClientesUnicos() . "<br><br>
                        <em>💡 " . ($esNuevaBase ? "Se creó una nueva base de datos consolidada." : "Todos los archivos CSV se consolidan en una sola base de datos para facilitar la gestión.") . "</em>
                    ";
                } elseif ($clientesAgregados > 0) {
                    // Solo se agregaron contactos existentes - mostrar información
                    $info_message = "
                        <strong>ℹ️ Archivo procesado correctamente</strong><br><br>
                        <strong>Resumen del archivo:</strong><br>
                        • <strong>Total de filas procesadas:</strong> " . ($rowNumber - 1) . "<br>
                        • <strong>Clientes nuevos agregados:</strong> {$clientesNuevos}<br>
                        • <strong>Clientes duplicados encontrados:</strong> {$clientesDuplicados}<br>
                        • <strong>Total clientes agregados:</strong> {$clientesAgregados}<br>
                        • <strong>Errores encontrados:</strong> {$errores}<br><br>
                        <strong>📊 Base de Datos Consolidada:</strong><br>
                        • <strong>Total de clientes en la base:</strong> " . $this->clienteModel->getTotalClientsByCargaId($cargaId) . "<br>
                        • <strong>Clientes únicos totales:</strong> " . $this->clienteModel->getTotalClientesUnicos() . "<br><br>
                        <em>💡 No se agregaron contactos nuevos porque todos ya estaban en la base de datos.</em>
                    ";
                } else {
                    // No se agregó ningún contacto - mostrar advertencia
                    $warning_message = "
                        <strong>⚠️ Archivo procesado pero no se agregaron contactos</strong><br><br>
                        <strong>Resumen del archivo:</strong><br>
                        • <strong>Total de filas procesadas:</strong> " . ($rowNumber - 1) . "<br>
                        • <strong>Clientes nuevos agregados:</strong> {$clientesNuevos}<br>
                        • <strong>Clientes duplicados encontrados:</strong> {$clientesDuplicados}<br>
                        • <strong>Total clientes agregados:</strong> {$clientesAgregados}<br>
                        • <strong>Errores encontrados:</strong> {$errores}<br><br>
                        <em>💡 Todos los contactos del archivo ya estaban en la base de datos.</em>
                    ";
                }
            }
            
            // No redirigir, mostrar el formulario con el mensaje
            header('Location: index.php?action=gestion_cargas');
            exit;
            
        } else {
            // Si no es POST, redirigir a la gestión integrada
            header('Location: index.php?action=gestion_cargas');
            exit;
        }
    }

    /**
     * Lee un archivo CSV y retorna un array de clientes
     */
    private function leerArchivoCSV($archivo_path) {
        $clientes = [];
        
        if (($handle = fopen($archivo_path, "r")) !== FALSE) {
            // Leer la primera línea (encabezados)
            $encabezados = fgetcsv($handle, 1000, ",");
            
            // Mapear encabezados a índices
            $indices = $this->mapearEncabezadosCSV($encabezados);
            
            // Leer cada línea de datos
            $linea = 2; // Empezar en línea 2 (después de encabezados)
            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                if (count($data) >= 3) { // Mínimo nombre, cedula y teléfono
                    $cliente = [
                        'nombre' => trim($data[$indices['nombre']] ?? ''),
                        'cedula' => trim($data[$indices['cedula']] ?? ''),
                        'telefono' => trim($data[$indices['telefono']] ?? ''),
                        'celular2' => trim($data[$indices['celular2']] ?? ''),
                        'email' => trim($data[$indices['email']] ?? ''),
                        'direccion' => trim($data[$indices['direccion']] ?? ''),
                        'ciudad' => trim($data[$indices['ciudad']] ?? ''),
                        'linea' => $linea
                    ];
                    
                    // Solo agregar si tiene datos mínimos
                    if (!empty($cliente['nombre']) && !empty($cliente['cedula'])) {
                        $clientes[] = $cliente;
                    }
                }
                $linea++;
            }
            fclose($handle);
        }
        
        return $clientes;
    }

    /**
     * Mapea los encabezados del CSV a índices
     */
    private function mapearEncabezadosCSV($encabezados) {
        $indices = [
            'nombre' => 0,
            'cedula' => 1,
            'telefono' => 2,
            'celular2' => 3,
            'email' => 4,
            'direccion' => 5,
            'ciudad' => 6
        ];
        
        // Buscar encabezados específicos
        foreach ($encabezados as $index => $encabezado) {
            $encabezado = strtolower(trim($encabezado));
            
            if (strpos($encabezado, 'nombre') !== false) {
                $indices['nombre'] = $index;
            } elseif (strpos($encabezado, 'cedula') !== false || strpos($encabezado, 'dni') !== false) {
                $indices['cedula'] = $index;
            } elseif (strpos($encabezado, 'telefono') !== false || strpos($encabezado, 'tel') !== false) {
                $indices['telefono'] = $index;
            } elseif (strpos($encabezado, 'celular') !== false || strpos($encabezado, 'movil') !== false) {
                $indices['celular2'] = $index;
            } elseif (strpos($encabezado, 'email') !== false || strpos($encabezado, 'correo') !== false) {
                $indices['email'] = $index;
            } elseif (strpos($encabezado, 'direccion') !== false || strpos($encabezado, 'dir') !== false) {
                $indices['direccion'] = $index;
            } elseif (strpos($encabezado, 'ciudad') !== false || strpos($encabezado, 'municipio') !== false) {
                $indices['ciudad'] = $index;
            }
        }
        
        return $indices;
    }

    /**
     * Procesa los clientes del CSV y detecta duplicados
     */
    private function procesarClientesCSV($clientes, $cargaId, $coordinadorId) {
        $nuevos = 0;
        $duplicados = 0;
        $total = count($clientes);
        
        foreach ($clientes as $cliente) {
            try {
                // Verificar si el cliente ya existe (por cédula)
                $clienteExistente = $this->clienteModel->getClienteByCedula($cliente['cedula']);
                
                if ($clienteExistente) {
                    // Cliente duplicado - solo agregar a la carga si no está ya asignado
                    $duplicados++;
                    
                    // Verificar si ya está en esta carga
                    $yaEnCarga = $this->clienteModel->clienteYaEnCarga($clienteExistente['id'], $cargaId);
                    
                    if (!$yaEnCarga) {
                        $this->clienteModel->agregarClienteACarga($cargaId, $clienteExistente['id']);
                    }
                } else {
                    // Cliente nuevo - crear y agregar a la carga
                    $nuevoClienteId = $this->clienteModel->crearCliente([
                        'nombre' => $cliente['nombre'],
                        'cedula' => $cliente['cedula'],
                        'telefono' => $cliente['telefono'],
                        'celular2' => $cliente['celular2'],
                        'email' => $cliente['email'],
                        'direccion' => $cliente['direccion'],
                        'ciudad' => $cliente['ciudad']
                    ]);
                    
                    if ($nuevoClienteId) {
                        $this->clienteModel->agregarClienteACarga($cargaId, $nuevoClienteId);
                        $nuevos++;
                    }
                }
            } catch (Exception $e) {
                error_log("Error procesando cliente CSV: " . $e->getMessage());
                // Continuar con el siguiente cliente
            }
        }
        
        return [
            'success' => true,
            'nuevos' => $nuevos,
            'duplicados' => $duplicados,
            'total' => $total
        ];
    }

    public function listClientsByCarga($cargaId) {
        $page_title = "Clientes de la Carga";
        $coordinador_id = $_SESSION['user_id'];
        
        // Verificar que la carga pertenezca al coordinador
        $carga = $this->cargaModel->getCargaByIdAndCoordinador($cargaId, $coordinador_id);
        if (!$carga) {
            $_SESSION['error_message'] = "No tienes acceso a esta carga o no existe.";
            header('Location: index.php?action=list_cargas');
            exit;
        }
        
        // Se implementa la paginación.
        $clientesPorPagina = 25;
        $paginaActual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
        
        // Se usa la función del modelo para obtener el total de clientes por carga.
        $totalClientes = $this->clienteModel->getTotalClientsByCargaIdAndCoordinador($cargaId, $coordinador_id);
        $totalPaginas = ceil($totalClientes / $clientesPorPagina);

        $offset = ($paginaActual - 1) * $clientesPorPagina;
        
        // Se llama a la función corregida en el modelo para obtener los clientes paginados.
        $clientes = $this->clienteModel->getClientsByCargaIdAndCoordinador($cargaId, $coordinador_id, $clientesPorPagina, $offset);
        $asesores = $this->usuarioModel->getUsuariosByRol('asesor');
        $carga_id = $cargaId;
        
        require 'views/clientes_list.php';
    }
    
    public function assignClients($cargaId) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['clientes']) && isset($_POST['asesor_id'])) {
            $clienteIds = $_POST['clientes'];
            $asesorId = $_POST['asesor_id'];
            $this->clienteModel->assignClientsToAsesor($clienteIds, $asesorId);
            header('Location: index.php?action=ver_clientes&carga_id=' . $cargaId);
            exit;
        }
    }

    public function viewAsesorProgress($asesorId) {
        $page_title = "Progreso del Asesor";
        $asesor = $this->usuarioModel->getUsuarioById($asesorId);
        $gestiones = $this->gestionModel->getGestionByAsesor($asesorId);
        $clientes = $this->clienteModel->getAssignedClientsForAsesor($asesorId);

        // Contar el número de gestiones por cliente
        $gestiones_por_cliente = [];
        foreach ($gestiones as $gestion) {
            $clienteId = $gestion['cliente_id'];
            if (!isset($gestiones_por_cliente[$clienteId])) {
                $gestiones_por_cliente[$clienteId] = 0;
            }
            $gestiones_por_cliente[$clienteId]++;
        }
        
        require 'views/asesor_progreso.php';
    }

    public function tareas() {
        $page_title = "Tareas del Coordinador";
        $coordinador_id = $_SESSION['user_id'];
        $cargas = $this->cargaModel->getCargasByCoordinador($coordinador_id);
        $asesores = $this->usuarioModel->getAsesoresByCoordinador($coordinador_id);
        
        // Calcular estadísticas para cada carga
        $cargas_con_stats = [];
        foreach ($cargas as $carga) {
            $carga['total_clientes'] = $this->clienteModel->getTotalClientsByCargaIdAndCoordinador($carga['id'], $coordinador_id);
            $carga['clientes_asignados'] = $this->clienteModel->getTotalClientsAsignadosByCargaIdAndCoordinador($carga['id'], $coordinador_id);
            $carga['clientes_pendientes'] = $carga['total_clientes'] - $carga['clientes_asignados'];
            $cargas_con_stats[] = $carga;
        }
        $cargas = $cargas_con_stats;
        
        // Calcular clientes asignados por asesor para cada carga
        $asesores_con_clientes = [];
        foreach ($asesores as $asesor) {
            $asesor['clientes_por_carga'] = [];
            foreach ($cargas as $carga) {
                $asesor['clientes_por_carga'][$carga['id']] = $this->clienteModel->getTotalClientsByAsesorAndCarga($asesor['id'], $carga['id'], $coordinador_id);
            }
            $asesores_con_clientes[] = $asesor;
        }
        $asesores = $asesores_con_clientes;
        
        require 'views/tareas_coordinador.php';
    }

    public function asignarClientes() {
        $cargaId = $_POST['carga_id'];
        $coordinador_id = $_SESSION['user_id'];
        
        // Verificar que la carga pertenezca al coordinador
        $carga = $this->cargaModel->getCargaByIdAndCoordinador($cargaId, $coordinador_id);
        if (!$carga) {
            $_SESSION['error_message'] = "No tienes acceso a esta carga o no existe.";
            header("Location: index.php?action=tareas_coordinador");
            exit;
        }
        
        $asignaciones = $_POST['asignaciones']; // array: asesor_id => cantidad
        $clientes = $this->clienteModel->getUnassignedClientsByCargaAndCoordinador($cargaId, $coordinador_id);
        
        if (empty($clientes)) {
            $_SESSION['error_message'] = "No hay clientes disponibles para asignar.";
            header("Location: index.php?action=tareas_coordinador");
            exit;
        }

        $totalAsignados = 0;
        $clientesDisponibles = $clientes;
        
        foreach ($asignaciones as $asesorId => $cantidad) {
            if ($cantidad > 0 && !empty($clientesDisponibles)) {
                // Tomar solo la cantidad especificada de clientes disponibles
                $aAsignar = array_slice($clientesDisponibles, 0, $cantidad);
                $clienteIds = array_column($aAsignar, 'id');
                
                if (!empty($clienteIds)) {
                    $this->clienteModel->assignClientsToAsesor($clienteIds, $asesorId);
                    $totalAsignados += count($clienteIds);
                    
                    // Remover los clientes asignados de la lista disponible
                    $clientesDisponibles = array_slice($clientesDisponibles, $cantidad);
                }
            }
        }
        
        if ($totalAsignados > 0) {
            $_SESSION['success_message'] = "Se asignaron $totalAsignados clientes correctamente.";
        } else {
            $_SESSION['error_message'] = "No se pudo asignar ningún cliente.";
        }
        
        header("Location: index.php?action=tareas_coordinador");
        exit;
    }

    public function asignarAutomatico() {
        $cargaId = $_POST['carga_id'];
        $coordinador_id = $_SESSION['user_id'];
        
        // Verificar que la carga pertenezca al coordinador
        $carga = $this->cargaModel->getCargaByIdAndCoordinador($cargaId, $coordinador_id);
        if (!$carga) {
            $_SESSION['error_message'] = "No tienes acceso a esta carga o no existe.";
            header("Location: index.php?action=tareas_coordinador");
            exit;
        }
        
        $asesores = $this->usuarioModel->getAsesoresByCoordinador($coordinador_id);
        if (empty($asesores)) {
            $_SESSION['error_message'] = "No tienes asesores asignados. Contacta al administrador.";
            header("Location: index.php?action=tareas_coordinador");
            exit;
        }
        
        $clientes = $this->clienteModel->getUnassignedClientsByCargaAndCoordinador($cargaId, $coordinador_id);

        $totalAsesores = count($asesores);
        $index = 0;
        foreach ($clientes as $cliente) {
            $asesorId = $asesores[$index % $totalAsesores]['id'];
            $this->clienteModel->assignClientsToAsesor([$cliente['id']], $asesorId);
            $index++;
        }
        $_SESSION['success_message'] = "Clientes asignados automáticamente.";
        header("Location: index.php?action=tareas_coordinador");
        exit;
    }
    
    /**
     * Gestiona la asignación de asesores al coordinador
     */
    public function gestionarAsesores() {
        $page_title = "Gestión de Asesores";
        $coordinador_id = $_SESSION['user_id'];
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['action'])) {
                switch ($_POST['action']) {
                    case 'asignar':
                        if (isset($_POST['asesor_id'])) {
                            $this->usuarioModel->asignarAsesorACoordinador($_POST['asesor_id'], $coordinador_id);
                            $_SESSION['success_message'] = "Asesor asignado correctamente.";
                        }
                        break;
                        
                    case 'liberar':
                        if (isset($_POST['asesor_id'])) {
                            $this->usuarioModel->liberarAsesorDeCoordinador($_POST['asesor_id'], $coordinador_id);
                            $_SESSION['success_message'] = "Asesor liberado correctamente.";
                        }
                        break;
                }
                header("Location: index.php?action=gestionar_asesores");
                exit;
            }
        }
        
        $asesoresAsignados = $this->usuarioModel->getAsesoresByCoordinador($coordinador_id);
        $asesoresDisponibles = $this->usuarioModel->getAsesoresDisponibles();
        
        require 'views/coordinador_gestionar_asesores.php';
    }
    
    /**
     * Gestiona el traspaso de clientes entre asesores
     */
    public function gestionarTraspasos() {
        $page_title = "Gestión de Traspasos de Clientes";
        $coordinador_id = $_SESSION['user_id'];
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['action'])) {
                try {
                    switch ($_POST['action']) {
                        case 'traspasar':
                            if (isset($_POST['cliente_id']) && isset($_POST['nuevo_asesor_id']) && isset($_POST['asesor_origen_id'])) {
                                $this->clienteModel->traspasarCliente(
                                    $_POST['cliente_id'], 
                                    $_POST['nuevo_asesor_id'], 
                                    $_POST['asesor_origen_id']
                                );
                                $_SESSION['success_message'] = "Cliente traspasado correctamente.";
                            }
                            break;
                            
                        case 'liberar':
                            if (isset($_POST['cliente_id']) && isset($_POST['asesor_id'])) {
                                $this->clienteModel->liberarCliente($_POST['cliente_id'], $_POST['asesor_id']);
                                $_SESSION['success_message'] = "Cliente liberado correctamente.";
                            }
                            break;
                    }
                } catch (Exception $e) {
                    $_SESSION['error_message'] = "Error: " . $e->getMessage();
                }
                header("Location: index.php?action=gestionar_traspasos");
                exit;
            }
        }
        
        // Obtener asesores del coordinador
        $asesores = $this->usuarioModel->getAsesoresByCoordinador($coordinador_id);
        
        // Obtener clientes de cada asesor
        $clientesPorAsesor = [];
        foreach ($asesores as $asesor) {
            $clientesPorAsesor[$asesor['id']] = [
                'asesor' => $asesor,
                'clientes' => $this->clienteModel->getClientesByAsesor($asesor['id'])
            ];
        }
        
        require 'views/coordinador_gestionar_traspasos.php';
    }
    
    /**
     * Muestra los detalles de un cliente específico para el coordinador
     */
    public function verDetalleCliente($clienteId) {
        $page_title = "Detalle del Cliente";
        $coordinador_id = $_SESSION['user_id'];
        
        // Verificar que el cliente pertenezca a una carga del coordinador
        $cliente = $this->clienteModel->getClienteByIdAndCoordinador($clienteId, $coordinador_id);
        
        if (!$cliente) {
            $_SESSION['error_message'] = "No tienes acceso a este cliente o no existe.";
            header("Location: index.php?action=tareas_coordinador");
            exit;
        }
        
        // Obtener el historial de gestiones del cliente
        $gestiones = $this->gestionModel->getGestionByClienteAndAsesor($clienteId, $cliente['asesor_id'] ?? null);
        
        // Obtener información del asesor asignado
        $asesor = null;
        if ($cliente['asesor_id']) {
            $asesor = $this->usuarioModel->getUsuarioById($cliente['asesor_id']);
        }
        
        require 'views/coordinador_detalle_cliente.php';
    }

    /**
     * Muestra los detalles de gestión de un cliente específico de un asesor para el coordinador
     */
    public function verDetalleGestionAsesor($clienteId, $asesorId) {
        $page_title = "Detalle de Gestión del Asesor";
        $coordinador_id = $_SESSION['user_id'];
        
        // Verificar que el cliente pertenezca a una carga del coordinador
        $cliente = $this->clienteModel->getClienteByIdAndCoordinador($clienteId, $coordinador_id);
        
        if (!$cliente) {
            $_SESSION['error_message'] = "No tienes acceso a este cliente o no existe.";
            header("Location: index.php?action=tareas_coordinador");
            exit;
        }
        
        // Verificar que el asesor esté asignado al coordinador
        $asesor = $this->usuarioModel->getUsuarioById($asesorId);
        if (!$asesor || $asesor['rol'] !== 'asesor') {
            $_SESSION['error_message'] = "El asesor especificado no existe o no es válido.";
            header("Location: index.php?action=tareas_coordinador");
            exit;
        }
        
        // Obtener el historial de gestiones del cliente por ese asesor específico
        $gestiones = $this->gestionModel->getGestionByClienteAndAsesor($clienteId, $asesorId);
        
        require 'views/coordinador_detalle_gestion_asesor.php';
    }

    /**
     * Obtiene la clase CSS para la fila de gestión basada en el resultado
     */
    private function getGestionRowClass($resultado) {
        if (empty($resultado)) return '';
        
        if (in_array($resultado, ['Venta Exitosa', 'Venta en Frío', 'Venta con Seguimiento', 'Venta Cruzada'])) {
            return 'venta';
        } elseif (in_array($resultado, ['Rechazo por Precio', 'Rechazo por Competencia', 'No Interesado', 'No Califica', 'Necesita Pensarlo'])) {
            return 'rechazado';
        } elseif (in_array($resultado, ['No Contesta', 'Número Equivocado', 'Buzón de Voz', 'Número Fuera de Servicio', 'Cliente Ocupado'])) {
            return 'sin-contacto';
        } elseif (in_array($resultado, ['Agenda Llamada de Seguimiento'])) {
            return 'seguimiento';
        }
        
        return '';
    }

    /**
     * Obtiene la clase CSS para el badge de resultado
     */
    private function getResultadoClass($resultado) {
        if (empty($resultado)) return 'sin-resultado';
        
        if (in_array($resultado, ['Venta Exitosa', 'Venta en Frío', 'Venta con Seguimiento', 'Venta Cruzada'])) {
            return 'venta';
        } elseif (in_array($resultado, ['Rechazo por Precio', 'Rechazo por Competencia', 'No Interesado', 'No Califica', 'Necesita Pensarlo'])) {
            return 'rechazo';
        } elseif (in_array($resultado, ['No Contesta', 'Número Equivocado', 'Buzón de Voz', 'Número Fuera de Servicio', 'Cliente Ocupado'])) {
            return 'sin-contacto';
        } elseif (in_array($resultado, ['Agenda Llamada de Seguimiento'])) {
            return 'seguimiento';
        }
        
        return 'sin-resultado';
    }

    /**
     * Exporta la gestión de un asesor específico a CSV
     */
    public function exportarGestionAsesor($asesorId, $fechaInicio = null, $fechaFin = null, $filtros = []) {
        // Desactivar la salida de errores para evitar que se mezclen con el CSV
        error_reporting(0);
        ini_set('display_errors', 0);
        
        $coordinador_id = $_SESSION['user_id'];
        
        // Verificar que el asesor esté asignado al coordinador
        $asesor = $this->usuarioModel->getUsuarioById($asesorId);
        if (!$asesor || !$this->usuarioModel->isAsesorAsignadoACoordinador($asesorId, $coordinador_id)) {
            $_SESSION['error_message'] = "No tienes acceso a este asesor.";
            header('Location: index.php?action=tareas_coordinador');
            exit;
        }
        
        // Si no se especifican fechas, usar el mes actual
        if (!$fechaInicio) { $fechaInicio = date('Y-m-01'); }
        if (!$fechaFin) { $fechaFin = date('Y-m-t'); }
        
        // Aplicar filtros del modal y obtener historial COMPLETO
        // Usar el método que incluye múltiples gestiones por cliente
        $gestiones = $this->gestionModel->getHistorialCompletoAsesor(
            $asesorId, 
            $fechaInicio, 
            $fechaFin
        );
        
        // Si se aplican filtros adicionales, filtrar los resultados
        if (!empty($filtros)) {
            $gestiones = $this->filtrarGestiones($gestiones, $filtros);
        }
        
        if (empty($gestiones)) {
            // En lugar de redirigir, crear un CSV vacío con mensaje
            $nombreAsesor = str_replace(' ', '_', $asesor['nombre_completo']);
            $filename = "Gestion_Asesor_{$nombreAsesor}_{$fechaInicio}_a_{$fechaFin}_SIN_DATOS.csv";
            
            // Configurar headers para descarga CSV
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Cache-Control: max-age=0');
            
            // Crear archivo CSV
            $output = fopen('php://output', 'w');
            
            // BOM para UTF-8
            fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Encabezados del CSV
            $headers = [
                'Fecha Gestión',
                'Cliente',
                'Cédula',
                'Teléfono',
                'Celular',
                'Tipo Gestión',
                'Resultado',
                'Comentarios',
                'Próxima Acción',
                'Próxima Fecha',
                'Estado'
            ];
            fputcsv($output, $headers);
            
            // Agregar mensaje de que no hay datos
            $row = [
                'No hay datos para exportar en el período seleccionado',
                'Período: ' . $fechaInicio . ' a ' . $fechaFin,
                'Asesor: ' . $asesor['nombre_completo'],
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                ''
            ];
            fputcsv($output, $row);
            
            fclose($output);
            exit;
        }
        
        // Generar nombre del archivo
        $nombreAsesor = str_replace(' ', '_', $asesor['nombre_completo']);
        $filename = "Gestion_Asesor_{$nombreAsesor}_{$fechaInicio}_a_{$fechaFin}.csv";
        
        // Limpiar cualquier salida previa
        if (ob_get_level()) {
            ob_end_clean();
        }
        
        // Configurar headers para descarga CSV
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        // Crear archivo CSV
        $output = fopen('php://output', 'w');
        
        // BOM para UTF-8
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Encabezados del CSV
        $headers = [
            'Fecha Gestión',
            'Cliente',
            'Cédula',
            'Teléfono',
            'Celular',
            'Tipo Gestión',
            'Resultado',
            'Comentarios',
            'Próxima Acción',
            'Próxima Fecha',
            'Estado'
        ];
        fputcsv($output, $headers);
        
        // Datos de las gestiones
        foreach ($gestiones as $gestion) {
            $row = [
                $this->limpiarDatoCSV($gestion['fecha_gestion']),
                $this->limpiarDatoCSV($gestion['cliente_nombre']),
                $this->limpiarDatoCSV($gestion['cedula']),
                $this->limpiarDatoCSV($gestion['telefono']),
                $this->limpiarDatoCSV($gestion['celular2']),
                $this->limpiarDatoCSV($gestion['tipo_gestion']),
                $this->limpiarDatoCSV($gestion['resultado']),
                $this->limpiarDatoCSV($gestion['comentarios']),
                $this->limpiarDatoCSV($gestion['proxima_accion'] ?? ''),
                $this->limpiarDatoCSV($gestion['proxima_fecha'] ?? ''),
                $this->limpiarDatoCSV($gestion['estado'] ?? 'N/A')
            ];
            fputcsv($output, $row);
        }
        
        fclose($output);
        exit;
    }

    /**
     * Exporta la gestión de todos los asesores a CSV con información de base de datos
     */
    public function exportarGestionTodosAsesores($fechaInicio = null, $fechaFin = null) {
        // Desactivar la salida de errores para evitar que se mezclen con el CSV
        error_reporting(0);
        ini_set('display_errors', 0);
        
        $coordinador_id = $_SESSION['user_id'];
        
        // Si no se especifican fechas, usar el mes actual
        if (!$fechaInicio) { $fechaInicio = date('Y-m-01'); }
        if (!$fechaFin) { $fechaFin = date('Y-m-t'); }
        
        // Obtener asesores asignados al coordinador
        $asesores = $this->usuarioModel->getAsesoresByCoordinador($coordinador_id);
        
        if (empty($asesores)) {
            // En lugar de redirigir, crear un CSV vacío con mensaje
            $filename = "Gestion_Equipo_Completo_{$fechaInicio}_a_{$fechaFin}_SIN_ASESORES.csv";
            
            // Configurar headers para descarga CSV
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Cache-Control: max-age=0');
            
            // Crear archivo CSV
            $output = fopen('php://output', 'w');
            
            // BOM para UTF-8
            fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Encabezados del CSV
            $headers = [
                'Asesor',
                'Fecha Gestión',
                'Cliente',
                'Cédula',
                'Teléfono',
                'Celular',
                'Base de Datos',
                'Tipo Gestión',
                'Resultado',
                'Comentarios',
                'Próxima Fecha',
                'Estado'
            ];
            fputcsv($output, $headers);
            
            // Agregar mensaje de que no hay asesores
            $row = [
                'No hay asesores asignados para exportar',
                'Período: ' . $fechaInicio . ' a ' . $fechaFin,
                'Estado: Sin asesores asignados',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                ''
            ];
            fputcsv($output, $row);
            
            fclose($output);
            exit;
        }
        
        // Generar nombre del archivo
        $filename = "Gestion_Equipo_Completo_{$fechaInicio}_a_{$fechaFin}.csv";
        
        // Limpiar cualquier salida previa
        if (ob_get_level()) {
            ob_end_clean();
        }
        
        // Configurar headers para descarga CSV
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        // Crear archivo CSV
        $output = fopen('php://output', 'w');
        
        // BOM para UTF-8
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Encabezados del CSV
        $headers = [
            'Asesor',
            'Fecha Gestión',
            'Cliente',
            'Cédula',
            'Teléfono',
            'Celular',
            'Base de Datos',
            'Tipo Gestión',
            'Resultado',
            'Comentarios',
            'Próxima Fecha',
            'Estado'
        ];
        fputcsv($output, $headers);
        
        // Datos de todas las gestiones con información de base de datos
        foreach ($asesores as $asesor) {
            $gestiones = $this->gestionModel->getGestionByAsesorAndFechasConBaseDatos($asesor['id'], $fechaInicio, $fechaFin);
            
            foreach ($gestiones as $gestion) {
                $row = [
                    $this->limpiarDatoCSV($asesor['nombre_completo']),
                    $this->limpiarDatoCSV($gestion['fecha_gestion']),
                    $this->limpiarDatoCSV($gestion['cliente_nombre']),
                    $this->limpiarDatoCSV($gestion['cedula']),
                    $this->limpiarDatoCSV($gestion['telefono']),
                    $this->limpiarDatoCSV($gestion['celular2']),
                    $this->limpiarDatoCSV($gestion['base_datos_nombre'] ?? 'Sin base de datos'),
                    $this->limpiarDatoCSV($gestion['tipo_gestion']),
                    $this->limpiarDatoCSV($gestion['resultado']),
                    $this->limpiarDatoCSV($gestion['comentarios']),
                    $this->limpiarDatoCSV($gestion['proxima_fecha'] ?? ''),
                    $this->limpiarDatoCSV($gestion['estado'] ?? 'N/A')
                ];
                fputcsv($output, $row);
            }
        }
        
        fclose($output);
        exit;
    }

    /**
     * Exporta un reporte personalizado a CSV
     */
    public function exportarReportePersonalizado($filtros = []) {
        // Desactivar la salida de errores para evitar que se mezclen con el CSV
        error_reporting(0);
        ini_set('display_errors', 0);
        
        $coordinador_id = $_SESSION['user_id'];
        
        // Aplicar filtros por defecto si no se especifican
        if (empty($filtros['fecha_inicio'])) { $filtros['fecha_inicio'] = date('Y-m-01'); }
        if (empty($filtros['fecha_fin'])) { $filtros['fecha_fin'] = date('Y-m-t'); }
        
        $gestiones = $this->gestionModel->getGestionFiltrada(
            $coordinador_id,
            $filtros['fecha_inicio'],
            $filtros['fecha_fin'],
            $filtros['asesor_id'],
            $filtros['resultado'],
            $filtros['tipo_gestion']
        );
        
        if (empty($gestiones)) {
            $_SESSION['error_message'] = "No hay datos que coincidan con los filtros seleccionados.";
            header('Location: index.php?action=reportes_exportacion');
            exit;
        }
        
        // Generar nombre del archivo
        $filename = "Reporte_Personalizado_{$filtros['fecha_inicio']}_a_{$filtros['fecha_fin']}.csv";
        
        // Limpiar cualquier salida previa
        if (ob_get_level()) {
            ob_end_clean();
        }
        
        // Configurar headers para descarga CSV
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        // Crear archivo CSV
        $output = fopen('php://output', 'w');
        
        // BOM para UTF-8
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Encabezados del CSV
        $headers = [
            'Asesor',
            'Fecha Gestión',
            'Cliente',
            'Cédula',
            'Teléfono',
            'Celular',
            'Tipo Gestión',
            'Resultado',
            'Comentarios',
            'Próxima Acción',
            'Próxima Fecha',
            'Estado'
        ];
        fputcsv($output, $headers);
        
        // Datos filtrados
        foreach ($gestiones as $gestion) {
            $row = [
                $this->limpiarDatoCSV($gestion['asesor_nombre']),
                $this->limpiarDatoCSV($gestion['fecha_gestion']),
                $this->limpiarDatoCSV($gestion['cliente_nombre']),
                $this->limpiarDatoCSV($gestion['cedula']),
                $this->limpiarDatoCSV($gestion['telefono']),
                $this->limpiarDatoCSV($gestion['celular2']),
                $this->limpiarDatoCSV($gestion['tipo_gestion']),
                $this->limpiarDatoCSV($gestion['resultado']),
                $this->limpiarDatoCSV($gestion['comentarios']),
                $this->limpiarDatoCSV($gestion['proxima_accion'] ?? ''),
                $this->limpiarDatoCSV($gestion['proxima_fecha'] ?? ''),
                $this->limpiarDatoCSV($gestion['estado'] ?? 'N/A')
            ];
            fputcsv($output, $row);
        }
        
        fclose($output);
        exit;
    }

    // Métodos de estilo y descarga eliminados - Ahora usamos CSV

    /**
     * Muestra la vista de reportes y exportación CSV simplificada
     */
    public function reportesExportacion() {
        $page_title = "Exportación CSV - Gestión del Equipo";
        $coordinador_id = $_SESSION['user_id'];
        
        // Obtener asesores asignados al coordinador
        $asesores = $this->usuarioModel->getAsesoresByCoordinador($coordinador_id);
        
        require 'views/coordinador_reportes_exportacion_simplificado.php';
    }
    
    /**
     * Exporta la lista de clientes a CSV
     */
    public function exportarClientes($fechaInicio = null, $fechaFin = null, $estadoCliente = null) {
        // Desactivar la salida de errores para evitar que se mezclen con el CSV
        error_reporting(0);
        ini_set('display_errors', 0);
        
        $coordinador_id = $_SESSION['user_id'];
        
        // Si no se especifican fechas, usar el mes actual
        if (!$fechaInicio) { $fechaInicio = date('Y-m-01'); }
        if (!$fechaFin) { $fechaFin = date('Y-m-t'); }
        
        // Obtener clientes del coordinador con filtros
        $clientes = $this->clienteModel->getClientesByCoordinadorWithFilters(
            $coordinador_id, 
            $fechaInicio, 
            $fechaFin, 
            $estadoCliente
        );
        
        if (empty($clientes)) {
            // En lugar de redirigir, crear un CSV vacío con mensaje
            $filename = "Clientes_Coordinador_{$fechaInicio}_a_{$fechaFin}_SIN_DATOS.csv";
            
            // Limpiar cualquier salida previa
            if (ob_get_level()) {
                ob_end_clean();
            }
            
            // Configurar headers para descarga CSV
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Cache-Control: max-age=0');
            
            // Crear archivo CSV
            $output = fopen('php://output', 'w');
            
            // BOM para UTF-8
            fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Encabezados del CSV
            $headers = [
                'ID Cliente',
                'Nombre',
                'Cédula',
                'Teléfono',
                'Celular',
                'Email',
                'Ciudad',
                'Estado Cliente',
                'Asesor Asignado',
                'Fecha Creación',
                'Carga Excel'
            ];
            fputcsv($output, $headers);
            
            // Agregar mensaje de que no hay datos
            $row = [
                'No hay clientes para exportar con los filtros seleccionados',
                'Período: ' . $fechaInicio . ' a ' . $fechaFin,
                'Estado: ' . ($estadoCliente ?: 'Todos los estados'),
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                ''
            ];
            fputcsv($output, $row);
            
            fclose($output);
            exit;
        }
        
        // Generar nombre del archivo
        $filename = "Clientes_Coordinador_{$fechaInicio}_a_{$fechaFin}.csv";
        
        // Limpiar cualquier salida previa
        if (ob_get_level()) {
            ob_end_clean();
        }
        
        // Configurar headers para descarga CSV
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        // Crear archivo CSV
        $output = fopen('php://output', 'w');
        
        // BOM para UTF-8
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Encabezados del CSV
        $headers = [
            'ID Cliente',
            'Nombre',
            'Cédula',
            'Teléfono',
            'Celular',
            'Email',
            'Ciudad',
            'Estado Cliente',
            'Asesor Asignado',
            'Fecha Creación',
            'Carga Excel'
        ];
        fputcsv($output, $headers);
        
        // Datos de los clientes
        foreach ($clientes as $cliente) {
            $asesor = $this->usuarioModel->getUsuarioById($cliente['asesor_id']);
            $asesorNombre = $asesor ? $asesor['nombre_completo'] : 'Sin asignar';
            
            $row = [
                $this->limpiarDatoCSV($cliente['id']),
                $this->limpiarDatoCSV($cliente['nombre']),
                $this->limpiarDatoCSV($cliente['cedula']),
                $this->limpiarDatoCSV($cliente['telefono']),
                $this->limpiarDatoCSV($cliente['celular2'] ?? ''),
                $this->limpiarDatoCSV($cliente['email'] ?? ''),
                $this->limpiarDatoCSV($cliente['ciudad'] ?? ''),
                $this->limpiarDatoCSV($cliente['estado_cliente']),
                $this->limpiarDatoCSV($asesorNombre),
                $this->limpiarDatoCSV($cliente['fecha_creacion']),
                $this->limpiarDatoCSV($cliente['carga_excel_id'])
            ];
            fputcsv($output, $row);
        }
        
        fclose($output);
        exit;
    }
    
    /**
     * Exporta la información de cargas de Excel a CSV
     */
    public function exportarCargas($estadoCarga = null) {
        $coordinador_id = $_SESSION['user_id'];
        
        // Obtener cargas del coordinador
        $cargas = $this->cargaModel->getCargasByCoordinador($coordinador_id);
        
        if (empty($cargas)) {
            $_SESSION['error_message'] = "No hay cargas para exportar.";
            header('Location: index.php?action=reportes_exportacion');
            exit;
        }
        
        // Filtrar por estado si se especifica
        if ($estadoCarga) {
            $cargas = array_filter($cargas, function($carga) use ($estadoCarga) {
                return $carga['estado'] === $estadoCarga;
            });
        }
        
        if (empty($cargas)) {
            $_SESSION['error_message'] = "No hay cargas con el estado seleccionado.";
            header('Location: index.php?action=reportes_exportacion');
            exit;
        }
        
        // Generar nombre del archivo
        $filename = "Cargas_Excel_Coordinador_" . date('Y-m-d') . ".csv";
        
        // Configurar headers para descarga CSV
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        // Crear archivo CSV
        $output = fopen('php://output', 'w');
        
        // BOM para UTF-8
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Encabezados del CSV
        $headers = [
            'ID Carga',
            'Nombre Cargue',
            'Fecha Cargue',
            'Estado',
            'Total Clientes',
            'Clientes Asignados',
            'Clientes Pendientes',
            'Coordinador'
        ];
        fputcsv($output, $headers);
        
        // Datos de las cargas
        foreach ($cargas as $carga) {
            // Calcular estadísticas para cada carga
            $totalClientes = $this->clienteModel->getTotalClientsByCargaIdAndCoordinador($carga['id'], $coordinador_id);
            $clientesAsignados = $this->clienteModel->getTotalClientsAsignadosByCargaIdAndCoordinador($carga['id'], $coordinador_id);
            $clientesPendientes = $totalClientes - $clientesAsignados;
            
            $row = [
                $carga['id'],
                $carga['nombre_cargue'],
                $carga['fecha_cargue'],
                $carga['estado'],
                $totalClientes,
                $clientesAsignados,
                $clientesPendientes,
                'Coordinador ID: ' . $carga['usuario_coordinador_id']
            ];
            fputcsv($output, $row);
        }
        
        fclose($output);
        exit;
    }

    public function resultadosEquipo() {
        $page_title = "Resultados del Equipo";
        $coordinador_id = $_SESSION['user_id'];
        
        // Obtener asesores asignados al coordinador
        $asesores = $this->usuarioModel->getAsesoresByCoordinador($coordinador_id);
        
        // Calcular métricas detalladas para cada asesor
        foreach ($asesores as $key => $asesor) {
            $asesores[$key]['total_clientes'] = $this->clienteModel->getTotalClientesByAsesor($asesor['id']);
            $asesores[$key]['llamadas_realizadas'] = $this->gestionModel->getTotalLlamadasByAsesor($asesor['id']);
            $asesores[$key]['ventas_realizadas'] = $this->gestionModel->getTotalVentasByAsesor($asesor['id']);
            
            // Calcular porcentaje de llamadas
            if ($asesores[$key]['total_clientes'] > 0) {
                $asesores[$key]['porcentaje_llamadas'] = round(($asesores[$key]['llamadas_realizadas'] / $asesores[$key]['total_clientes']) * 100, 1);
            } else {
                $asesores[$key]['porcentaje_llamadas'] = 0;
            }
            
            // Obtener estadísticas por tipo de resultado
            $asesores[$key]['tipificaciones'] = $this->gestionModel->getTipificacionesPorResultado($asesor['id'], 'mes');
            $asesores[$key]['estadisticas_ventas'] = $this->gestionModel->getEstadisticasPorTipoVenta($asesor['id'], 'mes');
            $asesores[$key]['estadisticas_rechazos'] = $this->gestionModel->getEstadisticasPorRechazo($asesor['id'], 'mes');
        }
        
        // Calcular estadísticas generales del equipo
        $total_asesores = count($asesores);
        $total_clientes = array_sum(array_column($asesores, 'total_clientes'));
        $total_llamadas = array_sum(array_column($asesores, 'llamadas_realizadas'));
        $total_ventas = array_sum(array_column($asesores, 'ventas_realizadas'));
        
        // Calcular promedio de cumplimiento del equipo
        $porcentajes_llamadas = array_column($asesores, 'porcentaje_llamadas');
        $promedio_cumplimiento = count($porcentajes_llamadas) > 0 ? round(array_sum($porcentajes_llamadas) / count($porcentajes_llamadas), 1) : 0;
        
        require 'views/coordinador_resultados_equipo.php';
    }


    /**
     * Obtiene los detalles completos de un asesor para mostrar en modal
     * CORREGIDO para usar los nuevos métodos de métricas
     */
    public function getDetallesAsesor() {
        if (!isset($_GET['asesor_id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'ID de asesor no proporcionado']);
            return;
        }

        $asesor_id = $_GET['asesor_id'];
        $coordinador_id = $_SESSION['user_id'];

        // Obtener información básica del asesor
        $asesor = $this->usuarioModel->getAsesoresByCoordinador($coordinador_id);
        $asesor = array_filter($asesor, function($a) use ($asesor_id) {
            return $a['id'] == $asesor_id;
        });
        $asesor = reset($asesor);

        if (!$asesor) {
            http_response_code(403);
            echo json_encode(['error' => 'No tienes permisos para ver este asesor']);
            return;
        }

        // Obtener todos los parámetros de filtro
        $fecha_inicio = $_GET['fecha_inicio'] ?? null;
        $fecha_fin = $_GET['fecha_fin'] ?? null;
        $filtro_gestion = $_GET['gestion'] ?? null;
        $filtro_contacto = $_GET['contacto'] ?? null;
        $filtro_tipificacion = $_GET['tipificacion'] ?? null;
        $filtro_tipificacion_especifica = $_GET['tipificacion_especifica'] ?? null;
        
        // Preparar filtros para el modelo de gestión
        $filtros = [
            'fecha_inicio' => $fecha_inicio,
            'fecha_fin' => $fecha_fin,
            'gestion' => $filtro_gestion,
            'contacto' => $filtro_contacto,
            'tipificacion' => $filtro_tipificacion,
            'tipificacion_especifica' => $filtro_tipificacion_especifica
        ];
        
        // Obtener gestiones del asesor con filtros usando el nuevo método
        $gestiones = $this->gestionModel->getGestionByAsesorAndFechasConFiltros(
            $asesor_id, $fecha_inicio, $fecha_fin, $filtros
        );
        
        // Si no hay gestiones, verificar si hay asignaciones
        if (empty($gestiones)) {
            // Verificar si el asesor tiene asignaciones de clientes
            $asignaciones = $this->clienteModel->getAsignacionesByAsesor($asesor_id);
            if (empty($asignaciones)) {
                $gestiones = [];
            } else {
                // El asesor tiene asignaciones pero no gestiones, mostrar clientes sin gestionar
                $clientes_sin_gestionar = $this->clienteModel->getClientesAsignadosSinGestionar($asesor_id);
                // Convertir a formato de gestiones para mantener consistencia
                $gestiones = array_map(function($cliente) {
                    return [
                        'id' => null,
                        'cliente_nombre' => $cliente['nombre'],
                        'cedula' => $cliente['cedula'],
                        'telefono' => $cliente['telefono'],
                        'celular2' => $cliente['celular2'],
                        'fecha_gestion' => null,
                        'tipo_gestion' => null,
                        'resultado' => null,
                        'comentarios' => null,
                        'estado_asignacion' => $cliente['estado']
                    ];
                }, $clientes_sin_gestionar);
            }
        }

        // Obtener estadísticas del asesor usando el nuevo método
        $estadisticas = $this->gestionModel->getMetricasAsesor($asesor_id, 'total'); // Usar total para obtener todas las gestiones
        
        // Calcular porcentaje de llamadas
        if ($estadisticas['total_clientes'] > 0) {
            $estadisticas['porcentaje_llamadas'] = round(
                ($estadisticas['total_gestiones'] / $estadisticas['total_clientes']) * 100, 1
            );
        } else {
            $estadisticas['porcentaje_llamadas'] = 0;
        }

        // Preparar respuesta
        $response = [
            'asesor' => $asesor,
            'clientes' => $gestiones,
            'estadisticas' => $estadisticas,
            'metricas' => [
                'clientes_filtrados' => count($gestiones),
                'total_gestionados' => $estadisticas['total_gestiones'] ?? 0,
                'total_asignados' => $estadisticas['total_clientes'] ?? 0,
                'porcentaje' => $estadisticas['total_clientes'] > 0 ? 
                    round((count($gestiones) / $estadisticas['total_clientes']) * 100, 1) : 0
            ],
            'filtros' => [
                'gestion' => $filtro_gestion ?? 'todos',
                'tipificacion_especifica' => $filtro_tipificacion_especifica ?? 'todos'
            ]
        ];

        header('Content-Type: application/json');
        echo json_encode($response);
    }
    
    /**
     * Muestra la vista de descargas y reportes del coordinador
     */
    public function descargas() {
        $page_title = "Descargas y Reportes";
        $coordinador_id = $_SESSION['user_id'];
        
        // Obtener asesores para los filtros
        $asesores = $this->usuarioModel->getAsesoresByCoordinador($coordinador_id);
        
        // Calcular estadísticas generales
        $total_asesores = count($asesores);
        $total_clientes = 0;
        $total_gestiones = 0;
        $total_ventas = 0;
        
        foreach ($asesores as $asesor) {
            $total_clientes += $this->clienteModel->getTotalClientesByAsesor($asesor['id']);
            $total_gestiones += $this->gestionModel->getTotalLlamadasByAsesor($asesor['id']);
            $total_ventas += $this->gestionModel->getTotalVentasByAsesor($asesor['id']);
        }
        
        require 'views/coordinador_descargas.php';
    }

    /**
     * Muestra la lista de clientes de una carga específica
     */
    public function verClientes() {
        $page_title = "Clientes de la Carga";
        $coordinador_id = $_SESSION['user_id'];
        $carga_id = $_GET['carga_id'] ?? null;
        
        if (!$carga_id) {
            header('Location: index.php?action=list_cargas');
            exit;
        }
        
        // Verificar que la carga pertenezca al coordinador
        $carga = $this->cargaModel->getCargaByIdAndCoordinador($carga_id, $coordinador_id);
        if (!$carga) {
            header('Location: index.php?action=list_cargas');
            exit;
        }
        
        // Obtener todos los clientes de la carga
        $clientes = $this->clienteModel->getUnassignedClientsByCargaAndCoordinador($carga_id, $coordinador_id);
        $total_clientes = count($clientes);
        
        // Para la vista inicial, mostrar los primeros 200 clientes
        $clientes_vista = array_slice($clientes, 0, 200);
        
        // Obtener asesores para asignación
        $asesores = $this->usuarioModel->getAsesoresByCoordinador($coordinador_id);
        
        require 'views/coordinador_ver_clientes.php';
    }

    /**
     * Busca clientes por término de búsqueda (AJAX)
     */
    public function buscarClientes() {
        // Limpiar cualquier salida previa
        if (ob_get_level()) {
            ob_clean();
        }
        
        // Establecer headers para JSON solo si no se han enviado headers
        if (!headers_sent()) {
            header('Content-Type: application/json');
        }
        
        try {
            $coordinador_id = $_SESSION['user_id'] ?? null;
            $carga_id = $_GET['carga_id'] ?? null;
            $search_term = $_GET['search'] ?? '';
            
            // Log para debugging
            error_log("buscarClientes - Coordinador ID: " . $coordinador_id);
            error_log("buscarClientes - Carga ID: " . $carga_id);
            error_log("buscarClientes - Search term: " . $search_term);
            
            if (!$coordinador_id) {
                echo json_encode(['success' => false, 'error' => 'No hay sesión activa']);
                return;
            }
            
            if (!$carga_id) {
                echo json_encode(['success' => false, 'error' => 'Carga no especificada']);
                return;
            }
            
            // Verificar que la carga pertenezca al coordinador
            $carga = $this->cargaModel->getCargaByIdAndCoordinador($carga_id, $coordinador_id);
            if (!$carga) {
                echo json_encode(['success' => false, 'error' => 'No tienes acceso a esta carga']);
                return;
            }
            
            // Buscar clientes
            $clientes = $this->clienteModel->buscarClientesPorTermino($carga_id, $coordinador_id, $search_term);
            
            // Preparar datos para la respuesta
            $resultados = [];
            foreach ($clientes as $cliente) {
                $resultados[] = [
                    'id' => $cliente['id'],
                    'nombre' => $cliente['nombre'] ?? 'N/A',
                    'cedula' => $cliente['cedula'] ?? 'N/A',
                    'telefono' => $cliente['telefono'] ?? 'N/A',
                    'celular' => $cliente['celular2'] ?? 'N/A',
                    'email' => $cliente['email'] ?? 'N/A',
                    'estado' => isset($cliente['asesor_id']) && $cliente['asesor_id'] ? 'Asignado' : 'Pendiente'
                ];
            }
            
            $response = [
                'success' => true,
                'clientes' => $resultados,
                'total' => count($resultados),
                'termino' => $search_term
            ];
            
            error_log("buscarClientes - Respuesta: " . json_encode($response));
            echo json_encode($response);
            
        } catch (Exception $e) {
            error_log("Error en buscarClientes: " . $e->getMessage());
            echo json_encode(['success' => false, 'error' => 'Error interno del servidor']);
        }
    }

    /**
     * Muestra la vista para asignar clientes de una carga específica
     */
    public function asignarClientesVista() {
        $page_title = "Asignar Clientes";
        $coordinador_id = $_SESSION['user_id'];
        $carga_id = $_GET['carga_id'] ?? null;
        
        if (!$carga_id) {
            header('Location: index.php?action=list_cargas');
            exit;
        }
        
        // Verificar que la carga pertenezca al coordinador
        $carga = $this->cargaModel->getCargaByIdAndCoordinador($carga_id, $coordinador_id);
        if (!$carga) {
            header('Location: index.php?action=list_cargas');
            exit;
        }
        
        // Obtener clientes pendientes de asignación
        $clientes_pendientes = $this->clienteModel->getUnassignedClientsByCargaAndCoordinador($carga_id, $coordinador_id);
        
        // Obtener asesores disponibles
        $asesores = $this->usuarioModel->getAsesoresByCoordinador($coordinador_id);
        
        require 'views/coordinador_asignar_clientes.php';
    }

    /**
     * Muestra la gestión de un asesor específico
     */
    public function verGestionAsesor() {
        $page_title = "Gestión del Asesor";
        $coordinador_id = $_SESSION['user_id'];
        $asesor_id = $_GET['asesor_id'] ?? null;
        
        if (!$asesor_id) {
            header('Location: index.php?action=list_cargas');
            exit;
        }
        
        // Verificar que el asesor esté asignado al coordinador
        $asesor = $this->usuarioModel->getUsuarioById($asesor_id);
        if (!$asesor || !$this->usuarioModel->isAsesorAsignadoACoordinador($asesor_id, $coordinador_id)) {
            header('Location: index.php?action=list_cargas');
            exit;
        }
        
        // Obtener métricas del asesor
        $metricas = $this->gestionModel->getMetricasAsesor($asesor_id, 'mes');
        
        // Obtener clientes asignados al asesor
        $clientes = $this->clienteModel->getAssignedClientsForAsesor($asesor_id);
        
        // Obtener gestiones del asesor
        $gestiones = $this->gestionModel->getUltimasGestiones($asesor_id, 50);
        
        require 'views/coordinador_ver_gestion_asesor.php';
    }

    /**
     * Libera todos los clientes de un asesor específico
     */
    public function liberarTodosClientes() {
        try {
            // Verificar que sea un coordinador
            if ($_SESSION['user_role'] !== 'coordinador') {
                throw new Exception("Acceso denegado.");
            }
            
            $coordinador_id = $_SESSION['user_id'];
            $asesor_id = $_POST['asesor_id'] ?? null;
            
            if (!$asesor_id) {
                throw new Exception("ID de asesor no proporcionado.");
            }
            
            // Verificar que el asesor esté asignado al coordinador
            $asesor = $this->usuarioModel->getUsuarioById($asesor_id);
            if (!$asesor || $asesor['rol'] !== 'asesor') {
                throw new Exception("El asesor especificado no existe o no es válido.");
            }
            
            // Verificar que el asesor esté asignado al coordinador
            if (!$this->usuarioModel->isAsesorAsignadoACoordinador($asesor_id, $coordinador_id)) {
                throw new Exception("El asesor no está asignado a tu coordinación.");
            }
            
            // Obtener todos los clientes del asesor
            $clientes = $this->clienteModel->getClientesByAsesor($asesor_id);
            
            if (empty($clientes)) {
                echo json_encode([
                    'success' => true,
                    'message' => 'El asesor no tiene clientes asignados para liberar.'
                ]);
                return;
            }
            
            // Contador de clientes liberados
            $clientesLiberados = 0;
            $errores = [];
            
            // Liberar cada cliente
            foreach ($clientes as $cliente) {
                try {
                    $resultado = $this->clienteModel->liberarCliente($cliente['id'], $asesor_id);
                    if ($resultado) {
                        $clientesLiberados++;
                    } else {
                        $errores[] = "Error al liberar cliente ID: " . $cliente['id'];
                    }
                } catch (Exception $e) {
                    $errores[] = "Error al liberar cliente ID: " . $cliente['id'] . ": " . $e->getMessage();
                }
            }
            
            // Log de la acción
            error_log("Liberación masiva de clientes - Coordinador ID: {$coordinador_id}, Asesor ID: {$asesor_id}, Clientes liberados: {$clientesLiberados}, Total clientes: " . count($clientes));
            
            if (empty($errores)) {
                echo json_encode([
                    'success' => true,
                    'message' => "Se liberaron exitosamente {$clientesLiberados} clientes del asesor.",
                    'clientes_liberados' => $clientesLiberados,
                    'total_clientes' => count($clientes)
                ]);
            } else {
                echo json_encode([
                    'success' => true,
                    'message' => "Se liberaron {$clientesLiberados} clientes, pero hubo algunos errores.",
                    'clientes_liberados' => $clientesLiberados,
                    'total_clientes' => count($clientes),
                    'errores' => $errores
                ]);
            }
            
        } catch (Exception $e) {
            error_log("Error en liberación masiva de clientes: " . $e->getMessage());
            echo json_encode([
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }
    }
    
    /**
     * Filtra las gestiones según los criterios especificados
     */
    private function filtrarGestiones($gestiones, $filtros) {
        $gestionesFiltradas = $gestiones;
        
        // Filtro de gestión (gestionado, no gestionado)
        if (!empty($filtros['gestion'])) {
            if ($filtros['gestion'] === 'gestionado') {
                $gestionesFiltradas = array_filter($gestionesFiltradas, function($g) {
                    return !empty($g['resultado']);
                });
            } elseif ($filtros['gestion'] === 'no_gestionado') {
                $gestionesFiltradas = array_filter($gestionesFiltradas, function($g) {
                    return empty($g['resultado']);
                });
            }
        }
        
        // Filtro de contacto (contactado, no contactado)
        if (!empty($filtros['contacto'])) {
            if ($filtros['contacto'] === 'contactado') {
                $gestionesFiltradas = array_filter($gestionesFiltradas, function($g) {
                    return !empty($g['resultado']);
                });
            } elseif ($filtros['contacto'] === 'no_contactado') {
                $gestionesFiltradas = array_filter($gestionesFiltradas, function($g) {
                    return empty($g['resultado']);
                });
            }
        }
        
        // Filtro de tipificación específica
        if (!empty($filtros['tipificacion']) && $filtros['tipificacion'] !== 'todos') {
            $gestionesFiltradas = array_filter($gestionesFiltradas, function($g) use ($filtros) {
                return ($g['resultado'] ?? '') === $filtros['tipificacion'];
            });
        }
        
        // Filtro de fechas de creación del cliente
        if (!empty($filtros['fecha_creacion_inicio'])) {
            $gestionesFiltradas = array_filter($gestionesFiltradas, function($g) use ($filtros) {
                return !empty($g['fecha_creacion']) && $g['fecha_creacion'] >= $filtros['fecha_creacion_inicio'];
            });
        }
        
        if (!empty($filtros['fecha_creacion_fin'])) {
            $gestionesFiltradas = array_filter($gestionesFiltradas, function($g) use ($filtros) {
                return !empty($g['fecha_creacion']) && $g['fecha_creacion'] <= $filtros['fecha_creacion_fin'];
            });
        }
        
        return array_values($gestionesFiltradas);
    }
    
    /**
     * Limpia los datos para exportación CSV - Elimina espacios extra y caracteres problemáticos
     */
    private function limpiarDatoCSV($dato) {
        if ($dato === null || $dato === '') {
            return '';
        }
        
        // Convertir a string si no lo es
        $dato = (string) $dato;
        
        // Eliminar espacios al inicio y final
        $dato = trim($dato);
        
        // Eliminar espacios múltiples
        $dato = preg_replace('/\s+/', ' ', $dato);
        
        // Eliminar caracteres problemáticos para Excel
        $dato = str_replace(["\r", "\n", "\t"], ' ', $dato);
        
        // Eliminar espacios extra que puedan quedar
        $dato = preg_replace('/\s+/', ' ', $dato);
        
        return $dato;
    }

    public function crearNuevaBase() {
        $page_title = "Crear Nueva Base de Datos";

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['archivo_excel_nueva'])) {
            $nombreBaseDatos = $_POST['nombre_base_datos'];
            $usuarioCoordinadorId = $_SESSION['user_id'];
            
            // Verificar el tamaño del archivo
            $fileSize = $_FILES['archivo_excel_nueva']['size'];
            $maxFileSize = 100 * 1024 * 1024; // 100MB para archivos CSV grandes
            
            if ($fileSize > $maxFileSize) {
                $_SESSION['error_message'] = "❌ Error en la carga: El archivo es demasiado grande. El tamaño máximo permitido es 100MB.";
                header('Location: index.php?action=gestion_cargas');
                exit;
            }
            
            // Verificar tipo de archivo
            $fileType = strtolower(pathinfo($_FILES['archivo_excel_nueva']['name'], PATHINFO_EXTENSION));
            if ($fileType !== 'csv') {
                $_SESSION['error_message'] = "❌ Error en la carga: Solo se permiten archivos CSV.";
                header('Location: index.php?action=gestion_cargas');
                exit;
            }
            
            // Verificar que el nombre no esté en uso
            $cargaExistente = $this->cargaModel->getCargaByNombre($nombreBaseDatos, $usuarioCoordinadorId);
            if ($cargaExistente) {
                $_SESSION['error_message'] = "❌ Error: Ya existe una base de datos con el nombre '$nombreBaseDatos'.";
                header('Location: index.php?action=gestion_cargas');
                exit;
            }
            
            // Procesar el archivo CSV
            $handle = fopen($_FILES['archivo_excel_nueva']['tmp_name'], 'r');
            if (!$handle) {
                $_SESSION['error_message'] = "❌ Error en la carga: No se pudo abrir el archivo CSV.";
                header('Location: index.php?action=gestion_cargas');
                exit;
            }
            
            // Detectar delimitador automáticamente
            $first_line = fgets($handle);
            rewind($handle);
            
            $delimiters = [',', ';', "\t"];
            $delimiter = ',';
            $max_count = 0;
            
            foreach ($delimiters as $d) {
                $count = substr_count($first_line, $d);
                if ($count > $max_count) {
                    $max_count = $count;
                    $delimiter = $d;
                }
            }
            
            // Leer encabezados con el delimitador detectado
            $headers = fgetcsv($handle, 0, $delimiter);
            if (!$headers) {
                $_SESSION['error_message'] = "❌ Error en la carga: El archivo CSV está vacío o no tiene encabezados válidos.";
                fclose($handle);
                header('Location: index.php?action=gestion_cargas');
                exit;
            }
            
            // Mapear columnas por nombre (insensible a mayúsculas/minúsculas)
            $columnMap = [];
            foreach ($headers as $index => $header) {
                $headerClean = trim(strtolower($header));
                $columnMap[$headerClean] = $index;
            }
            
            // Verificar columnas obligatorias
            $columnasObligatorias = ['nombre', 'cedula', 'telefono'];
            $columnasFaltantes = [];
            
            foreach ($columnasObligatorias as $columna) {
                $encontrada = false;
                foreach ($columnMap as $header => $index) {
                    if (strpos($header, $columna) !== false) {
                        $encontrada = true;
                        break;
                    }
                }
                if (!$encontrada) {
                    $columnasFaltantes[] = $columna;
                }
            }
            
            if (!empty($columnasFaltantes)) {
                $_SESSION['error_message'] = "❌ Error en la carga: El archivo CSV debe contener las columnas obligatorias: Nombre, Cédula y Teléfono.";
                fclose($handle);
                header('Location: index.php?action=gestion_cargas');
                exit;
            }
            
            // Crear nueva base de datos independiente
            $cargaId = $this->cargaModel->crearBaseDatosIndependiente($nombreBaseDatos, $usuarioCoordinadorId);
            if (!$cargaId) {
                $_SESSION['error_message'] = "❌ Error en la carga: No se pudo crear la nueva base de datos.";
                fclose($handle);
                header('Location: index.php?action=gestion_cargas');
                exit;
            }
            
            // Contadores para el resumen
            $clientesNuevos = 0;
            $clientesDuplicados = 0;
            $clientesAgregados = 0;
            $errores = 0;
            
            // Procesar cada fila del CSV
            $rowNumber = 1;
            while (($data = fgetcsv($handle, 0, $delimiter)) !== false) {
                $rowNumber++;
                
                try {
                    // Extraer datos usando el mapeo de columnas
                    $cliente = [];
                    
                    // Buscar nombre
                    foreach ($columnMap as $header => $index) {
                        if (strpos($header, 'nombre') !== false && isset($data[$index])) {
                            $cliente['nombre'] = trim($data[$index]);
                            break;
                        }
                    }
                    
                    // Buscar cédula
                    foreach ($columnMap as $header => $index) {
                        if ((strpos($header, 'cedula') !== false || strpos($header, 'dni') !== false) && isset($data[$index])) {
                            $cliente['cedula'] = trim($data[$index]);
                            break;
                        }
                    }
                    
                    // Buscar teléfono
                    foreach ($columnMap as $header => $index) {
                        if (strpos($header, 'telefono') !== false && isset($data[$index])) {
                            $cliente['telefono'] = trim($data[$index]);
                            break;
                        }
                    }
                    
                    // Buscar celular2 (opcional)
                    foreach ($columnMap as $header => $index) {
                        if (strpos($header, 'celular') !== false && isset($data[$index])) {
                            $cliente['celular2'] = trim($data[$index]);
                            break;
                        }
                    }
                    
                    // Buscar email (opcional)
                    foreach ($columnMap as $header => $index) {
                        if (strpos($header, 'email') !== false && isset($data[$index])) {
                            $cliente['email'] = trim($data[$index]);
                            break;
                        }
                    }
                    
                    // Buscar dirección (opcional)
                    foreach ($columnMap as $header => $index) {
                        if (strpos($header, 'direccion') !== false && isset($data[$index])) {
                            $cliente['direccion'] = trim($data[$index]);
                            break;
                        }
                    }
                    
                    // Buscar ciudad (opcional)
                    foreach ($columnMap as $header => $index) {
                        if (strpos($header, 'ciudad') !== false && isset($data[$index])) {
                            $cliente['ciudad'] = trim($data[$index]);
                            break;
                        }
                    }
                    
                    // Validar datos obligatorios
                    if (empty($cliente['nombre']) || empty($cliente['cedula']) || empty($cliente['telefono'])) {
                        $errores++;
                        continue;
                    }
                    
                    // Verificar si el cliente ya existe (por cédula)
                    $clienteExistente = $this->clienteModel->getClienteByCedula($cliente['cedula']);
                    
                    if ($clienteExistente) {
                        // Cliente duplicado - agregar a la nueva base de datos
                        $this->clienteModel->agregarClienteACarga($cargaId, $clienteExistente['id']);
                        $clientesDuplicados++;
                    } else {
                        // Cliente nuevo - crear y agregar a la nueva base de datos
                        $nuevoClienteId = $this->clienteModel->crearCliente([
                            'nombre' => $cliente['nombre'],
                            'cedula' => $cliente['cedula'],
                            'telefono' => $cliente['telefono'],
                            'celular2' => $cliente['celular2'] ?? '',
                            'email' => $cliente['email'] ?? '',
                            'direccion' => $cliente['direccion'] ?? '',
                            'ciudad' => $cliente['ciudad'] ?? ''
                        ]);
                        
                        if ($nuevoClienteId) {
                            $this->clienteModel->agregarClienteACarga($cargaId, $nuevoClienteId);
                            $clientesNuevos++;
                        }
                    }
                    
                    $clientesAgregados++;
                    
                } catch (Exception $e) {
                    $errores++;
                    error_log("Error procesando fila $rowNumber: " . $e->getMessage());
                }
            }
            
            fclose($handle);
            
            // Mensaje de éxito
            $mensaje = "✅ Base de datos '$nombreBaseDatos' creada exitosamente!<br>";
            $mensaje .= "📊 <strong>Resumen:</strong><br>";
            $mensaje .= "• Clientes nuevos: $clientesNuevos<br>";
            $mensaje .= "• Clientes duplicados: $clientesDuplicados<br>";
            $mensaje .= "• Total procesados: $clientesAgregados<br>";
            if ($errores > 0) {
                $mensaje .= "• Errores: $errores<br>";
            }
            
            $_SESSION['success_message'] = $mensaje;
            header('Location: index.php?action=list_cargas');
            exit;
        }
        
        // Si no es POST, redirigir a la gestión integrada
        header('Location: index.php?action=gestion_cargas');
        exit;
    }

    public function getAsesoresDisponibles() {
        $cargaId = $_GET['carga_id'] ?? 0;
        $coordinadorId = $_SESSION['user_id'];
        
        $asesores = $this->cargaModel->getAsesoresDisponibles($coordinadorId);
        
        header('Content-Type: application/json');
        echo json_encode($asesores);
        exit;
    }

    public function getAsesoresAsignados() {
        $cargaId = $_GET['carga_id'] ?? 0;
        $coordinadorId = $_SESSION['user_id'];
        
        // Verificar que la carga pertenece al coordinador
        $carga = $this->cargaModel->getCargaByIdAndCoordinador($cargaId, $coordinadorId);
        if (!$carga) {
            header('Content-Type: application/json');
            echo json_encode([]);
            exit;
        }
        
        $estadisticas = $this->cargaModel->getEstadisticasBaseDatos($cargaId);
        
        header('Content-Type: application/json');
        echo json_encode($estadisticas['asesores_asignados']);
        exit;
    }

    public function asignarAsesorBase() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $cargaId = $_POST['carga_id'] ?? 0;
            $asesorId = $_POST['asesor_id'] ?? 0;
            $coordinadorId = $_SESSION['user_id'];
            
            // Verificar que la carga pertenece al coordinador
            $carga = $this->cargaModel->getCargaByIdAndCoordinador($cargaId, $coordinadorId);
            if (!$carga) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Base de datos no encontrada']);
                exit;
            }
            
            // Verificar que el asesor está asignado al coordinador
            $asesores = $this->cargaModel->getAsesoresDisponibles($coordinadorId);
            $asesorValido = false;
            foreach ($asesores as $asesor) {
                if ($asesor['id'] == $asesorId) {
                    $asesorValido = true;
                    break;
                }
            }
            
            if (!$asesorValido) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Asesor no válido']);
                exit;
            }
            
            $asignacionesCreadas = $this->cargaModel->asignarAsesorABaseDatos($cargaId, $asesorId);
            
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true, 
                'asignaciones_creadas' => $asignacionesCreadas,
                'message' => "Se asignaron $asignacionesCreadas clientes al asesor"
            ]);
            exit;
        }
    }

    public function liberarAsesorBase() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
     
            $cargaId = $_POST['carga_id'] ?? 0;
            $asesorId = $_POST['asesor_id'] ?? 0;
            $coordinadorId = $_SESSION['user_id'];
            
            // Verificar que la carga pertenece al coordinador
            $carga = $this->cargaModel->getCargaByIdAndCoordinador($cargaId, $coordinadorId);
            if (!$carga) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Base de datos no encontrada']);
                exit;
            }
            
            $asignacionesEliminadas = $this->cargaModel->liberarAsesorDeBaseDatos($cargaId, $asesorId);
            
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true, 
                'asignaciones_eliminadas' => $asignacionesEliminadas,
                'message' => "Se liberaron $asignacionesEliminadas asignaciones del asesor"
            ]);
            exit;
        }
    }

    public function eliminarBaseDatos() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $cargaId = $_POST['carga_id'] ?? 0;
            $coordinadorId = $_SESSION['user_id'];
            
            // Verificar que la carga pertenece al coordinador
            $carga = $this->cargaModel->getCargaByIdAndCoordinador($cargaId, $coordinadorId);
            if (!$carga) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Base de datos no encontrada']);
                exit;
            }
            
            // Solo permitir eliminar bases de datos independientes
            if (isset($carga['tipo_base_datos']) && $carga['tipo_base_datos'] !== 'independiente') {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'No se puede eliminar la base consolidada']);
                exit;
            }
            
            try {
                // Eliminar asignaciones primero
                $this->cargaModel->liberarAsesorDeBaseDatos($cargaId, null);
                
                // Eliminar clientes de la carga
                $stmt = $this->pdo->prepare("DELETE FROM clientes WHERE carga_excel_id = ?");
                $stmt->execute([$cargaId]);
                
                // Eliminar la carga
                $stmt = $this->pdo->prepare("DELETE FROM cargas_excel WHERE id = ?");
                $stmt->execute([$cargaId]);
                
                header('Content-Type: application/json');
                echo json_encode(['success' => true, 'message' => 'Base de datos eliminada exitosamente']);
                exit;
                
            } catch (Exception $e) {
                error_log("Error eliminando base de datos: " . $e->getMessage());
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Error al eliminar la base de datos']);
                exit;
            }
        }
    }
}
?>