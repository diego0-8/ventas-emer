<?php
// Archivo: views/asesor_progreso.php
// Vista de progreso del asesor con diseño moderno
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <?php require_once 'shared_styles.php'; ?>
</head>
<body>
    <?php 
    require_once 'shared_navbar.php';
    echo getNavbar('Tareas', $_SESSION['user_role'] ?? '');
    ?>
    
    <div class="main-container">
        <!-- Información del Asesor -->
        <div class="card">
            <div class="card-header">
                👤 Información del Asesor
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2><?php echo htmlspecialchars($asesor['nombre_completo'] ?? ''); ?></h2>
                    
                    <!-- Botón de Exportación Rápida -->
                    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'coordinador'): ?>
                        <div class="export-buttons">
                            <a href="index.php?action=exportar_gestion_asesor&asesor_id=<?php echo $asesor['id']; ?>&fecha_inicio=<?php echo date('Y-m-01'); ?>&fecha_fin=<?php echo date('Y-m-t'); ?>" 
                               class="btn btn-success btn-sm">
                                <i class="fas fa-file-excel"></i> Exportar Mes Actual
                            </a>
                            <a href="index.php?action=exportar_gestion_asesor&asesor_id=<?php echo $asesor['id']; ?>" 
                               class="btn btn-primary btn-sm">
                                <i class="fas fa-download"></i> Exportar Todo
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-number"><?php echo count($clientes); ?></div>
                        <div class="stat-label">Total Clientes Asignados</div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-number"><?php echo count($gestiones); ?></div>
                        <div class="stat-label">Total Gestiones Realizadas</div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-number">
                            <?php 
                            $clientes_gestionados = array_unique(array_column($gestiones, 'cliente_id'));
                            echo count($clientes_gestionados);
                            ?>
                        </div>
                        <div class="stat-label">Clientes Gestionados</div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-number">
                            <?php 
                            $porcentaje = count($clientes) > 0 ? round((count($clientes_gestionados) / count($clientes)) * 100, 1) : 0;
                            echo $porcentaje . '%';
                            ?>
                        </div>
                        <div class="stat-label">Porcentaje de Avance</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Clientes Asignados -->
        <div class="card">
            <div class="card-header">
                📋 Clientes Asignados
            </div>
            <div class="card-body">
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Cédula</th>
                                <th>Teléfono</th>
                                <th>Estado</th>
                                <th>Última Gestión</th>
                                <th>Gestiones</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($clientes)): ?>
                                <?php foreach ($clientes as $cliente): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($cliente['nombre'] ?? ''); ?></strong></td>
                                        <td><?php echo htmlspecialchars($cliente['cedula'] ?? ''); ?></td>
                                        <td>
                                            <?php echo htmlspecialchars($cliente['telefono'] ?? ''); ?>
                                            <?php if (!empty($cliente['celular2'])): ?>
                                                <br><small><?php echo htmlspecialchars($cliente['celular2'] ?? ''); ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php 
                                            $estado = $cliente['estado_gestion'] ?? 'Nuevo';
                                            $clase_estado = 'status-' . str_replace(' ', '_', strtolower($estado));
                                            ?>
                                            <span class="alert alert-info" style="padding: 4px 8px; font-size: 0.8em; margin: 0;">
                                                <?php echo htmlspecialchars($estado); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php 
                                            $ultima_gestion = array_filter($gestiones, function($g) use ($cliente) {
                                                return $g['cliente_nombre'] == $cliente['nombre'];
                                            });
                                            if (!empty($ultima_gestion)) {
                                                $ultima_gestion = reset($ultima_gestion);
                                                echo date('d/m/Y H:i', strtotime($ultima_gestion['fecha_gestion']));
                                            } else {
                                                echo 'Sin gestionar';
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <?php 
                                            $gestiones_cliente = array_filter($gestiones, function($g) use ($cliente) {
                                                return $g['cliente_nombre'] == $cliente['nombre'];
                                            });
                                            echo count($gestiones_cliente);
                                            ?>
                                        </td>
                                        <td>
                                            <a href="index.php?action=ver_detalle_gestion_asesor&cliente_id=<?php echo $cliente['id']; ?>&asesor_id=<?php echo $asesor['id']; ?>" class="btn btn-primary">Ver Detalles</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center" style="color: #666; padding: 40px;">
                                        No se le han asignado clientes a este asesor.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Historial de Gestiones -->
        <div class="card">
            <div class="card-header">
                🔄 Historial de Gestiones
            </div>
            <div class="card-body">
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Cliente</th>
                                <th>Tipo de Gestión</th>
                                <th>Resultado</th>
                                <th>Comentarios</th>
                                <th>Duración</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($gestiones)): ?>
                                <?php foreach ($gestiones as $gestion): ?>
                                    <tr>
                                        <td><?php echo date('d/m/Y H:i', strtotime($gestion['fecha_gestion'])); ?></td>
                                        <td><strong><?php echo htmlspecialchars($gestion['cliente_nombre'] ?? ''); ?></strong></td>
                                        <td><?php echo htmlspecialchars($gestion['tipo_gestion'] ?? ''); ?></td>
                                        <td>
                                            <?php if (!empty($gestion['resultado'])): ?>
                                                <span class="alert alert-success" style="padding: 4px 8px; font-size: 0.8em; margin: 0;">
                                                    <?php echo htmlspecialchars($gestion['resultado'] ?? ''); ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="alert alert-warning" style="padding: 4px 8px; font-size: 0.8em; margin: 0;">
                                                    Sin resultado
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php 
                                            if (!empty($gestion['comentarios'])) {
                                                echo htmlspecialchars(substr($gestion['comentarios'], 0, 50));
                                                if (strlen($gestion['comentarios']) > 50) echo '...';
                                            } else {
                                                echo '-';
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <?php 
                                            if (!empty($gestion['duracion_llamada'])) {
                                                echo $gestion['duracion_llamada'] ? round($gestion['duracion_llamada'], 1) . ' min' : '-';
                                            } else {
                                                echo '-';
                                            }
                                            ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center" style="color: #666; padding: 40px;">
                                        No hay gestiones registradas para este asesor.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Botones de Acción -->
        <div class="card">
            <div class="card-body text-center">
                <a href="index.php?action=tareas_coordinador" class="btn btn-secondary">← Volver a Tareas</a>
                <a href="index.php?action=dashboard" class="btn btn-primary">🏠 Dashboard</a>
            </div>
        </div>
    </div>
</body>
</html>
