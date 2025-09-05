<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; background-color: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); }
        .header { margin-bottom: 30px; }
        .header h1 { margin: 0; color: #333; }
        .back-link { margin-bottom: 20px; }
        .back-link a { color: #0066cc; text-decoration: none; }
        .stats-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); 
            gap: 20px; 
            margin-bottom: 30px; 
        }
        .stat-card { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
            padding: 25px; 
            border-radius: 12px; 
            color: white; 
            text-align: center; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .stat-number { 
            font-size: 2.5em; 
            font-weight: bold; 
            margin: 10px 0; 
            display: block;
        }
        .stat-label { 
            font-size: 1.1em; 
            opacity: 0.9; 
        }
        .activity-section { margin-top: 30px; }
        .activity-section h2 { color: #333; border-bottom: 2px solid #0066cc; padding-bottom: 10px; }
        .activity-item { 
            background: #f8f9fa; 
            padding: 15px; 
            margin: 10px 0; 
            border-radius: 8px; 
            border-left: 4px solid #0066cc; 
        }
        .activity-title { font-weight: bold; color: #333; margin-bottom: 5px; }
        .activity-desc { color: #666; }
        .btn { 
            display: inline-block; 
            padding: 10px 20px; 
            text-decoration: none; 
            border-radius: 4px; 
            margin: 5px; 
            font-weight: bold; 
        }
        .btn-primary { background-color: #0066cc; color: white; }
        .btn:hover { opacity: 0.8; }
    </style>
</head>
<body>
    <div class="container">
        <div class="back-link">
            <a href="index.php?action=dashboard">← Volver al Dashboard</a>
        </div>
        
        <div class="header">
            <h1><?php echo htmlspecialchars($page_title); ?></h1>
        </div>

        <!-- Estadísticas del sistema -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total de Usuarios</div>
                <div class="stat-number"><?php echo $stats['total_usuarios']; ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Coordinadores</div>
                <div class="stat-number"><?php echo $stats['coordinadores']; ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Asesores</div>
                <div class="stat-number"><?php echo $stats['asesores']; ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Usuarios Activos</div>
                <div class="stat-number"><?php echo $stats['usuarios_activos']; ?></div>
            </div>
        </div>

        <!-- Acciones rápidas -->
        <div style="text-align: center; margin: 30px 0;">
            <a href="index.php?action=list_usuarios" class="btn btn-primary">Gestionar Usuarios</a>
            <a href="index.php?action=asignar_personal" class="btn btn-primary">Asignar Personal</a>
        </div>

        <!-- Actividades recientes -->
        <div class="activity-section">
            <h2>Actividades del Sistema</h2>
            
            <div class="activity-item">
                <div class="activity-title">Gestión de Usuarios</div>
                <div class="activity-desc">Panel completo para crear, editar y gestionar usuarios del sistema con diferentes roles y permisos.</div>
            </div>
            
            <div class="activity-item">
                <div class="activity-title">Asignación de Personal</div>
                <div class="activity-desc">Asignar asesores a coordinadores para optimizar la distribución de trabajo y responsabilidades.</div>
            </div>
            
            <div class="activity-item">
                <div class="activity-title">Control de Acceso</div>
                <div class="activity-desc">Sistema de autenticación y autorización basado en roles para garantizar la seguridad del sistema.</div>
            </div>
            
            <div class="activity-item">
                <div class="activity-title">Monitoreo de Actividad</div>
                <div class="activity-desc">Seguimiento de las actividades de coordinadores y asesores para mejorar la productividad.</div>
            </div>
        </div>

        <!-- Información del sistema -->
        <div class="activity-section">
            <h2>Información del Sistema</h2>
            
            <div class="activity-item">
                <div class="activity-title">Roles del Sistema</div>
                <div class="activity-desc">
                    <strong>Administrador:</strong> Control total del sistema, gestión de usuarios y configuración.<br>
                    <strong>Coordinador:</strong> Gestión de cargas Excel, asignación de clientes y supervisión de asesores.<br>
                    <strong>Asesor:</strong> Gestión de clientes asignados y seguimiento de ventas.
                </div>
            </div>
            
            <div class="activity-item">
                <div class="activity-title">Funcionalidades Principales</div>
                <div class="activity-desc">
                    • Gestión completa de usuarios (crear, editar, activar/desactivar)<br>
                    • Asignación de personal y responsabilidades<br>
                    • Control de acceso basado en roles<br>
                    • Monitoreo de actividades del sistema<br>
                    • Interfaz intuitiva y responsive
                </div>
            </div>
        </div>
    </div>
</body>
</html> 