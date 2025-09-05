<?php
// Archivo: views/upload_excel_form.php
// Vista para subir archivos Excel con datos de clientes.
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
    echo getNavbar('Cargues Archivo', $_SESSION['user_role'] ?? ''); 
    ?>
    
    <div class="container">
        <div class="page-header">
            <h1><?php echo htmlspecialchars($page_title); ?></h1>
            <p class="page-description">Sube un archivo Excel con datos de clientes para gestionar</p>
        </div>

        <?php if (!empty($error_message)): ?>
            <div class="alert alert-error">
                <strong>Error:</strong> <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <div class="upload-section">
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-upload"></i> Subir Archivo Excel</h2>
                </div>
                <div class="card-body">
                    <form method="POST" action="" enctype="multipart/form-data" class="upload-form" id="uploadForm">
                        <div class="form-group">
                            <label for="nombre_cargue">Nombre de la Carga <span class="required">*</span></label>
                            <input type="text" id="nombre_cargue" name="nombre_cargue" 
                                   required class="form-control" 
                                   placeholder="Ej: Clientes Enero 2024"
                                   maxlength="100">
                            <small class="form-help">Asigna un nombre descriptivo para identificar esta carga</small>
                        </div>

                        <div class="form-group">
                            <label for="archivo_excel">Archivo Excel <span class="required">*</span></label>
                            <div class="file-upload-area" id="fileUploadArea">
                                <div class="upload-icon">
                                    <i class="fas fa-file-excel"></i>
                                </div>
                                <div class="upload-text">
                                    <p><strong>Haz clic aquí</strong> o arrastra tu archivo Excel</p>
                                    <p class="file-types">Formatos soportados: .xlsx, .xls</p>
                                    <p class="file-size">Tamaño máximo: 50MB</p>
                                </div>
                                <input type="file" id="archivo_excel" name="archivo_excel" 
                                       accept=".xlsx,.xls" required class="file-input">
                            </div>
                            <div class="file-info" id="fileInfo" style="display: none;">
                                <div class="selected-file">
                                    <i class="fas fa-check-circle"></i>
                                    <span id="fileName"></span>
                                    <button type="button" class="remove-file" onclick="removeFile()">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="requirements-section">
                            <h3><i class="fas fa-info-circle"></i> Requisitos del Archivo</h3>
                            <div class="requirements-grid">
                                <div class="requirement-item">
                                    <div class="requirement-icon">
                                        <i class="fas fa-table"></i>
                                    </div>
                                    <div class="requirement-content">
                                        <h4>Estructura de Columnas</h4>
                                        <p>El archivo debe tener exactamente estas columnas en este orden:</p>
                                        <div class="columns-list">
                                            <span class="column">A: NOMBRE</span>
                                            <span class="column">B: Cedula</span>
                                            <span class="column">C: TEL_CONTRATANTE</span>
                                            <span class="column">D: TELEFONO</span>
                                            <span class="column">E: ciudad</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="requirement-item">
                                    <div class="requirement-icon">
                                        <i class="fas fa-list-ol"></i>
                                    </div>
                                    <div class="requirement-content">
                                        <h4>Formato de Datos</h4>
                                        <ul>
                                            <li>La primera fila debe ser el encabezado</li>
                                            <li>Los datos deben comenzar desde la fila 2</li>
                                            <li>No debe haber filas vacías entre los datos</li>
                                            <li>La cédula debe contener solo números</li>
                                        </ul>
                                    </div>
                                </div>
                                
                                <div class="requirement-item">
                                    <div class="requirement-icon">
                                        <i class="fas fa-download"></i>
                                    </div>
                                    <div class="requirement-content">
                                        <h4>Plantilla de Ejemplo</h4>
                                        <p>Descarga una plantilla con el formato correcto:</p>
                                        <a href="#" class="btn btn-outline-primary btn-sm" onclick="downloadTemplate()">
                                            <i class="fas fa-download"></i> Descargar Plantilla
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-actions">
                            <a href="index.php?action=list_cargas" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Volver
                            </a>
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="fas fa-upload"></i> Subir Archivo
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="help-section">
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-question-circle"></i> ¿Necesitas Ayuda?</h3>
                </div>
                <div class="card-body">
                    <div class="help-content">
                        <div class="help-item">
                            <i class="fas fa-lightbulb"></i>
                            <div>
                                <h4>Consejo</h4>
                                <p>Antes de subir tu archivo, asegúrate de que no tenga filas vacías y que los números de teléfono estén en formato internacional.</p>
                            </div>
                        </div>
                        <div class="help-item">
                            <i class="fas fa-exclamation-triangle"></i>
                            <div>
                                <h4>Importante</h4>
                                <p>El proceso puede tomar varios minutos para archivos grandes. No cierres la página hasta que se complete la carga.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Drag and drop functionality
        const fileUploadArea = document.getElementById('fileUploadArea');
        const fileInput = document.getElementById('archivo_excel');
        const fileInfo = document.getElementById('fileInfo');
        const fileName = document.getElementById('fileName');
        const submitBtn = document.getElementById('submitBtn');

        // Prevent default drag behaviors
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            fileUploadArea.addEventListener(eventName, preventDefaults, false);
            document.body.addEventListener(eventName, preventDefaults, false);
        });

        // Highlight drop area when item is dragged over it
        ['dragenter', 'dragover'].forEach(eventName => {
            fileUploadArea.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            fileUploadArea.addEventListener(eventName, unhighlight, false);
        });

        // Handle dropped files
        fileUploadArea.addEventListener('drop', handleDrop, false);

        // Handle file selection
        fileInput.addEventListener('change', handleFileSelect);

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        function highlight(e) {
            fileUploadArea.classList.add('drag-over');
        }

        function unhighlight(e) {
            fileUploadArea.classList.remove('drag-over');
        }

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            handleFiles(files);
        }

        function handleFileSelect(e) {
            const files = e.target.files;
            handleFiles(files);
        }

        function handleFiles(files) {
            if (files.length > 0) {
                const file = files[0];
                if (validateFile(file)) {
                    displayFileInfo(file);
                    fileInput.files = files;
                }
            }
        }

        function validateFile(file) {
            const allowedTypes = [
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'application/vnd.ms-excel'
            ];
            
            if (!allowedTypes.includes(file.type)) {
                alert('Por favor, selecciona un archivo Excel válido (.xlsx o .xls)');
                return false;
            }
            
            const maxSize = 50 * 1024 * 1024; // 50MB
            if (file.size > maxSize) {
                alert('El archivo es demasiado grande. El tamaño máximo permitido es 50MB.');
                return false;
            }
            
            return true;
        }

        function displayFileInfo(file) {
            fileName.textContent = file.name;
            fileInfo.style.display = 'block';
            fileUploadArea.style.display = 'none';
        }

        function removeFile() {
            fileInput.value = '';
            fileInfo.style.display = 'none';
            fileUploadArea.style.display = 'flex';
        }

        function downloadTemplate() {
            // Crear una plantilla de ejemplo
            const template = [
                ['NOMBRE', 'Cedula', 'TEL_CONTRATANTE', 'TELEFONO', 'ciudad'],
                ['Juan Pérez', '12345678', '3001234567', '3001234567', 'Bogotá'],
                ['María García', '87654321', '3007654321', '3007654321', 'Medellín'],
                ['Carlos López', '11223344', '3001122334', '3001122334', 'Cali']
            ];
            
            let csvContent = "data:text/csv;charset=utf-8,";
            template.forEach(row => {
                csvContent += row.join(",") + "\r\n";
            });
            
            const encodedUri = encodeURI(csvContent);
            const link = document.createElement("a");
            link.setAttribute("href", encodedUri);
            link.setAttribute("download", "plantilla_clientes.csv");
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        // Form validation
        document.getElementById('uploadForm').addEventListener('submit', function(e) {
            const nombreCargue = document.getElementById('nombre_cargue').value.trim();
            const archivo = document.getElementById('archivo_excel').files[0];
            
            if (!nombreCargue) {
                e.preventDefault();
                alert('Por favor, ingresa un nombre para la carga.');
                return false;
            }
            
            if (!archivo) {
                e.preventDefault();
                alert('Por favor, selecciona un archivo Excel.');
                return false;
            }
            
            // Show loading state
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Procesando...';
            submitBtn.disabled = true;
        });
    </script>

    <style>
        .upload-section {
            margin-bottom: 30px;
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
        
        .file-upload-area:hover,
        .file-upload-area.drag-over {
            border-color: #007bff;
            background-color: #e3f2fd;
        }
        
        .upload-icon {
            font-size: 48px;
            color: #6c757d;
            margin-bottom: 15px;
        }
        
        .upload-text p {
            margin: 5px 0;
            color: #6c757d;
        }
        
        .upload-text .file-types {
            font-size: 14px;
            color: #6c757d;
        }
        
        .upload-text .file-size {
            font-size: 12px;
            color: #adb5bd;
        }
        
        .file-input {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }
        
        .file-info {
            margin-top: 15px;
        }
        
        .selected-file {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px;
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            border-radius: 6px;
            color: #155724;
        }
        
        .remove-file {
            background: none;
            border: none;
            color: #721c24;
            cursor: pointer;
            padding: 5px;
            border-radius: 4px;
            transition: background-color 0.2s;
        }
        
        .remove-file:hover {
            background-color: #f8d7da;
        }
        
        .requirements-section {
            margin: 30px 0;
        }
        
        .requirements-section h3 {
            color: #495057;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .requirements-grid {
            display: grid;
            gap: 20px;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        }
        
        .requirement-item {
            display: flex;
            gap: 15px;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 8px;
            border: 1px solid #e9ecef;
        }
        
        .requirement-icon {
            font-size: 24px;
            color: #007bff;
            width: 40px;
            text-align: center;
        }
        
        .requirement-content h4 {
            margin: 0 0 10px 0;
            color: #495057;
        }
        
        .requirement-content p {
            margin: 0 0 10px 0;
            color: #6c757d;
            font-size: 14px;
        }
        
        .columns-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 10px;
        }
        
        .column {
            background-color: #e9ecef;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-family: 'Courier New', monospace;
            color: #495057;
        }
        
        .requirement-content ul {
            margin: 10px 0;
            padding-left: 20px;
            color: #6c757d;
            font-size: 14px;
        }
        
        .requirement-content li {
            margin-bottom: 5px;
        }
        
        .help-section {
            margin-top: 30px;
        }
        
        .help-content {
            display: grid;
            gap: 20px;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        }
        
        .help-item {
            display: flex;
            gap: 15px;
            align-items: flex-start;
        }
        
        .help-item i {
            font-size: 20px;
            color: #ffc107;
            margin-top: 2px;
        }
        
        .help-item h4 {
            margin: 0 0 8px 0;
            color: #495057;
        }
        
        .help-item p {
            margin: 0;
            color: #6c757d;
            font-size: 14px;
            line-height: 1.5;
        }
        
        @media (max-width: 768px) {
            .requirements-grid {
                grid-template-columns: 1fr;
            }
            
            .help-content {
                grid-template-columns: 1fr;
            }
            
            .file-upload-area {
                padding: 30px 15px;
            }
            
            .upload-icon {
                font-size: 36px;
            }
        }
    </style>
</body>
</html>
