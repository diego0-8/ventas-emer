<?php
// Archivo: views/gestion_cargas_integrada.php
// Vista integrada para gestionar cargas de archivos CSV
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <?php include 'views/shared_styles.php'; ?>
    <style>
        .upload-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .upload-option {
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: white;
        }
        
        .upload-option:hover {
            border-color: #007bff;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 123, 255, 0.15);
        }
        
        .upload-option.selected {
            border-color: #007bff;
            background: #f8f9ff;
        }
        
        .upload-option h3 {
            margin: 0 0 15px 0;
            color: #333;
        }
        
        .upload-option .icon {
            font-size: 48px;
            margin-bottom: 15px;
        }
        
        .upload-option.consolidada .icon {
            color: #28a745;
        }
        
        .upload-option.nueva .icon {
            color: #007bff;
        }
        
        .upload-option p {
            color: #666;
            margin: 0;
        }
        
        .upload-form {
            display: none;
            margin-top: 30px;
        }
        
        .upload-form.active {
            display: block;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
        }
        
        .file-upload-area {
            border: 2px dashed #dee2e6;
            border-radius: 8px;
            padding: 40px 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background-color: #f8f9fa;
        }
        
        .file-upload-area:hover {
            border-color: #007bff;
            background-color: #e3f2fd;
        }
        
        .file-upload-area.dragover {
            border-color: #007bff;
            background-color: #e3f2fd;
            transform: scale(1.02);
        }
        
        .file-info {
            display: none;
            background-color: #e8f5e8;
            border: 1px solid #28a745;
            border-radius: 8px;
            padding: 15px;
            margin-top: 15px;
        }
        
        .form-actions {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
        }
        
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background: #007bff;
            color: white;
        }
        
        .btn-primary:hover {
            background: #0056b3;
            transform: translateY(-1px);
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #545b62;
        }
        
        .btn-success {
            background: #28a745;
            color: white;
        }
        
        .btn-success:hover {
            background: #1e7e34;
        }
        
        .existing-bases {
            margin-top: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        
        .existing-bases h4 {
            margin: 0 0 15px 0;
            color: #333;
        }
        
        .base-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .base-item {
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            padding: 10px 15px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .base-item:hover {
            border-color: #007bff;
            background: #f8f9ff;
        }
        
        .base-item.selected {
            border-color: #007bff;
            background: #e3f2fd;
        }
        
        /* Estilos para el instructivo */
        .instructivo {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
            border-left: 4px solid #007bff;
        }
        
        .instructivo h3 {
            color: #007bff;
            margin: 0 0 15px 0;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .instructivo-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-top: 20px;
        }
        
        .instructivo-section {
            background: white;
            border-radius: 8px;
            padding: 20px;
            border: 1px solid #e9ecef;
        }
        
        .instructivo-section h4 {
            color: #333;
            margin: 0 0 15px 0;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .campo-obligatorio {
            color: #dc3545;
            font-weight: bold;
        }
        
        .campo-opcional {
            color: #6c757d;
        }
        
        .ejemplo-csv {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            padding: 15px;
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
            margin-top: 10px;
            overflow-x: auto;
        }
        
        .ejemplo-csv .header {
            font-weight: bold;
            color: #007bff;
            border-bottom: 1px solid #dee2e6;
            padding-bottom: 5px;
            margin-bottom: 10px;
        }
        
        .ejemplo-csv .row {
            margin-bottom: 5px;
        }
        
        .notas-importantes {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 6px;
            padding: 15px;
            margin-top: 15px;
        }
        
        .notas-importantes h5 {
            color: #856404;
            margin: 0 0 10px 0;
            font-size: 1rem;
        }
        
        .notas-importantes ul {
            margin: 0;
            padding-left: 20px;
        }
        
        .notas-importantes li {
            color: #856404;
            margin-bottom: 5px;
        }
        
        @media (max-width: 768px) {
            .instructivo-content {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php 
    include 'views/shared_navbar.php';
    echo getNavbar('Gestión de Cargas', $_SESSION['user_role'] ?? ''); 
    ?>
    
    <div class="container">
        <div class="page-header">
            <h1><?php echo htmlspecialchars($page_title); ?></h1>
            <p class="page-description">Gestiona tus bases de datos de clientes subiendo archivos CSV</p>
        </div>

        <?php if (!empty($error_message)): ?>
            <div class="alert alert-error">
                <strong>Error:</strong> <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success">
                <strong>Éxito:</strong> <?php echo htmlspecialchars($success_message); ?>
            </div>
        <?php endif; ?>

        <!-- Instructivo de estructura del archivo CSV -->
        <div class="instructivo">
            <h3>
                <i class="fas fa-info-circle"></i>
                📋 Instructivo: Estructura del Archivo CSV
            </h3>
            <p>Antes de subir tu archivo CSV, asegúrate de que tenga la estructura correcta. El sistema requiere ciertos campos obligatorios y acepta otros opcionales.</p>
            
            <div class="instructivo-content">
                <div class="instructivo-section">
                    <h4>
                        <i class="fas fa-exclamation-triangle"></i>
                        Campos Obligatorios
                    </h4>
                    <ul>
                        <li><span class="campo-obligatorio">nombre</span> - Nombre completo del cliente</li>
                        <li><span class="campo-obligatorio">cedula</span> - Número de cédula (sin puntos ni guiones)</li>
                        <li><span class="campo-obligatorio">telefono</span> - Número de teléfono principal</li>
                    </ul>
                    
                    <h4 style="margin-top: 20px;">
                        <i class="fas fa-plus-circle"></i>
                        Campos Opcionales
                    </h4>
                    <ul>
                        <li><span class="campo-opcional">celular2</span> - Número de celular secundario</li>
                        <li><span class="campo-opcional">email</span> - Correo electrónico</li>
                        <li><span class="campo-opcional">ciudad</span> - Ciudad de residencia</li>
                        <li><span class="campo-opcional">direccion</span> - Dirección completa</li>
                        <li><span class="campo-opcional">edad</span> - Edad del cliente</li>
                        <li><span class="campo-opcional">genero</span> - Género (M/F)</li>
                    </ul>
                </div>
                
                <div class="instructivo-section">
                    <h4>
                        <i class="fas fa-table"></i>
                        Ejemplo de Estructura
                    </h4>
                    <div class="ejemplo-csv">
                        <div class="header">nombre,cedula,telefono,celular2,email,ciudad</div>
                        <div class="row">Juan Pérez,12345678,3001234567,3007654321,juan@email.com,Bogotá</div>
                        <div class="row">María García,87654321,3009876543,,maria@email.com,Medellín</div>
                        <div class="row">Carlos López,11223344,3005555555,3006666666,,Cali</div>
                    </div>
                    
                    <h4 style="margin-top: 20px;">
                        <i class="fas fa-file-csv"></i>
                        Formato del Archivo
                    </h4>
                    <ul>
                        <li>Formato: <strong>CSV (Comma Separated Values)</strong></li>
                        <li>Codificación: <strong>UTF-8</strong></li>
                        <li>Separador: <strong>Coma (,)</strong></li>
                        <li>Primera fila: <strong>Encabezados de columnas</strong></li>
                    </ul>
                </div>
            </div>
            
            
        </div>

        <!-- Opciones de carga -->
        <div class="upload-options">
            <div class="upload-option consolidada" onclick="selectUploadOption('consolidada')">
                <div class="icon">📊</div>
                <h3>Agregar a Base Consolidada</h3>
                <p>Agrega clientes a la base de datos principal existente</p>
            </div>
            
            <div class="upload-option nueva" onclick="selectUploadOption('nueva')">
                <div class="icon">🗄️</div>
                <h3>Crear Nueva Base de Datos</h3>
                <p>Crea una nueva base de datos independiente con nombre personalizado</p>
            </div>
        </div>

        <!-- Formulario para base consolidada -->
        <div class="upload-form" id="formConsolidada">
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-database"></i> Agregar a Base Consolidada</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="index.php?action=upload_excel" enctype="multipart/form-data" id="formConsolidadaForm">
                        <input type="hidden" name="action" value="consolidada">
                        
                        <div class="form-group">
                            <label>Archivo CSV *</label>
                            <div class="file-upload-area" id="fileUploadAreaConsolidada" onclick="document.getElementById('archivo_excel_consolidada').click()">
                                <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                <h5>Arrastra y suelta tu archivo CSV aquí</h5>
                                <p class="text-muted">o haz clic para seleccionar archivo</p>
                                <small class="text-muted">Formatos soportados: .csv</small>
                            </div>
                            <input type="file" id="archivo_excel_consolidada" name="archivo_excel" 
                                   accept=".csv" style="display: none;" required>
                            <div class="file-info" id="fileInfoConsolidada">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span id="fileNameConsolidada"></span>
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeFileConsolidada()">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <a href="index.php?action=list_cargas" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Volver
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-upload"></i> Agregar a Base Consolidada
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Formulario para nueva base de datos -->
        <div class="upload-form" id="formNueva">
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-database"></i> Crear Nueva Base de Datos</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="index.php?action=crear_nueva_base" enctype="multipart/form-data" id="formNuevaForm">
                        <input type="hidden" name="action" value="nueva_base">
                        
                        <div class="form-group">
                            <label for="nombre_base_datos">Nombre de la Base de Datos *</label>
                            <input type="text" id="nombre_base_datos" name="nombre_base_datos" 
                                   class="form-control" 
                                   placeholder="Ej: Clientes Enero 2024, Campaña Navidad, etc."
                                   maxlength="100" required>
                            <small class="form-help">Asigna un nombre descriptivo para identificar esta base de datos</small>
                        </div>
                        
                        <div class="form-group">
                            <label>Archivo CSV *</label>
                            <div class="file-upload-area" id="fileUploadAreaNueva" onclick="document.getElementById('archivo_excel_nueva').click()">
                                <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                <h5>Arrastra y suelta tu archivo CSV aquí</h5>
                                <p class="text-muted">o haz clic para seleccionar archivo</p>
                                <small class="text-muted">Formatos soportados: .csv</small>
                            </div>
                            <input type="file" id="archivo_excel_nueva" name="archivo_excel_nueva" 
                                   accept=".csv" style="display: none;" required>
                            <div class="file-info" id="fileInfoNueva">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span id="fileNameNueva"></span>
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeFileNueva()">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <a href="index.php?action=list_cargas" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Volver
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-database"></i> Crear Nueva Base de Datos
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Mostrar bases existentes si hay -->
        <?php if (!empty($cargas)): ?>
        <div class="existing-bases">
            <h4><i class="fas fa-database"></i> Bases de Datos Existentes</h4>
            <div class="base-list">
                <?php foreach ($cargas as $carga): ?>
                <div class="base-item" onclick="selectExistingBase(<?php echo $carga['id']; ?>, '<?php echo htmlspecialchars($carga['nombre_cargue']); ?>')">
                    <strong><?php echo htmlspecialchars($carga['nombre_cargue']); ?></strong>
                    <br>
                    <small><?php echo date('d/m/Y H:i', strtotime($carga['fecha_cargue'])); ?></small>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <script>
        let selectedOption = null;
        let selectedBaseId = null;

        function selectUploadOption(option) {
            // Remover selección anterior
            document.querySelectorAll('.upload-option').forEach(el => el.classList.remove('selected'));
            document.querySelectorAll('.upload-form').forEach(el => el.classList.remove('active'));
            
            // Seleccionar nueva opción
            document.querySelector(`.upload-option.${option}`).classList.add('selected');
            document.getElementById(`form${option.charAt(0).toUpperCase() + option.slice(1)}`).classList.add('active');
            
            selectedOption = option;
        }

        function selectExistingBase(baseId, baseName) {
            selectedBaseId = baseId;
            document.querySelectorAll('.base-item').forEach(el => el.classList.remove('selected'));
            event.target.closest('.base-item').classList.add('selected');
            
            // Actualizar información en el formulario de base consolidada
            if (selectedOption === 'consolidada') {
                const form = document.getElementById('formConsolidadaForm');
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'base_destino_id';
                input.value = baseId;
                form.appendChild(input);
            }
        }

        // Drag and drop para base consolidada
        const fileUploadAreaConsolidada = document.getElementById('fileUploadAreaConsolidada');
        const fileInputConsolidada = document.getElementById('archivo_excel_consolidada');
        const fileInfoConsolidada = document.getElementById('fileInfoConsolidada');
        const fileNameConsolidada = document.getElementById('fileNameConsolidada');

        fileUploadAreaConsolidada.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.classList.add('dragover');
        });

        fileUploadAreaConsolidada.addEventListener('dragleave', function(e) {
            e.preventDefault();
            this.classList.remove('dragover');
        });

        fileUploadAreaConsolidada.addEventListener('drop', function(e) {
            e.preventDefault();
            this.classList.remove('dragover');
            const files = e.dataTransfer.files;
            handleFilesConsolidada(files);
        });

        fileInputConsolidada.addEventListener('change', function(e) {
            handleFilesConsolidada(e.target.files);
        });

        function handleFilesConsolidada(files) {
            if (files.length > 0) {
                const file = files[0];
                displayFileInfoConsolidada(file);
            }
        }

        function displayFileInfoConsolidada(file) {
            fileNameConsolidada.textContent = file.name;
            fileInfoConsolidada.style.display = 'block';
            fileUploadAreaConsolidada.style.display = 'none';
        }

        function removeFileConsolidada() {
            fileInputConsolidada.value = '';
            fileInfoConsolidada.style.display = 'none';
            fileUploadAreaConsolidada.style.display = 'block';
        }

        // Drag and drop para nueva base
        const fileUploadAreaNueva = document.getElementById('fileUploadAreaNueva');
        const fileInputNueva = document.getElementById('archivo_excel_nueva');
        const fileInfoNueva = document.getElementById('fileInfoNueva');
        const fileNameNueva = document.getElementById('fileNameNueva');

        fileUploadAreaNueva.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.classList.add('dragover');
        });

        fileUploadAreaNueva.addEventListener('dragleave', function(e) {
            e.preventDefault();
            this.classList.remove('dragover');
        });

        fileUploadAreaNueva.addEventListener('drop', function(e) {
            e.preventDefault();
            this.classList.remove('dragover');
            const files = e.dataTransfer.files;
            handleFilesNueva(files);
        });

        fileInputNueva.addEventListener('change', function(e) {
            handleFilesNueva(e.target.files);
        });

        function handleFilesNueva(files) {
            if (files.length > 0) {
                const file = files[0];
                displayFileInfoNueva(file);
            }
        }

        function displayFileInfoNueva(file) {
            fileNameNueva.textContent = file.name;
            fileInfoNueva.style.display = 'block';
            fileUploadAreaNueva.style.display = 'none';
        }

        function removeFileNueva() {
            fileInputNueva.value = '';
            fileInfoNueva.style.display = 'none';
            fileUploadAreaNueva.style.display = 'block';
        }

        // Validación de formularios
        document.getElementById('formConsolidadaForm').addEventListener('submit', function(e) {
            if (!fileInputConsolidada.files.length) {
                e.preventDefault();
                alert('Por favor selecciona un archivo CSV');
                return;
            }
        });

        document.getElementById('formNuevaForm').addEventListener('submit', function(e) {
            const nombre = document.getElementById('nombre_base_datos').value.trim();
            if (!nombre) {
                e.preventDefault();
                alert('Por favor ingresa un nombre para la base de datos');
                return;
            }
            if (!fileInputNueva.files.length) {
                e.preventDefault();
                alert('Por favor selecciona un archivo CSV');
                return;
            }
        });
    </script>
</body>
</html>
