<?php
// Archivo: views/coordinador_ver_clientes.php
// Vista para mostrar los clientes de una carga específica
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
    echo getNavbar('Clientes de la Carga', $_SESSION['user_role'] ?? '');
    ?>
    
    <div class="main-container">
        <!-- Encabezado -->
        <div class="card">
            <div class="card-header">
                👥 Clientes de la Carga: <?php echo htmlspecialchars($carga['nombre_cargue'] ?? 'N/A'); ?>
            </div>
            <div class="card-body">
                <h2>Lista de Clientes</h2>
                <p>Clientes cargados desde el archivo Excel el <?php echo date('d/m/Y', strtotime($carga['fecha_cargue'] ?? 'now')); ?></p>
                
                <div style="margin-bottom: 20px;">
                    <a href="index.php?action=localizacion_equipo" class="btn btn-secondary">
                        ← Volver a Localización
                    </a>
                    <a href="index.php?action=asignar_clientes&carga_id=<?php echo $carga['id']; ?>" class="btn btn-success">
                        📋 Asignar Clientes
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Estadísticas -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo count($clientes); ?></div>
                <div class="stat-label">Total Clientes</div>
                <p class="mt-20">Clientes en esta carga</p>
            </div>
            
            <div class="stat-card">
                <div class="stat-number"><?php echo count($asesores); ?></div>
                <div class="stat-label">Asesores Disponibles</div>
                <p class="mt-20">Para asignar clientes</p>
            </div>
        </div>
        
        <!-- Lista de Clientes -->
        <div class="card">
            <div class="card-header">
                📋 Lista de Clientes
            </div>
            <div class="card-body">
                <?php if (!empty($clientes)): ?>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Cédula</th>
                                    <th>Teléfono</th>
                                    <th>Celular</th>
                                    <th>Email</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($clientes as $cliente): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($cliente['nombre'] ?? 'N/A'); ?></td>
                                        <td><?php echo htmlspecialchars($cliente['cedula'] ?? 'N/A'); ?></td>
                                        <td><?php echo htmlspecialchars($cliente['telefono'] ?? 'N/A'); ?></td>
                                        <td><?php echo htmlspecialchars($cliente['celular2'] ?? 'N/A'); ?></td>
                                        <td><?php echo htmlspecialchars($cliente['email'] ?? 'N/A'); ?></td>
                                        <td>
                                            <?php if (isset($cliente['asesor_id']) && $cliente['asesor_id']): ?>
                                                <span class="badge badge-success">Asignado</span>
                                            <?php else: ?>
                                                <span class="badge badge-warning">Pendiente</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        <strong>No hay clientes en esta carga.</strong>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <?php require_once 'shared_footer.php'; ?>
</body>
</html>

