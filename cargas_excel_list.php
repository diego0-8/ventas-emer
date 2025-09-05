<?php
// Archivo: views/cargas_excel_list.php
// Vista para listar las cargas de Excel del coordinador.
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <?php include 'views/shared_styles.php'; ?>
</head>
<body>
    <?php 
    include 'views/shared_navbar.php';
    echo getNavbar('Gestión', $_SESSION['user_role'] ?? ''); 
    ?>
    
    <div class="container">
        <div class="page-header">
            <h1>Base de Datos Consolidada</h1>
            <p class="page-description">Todos los archivos CSV se consolidan en una sola base de datos para facilitar la gestión</p>
        </div>

        <?php if (!empty($_SESSION['success_message'])): ?>
            <div class="alert alert-success">
                <?php echo $_SESSION['success_message']; ?>
            </div>
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['info_message'])): ?>
            <div class="alert alert-info">
                <?php echo $_SESSION['info_message']; ?>
            </div>
            <?php unset($_SESSION['info_message']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['warning_message'])): ?>
            <div class="alert alert-warning">
                <?php echo $_SESSION['warning_message']; ?>
            </div>
            <?php unset($_SESSION['warning_message']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['error_message'])): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($_SESSION['error_message'] ?? ''); ?>
            </div>
            <?php unset($_SESSION['error_message']); ?>
        <?php endif; ?>

        <div class="actions-bar">
            <a href="index.php?action=subir_excel" class="btn btn-primary">
                <i class="fas fa-upload"></i> Agregar Archivo CSV
            </a>
            <a href="index.php?action=tareas_coordinador" class="btn btn-outline-primary">
                <i class="fas fa-tasks"></i> Gestionar Tareas
            </a>
        </div>

        <?php if (empty($cargas)): ?>
            <div class="empty-state">
                <i class="fas fa-database"></i>
                <h3>Base de Datos Consolidada Vacía</h3>
                <p>Comienza subiendo tu primer archivo CSV para crear la base de datos consolidada</p>
                <a href="index.php?action=subir_excel" class="btn btn-primary">
                    <i class="fas fa-upload"></i> Subir Primer CSV
                </a>
            </div>
        <?php else: ?>
            <div class="cargas-grid">
                <?php foreach ($cargas as $carga): ?>
                    <div class="card carga-card">
                        <div class="card-header">
                            <div class="header-content">
                                <h3><?php echo htmlspecialchars($carga['nombre_cargue'] ?? ''); ?></h3>
                                <div class="carga-meta">
                                    <span class="badge badge-info">
                                        <i class="fas fa-calendar"></i> 
                                        <?php echo date('d/m/Y', strtotime($carga['fecha_cargue'])); ?>
                                    </span>
                                    <span class="badge badge-secondary">
                                        <i class="fas fa-clock"></i> 
                                        <?php echo date('H:i', strtotime($carga['fecha_cargue'])); ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="carga-info">
                                <div class="info-item">
                                    <div class="info-icon">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div class="info-content">
                                        <span class="info-label">Coordinador</span>
                                        <span class="info-value"><?php echo htmlspecialchars($carga['coordinador_nombre'] ?? ''); ?></span>
                                    </div>
                                </div>
                                
                                <div class="info-item">
                                    <div class="info-icon">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <div class="info-content">
                                        <span class="info-label">Total Clientes</span>
                                        <span class="info-value">
                                            <?php 
                                            // Aquí podrías obtener el total real de clientes de la base de datos
                                            echo '<span class="loading">Calculando...</span>';
                                            ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="info-item">
                                    <div class="info-icon">
                                        <i class="fas fa-user-check"></i>
                                    </div>
                                    <div class="info-content">
                                        <span class="info-label">Asignados</span>
                                        <span class="info-value">
                                            <?php 
                                            // Aquí podrías obtener el total de clientes asignados
                                            echo '<span class="loading">Calculando...</span>';
                                            ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="info-item">
                                    <div class="info-icon">
                                        <i class="fas fa-user-clock"></i>
                                    </div>
                                    <div class="info-content">
                                        <span class="info-label">Pendientes</span>
                                        <span class="info-value">
                                            <?php 
                                            // Aquí podrías obtener el total de clientes pendientes
                                            echo '<span class="loading">Calculando...</span>';
                                            ?>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="carga-actions">
                                <div class="action-group">
                                    <a href="index.php?action=ver_clientes&carga_id=<?php echo $carga['id']; ?>" 
                                       class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-eye"></i> Ver Clientes
                                    </a>
                                    <a href="index.php?action=ver_actividades&carga_id=<?php echo $carga['id']; ?>" 
                                       class="btn btn-outline-info btn-sm">
                                        <i class="fas fa-chart-line"></i> Actividades
                                    </a>
                                </div>
                                
                                <div class="action-group">
                                    <a href="index.php?action=tareas_coordinador" 
                                       class="btn btn-outline-success btn-sm">
                                        <i class="fas fa-tasks"></i> Asignar
                                    </a>
                                    <button type="button" class="btn btn-outline-warning btn-sm" 
                                            onclick="exportarCarga(<?php echo $carga['id']; ?>)">
                                        <i class="fas fa-download"></i> Exportar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="cargas-summary">
                <div class="summary-card">
                    <div class="summary-item">
                        <i class="fas fa-file-excel"></i>
                        <div class="summary-content">
                            <span class="summary-number"><?php echo count($cargas); ?></span>
                            <span class="summary-label">Total Cargas</span>
                        </div>
                    </div>
                    
                    <div class="summary-item">
                        <i class="fas fa-calendar-alt"></i>
                        <div class="summary-content">
                            <span class="summary-number">
                                <?php 
                                $ultimaCarga = reset($cargas);
                                echo $ultimaCarga ? date('d/m', strtotime($ultimaCarga['fecha_cargue'])) : 'N/A';
                                ?>
                            </span>
                            <span class="summary-label">Última Carga</span>
                        </div>
                    </div>
                    
                    <div class="summary-item">
                        <i class="fas fa-clock"></i>
                        <div class="summary-content">
                            <span class="summary-number">
                                <?php 
                                $cargasHoy = 0;
                                $hoy = date('Y-m-d');
                                foreach ($cargas as $carga) {
                                    if (date('Y-m-d', strtotime($carga['fecha_cargue'])) === $hoy) {
                                        $cargasHoy++;
                                    }
                                }
                                echo $cargasHoy;
                                ?>
                            </span>
                            <span class="summary-label">Cargas Hoy</span>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function exportarCarga(cargaId) {
            if (confirm('¿Deseas exportar los datos de esta carga?')) {
                // Aquí implementarías la lógica de exportación
                alert('Función de exportación en desarrollo');
            }
        }

        // Función para cargar estadísticas en tiempo real
        function cargarEstadisticas() {
            // Aquí podrías hacer llamadas AJAX para obtener estadísticas en tiempo real
            console.log('Cargando estadísticas...');
        }

        // Cargar estadísticas al cargar la página
        document.addEventListener('DOMContentLoaded', function() {
            cargarEstadisticas();
        });
    </script>

    <style>
        .actions-bar {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        
        .cargas-grid {
            display: grid;
            gap: 20px;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            margin-bottom: 30px;
        }
        
        .carga-card {
            border: 1px solid #e9ecef;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        .carga-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
        }
        
        .header-content h3 {
            margin: 0;
            font-size: 18px;
            color: #495057;
            flex: 1;
        }
        
        .carga-meta {
            display: flex;
            flex-direction: column;
            gap: 5px;
            align-items: flex-end;
        }
        
        .carga-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .info-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            background-color: #f8f9fa;
            border-radius: 6px;
            border: 1px solid #e9ecef;
        }
        
        .info-icon {
            width: 35px;
            height: 35px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 14px;
        }
        
        .info-content {
            display: flex;
            flex-direction: column;
        }
        
        .info-label {
            font-size: 12px;
            color: #6c757d;
            text-transform: uppercase;
            font-weight: 500;
        }
        
        .info-value {
            font-size: 14px;
            color: #495057;
            font-weight: 600;
        }
        
        .loading {
            color: #6c757d;
            font-style: italic;
        }
        
        .carga-actions {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .action-group {
            display: flex;
            gap: 8px;
        }
        
        .cargas-summary {
            margin-top: 30px;
        }
        
        .summary-card {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 12px;
            color: white;
        }
        
        .summary-item {
            display: flex;
            align-items: center;
            gap: 15px;
            text-align: center;
        }
        
        .summary-item i {
            font-size: 32px;
            opacity: 0.8;
        }
        
        .summary-content {
            display: flex;
            flex-direction: column;
        }
        
        .summary-number {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .summary-label {
            font-size: 14px;
            opacity: 0.9;
        }
        
        .empty-state {
            text-align: center;
            padding: 80px 20px;
            color: #6c757d;
        }
        
        .empty-state i {
            font-size: 64px;
            margin-bottom: 20px;
            opacity: 0.5;
        }
        
        .empty-state h3 {
            margin-bottom: 15px;
            color: #495057;
        }
        
        .empty-state p {
            margin-bottom: 25px;
            font-size: 16px;
        }
        
        @media (max-width: 768px) {
            .cargas-grid {
                grid-template-columns: 1fr;
            }
            
            .header-content {
                flex-direction: column;
                align-items: stretch;
            }
            
            .carga-meta {
                align-items: stretch;
            }
            
            .carga-info {
                grid-template-columns: 1fr;
            }
            
            .carga-actions {
                flex-direction: column;
            }
            
            .action-group {
                justify-content: center;
            }
            
            .summary-card {
                grid-template-columns: 1fr;
            }
            
            .summary-item {
                justify-content: center;
            }
        }
    </style>
</body>
</html>
