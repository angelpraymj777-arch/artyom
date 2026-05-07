<?php
/**
 * Script para eliminar todas las páginas "Servicios" excepto la del slug "servicios"
 * Accede desde el navegador: tu-sitio.com/eliminar-servicios-duplicados.php
 */
require_once __DIR__ . '/wp-load.php';

$slug_excluir = 'servicios'; // Slug de la página a mantener
$resultados = [];

// Obtener todas las páginas con "servicios" en el slug
global $wpdb;
$páginas_servicios = $wpdb->get_results(
    "SELECT ID, post_title, post_name, post_date 
     FROM {$wpdb->posts} 
     WHERE post_type = 'page' 
     AND post_status = 'publish' 
     AND post_name LIKE '%servicios%'
     ORDER BY post_date DESC"
);

$resultados['total_encontradas'] = count($páginas_servicios);
$resultados['eliminadas'] = 0;
$resultados['mantenidas'] = 0;
$resultados['detalles'] = [];

foreach ($páginas_servicios as $página) {
    if ($página->post_name === $slug_excluir) {
        $resultados['mantenidas']++;
        $resultados['detalles'][] = [
            'id' => $página->ID,
            'título' => $página->post_title,
            'slug' => $página->post_name,
            'acción' => 'MANTENIDA',
            'fecha' => $página->post_date
        ];
    } else {
        $eliminado = wp_delete_post($página->ID, true);
        $resultados['eliminadas']++;
        $resultados['detalles'][] = [
            'id' => $página->ID,
            'título' => $página->post_title,
            'slug' => $página->post_name,
            'acción' => $eliminado ? 'ELIMINADA' : 'ERROR',
            'fecha' => $página->post_date
        ];
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Eliminar Servicios Duplicados</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; }
        h1 { color: #333; }
        .resumen { display: flex; gap: 20px; margin-bottom: 20px; }
        .carta { background: #f8f9fa; padding: 20px; border-radius: 8px; flex: 1; text-align: center; }
        .carta.eliminadas { background: #f8d7da; }
        .carta.mantenidas { background: #d4edda; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; }
        .eliminada { color: #dc3545; font-weight: bold; }
        .mantenida { color: #28a745; font-weight: bold; }
        .btn-volver { background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 20px; }
        .btn-volver:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🗑️ Eliminar Páginas "Servicios" Duplicadas</h1>
        
        <div class="resumen">
            <div class="carta">
                <h3>Total Encontradas</h3>
                <p style="font-size: 24px; margin: 0;"><?php echo $resultados['total_encontradas']; ?></p>
            </div>
            <div class="carta eliminadas">
                <h3>Eliminadas</h3>
                <p style="font-size: 24px; margin: 0;"><?php echo $resultados['eliminadas']; ?></p>
            </div>
            <div class="carta mantenidas">
                <h3>Mantenidas</h3>
                <p style="font-size: 24px; margin: 0;"><?php echo $resultados['mantenidas']; ?></p>
            </div>
        </div>
        
        <table>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Slug</th>
                <th>Fecha</th>
                <th>Acción</th>
            </tr>
            <?php foreach ($resultados['detalles'] as $detalle): ?>
            <tr>
                <td><?php echo $detalle['id']; ?></td>
                <td><strong><?php echo esc_html($detalle['título']); ?></strong></td>
                <td><?php echo esc_html($detalle['slug']); ?></td>
                <td><?php echo $detalle['fecha']; ?></td>
                <td class="<?php echo $detalle['acción'] === 'MANTENIDA' ? 'mantenida' : 'eliminada'; ?>">
                    <?php echo $detalle['acción']; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        
        <a href="limpiar-paginas.php" class="btn-volver">← Ver todas las páginas</a>
    </div>
</body>
</html>