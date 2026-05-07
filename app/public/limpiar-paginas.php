<?php
/**
 * Script para listar y eliminar páginas duplicadas o innecesarias
 * Accede desde el navegador: tu-sitio.com/limpiar-paginas.php
 */
require_once __DIR__ . '/wp-load.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';
$page_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Eliminar página si se solicita
if ($action === 'delete' && $page_id > 0) {
    $deleted = wp_delete_post($page_id, true);
    if ($deleted) {
        echo '<p style="color: green;">✅ Página ID ' . $page_id . ' eliminada correctamente.</p>';
    } else {
        echo '<p style="color: red;">❌ Error al eliminar la página.</p>';
    }
}

// Obtener todas las páginas
$pages = get_pages(['post_status' => 'publish']);

echo '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Limpiar Páginas Duplicadas</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; }
        h1 { color: #333; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; }
        .btn-delete { background: #dc3545; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px; }
        .btn-delete:hover { background: #c82333; }
        .info { background: #e7f3ff; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧹 Limpiar Páginas Duplicadas/Prueba</h1>
        <div class="info">
            <strong>Total de páginas:</strong> ' . count($pages) . '<br>
            Identifica páginas duplicadas o de prueba (como "Posts Recientes - Prueba") y elimínalas.
        </div>
        <table>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Slug</th>
                <th>Fecha</th>
                <th>Acción</th>
            </tr>';

foreach ($pages as $page) {
    echo '<tr>
        <td>' . $page->ID . '</td>
        <td><strong>' . esc_html($page->post_title) . '</strong></td>
        <td>' . esc_html($page->post_name) . '</td>
        <td>' . $page->post_date . '</td>
        <td><a href="?action=delete&id=' . $page->ID . '" class="btn-delete" onclick="return confirm(\'¿Eliminar definitivamente la página \\\'' . esc_attr($page->post_title) . '\\\'?\')">Eliminar</a></td>
    </tr>';
}

echo '</table>
    </div>
</body>
</html>';
?>