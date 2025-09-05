<?php
// Archivo: views/coordinador_reportes_exportacion.php
// Vista de reportes y exportación CSV para coordinadores
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes y Exportación CSV - Coordinador</title>
    <?php require_once 'shared_styles.php'; ?>
    <style>
        /* Contenedor principal centralizado */
        .main-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
            background: #f8fafc;
            min-height: 100vh;
        }
        
        /* Header principal */
        .page-header {
            text-align: center;
            margin-bottom: 30px;
            background: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 2px 20px rgba(0,0,0,0.08);
            border: 1px solid #e2e8f0;
        }
        
        .page-header h1 {
            color: #1f2937;
            font-size: 2.2rem;
            margin-bottom: 10px;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .page-header p {
            color: #6b7280;
            font-size: 1.1rem;
            margin: 0;
        }
        
        /* Estilos para las tarjetas */
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
            border: 1px solid #e2e8f0;
            margin-bottom: 20px;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }
        
        .card-header {
            padding: 20px 25px;
            border-bottom: 1px solid #e2e8f0;
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .card-body {
            padding: 25px;
        }
        
        /* Estilos para formularios */
        .form-label {
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
        }
        
        .form-control, .form-select {
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            outline: none;
        }
        
        /* Botones */
        .btn {
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }
        
        .btn-success {
            background: #10b981;
            color: white;
        }
        
        .btn-success:hover {
            background: #059669;
            transform: translateY(-1px);
        }
        
        .btn-info {
            background: #06b6d4;
            color: white;
        }
        
        .btn-info:hover {
            background: #0891b2;
            transform: translateY(-1px);
        }
        
        .btn-warning {
            background: #f59e0b;
            color: white;
        }
        
        .btn-warning:hover {
            background: #d97706;
            transform: translateY(-1px);
        }
        
        .btn-block {
            width: 100%;
        }
        
        /* Alertas */
        .alert {
            padding: 16px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid transparent;
        }
        
        .alert-success {
            background: #d1fae5;
            border-color: #a7f3d0;
            color: #065f46;
        }
        
        .alert-danger {
            background: #fee2e2;
            border-color: #fecaca;
            color: #991b1b;
        }
        
        .alert-info {
            background: #dbeafe;
            border-color: #bfdbfe;
            color: #1e40af;
        }
        
        /* Grid responsivo */
        .row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -15px;
        }
        
        .col-12, .col-md-3, .col-md-4, .col-md-6, .col-md-9, .col-lg-6 {
            padding: 0 15px;
            margin-bottom: 20px;
        }
        
        .col-12 { flex: 0 0 100%; }
        .col-md-3 { flex: 0 0 25%; }
        .col-md-4 { flex: 0 0 33.333333%; }
        .col-md-6 { flex: 0 0 50%; }
        .col-md-9 { flex: 0 0 75%; }
        .col-lg-6 { flex: 0 0 50%; }
        
        /* Responsive */
        @media (max-width: 768px) {
            .col-md-3, .col-md-4, .col-md-6, .col-md-9, .col-lg-6 {
                flex: 0 0 100%;
            }
            
            .main-container {
                padding: 15px;
            }
            
            .page-header {
                padding: 20px;
            }
            
            .page-header h1 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <?php 
    require_once 'shared_navbar.php';
    echo getNavbar('Reportes CSV', $_SESSION['user_role'] ?? '');
    ?>
    
    <div class="main-container">
        <!-- Header de la página -->
        <div class="page-header">
            <h1>📊 Reportes y Exportación CSV</h1>
            <p>Genera y descarga reportes detallados de gestión en formato CSV</p>
        </div>
        
        <!-- Mensajes de éxito/error -->
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['success_message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['error_message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['error_message']); ?>
        <?php endif; ?>

        <div class="row">
            <!-- Exportar Gestión de Asesor Específico -->
            <div class="col-lg-6 col-md-12">
                <div class="card">
                    <div class="card-header" style="background: #3b82f6; color: white;">
                        <i class="fas fa-user-tie"></i> Exportar Gestión de Asesor
                    </div>
                    <div class="card-body">
                        <form action="index.php" method="GET" id="formExportarAsesor">
                            <input type="hidden" name="action" value="exportar_gestion_asesor">
                            
                            <div class="mb-3">
                                <label for="asesor_id" class="form-label">Seleccionar Asesor:</label>
                                <select class="form-select" name="asesor_id" id="asesor_id" required>
                                    <option value="">-- Seleccionar Asesor --</option>
                                    <?php foreach ($asesores as $asesor): ?>
                                        <option value="<?php echo $asesor['id']; ?>">
                                            <?php echo htmlspecialchars($asesor['nombre_completo'] ?? ''); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <!-- Filtros de Gestión -->
                            <div class="mb-3">
                                <label for="gestion" class="form-label">Estado de Gestión:</label>
                                <select class="form-select" name="gestion" id="gestion">
                                    <option value="">Todos</option>
                                    <option value="gestionado">✅ Gestionado</option>
                                    <option value="no_gestionado">❌ No Gestionado</option>
                                </select>
                            </div>
                            
                            <!-- Filtros de Contacto -->
                            <div class="mb-3">
                                <label for="contacto" class="form-label">Estado de Contacto:</label>
                                <select class="form-select" name="contacto" id="contacto" onchange="cambiarTipificacion()">
                                    <option value="">Todos</option>
                                    <option value="contactado">✅ Contactado</option>
                                    <option value="no_contactado">❌ No Contactado</option>
                                </select>
                            </div>
                            
                            <!-- Sub-tipificaciones dinámicas -->
                            <div class="mb-3" id="tipificacionGroup" style="display: none;">
                                <label for="tipificacion" class="form-label">Resultado del Contacto:</label>
                                <select class="form-select" name="tipificacion" id="tipificacion">
                                    <option value="">Todos los resultados</option>
                                </select>
                            </div>
                            
                            <!-- Filtros de Fechas -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="fecha_inicio" class="form-label">Fecha Inicio:</label>
                                        <input type="date" class="form-control" name="fecha_inicio" id="fecha_inicio" 
                                               value="<?php echo date('Y-m-01'); ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="fecha_fin" class="form-label">Fecha Fin:</label>
                                        <input type="date" class="form-control" name="fecha_fin" id="fecha_fin" 
                                               value="<?php echo date('Y-m-t'); ?>">
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Períodos Rápidos -->
                            <div class="mb-3">
                                <label for="periodo_rapido" class="form-label">Período Rápido:</label>
                                <select class="form-select" name="periodo_rapido" id="periodo_rapido" onchange="aplicarPeriodoRapido()">
                                    <option value="">Seleccionar período</option>
                                    <option value="hoy">Hoy</option>
                                    <option value="ayer">Ayer</option>
                                    <option value="semana">Esta semana</option>
                                    <option value="mes">Este mes</option>
                                    <option value="trimestre">Este trimestre</option>
                                    <option value="año">Este año</option>
                                </select>
                            </div>
                            
                            <button type="submit" class="btn btn-success btn-block">
                                <i class="fas fa-download"></i> Exportar CSV con Filtros
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Exportar Gestión de Todos los Asesores -->
            <div class="col-lg-6 col-md-12">
                <div class="card">
                    <div class="card-header" style="background: #06b6d4; color: white;">
                        <i class="fas fa-users"></i> Exportar Gestión de Todos los Asesores
                    </div>
                    <div class="card-body">
                        <form action="index.php" method="GET" id="formExportarTodos">
                            <input type="hidden" name="action" value="exportar_gestion_todos_asesores">
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="fecha_inicio_todos" class="form-label">Fecha Inicio:</label>
                                        <input type="date" class="form-control" name="fecha_inicio" id="fecha_inicio_todos" 
                                               value="<?php echo date('Y-m-01'); ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="fecha_fin_todos" class="form-label">Fecha Fin:</label>
                                        <input type="date" class="form-control" name="fecha_fin" id="fecha_fin_todos" 
                                               value="<?php echo date('Y-m-t'); ?>">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i>
                                <strong>Nota:</strong> Este reporte incluirá dos hojas:
                                <ul class="mb-0 mt-2">
                                    <li><strong>Resumen por Asesor:</strong> Métricas generales de cada asesor</li>
                                    <li><strong>Detalle de Gestiones:</strong> Todas las gestiones individuales</li>
                                </ul>
                            </div>
                            
                            <button type="submit" class="btn btn-info btn-block">
                                <i class="fas fa-download"></i> Exportar Reporte Completo
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reporte Personalizado con Filtros Avanzados -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header" style="background: #f59e0b; color: white;">
                        <i class="fas fa-filter"></i> Reporte Personalizado con Filtros Avanzados
                    </div>
                    <div class="card-body">
                        <form action="index.php" method="GET" id="formReportePersonalizado">
                            <input type="hidden" name="action" value="exportar_reporte_personalizado">
                            
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="fecha_inicio_personalizado" class="form-label">Fecha Inicio:</label>
                                        <input type="date" class="form-control" name="fecha_inicio" id="fecha_inicio_personalizado" 
                                               value="<?php echo date('Y-m-01'); ?>">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="fecha_fin_personalizado" class="form-label">Fecha Fin:</label>
                                        <input type="date" class="form-control" name="fecha_fin" id="fecha_fin_personalizado" 
                                               value="<?php echo date('Y-m-t'); ?>">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="asesor_id_personalizado" class="form-label">Asesor (Opcional):</label>
                                        <select class="form-select" name="asesor_id" id="asesor_id_personalizado">
                                            <option value="">-- Todos los Asesores --</option>
                                            <?php foreach ($asesores as $asesor): ?>
                                                <option value="<?php echo $asesor['id']; ?>">
                                                    <?php echo htmlspecialchars($asesor['nombre_completo'] ?? ''); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="resultado_personalizado" class="form-label">Resultado (Opcional):</label>
                                        <select class="form-select" name="resultado" id="resultado_personalizado">
                                            <option value="">-- Todos los Resultados --</option>
                                            <option value="No Contesta">No Contesta</option>
                                            <option value="No Interesado">No Interesado</option>
                                            <option value="Interesado">Interesado</option>
                                            <option value="Agenda Visita">Agenda Visita</option>
                                            <option value="Vendido">Vendido</option>
                                            <option value="Rechaza">Rechaza</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="tipo_gestion_personalizado" class="form-label">Tipo Gestión (Opcional):</label>
                                        <select class="form-select" name="tipo_gestion" id="tipo_gestion_personalizado">
                                            <option value="">-- Todos los Tipos --</option>
                                            <option value="Llamada">Llamada</option>
                                            <option value="WhatsApp">WhatsApp</option>
                                            <option value="Email">Email</option>
                                            <option value="Visita">Visita</option>
                                            <option value="Seguimiento">Seguimiento</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-9">
                                    <div class="mb-3">
                                        <label class="form-label">&nbsp;</label>
                                        <button type="submit" class="btn btn-warning btn-lg btn-block">
                                            <i class="fas fa-magic"></i> Generar Reporte Personalizado
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Exportaciones Adicionales -->
        <div class="row">
            <div class="col-lg-6 col-md-12">
                <div class="card">
                    <div class="card-header" style="background: #8b5cf6; color: white;">
                        <i class="fas fa-users"></i> Exportar Lista de Clientes
                    </div>
                    <div class="card-body">
                        <form action="index.php" method="GET" id="formExportarClientes">
                            <input type="hidden" name="action" value="exportar_clientes">
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="fecha_inicio_clientes" class="form-label">Fecha Inicio:</label>
                                        <input type="date" class="form-control" name="fecha_inicio" id="fecha_inicio_clientes" 
                                               value="<?php echo date('Y-m-01'); ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="fecha_fin_clientes" class="form-label">Fecha Fin:</label>
                                        <input type="date" class="form-control" name="fecha_fin" id="fecha_fin_clientes" 
                                               value="<?php echo date('Y-m-t'); ?>">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="estado_cliente" class="form-label">Estado del Cliente:</label>
                                <select class="form-select" name="estado_cliente" id="estado_cliente">
                                    <option value="">-- Todos los Estados --</option>
                                    <option value="Nuevo">Nuevo</option>
                                    <option value="En Proceso">En Proceso</option>
                                    <option value="Contactado">Contactado</option>
                                    <option value="Vendido">Vendido</option>
                                    <option value="No Interesado">No Interesado</option>
                                </select>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-block">
                                <i class="fas fa-download"></i> Exportar Clientes CSV
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 col-md-12">
                <div class="card">
                    <div class="card-header" style="background: #10b981; color: white;">
                        <i class="fas fa-file-excel"></i> Exportar Cargas de Excel
                    </div>
                    <div class="card-body">
                        <form action="index.php" method="GET" id="formExportarCargas">
                            <input type="hidden" name="action" value="exportar_cargas">
                            
                            <div class="mb-3">
                                <label for="estado_carga" class="form-label">Estado de la Carga:</label>
                                <select class="form-select" name="estado_carga" id="estado_carga">
                                    <option value="">-- Todos los Estados --</option>
                                    <option value="Activa">Activa</option>
                                    <option value="Inactiva">Inactiva</option>
                                    <option value="Completada">Completada</option>
                                </select>
                            </div>
                            
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i>
                                <strong>Nota:</strong> Este reporte incluirá:
                                <ul class="mb-0 mt-2">
                                    <li>Información de todas las cargas</li>
                                    <li>Estadísticas de clientes por carga</li>
                                    <li>Estado de asignación de asesores</li>
                                </ul>
                            </div>
                            
                            <button type="submit" class="btn btn-success btn-block">
                                <i class="fas fa-download"></i> Exportar Cargas CSV
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Información de los Reportes -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header" style="background: #6b7280; color: white;">
                        <i class="fas fa-info-circle"></i> Información de los Reportes
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <h6 class="text-primary"><i class="fas fa-user-tie"></i> Reporte de Asesor Individual</h6>
                                <ul class="small">
                                    <li>Gestión completa del asesor seleccionado</li>
                                    <li>Filtros por fechas personalizables</li>
                                    <li>Resumen estadístico incluido</li>
                                    <li>Colores por tipo de resultado</li>
                                </ul>
                            </div>
                            <div class="col-md-3">
                                <h6 class="text-info"><i class="fas fa-users"></i> Reporte de Todos los Asesores</h6>
                                <ul class="small">
                                    <li>Vista general de todos los asesores</li>
                                    <li>Dos hojas: Resumen y Detalle</li>
                                    <li>Métricas comparativas</li>
                                    <li>Análisis de rendimiento</li>
                                </ul>
                            </div>
                            <div class="col-md-3">
                                <h6 class="text-warning"><i class="fas fa-filter"></i> Reporte Personalizado</h6>
                                <ul class="small">
                                    <li>Filtros avanzados múltiples</li>
                                    <li>Análisis específico por criterios</li>
                                    <li>Flexibilidad total en la consulta</li>
                                    <li>Exportación con filtros aplicados</li>
                                </ul>
                            </div>
                            <div class="col-md-3">
                                <h6 class="text-success"><i class="fas fa-plus"></i> Nuevas Exportaciones</h6>
                                <ul class="small">
                                    <li>Lista completa de clientes</li>
                                    <li>Información de cargas de Excel</li>
                                    <li>Filtros por estado y fechas</li>
                                    <li>Datos estructurados y organizados</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Validación de fechas
        function validarFechas(fechaInicio, fechaFin) {
            if (fechaInicio && fechaFin && fechaInicio > fechaFin) {
                alert('La fecha de inicio no puede ser mayor a la fecha de fin');
                return false;
            }
            return true;
        }
        
        // Formulario de exportar asesor
        document.getElementById('formExportarAsesor').addEventListener('submit', function(e) {
            const fechaInicio = document.getElementById('fecha_inicio').value;
            const fechaFin = document.getElementById('fecha_fin').value;
            
            if (!validarFechas(fechaInicio, fechaFin)) {
                e.preventDefault();
            }
        });
        
        // Formulario de exportar todos
        document.getElementById('formExportarTodos').addEventListener('submit', function(e) {
            const fechaInicio = document.getElementById('fecha_inicio_todos').value;
            const fechaFin = document.getElementById('fecha_fin_todos').value;
            
            if (!validarFechas(fechaInicio, fechaFin)) {
                e.preventDefault();
            }
        });
        
        // Formulario de reporte personalizado
        document.getElementById('formReportePersonalizado').addEventListener('submit', function(e) {
            const fechaInicio = document.getElementById('fecha_inicio_personalizado').value;
            const fechaFin = document.getElementById('fecha_fin_personalizado').value;
            
            if (!validarFechas(fechaInicio, fechaFin)) {
                e.preventDefault();
            }
        });
        
        // Formulario de exportar clientes
        document.getElementById('formExportarClientes').addEventListener('submit', function(e) {
            const fechaInicio = document.getElementById('fecha_inicio_clientes').value;
            const fechaFin = document.getElementById('fecha_fin_clientes').value;
            
            if (!validarFechas(fechaInicio, fechaFin)) {
                e.preventDefault();
            }
        });
        
        // Formulario de exportar cargas
        document.getElementById('formExportarCargas').addEventListener('submit', function(e) {
            // No necesita validación de fechas
        });
    });
    
    // Función para cambiar tipificaciones según el estado de contacto
    function cambiarTipificacion() {
        const filtroContacto = document.getElementById('contacto').value;
        const tipificacionGroup = document.getElementById('tipificacionGroup');
        const tipificacion = document.getElementById('tipificacion');
        
        // Limpiar opciones anteriores
        tipificacion.innerHTML = '<option value="">Todos los resultados</option>';
        
        if (filtroContacto === 'contactado') {
            // Opciones para contactados
            const opcionesContactado = [
                'Interesado',
                'No Interesado',
                'Agendado',
                'Información Enviada',
                'Venta Exitosa',
                'Venta en Frío',
                'Venta con Seguimiento',
                'Venta Cruzada',
                'Rechazo por Precio',
                'Rechazo por Competencia',
                'No Califica',
                'Necesita Pensarlo',
                'Agenda Llamada de Seguimiento'
            ];
            
            opcionesContactado.forEach(opcion => {
                const option = document.createElement('option');
                option.value = opcion;
                option.textContent = opcion;
                tipificacion.appendChild(option);
            });
            
            tipificacionGroup.style.display = 'block';
            
        } else if (filtroContacto === 'no_contactado') {
            // Opciones para no contactados
            const opcionesNoContactado = [
                'No Contesta',
                'Número Equivocado',
                'Buzón de Voz',
                'Número Fuera de Servicio',
                'Cliente Ocupado'
            ];
            
            opcionesNoContactado.forEach(opcion => {
                const option = document.createElement('option');
                option.value = opcion;
                option.textContent = opcion;
                tipificacion.appendChild(option);
            });
            
            tipificacionGroup.style.display = 'block';
            
        } else {
            // Ocultar sub-tipificaciones si no hay filtro específico
            tipificacionGroup.style.display = 'none';
        }
    }
    
    // Función para aplicar períodos rápidos
    function aplicarPeriodoRapido() {
        const periodo = document.getElementById('periodo_rapido').value;
        if (!periodo) return;
        
        const hoy = new Date();
        let fechaInicio = new Date();
        let fechaFin = new Date();
        
        switch (periodo) {
            case 'hoy':
                fechaInicio = new Date(hoy.getFullYear(), hoy.getMonth(), hoy.getDate());
                fechaFin = new Date(hoy.getFullYear(), hoy.getMonth(), hoy.getDate());
                break;
            case 'ayer':
                fechaInicio = new Date(hoy.getFullYear(), hoy.getMonth(), hoy.getDate() - 1);
                fechaFin = new Date(hoy.getFullYear(), hoy.getMonth(), hoy.getDate() - 1);
                break;
            case 'semana':
                const inicioSemana = hoy.getDate() - hoy.getDay();
                fechaInicio = new Date(hoy.getFullYear(), hoy.getMonth(), inicioSemana);
                fechaFin = new Date(hoy.getFullYear(), hoy.getMonth(), inicioSemana + 6);
                break;
            case 'mes':
                fechaInicio = new Date(hoy.getFullYear(), hoy.getMonth(), 1);
                fechaFin = new Date(hoy.getFullYear(), hoy.getMonth() + 1, 0);
                break;
            case 'trimestre':
                const trimestre = Math.floor(hoy.getMonth() / 3);
                fechaInicio = new Date(hoy.getFullYear(), trimestre * 3, 1);
                fechaFin = new Date(hoy.getFullYear(), (trimestre + 1) * 3, 0);
                break;
            case 'año':
                fechaInicio = new Date(hoy.getFullYear(), 0, 1);
                fechaFin = new Date(hoy.getFullYear(), 11, 31);
                break;
        }
        
        document.getElementById('fecha_inicio').value = fechaInicio.toISOString().split('T')[0];
        document.getElementById('fecha_fin').value = fechaFin.toISOString().split('T')[0];
    }
    </script>

    <?php require_once 'shared_footer.php'; ?>
</body>
</html>
