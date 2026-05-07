<?php
/**
 * Script para publicar todas las páginas en estado draft
 * Accede desde el navegador: tu-sitio.com/publicar-borradores.php
 */
require_once __DIR__ . '/wp-load.php';

// Obtener todas las páginas en borrador
$paginas_borrador = get_pages(['post_status' => 'draft']);

$resultados = [];
$resultados['total'] = count($paginas_borrador);
$resultados['publicadas'] = 0;
$resultados['detalles'] = [];

foreach ($paginas_borrador as $pagina) {
    $pagina->post_status = 'publish';
    $actualizado = wp_update_post($pagina, true);
    
    if (!is_wp_error($actualizado)) {
        $resultados['publicadas']++;
        $resultados['detalles'][] = [
            'id' => $pagina->ID,
            'titulo' => $pagina->post_title,
            'slug' => $pagina->post_name,
            'accion' => 'PUBLICADA'
        ];
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Publicar Borradores</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; }
        h1 { color: #333; }
        .resumen { display: flex; gap: 20px; margin-bottom: 20px; }
        .carta { background: #f8f9fa; padding: 20px; border-radius: 8px; flex: 1; text-align: center; }
        .carta.publicadas { background: #d4edda; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; }
        .publicada { color: #28a745; font-weight: bold; }
        .btn-volver { background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>✅ Publicar Páginas en Borrador</h1>
        
        <div class="resumen">
            <div class="carta">
                <h3>Total Borradores</h3>
                <p style="font-size: 24px; margin: 0;"><?php echo $resultados['total']; ?></p>
            </div>
            <div class="carta publicadas">
                <h3>Publicadas</h3>
                <p style="font-size: 24px; margin: 0;"><?php echo $resultados['publicadas']; ?></p>
            </div>
        </div>
        
        <?php if ($resultados['total'] > 0): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Slug</th>
                <th>Acción</th>
            </tr>
            <?php foreach ($resultados['detalles'] as $detalle): ?>
            <tr>
                <td><?php echo $detalle['id']; ?></td>
                <td><strong><?php echo esc_html($detalle['titulo']); ?></strong></td>
                <td><?php echo esc_html($detalle['slug']); ?></td>
                <td class="publicada"><?php echo $detalle['accion']; ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php else: ?>
        <p style="color: #28a745; font-size: 18px;">🎉 ¡No hay páginas en borrador!</p>
        <?php endif; ?>
        
        <a href="limpiar-paginas.php" class="btn-volver">← Ver todas las páginas</a>
    </div>
</body>
</html>