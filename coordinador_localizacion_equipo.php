<?php
// Archivo: views/coordinador_localizacion_equipo.php
// Vista para mostrar la localización y distribución del equipo
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <?php require_once 'shared_styles.php'; ?>
    <style>
        /* Estilos para el modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.4);
        }
        
        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 0;
            border: none;
            width: 90%;
            max-width: 1200px;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-height: 90vh;
            overflow: hidden;
        }
        
        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 25px;
            border-radius: 16px 16px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-title {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 600;
        }
        
        .close {
            color: white;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            line-height: 1;
        }
        
        .close:hover {
            opacity: 0.7;
        }
        
        .modal-body {
            padding: 25px;
            max-height: calc(90vh - 100px);
            overflow-y: auto;
        }
        
        .loading {
            text-align: center;
            padding: 40px;
            color: #6b7280;
        }
        
        .loading p {
            margin: 0;
            font-size: 1.1rem;
        }
        
        /* Estilos para la tabla de clientes */
        .tabla-clientes {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .tabla-clientes th,
        .tabla-clientes td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .tabla-clientes th {
            background: #f8fafc;
            font-weight: 600;
            color: #374151;
            font-size: 0.9rem;
        }
        
        .tabla-clientes td {
            color: #6b7280;
            font-size: 0.9rem;
        }
        
        .tabla-clientes tr:hover {
            background: #f9fafb;
        }
        
        .no-data {
            text-align: center;
            padding: 40px;
            color: #6b7280;
            font-style: italic;
        }
        
        /* Estilos para la paginación */
        .paginacion {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 20px;
            gap: 10px;
        }
        
        .btn-pagina {
            padding: 8px 12px;
            border: 1px solid #d1d5db;
            background: white;
            color: #374151;
            cursor: pointer;
            border-radius: 6px;
            font-size: 0.9rem;
        }
        
        .btn-pagina:hover {
            background: #f3f4f6;
        }
        
        .btn-pagina.active {
            background: #3b82f6;
            color: white;
            border-color: #3b82f6;
        }
        
        .btn-pagina:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .info-paginacion {
            color: #6b7280;
            font-size: 0.9rem;
            margin: 0 15px;
        }
    </style>
</head>
<body>
    <?php 
    require_once 'shared_navbar.php';
    echo getNavbar('Localización', $_SESSION['user_role'] ?? '');
    ?>
    
    <div class="main-container">
        <!-- Encabezado -->
        <div class="card">
            <div class="card-header">
                🗺️ Localización del Equipo
            </div>
            <div class="card-body">
                <h2>Distribución y Ubicación del Equipo</h2>
                <p>Información sobre la distribución de clientes, cargas de Excel y asignaciones del equipo.</p>
            </div>
        </div>
        
        <!-- Estadísticas de distribución -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_cargas ?? 0; ?></div>
                <div class="stat-label">Total Cargas</div>
                <p class="mt-20">Archivos Excel cargados al sistema</p>
            </div>
            
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_clientes_sistema ?? 0; ?></div>
                <div class="stat-label">Total Clientes</div>
                <p class="mt-20">Clientes en el sistema</p>
            </div>
            
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_clientes_asignados ?? 0; ?></div>
                <div class="stat-label">Clientes Asignados</div>
                <p class="mt-20">Clientes con asesor asignado</p>
            </div>
            
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_clientes_pendientes ?? 0; ?></div>
                <div class="stat-label">Clientes Pendientes</div>
                <p class="mt-20">Clientes sin asesor asignado</p>
            </div>
        </div>
        
        <!-- Distribución por cargas -->
        <div class="card">
            <div class="card-header">
                📁 Distribución por Cargas de Excel
            </div>
            <div class="card-body">
                <?php if (!empty($cargas)): ?>
                    <?php foreach ($cargas as $carga): ?>
                        <div class="stat-card mb-20" style="text-align: left; padding: 20px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                                <h3 style="margin: 0; color: #1f2937;">📊 <?php echo htmlspecialchars($carga['nombre_cargue'] ?? ''); ?></h3>
                                <span style="color: #6b7280; font-size: 0.9rem;">
                                    Cargado: <?php echo date('d/m/Y', strtotime($carga['fecha_cargue'])); ?>
                                </span>
                            </div>
                            
                            <!-- Métricas de la carga -->
                            <div class="stats-grid" style="grid-template-columns: repeat(3, 1fr); gap: 15px; margin-bottom: 20px;">
                                <div style="text-align: center; padding: 15px; background: #f8fafc; border-radius: 8px;">
                                    <div style="font-size: 1.5rem; font-weight: bold; color: #3b82f6;"><?php echo $carga['total_clientes'] ?? 0; ?></div>
                                    <div style="font-size: 0.8rem; color: #6b7280;">Total Clientes</div>
                                </div>
                                
                                <div style="text-align: center; padding: 15px; background: #f8fafc; border-radius: 8px;">
                                    <div style="font-size: 1.5rem; font-weight: bold; color: #10b981;"><?php echo $carga['clientes_asignados'] ?? 0; ?></div>
                                    <div style="font-size: 0.8rem; color: #6b7280;">Asignados</div>
                                </div>
                                
                                <div style="text-align: center; padding: 15px; background: #f8fafc; border-radius: 8px;">
                                    <div style="font-size: 1.5rem; font-weight: bold; color: #f59e0b;"><?php echo $carga['clientes_pendientes'] ?? 0; ?></div>
                                    <div style="font-size: 0.8rem; color: #6b7280;">Pendientes</div>
                                </div>
                            </div>
                            
                            <!-- Barra de progreso -->
                            <?php if ($carga['total_clientes'] > 0): ?>
                                <?php $porcentaje_asignacion = round(($carga['clientes_asignados'] / $carga['total_clientes']) * 100, 1); ?>
                                <div style="margin-bottom: 15px;">
                                    <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                                        <span style="font-size: 0.9rem; color: #6b7280;">Progreso de Asignación</span>
                                        <span style="font-size: 0.9rem; color: #6b7280;"><?php echo $porcentaje_asignacion; ?>%</span>
                                    </div>
                                    <div style="width: 100%; height: 8px; background: #e5e7eb; border-radius: 4px; overflow: hidden;">
                                        <div style="width: <?php echo $porcentaje_asignacion; ?>%; height: 100%; background: linear-gradient(90deg, #10b981, #059669); transition: width 0.3s ease;"></div>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <!-- Botones de acción -->
                            <div style="text-align: center; margin-top: 20px;">
                                <a href="index.php?action=ver_clientes&carga_id=<?php echo $carga['id']; ?>" class="btn btn-primary">
                                    👥 Ver Clientes
                                </a>
                                <a href="index.php?action=asignar_clientes&carga_id=<?php echo $carga['id']; ?>" class="btn btn-success">
                                    📋 Asignar Clientes
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="alert alert-info">
                        <strong>No hay cargas de Excel.</strong> Las cargas aparecerán aquí una vez que subas archivos al sistema.
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Distribución por asesores -->
        <div class="card">
            <div class="card-header">
                👥 Distribución por Asesores
            </div>
            <div class="card-body">
                <?php if (!empty($asesores)): ?>
                    <div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                        <?php foreach ($asesores as $asesor): ?>
                            <div class="stat-card" style="text-align: center; padding: 20px;">
                                <div style="margin-bottom: 15px;">
                                    <h4 style="margin: 0; color: #1f2937;"><?php echo htmlspecialchars($asesor['nombre_completo'] ?? ''); ?></h4>
                                    <span class="asesor-status <?php echo $asesor['estado'] === 'Activo' ? 'status-activo' : 'status-inactivo'; ?>" style="margin-top: 5px; display: inline-block;">
                                        <?php echo htmlspecialchars($asesor['estado'] ?? ''); ?>
                                    </span>
                                </div>
                                
                                <div style="margin-bottom: 15px;">
                                    <div style="font-size: 2rem; font-weight: bold; color: #3b82f6;"><?php echo $asesor['total_clientes'] ?? 0; ?></div>
                                    <div style="color: #6b7280;">Clientes Asignados</div>
                                </div>
                                
                                <div style="margin-bottom: 15px;">
                                    <div style="font-size: 1.5rem; font-weight: bold; color: #10b981;"><?php echo $asesor['llamadas_realizadas'] ?? 0; ?></div>
                                    <div style="color: #6b7280;">Llamadas Realizadas</div>
                                </div>
                                
                                <div style="margin-bottom: 20px;">
                                    <div style="font-size: 1.5rem; font-weight: bold; color: #f59e0b;"><?php echo $asesor['ventas_realizadas'] ?? 0; ?></div>
                                    <div style="color: #6b7280;">Ventas Concretadas</div>
                                </div>
                                
                                <button onclick="mostrarDetallesAsesor(<?php echo $asesor['id']; ?>)" class="btn btn-primary" style="width: 100%;">
                                    📊 Ver Detalles
                                </button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        <strong>No hay asesores asignados.</strong> Los asesores aparecerán aquí una vez que sean asignados a tu coordinación.
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Acciones rápidas -->
        <div class="card">
            <div class="card-header">
                🚀 Acciones Rápidas
            </div>
            <div class="card-body">
                <div class="form-row">
                    <div class="form-group">
                        <a href="index.php?action=subir_excel" class="btn btn-primary" style="width: 100%; padding: 15px;">
                            📁 Subir Nueva Carga Excel
                        </a>
                    </div>
                    <div class="form-group">
                        <a href="index.php?action=asignarAutomatico" class="btn btn-success" style="width: 100%; padding: 15px;">
                            ⚡ Asignación Automática
                        </a>
                    </div>
                    <div class="form-group">
                        <a href="index.php?action=dashboard" class="btn btn-secondary" style="width: 100%; padding: 15px;">
                            🏠 Volver al Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Detalles del Asesor -->
    <div id="modalDetalles" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">📊 Detalles del Asesor</h2>
                <span class="close" onclick="cerrarModal()">&times;</span>
            </div>
            <div class="modal-body">
                <div id="modalLoading" class="loading">
                    <p>Cargando información del asesor...</p>
                </div>
                
                <div id="modalContent" style="display: none;">
                    <!-- Contenido del modal se cargará dinámicamente -->
                    <div id="tablaClientes"></div>
                    <div id="paginacionClientes" style="display: none;">
                        <div class="paginacion">
                            <button id="btnPrimera" onclick="cambiarPagina(1)">Primera</button>
                            <button id="btnAnterior" onclick="cambiarPagina('anterior')">Anterior</button>
                            <div class="info-paginacion">
                                <span id="infoPaginacion"></span>
                            </div>
                            <div id="numerosPagina"></div>
                            <button id="btnSiguiente" onclick="cambiarPagina('siguiente')">Siguiente</button>
                            <button id="btnUltima" onclick="cambiarPagina('ultima')">Última</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php require_once 'shared_footer.php'; ?>
    
    <script>
        let asesorActualId = null;
        let datosAsesor = null;
        let clientesOriginales = [];
        let clientesFiltrados = [];
        let paginaActual = 1;
        const clientesPorPagina = 10;

        function mostrarDetallesAsesor(asesorId) {
            asesorActualId = asesorId;
            document.getElementById('modalDetalles').style.display = 'block';
            document.getElementById('modalLoading').style.display = 'block';
            document.getElementById('modalContent').style.display = 'none';
            
            cargarDetallesAsesor(asesorId);
        }

        function cerrarModal() {
            document.getElementById('modalDetalles').style.display = 'none';
            asesorActualId = null;
            datosAsesor = null;
        }

        function cargarDetallesAsesor(asesorId) {
            const url = `index.php?action=get_detalles_asesor&asesor_id=${asesorId}`;
            
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        alert('Error: ' + data.error);
                        return;
                    }
                    
                    datosAsesor = data;
                    mostrarContenidoModal(data);
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error al cargar los datos del asesor');
                });
        }

        function mostrarContenidoModal(data) {
            document.getElementById('modalLoading').style.display = 'none';
            document.getElementById('modalContent').style.display = 'block';
            
            // Actualizar título del modal
            document.querySelector('.modal-title').textContent = `📊 ${data.asesor.nombre_completo}`;
            
            // Mostrar tabla de clientes
            mostrarTablaClientes(data.clientes);
        }

        function mostrarTablaClientes(clientes) {
            // Inicializar variables de paginación
            clientesOriginales = [...clientes];
            clientesFiltrados = [...clientes];
            paginaActual = 1;
            
            mostrarTablaClientesPaginada();
        }
        
        function mostrarTablaClientesPaginada() {
            const tablaContainer = document.getElementById('tablaClientes');
            const paginacionContainer = document.getElementById('paginacionClientes');
            
            if (!clientesFiltrados || clientesFiltrados.length === 0) {
                tablaContainer.innerHTML = '<div class="no-data">No hay clientes para mostrar.</div>';
                paginacionContainer.style.display = 'none';
                return;
            }
            
            // Calcular paginación
            const totalClientes = clientesFiltrados.length;
            const totalPaginas = Math.ceil(totalClientes / clientesPorPagina);
            const inicio = (paginaActual - 1) * clientesPorPagina;
            const fin = Math.min(inicio + clientesPorPagina, totalClientes);
            
            // Obtener clientes de la página actual
            const clientesPagina = clientesFiltrados.slice(inicio, fin);
            
            // Generar tabla HTML
            let tablaHTML = `
                <table class="tabla-clientes">
                    <thead>
                        <tr>
                            <th>Cliente</th>
                            <th>Cédula</th>
                            <th>Teléfono</th>
                            <th>Estado</th>
                            <th>Última Gestión</th>
                        </tr>
                    </thead>
                    <tbody>
            `;
            
            clientesPagina.forEach(cliente => {
                tablaHTML += `
                    <tr>
                        <td>${cliente.nombre || 'N/A'}</td>
                        <td>${cliente.cedula || 'N/A'}</td>
                        <td>${cliente.telefono || 'N/A'}</td>
                        <td>${cliente.estado || 'N/A'}</td>
                        <td>${cliente.ultima_gestion || 'N/A'}</td>
                    </tr>
                `;
            });
            
            tablaHTML += `
                    </tbody>
                </table>
            `;
            
            tablaContainer.innerHTML = tablaHTML;
            
            // Mostrar paginación
            if (totalPaginas > 1) {
                mostrarPaginacion(totalPaginas, totalClientes, inicio, fin);
            } else {
                paginacionContainer.style.display = 'none';
            }
        }
        
        function mostrarPaginacion(totalPaginas, totalClientes, inicio, fin) {
            const paginacionContainer = document.getElementById('paginacionClientes');
            const infoPaginacion = document.getElementById('infoPaginacion');
            const numerosPagina = document.getElementById('numerosPagina');
            
            // Actualizar información de paginación
            infoPaginacion.textContent = `Mostrando ${inicio + 1}-${fin} de ${totalClientes} clientes`;
            
            // Generar números de página
            let numerosHTML = '';
            const maxNumeros = 5; // Máximo 5 números de página visibles
            
            let inicioNumero = Math.max(1, paginaActual - Math.floor(maxNumeros / 2));
            let finNumero = Math.min(totalPaginas, inicioNumero + maxNumeros - 1);
            
            // Ajustar si estamos cerca del final
            if (finNumero - inicioNumero < maxNumeros - 1) {
                inicioNumero = Math.max(1, finNumero - maxNumeros + 1);
            }
            
            for (let i = inicioNumero; i <= finNumero; i++) {
                numerosHTML += `<button class="btn-pagina ${i === paginaActual ? 'active' : ''}" onclick="cambiarPagina(${i})">${i}</button>`;
            }
            
            numerosPagina.innerHTML = numerosHTML;
            
            // Actualizar estado de botones
            document.getElementById('btnPrimera').disabled = paginaActual === 1;
            document.getElementById('btnAnterior').disabled = paginaActual === 1;
            document.getElementById('btnSiguiente').disabled = paginaActual === totalPaginas;
            document.getElementById('btnUltima').disabled = paginaActual === totalPaginas;
            
            paginacionContainer.style.display = 'block';
        }
        
        function cambiarPagina(nuevaPagina) {
            if (nuevaPagina === 'anterior') {
                nuevaPagina = paginaActual - 1;
            } else if (nuevaPagina === 'siguiente') {
                nuevaPagina = paginaActual + 1;
            } else if (nuevaPagina === 'ultima') {
                nuevaPagina = Math.ceil(clientesFiltrados.length / clientesPorPagina);
            }
            
            if (nuevaPagina >= 1 && nuevaPagina <= Math.ceil(clientesFiltrados.length / clientesPorPagina)) {
                paginaActual = nuevaPagina;
                mostrarTablaClientesPaginada();
            }
        }
    </script>
</body>
</html>
