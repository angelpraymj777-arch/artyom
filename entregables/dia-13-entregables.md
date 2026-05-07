# Día 13 - Entregables

## Archivos generados

| Entregable | Archivo | Estado |
|------------|---------|--------|
| Diagrama DB | `dia-13-diagrama.png` | ⏳ Pendiente (requiere captura manual) |
| Query CSV | `dia-13-query.csv` | ✅ Creado |
| Template screenshot | `dia-13-template.png` | ⏳ Pendiente (requiere captura manual) |
| Commit + Push | git commit | ⏳ Pendiente |

---

## Archivos del Día 13

### Scripts PHP
- `app/public/dia-13-anatomia-wp.php` - Exploración general de WP
- `app/public/dia-13-bloque1-db.php` - Exploración de tablas
- `app/public/dia-13-bloque2-loop.php` - The Loop
- `app/public/dia-13-bloque3-template-hierarchy.php` - Jerarquía de templates
- `app/public/dia-13-bloque4-partea-sql.php` - Consulta SQL de productos

### Templates
- `app/public/wp-content/themes/astra-child/single-product.php` - Template custom de producto

### Documentación
- `entyom/dia-13-resumen.txt` - Resumen completo del día

---

## Regla de oro del día

**"En WordPress casi todo es un post"** — productos, órdenes, páginas, posts viven en `wp_posts` con distinto `post_type`.

---

## Resumen

### ¿Qué aprendí?
- 141 tablas en la DB (WordPress + plugins como WooCommerce, MailPoet, Wordfence)
- Relación 1:N entre posts/postmeta y users/usermeta
- El Loop de WordPress usa while(have_posts()) : the_post()
- Template Hierarchy: single-product.php → single.php → singular.php → index.php
- El child theme puede sobrescribir templates del parent

### ¿Dónde me trabé?
- URL del sitio era artyom.local, no artyom.test
- Query Monitor no estaba instalado (requiere instalación manual)

### Pregunta para Marcos
- ¿Cómo se llama el dominio .test vs .local en Local by Flywheel?