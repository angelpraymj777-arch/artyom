<?php
/**
 * Día 13 - Bloque 4 - Parte A: Consulta SQL directa
 * 
 * Ejecuta la consulta de productos con precio
 */

// Cargar WordPress
require_once __DIR__ . '/wp-load.php';

echo "=== DÍA 13 - BLOQUE 4A: CONSULTA SQL --- PRODUCTOS ---\n\n";

global $wpdb;
$prefix = $wpdb->prefix;

// La consulta SQL solicitada
$sql = "
    SELECT p.ID, p.post_title, pm.meta_value AS precio
    FROM {$prefix}posts p
    JOIN {$prefix}postmeta pm ON pm.post_id = p.ID AND pm.meta_key = '_price'
    WHERE p.post_type = 'product' AND p.post_status = 'publish'
    ORDER BY p.post_title
";

echo "Consulta SQL:\n";
echo "{$sql}\n\n";

$products = $wpdb->get_results($sql);

echo "RESULTADOS (" . count($products) . " productos):\n\n";

echo str_pad("ID", 8);
echo str_pad("Título", 60);
echo "Precio\n";
echo str_repeat("-", 85) . "\n";

foreach ($products as $p) {
    echo str_pad($p->ID, 8);
    $title = substr($p->post_title, 0, 55);
    echo str_pad($title, 60);
    echo $p->precio . "\n";
}

echo "\n--- EXPORTAR A CSV ---\n\n";

// Generar CSV
$csv_content = "ID,Titulo,Precio\n";
foreach ($products as $p) {
    // Escapar comillas en el título
    $title = str_replace('"', '""', $p->post_title);
    $csv_content .= "{$p->ID},\"{$title}\",{$p->precio}\n";
}

// Guardar CSV
$csv_file = __DIR__ . '/productos-precios.csv';
file_put_contents($csv_file, $csv_content);

echo "CSV guardado en: {$csv_file}\n";
echo "Ruta completa: " . str_replace(__DIR__, basename(__DIR__), $csv_file) . "\n\n";

echo "Para descargar: https://artyom.local/productos-precios.csv\n";
echo "O accede al archivo en: app/public/productos-precios.csv\n";

echo "\n--- DATOS PARA SCREENSHOT ---\n";
echo "Los productos están en:\n";
echo "  • wp_posts.post_type = 'product'\n";
echo "  • wp_postmeta.meta_key = '_price'\n";
echo "  • wp_postmeta.post_id = wp_posts.ID\n\n";

echo "=== FIN BLOQUE 4A ===\n";