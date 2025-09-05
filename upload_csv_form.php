<?php
// Archivo: views/upload_csv_form.php
// Formulario para subir archivos CSV delimitados por comas
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <?php require_once 'shared_styles.php'; ?>
    <style>
        .badge {
            font-size: 0.75em;
            padding: 0.25em 0.5em;
            border-radius: 0.25rem;
            font-weight: bold;
        }
        .badge-danger {
            background-color: #dc3545;
            color: white;
        }
        .badge-warning {
            background-color: #ffc107;
            color: #212529;
        }
        
        /* Estilos para alertas con botón de cerrar */
        .alert-dismissible .close {
            position: absolute;
            top: 0;
            right: 0;
            z-index: 2;
            padding: 0.75rem 1.25rem;
            color: inherit;
            background: transparent;
            border: 0;
            font-size: 1.5rem;
            font-weight: 700;
            line-height: 1;
            color: #000;
            text-shadow: 0 1px 0 #fff;
            opacity: .5;
            cursor: pointer;
        }
        
        .alert-dismissible .close:hover {
            opacity: .75;
        }
        
        .alert-dismissible {
            padding-right: 4rem;
        }
    </style>
</head>
<body>
    <?php 
    require_once 'shared_navbar.php';
    echo getNavbar('Cargues Archivo', $_SESSION['user_role'] ?? '');
    ?>
    
    <div class="main-container">
        <div class="card">
            <div class="card-header">
                📁 Agregar Archivo CSV a la Base de Datos
            </div>
            <div class="card-body">
                <?php if (isset($cargaExistente) && $cargaExistente): ?>
                    <h2>📤 Agregar Contactos a Base de Datos Existente</h2>
                    <p>Sube un nuevo archivo CSV para agregar más contactos a tu base de datos consolidada existente.</p>
                <?php else: ?>
                    <h2>🏗️ Crear Nueva Base de Datos Consolidada</h2>
                    <p>Sube tu primer archivo CSV para crear una nueva base de datos consolidada.</p>
                <?php endif; ?>
                
                <?php if (isset($error_message)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo $error_message; ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>

                <?php if (isset($success_message)): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo $success_message; ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>

                <?php if (isset($info_message)): ?>
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        <?php echo $info_message; ?>
                        <button type="button" class="close" data-dismissible="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>

                <?php if (isset($warning_message)): ?>
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <?php echo $warning_message; ?>
                        <button type="button" class="close" data-dismissible="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>

                <!-- Botones de acción después de procesar archivo -->
                <?php if (isset($success_message) || isset($info_message) || isset($warning_message)): ?>
                    <div class="alert alert-light border">
                        <div class="row">
                            <div class="col-md-6">
                                <a href="index.php?action=list_cargas" class="btn btn-primary btn-block">
                                    📋 Ver Base de Datos Consolidada
                                </a>
                            </div>
                            <div class="col-md-6">
                                <a href="index.php?action=subir_excel" class="btn btn-outline-primary btn-block">
                                    📤 Subir Otro Archivo
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- Instrucciones del formato CSV -->
                <div class="card mb-4" style="background: #f8f9fa; border: 1px solid #dee2e6;">
                    <div class="card-header" style="background: #e9ecef; border-bottom: 1px solid #dee2e6;">
                        📋 Formato Requerido del CSV
                    </div>
                    <div class="card-body">
                        <h5>El archivo CSV debe tener las siguientes columnas (en cualquier orden):</h5>
                        <ul>
                            <li><strong>Nombre:</strong> Nombre completo del cliente <span class="badge badge-danger">OBLIGATORIO</span></li>
                            <li><strong>Cédula/DNI:</strong> Número de identificación <span class="badge badge-danger">OBLIGATORIO</span></li>
                            <li><strong>Teléfono:</strong> Número de teléfono principal <span class="badge badge-danger">OBLIGATORIO</span></li>
                            <li><strong>Celular:</strong> Número de celular <span class="badge badge-warning">OPCIONAL</span></li>
                            <li><strong>Email:</strong> Correo electrónico <span class="badge badge-warning">OPCIONAL</span></li>
                            <li><strong>Dirección:</strong> Dirección física <span class="badge badge-warning">OPCIONAL</span></li>
                            <li><strong>Ciudad:</strong> Ciudad o municipio <span class="badge badge-warning">OPCIONAL</span></li>
                        </ul>
                        
                        <div class="alert alert-info">
                            <strong>💡 Importante:</strong> Solo las columnas <strong>Nombre</strong>, <strong>Cédula</strong> y <strong>Teléfono</strong> son obligatorias. 
                            Las demás columnas son opcionales y pueden estar vacías, pero se recomienda incluirlas para que los asesores puedan completar la información después.
                        </div>
                        
                        <div class="alert alert-info">
                            <strong>💡 Consejo:</strong> El sistema detectará automáticamente las columnas por nombre, 
                            por lo que puedes usar encabezados como "NOMBRE", "Nombre", "nombre", "CEDULA", "Cedula", etc.
                        </div>
                        
                        <h6>Ejemplo de encabezados válidos:</h6>
                        <div class="alert alert-light border">
                            <strong>Formato básico:</strong><br>
                            <code>nombre,cedula,telefono,celular,email,direccion,ciudad</code><br><br>
                            
                            <strong>Formato con espacios:</strong><br>
                            <code>Nombre Completo,Cédula,Teléfono,Celular,Email,Dirección,Ciudad</code><br><br>
                            
                            <strong>Formato en inglés:</strong><br>
                            <code>name,document,phone,mobile,email,address,city</code><br><br>
                            
                            <strong>⚠️ Importante:</strong> Solo Nombre, Cédula y Teléfono son obligatorias. Las demás son opcionales.
                        </div>
                    </div>
                </div>
                
                <!-- Formulario de subida -->
                <form method="POST" enctype="multipart/form-data" class="upload-form">
                    <?php if (!$cargaExistente): ?>
                        <!-- Solo mostrar cuando no hay base de datos existente -->
                        <div class="form-group">
                            <label for="nombre_cargue" class="form-label">Nombre de la Base de Datos</label>
                            <input type="text" id="nombre_cargue" name="nombre_cargue" class="form-control" 
                                   placeholder="Ej: Base_Clientes_2024" required>
                            <small class="form-text text-muted">Nombre para identificar tu nueva base de datos consolidada.</small>
                        </div>
                    <?php else: ?>
                        <!-- Cuando ya existe base de datos -->
                        <div class="alert alert-info">
                            <strong>📁 Base de Datos Existente:</strong> Ya tienes una base de datos consolidada llamada "<strong><?php echo htmlspecialchars($cargaExistente['nombre_cargue'] ?? ''); ?></strong>"
                            <br><small>Los nuevos contactos se agregarán a esta base de datos existente.</small>
                        </div>
                        <input type="hidden" name="nombre_cargue" value="<?php echo htmlspecialchars($cargaExistente['nombre_cargue'] ?? ''); ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="archivo_excel" class="form-label">Archivo CSV</label>
                        <input type="file" id="archivo_excel" name="archivo_excel" class="form-control" 
                               accept=".csv" required>
                        <small class="form-text text-muted">
                            Solo archivos CSV. Tamaño máximo: 100MB. 
                            El sistema detectará automáticamente duplicados por cédula.
                        </small>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary btn-lg btn-block">
                            📤 Subir Archivo CSV
                        </button>
                    </div>
                </form>
                
                <!-- Información adicional -->
                <div class="card mt-4" style="background: #e8f5e8; border: 1px solid #28a745;">
                    <div class="card-header" style="background: #d4edda; border-bottom: 1px solid #28a745; color: #155724;">
                        🔍 Base de Datos Consolidada
                    </div>
                    <div class="card-body" style="color: #155724;">
                        <h6>¿Cómo funciona la consolidación?</h6>
                        <ul>
                            <li>✅ Todos los archivos CSV se consolidan en una sola base de datos</li>
                            <li>🔍 El sistema detecta duplicados por número de cédula automáticamente</li>
                            <li>📊 Muestra estadísticas de usuarios nuevos vs duplicados</li>
                            <li>💾 No se crean múltiples bases de datos separadas</li>
                            <li>📈 Mantiene un conteo total de clientes únicos en el sistema</li>
                            <li>Recibirás un resumen completo al final del proceso</li>
                        </ul>
                        
                        <div class="alert alert-success" style="background: #c3e6cb; border-color: #28a745; color: #155724;">
                            <strong>✅ Ventajas:</strong> 
                            Ahorras espacio en la base de datos y evitas clientes duplicados. 
                            Puedes subir el mismo archivo múltiples veces sin problemas.
                        </div>
                    </div>
                </div>
                
                <!-- Acciones adicionales -->
                <div class="form-row mt-4">
                    <div class="form-group">
                        <a href="index.php?action=list_cargas" class="btn btn-secondary btn-block">
                            📋 Ver Cargas Existentes
                        </a>
                    </div>
                    <div class="form-group">
                        <a href="index.php?action=dashboard" class="btn btn-outline-primary btn-block">
                            🏠 Volver al Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php require_once 'shared_footer.php'; ?>
    
    <script>
        // Funcionalidad para cerrar alertas
        document.addEventListener('DOMContentLoaded', function() {
            // Agregar event listeners a todos los botones de cerrar
            const closeButtons = document.querySelectorAll('.alert .close');
            closeButtons.forEach(function(button) {
                button.addEventListener('click', function() {
                    const alert = this.closest('.alert');
                    if (alert) {
                        alert.style.transition = 'opacity 0.3s ease-out';
                        alert.style.opacity = '0';
                        setTimeout(function() {
                            alert.remove();
                        }, 300);
                    }
                });
            });
        });
    </script>
</body>
</html>
