<?php
// Archivo: views/gestionar_cliente.php
// Sistema de tipificaciones inteligente para asesores
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <?php require_once 'shared_styles.php'; ?>
    <style>
        .gestion-container {
            background: #f8fafc;
            min-height: 100vh;
            padding: 20px;
        }
        
        .cliente-info-card {
    background: white;
    border-radius: 12px;
    padding: 0px 33px;
    margin-bottom: 25px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    border: 1px solid #e2e8f0;
}
        
        .cliente-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .cliente-avatar {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            font-weight: bold;
        }
        
        .cliente-details h2 {
            margin: 0;
            color: #1f2937;
            font-size: 1.5rem;
        }
        
        .cliente-meta {
            color: #6b7280;
            font-size: 0.9rem;
        }
        
        .tipificacion-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            border: 1px solid #e2e8f0;
        }
        
        .tipificacion-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .tipificacion-principal {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }
        
        /* Nuevos estilos para el diseño de dos columnas */
        .tipificacion-columnas {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .columna-tipificaciones {
            background: #f8fafc;
            border-radius: 12px;
            padding: 25px;
            border: 1px solid #e2e8f0;
        }
        
        .columna-observaciones {
            background: #f8fafc;
            border-radius: 12px;
            padding: 25px;
            border: 1px solid #e2e8f0;
            margin-top: -80px;
        }
        
        .tipificaciones-especificas {
            margin-top: 20px;
            padding: 20px;
            background: white;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }
        
        .tipificacion-option {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 20px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            background: white;
        }
        
        .tipificacion-option:hover {
            border-color: #3b82f6;
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(59, 130, 246, 0.15);
        }
        
        .tipificacion-option.selected {
            border-color: #3b82f6;
            background: #eff6ff;
        }
        
        .tipificacion-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }
        
        .tipificacion-icon.contactado {
            background: #dcfce7;
            color: #166534;
        }
        
        .tipificacion-icon.no-contactado {
            background: #fef2f2;
            color: #dc2626;
        }
        
        .tipificacion-text {
            flex: 1;
        }
        
        .tipificacion-text h3 {
            margin: 0 0 5px 0;
            color: #1f2937;
            font-size: 1.1rem;
        }
        
        .tipificacion-text p {
            margin: 0;
            color: #6b7280;
            font-size: 0.9rem;
        }
        
        .sub-tipificaciones {
            display: none;
            background: #f8fafc;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
        }
        
        .sub-option input[type="radio"]:checked + label {
            background: #3b82f6;
            color: white;
            border-color: #3b82f6;
        }
        
        .sub-option input[type="radio"]:checked + label::before {
            content: "✓ ";
            font-weight: bold;
        }
        
        .sub-tipificaciones.show {
            display: block;
        }
        
        .sub-tipificaciones h4 {
            color: #1f2937;
            margin-bottom: 20px;
            font-size: 1.1rem;
        }
        
        .sub-options-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        
        .sub-option {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 15px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            background: white;
        }
        
        .sub-option:hover {
            border-color: #3b82f6;
            background: #eff6ff;
        }
        
        .sub-option input[type="radio"] {
            margin: 0;
        }
        
        .sub-option label {
            cursor: pointer;
            margin: 0;
            flex: 1;
            color: #374151;
            font-weight: 500;
        }
        
        .acciones-especificas {
            display: none;
            background: #f0f9ff;
            border: 1px solid #bae6fd;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
        }
        
        .acciones-especificas.show {
            display: block;
        }
        
        .acciones-especificas h4 {
            color: #0369a1;
            margin-bottom: 20px;
            font-size: 1.1rem;
        }
        
        .form-section {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            border: 1px solid #e2e8f0;
        }
        
        .form-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 20px;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
        }
        
        .input-group {
            position: relative;
            display: flex;
            align-items: center;
        }
        
        .input-prefix {
            position: absolute;
            left: 12px;
            color: #6b7280;
            font-weight: 500;
            z-index: 10;
        }
        
        .input-group .form-input {
            padding-left: 30px;
        }
        
        .form-help {
            font-size: 0.8rem;
            color: #6b7280;
            margin-top: 4px;
        }
        
        .form-label {
            font-weight: 600;
            margin-bottom: 8px;
            color: #374151;
        }
        
        .form-select, .form-input, .form-textarea {
            padding: 12px 15px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }
        
        .form-select:focus, .form-input:focus, .form-textarea:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        
        .form-textarea {
            resize: vertical;
            min-height: 120px;
        }
        
        .btn-container {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }
        
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary {
            background: #3b82f6;
            color: white;
        }
        
        .btn-primary:hover {
            background: #2563eb;
            transform: translateY(-1px);
        }
        
        .btn-secondary {
            background: #6b7280;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #4b5563;
            transform: translateY(-1px);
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
        
        .btn-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .btn-group .btn {
            flex: 1;
            min-width: 200px;
        }
        
        .btn-siguiente-cliente {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }
        
        .btn-warning {
            background: #f59e0b;
            color: white;
        }
        
        .btn-warning:hover {
            background: #d97706;
            transform: translateY(-1px);
        }
        
        .btn-lg {
            padding: 15px 30px;
            font-size: 1.1rem;
        }
        
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        
        .alert-info {
            background: #dbeafe;
            border: 1px solid #93c5fd;
            color: #1e40af;
        }
        
        .info-adicional {
            background: #fef3c7;
            border: 1px solid #fbbf24;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
        }
        
        .info-adicional h4 {
            color: #92400e;
            margin-bottom: 20px;
            font-size: 1.1rem;
        }
        
        .info-adicional.show {
            display: block;
        }
        
        .info-adicional.hide {
            display: none;
        }
        
        /* Estilos para el historial de gestiones */
        .historial-section {
            margin-top: 40px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
            border: 1px solid #e9ecef;
        }
        
        .historial-title {
            color: #495057;
            margin-bottom: 20px;
            font-size: 1.3em;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
        }
        
        .historial-item {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
            border-left: 4px solid #007bff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .historial-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e9ecef;
        }
        
        .historial-fecha {
            font-weight: bold;
            color: #6c757d;
        }
        
        .historial-tipo {
            background: #007bff;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.9em;
        }
        
        .historial-resultado {
            background: #28a745;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            margin-bottom: 15px;
            display: inline-block;
            font-weight: bold;
        }
        
        /* Estilos para detalles de tipificación */
        .historial-detalles {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            border: 1px solid #e9ecef;
        }
        
        .historial-detalles h5 {
            color: #495057;
            margin-bottom: 15px;
            font-size: 1.1em;
        }
        
        .detalles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        
        .detalle-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 12px;
            background: white;
            border-radius: 5px;
            border: 1px solid #dee2e6;
        }
        
        .detalle-label {
            font-weight: bold;
            color: #6c757d;
        }
        
        .detalle-valor {
            color: #495057;
            font-weight: 500;
        }
        
        /* Estilos para próxima acción */
        .historial-proxima {
            background: #fff3cd;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            border: 1px solid #ffeaa7;
        }
        
        .historial-proxima h5 {
            color: #856404;
            margin-bottom: 10px;
            font-size: 1.1em;
        }
        
        .proxima-accion, .proxima-fecha {
            margin-bottom: 8px;
            color: #856404;
        }
        
        /* Estilos para comentarios */
        .historial-comentarios {
            background: #e3f2fd;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #bbdefb;
            color: #1565c0;
            line-height: 1.6;
        }
         
         /* Estilos para información del cliente */
         .cliente-info-display {
             background: #f8fafc;
             border-radius: 8px;
             padding: 20px;
             border: 1px solid #e2e8f0;
         }
         
         .info-value {
             background: white;
             padding: 8px 12px;
             border-radius: 6px;
             border: 1px solid #e2e8f0;
             color: #374151;
             font-weight: 500;
         }
         
         /* Estilos para el modal */
         .modal-overlay {
             display: none;
             position: fixed;
             top: 0;
             left: 0;
             width: 100%;
             height: 100%;
             background: rgba(0, 0, 0, 0.5);
             z-index: 1000;
             backdrop-filter: blur(4px);
         }
         
         .modal-content {
             position: absolute;
             top: 50%;
             left: 50%;
             transform: translate(-50%, -50%);
             background: white;
             border-radius: 12px;
             width: 90%;
             max-width: 600px;
             max-height: 90vh;
             overflow-y: auto;
             box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
         }
         
         .modal-header {
             display: flex;
             justify-content: space-between;
             align-items: center;
             padding: 20px 25px;
             border-bottom: 1px solid #e2e8f0;
             background: #f8fafc;
             border-radius: 12px 12px 0 0;
         }
         
         .modal-header h3 {
             margin: 0;
             color: #1f2937;
             font-size: 1.2rem;
         }
         
         .modal-close {
             background: none;
             border: none;
             font-size: 24px;
             color: #6b7280;
             cursor: pointer;
             padding: 0;
             width: 30px;
             height: 30px;
             display: flex;
             align-items: center;
             justify-content: center;
             border-radius: 50%;
             transition: all 0.3s ease;
         }
         
         .modal-close:hover {
             background: #f3f4f6;
             color: #374151;
         }
         
         .modal-body {
             padding: 25px;
         }
         
         .modal-body p {
             color: #6b7280;
             margin-bottom: 20px;
         }
         
         .modal-actions {
             display: flex;
             gap: 15px;
             justify-content: flex-end;
             margin-top: 25px;
             padding-top: 20px;
             border-top: 1px solid #e2e8f0;
         }
         
         .d-flex {
             display: flex;
         }
         
         .justify-content-between {
             justify-content: space-between;
         }
         
         .align-items-center {
             align-items: center;
         }
         
         @media (max-width: 768px) {
             .tipificacion-principal {
                 grid-template-columns: 1fr;
             }
             
             .tipificacion-columnas {
                 grid-template-columns: 1fr;
                 gap: 20px;
             }
             
             .sub-options-grid {
                 grid-template-columns: 1fr;
             }
             
             .form-row {
                 grid-template-columns: 1fr;
             }
             
             .btn-container {
                 flex-direction: column;
                 align-items: center;
             }
             
             .modal-content {
                 width: 95%;
                 margin: 20px;
             }
             
             .modal-actions {
                 flex-direction: column;
             }
         }
    </style>
</head>
<body>
    <?php 
    require_once 'shared_navbar.php';
    echo getNavbar('Gestión de Cliente', $_SESSION['user_role'] ?? '');
    ?>
    
    <div class="gestion-container">
        <!-- Información del Cliente -->
        <?php if (isset($cliente) && $cliente): ?>
        <div class="cliente-info-card">
            <div class="cliente-header">
                <div class="cliente-avatar">
                    <?php echo strtoupper(substr($cliente['nombre'] ?? 'C', 0, 1)); ?>
                </div>
                <div class="cliente-details">
                    <h2><?php echo htmlspecialchars($cliente['nombre'] ?? ''); ?></h2>
                    <div class="cliente-meta">
                        <strong>Cédula:</strong> <?php echo htmlspecialchars($cliente['cedula'] ?? ''); ?> | 
                        <strong>Teléfono:</strong> <?php echo htmlspecialchars($cliente['telefono'] ?? ''); ?>
                        <?php if (!empty($cliente['celular2'])): ?>
                            | <strong>Celular:</strong> <?php echo htmlspecialchars($cliente['celular2'] ?? ''); ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Sistema de Tipificaciones Principal -->
        <div class="tipificacion-card">
            <h3 class="tipificacion-title">
                📞 Sistema de Tipificaciones de Llamadas
            </h3>
            
            <form method="POST" id="tipificacionForm" action="index.php?action=guardar_tipificacion">
                <input type="hidden" name="cliente_id" value="<?php echo $cliente['id']; ?>">
                <input type="hidden" name="tipificacion" id="tipificacion_principal" value="">
                <input type="hidden" name="sub_tipificacion" id="sub_tipificacion_hidden" value="">
                
                <!-- Nuevo diseño en dos columnas -->
                <div class="tipificacion-columnas">
                    <!-- Columna izquierda: Tipificaciones -->
                    <div class="columna-tipificaciones">
                        <h4>🎯 Tipificación de la Llamada</h4>
                        
                        <!-- Primer dropdown: Tipo de contacto -->
                        <div class="form-group">
                            <label for="tipo_contacto" class="form-label">Tipo de Contacto:</label>
                            <select name="tipo_contacto" id="tipo_contacto" class="form-select" onchange="mostrarTipificacionesEspecificas(this.value)" required>
                                <option value="">Selecciona una opción</option>
                                <option value="contactado">✅ CONTACTADO</option>
                                <option value="no-contactado">❌ NO CONTACTADO</option>
                            </select>
                        </div>
                        
                        <!-- Dropdowns de tipificación específica -->
                        <div id="tipificaciones_contactado" class="tipificaciones-especificas" style="display: none;">
                            <div class="form-group">
                                <label for="sub_tipificacion_contactado" class="form-label">Resultado del Contacto:</label>
                                <select name="sub_tipificacion_contactado" id="sub_tipificacion_contactado" class="form-select" onchange="seleccionarSubTipificacion(this.value, 'contactado')">
                                    <option value="">Selecciona el resultado</option>
                                    <option value="INTERESADO">🎯 INTERESADO</option>
                                    <option value="VENTA INGRESADA">💰 VENTA INGRESADA</option>
                                    <option value="VOLVER A LLAMAR">📅 VOLVER A LLAMAR</option>
                                    <option value="RECLAMO">⚠️ RECLAMO</option>
                                    <option value="NO ES EL TITULAR">👤 NO ES EL TITULAR</option>
                                    <option value="NO LE INTERESA">❌ NO LE INTERESA</option>
                                    <option value="NO TIENE EPS">🏥 NO TIENE EPS</option>
                                    <option value="SUBSIDIADO">💳 SUBSIDIADO</option>
                                    <option value="SIN COBERTURA">🚫 SIN COBERTURA</option>
                                </select>
                            </div>
                        </div>
                        
                        <div id="tipificaciones_no_contactado" class="tipificaciones-especificas" style="display: none;">
                            <div class="form-group">
                                <label for="sub_tipificacion_no_contactado" class="form-label">Razón del No Contacto:</label>
                                <select name="sub_tipificacion_no_contactado" id="sub_tipificacion_no_contactado" class="form-select" onchange="seleccionarSubTipificacion(this.value, 'no-contactado')">
                                    <option value="">Selecciona la razón</option>
                                    <option value="BUZÓN DE VOZ">📱 BUZÓN DE VOZ</option>
                                    <option value="FALLECIDO">💀 FALLECIDO</option>
                                    <option value="NÚMERO INCORRECTO">❌ NÚMERO INCORRECTO</option>
                                    <option value="NÚMERO FUERA DE SERVICIO">🔌 NÚMERO FUERA DE SERVICIO</option>
                                </select>
                            </div>
                        </div>
                        
                        <!-- Acciones Específicas -->
                        <div class="acciones-especificas" id="accionesEspecificas">
                            <h4 id="accionTitulo">Acción Específica</h4>
                            <div id="accionContenido">
                                <!-- El contenido se carga dinámicamente -->
                            </div>
                        </div>
                        
                        <!-- Botones para Agregar Información Adicional -->
                        <div class="btn-group" style="margin-top: 20px;">
                            <button type="button" class="btn btn-info" onclick="abrirModalInfoAdicional()">
                                <i class="fas fa-plus"></i> Agregar Más Información
                            </button>
                            <button type="button" class="btn btn-success" onclick="abrirModalClienteNuevo()">
                                <i class="fas fa-user-plus"></i> Cliente Nuevo
                            </button>
                            
                        </div>
                    </div>
                    
                    <!-- Columna derecha: Observaciones -->
                    <div class="columna-observaciones">

                        <!-- Botón Siguiente Cliente (se muestra después de guardar) -->
                        <div id="btnSiguienteCliente" class="btn-siguiente-cliente" style="display: none; margin-bottom: 20px;">
                            <button type="button" class="btn btn-warning btn-lg" onclick="irAlSiguienteCliente()">
                                <i class="fas fa-arrow-right"></i> Siguiente Cliente
                            </button>
                            <div class="alert alert-info" style="margin-top: 15px;">
                                <i class="fas fa-info-circle"></i>
                                <strong>Gestión guardada exitosamente.</strong> Haz clic en "Siguiente Cliente" para continuar con el siguiente cliente en tu lista.
                            </div>
                        </div>

                            
                        <h4>📝 Observaciones y Comentarios</h4>
                        <p><em>Este campo es obligatorio para registrar la gestión</em></p>
                        
                        
                        
                        <div class="form-group">
                            <label for="comentarios" class="form-label">Observaciones:</label>
                            <textarea name="comentarios" id="comentarios" class="form-textarea" placeholder="Describe detalladamente el resultado de la gestión, acuerdos, próximos pasos, objeciones del cliente, etc." required></textarea>
                        </div>
                        
                        <!-- Botones de acción -->
                        <div class="btn-container">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Guardar Gestión
                            </button>
                            <a href="index.php?action=mis_tareas" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Volver a Tareas
                            </a>
                            <a href="index.php?action=dashboard" class="btn btn-success">
                                <i class="fas fa-home"></i> Ir al Dashboard
                            </a>
                        </div>
                    </div>
                </div>


                
                 
            </form>
        </div>

                 <!-- Historial de Gestiones -->
         <?php if (isset($historial) && !empty($historial)): ?>
         <div class="historial-section">
             <h4 class="historial-title">📋 Historial de Gestiones</h4>
             <?php foreach ($historial as $gestion): ?>
             <div class="historial-item">
                 <div class="historial-header">
                     <div class="historial-fecha">
                         📅 <?php echo date('d/m/Y H:i', strtotime($gestion['fecha_gestion'])); ?>
                     </div>
                     <div class="historial-tipo">
                         📞 <?php echo htmlspecialchars($gestion['tipo_gestion'] ?? ''); ?>
                     </div>
                 </div>
                 <div class="historial-resultado">
                     🏷️ <?php echo htmlspecialchars($gestion['resultado'] ?? ''); ?>
                 </div>
                 
                 <!-- Mostrar campos específicos de tipificación si existen -->
                 <?php if (!empty($gestion['edad_cliente']) || !empty($gestion['num_personas']) || !empty($gestion['valor_cotizacion'])): ?>
                 <div class="historial-detalles">
                     <h5>📊 Detalles de la Gestión:</h5>
                     <div class="detalles-grid">
                         <?php if (!empty($gestion['edad_cliente'])): ?>
                         <div class="detalle-item">
                             <span class="detalle-label">👤 Edad:</span>
                             <span class="detalle-valor"><?php echo htmlspecialchars($gestion['edad_cliente'] ?? ''); ?> años</span>
                         </div>
                         <?php endif; ?>
                         
                         <?php if (!empty($gestion['num_personas'])): ?>
                         <div class="detalle-item">
                             <span class="detalle-label">👥 Personas a cubrir:</span>
                             <span class="detalle-valor"><?php echo htmlspecialchars($gestion['num_personas'] ?? ''); ?></span>
                         </div>
                         <?php endif; ?>
                         
                         <?php if (!empty($gestion['valor_cotizacion'])): ?>
                         <div class="detalle-item">
                             <span class="detalle-label">💰 Valor:</span>
                             <span class="detalle-valor">$<?php echo number_format($gestion['valor_cotizacion'], 0, ',', '.'); ?></span>
                         </div>
                         <?php endif; ?>
                         
                         <?php if (!empty($gestion['whatsapp_enviado'])): ?>
                         <div class="detalle-item">
                             <span class="detalle-label">📱 WhatsApp:</span>
                             <span class="detalle-valor"><?php echo htmlspecialchars($gestion['whatsapp_enviado'] ?? ''); ?></span>
                         </div>
                         <?php endif; ?>
                         
                         <?php if (!empty($gestion['monto_venta'])): ?>
                         <div class="detalle-item">
                             <span class="detalle-label">💵 Venta:</span>
                             <span class="detalle-valor">$<?php echo number_format($gestion['monto_venta'], 0, ',', '.'); ?></span>
                         </div>
                         <?php endif; ?>
                         
                         <?php if (!empty($gestion['duracion_llamada'])): ?>
                         <div class="detalle-item">
                             <span class="detalle-label">⏱️ Duración:</span>
                             <span class="detalle-valor"><?php echo htmlspecialchars($gestion['duracion_llamada'] ?? ''); ?> min</span>
                         </div>
                         <?php endif; ?>
                     </div>
                 </div>
                 <?php endif; ?>
                 
                 <?php if (!empty($gestion['proxima_accion']) || !empty($gestion['proxima_fecha'])): ?>
                 <div class="historial-proxima">
                     <h5>📅 Próxima Acción:</h5>
                     <?php if (!empty($gestion['proxima_accion'])): ?>
                     <div class="proxima-accion">
                         <strong>Acción:</strong> <?php echo htmlspecialchars($gestion['proxima_accion'] ?? ''); ?>
                     </div>
                     <?php endif; ?>
                     <?php if (!empty($gestion['proxima_fecha'])): ?>
                     <div class="proxima-fecha">
                         <strong>Fecha:</strong> <?php echo date('d/m/Y H:i', strtotime($gestion['proxima_fecha'])); ?>
                     </div>
                     <?php endif; ?>
                 </div>
                 <?php endif; ?>
                 
                 <div class="historial-comentarios">
                     <strong>💬 Observaciones:</strong><br>
                     <?php echo nl2br(htmlspecialchars($gestion['comentarios'] ?? '')); ?>
                 </div>
             </div>
             <?php endforeach; ?>
         </div>
         <?php endif; ?>
     </div>

     <!-- Modal para Agregar Información Adicional -->
     <div id="modalInfoAdicional" class="modal-overlay">
         <div class="modal-content">
             <div class="modal-header">
                 <h3>📝 Agregar Información Adicional del Cliente</h3>
                 <button type="button" class="modal-close" onclick="cerrarModalInfoAdicional()">&times;</button>
             </div>
             <div class="modal-body">
                 <p><em>Agrega números adicionales, correos o direcciones sin perder la información existente</em></p>
                 
                 <form id="formInfoAdicional">
                     <div class="form-row">
                         <div class="form-group">
                             <label for="nuevo_telefono" class="form-label">Nuevo Teléfono:</label>
                             <input type="tel" name="nuevo_telefono" id="nuevo_telefono" class="form-input" placeholder="Ej: 3001234567">
                         </div>
                         <div class="form-group">
                             <label for="nuevo_celular" class="form-label">Nuevo Celular:</label>
                             <input type="tel" name="nuevo_celular" id="nuevo_celular" class="form-input" placeholder="Ej: 3001234567">
                         </div>
                     </div>
                     
                     <div class="form-row">
                         <div class="form-group">
                             <label for="nuevo_email" class="form-label">Nuevo Email:</label>
                             <input type="email" name="nuevo_email" id="nuevo_email" class="form-input" placeholder="Ej: cliente@email.com">
                         </div>
                         <div class="form-group">
                             <label for="nueva_direccion" class="form-label">Nueva Dirección:</label>
                             <input type="text" name="nueva_direccion" id="nueva_direccion" class="form-input" placeholder="Ej: Calle 123 #45-67">
                         </div>
                     </div>
                     
                     <div class="form-group">
                         <label for="nueva_ciudad" class="form-label">Nueva Ciudad:</label>
                         <input type="text" name="nueva_ciudad" id="nueva_ciudad" class="form-input" placeholder="Ej: Bogotá">
                     </div>
                     
                     <div class="modal-actions">
                         <button type="button" class="btn btn-secondary" onclick="cerrarModalInfoAdicional()">
                             <i class="fas fa-times"></i> Cancelar
                         </button>
                         <button type="submit" class="btn btn-primary">
                             <i class="fas fa-save"></i> Guardar Información
                         </button>
                     </div>
                 </form>
             </div>
         </div>
     </div>

    <script>
        let tipificacionSeleccionada = null;
        let subTipificacionSeleccionada = null;

        // Función para mostrar tipificaciones específicas según el tipo de contacto
        function mostrarTipificacionesEspecificas(tipo) {
            // Ocultar todas las tipificaciones específicas
            document.getElementById('tipificaciones_contactado').style.display = 'none';
            document.getElementById('tipificaciones_no_contactado').style.display = 'none';
            
            // Mostrar la tipificación correspondiente
            if (tipo === 'contactado') {
                document.getElementById('tipificaciones_contactado').style.display = 'block';
            } else if (tipo === 'no-contactado') {
                document.getElementById('tipificaciones_no_contactado').style.display = 'block';
            }
            
            // Limpiar selecciones anteriores
            document.getElementById('sub_tipificacion_contactado').value = '';
            document.getElementById('sub_tipificacion_no_contactado').value = '';
            document.getElementById('sub_tipificacion_hidden').value = '';
            
            // Ocultar acciones específicas
            document.getElementById('accionesEspecificas').classList.remove('show');
            
            // Actualizar la tipificación principal
            tipificacionSeleccionada = tipo;
            document.getElementById('tipificacion_principal').value = tipo;
            
            // Limpiar campos de acciones específicas si existen
            const camposAccion = document.querySelectorAll('#accionContenido input, #accionContenido select, #accionContenido textarea');
            camposAccion.forEach(campo => {
                if (campo.type === 'text' || campo.type === 'email' || campo.type === 'tel' || campo.type === 'number') {
                    campo.value = '';
                } else if (campo.type === 'select-one') {
                    campo.selectedIndex = 0;
                }
            });
        }

        // Función para seleccionar sub-tipificación
        function seleccionarSubTipificacion(valor, tipo) {
            subTipificacionSeleccionada = valor;
            document.getElementById('sub_tipificacion_hidden').value = valor;
            
            // Determinar la acción basada en el valor
            let accion = 'observaciones';
            if (valor === 'INTERESADO' || valor === 'VENTA INGRESADA') {
                accion = valor === 'INTERESADO' ? 'interesado' : 'venta_ingresada';
            } else if (valor === 'VOLVER A LLAMAR') {
                accion = 'agendar';
            }
            
            mostrarAccionesEspecificas(accion, valor);
        }

                 function mostrarAccionesEspecificas(accion, subTipificacion) {
             const accionesDiv = document.getElementById('accionesEspecificas');
             const tituloDiv = document.getElementById('accionTitulo');
             const contenidoDiv = document.getElementById('accionContenido');
             
             accionesDiv.classList.add('show');
             
             if (accion === 'interesado') {
                 tituloDiv.innerHTML = '📝 Cliente Interesado - Información Requerida';
                 contenidoDiv.innerHTML = `
                     <div class="alert alert-success">
                         <strong>¡Excelente!</strong> El cliente está interesado. Completa la información requerida:
                     </div>
                     <div class="form-row">
                         <div class="form-group">
                             <label for="edad" class="form-label">Edad del Cliente:</label>
                             <input type="number" name="edad" id="edad" class="form-input" min="18" max="120" placeholder="Ej: 35" required>
                         </div>
                         <div class="form-group">
                             <label for="num_personas" class="form-label">Número de Personas a Cubrir:</label>
                             <input type="number" name="num_personas" id="num_personas" class="form-input" min="1" max="20" placeholder="Ej: 3" required>
                         </div>
                     </div>
                     <div class="form-row">
                         <div class="form-group">
                             <label for="valor_cotizacion" class="form-label">Valor de la Cotización (COP):</label>
                             <div class="input-group">
                                 <span class="input-prefix">$</span>
                                 <input type="text" name="valor_cotizacion" id="valor_cotizacion" class="form-input" placeholder="Ej: 150.000" required oninput="formatearPesos(this)">
                             </div>
                             <small class="form-help">Formato: 150.000 (sin puntos ni comas)</small>
                         </div>
                         <div class="form-group">
                             <label for="whatsapp_enviado" class="form-label">¿Se envió información por WhatsApp?</label>
                             <select name="whatsapp_enviado" id="whatsapp_enviado" class="form-select" required>
                                 <option value="">Selecciona una opción</option>
                                 <option value="SI">SÍ, se envió información</option>
                                 <option value="NO">NO, no se envió información</option>
                                 <option value="PENDIENTE">PENDIENTE, se enviará después</option>
                             </select>
                         </div>
                     </div>
                 `;
             } else if (accion === 'venta_ingresada') {
                 tituloDiv.innerHTML = '💰 Venta Ingresada - Información Requerida';
                 contenidoDiv.innerHTML = `
                     <div class="alert alert-success">
                         <strong>¡Felicidades!</strong> Venta ingresada exitosamente. Completa la información requerida:
                     </div>
                     <div class="form-row">
                         <div class="form-group">
                             <label for="edad" class="form-label">Edad del Cliente:</label>
                             <input type="number" name="edad" id="edad" class="form-input" min="18" max="120" placeholder="Ej: 35" required>
                         </div>
                         <div class="form-group">
                             <label for="num_personas" class="form-label">Número de Personas a Cubrir:</label>
                             <input type="number" name="num_personas" id="num_personas" class="form-input" min="1" max="20" placeholder="Ej: 3" required>
                         </div>
                     </div>
                     <div class="form-row">
                         <div class="form-group">
                             <label for="monto_venta" class="form-label">Valor de la Venta (COP):</label>
                             <div class="input-group">
                                 <span class="input-prefix">$</span>
                                 <input type="text" name="monto_venta" id="monto_venta" class="form-input" placeholder="Ej: 150.000" required oninput="formatearPesos(this)">
                             </div>
                             <small class="form-help">Formato: 150.000 (sin puntos ni comas)</small>
                         </div>
                         <div class="form-group">
                             <label for="whatsapp_enviado" class="form-label">¿Se envió información por WhatsApp?</label>
                             <select name="whatsapp_enviado" id="whatsapp_enviado" class="form-select" required>
                                 <option value="">Selecciona una opción</option>
                                 <option value="SI">SÍ, se envió información</option>
                                 <option value="NO">NO, no se envió información</option>
                                 <option value="PENDIENTE">PENDIENTE, se enviará después</option>
                             </select>
                         </div>
                     </div>
                 `;
             } else if (accion === 'agendar') {
                 tituloDiv.innerHTML = '📅 Agendar Nueva Llamada';
                 contenidoDiv.innerHTML = `
                     <div class="form-row">
                         <div class="form-group">
                             <label for="fecha_nueva_llamada" class="form-label">Fecha y Hora para Nueva Llamada:</label>
                             <input type="datetime-local" name="fecha_nueva_llamada" id="fecha_nueva_llamada" class="form-input" required>
                         </div>
                         <div class="form-group">
                             <label for="motivo_nueva_llamada" class="form-label">Motivo de la Nueva Llamada:</label>
                             <input type="text" name="motivo_nueva_llamada" id="motivo_nueva_llamada" class="form-input" placeholder="Ej: Seguimiento de propuesta" required>
                         </div>
                     </div>
                 `;
             } else if (accion === 'observaciones') {
                 tituloDiv.innerHTML = '📝 Información Adicional';
                 contenidoDiv.innerHTML = `
                     <div class="alert alert-info">
                         <strong>Nota:</strong> Para esta tipificación, solo necesitas completar las observaciones obligatorias.
                     </div>
                 `;
             }
         }

        // Validación del formulario
        document.getElementById('tipificacionForm').addEventListener('submit', function(e) {
            e.preventDefault(); // Prevenir envío normal del formulario
            
            const tipoContacto = document.getElementById('tipo_contacto').value;
            const subTipificacionContactado = document.getElementById('sub_tipificacion_contactado').value;
            const subTipificacionNoContactado = document.getElementById('sub_tipificacion_no_contactado').value;
            
            if (!tipoContacto) {
                alert('Por favor selecciona si el cliente fue CONTACTADO o NO CONTACTADO.');
                return;
            }
            
            let subTipificacionSeleccionada = '';
            if (tipoContacto === 'contactado') {
                subTipificacionSeleccionada = subTipificacionContactado;
            } else if (tipoContacto === 'no-contactado') {
                subTipificacionSeleccionada = subTipificacionNoContactado;
            }
            
            if (!subTipificacionSeleccionada) {
                alert('Por favor selecciona una sub-tipificación específica.');
                return;
            }
            
            const comentarios = document.getElementById('comentarios').value.trim();
            if (comentarios.length < 10) {
                alert('Las observaciones deben tener al menos 10 caracteres.');
                return;
            }
            
            // Validaciones específicas según la acción
            if (subTipificacionSeleccionada === 'INTERESADO') {
                const edad = document.getElementById('edad')?.value;
                const numPersonas = document.getElementById('num_personas')?.value;
                const valorCotizacion = document.getElementById('valor_cotizacion')?.value;
                const whatsapp = document.getElementById('whatsapp_enviado')?.value;
                
                if (!edad || !numPersonas || !valorCotizacion || !whatsapp) {
                    alert('Para clientes interesados, todos los campos son obligatorios: edad, número de personas, valor cotización y WhatsApp.');
                    return;
                }
            }
            
            if (subTipificacionSeleccionada === 'VENTA INGRESADA') {
                const edad = document.getElementById('edad')?.value;
                const numPersonas = document.getElementById('num_personas')?.value;
                const valorCotizacion = document.getElementById('valor_cotizacion')?.value;
                const whatsapp = document.getElementById('whatsapp_enviado')?.value;
                
                if (!edad || !numPersonas || !valorCotizacion || !whatsapp) {
                    alert('Para ventas ingresadas, todos los campos son obligatorios: edad, número de personas, valor venta y WhatsApp.');
                    return;
                }
            }
            
            if (subTipificacionSeleccionada === 'VOLVER A LLAMAR') {
                const fecha = document.getElementById('fecha_nueva_llamada')?.value;
                const motivo = document.getElementById('motivo_nueva_llamada')?.value;
                
                if (!fecha || !motivo) {
                    alert('Para agendar nueva llamada, fecha y motivo son obligatorios.');
                    return;
                }
            }
            
            // Si pasa todas las validaciones, llamar a la función de guardar
            guardarTipificacion();
        });

                 // Funciones del modal
         function abrirModalInfoAdicional() {
             document.getElementById('modalInfoAdicional').style.display = 'block';
             document.body.style.overflow = 'hidden';
         }
         
         function cerrarModalInfoAdicional() {
             document.getElementById('modalInfoAdicional').style.display = 'none';
             document.body.style.overflow = 'auto';
         }
         
         // Cerrar modal al hacer clic fuera de él
         document.getElementById('modalInfoAdicional').addEventListener('click', function(e) {
             if (e.target === this) {
                 cerrarModalInfoAdicional();
             }
         });
         
         // Manejar envío del formulario de información adicional
         document.getElementById('formInfoAdicional').addEventListener('submit', function(e) {
             e.preventDefault();
             
             // Aquí se puede implementar la lógica para guardar la información adicional
             // Por ahora solo cerramos el modal
             alert('Información adicional guardada exitosamente');
             cerrarModalInfoAdicional();
         });
         
         // Mostrar información del cliente por defecto
         document.addEventListener('DOMContentLoaded', function() {
             // La información del cliente se muestra por defecto
             
             // Verificar si se acaba de guardar una gestión
             const urlParams = new URLSearchParams(window.location.search);
             if (urlParams.get('gestion_guardada') === '1') {
                 mostrarBotonSiguienteCliente();
             }
             
             // Limpiar formulario al cargar la página
             document.getElementById('tipificacionForm').reset();
             
             // Ocultar tipificaciones específicas al inicio
             document.getElementById('tipificaciones_contactado').style.display = 'none';
             document.getElementById('tipificaciones_no_contactado').style.display = 'none';
         });
         
         // Funciones para el modal de cliente nuevo
         function abrirModalClienteNuevo() {
             document.getElementById('modalClienteNuevo').style.display = 'block';
             document.body.style.overflow = 'hidden';
         }
         
         function cerrarModalClienteNuevo() {
             document.getElementById('modalClienteNuevo').style.display = 'none';
             document.body.style.overflow = 'auto';
         }
         
         // Cerrar modal al hacer clic fuera de él
         document.getElementById('modalClienteNuevo').addEventListener('click', function(e) {
             if (e.target === this) {
                 cerrarModalClienteNuevo();
             }
         });
         
         // Manejar envío del formulario de cliente nuevo
         document.getElementById('formClienteNuevo').addEventListener('submit', function(e) {
             e.preventDefault();
             guardarClienteNuevo();
         });
         
         // Función para guardar cliente nuevo
         function guardarClienteNuevo() {
             const formData = new FormData(document.getElementById('formClienteNuevo'));
             
             // Validar campos obligatorios
             const nombre = formData.get('nuevo_nombre').trim();
             const cedula = formData.get('nuevo_cedula').trim();
             const telefono = formData.get('nuevo_telefono').trim();
             
             if (!nombre || !cedula || !telefono) {
                 alert('Los campos Nombre, Cédula y Teléfono son obligatorios.');
                 return;
             }
             
             // Enviar datos al servidor
             fetch('index.php?action=guardar_cliente_nuevo', {
                 method: 'POST',
                 body: formData
             })
             .then(response => response.json())
             .then(data => {
                 if (data.success) {
                     alert('✅ Cliente nuevo guardado exitosamente');
                     cerrarModalClienteNuevo();
                     // Limpiar formulario
                     document.getElementById('formClienteNuevo').reset();
                 } else {
                     alert('❌ Error: ' + (data.message || 'No se pudo guardar el cliente'));
                 }
             })
             .catch(error => {
                 console.error('Error:', error);
                 alert('❌ Error al guardar el cliente nuevo');
             });
         }
         
         // Función para ir al siguiente cliente
         function irAlSiguienteCliente() {
             // Obtener el siguiente cliente de la lista
             fetch('index.php?action=obtener_siguiente_cliente', {
                 method: 'GET'
             })
             .then(response => response.json())
             .then(data => {
                 if (data.success && data.siguiente_cliente) {
                     // Redirigir al siguiente cliente
                     window.location.href = 'index.php?action=gestionar_cliente&id=' + data.siguiente_cliente.id;
                 } else {
                     alert('No hay más clientes en tu lista. ¡Excelente trabajo!');
                     window.location.href = 'index.php?action=mis_tareas';
                 }
             })
             .catch(error => {
                 console.error('Error:', error);
                 alert('Error al obtener el siguiente cliente');
             });
         }
         

         
         // Función para formatear pesos colombianos
         function formatearPesos(input) {
             // Remover todos los caracteres no numéricos
             let valor = input.value.replace(/\D/g, '');
             
             // Si no hay valor, limpiar el campo
             if (!valor) {
                 input.value = '';
                 return;
             }
             
             // Convertir a número y formatear
             let numero = parseInt(valor);
             if (isNaN(numero)) {
                 input.value = '';
                 return;
             }
             
             // Formatear con separadores de miles
             let formateado = numero.toLocaleString('es-CO');
             input.value = formateado;
         }
         
         // Función para guardar tipificación
         function guardarTipificacion() {
             console.log('🚀 Iniciando guardado de tipificación...');
             
             const formData = new FormData(document.getElementById('tipificacionForm'));
             
             // Obtener valores de los nuevos dropdowns
             const tipoContacto = document.getElementById('tipo_contacto').value;
             const subTipificacionContactado = document.getElementById('sub_tipificacion_contactado').value;
             const subTipificacionNoContactado = document.getElementById('sub_tipificacion_no_contactado').value;
             const comentarios = formData.get('comentarios');
             
             let subTipificacionSeleccionada = '';
             if (tipoContacto === 'contactado') {
                 subTipificacionSeleccionada = subTipificacionContactado;
             } else if (tipoContacto === 'no-contactado') {
                 subTipificacionSeleccionada = subTipificacionNoContactado;
             }
             
             console.log('📊 Datos a enviar:', { 
                 tipoContacto, 
                 subTipificacionSeleccionada, 
                 comentarios,
                 clienteId: formData.get('cliente_id')
             });
             
             // Validar campos obligatorios
             if (!tipoContacto) {
                 alert('Por favor selecciona si el cliente fue CONTACTADO o NO CONTACTADO.');
                 return;
             }
             
             if (!subTipificacionSeleccionada) {
                 alert('Por favor selecciona una sub-tipificación específica.');
                 return;
             }
             
             if (!comentarios || comentarios.trim() === '') {
                 alert('Por favor agrega comentarios sobre la gestión.');
                 return;
             }
             
             // Agregar valores al FormData
             formData.set('tipificacion', tipoContacto);
             formData.set('sub_tipificacion', subTipificacionSeleccionada);
             
             console.log('📤 Enviando formulario...');
             
             // Enviar formulario
             fetch('index.php?action=guardar_tipificacion', {
                 method: 'POST',
                 body: formData
             })
             .then(response => {
                 console.log('📥 Respuesta recibida:', response);
                 return response.json();
             })
             .then(data => {
                 console.log('📋 Datos de respuesta:', data);
                 if (data.success) {
                     alert('✅ Tipificación guardada exitosamente');
                     // Mostrar botón de siguiente cliente
                     mostrarBotonSiguienteCliente();
                     // Limpiar formulario
                     document.getElementById('tipificacionForm').reset();
                     // Ocultar botones principales
                     document.querySelector('.btn-container').style.display = 'none';
                 } else {
                     alert('❌ Error: ' + (data.message || 'No se pudo guardar la tipificación'));
                 }
             })
             .catch(error => {
                 console.error('❌ Error en fetch:', error);
                 alert('❌ Error al guardar la tipificación: ' + error.message);
             });
         }
         
         // Función para mostrar botón de siguiente cliente después de guardar
         function mostrarBotonSiguienteCliente() {
             console.log('🔍 Mostrando botón de siguiente cliente...');
             
             const botonSiguiente = document.getElementById('btnSiguienteCliente');
             if (botonSiguiente) {
                 botonSiguiente.style.display = 'block';
                 console.log('✅ Botón de siguiente cliente mostrado');
             } else {
                 console.error('❌ No se encontró el botón de siguiente cliente');
             }
             
             // Ocultar botones principales (solo los de acción, no el de siguiente cliente)
             const botonesPrincipales = document.querySelector('.btn-container');
             if (botonesPrincipales) {
                 botonesPrincipales.style.display = 'none';
                 console.log('✅ Botones principales ocultados');
             }
         }
         
         // Función de prueba para verificar que el botón funciona
         function probarBotonSiguiente() {
             console.log('🧪 Probando botón de siguiente cliente...');
             mostrarBotonSiguienteCliente();
         }
    </script>
     
     <!-- Modal para Guardar Cliente Nuevo -->
     <div id="modalClienteNuevo" class="modal-overlay">
         <div class="modal-content">
             <div class="modal-header">
                 <h3>👤 Guardar Cliente Nuevo</h3>
                 <button type="button" class="modal-close" onclick="cerrarModalClienteNuevo()">&times;</button>
             </div>
             <div class="modal-body">
                 <p><em>Durante la llamada, un cliente nuevo se interesó. Completa sus datos para guardarlo en la base de datos.</em></p>
                 
                 <form id="formClienteNuevo">
                     <div class="form-row">
                         <div class="form-group">
                             <label for="nuevo_nombre" class="form-label">Nombre Completo: <span class="required">*</span></label>
                             <input type="text" name="nuevo_nombre" id="nuevo_nombre" class="form-input" placeholder="Ej: Juan Pérez" required>
                         </div>
                         <div class="form-group">
                             <label for="nuevo_cedula" class="form-label">Cédula: <span class="required">*</span></label>
                             <input type="text" name="nuevo_cedula" id="nuevo_cedula" class="form-input" placeholder="Ej: 12345678" required>
                         </div>
                     </div>
                     
                     <div class="form-row">
                         <div class="form-group">
                             <label for="nuevo_telefono" class="form-label">Teléfono: <span class="required">*</span></label>
                             <input type="tel" name="nuevo_telefono" id="nuevo_telefono" class="form-input" placeholder="Ej: 3001234567" required>
                         </div>
                         <div class="form-group">
                             <label for="nuevo_celular" class="form-label">Celular:</label>
                             <input type="tel" name="nuevo_celular" id="nuevo_celular" class="form-input" placeholder="Ej: 3001234567">
                         </div>
                     </div>
                     
                     <div class="form-row">
                         <div class="form-group">
                             <label for="nuevo_email" class="form-label">Email:</label>
                             <input type="email" name="nuevo_email" id="nuevo_email" class="form-input" placeholder="Ej: juan@email.com">
                         </div>
                         <div class="form-group">
                             <label for="nuevo_ciudad" class="form-label">Ciudad:</label>
                             <input type="text" name="nuevo_ciudad" id="nuevo_ciudad" class="form-input" placeholder="Ej: Bogotá">
                         </div>
                     </div>
                     
                     <div class="form-group">
                         <label for="nuevo_observaciones" class="form-label">Observaciones:</label>
                         <textarea name="nuevo_observaciones" id="nuevo_observaciones" class="form-textarea" placeholder="¿Cómo se enteró del servicio? ¿Qué le interesa?"></textarea>
                     </div>
                     
                     <div class="btn-container">
                         <button type="submit" class="btn btn-success">
                             <i class="fas fa-save"></i> Guardar Cliente Nuevo
                         </button>
                         <button type="button" class="btn btn-secondary" onclick="cerrarModalClienteNuevo()">
                             <i class="fas fa-times"></i> Cancelar
                         </button>
                     </div>
                 </form>
             </div>
         </div>
     </div>
</body>
</html>
