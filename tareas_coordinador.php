<?php
// Archivo: views/tareas_coordinador.php
// Vista para que el coordinador gestione las tareas y asignaciones.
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
    echo getNavbar('Tareas', $_SESSION['user_role'] ?? ''); 
    ?>
    
    <div class="container">
        <div class="page-header">
            <h1><?php echo htmlspecialchars($page_title); ?></h1>
            <p class="page-description">Gestiona la asignación de clientes a los asesores</p>
            <div class="header-actions">
                <a href="index.php?action=gestionar_asesores" class="btn btn-outline-primary">
                    <i class="fas fa-users-cog"></i> Gestionar Asesores
                </a>
                <a href="index.php?action=gestionar_traspasos" class="btn btn-outline-info">
                    <i class="fas fa-exchange-alt"></i> Gestionar Traspasos
                </a>
            </div>
        </div>

        <?php if (!empty($_SESSION['success_message'])): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($_SESSION['success_message'] ?? ''); ?>
            </div>
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['error_message'])): ?>
            <div class="alert alert-error">
                <?php echo htmlspecialchars($_SESSION['error_message'] ?? ''); ?>
            </div>
            <?php unset($_SESSION['error_message']); ?>
        <?php endif; ?>

        <?php if (empty($cargas)): ?>
            <div class="empty-state">
                <i class="fas fa-file-excel"></i>
                <h3>No hay cargas de Excel disponibles</h3>
                <p>Primero debes subir un archivo Excel con clientes para poder asignarlos</p>
                <a href="index.php?action=subir_excel" class="btn btn-primary">
                    <i class="fas fa-upload"></i> Subir Excel
                </a>
            </div>
        <?php else: ?>
            <div class="tareas-grid">
                <?php foreach ($cargas as $carga): ?>
                    <div class="card tarea-card">
                        <div class="card-header">
                            <div class="header-content">
                                <h3><?php echo htmlspecialchars($carga['nombre_cargue'] ?? ''); ?></h3>
                                <span class="badge badge-info">
                                    <i class="fas fa-calendar"></i> 
                                    <?php echo date('d/m/Y', strtotime($carga['fecha_cargue'])); ?>
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="carga-info">
                                <div class="info-item">
                                    <i class="fas fa-users"></i>
                                    <span>Total Clientes: <strong><?php echo $carga['total_clientes'] ?? 'N/A'; ?></strong></span>
                                </div>
                                <div class="info-item">
                                    <i class="fas fa-user-check"></i>
                                    <span>Asignados: <strong><?php echo $carga['clientes_asignados'] ?? 'N/A'; ?></strong></span>
                                </div>
                                <div class="info-item">
                                    <i class="fas fa-user-clock"></i>
                                    <span>Pendientes: <strong><?php echo $carga['clientes_pendientes'] ?? 'N/A'; ?></strong></span>
                                </div>
                            </div>

                            <div class="asesores-section">
                                <h4>Asignar a Asesores</h4>
                                <form method="POST" action="index.php?action=asignarClientes" class="asignacion-form">
                                    <input type="hidden" name="carga_id" value="<?php echo $carga['id']; ?>">
                                    
                                    <div class="asesores-grid">
                                        <?php foreach ($asesores as $asesor): ?>
                                            <div class="asesor-item">
                                                <div class="asesor-info">
                                                    <div class="asesor-avatar">
                                                        <i class="fas fa-user"></i>
                                                    </div>
                                                    <div class="asesor-details">
                                                        <strong><?php echo htmlspecialchars($asesor['nombre_completo'] ?? ''); ?></strong>
                                                        <small class="text-muted"><?php echo ucfirst($asesor['rol']); ?></small>
                                                    </div>
                                                </div>
                                                <div class="asignacion-input">
                                                    <label for="asesor_<?php echo $asesor['id']; ?>">Cantidad:</label>
                                                    <input type="number" 
                                                           id="asesor_<?php echo $asesor['id']; ?>"
                                                           name="asignaciones[<?php echo $asesor['id']; ?>]" 
                                                           min="0" 
                                                           max="1000" 
                                                           class="form-control form-control-sm"
                                                           placeholder="0">
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>

                                    <div class="form-actions">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save"></i> Asignar Clientes
                                        </button>
                                        <button type="button" class="btn btn-success" onclick="asignarAutomatico(<?php echo $carga['id']; ?>)">
                                            <i class="fas fa-magic"></i> Asignación Automática
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <div class="card-actions">
                                <a href="index.php?action=ver_clientes&carga_id=<?php echo $carga['id']; ?>" 
                                   class="btn btn-outline-primary">
                                    <i class="fas fa-eye"></i> Ver Clientes
                                </a>
                                <a href="index.php?action=ver_actividades&carga_id=<?php echo $carga['id']; ?>" 
                                   class="btn btn-outline-info">
                                    <i class="fas fa-chart-line"></i> Ver Actividades
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function asignarAutomatico(cargaId) {
            if (confirm('¿Estás seguro de que quieres asignar automáticamente todos los clientes de esta carga?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'index.php?action=asignar_automatico';
                
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'carga_id';
                input.value = cargaId;
                
                form.appendChild(input);
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Validación del formulario
        document.querySelectorAll('.asignacion-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                const inputs = this.querySelectorAll('input[type="number"]');
                let total = 0;
                let hasValue = false;
                
                inputs.forEach(input => {
                    const value = parseInt(input.value) || 0;
                    total += value;
                    if (value > 0) hasValue = true;
                });
                
                if (!hasValue) {
                    e.preventDefault();
                    alert('Debes asignar al menos un cliente a algún asesor.');
                    return false;
                }
                
                if (total > 1000) {
                    e.preventDefault();
                    alert('El total de clientes asignados no puede exceder 1000.');
                    return false;
                }
            });
        });
    </script>

    <style>
        .tareas-grid {
            display: grid;
            gap: 20px;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        }
        
        .tarea-card {
            border: 1px solid #e9ecef;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        .tarea-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .carga-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 8px;
        }
        
        .info-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }
        
        .info-item i {
            color: #6c757d;
            width: 16px;
        }
        
        .asesores-section h4 {
            margin-bottom: 15px;
            color: #495057;
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 8px;
        }
        
        .asesores-grid {
            display: grid;
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .asesor-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px;
            background-color: #f8f9fa;
            border-radius: 6px;
            border: 1px solid #e9ecef;
        }
        
        .asesor-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .asesor-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 16px;
        }
        
        .asesor-details {
            display: flex;
            flex-direction: column;
        }
        
        .asesor-details small {
            font-size: 12px;
        }
        
        .asignacion-input {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .asignacion-input label {
            font-size: 14px;
            font-weight: 500;
            margin: 0;
        }
        
        .form-actions {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        
        .card-actions {
            display: flex;
            gap: 10px;
            justify-content: center;
            border-top: 1px solid #e9ecef;
            padding-top: 15px;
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
        
        .header-actions {
            display: flex;
            justify-content: center;
            gap: 15px;
        }
        
        @media (max-width: 768px) {
            .tareas-grid {
                grid-template-columns: 1fr;
            }
            
            .asesor-item {
                flex-direction: column;
                gap: 15px;
                align-items: stretch;
            }
            
            .asignacion-input {
                justify-content: center;
            }
            
            .form-actions {
                flex-direction: column;
            }
            
            .card-actions {
                flex-direction: column;
            }
            
            .header-actions {
                flex-direction: column;
            }
        }
    </style>
</body>
</html>