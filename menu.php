<?php
// Archivo: views/menu.php
// Menú de navegación dinámico según el rol.
// Corregido para usar la estructura de lista (ul/li) que el nuevo CSS espera.
function getMenu() {
    $menu_html = '<nav class="menu-container"><ul>';
    $rol = isset($_SESSION['user_role']) ? $_SESSION['user_role'] : '';
    switch ($rol) {
        case 'administrador':
            // Enlaces para el rol de Administrador
            $menu_html .= '<li><a href="index.php?action=dashboard">Dashboard</a></li>';
            $menu_html .= '<li><a href="index.php?action=list_usuarios">Gestionar Usuarios</a></li>';
            $menu_html .= '<li><a href="#">Ver Reportes</a></li>';
            break;
        case 'coordinador':
            // Enlaces para el rol de Coordinador
            $menu_html .= '<li><a href="index.php?action=dashboard">Dashboard</a></li>';
            $menu_html .= '<li><a href="index.php?action=list_cargas">Cargas Excel</a></li>';
            $menu_html .= '<li><a href="index.php?action=subir_excel">Subir Excel</a></li>';
            $menu_html .= '<li><a href="index.php?action=ver_gestiones_asesores">Gestión Asesores</a></li>';
            $menu_html .= '<li><a href="index.php?action=tareas_coordinador">Tareas</a></li>';
            break;
        case 'asesor':
            // Enlaces para el rol de Asesor
            $menu_html .= '<li><a href="index.php?action=dashboard">Dashboard</a></li>';
            $menu_html .= '<li><a href="index.php?action=mis_clientes">Mis Clientes</a></li>';
            break;
    }
    $menu_html .= '</ul></nav>';
    return $menu_html;
}
?>
