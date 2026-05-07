<?php
/**
 * Día 11 - Práctica OOP Básico
 * Tienda de Ropa "Artyom"
 * Ejercicios de clases, constructor, métodos y instanciación
 */
require_once __DIR__ . '/wp-load.php';

echo "=== OOP PHP - Tienda de Ropa Artyom ===\n\n";

// ============================================
// Clase Producto
// ============================================
class Producto {
    public string $nombre;
    public float $precio;
    public string $categoria;
    public int $stock;
    public array $tallas;
    public array $colores;
    
    public function __construct(
        string $nombre = '', 
        float $precio = 0.0, 
        string $categoria = '', 
        int $stock = 0,
        array $tallas = [],
        array $colores = []
    ) {
        $this->nombre = $nombre;
        $this->precio = $precio;
        $this->categoria = $categoria;
        $this->stock = $stock;
        $this->tallas = $tallas;
        $this->colores = $colores;
    }
    
    public function mostrar(): string {
        return "🎽 {$this->nombre} | \${$this->precio} | Stock: {$this->stock}";
    }
    
    public function getPrecioFormateado(): string {
        return '$' . number_format($this->precio, 2);
    }
    
    public function hayStock(): bool {
        return $this->stock > 0;
    }
    
    public function esBajoStock(int $umbral = 10): bool {
        return $this->stock < $umbral;
    }
    
    public function getPrecioConDescuento(float $porcentaje): float {
        return $this->precio - ($this->precio * $porcentaje / 100);
    }
}

// ============================================
// Instanciar productos
// ============================================
$camisa = new Producto("Camisa Formal Blanca", 59.99, "Camisas", 50, ["S","M","L","XL"], ["Blanco","Negro","Azul"]);
$vestido = new Producto("Vestido Elegante Negro", 129.99, "Vestidos", 15, ["XS","S","M","L"], ["Negro","Rojo","Azul marino"]);
$bolso = new Producto("Bolso de Mano Premium", 89.50, "Accesorios", 5, ["Única"], ["Negro","Marrón","Beige"]);

$productos = [$camisa, $vestido, $bolso];

echo "=== Productos Instanciados ===\n";
foreach ($productos as $p) {
    echo "- " . $p->mostrar() . "\n";
    echo "  Precio formateado: " . $p->getPrecioFormateado() . "\n";
    echo "  ¿Hay stock?: " . ($p->hayStock() ? 'Sí' : 'No') . "\n";
    echo "  ¿Bajo stock?: " . ($p->esBajoStock() ? 'Sí' : 'No') . "\n";
    echo "  Precio con 20% descuento: " . $p->getPrecioConDescuento(20) . "\n";
    echo "\n";
}

echo "=== Resumen OOP ===\n";
echo "✓ Clase Producto con propiedades y métodos\n";
echo "✓ Constructor con parámetros por defecto\n";
echo "✓ Métodos: mostrar(), getPrecioFormateado(), hayStock(), esBajoStock(), getPrecioConDescuento()\n";
echo "✓ Instanciación de 3 productos\n";
echo "\n¡Practica OOP completada!\n";